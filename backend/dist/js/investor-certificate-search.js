(function () {
    'use strict';
    var form = document.getElementById('certificate-search-form');
    var results = document.getElementById('certificate-search-results');
    var status = document.getElementById('certificate-search-state');
    if (!form || !results || !window.fetch || !window.AbortController) return;
    var timer, controller, sequence = 0;
    function formUrl() {
        var url = new URL(form.action, location.href);
        new FormData(form).forEach(function (value, key) { url.searchParams.set(key, value); });
        return url;
    }
    function cancel() {
        clearTimeout(timer);
        if (controller) controller.abort();
        sequence++;
    }
    async function load(url, updateHistory) {
        cancel();
        controller = new AbortController();
        var current = sequence;
        var request = new URL(url);
        request.searchParams.set('_ajax', '1');
        results.setAttribute('aria-busy', 'true');
        status.textContent = 'Searching…';
        try {
            var response = await fetch(request, {signal: controller.signal, credentials: 'same-origin', cache: 'no-store', headers: {'X-Requested-With': 'XMLHttpRequest'}});
            if (!response.ok || response.redirected) throw new Error('Search unavailable. Please reload and try again.');
            var html = await response.text();
            if (current !== sequence) return;
            var template = document.createElement('template');
            template.innerHTML = html;
            var next = template.content.querySelector('#certificate-search-results');
            if (!next) throw new Error('Please reload this page and sign in again.');
            results.replaceChildren.apply(results, Array.from(next.childNodes));
            status.textContent = results.querySelector('.cert-count').textContent + ' found';
            if (updateHistory !== false) history.replaceState(null, '', url.pathname + url.search);
        } catch (error) {
            if (current !== sequence || error.name === 'AbortError') return;
            status.textContent = error.message;
        } finally {
            if (current === sequence) results.setAttribute('aria-busy', 'false');
        }
    }
    form.addEventListener('input', function (event) {
        if (event.target.name !== 'search') return;
        cancel();
        timer = setTimeout(function () { load(formUrl()); }, 280);
    });
    form.addEventListener('change', function (event) {
        if (event.target.tagName === 'SELECT') load(formUrl());
    });
    form.addEventListener('submit', function (event) { event.preventDefault(); load(formUrl()); });
    results.addEventListener('click', function (event) {
        var link = event.target.closest('.cert-pager a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        var url = new URL(link.href);
        if (url.origin !== location.origin) return;
        event.preventDefault(); load(url);
    });
    window.addEventListener('popstate', function () {
        var url = new URL(location.href);
        ['search', 'certificate_status', 'branch_id'].forEach(function (key) {
            if (form.elements[key]) form.elements[key].value = url.searchParams.get(key) || (key === 'search' ? '' : key === 'branch_id' ? '0' : 'all');
        });
        load(url, false);
    });
})();
