# Brand & Copy Standards

Single source of truth for positioning, tone, and copy direction.
Skills reference this file instead of duplicating brand rules.

## Fakten stehen nie als Text

**Kontaktdaten, Antwortzeit, Preise und Kennzahlen werden nirgends
ausgeschrieben. Sie werden aus dem Kanon gelesen.**

Der Kanon liegt in `blocksy-child/inc/canon/`: `messaging-canon.php` (Kontakt,
Antwortzeit, Wertanker), `pricing-canon.php` (Preise), `e3-proof-canon.php`
(Case-Kennzahlen), `diagnose-canon.php` (Diagnose-Stufen), `market-canon.php`
(fremde Marktzahlen mit Quelle), `reference-canon.php` (Referenzen).

Wo der Wert herkommt, hängt davon ab, wo er hin soll:

| Oberfläche | Zugriff |
|---|---|
| PHP-Template, Partial, `inc/*.php` | Getter aufrufen: `hu_get_contact_email()`, `hu_response_promise()`, `hu_e3_metric()`, `hu_foundation_price_display()` … |
| Gutenberg, ACF, Widget, Menü | Shortcode: `[nx_email]`, `[nx_antwortzeit]`, `[hu_price]`, `[hu_message]`, `[hu_markt]` (fremde Marktzahl, Quelle sichtbar daneben) |
| JavaScript | über `wp_localize_script()` aus PHP durchreichen, nie im Skript setzen |
| JSON-LD / Schema | denselben Getter wie die sichtbare Copy |
| E-Mail-Templates | denselben Getter wie die sichtbare Copy |

Auch der Fallback zählt. `function_exists( 'x' ) ? x() : 'der Wert als Text'`
ist eine zweite Fassung mit Verfallsdatum — der Kanon wird von `functions.php`
unbedingt geladen, der Getter darf direkt aufgerufen werden.

Warum: jede ausgeschriebene Zahl ist eine Kopie, die beim nächsten Wechsel
stehen bleibt. Genau so standen zeitweise drei Kontaktadressen und drei
Antwortzeiten gleichzeitig auf der Website — die schwächste davon im Formular,
also genau dort, wo abgeschickt wird.

Erzwungen wird die Regel von `scripts/canon-guard.sh` gegen die Sperrliste in
`scripts/canon-forbidden-values.txt`. Der Guard läuft in der CI und im
Theme-Build, also vor jedem Deploy, und kennt als Ausnahme nur den Kanon selbst.
Ändert sich ein Wert, wird er im Kanon geändert und die abgelöste Fassung in die
Sperrliste aufgenommen — nicht andersherum.

## Identity

- Entity / Marke: **Haşim Üner**, hasimuener.de
- Fachliche Klammer: **WordPress · Tracking · Conversion**
- Wortwahl Tracking (seit 2026-12-17): Auf der Startseite und in der E-Mail-Signatur spricht die Copy Betriebe auf Deutsch an: `Erfolgsmessung`, `Messung`, `Messplan` oder konkret, was der Kunde sieht (welche Anzeige oder Seite eine Anfrage gebracht hat). `Tracking` bleibt dort, wo danach gesucht wird oder ein Fachbegriff erwartet wird: SEO-Titles, Navigation, Linktexte zum Tracking-Angebot, Produktnamen (`Conversion-Tracking`, `Server-Side Tracking`), Fachseiten und White-Label. Die interne Klammer oben bleibt für Entity und Schema unverändert.
- Öffentliche Rolle: **WordPress-Entwickler** für Unternehmen; für Agenturen zusätzlich White-Label-Partner. Die Startseite bleibt aus SEO-Gründen Query-Owner für `wordpress freelancer` / `wordpress freelancer hannover`, ohne „Freelancer“ zur globalen Entity-Rolle zu machen.
- Kernkompetenzen: WordPress-Entwicklung, technisches SEO, Tracking/Attribution, Server-Side Tracking, Landingpages/Funnel, Conversion-Optimierung
- Drei Leistungen (seit 2026-12-24): **Webentwicklung** (mit technischer SEO-Basis), **Conversion-Tracking**, **Performance-Marketing**. Jede ist einzeln beauftragbar. Satz: „Sie sehen, welche Werbung Anfragen bringt. Dafür baue ich Ihre WordPress-Website oder Ihren Shop, richte die Messung ein und betreue Ihre Werbung.“ „Aufträge“ statt „Anfragen“ nur, wo die Rückmeldung aus dem CRM Teil des Angebots ist
- Hauptversprechen: Fertig ist die Arbeit erst, wenn eine echte Testanfrage (oder ein Testkauf) beim Kunden ankommt
- Performance-Marketing ist eine der drei Leistungen, aber **nicht** der globale Rollen-Claim. Auf der White-Label-Seite bleiben Kampagnen bei der Agentur
- Nicht behaupten: „einzigartig“, „der Einzige“, „exklusiv“, „High Performance“, „holistisch“. KI ist kein eigenes Angebot, sondern Teil der Arbeitsweise mit persönlicher Verantwortung
- Solar, Wärmepumpe und Speicher bleiben eine **spezialisierte Vertikale mit eigenem Funnel und starkem Proof**, nicht mehr die einzige globale Positionierung
- Nicht: reine Webdesign-Agentur, reine Performance-Marketing-Agentur, reine Beratung, allgemeiner Full-Service-Bauchladen

## Positioning

**Haşim Üner verbindet WordPress-Entwicklung, Tracking und Conversion so, dass Websites, Landingpages und Anfragesysteme technisch zusammenpassen und messbar werden.**

Die Website hat drei Geschäftspfade. Die Startseite gehört den direkten WordPress-Projekten. Die Hauptnavigation führt Leistungen, Für Agenturen, Referenzen und Über mich; daneben steht der kontextabhängige Anfragebutton. Solar/Wärmepumpe bleibt als Spezialisierung im ruhigeren Fußverzeichnis und als Nebenweg auf der Startseite erreichbar. Tracking bleibt Teil der Leistungen mit eigenem fachlichem Einstieg. Ihre eigenen Seiten und Anfragewege bleiben unverändert:

1. **Direkte Unternehmen / WordPress-Projekte** → `/` bzw. generische Projektanfrage
2. **Agenturen** → `/whitelabel-retainer/` bzw. Projekt einschätzen lassen / Erstprojekt
3. **Solar / Wärmepumpe / Speicher** → `/solar-waermepumpen-leadgenerierung/` bzw. Marktcheck

