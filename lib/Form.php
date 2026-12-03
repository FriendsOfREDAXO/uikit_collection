<?php

namespace FriendsOfRedaxo\UikitCollection;

use rex_i18n;
use rex_response;
use rex_string;

/**
 * uikit_collection – YForm-Vorlagen „uikit3“: gemeinsame Bausteine für Beschriftung, Hinweis, Fehlermeldung am Feld und ARIA.
 * Allgemein gehalten (ohne Projektbezug), Gestaltung in assets/forms/uikit-forms.css (Klassen yf-*), Farben über
 * CSS-Variablen --yf-*. Texte in lang/*.lang, überschreibbar über Form::$texts.
 *
 * Barrierefrei: jedes Feld mit <label>, Hinweis und Fehler per aria-describedby verbunden, aria-invalid bei Fehlern,
 * Fehlerliste mit role="alert" und Sprungmarken zu den Feldern, Fokus nach dem Absenden auf der Fehlerliste.
 */
final class Form
{
    /** @var array<string, string> Texte überschreiben (Standard aus lang/*.lang), z. B. Form::$texts['required'] = '…' */
    public static array $texts = [];

    public static function text(string $key): string
    {
        return self::$texts[$key] ?? \rex_i18n::msg('uikit_collection_form_' . $key);
    }

    /** @return array{hint: string, error: string} */
    public static function messages(object $field): array
    {
        $hint = '' !== (string) $field->getElement('notice') ? rex_i18n::translate((string) $field->getElement('notice'), false) : '';
        $error = isset($field->params['warning_messages'][$field->getId()])
            ? rex_i18n::translate((string) $field->params['warning_messages'][$field->getId()], false)
            : '';

        return ['hint' => $hint, 'error' => $error];
    }

    public static function isInvalid(object $field): bool
    {
        return '' !== trim((string) $field->getWarningClass());
    }

    /**
     * ARIA-Angaben für das Eingabeelement
     *
     * @return array<string, string>
     */
    public static function aria(object $field): array
    {
        $id = (string) $field->getFieldId();
        $messages = self::messages($field);
        $describedBy = [];
        if ('' !== $messages['error']) {
            $describedBy[] = $id . '-error';
        }
        if ('' !== $messages['hint']) {
            $describedBy[] = $id . '-hint';
        }
        $aria = [];
        if (self::isInvalid($field)) {
            $aria['aria-invalid'] = 'true';
        }
        if ([] !== $describedBy) {
            $aria['aria-describedby'] = implode(' ', $describedBy);
        }

        return $aria;
    }

    /**
     * Angaben für die Live-Validierung (uikit-forms.js): Pflichtfeld und E-Mail, Meldungen mit Feldnamen
     *
     * @return array<string, string>
     */
    public static function validation(object $field, string $kind = 'text'): array
    {
        $label = trim((string) preg_replace('~\s*\*\s*$~', '', trim(html_entity_decode(strip_tags((string) $field->getLabel()), ENT_QUOTES))));
        $label = mb_strlen($label) > 60 ? mb_substr($label, 0, 57) . '…' : $label;
        $data = [];
        if (self::isRequired($field)) {
            $data['aria-required'] = 'true';
            $data['data-yf-required'] = str_replace('{label}', $label, self::text('checkbox' === $kind ? 'live_required_check' : 'live_required'));
        }
        $name = strtolower((string) $field->getName());
        if ('text' === $kind && (str_contains($name, 'email') || str_contains($name, 'e_mail') || 'email' === ($field->getElement('type') ?? ''))) {
            $data['data-yf-email'] = self::text('live_email');
        }

        return $data;
    }

    /** Fehler- und Hinweistext unter dem Feld */
    public static function feedback(object $field): string
    {
        $id = (string) $field->getFieldId();
        $messages = self::messages($field);
        $html = '';
        if ('' !== $messages['error']) {
            $html .= '<p class="yf-error" id="' . $id . '-error"><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="7.25" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5v4.25M8 11v.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>' . $messages['error'] . '</p>';
        }
        if ('' !== $messages['hint']) {
            $html .= '<p class="yf-hint" id="' . $id . '-hint">' . $messages['hint'] . '</p>';
        }

        return $html;
    }

    /** Pflichtfeld? (Attribut required oder Sternchen im Label) */
    public static function isRequired(object $field): bool
    {
        return (bool) $field->getElement('required') || str_contains((string) $field->getLabel(), '*');
    }

    /** Wrapper eines Feldes mit Label, Steuerelement und Rückmeldung */
    public static function group(object $field, string $control, string $modifier = ''): string
    {
        $classes = ['yf-field'];
        if ('' !== $modifier) {
            $classes[] = 'yf-field--' . $modifier;
        }
        if (self::isInvalid($field)) {
            $classes[] = 'is-invalid';
        }
        $label = (string) $field->getLabel();

        return '<div class="' . implode(' ', $classes) . '" id="' . $field->getHTMLId() . '">'
            . ('' !== $label ? '<label class="yf-label" for="' . $field->getFieldId() . '">' . self::label($label) . '</label>' : '')
            . $control
            . self::feedback($field)
            . '</div>';
    }

