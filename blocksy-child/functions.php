<?php
/**
 * Blocksy Child – Growth Architect Edition
 *
 * Nur Modul-Bootstrap: jede Funktion und jeder Hook lebt in inc/.
 * Structure Layer im Repo → Content Layer im Editor.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── 1. MODULE LADEN (inc/) ────────────────────────────────────────
$inc_dir = get_stylesheet_directory() . '/inc/';

$modules = [
	'helpers.php',        // Utility-Funktionen (muss zuerst geladen werden)
	'site-hygiene.php',   // Einmalige Site-Hygiene: Zeitzone + Legacy-Menüs
	'theme-setup.php',    // Menue-Slot, Fonts, Marke/Favicons, Blocksy-Overrides, Share-Buttons
	'affiliate-links.php', // Affiliate-URL-Registry und Disclosure-Helper
	'feature-flags.php',  // Staged Rollout-Schalter fuer neue Funnel-Routen und Submits
	'article-content-hygiene.php',             // Einmalige Editor-Migrationen für Alt-Artikel
	'article-content-hygiene-cwv.php',         // … Core-Web-Vitals-Artikel / Evidence Pass
	'article-core-web-vitals.php',             // … Core-Web-Vitals-Artikel / geprüfte Fassung vom 28.12.2026
	'article-content-hygiene-ttfb.php',        // … TTFB-Artikel
	'article-content-hygiene-landingpage.php', // … Landingpage-Artikel
	'article-b2b-campaign-guides.php',         // … Ratgeber Meta Ads und Owned Leads
	'article-design-aesthetics.php',            // … Essay zu Design, Ästhetik und Funktion
	'article-agency-outsourcing.php',          // … Auslagerungs-Leitfaden für Agenturen
	'article-reader-toc.php',                  // Inhaltsverzeichnis im Artikel-Reader
	'editorial-bausteine.php',                 // Artikel-Bausteine: Kurzantwort, Notiz, Abbildung, Fall, Prüfliste, Abschluss, Quellen
	'ratgeber.php',                            // Vier Ratgeber mit Kopfbild, Bewegung und Werkzeug
	'article-website-relaunch.php',            // … Cornerstone Website-Relaunch
	'article-agentic-coding.php',              // … Fachartikel Agentic Coding
	'article-wordpress-wartung-kosten.php',    // … Fachartikel Kosten der WordPress-Wartung
	'article-server-side-tracking-kosten.php', // … Entwurf zum Kostenvergleich für Server-Side Tracking
	'canon/e3-proof-canon.php', // Kanonische E3-Proof-Zahlen und Displaywerte
	'canon/diagnose-canon.php', // Kanonische Diagnose-Stufen, Preise und Scope-Grenzen
	'canon/pricing-canon.php', // Kanonische Foundation-, Performance- und Premium-Preise
	'canon/messaging-canon.php', // Zentrale Wertanker, Abgrenzungen und Begriffsschutz
	'canon/reference-canon.php', // Kanonische, oeffentlich pruefbare Referenzprojekte
	'canon/market-canon.php', // Fremde Marktzahlen mit Quelle — streng getrennt von eigenen Ergebnissen
	'mail.php',           // Zentraler Brevo-Mail-Router für Transaktionsmails
	'mail-vorlage.php',   // Gemeinsame Vorlage aller Mails: HTML, Textfassung, Absendername
	'crm.php',            // Gemeinsame CRM-Grundlage für Kontakte, Blog-Abos und Projektanfragen
	'intake-spam-guard.php', // Zeitsperre und Inhaltsfilter vor jedem Formular-Endpunkt
	'glossary/glossary.php',       // Glossar-Hub + CPT für definitorische Begriffe
	'glossary/glossary-registry.php', // Versionierte Glossar-Registry + Sync
	'legacy-system-retirement.php', // Einmalige Entfernung stillgelegter Inhalte nach Glossar-Sync
	'glossary/glossary-autolink.php', // Kontextuelle Begriffe + begrenzte Blog-Verlinkung
	'service-cluster-pages.php', // Versionierte Service-Routen, Meta und FAQ
	'acf.php',            // ACF Feldgruppen-Registrierung (SEO, KPI, Comparison)
	'header.php',         // Eigener globaler Header + Navigation
	'review-crm.php',     // Marktcheck-Intake + WordPress CRM
	'solar-events.php',   // Anonyme Tageszähler der drei Solar-Türen und der Kontaktschritte
	'fahrplan.php',       // Gemeinsames Formularsystem: Strecke, Antworten, Preisorientierung, Einordnung
	'contact-page.php',   // Kontakt-Route, schlanke Kontaktform und Mailversand
	'whitelabel-request.php', // Vierfeldriges Agentur-Formular der White-Label-Route
	'calcom-webhook.php', // Cal.com-Buchungen per Webhook ins CRM, mit Quelle und interner Mail
	'chat-assistant/chat-assistant.php', // KI-Assistent: off / preview (nur Admins) / live
	'inquiry-events.php', // Serverseitiges Protokoll anfrage_gesendet (Formular, Quelle, Zeitpunkt) und Admin-Übersicht
	'campaign-shortlinks.php', // Kurzlinks /partner/, /zusammenarbeit/ (→ /whitelabel-retainer/), /brief/ und /brief-anfrage/ (→ /kontakt/), 302 mit UTM
	'woocommerce-hannover.php', // Shop-Preise und FAQ für Seite und Schema.
	'webdesign-hannover.php', // Fragen der Webdesign-Seite für Template und Schema.
	'wordpress-wartung.php', // Wartungsangebot: Route-Erkennung und Fragen für Template und Schema
	'meta-ads-solar.php', // Meta-Ads-Betreuung für PV-Betriebe: Route-Erkennung, Übergabeprotokoll, Kontaktfokus
	'anfrage-monitor.php', // Wöchentlicher Anfrage-Test: Marker im Kontakt-Handler, Ergebnis/Status-REST, Route /anfrage-monitor/
	'system-diagnose-page.php', // Deutsche Analyse-Route plus Legacy-Redirect
	'analysis-intake.php', // REST-Endpoint der früheren Analyse; standardmäßig aus (HU_FEATURE_READINESS_SUBMIT)
	'blog-notify.php',    // Blog-Benachrichtigungen, DOI und Artikel-Mails
	'post-rating.php',    // Artikel-Bewertung (Hilfreich/Nicht hilfreich) + Admin-Spalte
	'cpo-calculator.php', // CPO-Rechner für Photovoltaik-Anfragen
	'wartung-rechner.php', // Rechner stiller Formularausfall (Wartungsartikel)
	'blog-provider-posts.php', // Einmalige Live-Anlage der Lead-Anbieter-Markteinordnungen
	'article-covers.php',    // Beitragsbilder für Fachartikel
	'blog-pillar-posts.php', // Einmalige Live-Anlage strategischer Pillar-Beiträge
	'seitencache.php',    // Varnish des Hosters nach jedem Deploy leeren
	'robots-txt.php',     // Dynamische /robots.txt-Route für Search- und KI-Crawler
	'llms-txt.php',       // Dynamische /llms.txt-Route für KI-Agenten und Entitätskontext
	'seo-cockpit/seo-cockpit-indexnow.php', // IndexNow-Schlüsseldatei und automatische Meldungen
	'seo-cockpit-retirement.php', // Einmalige Migration des ehemaligen SEO-Cockpits
	'enqueue.php',        // CSS/JS Asset-Management
	'weg.php',            // Streckenplan und Leselinie der Verkaufsseiten
	'event-demo.php',     // Geschützte Event-Vorschau ohne Editor-Seite
	'links-page.php',     // Verteilerseite /links/ für das Instagram-Profil
	'homepage-wow.php',   // Noindex-Testseite fuer visuelle Homepage-Variante
	'seo-meta.php',       // OG Tags, Canonical, Indexierungssteuerung
	'sitemap.php',        // Native Sitemap: Legacy-Redirect, noindex-Ausschluss, keine Users-Sitemap
	'positioning-meta.php', // Repositioning-Overrides für globale Homepage-/Blog-Metadaten
	'seo-subpage-cluster-links.php', // Kontextuelle Querverlinkung des Solar/B2B-Clusters
	'post-permalink-author-redirect.php', // 301 von /beitrag/<autor>/ auf den Beitrag
	'org-schema.php',     // JSON-LD Structured Data
	'commercial-routing.php',  // Kanonische Routen für Direkt, White-Label und Energie
	'final-cut-authority.php', // Kontextueller Core-Graph für WordPress, Tracking, CRO und White-Label
	'funnel-doors.php',      // Türentscheidung für Kopf und Fuß: sechs Türen, Modus, Weg
	'footer-uebergang.php',  // Bisheriger Fuß auf gemessenen Seiten bis zum Stichtag
	'flow-motion.php',    // Bewegung und Feinschliff, letzte Schicht auf allen Seiten
	'schema-positioning.php', // Repositioning-Normalisierung der kanonischen Schema-Entitäten
	'shortcodes.php',     // Startseiten-Shortcodes
	'client-portal.php',  // Client Portal Dashboard
	'admin-manager.php',  // Backend-Felder für Portal
	'crm-sales.php',      // Vertrieb, Aktivitäten, Follow-ups und Antwortfrist-Wächter (inc/crm-sales/)
	'api-telemetry.php',  // Observability Light für Nexus API-Fehler
	'accessibility-navigation.php', // Skip-Link, Fokus und Tastaturnavigation
	'snippets.php',       // Nav Button, Security, Login-Redirect
	'menu-setup.php',     // Hauptmenü-Struktur (einmalig)
];

foreach ( $modules as $module ) {
	$path = $inc_dir . $module;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
