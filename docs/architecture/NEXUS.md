# NEXUS als eigenständiges WordPress-Theme

## Fortschritt

| Berlin | Schritt | Ergebnis und Prüfung | Weiter |
|---|---|---|---|
| 20.12.2026 | 1 | Branch `codex/nexus-standalone` ab `b8ab38fa27c6a3c014bb85c18f029d1e2593bbe0` angelegt. GitHub-Vergleich ohne Differenz. | Abhängigkeiten erfassen |
| 21.12.2026 | 2 | Statische Inventur des Branches. 184 PHP-, 77 CSS- und 48 JS-Dateien geprüft. 41 Dateien rufen get_header() auf, 40 get_footer(). Der Sonderfall White-Label schließt das Dokument selbst. Fundstellen und Testfälle unten. Keine Laufzeitänderung. | Schritt 3, Theme-Grundgerüst und Fallbacks im bestehenden Verzeichnis |
| 22.12.2026 | 3 | NEXUS als klassisches Theme mit eigenem Dokumentrahmen, Theme-Support und Fallbacks für Seiten, Listen und Suche implementiert. Build prüft Theme-Namen, fehlende Parent-Deklaration und Pflichtdateien. WordPress Playground ohne Blocksy (WP 6.9.12, PHP 8.3) hat NEXUS aktiviert. Standardseite und Suche mit und ohne Treffer lieferten HTTP 200 und je ein title, main und h1. | Schritt 4, übrige Parent-Annahmen in Templates, Styles und Skripten auflösen. Hook-Kompatibilität prüfen. |

**Prüfstand 22.12.2026** — 27 von 28 Repo-Prüfungen bestanden, einschließlich PHPStan und Theme-Build. Formular-Suite 215/215, Navigation 248/249. Bei 1440 px und 200 % Schriftgröße blieb scrollLeft nach Pfeil rechts in .agency-risk-matrix bei 0 (scripts/tests/article-reader.spec.cjs, Zeile 266). Auch auf dem unveränderten d28ca33 reproduziert. Bei Schritt 4 Tabellenbreite und Tastaturfokus prüfen und vor Freigabe beheben.

Bei der Inventur lag der Branch 13 Commits hinter main. Vor der Freigabe die zwischenzeitlichen Änderungen einzeln auf Konflikte mit dem Umbau prüfen. Keine automatische Zusammenführung. Alle Zeilen beziehen sich auf den Ausgangscommit, Pfade ohne Präfix auf `blocksy-child/`. Die folgenden Tests sind Abnahmekriterien. Staging, Datenbank, aktive Plugins, Customizer und tatsächlich geladene Parent-Assets wurden in Schritt 2 nicht untersucht.

## Abhängigkeiten und Abnahme