    /**
     * Gruppe mehrerer Steuerelemente (z. B. Tag/Monat/Jahr) als <fieldset> mit <legend>
     */
    public static function fieldset(object $field, string $controls, string $modifier = ''): string
    {
        $classes = ['yf-field', 'yf-group'];
        if ('' !== $modifier) {
            $classes[] = 'yf-field--' . $modifier;
        }
        if (self::isInvalid($field)) {
            $classes[] = 'is-invalid';
        }
        $aria = self::aria($field);
        $label = (string) $field->getLabel();

        return '<fieldset class="' . implode(' ', $classes) . '" id="' . $field->getHTMLId() . '"'
            . (isset($aria['aria-describedby']) ? ' aria-describedby="' . $aria['aria-describedby'] . '"' : '') . '>'
            . ('' !== $label ? '<legend class="yf-label">' . self::label($label) . '</legend>' : '')
            . $controls
            . self::feedback($field)
            . '</fieldset>';
    }

    /**
     * Eingabefeld mit Text davor/danach (YForm „prepend“/„append“, Einheit bei number/integer).
     * Die Texte werden über aria-describedby mit dem Feld verbunden.
     *
     * @param array<string, mixed> $attributes Attribute des <input>
     */
    public static function affix(object $field, array $attributes, string $prepend = '', string $append = ''): string
    {
        $id = (string) $field->getFieldId();
        $describedBy = array_filter(explode(' ', (string) ($attributes['aria-describedby'] ?? '')));
        if ('' !== $prepend) {
            $describedBy[] = $id . '-prepend';
        }
        if ('' !== $append) {
            $describedBy[] = $id . '-append';
        }
        if ([] !== $describedBy) {
            $attributes['aria-describedby'] = implode(' ', $describedBy);
        }
        $input = '<input' . rex_string::buildAttributes($attributes) . '>';
        if ('' === $prepend && '' === $append) {
            return $input;
        }

        return '<div class="yf-affix">'
            . ('' !== $prepend ? '<span class="yf-affix-text" id="' . $id . '-prepend">' . $prepend . '</span>' : '')
            . $input
            . ('' !== $append ? '<span class="yf-affix-text" id="' . $id . '-append">' . $append . '</span>' : '')
            . '</div>';
    }

    /** Lesbare Dateigröße, z. B. 2 MB */
    public static function bytes(int $bytes): string
    {
        foreach (['GB' => 1073741824, 'MB' => 1048576, 'KB' => 1024] as $unit => $size) {
            if ($bytes >= $size) {
                return str_replace('.', ',', (string) round($bytes / $size, 1)) . ' ' . $unit;
            }
        }

        return $bytes . ' B';
    }

    /** Label: Sternchen als Pflichtfeld-Markierung (für Vorleseprogramme ausgeschrieben) */
    public static function label(string $label): string
    {
        $label = (string) preg_replace('~\s*<span class="required">\*</span>~', ' *', $label);
        $label = rtrim($label);
        if (str_ends_with($label, '*')) {
            // Leerzeichen als Entität: YForm entfernt bei choice Leerraum an Tag-Grenzen
            $label = rtrim(substr($label, 0, -1)) . '&#160;<span class="yf-required" aria-hidden="true">*</span><span class="yf-sr">&#32;' . self::text('required') . '</span>';
        }

        return $label;
    }

    /** @param array<string, mixed> $attributes */
    public static function attributes(array $attributes): string
    {
        return rex_string::buildAttributes($attributes);
    }

    /**
     * Fehlerliste über dem Formular
     *
     * @param array<int|string, string> $messages
     * @param array<int|string, string> $targets Feld-IDs je Nachricht (für Sprungmarken)
     */
    public static function errorSummary(array $messages, array $targets, string $formName): string
    {
        if ([] === $messages) {
            return '';
        }
        $id = 'yform-errors-' . preg_replace('/[^\w-]/', '', $formName);
        $items = '';
        foreach ($messages as $key => $message) {
            $target = $targets[$key] ?? '';
            $items .= '<li>' . ('' !== $target ? '<a href="#' . $target . '">' . $message . '</a>' : $message) . '</li>';
        }

        return '<div class="yf-errors" id="' . $id . '" role="alert" tabindex="-1" aria-labelledby="' . $id . '-title">'
            . '<p class="yf-errors-title" id="' . $id . '-title">' . (1 === count($messages) ? self::text('errors_one') : str_replace('{count}', (string) count($messages), self::text('errors_many'))) . '</p>'
            . '<ul>' . $items . '</ul></div>'
            . '<script nonce="' . rex_response::getNonce() . '">(function(){var e=document.getElementById(' . json_encode($id) . ');if(e){e.focus();e.querySelectorAll("a[href^=\'#\']").forEach(function(a){a.addEventListener("click",function(ev){var t=document.getElementById(a.getAttribute("href").slice(1));if(t){ev.preventDefault();t.focus();t.scrollIntoView({block:"center"});}});});}})();</script>';
    }
}
