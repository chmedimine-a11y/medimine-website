(function () {
    'use strict';
    var form = document.getElementById('investor-create-form');
    if (!form) return;
    var panels = Array.from(form.querySelectorAll('.ia-step'));
    var steps = Array.from(form.querySelectorAll('[data-go-step]'));
    var next = document.getElementById('ia-next');
    var previous = document.getElementById('ia-previous');
    var skip = document.getElementById('ia-skip');
    var create = document.getElementById('ia-create');
    var editing = form.dataset.editing === '1';
    var current = 0;
    var visited = new Set();
    var password = form.elements.namedItem('password');
    var confirmation = form.elements.namedItem('confirm_password');
    form.noValidate = true;
    document.getElementById('ia-wizard-progress').hidden = false;
    form.closest('.ia-wizard').classList.add('ia-wizard-ready');

    function show(index, focus) {
        current = index;
        visited.add(index);
        panels.forEach(function (panel, n) { panel.hidden = n !== index; });
        steps.forEach(function (step, n) {
            step.classList.toggle('is-current', n === index);
            step.classList.toggle('is-visited', visited.has(n) && n !== index);
            if (n === index) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });
        previous.hidden = index === 0;
        skip.hidden = index !== 2 && index !== 3;
        next.hidden = index === panels.length - 1;
        create.hidden = !editing && index !== panels.length - 1;
        document.getElementById('ia-step-count').textContent = 'Step ' + (index + 1) + ' of ' + panels.length;
        document.getElementById('ia-progress-fill').style.width = ((index + 1) / panels.length * 100) + '%';
        form.querySelector('[role="progressbar"]').setAttribute('aria-valuenow', String((index + 1) / panels.length * 100));
        if (focus) {
            var heading = panels[index].querySelector('h2');
            heading.setAttribute('tabindex', '-1');
            heading.focus({ preventScroll: true });
            document.getElementById('ia-wizard-progress').scrollIntoView({ behavior: 'auto', block: 'start' });
        }
    }
    var branchInputs = Array.from(form.querySelectorAll('[name="branch_ids[]"]'));
    branchInputs.forEach(function(input){input.addEventListener('change',function(){branchInputs[0].setCustomValidity('');});});
    function validate(index) {
        if(index===0 && branchInputs.length) branchInputs[0].setCustomValidity(branchInputs.some(function(input){return input.checked;})?'':'Select at least one hospital branch.');
        confirmation.setCustomValidity(password.value === confirmation.value ? '' : 'Passwords do not match.');
        var invalid = Array.from(panels[index].querySelectorAll('input,select,textarea')).find(function (field) { return !field.checkValidity(); });
        if (invalid) {
            show(index, true);
            invalid.reportValidity();
            return false;
        }
        return true;
    }
    function goTo(index) {
        show(Math.max(0, Math.min(panels.length - 1, index)), true);
    }
    next.addEventListener('click', function () { goTo(current + 1); });
    previous.addEventListener('click', function () { goTo(current - 1); });
    skip.addEventListener('click', function () { goTo(current + 1); });
    steps.forEach(function (step) { step.addEventListener('click', function () { goTo(Number(step.dataset.goStep)); }); });
    [password, confirmation].forEach(function (field) { field.addEventListener('input', function () { confirmation.setCustomValidity(''); }); });

    form.querySelectorAll('input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            input.setCustomValidity('');
            var maximum = input.name === 'profile_image' ? 3 * 1024 * 1024 : 5 * 1024 * 1024;
            if (Array.from(input.files).some(function (file) { return file.size > maximum; })) {
                input.setCustomValidity(input.name === 'profile_image' ? 'Photo must be at most 3 MB.' : 'Each document must be at most 5 MB.');
                input.reportValidity();
            }
            var list = input.parentElement.querySelector('.ia-file-names');
            if (list) list.textContent = Array.from(input.files).map(function (file) { return file.name; }).join('\n');
        });
    });
    form.addEventListener('submit', function (event) {
        if (!editing && current < panels.length - 1) {
            event.preventDefault();
            goTo(current + 1);
            return;
        }
        for (var n = 0; n < panels.length; n++) {
            if (!validate(n)) { event.preventDefault(); return; }
        }
        var inputs = Array.from(form.querySelectorAll('input[type="file"]'));
        var files = inputs.reduce(function (all, input) { return all.concat(Array.from(input.files)); }, []);
        if (files.length > 20 || files.reduce(function (total, file) { return total + file.size; }, 0) > 20 * 1024 * 1024) {
            event.preventDefault();
            alert('Choose up to 20 files, with a combined size of 20 MB.');
            return;
        }
        create.disabled = true;
        create.setAttribute('aria-busy', 'true');
        create.textContent = 'Saving investor…';
    });
    show(0, false);
})();
