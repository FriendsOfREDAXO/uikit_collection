<?php
/**
 * Zurücksetzen-Knopf – als zweitrangiger Knopf gestaltet
 *
 * @var rex_yform_value_abstract $this
 */
$extra = trim((string) $this->getElement(4));
echo '<div class="yf-actions"><button type="reset" class="yf-button yf-button--secondary' . ('' !== $extra ? ' ' . rex_escape($extra) : '') . '" id="' . $this->getFieldId() . '" value="' . rex_escape((string) $this->getValue()) . '">'
    . rex_escape(rex_i18n::translate((string) $this->getValue())) . '</button></div>';
