/* UIkit Collection Neo – Komponenten, die UIkit fehlen. Ohne Abhängigkeiten, barrierefrei, über data-Attribute:
   - <select data-uk-combobox>            Auswahl mit Live-Suche (einfach und mehrfach), ARIA-Combobox-Muster
   - <textarea|input data-uk-counter>     Zeichenzähler (mit maxlength), Ansage kurz vor dem Limit
   - <input type="password" data-uk-password-toggle>  Passwort anzeigen/verbergen
   - <input type="checkbox" class="ukn-switch">       Schalter (role="switch")
   Neu eingefügte Inhalte: UikitNeo.init(container) */
(function () {
    'use strict';
    var uid = 0;
    var t = {
        search: document.documentElement.lang === 'en' ? 'Search' : 'Suchen',
        results: document.documentElement.lang === 'en' ? '{n} results' : '{n} Treffer',
        none: document.documentElement.lang === 'en' ? 'No results' : 'Keine Treffer',
        remove: document.documentElement.lang === 'en' ? 'Remove {x}' : '{x} entfernen',
        show: document.documentElement.lang === 'en' ? 'Show password' : 'Passwort anzeigen',
        chars: document.documentElement.lang === 'en' ? '{n} of {max} characters' : '{n} von {max} Zeichen',
        left: document.documentElement.lang === 'en' ? '{n} characters left' : 'Noch {n} Zeichen'
    };
    function fmt(s, o) { return s.replace(/\{(\w+)\}/g, function (_, k) { return o[k]; }); }
    function el(tag, attrs, text) {
        var e = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) { e.setAttribute(k, attrs[k]); });
        if (text != null) e.textContent = text;
        return e;
    }

    // --- Combobox ---------------------------------------------------------
    function combobox(select) {
        if (select.dataset.ukComboboxReady) return;
        select.dataset.ukComboboxReady = '1';
        var multiple = select.multiple;
        var id = 'ukn-cb-' + (++uid);
        var wrap = el('div', { class: 'ukn-combobox' + (multiple ? ' ukn-combobox--multiple' : '') });
        var chips = el('ul', { class: 'ukn-chips', 'aria-label': select.getAttribute('aria-label') || '' });
        var input = el('input', {
            type: 'text', class: (select.className || 'uk-input').replace(/\buk-select\b/, 'uk-input') + ' ukn-combobox-input', id: id + '-input',
            role: 'combobox', 'aria-expanded': 'false', 'aria-controls': id + '-list', 'aria-autocomplete': 'list', autocomplete: 'off',
            placeholder: select.getAttribute('data-placeholder') || t.search
        });
        ['aria-invalid', 'aria-describedby', 'aria-required'].forEach(function (a) { if (select.hasAttribute(a)) input.setAttribute(a, select.getAttribute(a)); });
        var list = el('ul', { class: 'ukn-listbox', id: id + '-list', role: 'listbox', hidden: '' });
        if (multiple) list.setAttribute('aria-multiselectable', 'true');
        var status = el('div', { class: 'ukn-sr', role: 'status', 'aria-live': 'polite' });
        // Label des Selects auf das Eingabefeld umhängen
        var label = select.id ? document.querySelector('label[for="' + CSS.escape(select.id) + '"]') : null;
        if (label) { label.setAttribute('for', input.id); input.setAttribute('aria-labelledby', label.id || (label.id = id + '-label')); list.setAttribute('aria-labelledby', label.id); }
        select.classList.add('ukn-hidden');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        select.parentNode.insertBefore(wrap, select);
        if (multiple) wrap.appendChild(chips);
        wrap.appendChild(input);
        wrap.appendChild(list);
        wrap.appendChild(status);
        wrap.appendChild(select);

        var options = Array.prototype.filter.call(select.options, function (o) { return o.value !== '' || !multiple; });
        var active = -1;
        var visible = [];

        function selectedLabel() { var o = select.options[select.selectedIndex]; return o && o.value !== '' ? o.text.trim() : ''; }
        function renderChips() {
            if (!multiple) return;
            chips.innerHTML = '';
            Array.prototype.forEach.call(select.selectedOptions, function (o) {
                var li = el('li', { class: 'ukn-chip' });
                li.appendChild(el('span', {}, o.text.trim()));
                var b = el('button', { type: 'button', class: 'ukn-chip-remove', 'aria-label': fmt(t.remove, { x: o.text.trim() }) }, '×');
                b.addEventListener('click', function () { o.selected = false; changed(); input.focus(); });
                li.appendChild(b);
                chips.appendChild(li);
            });
        }
        function changed() {
            select.dispatchEvent(new Event('change', { bubbles: true }));
            renderChips();
            if (!multiple) input.value = selectedLabel();
        }
        function render(query) {
            var q = (query || '').trim().toLowerCase();
            list.innerHTML = '';
            visible = options.filter(function (o) { return !q || o.text.toLowerCase().indexOf(q) !== -1; });
            visible.forEach(function (o, i) {
                var li = el('li', { role: 'option', id: id + '-opt-' + i, class: 'ukn-option', 'aria-selected': o.selected ? 'true' : 'false' });
                var text = o.text.trim(), at = q ? text.toLowerCase().indexOf(q) : -1;
                if (at >= 0) { li.appendChild(document.createTextNode(text.slice(0, at))); li.appendChild(el('mark', {}, text.slice(at, at + q.length))); li.appendChild(document.createTextNode(text.slice(at + q.length))); } else li.textContent = text;
                if (o.disabled) li.setAttribute('aria-disabled', 'true');
                li.addEventListener('mousedown', function (e) { e.preventDefault(); choose(i); });
                list.appendChild(li);
            });
            if (!visible.length) list.appendChild(el('li', { class: 'ukn-option ukn-option--empty', role: 'option', 'aria-disabled': 'true' }, t.none));
            status.textContent = visible.length ? fmt(t.results, { n: visible.length }) : t.none;
            setActive(visible.length ? 0 : -1);
        }
        function setActive(i) {
            active = i;
            Array.prototype.forEach.call(list.children, function (li, n) { li.classList.toggle('ukn-active', n === i); });
            if (i >= 0 && list.children[i]) { input.setAttribute('aria-activedescendant', list.children[i].id); list.children[i].scrollIntoView({ block: 'nearest' }); }
            else input.removeAttribute('aria-activedescendant');
        }
        function open() { if (list.hidden) { list.hidden = false; input.setAttribute('aria-expanded', 'true'); render(multiple ? input.value : ''); } }
        function close() { list.hidden = true; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); if (!multiple) input.value = selectedLabel(); else input.value = ''; }
        function choose(i) {
            var o = visible[i];
            if (!o || o.disabled) return;
            if (multiple) { o.selected = !o.selected; changed(); render(input.value); setActive(i); }
            else { o.selected = true; changed(); close(); }
        }
        input.addEventListener('focus', function () { if (!multiple) input.select(); });
        input.addEventListener('click', open);
        input.addEventListener('input', function () { list.hidden = false; input.setAttribute('aria-expanded', 'true'); render(input.value); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); if (list.hidden) open(); else setActive(Math.min(active + 1, visible.length - 1)); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(Math.max(active - 1, 0)); }
            else if (e.key === 'Enter' && !list.hidden) { e.preventDefault(); choose(active); }
            else if (e.key === 'Escape') { if (!list.hidden) { e.preventDefault(); close(); } }
            else if (e.key === 'Backspace' && multiple && input.value === '' && select.selectedOptions.length) { var last = select.selectedOptions[select.selectedOptions.length - 1]; last.selected = false; changed(); }
        });
        input.addEventListener('blur', function () { setTimeout(close, 120); });
        renderChips();
        if (!multiple) input.value = selectedLabel();
    }

    // --- Zeichenzähler ------------------------------------------------------
    function counter(field) {
        if (field.dataset.ukCounterReady) return;
        field.dataset.ukCounterReady = '1';
        var max = parseInt(field.getAttribute('maxlength') || field.getAttribute('data-uk-counter'), 10);
        if (!max) return;
        var out = el('p', { class: 'ukn-counter uk-text-meta', id: (field.id || ('ukn-c-' + (++uid))) + '-count', 'aria-hidden': 'true' });
        var live = el('div', { class: 'ukn-sr', role: 'status', 'aria-live': 'polite' });
        field.insertAdjacentElement('afterend', out);
        out.insertAdjacentElement('afterend', live);
        var last = null;
        function update() {
            var n = field.value.length, left = max - n;
            out.textContent = fmt(t.chars, { n: n, max: max });
            out.classList.toggle('ukn-counter--warn', left <= Math.max(10, max * 0.1));
            var step = left <= 0 ? 0 : left <= 10 ? 10 : left <= 20 ? 20 : null;
            if (step !== last) { live.textContent = step === null ? '' : fmt(t.left, { n: left }); last = step; }
        }
        field.addEventListener('input', update);
        update();
    }

    // --- Passwort anzeigen --------------------------------------------------
    function passwordToggle(input) {
        if (input.dataset.ukPasswordReady) return;
        input.dataset.ukPasswordReady = '1';
        var wrap = el('div', { class: 'ukn-password' });
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);
        var btn = el('button', { type: 'button', class: 'ukn-password-toggle', 'aria-pressed': 'false', 'aria-label': t.show, title: t.show });
        btn.innerHTML = '<svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M1.5 10S4.5 4 10 4s8.5 6 8.5 6-3 6-8.5 6S1.5 10 1.5 10Z" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="2.8" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>';
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
        wrap.appendChild(btn);
    }

    // --- Schalter -------------------------------------------------------------
    function toggleSwitch(box) { box.setAttribute('role', 'switch'); }

    function init(root) {
        root = root || document;
        root.querySelectorAll('select[data-uk-combobox]').forEach(combobox);
        root.querySelectorAll('[data-uk-counter]').forEach(counter);
        root.querySelectorAll('input[type="password"][data-uk-password-toggle]').forEach(passwordToggle);
        root.querySelectorAll('input[type="checkbox"].ukn-switch').forEach(toggleSwitch);
    }
    window.UikitNeo = { init: init };
    if (document.readyState !== 'loading') init(); else document.addEventListener('DOMContentLoaded', function () { init(); });
})();
