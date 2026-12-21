(function () {
    'use strict';

    // The native select remains the submitted and validated form control.
    window.createInvestmentPicker = function (select, plans, details) {
        var root = select.parentElement;
        var entries = Array.from(select.options);
        var activeIndex = -1;
        var search = '';
        var searchTimer;
        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.id = 'investment_type_trigger';
        trigger.className = 'p-investment-trigger';
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-controls', 'investment_type_options');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-required', select.required ? 'true' : 'false');
        trigger.setAttribute('aria-labelledby', 'investment_type_label investment_type_value');
        var value = document.createElement('span');
        value.id = 'investment_type_value';
        var error = document.createElement('span');
        error.className = 'p-investment-error';
        error.id = 'investment_type_error';
        error.textContent = 'Please select an investment type.';
        error.hidden = true;
        var chevron = document.createElement('i');
        chevron.className = 'fa-solid fa-chevron-down';
        chevron.setAttribute('aria-hidden', 'true');
        trigger.append(value, chevron);

        var menu = document.createElement('div');
        menu.className = 'p-investment-menu';
        menu.hidden = true;
        var list = document.createElement('div');
        list.id = 'investment_type_options';
        list.className = 'p-investment-options';
        list.setAttribute('role', 'listbox');
        list.setAttribute('aria-labelledby', 'investment_type_label');

        var preview = document.createElement('aside');
        preview.className = 'p-investment-preview';
        preview.setAttribute('aria-label', 'Investment details preview');
        preview.hidden = true;
        var previewKicker = document.createElement('span');
        previewKicker.className = 'p-preview-kicker';
        previewKicker.textContent = 'PLAN DETAILS';
        var previewTitle = document.createElement('strong');
        var previewText = document.createElement('p');
        previewText.textContent = 'Requirements, benefits, terms & conditions and FAQs.';
        var previewLink = document.createElement('a');
        previewLink.className = 'p-investment-details-link';
        previewLink.textContent = 'See details';
        var arrow = document.createElement('span');
        arrow.textContent = ' →';
        arrow.setAttribute('aria-hidden', 'true');
        previewLink.appendChild(arrow);
        preview.append(previewKicker, previewTitle, previewText, previewLink);
        menu.append(list, preview);

        function showPreview(index) {
            var entry = entries[index];
            var detail = entry && Object.prototype.hasOwnProperty.call(details, entry.value) ? details[entry.value] : null;
            preview.hidden = !detail;
            if (!detail) {
                previewLink.removeAttribute('href');
                return;
            }
            previewTitle.textContent = entry.value;
            previewLink.href = detail.url;
            previewLink.setAttribute('aria-label', 'See details of ' + entry.value);
            var rowTop = rows[index].getBoundingClientRect().top - list.getBoundingClientRect().top;
            var previewTop = Math.max(0, Math.min(rowTop, list.clientHeight - preview.offsetHeight));
            preview.style.setProperty('--preview-top', previewTop + 'px');
        }

        function activate(index, scroll) {
            activeIndex = Math.max(0, Math.min(entries.length - 1, index));
            rows.forEach(function (row, i) { row.classList.toggle('is-active', i === activeIndex); });
            trigger.setAttribute('aria-activedescendant', rows[activeIndex].id);
            if (scroll) rows[activeIndex].scrollIntoView({ block: 'nearest' });
            showPreview(activeIndex);
        }

        function close() {
            menu.hidden = true;
            preview.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            trigger.removeAttribute('aria-activedescendant');
        }

        function open() {
            if (select.disabled) return;
            menu.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            // Keep the trigger and a useful part of the menu within the viewport.
            var room = window.innerHeight - trigger.getBoundingClientRect().bottom;
            if (room < (window.innerWidth <= 600 ? 430 : 350)) {
                var top = window.scrollY + trigger.getBoundingClientRect().top - (window.innerWidth <= 600 ? 105 : 140);
                window.scrollTo({ top: Math.max(0, top), behavior: 'instant' });
            }
            activate(Math.max(0, select.selectedIndex), true);
        }

        function choose(index) {
            select.value = entries[index].value;
            trigger.removeAttribute('aria-invalid');
            error.hidden = true;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            close();
            trigger.focus({ preventScroll: true });
        }

        var rows = entries.map(function (entry, index) {
            var row = document.createElement('div');
            row.className = 'p-investment-option';
            row.id = 'investment_type_option_' + index;
            row.setAttribute('role', 'option');
            var name = document.createElement('span');
            name.textContent = entry.value || entry.textContent;
            row.appendChild(name);
            if (entry.value && plans[entry.value]) {
                var category = document.createElement('small');
                category.textContent = plans[entry.value].category;
                row.appendChild(category);
            }
            var mark = document.createElement('span');
            mark.className = 'p-option-mark';
            mark.textContent = '✦';
            mark.setAttribute('aria-hidden', 'true');
            row.appendChild(mark);
            row.addEventListener('pointerenter', function (event) {
                if (event.pointerType !== 'touch') activate(index, false);
            });
            var touchPreview = false;
            row.addEventListener('pointerdown', function (event) {
                touchPreview = event.pointerType === 'touch';
                if (event.pointerType !== 'touch') event.preventDefault();
            });
            row.addEventListener('click', function (event) {
                // A first touch previews; a second touch on the same row selects.
                if (touchPreview && activeIndex !== index) activate(index, false);
                else choose(index);
            });
            list.appendChild(row);
            return row;
        });

        trigger.addEventListener('click', function () { if (menu.hidden) open(); else close(); });
        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { event.preventDefault(); close(); return; }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (menu.hidden) { open(); if (!select.value && event.key === 'ArrowDown') activate(1, true); }
                else activate(activeIndex + (event.key === 'ArrowDown' ? 1 : -1), true);
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                if (menu.hidden) open(); else choose(activeIndex);
            } else if (event.key === 'Home' || event.key === 'End') {
                if (menu.hidden) return;
                event.preventDefault();
                activate(event.key === 'Home' ? 0 : entries.length - 1, true);
            } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
                event.preventDefault();
                search += event.key.toLowerCase();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () { search = ''; }, 600);
                var match = entries.findIndex(function (entry) { return entry.value.toLowerCase().indexOf(search) === 0; });
                if (match >= 0) { if (menu.hidden) open(); activate(match, true); }
            }
        });
        root.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { close(); trigger.focus({ preventScroll: true }); }
        });
        document.addEventListener('pointerdown', function (event) { if (!root.contains(event.target)) close(); });
        root.addEventListener('focusout', function (event) { if (event.relatedTarget && !root.contains(event.relatedTarget)) close(); });
        menu.addEventListener('pointerleave', function (event) {
            if (event.pointerType !== 'touch' && !preview.contains(document.activeElement)) preview.hidden = true;
        });
        list.addEventListener('scroll', function () { if (!preview.hidden) showPreview(activeIndex); });
        select.addEventListener('invalid', function (event) {
            event.preventDefault();
            trigger.setAttribute('aria-invalid', 'true');
            trigger.setAttribute('aria-describedby', error.id);
            error.hidden = false;
            trigger.focus();
            open();
        });
        function sync() {
            value.textContent = select.value || 'Select Type';
            trigger.classList.toggle('is-placeholder', !select.value);
            trigger.disabled = select.disabled;
            if (select.value) {
                trigger.removeAttribute('aria-invalid');
                trigger.removeAttribute('aria-describedby');
                error.hidden = true;
            }
            rows.forEach(function (row, index) {
                row.setAttribute('aria-selected', entries[index].value === select.value ? 'true' : 'false');
            });
        }
        select.form.addEventListener('reset', function () { setTimeout(function () { sync(); close(); }, 0); });
        var label = document.querySelector('label[for="' + select.id + '"]');
        if (label) { label.id = 'investment_type_label'; label.htmlFor = trigger.id; }
        root.classList.add('p-investment-picker');
        root.append(trigger, menu, error);
        select.classList.add('p-investment-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        sync();
        return { sync: sync, close: close };
    };
}());
