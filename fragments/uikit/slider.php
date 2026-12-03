<?php
/**
 * Slider (mehrere Elemente nebeneinander). Vars: items (list<string HTML>), widths ('uk-child-width-1-2@s uk-child-width-1-3@m'),
 * gap ('small'|'medium'), label (Name der Region), finite (bool), class.
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$gap = in_array($this->gap ?? 'medium', ['small', 'medium', 'large'], true) ? ' uk-grid-' . ($this->gap ?? 'medium') : '';
?>
<div class="<?= rex_escape(trim('uk-slider-container-offset ' . ($this->class ?? ''))) ?>" uk-slider="finite: <?= ($this->finite ?? true) ? 'true' : 'false' ?>" role="region" aria-roledescription="carousel" aria-label="<?= rex_escape((string) ($this->label ?? 'Inhalte')) ?>">
    <div class="uk-position-relative uk-visible-toggle" tabindex="-1">
        <div class="uk-slider-container">
            <ul class="uk-slider-items <?= rex_escape((string) ($this->widths ?? 'uk-child-width-1-2@s uk-child-width-1-3@m')) . $gap ?>" uk-grid>
<?php foreach ($items as $item): ?>
                <li><?= $item ?></li>
<?php endforeach ?>
            </ul>
        </div>
        <button type="button" class="uk-position-center-left-out uk-position-small" uk-slidenav-previous uk-slider-item="previous" aria-label="Zurück"></button>
        <button type="button" class="uk-position-center-right-out uk-position-small" uk-slidenav-next uk-slider-item="next" aria-label="Weiter"></button>
    </div>
    <ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>
</div>
