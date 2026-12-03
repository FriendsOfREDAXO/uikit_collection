/* YForm-Formulare (Vorlagen „uikit3“): Live-Validierung, barrierefrei.
   - prüft beim Verlassen eines Feldes (blur), nicht bei jedem Tastendruck; nach einem Fehler sofort beim Tippen erneut
   - Meldung direkt am Feld (p.yf-error, per aria-describedby verbunden), aria-invalid
   - beim Absenden: Fokus ins erste fehlerhafte Feld, sonst wie gewohnt (der Server prüft zusätzlich)
   Regeln aus den Vorlagen: data-yf-required (Meldung), data-yf-email (Meldung) */
(function () {
    'use strict';
    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function fieldOf(el) { return el.closest('.yf-field'); }

    function isEmpty(el) {
        if (el.type === 'checkbox' || el.type === 'radio') {
            var group = el.form ? el.form.querySelectorAll('input[name="' + CSS.escape(el.name) + '"]') : [el];
            return !Array.prototype.some.call(group, function (i) { return i.checked; });
        }
        return el.value.trim() === '';
    }

    function message(el) {
        if (el.hasAttribute('data-yf-required') && isEmpty(el)) return el.getAttribute('data-yf-required');
        if (el.hasAttribute('data-yf-email') && el.value.trim() !== '' && !EMAIL.test(el.value.trim())) return el.getAttribute('data-yf-email');
        return '';
    }

    function setError(el, text) {
        var field = fieldOf(el);
        if (!field) return;
        var id = el.id + '-error';
        var box = document.getElementById(id);
        var described = (el.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
        if (text) {
            if (!box) {
                box = document.createElement('p');
                box.className = 'yf-error';
                box.id = id;
                var hint = field.querySelector('.yf-hint');
                field.insertBefore(box, hint || null);
            }
            box.innerHTML = '<svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="7.25" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5v4.25M8 11v.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
            box.appendChild(document.createTextNode(text));
            if (described.indexOf(id) === -1) described.unshift(id);
            el.setAttribute('aria-invalid', 'true');
            field.classList.add('is-invalid');
        } else {
            if (box) box.remove();
            described = described.filter(function (d) { return d !== id; });
            el.removeAttribute('aria-invalid');
            field.classList.remove('is-invalid');
        }
        if (described.length) el.setAttribute('aria-describedby', described.join(' ')); else el.removeAttribute('aria-describedby');
    }

    function check(el) {
        var text = message(el);
        setError(el, text);
        return !text;
    }

    function init(form) {
        if (form.dataset.yfLive) return;
        form.dataset.yfLive = '1';
        form.noValidate = true; // eigene, zugängliche Meldungen statt Browser-Blasen
        var controls = form.querySelectorAll('[data-yf-required], [data-yf-email]');
        controls.forEach(function (el) {
            el.addEventListener('blur', function () { check(el); });
            el.addEventListener('change', function () { check(el); });
            el.addEventListener('input', function () { if (el.getAttribute('aria-invalid') === 'true') check(el); });
        });
        form.addEventListener('submit', function (event) {
            var first = null;
            controls.forEach(function (el) { if (!check(el) && !first) first = el; });
            if (first) {
                event.preventDefault();
                first.focus();
                first.scrollIntoView({ block: 'center' });
            }
        });
    }

    function scan() { document.querySelectorAll('form.rex-yform').forEach(init); }
    if (document.readyState !== 'loading') scan(); else document.addEventListener('DOMContentLoaded', scan);
})();
