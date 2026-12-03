<?php
/**
 * Auswahl als Kästchen bzw. Optionsfelder – als Gruppe mit <fieldset>/<legend>
 *
 * @var rex_yform_value_abstract $this
 * @var rex_yform_choice_list $choiceList
 * @var rex_yform_choice_list_view $choiceListView
 */
$aria = \FriendsOfRedaxo\UikitCollection\Form::aria($this);
$type = $choiceList->isMultiple() ? 'checkbox' : 'radio';
$items = '';
$render = function (rex_yform_choice_view $view) use (&$items, $aria): void {
    $attributes = $view->getAttributesAsString();
    $items .= '<label class="yf-check"><input' . (in_array($view->getValue(), $this->getValue(), true) ? ' checked' : '')
        . ' value="' . rex_escape($view->getValue()) . '" ' . $attributes . (isset($aria['aria-invalid']) ? ' aria-invalid="true"' : '') . '><span>' . $view->getLabel() . '</span></label>';
};
foreach ([$choiceListView->getPreferredChoices(), $choiceListView->getChoices()] as $list) {
    foreach ($list as $view) {
        if ($view instanceof rex_yform_choice_group_view) {
            foreach ($view->getChoices() as $child) {
                $render($child);
            }
        } else {
            $render($view);
        }
    }
}
$label = (string) $this->getLabel();
echo '<fieldset class="yf-field yf-field--choice' . (\FriendsOfRedaxo\UikitCollection\Form::isInvalid($this) ? ' is-invalid' : '') . '" id="' . $this->getHTMLId() . '"'
    . (isset($aria['aria-describedby']) ? ' aria-describedby="' . $aria['aria-describedby'] . '"' : '') . '>'
    . ('' !== $label ? '<legend class="yf-label">' . \FriendsOfRedaxo\UikitCollection\Form::label($label) . '</legend>' : '')
    . '<div class="yf-checks yf-checks--' . $type . '">' . $items . '</div>'
    . \FriendsOfRedaxo\UikitCollection\Form::feedback($this) . '</fieldset>';