Die Startseite ist zugleich Marke und direkte Freelancer-Money-Page. Sie übernimmt die frühere Freelancer-Seite vollständig; deren URL leitet dauerhaft auf `/` weiter. White-Label und Solar/Wärmepumpe behalten ihre eigenen Anfragewege. Entscheidung: `docs/decisions/homepage-freelancer-konsolidierung.md`.

## Commercial Architecture

### Globaler Einstieg

- `/` = zentraler direkter WordPress-Einstieg + Leistungen, Proof und Projektanfrage; SEO-Owner für den Freelancer-Intent
- Globale sichtbare Kompetenz: WordPress, technisches SEO, Tracking, Conversion
- Globaler generischer CTA außerhalb der Spezialfunnel: **Projekt anfragen**

### Direkte Zusammenarbeit

- `/` = Money Page für `wordpress freelancer hannover`, `wordpress freelancer` und unterstützend `wordpress experte hannover`
- Zielgruppe: direkte Auftraggeber, die mit der ausführenden Person arbeiten wollen
- Differenzierung: Entwicklung + Tracking/Attribution + Server-Side Tracking + Funnel/CRO + technisches SEO + Performance/Accessibility
- Die Startseite spricht Betriebe an, die eine WordPress-Website oder einen WooCommerce-Shop neu bauen oder übernehmen lassen wollen, und zeigt die Strecke vom ersten Klick bis zum Auftrag. Belege: PV-Fall für Anfragen, eigener Shop (Domdar, Shopify) für Bestellungen. Der Prüfstand führt zur unabhängigen Ladezeitmessung und zum öffentlichen Quellcode.
- Bei wenigen Referenzen überzeugt die Copy durch Fachwissen: konkret zeigen, woran Anfragen oder Bestellungen hängen (Strecke, Marge nach Werbung, Kasse, Kaufmessung), statt Kundenlisten zu behaupten. Domdar nie als WooCommerce- oder Kundenprojekt bezeichnen.
- Primärer nächster Schritt: Projektanfrage / Scope klären

### White-Label für Agenturen

- `/whitelabel-retainer/` = eigener Agentur-Einstieg
- Zielgruppe: Performance-, Web-, SEO- und Full-Service-Agenturen mit Umsetzungsbedarf
- Lieferfelder: WordPress (Landingpages, Ladezeit, technische SEO), Tracking, Anfragestrecken bis ins CRM, Barrierefreiheit (WCAG 2.1 AA); jede Leistung beginnt mit dem Anlass aus Sicht der Agentur
- Die Lieferfelder folgen einem Kundenprojekt vom WordPress-Entwurf bis zur Testanfrage im CRM. Das Schichtmodell veranschaulicht die vier einzeln beauftragbaren Leistungen.
- Kopf, Hero und mobiler Sticky-CTA führen mit „Projekt einschätzen lassen“ zum Formular der Route (`?case=aufgabe`). Der Preislink springt zum Angebot. Die explizite Angebotsphase (`?case=angebotsphase`) ist nach den Preisen und neben dem Formular erreichbar.
- Der erste Bildschirm nennt Agenturen, White-Label-WordPress-Entwicklung, Tracking und die Kalkulation vor der Zusage. Das Live-Protokoll demonstriert die Prüfweise an dieser Seite.
- Bei den technischen Belegen zeigt ein eigener Abschnitt das Livegang-Protokoll mit Commit, Prüfläufen, Freigabe, Livegang und Browsermessung.
- E3 steht als öffentliches Projekt mit dem eigenen Beitrag vor den technischen Belegen. Keine Kennzahlen oder Verknüpfung mit der anonymen Fallstudie. White-Label-Referenzen nur mit Freigabe der Agentur.
- Zitate, Logos, Projektzahlen, pauschale Verfügbarkeitsangaben und Stundensätze bleiben durch die bisherigen Regeln zur Agentur-Copy begrenzt (Sperrliste `wl-*`).
- Kundenschutz, vertrauliche Zusammenarbeit und Übergabe konkret beschreiben. Die Agentur entscheidet über den Kontakt zu ihren Kunden.
- Der Festpreis gilt für den vereinbarten Umfang. Der Rechner zeigt den Abstand zwischen Agenturpreis und Verkaufspreis vor Eigenkosten. Der öffentliche Endkundenpreis dient nur bei gleichem Umfang als Vergleich (derzeit Server-Side-Setup).

### Solar / Wärmepumpe / Speicher

- `/solar-waermepumpen-leadgenerierung/` = spezialisierte Branchen-Money-Page
- Der Marktcheck bleibt **ausschließlich der primäre Einstieg für den Energie-Cluster**
- Solar-/SHK-Unterseiten, Portalvergleiche und Lead-Kauf-Intent dürfen weiterhin auf den Marktcheck führen
- E3 bleibt der wichtigste fachliche Proof für Nachfrageaufbau, Tracking, Vorqualifizierung und Conversion

### Namentliche E3-Referenz auf Anfrage-Website und Referenzübersicht

- Freigegeben am 05.10.2026: E3 New Energy als Unternehmensreferenz für die
  aufgebaute Funnel-Architektur vom Klick bis zur CRM-Übergabe nennen.
- In diesem Projektporträt keine Kennzahlen, Ergebniszusage oder Verlinkung
  zur separaten anonymisierten Fallstudie. Die Beschreibung nennt den eigenen
  Beitrag; der aktuelle Website-Screenshot zeigt den öffentlichen Stand.
- `hu_website_reference_projects()` in `reference-canon.php` besitzt die
  Auswahl und Projektcopy dieser Produktseite. Die neue Referenzübersicht nutzt `hu_reference_case_projects()` für zwei
  kompakte Fälle aus diesen vorhandenen Projektbeschreibungen. Die übrigen
  Referenzflächen behalten ihre bisherige Auswahl. Die größere E3-Strecke ist kein Beleg für
  den Inklusivumfang des Grundprodukts.

## CTA- und Routing-Regeln

**Suchintention, Seitenrolle und Conversion-Ziel sind getrennte Entscheidungen.** Eine Seite darf ihre Query besitzen und trotzdem auf einen anderen nächsten Schritt führen.

