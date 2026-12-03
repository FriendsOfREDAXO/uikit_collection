<?php

namespace FriendsOfRedaxo\UikitCollection;

use rex_addon;

/**
 * Formular-Styles und Live-Validierung für die YForm-Vorlagen „uikit3“.
 *
 * Standard: automatisch auf Seiten mit YForm-Formular (Einstellung „forms_assets“). Für eigene Templates:
 *   <?= \FriendsOfRedaxo\UikitCollection\Assets::formCss() ?>   im <head>
 *   <?= \FriendsOfRedaxo\UikitCollection\Assets::formJs() ?>    vor </body>
 * Farben über CSS-Variablen auf .rex-yform, z. B. .rex-yform { --yf-accent: #0071a5; }
 */
final class Assets
{
    public static function formCss(): string
    {
        return '<link rel="stylesheet" href="' . self::url('forms/uikit-forms.css') . '">';
    }

    public static function formJs(): string
    {
        return '<script src="' . self::url('forms/uikit-forms.js') . '" defer></script>';
    }

    /** Komponenten, die UIkit fehlen (Combobox mit Suche, Zeichenzähler, Passwort anzeigen, Schalter) */
    public static function componentsCss(): string
    {
        return '<link rel="stylesheet" href="' . self::url('components/uikit-neo.css') . '">';
    }

    public static function componentsJs(): string
    {
        return '<script src="' . self::url('components/uikit-neo.js') . '" defer></script>';
    }

    private static function url(string $file): string
    {
        $addon = rex_addon::get('uikit_collection');
        $path = $addon->getAssetsPath($file);

        return rex_escape($addon->getAssetsUrl($file) . '?v=' . (is_file($path) ? filemtime($path) : $addon->getVersion()));
    }
}
