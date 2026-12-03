<?php
/**
 * Inhaltsverzeichnis mit Scrollspy. Vars: items (list<{label, id}>, z. B. aus Überschriften), title ('Inhalt'), sticky (bool), class.
 * Barrierefrei: <nav> mit Namen, aktuelle Position per uk-scrollspy-nav sichtbar markiert.
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$title = (string) ($this->title ?? 'Inhalt');
$id = \FriendsOfRedaxo\UikitCollection\Fragment::id('toc');
?>
<nav aria-labelledby="<?= $id ?>" class="<?= rex_escape((string) ($this->class ?? '')) ?>"<?= ($this->sticky ?? false) ? ' uk-sticky="offset: 100; end: true"' : '' ?>>
    <p class="uk-text-bold" id="<?= $id ?>"><?= rex_escape($title) ?></p>
    <ul class="uk-nav uk-nav-default" uk-scrollspy-nav="closest: li; scroll: true">
<?php foreach ($items as $item): ?>
        <li><a href="#<?= rex_escape((string) $item['id']) ?>"><?= rex_escape((string) $item['label']) ?></a></li>
<?php endforeach ?>
    </ul>
</nav>
