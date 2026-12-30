# Live-Status: Blog, Artikel und Glossar

## Blog

**Blog:** `/blog/` (`home.php`) und vier Dossiers unter `/category/`:
Der Blog-Einstieg beginnt mit „WordPress, Tracking und Conversion aus der
Praxis.“, Einleitung und direkter Themenwahl; die Zusammenarbeit folgt
nach den Artikeln. Blog und Kategoriearchive verwenden dieselbe
`template-parts/blog-card.php`: echtes Beitragsbild vollständig sichtbar,
vollständiger Titel, Veröffentlichungsdatum, Lesezeit und Auszug. Ein
bildloser Beitrag erhält eine dekorative Themenfläche, kein vorgetäuschtes
Beitragsbild. WordPress-Loop, Sortierung, Pagination und Ziele bleiben
erhalten. Repo-Stand; Gegenprüfung und Produktionsverifikation offen.
`leadgenerierung`, `wordpress-performance`, `tracking`, `cro`. Alte
Kategorien leiten per 301 auf das passende Dossier. Beiträge rendern über
`template-parts/single-reader.php`; die Kontextbrücke richtet sich nach dem
Dossier, ohne passende Kategorie führt sie zu den WordPress-Leistungen. Nur
`leadgenerierung` führt in den Marktcheck. Aroundhome und Checkfox tragen
eigene Entscheidungs-Cockpits statt des Editor-Inhalts. Der Fuß jedes
Beitrags (Weiterarbeiten, Leserfeedback, Benachrichtigung, Teilen, Autor,
Weiterlesen, Projekt-Abschluss) steht in einer Spalte auf `system.css`;
Gestaltung im Nachsatz von `assets/css/article-reader-body.css`. Das
Einblenden beim Scrollen versteckt nur unter `.hu-js`; ohne JavaScript
bleiben alle Blöcke sichtbar, nur das Leserfeedback entfällt.
Der konkrete Artikelanlass hat Vorrang: `/wordpress-seo-keine-anfragen/`
führt zur CRO-Analyse und ihrer Anfrage; `/wordpress-projekte-auslagern/`
zu White-Label und zur Aufgabenbeschreibung. Die Kontextbrücke und
„Weiterarbeiten“ verwenden dieselben Ziele und behalten ihre Tracking-Hooks.

## Technischer SEO-Fachartikel

**Technischer SEO-Fachartikel** (`/technisches-seo-performance-fundament/`):
`page-seo-cornerstone.php` bleibt Quelle für Artikeltext und sein bestehendes
Schema, verwendet aber den gemeinsamen Lesekopf und die Reader-Klassen:
Titel über dem vollständig sichtbaren Beitragsbild, gemeinsamer Satzspiegel
und Kapitelskala. `seo-cornerstone.css` gestaltet ausschließlich die lokalen
Inhaltsmodule mit Gutachten-Tokens. Breite Tabellen scrollen innerhalb der
Lesespalte; das statische Inhaltsverzeichnis bleibt ohne JavaScript nutzbar.
Buttons, FAQ und Autor verwenden lesbare Kontraste. Die Agentic-Coding-Route,
gemeinsame Reader-Dateien, URL, Anfrageziele und Schema bleiben unverändert.
Repo-Stand; Produktionsverifikation erfolgt nach Veröffentlichung.

## Reader-Paket BD-READER@2026-11-01-v2

**Reader-Paket BD-READER@2026-11-01-v2**: gemeinsame H1 bis 80 px,
mobil 36–42 px, mobiler Fließtext 18 px. Kategorie bleibt im Lesepfad
und als Kicker, ohne zweites Kategorie-Badge in der Metazeile. Cover nutzt
sein natürliches Seitenverhältnis und `sizes` passend zur maximal 1100 px
breiten Fläche. Die Kapitelskala nimmt eingeklappte Unterpunkte auch aus
Tab-Reihenfolge und Accessibility-Baum; fokussierte Unterpunkte bleiben
bis zum Verlassen erreichbar. Reduced Motion wird beim Sprung aktuell
abgefragt, mobile Kapitel haben mindestens 44 px Zielfläche und das
geöffnete Blatt kann intern scrollen. Validiert mit Wartung und Relaunch
bei 390/1440 px, inklusive ihrer Inhaltsmodule. Repo-/Fixture-Nachweis,
kein Veröffentlichungsbeleg und keine Abnahme aller übrigen Artikel.
Details: `docs/briefings/blog-reader/README.md`.

