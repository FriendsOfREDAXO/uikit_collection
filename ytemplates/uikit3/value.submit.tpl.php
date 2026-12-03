<?php
/** @var rex_yform_value_submit $this */
$css = '' !== (string) $this->getElement('css_classes') ? explode(',', (string) $this->getElement('css_classes')) : [];
echo '<div class="yf-actions">';
foreach ($labels as $index => $label) {
    $classes = array_filter(['yf-button', $index > 0 ? 'yf-button--secondary' : '', trim($css[$index] ?? '')]);
    echo '<button class="' . implode(' ', $classes) . '" type="submit" name="' . $this->getFieldName() . '" id="' . $this->getFieldId() . '-' . rex_string::normalize($label) . '" value="' . rex_escape($label) . '">' . rex_i18n::translate($label, true) . '</button>';
}
echo '</div>';