- Energie-/Portal-/PV-/Wärmepumpen-Intent → Marktcheck
- Agentur-/White-Label-/Partner-Intent → White-Label-Formular „Projekt einschätzen lassen“
- Direkter WordPress-, Tracking-, CRO-, technischer SEO- oder Landingpage-Intent → Projektanfrage; eine Fachseite bleibt dabei selbst Query-Owner
- Startseite → direkte Projektanfrage; sichtbare Brücken für Agenturen und Solar/Wärmepumpe
- Eine rankende Fachseite **nicht** auf eine andere Money Page umleiten, nur weil deren CTA besser passt
- `/server-side-tracking-b2b/` bleibt z. B. Query-Owner für Server-Side-Tracking-Intent; der CTA muss deshalb nicht zum Solar-Marktcheck führen
- `/wordpress-agentur-hannover/` bleibt Query-Owner für den lokalen Agentur-Intent, ist aber **keine globale Rollenbeschreibung** und braucht keinen Header-Slot

Details und konkrete Zuordnung: `docs/architecture/CONVERSION_ROUTING.md`.

## Informationsschichten auf Angebotsseiten

- Orientierung bleibt sichtbar: Zielgruppe, Ergebnis, Produkt, Preisrahmen und
  nächster Schritt.
- Die Kaufentscheidung braucht sichtbaren Kernumfang, belastbaren Arbeitsbeleg,
  Voraussetzungen, wesentliche Ausschlüsse und zusätzliche laufende Kosten.
- Technik, ausführlicher Ablauf, Methodik, Rechner und weitere Referenzen
  können als native `details` vertieft werden. Wichtige Preis- oder
  Leistungsgrenzen werden dadurch nicht verborgen.
- Ein Preisvergleich zwischen Website und Landingpage erklärt den
  unterschiedlichen Text- und Grundsystemumfang. Das Landingpage-Produkt
  umfasst eine Angebotsseite mit Text, Formular, verfügbarer Herkunft und
  vereinbarter Seiten-Conversion in vorhandenen Konten; ein vollständiges
  Tracking-Setup ist separat.
- Tracking wird als Grundprodukt mit fünf Lieferbausteinen erklärt.
  Server-Side, Meta CAPI und CRM-Rücksignale sind begründete Erweiterungen;
  der vorhandene Preiskanon bleibt erhalten. Die Server-Side-Fachseite
  benennt ihren eigenen Gesamtumfang und zusätzliche Hostingkosten.
- Arbeitsbelege zeigen den tatsächlichen Projektanteil und seine Grenzen.
  Ein Ergebnis aus einem Gesamtprojekt ist keine Prognose für ein einzelnes
  Produkt. Herkunft wird nur im technisch verfügbaren Umfang zugesagt.

## Zusagen mit Zeitangabe

Eine Antwortzeit, sitewide: **innerhalb von 24 Stunden werktags**. Sie steht im
Canon und gehört nie als Literal in Template, FAQ, Meta-Description, JSON-LD,
Formular oder E-Mail.

| Zusage | Quelle | Gilt für |
|---|---|---|
| Antwort auf eine Anfrage | `hu_response_promise()` in `inc/canon/messaging-canon.php` | Jede Anfragestrecke: Startseite, White-Label, Kontakt, Fachseiten |
| Marktcheck-Befund | `hu_marketcheck_reply_label()` in `inc/canon/diagnose-canon.php` | Nur Marktcheck und Analyse-Intake im Energy-Funnel |
| Editor-Inhalt (Gutenberg, ACF, Widgets) | Shortcode `[nx_antwortzeit]` | Alles, was nicht im Repo liegt |

Der Marktcheck-Befund ist ein eigener **Vorgang** — ein händisch geschriebener
Befund, keine Antwort auf eine E-Mail. Er hat deshalb einen eigenen Getter, seit
2026-09-18 aber keinen eigenen Wert mehr: `hu_marketcheck_reply_label()` liest
`hu_response_promise_short()`. Wo beides nebeneinander steht, muss die
Marktcheck-Zusage das Wort „Befund" tragen, sonst liest sie sich als zweite
Antwortzeit.

Warum gezählte **Arbeitsstunden** und nicht Kalenderstunden: der Einwand gegen
eine Stundenangabe war immer, dass sie über ein Wochenende nicht einlösbar ist.
Das trägt der Zusatz „werktags". `nexus_compute_intake_response_deadline()` in
`inc/review-crm-qualification.php` rechnet nach derselben Regel und liest dieselbe Konstante
(`HU_RESPONSE_HOURS`), damit der berechnete Termin in der Bestätigungsmail und
die sichtbare Zusage nicht auseinanderlaufen können.

Die abgelösten Fassungen stehen in `scripts/canon-forbidden-values.txt` und
werden von `scripts/canon-guard.sh` repo-weit geblockt — in CI und im
Theme-Build, also vor jedem Deploy. Sie hier noch einmal aufzuzählen wäre eine
zweite Liste.

Die Support-Frist der Tracking Care ist keine eigene Größe mehr: Im laufenden
Care-Vertrag gilt dieselbe Antwortzeit wie für Anfragen, ausgegeben über
`hu_response_promise()`. Die frühere eigene Kanon-Konstante `HU_TRACKING_RESPONSE_BUSINESS_DAYS`
ist entfernt.

## Sichtbare Kontaktwege

Eine Adresse, eine Nummer, beide aus dem Canon. Zwei aktive Adressen sitewide
sind eine Frage zu viel für den Empfänger.

| Weg | Wert | Quelle |
|---|---|---|
| E-Mail | `kontakt@hasimuener.de` | `hu_get_contact_email()` in `inc/canon/messaging-canon.php` |
| E-Mail-Link | `mailto:` auf dieselbe Adresse | `hu_get_contact_mailto()` ebenda |
| E-Mail im Editor-Inhalt | — | Shortcode `[nx_email]` |
| Telefon | `0176 76596580` / `tel:+4917676596580` | `hu_get_contact_phone()` ebenda |

Die früheren Alias-Adressen nehmen weiter Post an, werden aber in keiner
sichtbaren Copy, keinem Schema und keinem Formularhinweis mehr ausgegeben.
Welche das sind, steht in `scripts/canon-forbidden-values.txt` und wird von
`scripts/canon-guard.sh` erzwungen — das ist die einzige Liste davon.

**Ohne Ausnahme, seit 2026-09-18:** Impressum und Datenschutzerklärung lesen
denselben Canon. Der rechtlich benannte Kontaktweg ist derselbe wie der
beworbene; ihn getrennt zu pflegen hat nur die Chance erhöht, dass eine der
beiden Seiten stehen bleibt. Der Absender der Transaktionsmails kommt weiterhin
aus der Laufzeitkonfiguration (`inc/mail.php`), nicht aus dem Canon — wo Copy
den Absender benennt, muss beides zusammenpassen.