## Artikel-Bausteine

**Artikel-Bausteine** (`inc/editorial-bausteine.php`): Shortcodes
`[hu_kurz]`, `[hu_notiz]`, `[hu_abb]`, `[hu_fall]`, `[hu_pruefliste]`,
`[hu_abschluss]`, `[hu_quellen]` und Klassen für reines HTML. CSS und JS
laden nur auf Beiträgen, die einen Baustein enthalten; dort bekommt der
Reader ab 1280 px eine Marginalspalte. Notiz, Abbildung, Fall,
Abschluss-Tafel und Quellen tragen `data-hu-schema-skip` und landen nie im
FAQ-Schema. Referenz:
`agents/skills/pillar-cornerstone-writer/references/bausteine.md`.

## `/website-relaunch/`

**`/website-relaunch/`** (Dossier `cro`): „Website-Relaunch im B2B:
Planung, SEO-Absicherung und Checkliste“. Kernaussage seit Fassung 2: Besser ist die
neue Website, wenn an jedem Übergang mehr der richtigen Besucher
weiterkommen, festgelegt als heutiger Wert und Ziel vor dem Relaunch; was
heute trägt, darf dabei nicht verloren gehen. Erster Beitrag auf den
Bausteinen, aus `assets/content/blog/website-relaunch.html` angelegt.
Welle 4 aktualisiert die Metadaten, Überschriften und internen Links. Der gemanagte
Originaltext erhält Seed-Version `2026-12-05-website-relaunch-v5`.
Redaktionell geänderte oder nicht gemanagte Fassungen erhalten dieselben
Änderungen per gezielter Migration (`inc/article-website-relaunch.php`). Zwei
Abbildungen (Kette, schematisches Vorher/Nachher), FAQ-Schema mit sechs
Fragen, Titelbild und og:image `website-relaunch-hero-v2-butter.png` in voller
Größe über das Feld „Open Graph Bild“. Kontextbrücke und Abschluss führen in
die Projektanfrage mit Fokus `relaunch`
(`docs/architecture/conversion-routing/artikel.md`).

## `/wordpress-wartung-kosten/`

**`/wordpress-wartung-kosten/`** (Dossier `wordpress-performance`): „WordPress-Wartung
Kosten: Was sie kostet und was ein stiller Ausfall kostet“. Fachartikel auf den
Bausteinen, aus `assets/content/blog/wordpress-wartung-kosten.html` mit
Seed-Version `2026-10-26-wartung-kosten-v1` angelegt
(`inc/article-wordpress-wartung-kosten.php`), danach im Editor gepflegt.
Welle 3 aktualisiert ausgewählte Passagen und Metadaten per einmaliger Migration.
Rechner `[hu_wartung_rechner]` (`inc/wartung-rechner.php`, eigenes CSS/JS,
nur auf Beiträgen mit dem Shortcode), Ergebnis nach Eingabe der eigenen Werte,
Prüfliste `wartung-selbst`,
FAQ-Schema mit fünf Fragen, Marktpreise über `hu_markt`, eigene Preise über
`hu_price`. Titelbild `wordpress-wartung-kosten-hero-butter.png`. Abschluss führt in
die Projektanfrage mit Fokus `wartung`, Fließtext auf `/wordpress-wartung/`
und `/anfrage-monitor/`. Besitzt „wordpress wartung kosten“.

## `/agentic-coding/`

