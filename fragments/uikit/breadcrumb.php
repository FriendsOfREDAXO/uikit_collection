<?php
/**
 * Brotkrumen. Vars: items (list<{label, url}>, letzter Eintrag = aktuelle Seite), label ('Brotkrumen'), class.
 * Tipp: \FriendsOfRedaxo\UikitCollection\Fragment::render('breadcrumb', ['items' => Nav::breadcrumb()]).
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$last = count($items) - 1;
?>
<nav aria-label="<?= rex_escape((string) ($this->label ?? 'Brotkrumen')) ?>" class="<?= rex_escape((string) ($this->class ?? '')) ?>">
    <ul class="uk-breadcrumb">
<?php foreach ($items as $i => $item): ?>
        <li><?= $i === $last ? '<span aria-current="page">' . rex_escape((string) $item['label']) . '</span>' : '<a href="' . rex_escape((string) $item['url']) . '">' . rex_escape((string) $item['label']) . '</a>' ?></li>
<?php endforeach ?>
    </ul>
</nav>