## Tone

- Klar, direkt, technisch verständlich, entscheidungssicher
- Keine aufgeblasene Agentur-Sprache
- Konkrete Wirkung vor Feature-Listen
- Technik und Marketing zusammen erklären, nicht als künstlich getrennte Disziplinen
- Proof vor Behauptung
- Kein Rollen-Claim, der mehr verspricht als Website und Leistungen tatsächlich abbilden
- Keine Gedankenstriche (`–`, `—`) in Headlines. Stattdessen Punkt, Doppelpunkt
  oder zwei kurze Sätze. Bindestriche in Komposita wie `PV-Anfragen` bleiben erlaubt.

## Preferred Terms

Global bevorzugt:

`WordPress`, `Tracking`, `Conversion`, `Conversion-Optimierung`, `technisches SEO`,
`Server-Side Tracking`, `Landingpage`, `Funnel`, `Projekt`, `direkte Zusammenarbeit`,
`White-Label`, `messbare Anfragen`, `Tracking & Attribution`, `Performance`, `Core Web Vitals`

Im Energie-Cluster zusätzlich:

`Anfragesystem`, `eigene Anfragen`, `Portal-Abhängigkeit`, `Leadkosten`,
`Kosten pro Anfrage`, `qualifizierte Anfragen`, `Abschlussquote`,
`Vorqualifizierung`, `Marktcheck`, `Solar`, `Photovoltaik`, `PV`,
`Wärmepumpe`, `Speicher`, `Energie-Anbieter`, `Handwerk`

`Founding Cohort 2026`, `Founding-Partner` und `Founding-Konditionen` sind
zurückgezogen und dürfen nicht mehr in Kundencopy auftauchen — ebenso wenig
Platzzähler oder Bewerbungsfristen. Wer den Betrieb hinter einer Umsetzung
benennen muss, schreibt `Umsetzungspartner` und erklärt ihn bei der ersten
sichtbaren Nutzung: kein Mitgründer, kein Anteilseigner, keine
gesellschaftsrechtliche Partnerschaft.

## Solar / Photovoltaik / PV

Die drei Begriffe sind keine Synonyme und haben feste Rollen innerhalb des Energie-Clusters.

| Begriff | Rolle | Wo |
| --- | --- | --- |
| `Solar` | Zielgruppen-/Cluster-Rahmen | Solar-Navigation, Branchen-Landingpage, Footer, Clustertexte |
| `Photovoltaik` | Produkt- und Suchbegriff | H1, Fließtext, Meta-Titles, Anchor-Texte |
| `PV` | Branchenkürzel | Komposita wie `PV-Anfragen`, `PV-Projekte`, `PV-Termine`, `Gewerbe-PV` |

Regeln:

- Nicht `Solar` schreiben, wenn konkret die PV-Anlage gemeint ist; Solarthermie ist ein anderes Gewerk und kein Angebotsschwerpunkt.
- `Wärmepumpe` bleibt gleichrangig neben `Photovoltaik`.
- Seit 2026-12-22 besitzt `/solar-leads-kaufen-alternative/` die Query `wärmepumpen leads`; der Abschnitt `#waermepumpe` bleibt produktspezifisch und wird nicht durch PV-lastige Copy verwässert.
- Bestehende Query-Ownership aus `docs/seo/query-ownership.csv` bleibt bestehen, solange neue GSC-Daten keine andere Entscheidung belegen.

## Anti-Patterns (Hard Bans)

- `Architekt für eigene Anfragesysteme` als globaler Rollen- oder Entity-Claim
- Solar/Wärmepumpe als angeblich einzige Zielgruppe auf globalen Seiten
- Marktcheck als globaler CTA auf fachfremden WordPress-/Tracking-/CRO-Seiten
- `Growth Audit` als user-facing Label
- `WGOS` und `WordPress Growth Operating System`: vollständig eingestellt, auch intern als Dashboard, Credits- oder Delivery-Modell. Aktive Energie-Preise bleiben eigenständige Angebotsdaten.
- `KI-Integration` als eigenständiges Angebot
- `Growth Architect` und generische Growth-Blasen-Begriffe
- `Performance-Marketing-Agentur` als Unternehmensidentität
- `Shopify` als Live-Positionierung
- `kostenlos` als alleiniges Wertversprechen
- erfundene Rankings, Referenzen, Umsatzversprechen oder Rich-Result-Versprechen
- SEO-Query-Owner löschen oder umleiten, nur um Conversion-Pfade zu vereinfachen
- gleicher CTA auf jeder Seite unabhängig von Suchintent und Zielgruppe
- Service-Kataloge, die Fähigkeiten nur stapeln, ohne den konkreten Projektkontext zu erklären

## Route: WordPress Agentur Hannover

`/wordpress-agentur-hannover/` bleibt eine bewusste lokale SEO-Route für den **Agentur-Intent** `wordpress agentur hannover`.

- Sie ist **kein globaler Rollen-Claim** und kein primärer Navigationspunkt.
- Der getrennte Freelancer-Intent gehört auf `/`.
- Der Begriff `WordPress Agentur Hannover` darf im SEO-Title/H1 dieser Route stehen, weil er die Suchintention besitzt.
- Die Seite beantwortet die Agentur-Suche direkt: H1 ohne Gegenfrage, danach zuerst Belege (öffentlich prüfbare Projekte, dokumentierter Fall) und Leistung. Der Vergleich klassische Agentur / direkte Verantwortung bleibt als Entscheidungshilfe weiter unten; anschließend führt die Seite zu den passenden Produkt-Ownern für Website, Tracking oder Conversion. Hintergrund (2026-10-30): Nach dem Umbau vom 2026-10-07, der die Agentur-Suche im Einstieg in Frage stellte, fiel die Seite in der Search Console für `wordpress agentur hannover` von rund Position 30 auf 36–37; die organischen Top 10 beantworten die Suche alle direkt.
- Copy dieser Route: kurze Sätze, Punkt statt Gedankenstrich-Kette. Ein Gedanke pro Satz.
- Benachbarte Kategoriebegriffe nicht wahllos ergänzen. Der Versuch mit `Webdesign-Agentur`, `Internetagentur` und `Webagentur` verschlechterte 2026 die Money-Query ohne belegten Zusatznutzen.
- Regressionen auf dieser Route prüft `agents/skills/seo-drift/scripts/drift-report.sh`.
- Plan 07.11.2026 (abgelöst): WooCommerce nur für bestehende Shops. Seit 14.12.2026 hat `/woocommerce-agentur-hannover/` eine eigene Shop-Route mit Neubau, Übernahme und Wartung (Fokus `woocommerce`); seit 17.12.2026 bietet die Startseite Shop-Projekte als eigene Karte an und verlinkt die Route. Die alte Freelancer-URL bleibt bei ihrer vorhandenen 301 auf `/`; Agentur- und Freelancer-Query-Owner bleiben getrennt.