**`/agentic-coding/`** (Dossier `wordpress-performance`): „Agentic Coding:
Was es bedeutet und warum es Softwareentwicklung verändert“. Fachartikel auf
den Bausteinen, aus `assets/content/blog/agentic-coding.html` mit
Seed-Version `2026-10-18-agentic-coding-v1` angelegt
(`inc/article-agentic-coding.php`), danach im Editor gepflegt. Abb. 1
`abb-agent-schleife` (sechs Schritte, Schleife 04 → 03), Prüfliste
`agent-auftrag`, FAQ-Schema mit 14 Fragen, Studien- und Umfragezahlen über
`[hu_markt]` aus `inc/canon/market-canon.php`, Titelbild und og:image
`agentic-coding-hero-butter.png` (Quelle `docs/briefings/blog-agentic-coding/`).
Kontextbrücke: Projektanfrage mit Fokus `website`, sekundär White-Label;
Abschluss: Projektanfrage, Hook `blog_agentic_close_project`.

Fassung vom 28.12.2026: zusätzlich zehn Studien in einer zweiten Quellenliste
(Zahlen aus den Zusammenfassungen, siehe Notiz „Datenlage“ unter `#tempo`),
neuer Anker `#agenten-messung`, neunter Punkt in der Prüfliste.

## `/core-web-vitals-wachstum-seo-und-roas/`

**`/core-web-vitals-wachstum-seo-und-roas/`** (Dossier `wordpress-performance`):
„Core Web Vitals in WordPress: messen, einordnen, optimieren“. Seit 28.12.2026
auf den Bausteinen; Googles Grenzwerte und Studienzahlen über `[hu_markt]`
(`cwv_…`), zwei Quellenlisten. `inc/article-core-web-vitals.php` übernimmt
`assets/content/blog/core-web-vitals-wachstum-seo-und-roas.html` einmal
(Option `hu_core_web_vitals_article_version`), nur solange der Beitrag der
Fassung vom 07.10.2026 entspricht. Hannover-Verweis unter `#reihenfolge`.
FAQ-Schema mit drei Fragen über die Frage-Überschriften (`enable_faq_schema`).

## `/design-ist-mehr-als-aesthetik/`

**`/design-ist-mehr-als-aesthetik/`** (Dossier `cro`): „Design ist kein
Geschmack. Es ist Architektur.“ Eigener Kopf und eigenes Stylesheet
(`article-design-aesthetics.css`). Fassung vom 28.12.2026, Marker
`data-design-essay="v7"`: Der Text stützt sich auf dreizehn Studien, die
Zeitleiste zur Designgeschichte ist entfallen, die Ablaufgrafik steht über
der Prüfliste. Das Stylesheet trägt die Regeln der gestrichenen Abschnitte
noch (Seiten-Cache beim Livegang); der Abbau folgt. Studienzahlen kommen über
`[hu_markt]`, Glossarbegriffe über `[hu_begriff]`. `inc/article-design-aesthetics.php`
ersetzt nur den Stand mit Marker `v6`, und den nur, wenn ihn seit der
Übernahme vom 28.09.2026 niemand gespeichert hat oder sein Text nachweislich
derselbe ist (Fingerabdruck).

## `/b2b-landingpage-optimieren/` und `/meta-ads-fuer-b2b/`

Fassungen vom 28.12.2026 mit Studien (nur Zusammenfassungen gelesen), deren
Zahlen über `[hu_markt]` laufen. Einmalige Übernahme, nur solange der Beitrag
der Vorfassung entspricht (24.11. bzw. 24.12.2026); Titel, Vorspann und
Suchtexte bleiben. Landingpage: `inc/article-content-hygiene-landingpage.php`
(Option `hu_landingpage_article_body_version`), jetzt auf den Bausteinen,
Sprungmarken `#fundament` bis `#faq` unverändert (dazu `#psychologie`,
`#skalierung`, `#fazit` auf Absätzen), Hannover-Verweis unter `#faq`. Meta Ads und Owned Leads:
`hu_refresh_b2b_campaign_guide_body()` in `inc/article-b2b-campaign-guides.php`
(Optionen `hu_meta_ads_guide_version`, `hu_owned_leads_guide_version`);
`hu_correct_b2b_campaign_guide()` berichtigt einmalig einzelne Sätze (30.12.2026);
die Frage zur Conversions API steht jetzt unter `#messung`.

