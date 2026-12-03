# Changelog

## [6.1.0]

### Neu
- YForm-Vorlagen „uikit3“ für alle frontend-fähigen Feldtypen von YForm 4 und 5: `date`, `datetime`, `time` (beschriftete Auswahlgruppe), `upload` (erlaubte Typen und Größe als Hinweis, Auswahl entfernen, Datei löschen), `signature` (Pointer Events, scharf auf hochauflösenden Displays), `showvalue`, schreibgeschützte Anzeige (`value.view`), `resetbutton`, `article`, `be_manager_relation` als Auswahlliste.
- `text`, `number`, `integer`: Text vor/nach dem Feld (`prepend`, `append`, `unit`), mit dem Feld verbunden.
- `Form::fieldset()`, `Form::affix()`, `Form::bytes()`.

### Behoben
- Felder innerhalb von `fieldset` nutzen wieder die volle Breite bzw. die Paar-Anordnung.
- Pflichtfeld-Sternchen bei `choice` ohne fehlendes Leerzeichen.
- „Komponenten, die UIkit fehlen“ (Grammatik).

### Entfernt
- Vorlagen für Feldtypen, die es in YForm 4/5 nicht mehr gibt: `captcha`, `radio`, `radio_group`, `checkbox_group`, `toggle`, `heading`, `message`, `mediafile`, `tel`, `url`; dazu ungenutzte Vorlagen (`value.password`, `value.date`, `value.html`, `messages`, `action.html`) und Backend-Widgets (`be_media`, `be_link`, Inline-Relation, `hidden`), die jetzt aus den Bootstrap-Vorlagen von YForm kommen.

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
- **Komponenten, die UIkit fehlen:** Auswahl mit Live-Suche (Combobox, auch Mehrfachauswahl), Zeichenzähler, Passwort anzeigen, Schalter.
- **PHP-Helfer** im Namespace `FriendsOfRedaxo\UikitCollection`: `Fragment`, `Nav` (Navigation und Brotkrumen aus der Struktur), `Media` (Bild-URL, Alternativtext), `Form`, `Assets`.
- Formular- und Komponenten-Assets werden automatisch eingebunden, wenn eine Seite sie nutzt (abschaltbar).
- Sprachdateien Deutsch und Englisch.