## Route: Webdesign Hannover

`/webdesign-hannover/` ist eine lokale SEO-Route für `webdesign hannover` und `webdesigner hannover` (seit 2026-12).

- Sie ist **kein Rollen-Claim**. Die öffentliche Rolle bleibt WordPress-Entwickler, nicht Webdesign-Agentur.
- Belegt Gestaltung mit Arbeitsproben aus dem Referenzkatalog, nicht mit erfundenen Kundenprojekten.
- Primärer CTA: Projektanfrage mit `focus=website`. Preis und Bauzeit verweisen auf den Rechner des Website-Angebots, eigene Preise nennt die Seite nur aus dem Preiskanon.
- Fragen und FAQ-Schema stammen aus derselben Quelle (`inc/webdesign-hannover.php`).
- Nicht in Hauptnavigation oder Footer; Agentur- und Freelancer-Query-Owner bleiben unverändert.

## Route: WordPress Freelancer Hannover

`/` ist der zentrale direkte WordPress-Einstieg.

- Primärer Query-Owner: `wordpress freelancer hannover`
- Sekundär: `wordpress freelancer`; unterstützend `wordpress experte hannover`
- Targetet nicht `wordpress agentur hannover`
- Targetet keine White-Label-Queries
- SEO-Titel: `WordPress Freelancer Hannover: Websites & Tracking | Haşim Üner`. Hannover steht im SEO-Titel sowie in Kicker, Person, FAQ und Schema, nicht in der H1
- Die H1 nennt das Ergebnis für den Leser (seit 2026-12-24: „Websites, die vom ersten Klick bis zum Auftrag führen.“); WordPress steht im Satz darunter, in der Rolle und im SEO-Titel, keine reine Leistungsliste, und trägt keinen Ortsnamen. Abschnitt 02 (Strecke) erklärt die H1 direkt danach: sechs Stationen vom Klick bis zum Auftrag
- `WordPress Freelancer` darf auf dieser Route in SEO-Title, Metazeile und Rollenbeschreibung stehen
- GitHub, versionierter Code, Staging, Review und kontrollierte Deployments dürfen als Workflow-/Qualitätsbeleg sichtbar erklärt werden
- Lighthouse-Werte nur als Labtest bezeichnen; kein Ersatz für CrUX-/Felddaten
- Öffentliche Referenzen müssen direkt prüfbar sein
- Einstiegsschärfung 04.10.2026: Hero-Hauptaktion „Projekt anfragen“, leiser
  Link „Leistungsumfang & Preise“, Kanonpreis als Klartext und Case-Link darunter. Der PV-Beleg nennt reine Werbekosten je eigener Anfrage und den Zeitpunkt. Nach der Angebotswahl erklärt der Fall die Übergabe an den Vertrieb.
  „Projekt anfragen“ ist auch in Kopf, Fall und Abschluss der einzige allgemeine
  Anfrageweg; der Versuch „Kostenlose Ersteinschätzung“ ist seit 2026-12-30 abgeschaltet. Der Hero-Absatz
  nennt seit 2026-12-24 die drei Leistungen; dass Tracking bis ins CRM separat
  kostet, steht mit Preis im Leistungsblock `#angebote`.

## Route: Server-Side Tracking

`/server-side-tracking-b2b/` bleibt die fachliche Money Page für nicht ortsqualifizierte Tracking-Queries.

- Query-Ownership bleibt bei der Fachseite
- Ankertext `Server-Side Tracking`; das bloße `Tracking` in Kopf, Fuß und 404 führt auf das Tracking-Angebot `/ga4-tracking-setup/` (seit 2026-09-25)
- Primärer CTA: direkte Projektanfrage / Tracking-Scope klären
- Sekundärer Agentur-Hinweis ist erlaubt, wenn der Besucher erkennbar White-Label-Kapazität sucht
- Kein automatisches Routing in den Solar-Marktcheck

## Route: Online Marketing Freelancer

`/online-marketing-freelancer/` besitzt die Suchanfrage und verkauft die laufende
Betreuung von Website, Werbung und Messung. „Online Marketing Freelancer“ steht nur
auf dieser Route und in Links dorthin. Die globale Rolle bleibt **WordPress-Entwickler**;
Performance-Marketing bleibt eine Leistung, kein globaler Rollen-Claim.

- Verkauft wird ein fester Umfang, kein Stundenpaket und keine Stelle auf Zeit. Kein Stundensatz
- Preise und Laufzeit nur aus `hu_care_role_price()` und `hu_care_role_term_months()`
- Keine Zusage über die Zahl der Anfragen; Agenturen führt die Seite zu White-Label

## Route: White-Label

`/whitelabel-retainer/` ist ein eigenständiger Agentur-Einstieg und Teil der **globalen kommerziellen Architektur**.

- sichtbar in der Hauptnavigation als `White-Label` (seit 2026-09-17; „Für Agenturen“ war die Zeile darüber im früheren Vollflächen-Menü)
- Wegweiser der finalen Startseite (2026-10-02) in der Übergabe unter
  `Wann ein anderer Weg besser passt.`: Link `White-Label-Zusammenarbeit →`
- Rolle dort: White-Label-Partner / Umsetzung im Hintergrund
- WordPress, SEO, Tracking, CRO und Barrierefreiheit sind Lieferfelder
- Erstprojekt mit Scope und Preis vor Start; danach optional Retainer
- Schreibweise sichtbar immer `White-Label`
- Finale Strecke: Auftrag → Felder → Belege → Ablauf → Preise → Absicherung → Fragen → Anfrage
- Dunkel sind nur zwei Messinstrumente: der live prüfende Hero und die Margen-Tafel
- Ein Hauptweg im Hero; die Angebotsphase bekommt ihren CTA nach den Preisen
- Margenvergleich nur bei gleichem Umfang; Landingpages werden derzeit nicht verglichen

## Kontaktbriefings

