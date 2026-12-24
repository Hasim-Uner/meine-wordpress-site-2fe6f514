# SEO-Ausgabe im WordPress-Theme

Das Theme liefert die SEO-Signale direkt aus. Search-Console-Auswertung, Rankings und Indexierungsberichte gehören zum externen Dashboard.

| Aufgabe | Zuständige Dateien |
| --- | --- |
| Title, Description, Canonical, Robots, Open Graph, Twitter | [seo-meta.php](../../blocksy-child/inc/seo-meta.php) |
| Strukturierte Daten | [org-schema.php](../../blocksy-child/inc/org-schema.php) |
| SEO-Felder im Editor | [acf.php](../../blocksy-child/inc/acf.php) |
| Sitemap und robots.txt | [sitemap.php](../../blocksy-child/inc/sitemap.php), [robots-txt.php](../../blocksy-child/inc/robots-txt.php) |
| IndexNow | [seo-cockpit-indexnow.php](../../blocksy-child/inc/seo-cockpit/seo-cockpit-indexnow.php) |

## IndexNow

Die bestehende Schlüsseldatei antwortet unter `/{key}.txt`. WordPress meldet publizierte, aktualisierte und gelöschte öffentliche Inhalte verzögert per `nexus_indexnow_submit_scheduled`. Die bisherige Einstellung `nexus_seo_cockpit_indexnow_auto` gilt weiter. Wenn keine Einstellung vorliegt, sind die automatischen Meldungen aktiv. Der Schlüssel, die Rewrite-Version und bereits geplante Meldungen werden beim Upgrade weiterverwendet.

Seiten, deren Inhalt im Theme liegt, speichert ein Deployment nicht in WordPress. Sie werden gemeldet, sobald sich ihr Datum in `hu_get_template_content_dates()` ändert, 13 Stunden später, damit der Seiten-Cache des Hosters abgelaufen ist.

## Google

Google nutzt IndexNow nicht, und die Indexing API ist nur für Stellenanzeigen und Livestreams erlaubt. Für den Knopf „Indexierung beantragen“ gibt es keine Schnittstelle. Der Weg zu Google ist die Sitemap: Beiträge und Seiten tragen `lastmod`, und der Index `/wp-sitemap.xml` nennt je Teil-Sitemap das jüngste Datum.

## Upgrade und Abnahme

Beim ersten WordPress-Start mit der neuen Theme-Version beendet [die Upgrade-Routine](../../blocksy-child/inc/seo-cockpit-retirement.php) die früheren Cockpit-Cron-Jobs und entfernt Search-Console-Einstellungen, Tokens und Berichte. Sie löscht auch zwischengespeicherte Berichte anhand der gespeicherten Transient-Namen. Bei einem externen Objektcache ohne durchsuchbare Transient-Namen laufen ausschließlich dort vorhandene dynamische Transients über ihre bestehende TTL aus.

Auf einer Staging-Installation mit Produktionsdaten umfasst die Abnahme den Vergleich der SEO-Tags im `<head>`, der nativen Sitemap und von `robots.txt`, die Erreichbarkeit der IndexNow-Datei sowie Dashboard, Editor und `wp cron event list`. `/sitemap.xml` leitet auf `/wp-sitemap.xml`. Die beiden alten Beitragsadressen mit `/hasim/` antworten mit 301 auf den jeweiligen Beitrag.

Die [V2-Dokumentation](../archive/seo-cockpit-v2.md) und die [V3-Dokumentation](../archive/SEO_COCKPIT_DASHBOARD_V3.md) beschreiben die frühere Reporting-Oberfläche.
