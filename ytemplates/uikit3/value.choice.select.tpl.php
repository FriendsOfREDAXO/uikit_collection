<?php
/**
 * @var rex_yform_value_abstract $this
 * @var rex_yform_choice_list $choiceList
 * @var rex_yform_choice_list_view $choiceListView
 */
$elementAttributes ??= [];
$elementAttributes['class'] = trim('yf-input yf-select ' . (is_array($elementAttributes['class'] ?? '') ? implode(' ', $elementAttributes['class']) : ($elementAttributes['class'] ?? '')));
$elementAttributes += \FriendsOfRedaxo\UikitCollection\Form::aria($this) + \FriendsOfRedaxo\UikitCollection\Form::validation($this, 'select');
$option = function (rex_yform_choice_view $view): string {
    return '<option value="' . rex_escape($view->getValue()) . '"' . (in_array($view->getValue(), $this->getValue(), true) ? ' selected' : '') . ' ' . $view->getAttributesAsString() . '>' . $view->getLabel() . '</option>';
};
$html = '<select' . rex_string::buildAttributes($elementAttributes) . '>';
if ($choiceList->getPlaceholder() && !$choiceList->isMultiple()) {
    $html .= '<option value="">' . rex_escape($choiceList->getPlaceholder()) . '</option>';
}
foreach ([$choiceListView->getPreferredChoices(), $choiceListView->getChoices()] as $list) {
    foreach ($list as $view) {
        if ($view instanceof rex_yform_choice_group_view) {
            $html .= '<optgroup label="' . rex_escape($view->getLabel()) . '">';
            foreach ($view->getChoices() as $child) {
                $html .= $option($child);
            }
            $html .= '</optgroup>';
        } else {
            $html .= $option($view);
        }
    }
}
echo \FriendsOfRedaxo\UikitCollection\Form::group($this, $html . '</select>', 'select');
