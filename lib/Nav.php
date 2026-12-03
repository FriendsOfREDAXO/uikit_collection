<?php

namespace FriendsOfRedaxo\UikitCollection;

use rex_article;
use rex_category;

/**
 * Daten für die Fragmente nav und breadcrumb aus der REDAXO-Struktur.
 *
 *   Fragment::render('nav', ['items' => Nav::fromStructure(), 'accordion' => true, 'label' => 'Hauptmenü']);
 *   Fragment::render('breadcrumb', ['items' => Nav::breadcrumb()]);
 */
final class Nav
{
    /**
     * Kategorien ab $startId (0 = oberste Ebene) bis $depth Ebenen, nur online.
     *
     * @return list<array{label: string, url: string, active: bool, current: bool, children: list<array<string, mixed>>}>
     */
    public static function fromStructure(int $startId = 0, int $depth = 2): array
    {
        $categories = $startId > 0 ? (rex_category::get($startId)?->getChildren(true) ?? []) : rex_category::getRootCategories(true);
        $path = rex_article::getCurrent()?->getPathAsArray() ?? [];
        $currentId = rex_article::getCurrentId();
        $items = [];
        foreach ($categories as $cat) {
            $id = $cat->getId();
            $items[] = [
                'label' => $cat->getName(),
                'url' => $cat->getUrl(),
                'active' => $id === $currentId || in_array($id, $path, true),
                'current' => $id === $currentId,
                'children' => $depth > 1 ? self::fromStructure($id, $depth - 1) : [],
            ];
        }

        return $items;
    }

    /** @return list<array{label: string, url: string}> Startseite bis aktueller Artikel */
    public static function breadcrumb(string $homeLabel = 'Startseite'): array
    {
        $article = rex_article::getCurrent();
        if (!$article) {
            return [];
        }
        $items = [['label' => $homeLabel, 'url' => rex_getUrl(\rex_article::getSiteStartArticleId())]];
        foreach ($article->getPathAsArray() as $id) {
            if ($cat = rex_category::get((int) $id)) {
                $items[] = ['label' => $cat->getName(), 'url' => $cat->getUrl()];
            }
        }
        if (!$article->isStartArticle() || $article->getId() !== rex_article::getSiteStartArticleId()) {
            if (!$article->isStartArticle()) {
                $items[] = ['label' => $article->getName(), 'url' => $article->getUrl()];
            } elseif (!in_array($article->getId(), array_map('intval', $article->getPathAsArray()), true)) {
                $items[] = ['label' => $article->getName(), 'url' => $article->getUrl()];
            }
        }

        return $items;
    }
}