| Fundstelle | Ersatz oder Erhalt | Abnahme ohne installiertes Blocksy |
|---|---|---|
| `style.css:2-4`, fehlende `index.php` und `header.php` | Theme Name NEXUS, Template-Zeile entfernen, Version pflegen. Eigenen Loop mit Leermeldung, Pagination und vollständigem HTML-Rahmen liefern. | In isolierter Kopie aktivieren. WordPress erkennt ein gültiges klassisches Theme, get_template() und get_stylesheet() ergeben jeweils blocksy-child. Keine PHP-Warnung. |
| Fehlende `page.php` und `search.php`, vorhandene `archive.php:7-8`, `home.php`, `category.php`, `single.php`, `single-glossary_term.php`, `404.php` | Seiteninhalt und Suchergebnisse über eigene Templates ausgeben. Spezifische Hierarchie erhalten. Kein Aufruf von get_sidebar() oder comments_template() im Bestand. Sichtbarkeit von Kommentaren und Widgets vor Umstellung abgleichen. | Standardseite mit Blöcken, geschützte Seite, Suche mit und ohne Treffer, Archiv Seite 2, Blog, Beitrag, Glossar, Anhang und 404 gegen Referenz prüfen. Statuscode, Titel und Inhalt vergleichen. |
| `footer.php:15-32`, `inc/header.php:19,52`, `inc/commercial-routing.php:714,741` | header.php liefert language_attributes, Zeichensatz, Viewport, wp_head, body_class, wp_body_open, passenden Wrapper und main mit id main. Footer schließt beide und ruft wp_footer auf. Builder-Filter wird überflüssig. Header, Breadcrumb und Inhaltsverzeichnis in Reihenfolge 20, 30, 31 erhalten. | Genau ein Dokument, eine Hauptregion, je ein Head-, Body- und Footer-Hook. Auf Startseite, Archiv, Artikel und Landingpage sichtbare Navigation, Breadcrumbs und Inhaltsverzeichnis mit Referenz vergleichen. |
| `footer.php:15-28` und `page-whitelabel-retainer.php:72-74,667-696` | Beide verwenden optional blocksy_after_current_template() und die Aktionen blocksy:content:bottom, blocksy:content:after, blocksy:footer:before und blocksy:footer:after. Externe Listener prüfen und Hook-Entfernung vorher abstimmen. Eigenen White-Label-Header und separaten Abschluss beibehalten. | /whitelabel-retainer/ und Standardseite getrennt prüfen. Keine doppelte Navigation, keine fehlenden Footer-Skripte, gültige Verschachtelung und unveränderte CTA-Ziele. |
| `inc/accessibility-navigation.php:114-194`, `assets/js/skip-link-focus.js:18` | Reflection für Parent-Sprunglink an Priorität 50 nach Prüfung stilllegen. Eigenen Link an Priorität 0 behalten. Headerhöhe über eigene Selektoren ermitteln. | Tab und Enter mit und ohne JS. Genau ein Link, Ziel sichtbar unter Sticky-Header. #primary für die fünf Templates in Zeile 123–129, sonst #main. |
| `inc/theme-setup.php:42,178,403-408`, `inc/menu-setup.php:148`, `template-parts/single-reader.php:41`, `page-seo-cornerstone.php:88` | Kein eigenes add_theme_support gefunden. In after_setup_theme title-tag, post-thumbnails, custom-logo und HTML5 registrieren. Blockausrichtung, responsive Embeds und Editor-Stile gegen Referenz prüfen. primary-slim, Logo und Menüzuordnung erhalten. | Vorher und nachher nav_menu_locations, custom_logo, Beitragsbild, Editor und Permalinks prüfen. Artikel behält eigenen Zurück-nach-oben-Knopf. theme_mod_has_back_top und `assets/css/article-reader-toc.css:3` auf Restnutzen prüfen. |
| `inc/theme-setup.php:398`, `inc/glossary/glossary.php:552`, `inc/enqueue.php:332-341,575-581`, `inc/seo-meta.php:1735-1745` | Filter blocksy:post_types:post:has_page_title und blocksy:post_types:glossary_term:has_page_title sowie CSS gegen .ct-page-title werden entbehrlich. Kernausgabe rel_canonical wird separat gesteuert. SEO-Logik zentral belassen. | Artikel, Cornerstone und Glossareintrag je mit einem sichtbaren H1, einem title und korrektem Canonical prüfen. Robots und JSON-LD vergleichen. |
| `inc/theme-setup.php:103-124`, `inc/enqueue.php:101-138,168-169,915` | Parent-Ausnahmen für blocksy-fonts, blocksy:typography:google:use-remote und ct-scripts prüfen. blocksy-child-style ist der lokale Handle für system.css, Portal, Inline-CSS und Legacy-Stile. Abhängigkeitskette erhalten. | Netzwerkprotokoll auf fehlende Dateien, externe Fonts und Parent-Requests prüfen. Mobile Navigation, Kontaktformular, GA4- und Tracking-Seiten ohne JS-Fehler bedienen. |
| `style.css:149-175,278,370,546-590,695`, `assets/css/system.css:98-99,269,319`, `assets/css/archive.css:71`, `assets/css/client-portal.css:17,185` | Lokale --theme-font-family, --theme-font-heading und --theme-palette-color-1 behalten. Aufgelöste Farbe von --theme-palette-color-5 vorab messen. .ct-menu-link, .ct-customizer-shortcut, .ct-button, .ct-header und .ct-scrollspy-nav auf reale Nutzer prüfen. Fehlende Basisstile in system.css ergänzen. | Bei 375, 768 und 1440 px Schrift, Abstände, Listen, Bilder, Links, Fokus und Farben gegen Screenshots und berechnete Stile vergleichen. Hover auch in `assets/css/e3-case-v2.css:56`, Breiten in `assets/css/b2b-solar-leads-page.css:508` prüfen. |
| `template-event-demo.php:35-47,56,413-414`, `assets/css/server-side-tracking.css:1082-1084`, `assets/js/solar-hero.js:128` | Die Demo öffnet innerhalb der gemeinsamen Hülle ein eigenes main. Durch ein div ersetzen und genau eine Hauptregion prüfen. ct-container-narrow, data-vertical-spacing und ct-button durch lokale Regeln ersetzen. Feldhöhe und Textfarben direkt definieren, falls die drei --theme-form-Variablen keinen Verbraucher mehr haben. Footer-Erkennung über eigene Selektoren sichern. | Demo-Vorschau, Formularfokus und Solar-Hero am Footer mobil und per Tastatur testen. Ausgehende Übermittlungen in der Testumgebung abfangen. |

