# Live-Status: White-Label

## `/whitelabel-retainer/`

**`/whitelabel-retainer/`** (`page-whitelabel-retainer.php`): Agentur-Einstieg
und Landeseite der Akquise-Mails. Basis bleibt `startseite-strecke.css/.js`,
`whitelabel.css/.js` ergänzt nur die lokalen Komponenten. Acht Stationen:
Auftrag (`#hero`), Felder (`#lieferfelder`), Belege (`#proof`, `#pruefstand`,
`#referenzen`), Ablauf (`#zusammenarbeit`), Preise (`#einstieg`), Absicherung
(`#absicherung`, `#eignung`), Fragen (`#faq`), Anfrage (`#naechster-schritt`,
Formular `#aufgabe`). Seitennavigation: Leistungen/Belege/Ablauf/Preise/Fragen;
Kopf und Hero bilden eine dunkle Fläche. „Projekt einschätzen lassen“ führt
zum Aufgabenbriefing, der sekundäre Link zu den Agenturpreisen.
Das kompakte Live-Protokoll im Hero zeigt den aktuellen Prüflauf. Die
Einzelbefunde sind aufklappbar. Gemessen werden Überschriften, Bilder,
Pflichtfelder, neue Tabs, LCP mit Dokument-Fallback, lesbare Cookies und
JSON-LD. Jeder Wert stammt aus dem aktuellen Browser. Ohne JavaScript
bleibt die Erläuterung sichtbar. E3 und die öffentlichen Projektbeispiele
stehen vor den Links zu Code, Prüfläufen und PageSpeed.
Die vier Felder sind native exklusive Akkordeons. Belege sind hell; dunkel
sind nur Hero-Prüfstand und Margen-Tafel (`#marge`). Vier Preiszeilen mit
eigenen Anfrage-CTAs; Monatskontingent danach. `hu_whitelabel_margin_rows()`
berechnet Vergleich, Differenz, Abschlag und Skala ausschließlich für das
Server-Side-Setup mit gleichem Umfang. Die Landingpage bleibt wegen des
abweichenden Endkundenumfangs außerhalb des Vergleichs. Fehler/Änderung
steht im Ablauf, Ausstieg in der Absicherung; die fünf übrigen FAQ-Antworten
einschließlich `kapazitaet` stammen aus dem gemeinsamen FAQ-Kanon.
Die Agentur kann den vorausgewählten Anlass im Formular ändern.
Die Aufgabenbeschreibung passt sich der Auswahl an. Unverändert bleiben REST
`nexus/v1/whitelabel-request`, Honeypot, Fehlerliste, Zugänge, Mail-Fallback,
`?case=aufgabe`, `angebotsphase`, `vormerken`. Mobiler Sticky-CTA nach dem
Hero, verborgen während das Formular im Bild ist. Preise und Antwortzeit
aus dem Kanon, Service/BusinessAudience/OfferCatalog und FAQPage zentral in
`inc/org-schema.php`; Offer-IDs auf `#test-sprint`, `#angebot-tracking-audit`,
`#angebot-server-side`, `#angebot-landingpage`, mit Anker-Lint. Die Regel
`strecke-js-privat` prüft auch das abgegrenzte White-Label-Messmodul;
Cookie-Lesen ist eine Prüfung, Versand oder Speicherung dort verboten.
Eigenes og:image `assets/img/whitelabel-retainer-og.jpg` bleibt.
Hypothese und Auswertung: `docs/experimente/whitelabel-angebotsphase.md`.
