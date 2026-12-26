# Live-Status: Nachweise und Referenzen

## `/referenzen/`

Neue Referenzübersicht mit zwei kompakten Projektfällen (E3 New Energy und
Civaka Azad) aus `hu_reference_case_projects()`. Namentliche E3-Arbeit ohne
vertrauliche Kennzahlen und ohne Verlinkung zur anonymisierten Fallstudie.
Im Template folgt ein Hinweis auf vertrauliche White-Label-Projekte mit Link
zur Agenturzusammenarbeit. Der Abschluss führt zur direkten Projektanfrage.
Zentrale Metadaten und `CollectionPage` bleiben unverändert. Startseite und White-Label-Proof verlinken die Übersicht.
`/ergebnisse/` bleibt beim bestehenden Redirect auf die Solar-Fallstudie.

## Nachweise

**Nachweise:** `/case-study-solar-leadgenerierung/` ist die Fallstudie; sie
ist seit der Freigabe des Inhabers vom 2026-10-03 indexierbar (kein
`noindex`, in `wp-sitemap.xml`); der frühere Anonymisierungs-Hold ist aus
`hu_get_noindex_follow_slugs()` entfernt, `scripts/validate-route-architecture.py`
hält den neuen Stand fest. Notbremse: ACF-Feld `seo_noindex` an der Seite.
Bereits in der Einordnung steht ein leiser Weg zur allgemeinen
B2B-Projektanfrage (`case_transfer_project`). Der Marktcheck darunter
benennt ausdrücklich Solar- und Wärmepumpenbetriebe. Der bestehende
Projektlink unter dem Marktcheck bleibt erhalten (`cta_case_study_to_project`).
Seit 2026-10-01
steht die Seite auf `system.css` und `e3-case-v2.css` (vier `.tafel`-Flächen,
kein `design-system.css`, kein `energy-systems.css`). Eigenes og:image
`assets/img/fallstudie-butter-og.jpg` (1200 × 630, JPG, nur Kanonwerte), das auch
das Beitragsbild im Schema ersetzt. Der Hub `/ergebnisse/` ist seit 2026-09-25
stillgelegt: 301 auf die Fallstudie (`nexus_redirect_legacy_results_path()`),
nicht in Sitemap, `llms.txt` und Fuß; die Route `results` und
`nexus_get_results_url()` zeigen direkt auf die Fallstudie. Template
`page-ergebnisse.php` bleibt im Repo, ist aber nicht mehr erreichbar. Kennzahlen nur aus
`inc/canon/e3-proof-canon.php`, Referenzen aus
`inc/canon/reference-canon.php`.

## Semantic Cleanup / Evidence Pass (2026-10-07)

- Homepage-E3-Proof beschreibt den tatsächlichen Projektanteil: bestehende
  Unternehmenswebsite vorhanden; umgesetzt/verbunden wurden Landingpages,
  Kampagnen, Vorqualifizierung, Server-Side Tracking und Vertriebsübergabe.
- Strategische Blogbeiträge besitzen jeweils ein primäres Dossier. Kategorien
  sind Architektur, keine Tags; angrenzende Themen werden über interne Links
  verbunden.
- Core-Web-Vitals-Artikel auf Evidenzstandard umgestellt: keine deterministischen
  Ranking-, Conversion- oder ROI-Versprechen; Labor- und Felddaten werden
  getrennt, Page Experience wird nicht als Rankinggarantie dargestellt.
- Technisches-SEO-Cornerstone trennt Landingpage-Erfahrung, Quality Score und
  Core Web Vitals: keine direkte SEO→CPC-Formel, keine pauschalen Uplift-Claims.
- Globale Rollen-/Blog-Sprache folgt Final Cut; „Anfragesysteme“ bleibt dort
  erhalten, wo es die Energie-Vertikale oder einen konkreten Anfragepfad
  beschreibt, aber nicht mehr als globale Personen-/Blog-Identität.