Die Fragen folgen dem gewählten Produkt, auch nach einem Themenwechsel.
Website: Angebot und Starttermin. Landingpage: Angebot, Besucherquelle und
Termin. Energie-Anfragesystem: Zielgebiet, Anfragequellen und Start.
Sofortkontakt: Anfragequellen, CRM und Rückruf. Tracking: Website, Messziel
und aktuelles Setup. Meta-Ads-Betreuung: laufende Kampagnen, bisherige
Betreuung, Einsatzgebiet und Weg der Anfragen; keine Zugangsdaten. Die Anfrage bleibt unverbindlich; fehlende Kenntnisse
über Tracking-Tools oder ein CRM sind kein Ausschlusskriterium.

## Meta-Ads-Betreuung für PV-Betriebe (seit 2026-12-12)

`/meta-ads-solar-betreuung/` ist eine bewusste Ausnahme vom Energie-Routing:
Der Leser betreibt bereits Meta-Kampagnen und entscheidet über die Übergabe der
Betreuung, nicht über eine Marktdiagnose. Deshalb führt die Seite in die
Projektanfrage (`focus=meta_ads_betreuung`), nicht in den Marktcheck. Grenzen
der Copy: Preise seit 2026-12-24 aus `hu_campaign_prices()`, keine weiteren Pakete; keine Abwertung der
bisherigen Agentur; Wärmepumpen nur, wo der Fall es verlangt; Motivproduktion,
organische Beiträge, Community-Management und Video sind nicht enthalten,
Google Ads nur als Ergänzung. Der Referenzfall heißt öffentlich
„mittelständischer PV-Installationsbetrieb in DACH“ und nennt 1.750 Anfragen
insgesamt; 150 € und 22 € stehen mit eigener Bezugsgröße, nie als
Vorher/Nachher; 15 % nur für vorqualifizierte CRM-Leads.

## Brand Colors (Project Override)

Schwarz und Butter, seit 2026-12-26. Orange und Kupfer sind retired. Tokens: `assets/css/system.css`.

| Rolle | Wert | Token |
|---|---|---|
| Tinte: Text, Linien und Knöpfe auf Hell | `#171412` | `--tinte`, `--stempel` |
| Butter: der einzige Farbakzent | `#f3df8b` (`48 81% 75%`) | `--marker` |
| Butter hell: Hover auf Dunkel | `#f8eab0` | – |
| Dunkler Grund | `#17140f` | `.tafel` |
| Papier, Zone | `#ffffff`, `#f7f6f3` | `--papier`, `--zone` |

- Auf Hell ist Butter immer Fläche hinter Tinte (Textmarker), nie Schrift, Linie oder Symbol: Auf Weiß hat sie nur 1,3:1 Kontrast.
- Auf Dunkel darf Butter Schrift, Linie und Knopf sein. Schrift auf Butter ist immer Tinte.
- Knopf auf Hell: Tinte mit weißer Schrift und Pfeil auf Butterfeld, Hover Butter mit Tinte. Knopf auf Dunkel: Butter mit Tinte.
- Helle und dunkle Abschnitte wechseln sich ab.
- Rot, Grün und Gelb bleiben Statusfarben. Kundenmotive behalten ihre eigenen Farben.
- Bilder: neutrales Grau, Weiß und Butter. Neue Titelbilder folgen `assets/img/blog/*-butter.*`.

## Hybrid Model

- Structure, templates, helpers, CSS, JS, schema live in the repo
- Homepage and service-page copy can live in the WordPress editor
- Always separate changes into: `Copy`, `Structure`, `Template`, `Refactor`, `Manual WP`

## Referenzfall: Verlauf und Vergleichsbasis

Seit Betreiberklärung vom 27.09.2026 ist `hu_e3_canon()['timeline']` die
verbindliche Quelle für Phasen, Kurzfassung und Vergleichsbeschriftung.
Projektmonate schließen die Vorbereitung ein; Kampagnenmonate beginnen erst
danach. Portal-Einkauf ist eine andere Anfragequelle, kein Messpunkt der
eigenen Kampagne. Der erreichte CPL darf nicht als Durchschnitt aller Monate
oder als alleinige Wirkung des Server-Side-Trackings bezeichnet werden.
Details und Grenzen: `docs/decisions/solar-case-timeline-2026-09-27.md`.

### Bezugsgrößen der Solar-Referenz (28.09.2026)

1.750 ist die Gesamtleadzahl über sechs Monate und alle genannten Quellen,
nicht die Anzahl qualifizierter CRM-Leads. Rund 95 % wurden nach formularbasierter
Vorqualifizierung in Bitrix24 erfasst. 12 % bezeichnet Besucher zu Leads;
15 % bezeichnet Abschlüsse unter diesen vorqualifizierten CRM-Leads.
Die gemeinsame Erläuterung liegt in `hu_e3_summary('definitions')`.
Keine Gesamt-CPO-Rechnung aus dem erreichten Kampagnen-CPL und der CRM-Quote.

### Solar-Leistungsseite: Informationsfolge

Zielgruppe und persönliche Umsetzung zuerst; ein kompakter Fallbeleg enthält
die Projektphasen und Einzelfallgrenzen. Danach folgen Produktumfang mit
Konfigurator, Passung und kostenloser Marktcheck (seit 22.10.2026); Preise
stammen aus dem Kanon. Rechner, Mechanismus, technische Fragen und Cluster-Verweise
sind freiwillige Vertiefung. Der interaktive Rechner enthält Annahmen und
darf nicht als Ergebnisprognose dargestellt werden. Der Marktcheck bleibt
der primäre Schritt: persönliche Prüfung, schriftlicher E-Mail-Befund gemäß
Antwortzeit-Kanon, danach freie Entscheidung. Das Anfragesystem ist das zweite
Hauptprodukt; Sofortkontakt führt auf die eigene Kontaktstrecke. Kein
Pflichtgespräch und keine Buchung durch das Absenden.

## Die Anfrage-Website — Freigaben 02.10. und 04.10.2026

