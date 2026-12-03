<?php
/**
 * Slideshow. Vars: slides (list<string|{file, alt?, caption?, link?}>), image_type, ratio ('16:9'), autoplay (bool, Standard false),
 * label (Name der Region, Standard „Bildergalerie“), class.
 * Barrierefrei: kein Autoplay als Standard (WCAG 2.2.2), Pause bei Fokus/Maus, beschriftete Vor/Zurück-Knöpfe, Punktnavigation.
 */
use FriendsOfRedaxo\UikitCollection\Media;

$slides = array_map(static fn ($s) => is_array($s) ? $s : ['file' => (string) $s], (array) ($this->slides ?? []));
if ([] === $slides) {
    return;
}
$ratio = preg_match('/^\d+:\d+$/', (string) ($this->ratio ?? '')) ? (string) $this->ratio : '16:9';
$opts = 'ratio: ' . $ratio . '; animation: slide' . (($this->autoplay ?? false) ? '; autoplay: true; pause-on-hover: true' : '');
?>
<div class="<?= rex_escape(trim('uk-position-relative uk-visible-toggle ' . ($this->class ?? ''))) ?>" tabindex="-1" uk-slideshow="<?= $opts ?>" role="region" aria-roledescription="carousel" aria-label="<?= rex_escape((string) ($this->label ?? 'Bildergalerie')) ?>">
    <ul class="uk-slideshow-items">
<?php foreach ($slides as $n => $s): ?>
        <li aria-roledescription="slide" aria-label="<?= ($n + 1) . ' von ' . count($slides) ?>">
            <img src="<?= rex_escape(Media::url((string) $s['file'], (string) ($this->image_type ?? ''))) ?>" alt="<?= rex_escape(Media::alt((string) $s['file'], $s['alt'] ?? null)) ?>" uk-cover>
<?php if (!empty($s['caption'])): ?>
            <div class="uk-overlay uk-overlay-primary uk-position-bottom uk-text-center"><p class="uk-margin-remove"><?= !empty($s['link']) ? '<a class="uk-link-reset" href="' . rex_escape((string) $s['link']) . '">' . rex_escape((string) $s['caption']) . '</a>' : rex_escape((string) $s['caption']) ?></p></div>
<?php endif ?>
        </li>
<?php endforeach ?>
    </ul>
    <button type="button" class="uk-position-center-left uk-position-small uk-slidenav-large" uk-slidenav-previous uk-slideshow-item="previous" aria-label="Vorheriges Bild"></button>
    <button type="button" class="uk-position-center-right uk-position-small uk-slidenav-large" uk-slidenav-next uk-slideshow-item="next" aria-label="Nächstes Bild"></button>
    <ul class="uk-slideshow-nav uk-dotnav uk-flex-center uk-margin"></ul>
</div>