### Block-Styles und Versionswechsel

Eine eigene `theme.json` fehlt. `inc/enqueue.php:31-48,724-732` entfernt WordPress-Blockstile für ausgewählte Routen. Vor dem Einführen eigener globaler Stile die tatsächlich verwendeten Presets aus Editor und Frontend vergleichen. Einen Beitrag mit Bild, Galerie, Liste, Button und breitem Block sowie die handgebauten Seiten mit deaktivierter Blockbibliothek prüfen. Bei gleichem Ordnernamen die Version in style.css erhöhen und den Cache-Wechsel nach `inc/enqueue.php:759-776` kontrollieren.

## Bereitstellung und Rückweg

`style.css:36`, `fonts.css:8` und `assets/css/accessibility-navigation.css:19` verwenden feste Theme-Pfade. Auch `.github/workflows/deploy.yml:49-50,243-244` setzt den Verzeichnisnamen voraus. Verzeichnis, Textdomain und lokale Funktionsnamen mit blocksy_child bleiben kompatibel. Workflow unverändert lassen.

Beim Wechsel im selben Ordner kann die WordPress-Option template weiterhin auf blocksy zeigen. Vorher auf einer isolierten Kopie mit installiertem Parent die Optionen template und stylesheet, theme_mods_blocksy-child, Menüpositionen, Plugin-Liste, zusätzliches CSS, Widget-Zuordnungen und Footer-Hooks sichern. Die Aktivierung über WordPress testen, beide Optionen kontrollieren und erst dann auf Staging den Parent aus dem Ladepfad nehmen. Auch eine frische Installation ohne Parent prüfen. Keine direkten Änderungen an der produktiven Datenbank.

Vor Freigabe vollständiges altes Theme-Artefakt, passende Parent-Version und Datenbanksicherung bereithalten. Auf Staging Rückkehr mit altem Dateibestand und ursprünglicher Theme-Zuordnung erproben. Navigation, URLs, Formulare, Consent und Tracking gegen dieselbe Referenz testen. Ohne Freigabe kein Live-Wechsel.

## Inventur wiederholen

Vom Repo-Stamm aus die Treffer im jeweiligen Commit prüfen. Treffer in Kommentaren, Übersetzungen und lokalen Handles getrennt von echten Parent-Aufrufen bewerten.

```sh
git grep -niE 'blocksy|\bct-|--theme-|--ct-|data-vertical-spacing|#main-container' -- 'blocksy-child/*.php' 'blocksy-child/*.js' 'blocksy-child/*.css'
git grep -nE 'get_(header|footer|sidebar|template|theme_mod)\(|theme_mod_|get_template_directory|comments_template|add_theme_support|wp_body_open|wp_head\(|wp_footer\(' -- 'blocksy-child/*.php'
git grep -ni blocksy -- scripts .github
```
