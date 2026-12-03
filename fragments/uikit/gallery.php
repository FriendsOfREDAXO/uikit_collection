<?php
/**
 * Galerie mit Lightbox. Vars: images (list<string|{file, alt?, caption?}>), columns (z. B. 'uk-child-width-1-2 uk-child-width-1-4@m'),
 * thumb_type / large_type (Media-Manager-Typen), lightbox (bool, Standard true), gap ('small'|'medium'|'large'), class.
 * Barrierefrei: Liste, Vorschaubilder mit Alternativtext, Link-Name „Bild vergrößern: …“.
 */
use FriendsOfRedaxo\UikitCollection\Media;

$images = array_map(static fn ($i) => is_array($i) ? $i : ['file' => (string) $i], (array) ($this->images ?? []));
if ([] === $images) {
    return;
}
$lightbox = $this->lightbox ?? true;
$cols = (string) ($this->columns ?? 'uk-child-width-1-2 uk-child-width-1-3@s uk-child-width-1-4@m');
$gap = in_array($this->gap ?? 'small', ['small', 'medium', 'large'], true) ? ' uk-grid-' . ($this->gap ?? 'small') : '';
?>
<ul class="<?= rex_escape(trim('uk-list ' . $cols . $gap . ' ' . ($this->class ?? ''))) ?>" uk-grid<?= $lightbox ? ' uk-lightbox="animation: fade"' : '' ?>>
<?php foreach ($images as $img): $alt = Media::alt((string) $img['file'], $img['alt'] ?? null); ?>
    <li>
        <figure class="uk-margin-remove">
<?php if ($lightbox): ?>
            <a class="uk-inline-clip uk-transition-toggle uk-display-block" href="<?= rex_escape(Media::url((string) $img['file'], (string) ($this->large_type ?? ''))) ?>"<?= !empty($img['caption']) ? ' data-caption="' . rex_escape((string) $img['caption']) . '"' : '' ?> aria-label="<?= rex_escape('Bild vergrößern' . ('' !== $alt ? ': ' . $alt : '')) ?>">
                <img src="<?= rex_escape(Media::url((string) $img['file'], (string) ($this->thumb_type ?? ''))) ?>" alt="" loading="lazy" class="uk-transition-scale-up uk-transition-opaque uk-width-1-1">
            </a>
<?php else: ?>
            <img src="<?= rex_escape(Media::url((string) $img['file'], (string) ($this->thumb_type ?? ''))) ?>" alt="<?= rex_escape($alt) ?>" loading="lazy" class="uk-width-1-1">
<?php endif ?>
<?php if (!empty($img['caption'])): ?>
            <figcaption class="uk-text-meta uk-margin-small-top"><?= rex_escape((string) $img['caption']) ?></figcaption>
<?php endif ?>
        </figure>
    </li>
<?php endforeach ?>
</ul>
