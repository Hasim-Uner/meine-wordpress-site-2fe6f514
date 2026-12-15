<?php
/**
 * Template Name: WordPress-Website erstellen lassen
 * Description: Die Anfrage-Website: Festpreis, Umfangsrechner und Bauzeit.
 * Produktkonfigurator: Grundprodukt plus freigegebene Erweiterungen (04.10.2026).
 * Preise, FAQ und SEO bleiben in ihren zentralen Modulen.
 * @package Blocksy_Child
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_filter( 'body_class', static function ( $classes ) {
    $classes[] = 'hu-website-offer-page';
    return $classes;
} );
add_action( 'wp_enqueue_scripts', static function () {
    hu_enqueue_css( 'hu-anfrage-website', 'anfrage-website.css', [ 'nexus-system-css' ] );
    hu_enqueue_js( 'hu-anfrage-website', 'anfrage-website.js', [] );
}, 90 );
$quote = hu_website_quote( 3, 'neubau', false, [ 'utility_pages' => 0, 'standard_pages' => 1, 'sales_pages' => 1, 'texte' => 0 ] );
$text_quote = hu_website_quote( 3, 'neubau', false, [ 'utility_pages' => 0, 'standard_pages' => 1, 'sales_pages' => 1, 'texte' => 1 ] );
$rules = hu_website_calculator_rules();
$days = static function ( $value ) { return number_format( (float) $value, floor( (float) $value ) === (float) $value ? 0 : 1, ',', '.' ) . ( 1.0 === (float) $value ? ' Werktag' : ' Werktage' ); };
$contact_url = add_query_arg( [ 'seiten' => 3, 'art' => 'neubau', 'kurz' => 0, 'standard' => 1, 'leistung' => 1, 'texte' => 0 ], hu_get_contact_intake_url( 'project', 'website' ) );
$references = array_slice( hu_website_reference_projects(), 0, 1 );
$eur = static function ( $value ) { return str_replace( ' €', "\u{00A0}€", hu_format_eur( $value ) ); };
$scenarios = [
    [ 'pages' => 1, 'utility' => 0, 'standard' => 0, 'sales' => 0, 'title' => 'Kompakt', 'example' => 'Eine Hauptseite', 'purpose' => 'Angebot, Beleg und Kontakt auf einer Seite.' ],
    [ 'pages' => 3, 'utility' => 0, 'standard' => 1, 'sales' => 1, 'title' => 'Unternehmen', 'example' => 'Hauptseite + Leistung + Über uns', 'purpose' => 'Ein Angebot verkaufen und das Unternehmen separat erklären.' ],
    [ 'pages' => 5, 'utility' => 0, 'standard' => 2, 'sales' => 2, 'title' => 'Leistungswebsite', 'example' => 'Hauptseite + 2 Leistungen + Über uns + Kontakt', 'purpose' => 'Mehrere Leistungen mit eigener Such- und Verkaufslogik.' ],
];
// Produktmodell: fünf Schichten als CSS-3D-Körper. Rein dekorativ; die Inhalte
// stehen als Text in Abschnitt 01. Hero und Abschnitt 01 zeigen dasselbe Modell.
$layers = [
    [ 'key' => 'seite', 'label' => 'Oberfläche', 'phase' => 'was Besucher sehen', 'title' => 'Die Seite, die Ihr Angebot erklärt.', 'text' => 'Custom Code ohne Pagebuilder, für Handy und Desktop gebaut. Jede Seite wird nach ihrer Aufgabe gegliedert: Angebot, Preis, Beleg.', 'output' => [ 'Basisgestaltung inklusive', 'Inhalte im Editor pflegbar' ] ],
    [ 'key' => 'seo', 'label' => 'Technisches SEO', 'phase' => 'vor dem Besuch', 'title' => 'Technisches SEO ist Teil des Produkts.', 'text' => 'Saubere Struktur, schnelle Auslieferung, strukturierte Daten und Search Console werden nicht nachträglich angeklebt.', 'output' => [ 'technische SEO-Basis', 'Search Console' ] ],
    [ 'key' => 'anfrage', 'label' => 'Anfrage-Strecke', 'phase' => 'im Besuch', 'title' => 'Der Anfrageweg wird als Strecke gebaut.', 'text' => 'Formular, Speicherung, Bestätigung, Versand und Danke-Seite werden zusammen entwickelt und vor der Abnahme getestet.', 'output' => [ 'geprüfte Zustände', 'gespeicherte Anfragen' ] ],
    [ 'key' => 'daten', 'label' => 'Basis-Daten-Cockpit', 'phase' => 'nach dem Besuch', 'title' => 'Sie sehen, was aus Sichtbarkeit wird.', 'text' => 'Das Basis-Daten-Cockpit führt Search-Console-Signale und gespeicherte Website-Anfragen zusammen, ohne GA4-Pflicht im Grundprodukt.', 'output' => [ 'Klicks & Impressionen', 'Anfragen & Top-Landingpages' ], 'note' => 'Grundprodukt: Search Console + gespeicherte Formularanfragen. GA4, Google Ads, Meta, CRM-Daten und individuelle Attribution bleiben optionale Tracking- bzw. Dashboard-Erweiterungen.' ],
    [ 'key' => 'eigentum', 'label' => 'Eigentum', 'phase' => 'dauerhaft', 'title' => 'Und es bleibt Ihr System.', 'text' => 'Domain, Hosting, Code, Zugänge und Daten werden auf Ihren Namen eingerichtet und dokumentiert übergeben.', 'output' => [ 'kein Website-Abo', 'keine Pflichtlizenzen im Grundprodukt' ] ],
];
$layer_ui = [
    'seite'    => '<span class="ui ui--seite"><i class="n"></i><i class="h"></i><i class="h h--2"></i><i class="p"></i><b></b></span>',
    'seo'      => '<span class="ui ui--seo"><i class="such"></i><i class="r r--1"></i><i class="r"></i><i class="r r--3"></i></span>',
    'anfrage'  => '<span class="ui ui--anfrage"><i class="feld"></i><i class="feld"></i><b></b><i class="ok"></i></span>',
    'daten'    => '<span class="ui ui--daten"><i></i><i></i><i></i><i></i><i></i></span>',
    'eigentum' => '<span class="ui ui--eigentum"><i>Domain</i><i>Hosting</i><i>Code</i><i>Daten</i></span>',
];
$model = static function ( $variant ) use ( $layers, $layer_ui ) {
    $count = count( $layers );
    echo '<div class="aw-modell aw-modell--' . esc_attr( $variant ) . '" aria-hidden="true"><div class="aw-stapel">';
    foreach ( $layers as $index => $layer ) {
        printf(
            '<div class="aw-schicht aw-schicht--%1$s" style="--i:%2$d"><div class="f">%3$s<span class="aw-etikett">%4$02d %5$s</span></div><i class="k1"></i><i class="k2"></i></div>',
            esc_attr( $layer['key'] ),
            $count - 1 - $index,
            $layer_ui[ $layer['key'] ], // Statisches Markup aus dieser Datei.
            $index + 1,
            esc_html( 'daten' === $layer['key'] ? 'Daten-Cockpit' : $layer['label'] )
        );
    }
    echo '<div class="aw-schatten"></div></div></div>';
};
get_header();
?>
<div id="website-content" class="doku anfrage-website" data-track-page="website_offer" data-website-product data-website-rules="<?php echo esc_attr( wp_json_encode( $rules ) ); ?>">
  <nav class="wrap krumen" aria-label="Brotkrumen"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Startseite</a> / WordPress-Website erstellen lassen</nav>

  <section class="hero" id="hero" aria-labelledby="h-hero">
    <div class="wrap">
      <div>
        <div class="produkt"><span class="marke-produkt">Die Anfrage-Website</span><span class="mono">WordPress · Neubau oder Relaunch</span></div>
        <h1 id="h-hero">WordPress-Website erstellen lassen. <span class="hero-akzent"><span>Gefunden werden.</span> <span>Anfragen erhalten.</span> <span>Verstehen, was funktioniert.</span></span></h1>
        <p class="aw-einstieg"><strong><?php echo esc_html( $eur( HU_FREELANCER_WEBSITE_MIN ) ); ?> netto</strong> inkl. Grundsystem &amp; erster Hauptseite · weitere Seiten ab <?php echo esc_html( $eur( HU_WEBSITE_PAGE_STANDARD ) ); ?></p>
        <p class="lead">Für Unternehmen und Selbstständige, die über ihre Website Anfragen gewinnen wollen. Website, technisches SEO, Anfrage-Strecke und Daten-Cockpit entstehen als ein System, zum Festpreis.</p>
        <ul class="aw-hero-checks" aria-label="Zusagen zum Auftrag"><li>Festpreis vor Auftrag</li><li>Einmalpreis, kein Abo</li><li>Alles auf Ihren Namen</li></ul>
        <div class="aktion">
          <a class="btn" href="#angebot" data-track-action="website_offer_hero_configure" data-track-category="navigation" data-track-section="website_offer_hero">Website zusammenstellen <span aria-hidden="true">→</span></a>
          <a class="btn btn--sekundaer" href="#beleg" data-track-action="website_offer_to_beleg" data-track-category="navigation">Projekt ansehen <span aria-hidden="true">↓</span></a>
        </div>
        <p class="mikro">Antwort <?php echo esc_html( hu_response_promise( 'window' ) ); ?>, mit Rückfragen oder einem Festpreis-Angebot.</p>
      </div>
      <div class="aw-hero-objekt">
        <div class="aw-zeichnung" aria-hidden="true">
          <?php $model( 'hero' ); ?>
        </div>
        <aside class="formel tafel aw-produktkarte" aria-label="Grundprodukt und Einstiegspreis">
          <div class="aw-produkt-kopf"><p class="mono">Festpreis ab</p><span class="aw-produkt-chip">Einmalpreis</span></div>
          <div class="aw-preis-lockup">
            <p class="betrag"><?php echo esc_html( $eur( HU_FREELANCER_WEBSITE_MIN ) ); ?><small>netto</small></p>
            <p class="aw-produktkern">Grundsystem + erste Hauptseite</p>
          </div>
          <div class="aw-produktmeta" aria-label="Preis- und Zeitrahmen">
            <div><span class="mono">Weitere Seiten</span><strong>ab <?php echo esc_html( $eur( HU_WEBSITE_PAGE_STANDARD ) ); ?></strong></div>
            <div><span class="mono">Bauzeit Basis</span><strong><?php echo esc_html( $days( hu_website_quote( 1 )['components']['implementation'] ) ); ?>*</strong></div>
          </div>
          <p class="aw-produktzeit" id="hero-bauzeit">Konfigurator-Auswahl (<?php echo esc_html( (string) $quote['pages'] ); ?> Seiten): <?php echo esc_html( $days( $quote['days'] ) ); ?> geplant.</p>
          <p class="aw-produktnote">* bei fertigen, freigegebenen Inhalten</p>
          <a class="aw-produkt-cta" href="#angebot" data-track-action="website_offer_to_angebot" data-track-category="navigation">Produkt konfigurieren <span aria-hidden="true">→</span></a>
        </aside>
      </div>
    </div>
  </section>

  <nav class="wrap aw-kapitel" aria-label="Auf dieser Seite">
    <a href="#unterschied" data-track-action="website_offer_chapter_system" data-track-category="navigation"><span aria-hidden="true">01</span>Das System</a>
    <a href="#beleg" data-track-action="website_offer_chapter_proof" data-track-category="navigation"><span aria-hidden="true">02</span>Projektbeleg</a>
    <a href="#angebot" data-track-action="website_offer_chapter_scope" data-track-category="navigation"><span aria-hidden="true">03</span>Preis &amp; Umfang</a>
  </nav>

  <section class="abschnitt aw-unterschied aw-anatomie tafel" id="unterschied" aria-labelledby="h-unterschied" data-aw-anatomie>
    <div class="wrap">
      <div class="aw-anatomie-kopf">
        <p class="mono">01 · Das System</p>
        <h2 id="h-unterschied">Eine Website muss mehr können als gut aussehen.</h2>
        <p class="lead">Was Besucher sehen, ist nur die oberste Schicht. Die Anfrage-Website ist eine WordPress-Website zum Festpreis, bei der vier weitere Schichten mitgebaut werden: gefunden werden, eine Anfrage ermöglichen, erkennen, was funktioniert, und alles auf Ihren Namen.</p>
        <p>Wie ich Bild, Schrift und Navigation aufeinander abstimme, zeigen die Arbeitsproben für <a href="<?php echo esc_url( home_url( '/webdesign-hannover/' ) ); ?>" data-track-action="website_offer_webdesign" data-track-category="navigation" data-track-section="website_offer_system">Webdesign in Hannover</a>.</p>
        <p>Für den direkten Verkauf mit Warenkorb und Kasse entwickle ich <a href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/' ) ); ?>">Onlineshops mit WooCommerce</a>.</p>
      </div>
      <div class="aw-anatomie-raster">
        <div class="aw-anatomie-buehne" data-aktiv="0">
          <?php $model( 'buehne' ); ?>
          <p class="aw-anatomie-zaehler mono" aria-hidden="true"><b id="aw-ebene-nr">05</b><span>Schichten</span><em id="aw-ebene-name">ein System</em></p>
          <div class="aw-buehne-nav" data-aw-buehne-nav hidden role="group" aria-label="Systemschicht auswählen">
<?php foreach ( $layers as $index => $layer ) : ?>
            <button type="button" data-aw-jump="<?php echo esc_attr( (string) ( $index + 1 ) ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( 'Schicht %02d: %s', $index + 1, $layer['label'] ) ); ?>"><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span></button>
<?php endforeach; ?>
          </div>
        </div>
        <ol class="aw-ebenen">
<?php foreach ( $layers as $index => $layer ) : ?>
          <li class="aw-ebene" data-aw-ebene="<?php echo esc_attr( (string) ( $index + 1 ) ); ?>" data-aw-name="<?php echo esc_attr( $layer['label'] ); ?>">
            <div class="aw-ebene-kopf"><span class="mono"><?php echo esc_html( sprintf( '%02d · %s', $index + 1, $layer['label'] ) ); ?></span><span class="aw-ebene-phase"><?php echo esc_html( $layer['phase'] ); ?></span></div>
            <h3><?php echo esc_html( $layer['title'] ); ?></h3>
            <p><?php echo esc_html( $layer['text'] ); ?></p>
            <ul class="aw-ebene-output"><?php foreach ( $layer['output'] as $output ) : ?><li><?php echo esc_html( $output ); ?></li><?php endforeach; ?></ul>
<?php if ( ! empty( $layer['note'] ) ) : ?>
            <p class="aw-ebene-note"><?php echo esc_html( $layer['note'] ); ?></p>
<?php endif; ?>
          </li>
<?php endforeach; ?>
        </ol>
      </div>
      <div class="aw-pruefung">
        <div class="aw-pruefung-copy">
          <p><strong>Vor der Abnahme:</strong> Mobile Darstellung, technische SEO-Basis, Anfrage-Strecke, Daten-Cockpit und Übergabe werden gemeinsam geprüft.</p>
          <p class="aw-pruefung-lokal">Wenn Sie Ihre <a href="/wordpress-agentur-hannover/">WordPress-Website in Hannover umsetzen lassen</a> möchten, finden Sie in der regionalen Leistungsübersicht passende Referenzen und Informationen zur Zusammenarbeit.</p>
        </div>
        <div class="aktion">
          <a class="btn" href="#angebot" data-track-action="website_offer_system_to_scope" data-track-category="navigation" data-track-section="website_offer_system">Umfang und Preis wählen <span aria-hidden="true">→</span></a>
          <a class="btn btn--sekundaer" href="#lieferumfang" data-track-action="website_offer_quality_checklist" data-track-category="navigation">Lieferumfang ansehen <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <section class="abschnitt aw-referenzen" id="beleg" aria-labelledby="h-beleg">
    <div class="wrap">
      <div class="aw-referenzen-kopf">
        <p class="mono">02 · Ein reales Projekt</p>
        <h2 id="h-beleg">Nicht nur Website. <br>Der Anfrageweg dahinter.</h2>
        <p class="lead">E3 New Energy zeigt die Arbeit, die über Gestaltung hinausgeht: Landingpages, technisches SEO, Tracking und die Strecke bis ins CRM.</p>
      </div>
      <div class="aw-projekte aw-projekte--fokus">
<?php foreach ( $references as $index => $reference ) : $reference_id = 'aw-projekt-' . ( $index + 1 ); ?>
        <article class="aw-projekt" aria-labelledby="<?php echo esc_attr( $reference_id ); ?>">
          <figure class="aw-projekt-ansicht">
            <div class="aw-projekt-browser" aria-hidden="true"><span><?php echo esc_html( wp_parse_url( $reference['url'], PHP_URL_HOST ) ); ?></span><span>Projektansicht</span></div>
            <div class="bild"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/' . $reference['screenshot'] ); ?>" width="960" height="600" decoding="async" loading="lazy" alt="<?php echo esc_attr( $reference['alt'] ); ?>"></div>
            <figcaption><?php echo esc_html( $reference['role'] ); ?></figcaption>
          </figure>
          <div class="aw-projekt-copy">
            <p class="mono aw-projekt-fach"><?php echo esc_html( $reference['tag'] ); ?></p>
            <p class="aw-projekt-name"><?php echo esc_html( $reference['name'] ); ?></p>
            <h3 id="<?php echo esc_attr( $reference_id ); ?>"><?php echo esc_html( $reference['title'] ); ?></h3>
            <p class="aw-projekt-text"><?php echo esc_html( $reference['text'] ); ?></p>
<?php if ( ! empty( $reference['flow'] ) ) : ?>
            <ol class="aw-projekt-flow" aria-label="Aufgebaute Anfragestrecke">
<?php foreach ( $reference['flow'] as $step ) : ?>
              <li><?php echo esc_html( $step ); ?></li>
<?php endforeach; ?>
            </ol>
<?php endif; ?>
            <div class="aw-projekt-aktionen">
              <a class="aw-projekt-link" href="<?php echo esc_url( $reference['url'] ); ?>" target="_blank" rel="noopener" data-track-action="website_offer_reference_open" data-track-category="proof" data-track-section="website_offer_beleg">Projekt ansehen <span aria-hidden="true">↗</span><span class="nur-vorlesen">: <?php echo esc_html( $reference['name'] ); ?> (öffnet in neuem Tab)</span></a>
              <a class="btn btn--sekundaer" href="#angebot" data-track-action="website_offer_proof_to_scope" data-track-category="navigation">Eigene Website zusammenstellen <span aria-hidden="true">→</span></a>
            </div>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="abschnitt aw-konfigurator" id="angebot" aria-labelledby="h-angebot">
    <div class="wrap">
      <div class="aw-config-heading"><div><p class="mono">03 · Preis &amp; Umfang</p><h2 id="h-angebot" tabindex="-1">Wie viel Website brauchen Sie?</h2></div><p>Basisgestaltung ist enthalten. <br><strong>Seitentypen, Texte und Extras werden getrennt kalkuliert.</strong></p></div>
      <noscript><p class="mikro">Beispiel: drei Seiten, Neubau, fertige Texte, ohne Extras. Nennen Sie Seitentypen und gewünschten Umfang in der Anfrage.</p></noscript>
      <div class="aw-config-grid">
        <div class="aw-config-controls">
          <div class="aw-config-column">
            <fieldset class="aw-feld aw-umfang">
              <legend><span class="aw-schritt">01</span> Welche Seiten brauchen Sie?</legend>
              <p class="aw-feld-intro">Starten Sie mit einer Vorlage oder fügen Sie Seiten einzeln hinzu. Der Preis rechnet sofort mit.</p>
              <div id="beispiele" class="groessen" data-website-controls hidden role="group" aria-label="Vorlage wählen">
<?php foreach ( $scenarios as $scenario ) :
    $example_quote = hu_website_quote( $scenario['pages'], 'neubau', false, [
        'utility_pages' => $scenario['utility'],
        'standard_pages' => $scenario['standard'],
        'sales_pages' => $scenario['sales'],
        'texte' => 0,
    ] );
?>
                <button type="button" class="aw-szenario" data-website-scenario="<?php echo esc_attr( (string) $scenario['pages'] ); ?>" data-utility="<?php echo esc_attr( (string) $scenario['utility'] ); ?>" data-standard="<?php echo esc_attr( (string) $scenario['standard'] ); ?>" data-sales="<?php echo esc_attr( (string) $scenario['sales'] ); ?>" aria-pressed="<?php echo 3 === $scenario['pages'] ? 'true' : 'false'; ?>" data-track-action="website_offer_scenario_<?php echo esc_attr( (string) $scenario['pages'] ); ?>" data-track-category="navigation">
                  <span class="aw-szenario-kopf"><span class="aw-szenario-titel"><?php echo esc_html( $scenario['title'] ); ?></span><?php if ( 3 === $scenario['pages'] ) : ?><em class="aw-szenario-tag">Häufig gewählt</em><?php endif; ?></span>
                  <span class="aw-szenario-bars" aria-hidden="true"><i class="is-basis"></i><?php for ( $b = 0; $b < $scenario['sales']; $b++ ) : ?><i class="is-leistung"></i><?php endfor; ?><?php for ( $b = 0; $b < $scenario['standard']; $b++ ) : ?><i class="is-standard"></i><?php endfor; ?></span>
                  <small><?php echo esc_html( $scenario['example'] ); ?></small>
                  <b data-base-price="<?php echo esc_attr( (string) $example_quote['price'] ); ?>"><?php echo esc_html( $eur( $example_quote['price'] ) ); ?></b>
                </button>
<?php endforeach; ?>
              </div>
              <div class="aw-seitentypen" data-website-controls hidden>
                <div class="aw-seitenzeile aw-seitenzeile--fix"><p>Grundsystem und Hauptseite<small>Technisches SEO, Anfrage-Strecke und Daten-Cockpit inklusive</small></p><span class="aw-fixpreis"><?php echo esc_html( $eur( HU_FREELANCER_WEBSITE_MIN ) ); ?><small>immer enthalten</small></span></div>
                <div class="aw-seitenzeile" data-page-row="standard"><p id="standard-label">Weitere Seite<small>Über uns, Team, Kontakt, Standort · je <?php echo esc_html( $eur( HU_WEBSITE_PAGE_STANDARD ) ); ?></small></p><div class="stepper" role="group" aria-labelledby="standard-label"><button type="button" id="standard-minus" data-page-type="standard" data-page-delta="-1" aria-label="Eine weitere Seite weniger">−</button><output id="standard-pages" aria-label="Weitere Seiten">1</output><button type="button" id="standard-plus" data-page-type="standard" data-page-delta="1" aria-label="Eine weitere Seite mehr">+</button></div></div>
                <div class="aw-seitenzeile" data-page-row="sales"><p id="sales-label">Leistungsseite<small>Eine Leistung oder ein Angebot, das verkaufen soll · je <?php echo esc_html( $eur( HU_WEBSITE_PAGE_SALES ) ); ?></small></p><div class="stepper" role="group" aria-labelledby="sales-label"><button type="button" id="sales-minus" data-page-type="sales" data-page-delta="-1" aria-label="Eine Leistungsseite weniger">−</button><output id="sales-pages" aria-label="Leistungsseiten">1</output><button type="button" id="sales-plus" data-page-type="sales" data-page-delta="1" aria-label="Eine Leistungsseite mehr">+</button></div></div>
              </div>
              <div class="aw-kapazitaet" aria-hidden="true">
                <div class="aw-kapazitaet-kopf"><span class="mono" id="kapazitaet-text">3 von <?php echo esc_html( (string) HU_WEBSITE_CALCULATOR_MAX ); ?> Inhaltsseiten</span><span class="mono" id="kapazitaet-frei">noch <?php echo esc_html( (string) ( HU_WEBSITE_CALCULATOR_MAX - 3 ) ); ?> frei</span></div>
                <div class="aw-kapazitaet-spur"><span class="aw-kapazitaet-fuell" id="kapazitaet-fuell" style="--aw-anteil:0.3"></span></div>
              </div>
              <p class="aw-hinweis">Bis zu <?php echo esc_html( (string) HU_WEBSITE_CALCULATOR_MAX ); ?> Inhaltsseiten im Rechner. Impressum, Datenschutz, Danke- und 404-Seite sind dabei und zählen nicht mit.</p>
              <p class="aw-art-frage" id="art-frage">Neue Website oder bestehende ablösen?</p>
              <div class="art" data-website-controls hidden role="group" aria-labelledby="art-frage">
                <button type="button" data-art="neubau" aria-pressed="true">Neubau<small>Ohne Aufpreis</small></button>
                <button type="button" data-art="relaunch" aria-pressed="false">Relaunch<small>+<?php echo esc_html( $eur( $rules['prices']['relaunch_per_page'] ) ); ?> je Inhaltsseite · +<?php echo esc_html( $days( $rules['days']['relaunch'] ) ); ?></small></button>
              </div>
              <p class="aw-hinweis" id="relaunch-hinweis">
                <strong id="relaunch-kosten" hidden></strong>
                Beim Relaunch zählt die Hauptseite mit. Ihre bisherige Website bleibt bis zur Freigabe online. Vor dem Livegang prüfe und dokumentiere ich die Weiterleitungen der alten URLs.
              </p>
            </fieldset>
            <fieldset class="aw-feld aw-inhalte">
              <legend><span class="aw-schritt">02</span> Texte</legend>
              <label class="aw-option" data-website-controls hidden><input type="checkbox" id="texte"><span class="aw-option-inhalt"><strong>Texte erstellen lassen</strong><small>Auf Basis Ihrer Angaben. Der Aufwand richtet sich nach den gewählten Seitentypen.</small></span><span class="aw-option-preis" id="text-option-preis">+<?php echo esc_html( $eur( $text_quote['text_price'] ) ); ?></span></label>
              <p class="aw-hinweis" id="text-hinweis">Fertige, freigegebene Texte werden ohne Texterstellungs-Aufpreis eingepflegt.</p>
            </fieldset>
            <fieldset class="aw-feld aw-design">
              <legend><span class="aw-schritt">03</span> Wie soll sie aussehen?</legend>
              <div class="aw-extras" data-website-controls hidden role="radiogroup" aria-label="Design-Umfang">
                <label class="aw-option"><input type="radio" name="website-design" id="design-basis" value="basis" checked><span class="aw-option-inhalt"><strong>Basisgestaltung</strong><small>Bewährte Layouts, Ihre Farben und Typografie.</small></span><span class="aw-option-preis">Inklusive</span></label>
                <label class="aw-option"><input type="radio" name="website-design" id="design-vorhanden" value="vorhanden"><span class="aw-option-inhalt"><strong>Design ist vorhanden</strong><small>Fertige Vorlage umsetzen. Umfang vorab prüfen.</small></span><span class="aw-option-preis">+0 €*</span></label>
                <label class="aw-option"><input type="radio" name="website-design" id="screendesign" value="neu"><span class="aw-option-inhalt"><strong>Individuelles Screendesign</strong><small>Ein eigener Entwurf für Desktop und Mobil.</small></span><span class="aw-option-preis"><span id="design-option-preis">+<?php echo esc_html( $eur( HU_WEBSITE_DESIGN_FIRST ) ); ?></span><small id="design-option-layouts">1 Layout</small></span></label>
              </div>
              <div class="aw-design-details" id="design-details" hidden>
                <label for="design-layouts">Unterschiedliche Seitenlayouts</label>
                <select id="design-layouts" aria-describedby="design-layout-hinweis"><?php for ( $n = 1; $n <= 3; $n++ ) : ?><option value="<?php echo esc_attr( (string) $n ); ?>" <?php selected( $n, 1 ); ?>><?php echo esc_html( $n . ( 1 === $n ? ' Layout' : ' Layouts' ) ); ?></option><?php endfor; ?></select>
                <p class="aw-hinweis" id="design-layout-hinweis">Ein Layout ist eine eigene Seitengestaltung. Sie können es auf mehreren Seiten nutzen. Jedes weitere unterschiedliche Layout +<?php echo esc_html( $eur( HU_WEBSITE_DESIGN_EXTRA ) ); ?>.</p>
              </div>
              <p class="aw-hinweis" id="design-hinweis">Basisdesign inklusive.</p>
            </fieldset>
            <details class="aw-extras-panel" data-website-controls hidden>
              <summary><span><span class="aw-schritt">04</span> Optionale Erweiterungen<small>Tracking · CRM · individuelles Dashboard</small></span><span class="aw-extras-count" id="extras-count">Keine gewählt</span></summary>
              <fieldset class="aw-feld aw-erweiterungen">
              <legend class="aw-live-status">Optionale Erweiterungen</legend>
              <div class="aw-extras" data-website-controls hidden>
                <label class="aw-option"><input type="checkbox" id="tracking"><span class="aw-option-inhalt"><strong>Conversion-Tracking</strong><small>Anfragen in GA4 &amp; Google Ads messen. +<?php echo esc_html( $days( $rules['days']['tracking'] ) ); ?></small></span><span class="aw-option-preis">+<?php echo esc_html( $eur( $rules['prices']['tracking'] ) ); ?></span></label>
                <label class="aw-option"><input type="checkbox" id="crm"><span class="aw-option-inhalt"><strong>CRM-Anbindung</strong><small>HubSpot oder Bitrix24: ein Formular. +<?php echo esc_html( $days( $rules['days']['crm'] ) ); ?></small></span><span class="aw-option-preis">+<?php echo esc_html( $eur( HU_WEBSITE_CRM_STANDARD ) ); ?></span></label>
                <label class="aw-option"><input type="checkbox" id="dashboard"><span class="aw-option-inhalt"><strong>Individuelles Daten-Dashboard</strong><small>Zusätzliche Quellen wie GA4, Ads oder CRM über das Basis-Cockpit hinaus. Umfang nach Abstimmung.</small></span><span class="aw-option-preis">Nach Angebot</span></label>
              </div>
              </fieldset>
            </details>
            <div class="aw-standard-kurz"><span class="mono">Immer inklusive</span><ul><li>Technisches SEO &amp; Search Console</li><li>Geprüfte Anfrage-Strecke</li><li>Basis-Daten-Cockpit</li></ul><a href="#lieferumfang" data-track-action="website_offer_included_details" data-track-category="navigation">Gesamten Lieferumfang ansehen ↓</a></div>
          </div>
        </div>
        <aside class="aw-zusammenfassung" aria-labelledby="h-auswahl">
          <div class="aw-summary-kopf"><span class="mono">Ihre Konfiguration</span><span class="aw-status">Einmalpreis</span></div>
          <h3 id="h-auswahl">Ihre Auswahl</h3>
          <p class="aw-summary-sub" id="auswahl-art">3 Seiten · Neubau · davon 1 Leistungsseite</p>
          <p class="aw-summary-sub" id="auswahl-design">Basisdesign inklusive</p>
          <div class="aw-bauplan" id="aw-bauplan" aria-hidden="true">
            <div class="aw-bauplan-kopf"><span class="mono">Ihr Seiten-Bauplan</span><span class="mono" id="bauplan-count">3 Seiten</span></div>
            <div class="aw-bauplan-seiten" id="bauplan-seiten">
              <span class="aw-bp-tile aw-bp-tile--basis">01 Hauptseite</span>
              <span class="aw-bp-tile aw-bp-tile--leistung">Leistung 1</span>
              <span class="aw-bp-tile aw-bp-tile--standard">Seite 1</span>
            </div>
            <div class="aw-bauplan-module" id="bauplan-module">
              <span class="aw-bp-mod is-inkl">SEO</span>
              <span class="aw-bp-mod is-inkl">Anfrage</span>
              <span class="aw-bp-mod is-inkl">Cockpit</span>
            </div>
          </div>
          <div class="summe">
            <p class="mono" id="preis-label">Ihr Einmalpreis</p>
            <p class="gesamt"><span id="gesamt"><?php echo esc_html( $eur( $quote['price'] ) ); ?></span><span class="aw-preis-delta" id="preis-delta" aria-hidden="true"></span><small>netto · zzgl. USt.</small></p>
            <p class="rechnung" id="rechnung"><?php echo esc_html( hu_freelancer_website_price() . ' + ' . hu_format_eur( HU_WEBSITE_PAGE_STANDARD ) . ' Seite + ' . hu_format_eur( HU_WEBSITE_PAGE_SALES ) . ' Leistungsseite' ); ?></p>
            <p id="angebot-hinweis" class="aw-angebot-hinweis" hidden></p>
            <div class="aw-zeitkalkulation"><span id="dauer-label">Produktionszeit</span><b id="bauzeit"><?php echo esc_html( $days( $quote['days'] ) ); ?></b><a href="#zeit" data-track-action="website_offer_to_zeit" data-track-category="navigation">Details ↓</a></div>
            <a class="btn" id="cta-angebot" href="<?php echo esc_url( $contact_url ); ?>" data-website-cta="angebot" data-track-action="cta_website_offer_scope_project" data-track-category="lead_gen" data-track-section="website_offer_angebot">Weiter zur Anfrage <span aria-hidden="true">→</span></a>
            <p class="aw-hinweis">Ihre Auswahl wird übernommen. Antwort <?php echo esc_html( hu_response_promise( 'window' ) ); ?>.</p>
            <?php if ( function_exists( 'hu_first_assessment_enabled' ) && hu_first_assessment_enabled() ) : ?>
            <p class="aw-hinweis aw-unsicher">Unsicher, wie viele Seiten Sie brauchen? Schicken Sie Ihre URL und einen Satz zum Ziel. Sie bekommen <?php echo esc_html( hu_response_promise( 'window' ) ); ?> eine Einordnung, welcher Umfang reicht. <a href="<?php echo esc_url( hu_first_assessment_url() ); ?>" data-track-action="website_offer_ersteinschaetzung" data-track-category="lead_gen" data-track-section="website_offer_angebot"><?php echo esc_html( hu_first_assessment_text( 'cta' ) ); ?> <span aria-hidden="true">→</span></a></p>
            <?php endif; ?>
          </div>
          <details class="aw-price-details"><summary>So setzt sich der Preis zusammen</summary>
          <dl class="aw-preispositionen">
            <div><dt>Grundsystem + erste Hauptseite</dt><dd><?php echo esc_html( $eur( HU_FREELANCER_WEBSITE_MIN ) ); ?></dd></div>
            <div id="summary-standard"><dt><span id="count-standard">1</span> <span id="label-standard">weitere Seite</span></dt><dd id="betrag-standard"><?php echo esc_html( $eur( HU_WEBSITE_PAGE_STANDARD ) ); ?></dd></div>
            <div id="summary-sales"><dt><span id="count-sales">1</span> <span id="label-sales">Leistungsseite</span></dt><dd id="betrag-sales"><?php echo esc_html( $eur( HU_WEBSITE_PAGE_SALES ) ); ?></dd></div>
            <div id="summary-relaunch" hidden><dt>Relaunch <span id="relaunch-formel"></span></dt><dd id="betrag-relaunch"></dd></div>
            <div id="summary-copy"><dt id="auswahl-texte">Eigene Texte</dt><dd id="betrag-texte"><?php echo esc_html( $eur( 0 ) ); ?></dd></div>
            <div id="summary-tracking" hidden><dt>Conversion-Tracking</dt><dd><?php echo esc_html( $eur( $rules['prices']['tracking'] ) ); ?></dd></div>
            <div id="summary-screendesign" hidden><dt>Screendesign</dt><dd id="betrag-design"></dd></div>
            <div id="summary-crm" hidden><dt>CRM-Anbindung</dt><dd><?php echo esc_html( $eur( HU_WEBSITE_CRM_STANDARD ) ); ?></dd></div>
            <div id="summary-dashboard" hidden><dt>Individuelles Daten-Dashboard</dt><dd>Nach Angebot</dd></div>
          </dl>
          </details>
          <p class="aw-eigentum"><strong>Unverbindlich anfragen.</strong>Festpreis und Starttermin vor Auftrag bestätigt. Freigabezeiten sowie Domain, Hosting und externe Dienste separat.</p>
          <p class="aw-live-status" id="konfiguration-status" role="status" aria-live="polite" aria-atomic="true"></p>
        </aside>
      </div>
      <p class="aw-config-fuss">Alle Preise netto. Domain, Hosting und externe Dienstkosten separat. *Vorhandene Designs und CRM werden vor Auftragserteilung geprüft. <a href="#erweiterungen">Umfang der Erweiterungen ↓</a></p>
      <details class="inklusive aw-lieferumfang-kompakt" id="lieferumfang">
        <summary><span><span class="mono">Standardausstattung</span><strong>Vollständigen Lieferumfang ansehen</strong></span><span class="aw-status">Inklusive</span></summary>
        <div class="aw-lieferumfang-inhalt">
          <p class="mikro">Technisches SEO, Search Console, responsive Umsetzung, geprüfte Anfrage-Strecke, Basis-Daten-Cockpit, Rechtstext-Seiten, QA und Übergabe sind im Grundprodukt enthalten.</p>
          <div class="gruppen"><details class="gruppe"><summary><span>Inhalte</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>Gliederung jeder Seite: Angebot, Preis, Beleg</li>
                <li>Texterstellung optional je Seitentyp kalkulierbar, auf Basis Ihrer Angaben</li>
                <li>Ihre vorhandenen Texte und Bilder eingepflegt</li>
                <li>Einpflege und technischer Feinschliff Ihrer freigegebenen Texte</li>
                <li>Bilder zugeschnitten und als <?php echo nexus_glossary_link( 'webp', 'WebP' ); ?> verkleinert</li>
              </ul></details>
<details class="gruppe"><summary><span>Technisches SEO und On-Page</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>Title, Überschrift und Gliederung passend zur Suchintention und Aufgabe jeder Seite</li>
                <li>Title und Meta-Beschreibung je Seite</li>
                <li>Saubere URLs und eine logische Überschriften-Struktur</li>
                <li>Interne Links zwischen den Seiten</li>
                <li>Alternativtexte für alle Bilder</li>
                <li><?php echo nexus_glossary_link( 'canonical-url', 'Canonical' ); ?>, <?php echo nexus_glossary_link( 'xml-sitemap', 'XML-Sitemap' ); ?> und robots.txt</li>
                <li><?php echo nexus_glossary_link( 'strukturierte-daten', 'Strukturierte Daten' ); ?>: Unternehmen, Brotkrumen, FAQ</li>
                <li>Core Web Vitals: feste Bildmaße, kein Springen beim Laden</li>
                <li>Google Search Console eingerichtet, Sie als Inhaber</li>
                <li>Vorschau für WhatsApp, LinkedIn und Co.</li>
              </ul></details>
<details class="gruppe"><summary><span>Technik</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>WordPress mit Custom Code, ohne Pagebuilder</li>
                <li>Inhalte im Gutenberg-Editor und mit ACF-Feldern pflegen</li>
                <li>WordPress auf Ihrem Hosting, auch dem bestehenden</li>
                <li>Keine Pflichtlizenzen für Themes oder Plugins im Grundprodukt</li>
                <li>Domain verbunden, HTTPS</li>
                <li>Für Handy und Desktop gebaut</li>
                <li>Grundlagen der Barrierefreiheit: Kontraste, Tastatur, Alternativtexte</li>
                <li>Favicon</li>
                <li>Backup vor dem Livegang</li>
              </ul></details>
<details class="gruppe"><summary><span>Anfrage</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>Kontaktformular, Versand über SPF und DKIM abgesichert</li>
                <li>E-Mail-Bestätigung an die anfragende Person</li>
                <li>Spam-Schutz ohne Captcha</li>
                <li>Danke-Seite mit nächstem Schritt</li>
                <li>Formularanfragen in WordPress gespeichert und im Basis-Daten-Cockpit auswertbar</li>
                <li>Basis-Daten-Cockpit: Search-Console-Sichtbarkeit, Anfragen und Top-Landingpages</li>
                <li>404-Seite, die zurück zum Angebot führt</li>
              </ul></details>
<details class="gruppe"><summary><span>Recht</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>Impressum und Datenschutz angelegt, Ihre Rechtstexte eingebunden</li>
                <li>Ohne Tracking cookiefrei gebaut, Schriften lokal</li>
              </ul></details>
<details class="gruppe"><summary><span>Abnahme und Übergabe</span><span class="aw-inkl-label">Inklusive</span></summary><ul>
                <li>GitHub-Versionierung und KI-gestützter Workflow mit Qualitätsprüfung</li>
                <li>Testumgebung, live erst nach Ihrer Freigabe</li>
                <li>Zwei Korrekturrunden</li>
                <li>Abnahmeprotokoll: Testanfrage, Ladezeit, Weiterleitungen geprüft und dokumentiert</li>
                <li id="pos-weiterleitung" class="aus">Weiterleitungsplan für jede alte URL</li>
                <li>Domain, Hosting, Konten und Code auf Ihren Namen</li>
                <li>Dokumentation und Einweisung in den Editor</li>
                <li>30 Tage nach dem Livegang: Fehler behebe ich kostenlos</li>
              </ul></details></div>
          <div class="klartext">
            <div><h3>Was als Seite zählt</h3><p>Eine Inhaltsseite mit eigener URL. Impressum, Datenschutz, Danke- und 404-Seite zählen nicht mit.</p></div>
            <div><h3>Separat kalkuliert</h3><p>Keyword-Recherche, Fotos und Logo, Shop, weitere Schnittstellen, mehrere Sprachen und mehr als zehn Inhaltsseiten.</p></div>
            <div><h3>Laufende Kosten</h3><p>Domain, Hosting und externe Dienste zahlen Sie direkt beim jeweiligen Anbieter.</p></div>
          </div>
        </div>
      </details>
      <div class="aw-erweiterungsumfang" id="erweiterungen">
        <details class="aw-erweiterungen-kompakt">
          <summary><span><span class="mono">Erweiterungen</span><strong>Was Design, Tracking, CRM und das individuelle Dashboard enthalten</strong></span><span>Details</span></summary>
          <div class="aw-erweiterungen-grid">
            <div><h3>Individuelles Screendesign</h3><p>Gestaltungsrichtung in Figma, Desktop und Mobil je gebuchtem Layout, zwei gebündelte Korrekturrunden.</p></div>
            <div><h3>Conversion-Tracking</h3><p>GA4, Google Tag Manager, Consent Mode und eine Google-Ads-Conversion für erfolgreich abgesendete Standard-Anfragen.</p></div>
            <div><h3>CRM-Anbindung Standard</h3><p>Ein Formular an ein bestehendes HubSpot oder Bitrix24, bis zu zehn Felder und ein Kontakt- oder Lead-Objekt.</p></div>
            <div><h3>Individuelles Daten-Dashboard</h3><p>Für zusätzliche Quellen wie GA4, Google Ads, Meta oder CRM. Umfang, Datenquellen, Preis und zusätzliche Produktionszeit werden vor Auftrag separat festgelegt; das Basis-Daten-Cockpit bleibt inklusive.</p></div>
          </div>
        </details>
      </div>
    </div>
  </section>

  <section class="abschnitt" id="zeit" aria-labelledby="h-zeit">
    <div class="wrap raster">
      <p class="nr"><b>04</b><span>Ablauf</span></p>
      <div class="haupt breit">
        <h2 id="h-zeit">Vom Briefing zum Livegang.</h2>
        <p class="lead">Der Rechner zeigt die geplante Produktionszeit. Starttermin und Ihre Freigabezeiten werden separat vereinbart.</p>
        <div class="zeit">
          <div class="zeit-kopf"><span class="mono" id="zeit-umfang">Ihr Umfang: 3 Seiten · Neubau</span><strong id="zeit-gesamt"><?php echo esc_html( $days( $quote['days'] ) ); ?> geplant</strong></div>
          <div class="aw-zeit-balken" id="zeit-balken" aria-hidden="true">
            <span class="aw-zb-seg aw-zb-seg--vor" id="zb-vor" style="--aw-seg:0" hidden></span>
            <span class="aw-zb-seg aw-zb-seg--bau" id="zb-bau" style="--aw-seg:4"></span>
          </div>
          <div class="bahn aw-bahn-kompakt" id="bahn">
            <div class="phase"><span class="mono">Vor dem Start</span><b>Briefing &amp; Material</b></div>
            <div class="phase"><span class="mono"><?php echo esc_html( $days( $quote['days'] ) ); ?></span><b>Umsetzung &amp; Prüfung</b></div>
            <div class="phase ende"><span class="mono">danach</span><b>Freigabe &amp; Livegang</b></div>
          </div>
          <details class="aw-plan-details aw-zeit-komponenten">
            <summary>Zeitbeiträge der Auswahl ansehen</summary>
            <div class="aw-zeit-details"><p id="zeit-aufteilung">Vorbereitung <?php echo esc_html( $days( $quote['preparation_days'] ) ); ?> · Umsetzung <?php echo esc_html( $days( $quote['implementation_days'] ) ); ?></p><dl class="aw-zeitpositionen">
              <div><dt>Umsetzung &amp; Prüfung</dt><dd id="tage-implementation"><?php echo esc_html( $days( $quote['components']['implementation'] ) ); ?></dd></div>
              <div id="zeit-texte" hidden><dt>Texte erstellen</dt><dd id="tage-texts"><?php echo esc_html( $days( $quote['components']['texts'] ) ); ?></dd></div>
              <div id="zeit-design" hidden><dt>Screendesign</dt><dd id="tage-design"></dd></div>
              <div id="zeit-tracking" hidden><dt>Tracking</dt><dd id="tage-tracking"></dd></div>
              <div id="zeit-relaunch" hidden><dt>Relaunch</dt><dd id="tage-relaunch"></dd></div>
              <div id="zeit-crm" hidden><dt>CRM</dt><dd id="tage-crm"></dd></div>
              <div id="zeit-dashboard" hidden><dt>Individuelles Daten-Dashboard</dt><dd>Zusätzlich nach Angebot</dd></div>
            </dl><p class="aw-hinweis" id="zeit-hinweis">Planung bis zum geprüften Abnahmestand. Ihre Freigabezeiten und der Starttermin kommen separat dazu.</p></div>
          </details>
        </div>
      </div>
    </div>
  </section>

  <section class="abschnitt" id="fragen" aria-labelledby="h-fragen">
    <div class="wrap raster">
      <p class="nr"><b>05</b><span>Fragen</span></p>
      <div class="haupt">
        <h2 id="h-fragen">Antworten vor dem Auftrag.</h2>
        <p class="lead">Kosten, Inhalte, Gestaltung und späterer Betrieb. Die wichtigsten Grenzen und Leistungen stehen hier zusammen.</p>
        <div class="fragen" data-exclusive-details>
<?php foreach ( nexus_get_website_faq_items() as $faq ) : ?>
<details><summary><?php echo esc_html( $faq['question'] ); ?></summary><p><?php echo esc_html( $faq['answer'] ); ?></p></details>
<?php endforeach; ?>
</div>
      </div>
    </div>
  </section>

  <section class="abschluss" id="anfrage" aria-labelledby="h-anfrage">
    <div class="wrap">
      <div class="aw-abschluss-kopf"><p class="mono">Ihr nächster Schritt</p><h2 id="h-anfrage">Was soll Ihre neue Website leisten?</h2><p class="aw-close-scope" id="abschluss-umfang">3 Seiten · Neubau</p><p class="aw-close-price"><span id="abschluss-preis"><?php echo esc_html( $eur( $quote['price'] ) ); ?></span><small id="abschluss-preiszusatz">netto · zzgl. USt.</small></p></div>
      <div>
        <p>Ihre Auswahl wird in die Anfrage übernommen. Ergänzen Sie, was Ihr Unternehmen anbietet und wann die Website stehen soll. Ich prüfe den Umfang und antworte mit Rückfragen oder einem Angebot. Beauftragt wird erst nach Ihrer Zusage.</p>
        <div class="aktion">
          <a class="btn" href="<?php echo esc_url( $contact_url ); ?>" data-website-cta="abschluss" data-track-action="cta_website_offer_close_project" data-track-category="lead_gen" data-track-section="website_offer_abschluss">Website-Projekt anfragen <span aria-hidden="true">→</span></a>
        </div>
        <p class="mikro">Persönlich, <?php echo esc_html( hu_response_promise( 'window' ) ); ?>.</p>
        <p class="direkt mikro">Lieber direkt: <a href="<?php echo esc_url( hu_get_contact_mailto() ); ?>" data-track-action="website_offer_close_mail" data-track-category="lead_gen"><?php echo esc_html( hu_get_contact_email() ); ?></a> · <a href="<?php echo esc_url( hu_get_contact_phone( 'link' ) ); ?>" data-track-action="website_offer_close_tel" data-track-category="lead_gen"><?php echo esc_html( hu_get_contact_phone() ); ?></a></p>
      </div>
      <ul class="aw-zusagen" aria-label="Zusagen zum Auftrag">
        <li><strong>Festpreis vor Auftrag</strong><span>Preis und Starttermin werden bestätigt, bevor Sie beauftragen.</span></li>
        <li><strong>Einmalpreis</strong><span>Kein Website-Abo, keine Pflichtwartung.</span></li>
        <li><strong>Auf Ihren Namen</strong><span>Domain, Hosting, Konten und Code gehören Ihnen.</span></li>
        <li><strong>30 Tage Fehlerbehebung</strong><span>Fehler nach dem Livegang behebe ich kostenlos.</span></li>
      </ul>
    </div>
  </section>


<div class="leiste-unten tafel" hidden inert id="leiste" aria-hidden="true">
  <a class="aw-auswahl-edit" href="#angebot" data-track-action="website_offer_edit_scope" data-track-category="navigation">Auswahl ändern ↑</a><p><b id="leiste-text"><?php echo esc_html( '3 Seiten · Neubau · davon 1 Leistungsseite' ); ?></b><span id="leiste-preis"><?php echo esc_html( hu_format_eur( $quote['price'] ) . ' netto' ); ?></span></p>
  <a class="btn" id="cta-leiste" tabindex="-1" href="<?php echo esc_url( $contact_url ); ?>" data-website-cta="leiste" data-track-action="cta_website_offer_sticky_project" data-track-category="lead_gen" data-track-section="website_offer_leiste">Anfragen <span aria-hidden="true">→</span></a>
</div>


</div>
<?php get_footer(); ?>
