<?php

/**
 * UIkit Collection Neo – liefert kein UIkit mit. UIkit (CSS/JS) bindet das Projekt selbst ein.
 *
 * - Fragmente für UIkit-Komponenten: fragments/uikit/*.php, bequem über \FriendsOfRedaxo\UikitCollection\Fragment::render()
 * - YForm-Vorlagen „uikit3“: barrierefrei, mit Live-Validierung (assets/forms)
 */

$addon = rex_addon::get('uikit_collection');

if (rex_addon::get('yform')->isAvailable()) {
    rex_yform::addTemplatePath($addon->getPath('ytemplates'));
}

// Formular-Styles und Live-Validierung automatisch auf Seiten mit YForm-Formular (abschaltbar: forms_assets = false)
if (rex::isFrontend() && true === $addon->getConfig('forms_assets', true)) {
    rex_extension::register('OUTPUT_FILTER', static function (rex_extension_point $ep): string {
        $content = (string) $ep->getSubject();
        if (!str_contains($content, 'rex-yform') || str_contains($content, 'uikit-forms.css')) {
            return $content;
        }
        $content = str_replace('</head>', \FriendsOfRedaxo\UikitCollection\Assets::formCss() . "\n</head>", $content);

        return str_replace('</body>', \FriendsOfRedaxo\UikitCollection\Assets::formJs() . "\n</body>", $content);
    });
}

// Komponenten automatisch einbinden, wenn die Seite sie nutzt (abschaltbar: components_assets = false)
if (rex::isFrontend() && true === $addon->getConfig('components_assets', true)) {
    rex_extension::register('OUTPUT_FILTER', static function (rex_extension_point $ep): string {
        $content = (string) $ep->getSubject();
        if (str_contains($content, 'uikit-neo.js') || !preg_match('/data-uk-combobox|data-uk-counter|data-uk-password-toggle|ukn-switch/', $content)) {
            return $content;
        }
        $content = str_replace('</head>', \FriendsOfRedaxo\UikitCollection\Assets::componentsCss() . "\n</head>", $content);

        return str_replace('</body>', \FriendsOfRedaxo\UikitCollection\Assets::componentsJs() . "\n</body>", $content);
    }, rex_extension::LATE);
}
