<?php
/**
 * Schreibgeschützte Anzeige eines Wertes (Felder, die nicht bearbeitet werden dürfen)
 *
 * @var rex_yform_value_abstract $this
 */
use FriendsOfRedaxo\UikitCollection\Form;

$value ??= $this->getValue() ?? '';
$options ??= [];
$download_link ??= '';
$prepend ??= '';

if ('' != $download_link) {
    $value = '<a href="' . $download_link . '">' . rex_escape($filename ?? 'Download') . '</a>';
} elseif (is_array($value)) {
    $labels = array_map(static fn ($v) => rex_escape((string) ($options[$v] ?? $v)), $value);
    $value = match (count($labels)) {
        0 => '–',
        1 => reset($labels),
        default => '<ul class="yf-static-list"><li>' . implode('</li><li>', $labels) . '</li></ul>',
    };
} else {
    $value = '' === (string) $value ? '–' : nl2br(rex_escape(trim($prepend . ' ' . $value)));
}
$label = (string) $this->getLabel();
echo '<div class="yf-field yf-field--static" id="' . $this->getHTMLId() . '">'
    . ('' !== $label ? '<p class="yf-label" id="' . $this->getFieldId() . '-label">' . Form::label($label) . '</p>' : '')
    . '<div class="yf-static"' . ('' !== $label ? ' aria-labelledby="' . $this->getFieldId() . '-label" role="group"' : '') . '>' . $value . '</div>'
    . Form::feedback($this) . '</div>';
