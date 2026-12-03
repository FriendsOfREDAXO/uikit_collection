<?php
/**
 * Relation als Auswahlliste (Typ 0 einzeln, 1 mehrfach) im Formular-Stil.
 * Die Popup- und Inline-Varianten (Typ 2–5) sind Backend-Widgets und kommen aus der Bootstrap-Vorlage von YForm.
 *
 * @var rex_yform_value_be_manager_relation $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$options ??= [];
$link ??= '';
$valueName ??= '';

if ($this->getRelationType() >= 2) {
    include rex_path::addon('yform', 'ytemplates/bootstrap/value.be_manager_relation.tpl.php');
    return;
}

$multiple = 1 === $this->getRelationType();
$attributes = $this->getAttributeArray(['class' => 'yf-input yf-select', 'id' => $this->getFieldId(), 'name' => $this->getFieldName() . ($multiple ? '[]' : '')]
    + ($multiple ? ['multiple' => 'multiple', 'size' => $this->getRelationSize()] : [])
    + Form::aria($this) + Form::validation($this, 'select'), ['required', 'readonly', 'disabled']);
$selected = array_map('strval', (array) $this->getValue());
$html = '<select' . rex_string::buildAttributes($attributes) . '>';
foreach ($options as $option) {
    $html .= '<option value="' . rex_escape((string) $option['id']) . '"' . (in_array((string) $option['id'], $selected, true) ? ' selected' : '') . '>' . rex_escape((string) $option['name']) . '</option>';
}
echo Form::group($this, $html . '</select>', $multiple ? 'multiple' : 'select');
