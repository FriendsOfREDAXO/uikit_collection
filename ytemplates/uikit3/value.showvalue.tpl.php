<?php
/**
 * Wert nur anzeigen (showvalue, be_user, uuid …) und unverändert mitsenden
 *
 * @var rex_yform_value_abstract $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$label = (string) $this->getLabel();
$shown = isset($showValue) ? (string) $showValue : (string) $this->getValue();
echo '<div class="yf-field yf-field--static" id="' . $this->getHTMLId() . '">'
    . ('' !== $label ? '<p class="yf-label" id="' . $this->getFieldId() . '-label">' . Form::label($label) . '</p>' : '')
    . '<div class="yf-static"' . ('' !== $label ? ' aria-labelledby="' . $this->getFieldId() . '-label" role="group"' : '') . '>' . ('' === $shown ? '–' : nl2br(rex_escape($shown))) . '</div>'
    . '<input type="hidden" name="' . $this->getFieldName() . '" value="' . rex_escape((string) $this->getValue()) . '">'
    . Form::feedback($this) . '</div>';
