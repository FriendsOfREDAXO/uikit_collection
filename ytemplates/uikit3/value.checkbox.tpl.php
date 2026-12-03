<?php
/** @var rex_yform_value_checkbox $this Einzelnes Kästchen, z. B. Einwilligung */
$attributes = ['type' => 'checkbox', 'id' => $this->getFieldId(), 'name' => $this->getFieldName(), 'value' => 1, 'class' => 'yf-checkbox'] + \FriendsOfRedaxo\UikitCollection\Form::aria($this) + \FriendsOfRedaxo\UikitCollection\Form::validation($this, 'checkbox');
if (1 == $value) {
    $attributes['checked'] = 'checked';
}
$attributes = $this->getAttributeElements($attributes, ['required', 'disabled', 'autofocus']);
echo '<div class="yf-field yf-field--checkbox' . (\FriendsOfRedaxo\UikitCollection\Form::isInvalid($this) ? ' is-invalid' : '') . '" id="' . $this->getHTMLId() . '">'
    . '<label class="yf-check" for="' . $this->getFieldId() . '"><input ' . implode(' ', $attributes) . '><span>' . \FriendsOfRedaxo\UikitCollection\Form::label((string) $this->getLabel()) . '</span></label>'
    . \FriendsOfRedaxo\UikitCollection\Form::feedback($this) . '</div>';