Produktname: **Die Anfrage-Website**. Erweiterbares Grundprodukt aus Custom Code
ohne Pagebuilder, mit Gutenberg/ACF für pflegbare Inhalte, GitHub-Versionierung
und KI-gestützter Umsetzung mit Qualitätsprüfung. Preise ausschließlich aus
`inc/canon/pricing-canon.php`: Grundpreis für Grundsystem und erste Hauptseite;
weitere Seiten nach Aufgabe als Standardseite oder
Leistungs-/Verkaufsseite (zwei Seitentypen seit 14.11.2026). Conversion-Tracking aus der Messung-Stufe ist optional
und wird projektweit berechnet. Seit der Preispräzisierung vom 06.10.2026 ist
diese Produktformel der öffentliche Preisanker. Ein Stundensatz wird auf der
Produktseite nicht daneben gestellt und der Konfigurator bleibt eine
unverbindliche Scope-Anfrage, kein Shop-Checkout. Fertige, freigegebene Texte
werden eingepflegt; Texterstellung ist ein optionaler, je Seitentyp
kalkulierter Baustein.
Kontaktformular, Bestätigungsmail und Danke-Seite sind Standard. Technisches SEO
und On-Page sowie das Erstellen der Impressum- und Datenschutz-Seiten mit
Einbindung gelieferter Rechtstexte sind inklusive. Keine Rechtsberatung oder
Erstellung der Rechtstexte als Zusage.

Finale Seitengestaltung vom 06.10.2026: Der Einstieg erklärt die Anfrage-Website
über ein verständliches Angebot, einen sichtbaren nächsten Schritt und den
kanonischen Einstiegspreis. Früh sichtbare Qualitätsgründe führen zu Aufbau,
Rechner, Lieferumfang und einer eigenständig ausführbaren Ladezeitprüfung.
Reale Projekte stehen vor dem Konfigurator, E3 zuerst; die Illustrationen im
Qualitätsabschnitt sind ausdrücklich keine Kundenprojekte oder Messergebnisse.
Keine simulierte Ladezeit, kein behaupteter Qualitätsvorsprung oder Rankingsieg.
Einheitliche lesbare Buttons und eine Kapitelzeile unterstützen die Entscheidung.
Der Abschluss zeigt dieselbe Auswahl und denselben bekannten Preis wie der
Rechner; unbekannte Dashboard-Kosten bleiben zusätzlich ausgewiesen.

Seit dem Produktdurchgang vom 04.10.2026 sind individuelles Screendesign,
Conversion-Tracking und Standard-CRM feste, vollständig eingerechnete Extras.
Screendesign: erstes unterschiedliches Layout und jedes weitere nach Kanon;
Desktop und Mobil bilden ein Layout, Wiederverwendung wird einmal berechnet.
Eine Gestaltungsrichtung in Figma und zwei gebündelte Korrekturrunden sind
enthalten. Neue Marke/Logo, weitere Richtungen oder komplexe Interaktionen separat.
Die responsive Basisgestaltung bleibt inklusive; fertige Designs sparen die
Erstellungsphase und benötigen eine Umfangsprüfung vor Beauftragung.

Standard-CRM: ein Formular an bestehendes HubSpot oder Bitrix24, höchstens zehn
Felder und ein Kontakt- oder Lead-Objekt. Feldzuordnung, Dublettenregel,
Fehlerbehandlung, Tests und Dokumentation. Preis und Planungszeit aus dem Kanon,
Voraussetzungen vor Auftrag prüfen. Andere CRMs, Salesforce, weitere Formulare,
Objekte, Migration und Automationen separat. CRM-Lizenzen sind nicht enthalten.
Conversion-Tracking: GA4/GTM/Consent Mode und eine Google-Ads-Conversion für die
Standard-Anfrage; Server-Side/Meta/Offline und weitere Ziele separat.
Ein gegebenenfalls benötigter Consent-Dienst wird vorab mit Kosten benannt.

Basis-Daten-Cockpit inklusive: Search Console, gespeicherte Formularanfragen und Top-Landingpages;
keine GA4-Pflicht im Grundprodukt. Ein individuelles Daten-Dashboard für weitere Quellen wie
GA4, Ads, Meta oder CRM bleibt optional nach Angebot. Bei Auswahl stehen Preis und Zeit ausdrücklich
**ohne individuellen Dashboard-Zusatz**, als bekannter Anteil. Die vollständige Kalkulation erfolgt
vor Beauftragung. Kein separates Analytics-
Plugin und keine neue Messung auf Hasims Website durch diesen Konfigurator.
Formularstrecke und gespeicherte Anfragen gehören zum Grundprodukt; ein
funktionierendes Formular ist noch kein Conversion-Tracking.

Rechner bis zehn Inhaltsseiten. Preise und Zeitfaktoren liegen in
`hu_website_calculator_rules()`. Grundsystem und erste Hauptseite bilden die
Basis; zusätzliche Standardseiten und Leistungs-/Verkaufsseiten
haben eigene Preis- und Zeitbeiträge. Tracking und Standard-CRM werden je
Projekt gerechnet, nicht pro URL; Relaunch besitzt einen eigenen Zeitbeitrag.
Texterstellung ist optional und folgt dem gewählten Seitentyp. Fertige,
freigegebene Texte werden ohne Copy-Aufpreis eingepflegt. Screendesign wird pro
unterschiedlichem Layout gerechnet; Wiederverwendung erzeugt keinen zweiten
Designpreis. Teil-Tage werden erst nach Addition aller Phasen auf volle
Gesamt-Werktage gerundet. Diese Werte sind Planungsannahmen, keine empirisch
gemessenen Leistungswerte oder Liefergarantie.
Projektzeit bis zum geprüften Abnahmestand; Vorbereitung und Umsetzung separat.
Kundenfreigaben, Verfügbarkeit, Starttermin und Livegang kommen separat dazu.
Start nach vereinbartem Umfang, Vertrag, Briefing, Bildern, Rechtstexten und
Zugängen; gelieferte Texte/Designs müssen vollständig und freigegeben sein.
Eine entscheidende Person, Rückmeldung in fünf Werktagen je Runde.

Einmalpreis, kein Website-Abo, keine Pflichtwartung und keine Pflichtlizenzen
im Grundprodukt. Keine pauschale Aussage, alle Projekte seien dauerhaft kostenlos.
Gutenberg/ACF machen Inhalte pflegbar; keine implizite ACF-Pro-Lizenz im Grundpreis.
Domain/Hosting direkt beim Anbieter, externe Dienste/Lizenzen vorab benennen.
Zwei Korrekturrunden, Dokumentation, Editor-Einweisung und 30 Tage kostenlose
Fehlerbehebung. Impressum, Datenschutz, Danke und 404 zählen nicht als Seite.
Rechtstexte werden geliefert; ihre Erstellung/Prüfung ist nicht zugesagt.
Keine unbelegte Behauptung über fehlende Leistungen bei anderen Anbietern und
kein unbelegter Rabatt gegenüber einem angeblichen Marktdurchschnitt.
Landingpage, Übernahme-Check und Monatskontingente bleiben unverändert.
Auswahl und serverseitige Kalkulation werden in Anfrage, Mails und CRM erhalten.

