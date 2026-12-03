<?php
/**
 * Datei hochladen: natives Dateifeld (tastaturbedienbar, Dateiname wird angesagt), erlaubte Typen und Größe als Hinweis,
 * vorhandene Datei mit „Datei löschen“.
 *
 * @var rex_yform_value_upload $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$unique ??= '';
$filename ??= '';
$download_link ??= '';
$error_messages ??= [];
$configuration ??= [];
$extensions = $configuration['allowed_extensions'] ?? ['*'];
$accept = '*' === ($extensions[0] ?? '*') ? '' : '.' . implode(',.', $extensions);
$maxSize = (int) ($configuration['sizes']['max'] ?? 0);

$info = [];
if ('' !== $accept) {
    $info[] = str_replace('{types}', implode(', ', array_map('strtoupper', $extensions)), Form::text('upload_types'));
}
if ($maxSize > 0 && null !== $this->getElement('sizes') && '' !== (string) $this->getElement('sizes')) {
    $info[] = str_replace('{size}', Form::bytes($maxSize), Form::text('upload_size'));
}
$aria = Form::aria($this);
if ([] !== $info) {
    $aria['aria-describedby'] = trim(($aria['aria-describedby'] ?? '') . ' ' . $this->getFieldId() . '-info');
}
$validation = '' === $filename ? Form::validation($this, 'file') : [];
$attributes = $this->getAttributeArray(['class' => 'yf-file', 'id' => $this->getFieldId(), 'type' => 'file', 'name' => $unique] + ('' !== $accept ? ['accept' => $accept] : []) + $aria + $validation, ['required', 'disabled', 'readonly']);
if ('' !== $filename) {
    unset($attributes['required']);
}

$control = '<div class="yf-upload"><input' . rex_string::buildAttributes($attributes) . '>'
    . '<button type="button" class="yf-button yf-button--secondary yf-button--small" data-yf-clear="' . $this->getFieldId() . '">' . rex_escape(Form::text('upload_clear')) . '</button></div>'
    . ([] !== $info ? '<p class="yf-hint" id="' . $this->getFieldId() . '-info">' . rex_escape(implode(' · ', $info)) . '</p>' : '')
    . '<input type="hidden" name="' . $this->getFieldName('unique') . '" value="' . rex_escape($unique) . '">';

if ('' !== $filename) {
    $name = rex_escape($filename);
    if (rex::isBackend() && '' !== $download_link) {
        $name = '<a href="' . $download_link . '">' . $name . '</a>';
    }
    $control .= '<div class="yf-upload-current"><p>' . rex_escape(Form::text('upload_current')) . ' <strong>' . $name . '</strong></p>'
        . '<label class="yf-check" for="' . $this->getFieldId('delete') . '"><input type="checkbox" id="' . $this->getFieldId('delete') . '" name="' . $this->getFieldName('delete') . '" value="1"><span>'
        . rex_escape((string) ($error_messages['delete_file'] ?? Form::text('upload_delete'))) . '</span></label></div>';
}
echo Form::group($this, $control, 'upload');
