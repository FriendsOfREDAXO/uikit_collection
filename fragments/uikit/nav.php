<?php
/**
 * Navigation (verschachtelt). Vars: items (list<{label, url, active?: bool, current?: bool, children?: list}>),
 * style ('default'|'primary'|'secondary'), accordion (bool: Unterpunkte aufklappbar), label (Name der Navigation), class.
 * Tipp: Nav::fromStructure($startId) liefert die Punkte aus der REDAXO-Struktur.
 * Barrierefrei: <nav> mit Namen, aktuelle Seite mit aria-current, Aufklappen über UIkit (aria-expanded).
 */
$items = (array) ($this->items ?? []);
if ([] === $items) {
    return;
}
$style = in_array($this->style ?? 'default', ['default', 'primary', 'secondary'], true) ? 'uk-nav-' . ($this->style ?? 'default') : 'uk-nav-default';
$accordion = (bool) ($this->accordion ?? false);
$render = static function (array $list, int $level) use (&$render, $accordion): string {
    $html = '';
    foreach ($list as $item) {
        $children = (array) ($item['children'] ?? []);
        $classes = array_filter([!empty($item['active']) ? 'uk-active' : '', $children && $accordion ? 'uk-parent' : '', $children && $accordion && !empty($item['active']) ? 'uk-open' : '']);
        $html .= '<li' . ($classes ? ' class="' . implode(' ', $classes) . '"' : '') . '><a href="' . rex_escape((string) $item['url']) . '"' . (!empty($item['current']) ? ' aria-current="page"' : '') . '>' . rex_escape((string) $item['label']) . '</a>';
        if ($children) {
            $html .= '<ul class="uk-nav-sub">' . $render($children, $level + 1) . '</ul>';
        }
        $html .= '</li>';
    }

    return $html;
};
?>
<nav aria-label="<?= rex_escape((string) ($this->label ?? 'Navigation')) ?>" class="<?= rex_escape((string) ($this->class ?? '')) ?>">
    <ul class="uk-nav <?= $style ?>"<?= $accordion ? ' uk-nav="multiple: true"' : '' ?>><?= $render($items, 0) ?></ul>
</nav>