Flow-Durchgang 05.10.2026, Scope-Präzisierung 06.10.2026: Diese
Produktseite spricht Unternehmen und Selbstständige an, auch wenn ihre eigenen
Kunden Privatpersonen sind. Die Umfangswahl ist einmal im Konfigurator
integriert. Grundsystem und erste Hauptseite sind die Basis; zusätzliche Seiten
werden als Standardseite oder Leistungs-/Verkaufsseite gewählt.
Die drei sichtbaren Vorlagen setzen nur passende Typmischungen und bleiben
jederzeit manuell veränderbar. Ein Inhaltsabschnitt ist keine zusätzliche
Seite. Shop und Buchung bleiben separat.

Die Oberfläche folgt Seitentypen → Texte → Gestaltung → optionale
Erweiterungen. Fertige Texte sind der Default; Texterstellung ist ein
preiswirksamer Zusatz je Seitentyp. Basisgestaltung bleibt inklusive.
Individuelles Screendesign startet mit einem wiederverwendbaren Layout; weitere
unterschiedliche Layouts werden ausdrücklich gewählt. Tracking und CRM sind
Projektmodule und vervielfachen sich nicht mit der Seitenzahl. Preise und Zeit
werden aus dem Kanon und serverseitig neu berechnet. Dashboard bleibt zusätzlich
nach Angebot. Kein verpflichtender Wizard.
Seit der CRO-Kürzung vom 06.10.2026 steht vor dem Konfigurator nur E3
New Energy als Hauptbeleg. Der Beitrag wird korrekt als Weiterentwicklung und
Anfrageweg beschrieben, nicht als eigener Website-Neubau; vertrauliche
Kennzahlen bleiben unsichtbar. Civaka Azad wird auf dieser
Produktseite nicht mehr als eigene Referenzkarte wiederholt. Nach dem Rechner
folgen nur drei Differenzierungsprinzipien (Klarheit, geprüfter Anfrageweg,
Eigentum), ein kompakter Drei-Stufen-Ablauf und sechs Kauf-Fragen.

## Energie-Einstieg: konkrete Lieferung (08.10.2026)

Die Solar-Money-Page benennt Solar-/SHK-Betriebe mit eigenem Vertrieb.
Die konkrete Lieferung wird als Landingpage, Formular mit Projektangaben,
CRM-Übergabe und Tracking beschrieben. Seit 06.12.2026 nennt der Preisabsatz
zusätzlich Kampagnenstruktur und technische SEO-Basis und grenzt das System
gegen die Anfragestrecke ab, die keine Kampagnen enthält. Die Fallstudie sagt
das an ihren Preisen ebenfalls und nennt den 22-€-Wert mit Bezug (eigene
Kampagnen, ab dem dritten Projektmonat). Eigentum am System bedeutet keine
Exklusivität des Interessenten. Vorqualifizierung ersetzt keine Prüfung
im Vertrieb. Geteilte und exklusiv gekaufte Portal-Kontakte unterscheiden;
keine pauschale Unfähigkeit der Portal-Anbieter oder automatischen
Ergebnisverbesserungen behaupten. Modellrechnung und dokumentierten Einzelfall
weiter ausdrücklich voneinander trennen.

## Bestehende WordPress-Website übernehmen (Paket 3, 21.10.2026)

`/wordpress-website-uebernehmen/` besitzt den eigenen Anlass: Die bestehende
Website hat keine Betreuung, der technische Stand ist unklar oder Änderungen
bleiben liegen. Sie ist keine weitere allgemeine Freelancer-Seite und kein
klassisches Wartungspaket. Der Einstieg bleibt der vorhandene Übernahme-Check
zum Kanonpreis mit schriftlichem Befund und Festpreis für den nächsten Schritt.
Bei Beauftragung des Folgeprojekts wird der Check verrechnet; der Befund bleibt
beim Kunden. Die Prüfung ist von späterer Umsetzung getrennt.

Weiterentwicklung als Einzelprojekt oder bestehendes Monatskontingent,
monatlich kündbar, ohne Rufbereitschaft und ohne garantierte Reaktionszeiten.
Ein Relaunch ist ein eigener möglicher Folgeschritt, kein Pflichtwechsel.
Hosting, externe Dienste und Lizenzen separat benennen. Vor einer Übernahme
keine pauschale Zusage für jeden Fremdstack. Benötigte Zugänge vor dem Check
abstimmen; keine Passwörter im öffentlichen Anfrageformular.

Die Anfrage ist unverbindlich, der Check beginnt erst nach Beauftragung.
Die kanonische Antwortfrist gilt für die Anfrage, nicht für den fertigen Befund.
Das E3-Projektporträt belegt Arbeit am Bestand; sein Gesamtumfang gehört nicht
zum Check. Keine Kennzahlen oder Ergebnisgarantie im namentlichen Porträt.

## Technisches SEO für WordPress (Paket 4, 22.10.2026)

Die Leistungsseite `/technisches-seo-wordpress/` bietet technischen Befund
und separat vereinbarte Korrekturen an einer bestehenden WordPress-Website.
Vor dem Auftrag Prüffragen, URLs/Seitentypen, Preis, Zugänge und Abnahme klären.
Kein freier SEO-Befund durch Absenden, kein neuer fester Einstiegspreis und
kein erneut verkaufter Übernahme-Check. Alle bisherigen Preise bleiben.

Abnahme bedeutet dokumentierten technischen Zustand und wiederholbare Prüfung,
keine garantierte Indexierung, Position, Anfragezahl oder Anzeigenersparnis.
Der Befund prüft KI-Suche (GEO) ohne Aufpreis mit: Zugang der Suchcrawler,
ausgelieferter Text, fünf Kundenfragen. Keine Zusage einer Nennung, kein eigenes
GEO-Paket. Labortests und verfügbare Nutzungsdaten getrennt ausweisen. Arbeitsbeispiel aus
der eigenen Website ausdrücklich als eigenes Projekt und ohne Wirkungszahlen
kennzeichnen. Der Fachartikel bleibt informativ und verlinkt den konkreten
Leistungsumfang; lokaler Agentur-Intent, WordPress-Neubau, Übernahme und
Conversion-Analyse behalten ihre eigenen Rollen. Ausführliche Abgrenzung und
Quellen: `docs/decisions/technical-seo-offer.md`.
