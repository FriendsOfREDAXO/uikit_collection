<?php

namespace FriendsOfRedaxo\UikitCollection;

use rex_fragment;

/**
 * Fragmente für UIkit-Komponenten (fragments/uikit/*.php) bequem ausgeben:
 *
 *   echo Fragment::render('accordion', ['items' => [['title' => 'Frage', 'content' => '<p>Antwort</p>']]]);
 *
 * Jedes Fragment ist auch direkt nutzbar: (new rex_fragment($vars))->parse('uikit/accordion.php').
 * Eigene Varianten: gleichnamige Datei in fragments/uikit/ eines Projekt-AddOns (wird bevorzugt, wenn später geladen).
 */
final class Fragment
{
    /** @param array<string, mixed> $vars */
    public static function render(string $name, array $vars = []): string
    {
        $name = preg_replace('/[^a-z0-9_-]/', '', strtolower($name));

        return (new rex_fragment($vars))->parse('uikit/' . $name . '.php');
    }

    /** Eindeutige ID für ARIA-Verknüpfungen */
    public static function id(string $prefix = 'uk'): string
    {
        static $n = 0;

        return $prefix . '-' . (++$n) . '-' . substr(md5((string) microtime(true)), 0, 6);
    }
}
