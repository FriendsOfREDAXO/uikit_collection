<?php
/**
 * Akkordeon. Vars: items (list<{title, content, open?: bool, id?: string}>), heading ('h2'…'h6', Standard 'h3'),
 * multiple (bool), collapsible (bool, Standard true), class.
 * Barrierefrei: Titel als Überschrift mit Knopf-Rolle (UIkit setzt aria-expanded/-controls), Anker je Eintrag.
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$h = in_array($this->heading ?? 'h3', ['h2', 'h3', 'h4', 'h5', 'h6'], true) ? $this->heading ?? 'h3' : 'h3';
$options = ['toggle: > * > .uk-accordion-title', 'content: > .uk-accordion-content', 'multiple: ' . (($this->multiple ?? false) ? 'true' : 'false'), 'collapsible: ' . (($this->collapsible ?? true) ? 'true' : 'false')];
$active = array_keys(array_filter($items, static fn ($i) => !empty($i['open'])));
if ([] !== $active) {
    $options[] = 'active: ' . (int) $active[0];
}
?>
<ul class="<?= rex_escape(trim('uk-list ' . ($this->class ?? ''))) ?>" uk-accordion="<?= rex_escape(implode('; ', $options)) ?>">
<?php foreach ($items as $i => $item): ?>
    <li<?= isset($item['id']) ? ' id="' . rex_escape($item['id']) . '"' : '' ?>>
        <<?= $h ?> class="uk-margin-remove"><a class="uk-accordion-title" href><?= rex_escape((string) $item['title']) ?></a></<?= $h ?>>
        <div class="uk-accordion-content"><?= $item['content'] ?? '' ?></div>
    </li>
<?php endforeach ?>
</ul>
