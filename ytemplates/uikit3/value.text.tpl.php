<?php
/**
 * Text, E-Mail, Passwort, Zahl, Datum als Eingabefeld … (Typ über $type oder Attribut), mit Text davor/danach
 *
 * @var rex_yform_value_abstract $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$type ??= 'text';
$prepend ??= '';
$append ??= '';
if (!isset($value)) {
    $value = $this->getValue();
}
$attributes = ['class' => 'yf-input', 'name' => $this->getFieldName(), 'type' => $type, 'id' => $this->getFieldId(), 'value' => $value]
    + Form::aria($this) + Form::validation($this, 'text');
$attributes = $this->getAttributeArray($attributes, ['placeholder', 'autocomplete', 'pattern', 'required', 'disabled', 'readonly', 'inputmode', 'maxlength', 'minlength', 'min', 'max', 'step', 'size', 'list', 'spellcheck', 'autofocus']);
if (isset($attributes['readonly']) || !$this->isEditable()) {
    unset($attributes['data-yf-required'], $attributes['data-yf-email']);
}
echo Form::group($this, Form::affix($this, $attributes, (string) $prepend, (string) $append), 'number' === ($attributes['type'] ?? '') || 'date' === ($attributes['type'] ?? '') ? 'short' : '');
