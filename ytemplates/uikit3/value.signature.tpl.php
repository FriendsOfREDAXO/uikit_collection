<?php
/**
 * Unterschrift auf einer Zeichenfläche (Maus, Stift, Finger). Pointer Events, scharf auf hochauflösenden Displays,
 * Löschen ohne confirm(), Hinweis für Vorleseprogramme. Ergebnis als Data-URL im versteckten Feld.
 *
 * @var rex_yform_value_signature $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$value ??= $this->getValue();
$id = $this->getFieldId();
$attributes = $this->getAttributeArray(['type' => 'hidden', 'name' => $this->getFieldName(), 'id' => $id . '-data', 'value' => $value], ['required', 'disabled', 'readonly']);
unset($attributes['required']);
$label = (string) $this->getLabel();

echo '<div class="yf-field yf-field--signature' . (Form::isInvalid($this) ? ' is-invalid' : '') . '" id="' . $this->getHTMLId() . '">'
    . ('' !== $label ? '<p class="yf-label" id="' . $id . '-label">' . Form::label($label) . '</p>' : '')
    . '<div class="yf-signature" data-yf-signature="' . $id . '">'
    . '<canvas id="' . $id . '" role="img" tabindex="0" aria-labelledby="' . $id . '-label" aria-describedby="' . $id . '-help' . (Form::isInvalid($this) ? ' ' . $id . '-error' : '') . '"></canvas>'
    . ('' !== (string) $value ? '<img src="' . rex_escape((string) $value) . '" alt="" class="yf-signature-previous">' : '')
    . '</div>'
    . '<input' . rex_string::buildAttributes($attributes) . '>'
    . '<div class="yf-signature-bar"><p class="yf-hint" id="' . $id . '-help">' . rex_escape(Form::text('signature_help')) . '</p>'
    . '<button type="button" class="yf-button yf-button--secondary yf-button--small" data-yf-signature-clear="' . $id . '">' . rex_escape(Form::text('signature_clear')) . '</button></div>'
    . Form::feedback($this) . '</div>';
