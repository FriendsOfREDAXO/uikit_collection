# UIkit Collection Neo

> ⚠️ **Version 6 ist nicht kompatibel mit früheren Versionen.**
> UIkit Collection Neo ist ein neues AddOn unter altem Namen. Wer von 5.x oder älter aktualisiert, muss Templates und Module anpassen:
>
> - UIkit wird **nicht mehr mitgeliefert** – CSS und JS bindet das Projekt selbst ein (auch im Backend).
> - Entfernt: Theme-Build, Backend-UIkit, die Klasse `uikitCollection` mit allen Methoden und die Fragmente `uikit_*.php`.
> - Die neuen Fragmente liegen unter `uikit/…` und haben eine eigene API.
> - Die YForm-Vorlagen heißen weiter `uikit3`, erzeugen aber neues Markup und neue Klassen (`yf-*`).
>
> Vor dem Update die Website auf einer Kopie testen. Wer das alte Verhalten braucht, bleibt bei Version 5.

![Formular mit Fehlerliste, Fehlern am Feld und Zeichenzähler](https://raw.githubusercontent.com/FriendsOfREDAXO/uikit_collection/main/.github/screenshots/yform.png)

**Fragmente für UIkit-Komponenten, barrierefreie YForm-Formulare und Komponenten, die UIkit fehlen** – für REDAXO 5.

**[Demo ansehen](https://friendsofredaxo.github.io/uikit_collection/)** – alle Beispiele zum Ausprobieren, mit Live-Validierung und Combobox.

Version 6 ist ein Neuanfang: Das AddOn liefert **kein UIkit mehr mit**. UIkit (CSS und JS, gern ein eigenes Theme)
bindet das Projekt selbst ein. UIkit Collection Neo ergänzt, was in fast jedem UIkit-Projekt gebraucht wird:

| Baustein | was es bringt |
|---|---|
| **Fragmente** `fragments/uikit/*.php` | Akkordeon, Tabs, Karte, Galerie mit Lightbox, Slideshow, Slider, Dialog, Seitenleiste, Hinweis, Brotkrumen, Navigation, Inhaltsverzeichnis, Video, Ankündigungsleiste, Seitennavigation – einheitliche API, barrierefreies Markup |
| **YForm-Vorlagen** `uikit3` | moderne, barrierefreie Formulare mit Fehlern am Feld, Fehlerliste mit Sprungmarken und **Live-Validierung** |
| **Komponenten** | Auswahl mit **Live-Suche** (auch Mehrfachauswahl), Zeichenzähler, Passwort anzeigen, Schalter |
| **PHP-Helfer** `FriendsOfRedaxo\UikitCollection\*` | `Fragment`, `Nav`, `Media`, `Form`, `Assets` |

Alles ist auf **WCAG 2.2 AA** ausgelegt: Beschriftungen, Tastaturbedienung, ARIA nach den Mustern der WAI, kein Autoplay,
sichtbarer Fokus.

## Installation

1. AddOn installieren.
2. UIkit im Template einbinden (z. B. eigenes Theme aus dem UIkit Theme Builder).
3. Fertig. Formular-Styles und Komponenten werden automatisch eingebunden, sobald eine Seite sie nutzt
   (abschaltbar, siehe [Assets](#assets)).

## Fragmente

![Akkordeon und Tabs](https://raw.githubusercontent.com/FriendsOfREDAXO/uikit_collection/main/.github/screenshots/accordion-tabs.png)

![Karten: ganz verlinkt, mit Weiterlesen, gedämpft](https://raw.githubusercontent.com/FriendsOfREDAXO/uikit_collection/main/.github/screenshots/cards.png)

![Navigation, Brotkrumen, Inhaltsverzeichnis und Hinweise](https://raw.githubusercontent.com/FriendsOfREDAXO/uikit_collection/main/.github/screenshots/navigation.png)

```php
use FriendsOfRedaxo\UikitCollection\Fragment;

echo Fragment::render('accordion', [
    'heading' => 'h2',
    'items' => [
        ['title' => 'Wer kann teilnehmen?', 'content' => '<p>Alle Kitas in Hessen.</p>', 'open' => true],
        ['title' => 'Was kostet es?', 'content' => '<p>Nichts.</p>'],
    ],
]);
```

Gleichwertig: `(new rex_fragment($vars))->parse('uikit/accordion.php')`. Eigene Varianten legt ihr als gleichnamige Datei
in `fragments/uikit/` eures Projekt-AddOns ab.

| Fragment | wichtige Variablen |
|---|---|
| `accordion` | `items` (`title`, `content`, `open`, `id`), `heading`, `multiple`, `collapsible` |
| `tabs` | `items` (`title`, `content`), `active`, `style` (`pill`), `align` |
| `card` | `title`, `text`, `image`, `image_type`, `alt`, `link`, `link_text`, `meta`, `badge`, `style`, `heading` – ohne `link_text` ist die ganze Karte über den Titel verlinkt (ein einziger Link) |
| `gallery` | `images` (Datei oder `file`, `alt`, `caption`), `columns`, `thumb_type`, `large_type`, `lightbox`, `gap` |
| `slideshow` | `slides` (`file`, `alt`, `caption`, `link`), `image_type`, `ratio`, `autoplay` (Standard aus), `label` |
| `slider` | `items` (HTML), `widths`, `gap`, `label`, `finite` |
| `modal` | `id`, `title`, `content`, `button` (Auslöser), `size`, `close_label` |
| `offcanvas` | `id`, `title`, `content`, `button`, `flip`, `overlay`, `mode` |
| `alert` | `type` (`primary`, `success`, `warning`, `danger`), `title`, `text`, `closable`, `live` |
| `breadcrumb` | `items` (`label`, `url`), `label` |
| `nav` | `items` (`label`, `url`, `active`, `current`, `children`), `style`, `accordion`, `label` |
| `toc` | `items` (`label`, `id`), `title`, `sticky` – Inhaltsverzeichnis mit Scrollspy |
| `video` | `embed` (YouTube/Vimeo, datensparsam), `src`, `poster`, `tracks` (Untertitel), `title`, `ratio` |
| `announcement` | `text`, `link`, `link_text`, `id` (Schließen merkt sich der Browser), `style` |
| `pagination` | `pager` (`rex_pager`), `urlprovider` |

Bilder (`image`, `images`, `slides`) dürfen Dateinamen aus dem Medienpool oder URLs sein. Ohne `alt` kommt der
Alternativtext aus dem Medienpool (`med_alt`, sonst Titel).

### Navigation aus der Struktur

```php
use FriendsOfRedaxo\UikitCollection\{Fragment, Nav};

echo Fragment::render('nav', ['items' => Nav::fromStructure(0, 2), 'accordion' => true, 'label' => 'Hauptmenü']);
echo Fragment::render('breadcrumb', ['items' => Nav::breadcrumb()]);
```

## YForm-Formulare

Die Vorlagen heißen `uikit3`:

```php
$yform->setObjectparams('form_ytemplate', 'uikit3,bootstrap');
```

- jedes Feld mit `<label>`; Pflichtfelder (`required` oder `*` im Label) werden als solche vorgelesen
- Fehlermeldung **direkt am Feld**, verbunden über `aria-describedby`, Feld mit `aria-invalid`
- nach dem Absenden eine **Fehlerliste** mit Sprungmarken zu den Feldern; sie erhält den Fokus und wird angesagt
- **Live-Validierung** beim Verlassen eines Feldes (Pflicht, E-Mail) – Meldungen nennen das Feld,
  z. B. „Bitte füllen Sie „PLZ“ aus.“ Der Server prüft wie gewohnt zusätzlich.
- Vorname/Nachname, PLZ/Ort und Telefon/E-Mail stehen ab 640 px automatisch nebeneinander (an den Feldnamen erkannt)

**Alle Feldtypen von YForm 4 und 5, die im Frontend sinnvoll sind,** haben eine eigene Vorlage:

| Feldtyp | Ausgabe |
|---|---|
| `text`, `email`, `password`, `number`, `integer` | Eingabefeld; `prepend`/`append` bzw. Einheit (`unit`) als Text vor/nach dem Feld, mit dem Feld verbunden |
| `textarea` | mehrzeilig, mit `maxlength` und `data-uk-counter` als Zeichenzähler |
| `choice` | Auswahlliste, Optionsfelder oder Kästchen (als `<fieldset>` mit `<legend>`) |
| `checkbox` | einzelnes Kästchen, z. B. Einwilligung |
| `date`, `datetime`, `time` | Auswahllisten Tag/Monat/Jahr/Stunde/… als beschriftete Gruppe; Widget `input:date` als Datumsfeld |
| `upload` | Dateifeld mit erlaubten Typen und Höchstgröße als Hinweis, „Auswahl entfernen“, vorhandene Datei löschen |
| `signature` | Unterschrift mit Maus, Stift oder Finger (Pointer Events), „Unterschrift löschen“ |
| `be_manager_relation` | als Auswahlliste (Typ einzeln/mehrfach) |
| `showvalue`, `be_user`, `uuid` … | nur anzeigen |
| nicht bearbeitbare Felder | schreibgeschützte Anzeige des Wertes |
| `fieldset`, `submit`, `resetbutton`, `article` | Gruppe mit Überschrift, Knöpfe, Artikelinhalt |

`hidden`, `csrf` und reine Backend-Widgets (`be_media`, `be_link`, `be_table`, Popup-Relationen) kommen unverändert aus den
Bootstrap-Vorlagen von YForm.

**Farben** über CSS-Variablen, z. B. im Projekt-CSS:

```css
.rex-yform { --yf-accent: #0071a5; --yf-radius: 6px; }
```

Verfügbar: `--yf-accent`, `--yf-accent-text`, `--yf-text`, `--yf-muted`, `--yf-border`, `--yf-border-hover`, `--yf-bg`,
`--yf-bg-soft`, `--yf-danger`, `--yf-danger-bg`, `--yf-radius`, `--yf-gap`.

**Texte** kommen aus `lang/` (Deutsch, Englisch) und lassen sich überschreiben:

```php
\FriendsOfRedaxo\UikitCollection\Form::$texts['live_required'] = 'Bitte „{label}“ angeben.';
```

## Komponenten, die UIkit fehlen

Über `data`-Attribute, ohne weitere Abhängigkeiten. Ohne JavaScript bleiben es normale Formularelemente.

![Auswahl mit Live-Suche, Passwort anzeigen, Zeichenzähler und Schalter](https://raw.githubusercontent.com/FriendsOfREDAXO/uikit_collection/main/.github/screenshots/components.png)

```html
<!-- Auswahl mit Live-Suche (einfach oder multiple) -->
<select name="land" data-uk-combobox data-placeholder="Bundesland suchen …">…</select>

<!-- Zeichenzähler (mit maxlength), Ansage kurz vor dem Limit -->
<textarea name="nachricht" maxlength="500" data-uk-counter></textarea>

<!-- Passwort anzeigen/verbergen -->
<input type="password" name="pw" data-uk-password-toggle>

<!-- Schalter -->
<label><input type="checkbox" class="ukn-switch" name="newsletter"> Newsletter</label>
```

In YForm über die Attribute des Feldes, z. B. `choice|land|Bundesland|…|||{"data-uk-combobox":""}`.
Nachgeladene Inhalte: `UikitNeo.init(container)`.

Die **Combobox** folgt dem ARIA-Muster „Combobox mit Listbox“: Pfeiltasten, Enter, Escape, die Trefferzahl wird angesagt,
ausgewählte Werte der Mehrfachauswahl erscheinen als entfernbare Chips. Das Original-`<select>` bleibt Datenquelle und
wird mitgesendet.

## Assets

| Einstellung (`rex_config`, Namespace `uikit_collection`) | Standard | Wirkung |
|---|---|---|
| `forms_assets` | `true` | Formular-CSS und Live-Validierung auf Seiten mit YForm-Formular |
| `components_assets` | `true` | Komponenten-CSS/-JS auf Seiten, die sie nutzen |

Von Hand (z. B. mit eigenem Cache-Busting):

```php
use FriendsOfRedaxo\UikitCollection\Assets;
echo Assets::formCss() . Assets::componentsCss();   // im <head>
echo Assets::formJs() . Assets::componentsJs();     // vor </body>
```

Die Screenshots zeigen das UIkit-Standard-Theme; Farben, Abstände und Schriften kommen aus eurem Theme.

## Lizenz

MIT, siehe [LICENSE.md](LICENSE.md). Entwickelt von Friends Of REDAXO.
