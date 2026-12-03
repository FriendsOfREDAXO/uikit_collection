# Changelog

## [6.0.1]

- README: deutlicher Hinweis, dass Version 6 nicht mit früheren Versionen kompatibel ist; Screenshots der Fragmente, Formulare und Komponenten.

## [6.0.0] – UIkit Collection Neo

Neuanfang. **Bricht mit Version 5.**

### Entfernt
- Mitgelieferte UIkit-Dateien, UIkit im Backend, Theme-Build (`build-uikit.sh`, `uikit-theme/`), Einstellungs- und Demo-Seite.
- `uikitCollection::cke5LightboxHelper()`, `uikitIcon()`, `mediaCopyright()` und die Fragmente `uikit_*.php`.

### Neu
- **Fragmente** `fragments/uikit/`: accordion, tabs, card, gallery, slideshow, slider, modal, offcanvas, alert, breadcrumb, nav, toc, video, announcement, pagination – einheitliche API, barrierefreies Markup (WCAG 2.2 AA).
- **YForm-Vorlagen `uikit3`** neu: Fehler am Feld (`aria-invalid`, `aria-describedby`), Fehlerliste mit Sprungmarken und Fokus, Pflichtfelder für Vorleseprogramme, Live-Validierung, Gestaltung über CSS-Variablen `--yf-*`.
- **Komponenten, die UIkit fehlt:** Auswahl mit Live-Suche (Combobox, auch Mehrfachauswahl), Zeichenzähler, Passwort anzeigen, Schalter.
- **PHP-Helfer** im Namespace `FriendsOfRedaxo\UikitCollection`: `Fragment`, `Nav` (Navigation und Brotkrumen aus der Struktur), `Media` (Bild-URL, Alternativtext), `Form`, `Assets`.
- Formular- und Komponenten-Assets werden automatisch eingebunden, wenn eine Seite sie nutzt (abschaltbar).
- Sprachdateien Deutsch und Englisch.
