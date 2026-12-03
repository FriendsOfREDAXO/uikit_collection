<?php
/**
 * Seitennavigation für rex_pager. Vars: pager (rex_pager), urlprovider (rex_url_provider_interface), label ('Seiten').
 * Barrierefrei: <nav> mit Namen, aktuelle Seite mit aria-current, Vor/Zurück beschriftet, Symbole ausgeblendet.
 */
/** @var rex_pager $pager */
$pager = $this->pager;
/** @var rex_url_provider_interface $urlProvider */
$urlProvider = $this->urlprovider;
if (!$pager || $pager->getRowCount() <= $pager->getRowsPerPage()) {
    return;
}
$firstPage = $pager->getFirstPage();
$lastPage = $pager->getLastPage();
$from = max($firstPage + 1, $pager->getCurrentPage() - 3);
$to = min($lastPage - 1, $from + 6);
$from = max($firstPage + 1, $to - 6);
$from = $firstPage + 2 == $from ? $firstPage + 1 : $from;
$to = $lastPage - 2 == $to ? $lastPage - 1 : $to;
$url = static fn (int $page): string => rex_escape($urlProvider->getUrl([$pager->getCursorName() => $pager->getCursor($page)]));
$item = static function (int $page) use ($pager, $url): string {
    $active = $pager->isActivePage($page);

    return '<li' . ($active ? ' class="uk-active"' : '') . '><a href="' . $url($page) . '"' . ($active ? ' aria-current="page"' : '') . '><span class="uk-hidden-visually">' . rex_escape(rex_i18n::msg('uikit_collection_pagination_page')) . ' </span>' . ($page + 1) . '</a></li>';
};
$prev = rex_i18n::msg('uikit_collection_pagination_prev');
$next = rex_i18n::msg('uikit_collection_pagination_next');
?>
<nav aria-label="<?= rex_escape((string) ($this->label ?? rex_i18n::msg('uikit_collection_pagination_label'))) ?>">
    <ul class="uk-pagination uk-flex-center" uk-margin>
<?php if (!$pager->isActivePage($firstPage)): ?>
        <li><a href="<?= $url($pager->getPrevPage()) ?>" title="<?= rex_escape($prev) ?>"><span uk-pagination-previous aria-hidden="true"></span><span class="uk-hidden-visually"><?= rex_escape($prev) ?></span></a></li>
<?php endif ?>
        <?= $item($firstPage) ?>
<?php if ($from > $firstPage + 1): ?><li class="uk-disabled" aria-hidden="true"><span>…</span></li><?php endif ?>
<?php for ($page = $from; $page <= $to; ++$page): ?><?= $item($page) ?><?php endfor ?>
<?php if ($to < $lastPage - 1): ?><li class="uk-disabled" aria-hidden="true"><span>…</span></li><?php endif ?>
        <?= $item($lastPage) ?>
<?php if (!$pager->isActivePage($lastPage)): ?>
        <li><a href="<?= $url($pager->getNextPage()) ?>" title="<?= rex_escape($next) ?>"><span uk-pagination-next aria-hidden="true"></span><span class="uk-hidden-visually"><?= rex_escape($next) ?></span></a></li>
<?php endif ?>
    </ul>
</nav>
