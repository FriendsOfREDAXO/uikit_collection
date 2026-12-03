<?php
/** @var rex_yform_value_select $this */
$attributes = ['class' => 'yf-input yf-select', 'id' => $this->getFieldId()] + \FriendsOfRedaxo\UikitCollection\Form::aria($this) + \FriendsOfRedaxo\UikitCollection\Form::validation($this, 'select');
$attributes['name'] = $multiple ? $this->getFieldName() . '[]' : $this->getFieldName();
if ($multiple) {
    $attributes['multiple'] = 'multiple';
}
if ($size > 1) {
    $attributes['size'] = $size;
}
$attributes = $this->getAttributeElements($attributes, ['autocomplete', 'required', 'disabled']);
$html = '<select ' . implode(' ', $attributes) . '>';
foreach ($options as $key => $label) {
    $html .= '<option value="' . rex_escape((string) $key) . '"' . (in_array((string) $key, (array) $this->getValue(), true) ? ' selected' : '') . '>' . $this->getLabelStyle($label) . '</option>';
}
echo \FriendsOfRedaxo\UikitCollection\Form::group($this, $html . '</select>', 'select');