## Vier Ratgeber mit Werkzeug

**Vier Ratgeber mit Werkzeug** (`inc/ratgeber.php`, Dezember 2026):
`/agentic-coding/`, `/website-relaunch/`, `/wordpress-projekte-auslagern/` und
`/wordpress-seo-keine-anfragen/` bekommen Kopfbild neben dem Titel mit kurzem,
einmaligem Clip (lädt nach dem Seitenaufbau, nicht bei reduzierter Bewegung
oder Datensparmodus), eigene Werkzeuge (`[hu_werkzeug]`) und neue Titel,
Vorspänne und Suchtexte. Quelle je Slug: `hu_ratgeber_registry()`, sie geht
den Angaben oben vor. Der Text wird einmalig aus `assets/content/blog/`
übernommen, aber nur, wenn der veröffentlichte Stand dem erwarteten
Vorgänger entspricht; im Editor geänderte Beiträge bleiben unberührt (Eintrag
im Fehlerprotokoll). LinkedIn-Beiträge kündigen daraus „sieben Lecks und zehn
Fragen“ (Keine Anfragen) und „zehn Punkte“ (Projekte auslagern) an; der
Browsertest hält diese Anzahlen fest. Titelbilder: `inc/article-covers.php`.

## Inhaltsverzeichnis (alle Beiträge mit `#article-content`)

**Inhaltsverzeichnis (alle Beiträge mit `#article-content`):** Version 2
„Kapitelskala“ (`assets/js/article-reader-toc.js`): nur H2 als nummerierte
Kapitel, H3 nur unter dem aktiven Kapitel, Lesefortschritt als Linie,
Stand „03 / 10“ und Restlesezeit; unter 981 px eine Leiste unter der
Kopfleiste, die die Kapitel als Blatt öffnet. `data-toc` an einer H2
setzt die Kurzbezeichnung. Essay-Lesepfad und Entscheidungsbeiträge behalten
Version 1.

## Glossar

**Glossar:** `/glossar/` und `/glossar/<begriff>/` verwenden `system.css`
mit `glossary.css` als Layout-Ergänzung. Die Übersicht zeigt das zentrale
Register alphabetisch, mit Definitionen sowie einer optionalen Suche und
Themenfiltern (`glossary.js`); ohne JavaScript bleiben alle Links sichtbar.
Einträge bestehen aus Kurzdefinition, Beispiel, Einordnung und typischen
Fehlern. Registrierte Detailseiten rendern ihre Inhalte und verwandten Links
beim Aufruf, damit frühere Sync-Fallbacks nicht im HTML stehen bleiben.
Der Sync aktualisiert weiterhin Posts, Metadaten und seine Prüfmarker;
Das Register enthält repo-seitig 68 Definitionen, mindestens zwölf je Bereich
in Anfragen, Ladezeit & Technik, Tracking, SEO und Conversion. 59 Detailseiten erlauben Indexierung;
CTA-Hierarchie und die acht neu übernommenen Fachbegriffe bleiben `noindex, follow`. Fünf Alias-Ziele bleiben erhalten:
vier sind sichtbare Themenverweise, der lokale Agentur-Alias ist ausgeblendet.
Damit enthält die Übersicht repo-seitig 72 Einträge. Definitionsfragen und kommerzielle
Suchintentionen sind in `docs/seo/query-ownership.csv` getrennt;
die Entscheidung erläutert `docs/seo/glossar-indexierung.md`.
Neue Begriffe werden in `inc/glossary/glossary-registry-data.php` gepflegt;
`search_terms` erweitert nur die Glossarsuche; Titel und `keywords_match` steuern
die Artikel-Verlinkung (ein Treffer je Begriff und Absatz, höchstens acht).
Kontextuelle Integration (Repo 2026-10-03; Livegang ausstehend):
`glossary-autolink.php` stellt denselben Definitionsbaustein für gezielte
Template-Verknüpfungen auf Startseite und zwanzig Unterseiten bereit.
Hover und Tastaturfokus zeigen die Kurzdefinition, Escape schließt sie;
Touch und Betrieb ohne JavaScript behalten den normalen Link.
Ziele werden aus veröffentlichten Details bzw. bestehenden Alias-Eigentümern
aufgelöst. Formulare, Überschriften, bestehende Links, Code und versteckte
Inhalte bleiben bei der automatischen Verarbeitung unverändert.
`glossary-links.css` und `glossary-links.js` laden nur im vorgesehenen
Seitenkontext oder bei ausdrücklichem Editor-Opt-in `[hu_begriff]`.
Architektur und Auswahl: `docs/decisions/glossary-context-integration.md`.
Abschlussziel: Projektanfrage.

