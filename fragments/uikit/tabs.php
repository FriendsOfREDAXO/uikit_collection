<?php
/**
 * Tabs. Vars: items (list<{title, content}>), active (int), style ('default'|'pill' für Subnav), align ('left'|'center'|'right'), class.
 * Barrierefrei: UIkit setzt tablist/tab/tabpanel; Inhalte bleiben ohne JavaScript untereinander lesbar.
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$id = \FriendsOfRedaxo\UikitCollection\Fragment::id('tabs');
$align = ['center' => ' uk-flex-center', 'right' => ' uk-flex-right'][$this->align ?? ''] ?? '';
$nav = 'pill' === ($this->style ?? '') ? 'uk-subnav uk-subnav-pill' : 'uk-tab';
?>
<div class="<?= rex_escape((string) ($this->class ?? '')) ?>">
    <ul class="<?= $nav . $align ?>" uk-tab="connect: #<?= $id ?>; active: <?= (int) ($this->active ?? 0) ?>">
<?php foreach ($items as $item): ?>
        <li><a href><?= rex_escape((string) $item['title']) ?></a></li>
<?php endforeach ?>
    </ul>
    <div id="<?= $id ?>" class="uk-switcher uk-margin">
<?php foreach ($items as $item): ?>
        <div><?= $item['content'] ?? '' ?></div>
<?php endforeach ?>
    </div>
</div>
