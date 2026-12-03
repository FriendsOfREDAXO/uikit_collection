<?php
/**
 * Seitenleiste (Offcanvas). Vars: id, title, content (HTML), button (Text des Auslösers, optional), flip (bool, rechts),
 * overlay (bool, Standard true), mode ('slide'|'push'|'reveal'|'none'), close_label.
 */
$id = preg_replace('/[^\w-]/', '', (string) ($this->id ?? \FriendsOfRedaxo\UikitCollection\Fragment::id('offcanvas')));
$mode = in_array($this->mode ?? 'slide', ['slide', 'push', 'reveal', 'none'], true) ? $this->mode ?? 'slide' : 'slide';
$close = (string) ($this->close_label ?? 'Schließen');
?>
<?php if (!empty($this->button)): ?>
<button type="button" class="<?= rex_escape((string) ($this->button_class ?? 'uk-button uk-button-default')) ?>" uk-toggle="target: #<?= $id ?>" aria-haspopup="dialog" aria-controls="<?= $id ?>"><?= rex_escape((string) $this->button) ?></button>
<?php endif ?>
<div id="<?= $id ?>" uk-offcanvas="mode: <?= $mode ?>; overlay: <?= ($this->overlay ?? true) ? 'true' : 'false' ?>; flip: <?= ($this->flip ?? false) ? 'true' : 'false' ?>" role="dialog" aria-modal="true"<?= !empty($this->title) ? ' aria-labelledby="' . $id . '-title"' : ' aria-label="' . rex_escape($close) . '"' ?>>
    <div class="uk-offcanvas-bar">
        <button class="uk-offcanvas-close" type="button" uk-close aria-label="<?= rex_escape($close) ?>"></button>
<?php if (!empty($this->title)): ?>
        <h2 class="uk-h4" id="<?= $id ?>-title"><?= rex_escape((string) $this->title) ?></h2>
<?php endif ?>
        <?= $this->content ?? '' ?>
    </div>
</div>
