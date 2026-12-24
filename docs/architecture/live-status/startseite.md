# Live-Status: Startseite und Personenseite

## `/`

**`/`** (`front-page.php`): Money Page für direkte WordPress-Projekte.
Schichtenfolge am 2026-10-09 umgesetzt und auf der normalen Live-URL geprüft.
Title „WordPress Freelancer Hannover: Websites & Tracking | Haşim Üner“,
Query-Owner für `wordpress freelancer` und `wordpress freelancer hannover`.
**Stand 2026-11-19 (Entschlackung, ersetzt die älteren Angaben unten, wo sie
widersprechen):** Das Besuchsprotokoll im Hero (Herkunft, LCP, Klick,
Abschnitte, Scrolltiefe, Etikett „Ihr Besuch kam über“, Signal,
`home_hero_station`, `home_protocol_privacy`) und seine FAQ sind entfallen;
an seiner Stelle steht das Portrait (480×600, `fetchpriority="high"`, ohne
Lazy-Load), das bisher im Abschluss stand. Direkt unter den Hero-Aktionen
stehen die drei Sonderwege Wartung, Agenturen, Solar & Wärmepumpe
(`home_door_*`, Sektion `hero`); der Block „Drei Fälle mit eigenem Weg“
(`#eignung`) entfällt. Preise: Neubau bleibt drei Karten, „Ihre Website steht
schon“ ist eine Liste mit fünf Zeilen (Conversion-Analyse, Conversion-Tracking,
Übernahme-Check, Weiterentwicklung, SEO-Befund; Name · Kanonpreis ·
Unterseite). Fall: primär Marktcheck (`home_work_marktcheck`), sekundär
Anfragestrecke für andere Branchen. Vier FAQ. `startseite-strecke.js` misst
nur noch die Ladezeit für Station „Seite“ und Prüfstand; White-Label nutzt
dasselbe Skript unverändert (Linie, Ende-Zeit).
**Startseitenentwurf vom 06.12.2026 (Livegang nach Merge).** Auf Projektanfrage
und Preise folgt der PV-Fallbeleg mit den Werbekosten je eigener Anfrage
und dem erreichten Zeitraum; daneben steht der Einkaufspreis je
Portal-Anfrage als Vergleich. Mobil folgen danach Person und Spezialwege.
Die Herkunft wird bei identifizierbarer Quelle lokal im Prüfstand gezeigt.
Die Angebotswahl „Neu bauen“ / „Bestehende Website verbessern“ unterstützt
Tastatur und Direktanker. Ohne JavaScript stehen beide Angebote untereinander.
Aus dem Bestandsangebot führt ein Link zur Anfragestrecke.
Reihenfolge: Einstieg, Angebote, Fall mit verlinkter Formular-/CRM-Demo,
sechs Stationen, Übergabe, Prüfstand, Fragen, Anfrage.
CTA-Hierarchie seit 2026-10-30: gefüllt ist nur „Projekt anfragen“ (Hero,
Abschluss); die sechs Angebots-Buttons, Fall-CTA und alle
Ersteinschätzungs-Buttons sind still (`.tun.still`). Im Abschluss steht die
Projektanfrage zuerst mit dunklem Rahmen (`.st-einstieg--haupt`), die
Ersteinschätzung unter den Preisen ist eine Haarlinienkarte statt Tafel.
Belegleiste im Hero: Fallwert und Prüfstand-Zähler (`home_proof_strip_pruefstand`);
der Preisbeleg entfällt, der Preis steht nur im Kicker.
Prüfstand (`#pruefstand`) ist seit 2026-10-30 die zweite dunkle Messfläche:
Protokoll „Diese Website“ mit fünf Stationen (Änderung, Prüfungen, Freigabe,
Livegang, Ihr Aufruf). Commit, Prüfläufe, PR und Zeitpunkt liest
`nexus_get_deploy_proof()` aus `.nexus-deploy-sha` und
`.nexus-deploy-proof.json`; beide schreibt `deploy.yml`
(`scripts/stamp-deploy-proof.py`, `continue-on-error`). Fehlt die Datei,
stehen dort die Regeln statt Zahlen. Neben der LCP steht Googles Schwelle
„gut bis 2,5 s“, nur bei echter LCP; die Zeile ist reserviert, damit die
Spur nicht springt.
Hero und Startseiten-Kopf sind seit dem Umbau zur Messfläche dunkel; die
gemeinsamen Flächen-, Raster- und Maskenregeln mit White-Label liegen einmal
in `startseite-strecke.css`. Vier H1-Zeilen zeigen dieselbe Aussage; die Quelle
dieses Besuchs hängt als dekoratives Etikett am letzten Satz. Die Herkunft
bleibt in Station 01 für Hilfstechnik lesbar. Der Kicker enthält den Kanonpreis
als Klartext. Seit dem zweiten Produktdurchgang vom 04.10.2026 führt die
einzige Hauptaktion im Hero zur Projektanfrage (`home_head_contact`),
daneben „Leistungsumfang & Preise“; ein leiser Case-Link folgt bei jeder
Breite. Der frühere doppelte Preislink und Hero-Ersteinschätzungs-CTA entfallen.
Das Protokoll ist die Bahn aus demselben Stationsarray wie Abschnitt 02:
Herkunft, LCP und Klickstatus („noch offen“ / „geöffnet · Ort“), danach die
gedämpften Stationen Messung, CRM und Anfrage. Das Signal hält bei Formular;
Stationslinks (`home_hero_station`, Label = Slug) öffnen und fokussieren das
passende native Akkordeon. Person und Belege folgen der Bahn im Hero.
Die frühere Hero-Seitennavigation entfällt. Bestehende Angebots-, Stations-,
Beleg- und Anfrageanker bleiben trotz der neuen Reihenfolge erhalten.
Sechs Stationen sind native exklusive Akkordeons, die erste ist offen.
Der dokumentierte Fall (`#arbeiten`, `#systemprojekt`) folgt auf die Angebote:
heller Hintergrund, Drei-Phasen-Verlauf aus dem E3-Kanon und eine dunkle
Messtafel mit maßstäblichen CPL-Balken. Diese wachsen einmal beim Sichtkontakt
ausschließlich per Transform. Der Prüfstand enthält das Livegang-Protokoll,
PageSpeed mit dem lokal gemessenen LCP und die Referenzen (`#referenzen`).
Seit 2026-11-13 stehen die sechs Angebote in zwei Ausgangslagen
(`#angebote-neu-h`: 01–03 neu bauen; `#angebote-bestand-h`: 04–06 bestehende
Website prüfen, messen, übernehmen). Reihenfolge, Nummern, Anker und Hooks
bleiben gleich. Website- und Landingpage-Zeile nennen den Textumfang (Website:
fertige Texte, Texterstellung optional; Landingpage: Text enthalten), damit der
höhere Landingpage-Festpreis neben „ab“ beim Website-Einstieg erklärt ist.
Unter sechs Angeboten (`#angebote`, alle Schema-Anker erhalten; Kleingedrucktes
steht im Preishinweis oder auf der Detailseite) stehen Weiterentwicklung,
Hosting-Hinweis und eine bedingte Ersteinschätzungs-Karte: Website-URL/Ziel,
schriftliche Befunde beziehungsweise Absage und Antwortzeit aus dem Kanon.
Landingpage-Anfragen tragen `focus=landingpage`. Tracking erscheint als
Grundprodukt; Server-Side, Meta und CRM sind bedarfsabhängige Erweiterungen.
Die H1 endet mit „was funktioniert“; Herkunft und CRM werden nur im
vereinbarten, technisch verfügbaren Umfang zugesagt.
Übergabe enthält
Eigentum, Ausfall-Einwand, Projektablauf und die Nebenwege zu White-Label und
Solar/Wärmepumpe. Fünf sichtbare FAQ teilen ihr Array mit dem FAQPage-Schema.
Der Abschluss (`#anfrage`, `#kontakt`) bleibt hell und enthält zwei Einstiege,
die nächsten Schritte und das Portrait. Dunkel sind Hero-Messfläche,
Messtafel und Prüfstand. Die gefüllte Zeile „was funktioniert.“ der H1 ist
Generated Content (`data-text`), damit der Satz nur einmal im Text steht.
Die Messlinie liegt in der linken Rinne und folgt
einer Lesekante bei 45 % der Fensterhöhe; am Seitenende ist alles erreicht.
Ohne JavaScript bleiben Stationen und FAQ bedienbar, das Protokoll bleibt leer.
Bei reduzierter Bewegung stehen Etikett und Signal nach 200 ms im Endzustand;
die Leselinie folgt ohne Übergang dem Scrollstand. Ohne JS fehlen Etikett und
Signal, die H1 bleibt gefüllt, Messwerte stehen auf „…“ mit Ausfallhinweis.
Die Hero-Choreografie startet nach `document.fonts.ready`, animiert nur Transform
und Opacity und vermisst Etikett und Bahn bei Größenwechseln neu.
Hypothese ab Freigabe 04.10.2026: klarere Projektanfragen im Hero bei
erhaltenem Ersteinschätzungs-Weg nach den Angeboten. Sechs Wochen
nach Livegang `home_head_contact` (Section = hero) und
`home_hero_station` gegen den vorherigen Zeitraum prüfen; Stationsöffnungen
sind ein neuer Hook und haben vor diesem Release keine eigene Baseline.
Das Protokoll zeigt lokale Herkunft (UTM oder Verweis-Domain), Ladezeit,
erreichte Abschnitte, Scrolltiefe und den Ort einer Anfrage-Aktion, auch im
globalen Kopf. Es sendet und speichert nichts (`strecke-js-privat`).
Der Ersteinschätzungs-Schalter gilt für Kopf, Hero, Fall, Preise und Abschluss;
ohne Versuch führen die Einstiege zur Projektanfrage; die zusätzliche
Ersteinschätzungs-Zeile am Preisabschluss entfällt, der Kickerpreis bleibt.
Das globale Fußregister entfällt nur auf der Homepage; Verzeichnis,
Kontaktzeile und Absender bleiben. `/wordpress-freelancer-hannover/` leitet
unverändert per 301 hierher. Beobachtung nach sechs Wochen ab Livegang:
Fall-CTA gegen Hero-CTA und Qualität der Einsendungen, siehe Experiment-Doku.
Bei der Anfragestrecke ist serverseitiges Tracking nur in der Variante
mit CRM-Anbindung enthalten.

## `/hasim-uener/`

**`/hasim-uener/`** (`page-hasim-uener.php`): Personenseite mit
Person-/ProfilePage-Bezug; `/uber-mich/` leitet per 301 hierher. Seit
2026-12-20 vier überarbeitete Kapitel (Mein Weg, Mein Blick, Arbeitsweise,
Zusammenarbeit) mit redaktionellem Hero auf `--zone`, sauberem Portraitrahmen,
4-Spalten-Index und zweispaltiger Abschluss-`.tafel`; Title „Über mich:
Haşim Üner | WordPress-Entwickler“. Sichtbarer Legacy-Breadcrumb-Balken
entfällt; `BreadcrumbList` und `ProfilePage` JSON-LD bleiben in
`inc/org-schema.php`.
