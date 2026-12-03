<?php
/** @var rex_yform_value_abstract $this Text, E-Mail, Telefon … (Typ über $type oder Attribut) */
$type ??= 'text';
if (!isset($value)) {
    $value = $this->getValue();
}
$attributes = ['class' => 'yf-input', 'name' => $this->getFieldName(), 'type' => $type, 'id' => $this->getFieldId(), 'value' => $value] + \FriendsOfRedaxo\UikitCollection\Form::aria($this) + \FriendsOfRedaxo\UikitCollection\Form::validation($this, 'text');
$attributes = $this->getAttributeElements($attributes, ['placeholder', 'autocomplete', 'pattern', 'required', 'disabled', 'readonly', 'inputmode', 'maxlength']);
echo \FriendsOfRedaxo\UikitCollection\Form::group($this, '<input ' . implode(' ', $attributes) . '>');
