# Live-Status: Navigation

## Rolle, Wege, Kopf, Fuß und 404

- Öffentliche Rolle: WordPress Freelancer aus der Region Hannover; verbundene
  Kompetenz technisches SEO, Tracking und Conversion. Maßgeblich sind
  `docs/standards/BRAND_AND_COPY.md` und `docs/architecture/CONVERSION_ROUTING.md`.
- Drei Wege: direkte Projekte → `/kontakt/?type=project`, Agenturen →
  `/whitelabel-retainer/` (Platz 3 in der Navigation, direkt hinter den
  Leistungen; auf der Startseite seit
  2026-09-24 ein leiser Nebenausgang unter den Leistungen), Energie-Intent →
  `/solar-waermepumpen-leadgenerierung/#marktcheck`. Der Marktcheck ist kein
  globaler CTA.
- Kopf: `.leiste` aus `system.css` plus `leiste.js`, gerendert von
  `template-parts/site-header.php`. Seit 2026-10-01 entscheidet
  `hu_funnel_context()` (`inc/funnel-doors.php`) Modus und Tür; Kopf und Fuß
  lesen dieselbe Entscheidung. Modus `voll`: Wortmarke, Leistungen
  (`/#angebote`), Für Agenturen, Haarlinie, Referenzen (`/referenzen/`, Ziel
  aus `hu_get_results_nav_url()`), Über mich und die passende Anfragetür.
  Kopfzeile und Klappblatt führen dieselben vier Punkte. Auf den 13 Seiten
  in `hu_offer_header()` ersetzen Sprunglinks die vier Punkte. Die Anfragetür
  übernimmt den jeweiligen Leistungsbezug. Der Website-Konfigurator aktualisiert
  beide Links im Kopf. Fuß und WordPress-Menü bleiben unabhängig. Solar bleibt als
  Spezialisierung im ruhigeren Fußverzeichnis erreichbar. Modus `leser` (Einzelbeiträge): Wortmarke,
  Artikelpfad „Wissen / Dossier“, die Tür, kein Hauptmenü; der frühere
  Lesekopf (`article-reader-header.php`, `blog-header.css`) ist entfallen, die
  Klasse `nexus-article-reader-header` bleibt als Haken für die Artikel-
  Stylesheets. Modus `fokus` (Solar-Seite, `inc/header.php` rendert die Leiste
  dort): Wortmarke und nur der Marktcheck mit getrennten Feldern für
  Bezeichnung und Kanonpreis (Abstand `--s1`) auf `#marktcheck`, nicht sticky,
  höchstens 56 px; unter 561 px als gefüllter Button (44 px).
  Sofortkontakt steht im Seiteninhalt. Die Tür ist kontextabhängig (Matrix in
  `docs/architecture/conversion-routing/header-footer.md`): Projekt anfragen (ohne Betrag),
  Tracking anfragen („ab“ Messung-Setup), Test-Sprint anfragen, Marktcheck
  (bezahlt) oder Sofortkontakt; Beträge kommen aus dem Kanon. Quelle der
  Punkte ist `hu_get_site_header_navigation_contract()` in
  `inc/commercial-routing.php`; Klappblatt, 404-Seite, gespeichertes
  WordPress-Menü (`inc/menu-setup.php`, nur Backend-Zustand, nirgends
  gerendert) lesen denselben Contract.
  `aria-current="page"` nur auf dem Link, der die Seite ist;
  `aria-current="true"` nur für einen tatsächlich verlinkten Bereich.
  Referenzen und Person markieren ihre jeweils eigene Seite mit `page`. Unter 1081 px bleibt die Tür in der Zeile
  neben „Menü“ (unter 561 px als Kurztext, unter 371 px ohne Betrag, unter
  340 px nur im Blatt); auf Seiten mit Sticky-CTA-Leiste übernimmt unter
  761 px die Leiste. Das Klappblatt scrollt selbst, wenn es höher als der
  Viewport ist (Handy quer). Auf `/kontakt/` entfällt die Tür.
  `HU_FEATURE_SOLAR_DOORS` (Vorgabe `false`, `inc/feature-flags.php`) steuert
  den Anker der historischen Analyse-Tür, die im Solar-Kopf und Energie-
  Fußregister nicht erscheint. Sofortkontakt führt unabhängig vom Flag auf
  `/kontakt/?type=project&focus=sofortkontakt`.
  `/whitelabel-retainer/` hat eine eigene Seitennavigation aus derselben
  `.leiste` (`template-parts/whitelabel-header.php`), ohne Klappblatt, mit der
  Tür „Projekt einschätzen lassen“ ohne Betrag (Action
  `cta_whitelabel_header_task_brief` bleibt, `data-door="aufgabe"`).
  Auf der Startseite (über `startseite-strecke.css/.js`) ist „Leistungen“ nur
  aktiv, solange `#angebote` im Blick ist (`aria-current="location"`), ohne
  JavaScript neutral; die Wortmarke trägt `aria-current="page"`. Der
  Menüknopf hat kein eigenes `aria-label`, der sichtbare Text
  „Menü“/„Schließen“ ist sein Name.
- Fuß: `template-parts/site-footer.php` liest den zentralen Contract und
  `hu_funnel_doors()`. Das Türregister führt Website-Projekt, Tracking und
  Agenturen. Der gesamte Fuß enthält keine Preise, Marktcheck-Links oder
  Kampagnenparameter. Auf Startseite, Kontakt, Conversion und Referenzübersicht
  entfällt das Register zugunsten des jeweiligen Abschlusses.
  Das Verzeichnis führt 17 Links unter „Website & WordPress“, „Messung &
  Conversion“, „Profil & Belege“ (mit der PV-Fallstudie) und „Solar &
  Wärmepumpe“ (Eigenes Anfragesystem und Meta Ads für PV-Betriebe).
  Unter 640 px lassen sich die vier Gruppen ohne JavaScript per Tastatur
  aufklappen. Ab 640 px sind alle Links direkt sichtbar.
  Impressum und Datenschutz stehen in der Schlusszeile neben
  „© Jahr Haşim Üner · WordPress-Entwickler“. Die Kontaktzeile heißt
  „Kontakt“. Bestehende Solar- und Tracking-Anfragewege bleiben aktiv.
- 404: dieselben Wege wie der Kopf plus Startseite und Blog; kein Marktcheck.
- Prüfung: `scripts/tests/navigation-contract.php` (Contract, Ziele,
  aria-current, bekannte Routen) und `scripts/tests/navigation.spec.cjs`
  (Desktop, Mobil, Tastatur, ohne JavaScript) laufen in CI.
