<?php
/**
 * Karte. Vars: title, text (HTML), image (Mediendatei oder URL), image_type (Media-Manager-Typ), alt,
 * link, link_text (sichtbarer Text; ohne: ganze Karte verlinkt über den Titel), meta, badge,
 * style ('default'|'primary'|'secondary'|'muted'), heading ('h2'…'h4', Standard 'h3'), hover (bool), class.
 * Barrierefrei: ganze Karte klickbar über einen einzigen Link im Titel (kein verschachtelter Link), Bild ohne doppelte Ansage.
 */
use FriendsOfRedaxo\UikitCollection\Media;

$h = in_array($this->heading ?? 'h3', ['h2', 'h3', 'h4', 'h5'], true) ? $this->heading ?? 'h3' : 'h3';
$style = in_array($this->style ?? 'default', ['default', 'primary', 'secondary'], true) ? 'uk-card-' . ($this->style ?? 'default') : 'uk-card-default uk-background-muted';
$link = (string) ($this->link ?? '');
$linkText = (string) ($this->link_text ?? '');
$stretched = '' !== $link && '' === $linkText;
$image = (string) ($this->image ?? '');
$title = rex_escape((string) ($this->title ?? ''));
?>
<article class="<?= rex_escape(trim('uk-card ' . $style . (($this->hover ?? $stretched) ? ' uk-card-hover' : '') . ($stretched ? ' uk-position-relative' : '') . ' ' . ($this->class ?? ''))) ?>">
<?php if ('' !== $image): ?>
    <div class="uk-card-media-top"><img src="<?= rex_escape(Media::url($image, (string) ($this->image_type ?? ''))) ?>" alt="<?= rex_escape($stretched ? '' : Media::alt($image, $this->alt ?? null)) ?>" loading="lazy" class="uk-width-1-1"></div>
<?php endif ?>
    <div class="uk-card-body">
<?php if (!empty($this->badge)): ?>
        <div class="uk-card-badge uk-label"><?= rex_escape((string) $this->badge) ?></div>
<?php endif ?>
<?php if ('' !== $title): ?>
        <<?= $h ?> class="uk-card-title"><?= $stretched ? '<a class="uk-link-reset" href="' . rex_escape($link) . '">' . $title . '<span class="uk-position-cover" aria-hidden="true"></span></a>' : $title ?></<?= $h ?>>
<?php endif ?>
<?php if (!empty($this->meta)): ?>
        <p class="uk-text-meta uk-margin-remove-top"><?= rex_escape((string) $this->meta) ?></p>
<?php endif ?>
        <?= $this->text ?? '' ?>
<?php if ('' !== $link && '' !== $linkText): ?>
        <p><a class="uk-button uk-button-text" href="<?= rex_escape($link) ?>"><?= rex_escape($linkText) ?></a></p>
<?php endif ?>
    </div>
</article>