## Artikel-Konsistenz — 30.10.2026

- `/wordpress-wartung-kosten/` bleibt der informationelle Query-Owner.
  Die identische veröffentlichte Dublette `/wordpress-wartung-kosten-2/`
  erhält eine permanente Weiterleitung auf den Owner und steht in der
  zentralen Sitemap-Ausschlussliste. WordPress-Beitrag 15832 wird als
  Entwurf erhalten; Beitrag 15831 bleibt veröffentlicht.
- `/technisches-seo-performance-fundament/`: H1 und Article-Headline
  stammen aus derselben zentralen Identität; die Description folgt dem
  aktuellen Meta-Text. Die Kosten pro Anfrage stammen aus dem Proof-Kanon.
  Der erreichte Wert ist kein Durchschnitt oder isolierter SEO-Effekt.
- `/wordpress-ttfb-google-ads-ladezeit/`: Der Zahlenfall wird anonym
  bezeichnet. Die korrigierten Seed-Metadaten entsprechen der bereits
  überarbeiteten fachlichen Fassung. Keine Seed-Version erhöht, keine
  pauschale Wiederveröffentlichung redaktioneller Artikel.
- Generische SEO-/CWV-Links führen zur eigenen technischen SEO-Leistung;
  der lokale Agenturpfad bleibt bestehen.

Abnahme: `npm run test:permalinks` prüft den Redirect-Vertrag, die
Sitemap-Auswahl und das gerenderte H1/Article-/Proof-Ergebnis zusätzlich zu
den bestehenden Autoren-Permalinktests. Live-Abnahme und Deploymentbeleg
werden im bestehenden Notion-Prüfbericht nachgetragen.

## Blog-Pagination und Kontextlinks — 30.10.2026

- Jede Blog-Folgeseite erhält ihre eigene saubere Canonical-URL.
  `hu_get_blog_archive_canonical_url()` liefert dieselbe Identität für
  Canonical, Open Graph und CollectionPage-/ItemList-Schema. Die erste
  Blogseite bleibt auf `/blog/`; Kampagnenparameter gehören nicht in die
  Identität. WordPress-Pagination, Unterverzeichnis, Index-Permalinks und
  einfache Query-Permalinks werden berücksichtigt.
- Der SEO-Leitartikel verweist beim Thema Kampagnen-Zielseite auf das
  Landingpage-Angebot. Der Relaunch-Artikel verlinkt im Kostenabschnitt den
  Website-Grundumfang. Der Artikel über fehlende Anfragen unterscheidet
  den vollständigen Neuaufbau und die einzelne Angebotsseite mit zwei
  passenden Produktlinks. Bestehende Hauptaktionen bleiben erhalten.
- Die beiden redaktionellen Artikel werden nach dem Deploy per exakter
  WordPress-Textänderung mit ihren Quellenassets abgeglichen. Keine
  Seed-Version wird erhöht; kein bestehender Beitrag wird neu erzeugt.

Abnahme: `npm run test:permalinks` enthält neun Pagination-Fälle mit dem
echten Meta-Renderer und Schema-Erzeuger. Live-Nachweis für Blogseite 1/2,
Parameter und Kontextlinks sowie CI-/Deploymentbelege stehen im bestehenden
Notion-Prüfbericht. Hier wird der Repository-Vertrag beschrieben, keine
Ranking- oder Anfragewirkung behauptet. HTML-Guide: `html`, Abschnitt 1.
