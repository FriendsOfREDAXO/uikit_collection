<?php
/**
 * Dialog (Modal). Vars: id (Pflicht für den Auslöser), title, content (HTML), button (Text des Auslöse-Knopfs, optional),
 * button_class ('uk-button uk-button-default'), size ('default'|'container'|'full'), close_label ('Schließen').
 * Barrierefrei: role="dialog", aria-modal, aria-labelledby; UIkit hält den Fokus im Dialog und gibt ihn zurück.
 */
$id = preg_replace('/[^\w-]/', '', (string) ($this->id ?? \FriendsOfRedaxo\UikitCollection\Fragment::id('modal')));
$size = ['container' => ' uk-modal-container', 'full' => ' uk-modal-full'][$this->size ?? ''] ?? '';
$close = (string) ($this->close_label ?? 'Schließen');
?>
<?php if (!empty($this->button)): ?>
<button type="button" class="<?= rex_escape((string) ($this->button_class ?? 'uk-button uk-button-default')) ?>" uk-toggle="target: #<?= $id ?>" aria-haspopup="dialog" aria-controls="<?= $id ?>"><?= rex_escape((string) $this->button) ?></button>
<?php endif ?>
<div id="<?= $id ?>" class="<?= 'uk-flex-top' . $size ?>" uk-modal role="dialog" aria-modal="true"<?= !empty($this->title) ? ' aria-labelledby="' . $id . '-title"' : ' aria-label="' . rex_escape($close) . '"' ?>>
    <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
        <button class="uk-modal-close-default" type="button" uk-close aria-label="<?= rex_escape($close) ?>"></button>
<?php if (!empty($this->title)): ?>
        <h2 class="uk-modal-title" id="<?= $id ?>-title"><?= rex_escape((string) $this->title) ?></h2>
<?php endif ?>
        <?= $this->content ?? '' ?>
    </div>
</div>
