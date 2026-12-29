<?php
/**
 * Slug-specific decision cockpit for the editor-owned Checkfox post.
 *
 * The page is deliberately short: hero, in-page navigation and five sections.
 * Everything the visitor needs to decide sits above the sources block, so the
 * stored editor article is no longer rendered as a trailing long read.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$analysis_url = function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/' );
$energy_url   = function_exists( 'nexus_get_energy_systems_url' ) ? nexus_get_energy_systems_url() : home_url( '/solar-waermepumpen-leadgenerierung/' );
$tco_url      = home_url( '/solar-leads-kaufen-alternative/#vergleich' );
$solar_url    = home_url( '/solar-leads-kaufen-alternative/' );
$heatpump_url = home_url( '/solar-leads-kaufen-alternative/#waermepumpe' );

$contract_items = [
	'exklusivitaet'    => 'Exklusivität schriftlich geregelt',
	'empfaenger'       => 'Anzahl paralleler Empfänger bekannt',
	'mindestabnahme'   => 'Mindestabnahme geklärt',
	'reklamation'      => 'Reklamationsgründe und Frist dokumentiert',
	'uebergabezeit'    => 'Übergabezeit vereinbart',
	'vertriebsgebiet'  => 'Vertriebsgebiet sauber begrenzt',
	'qualitaetsdaten'  => 'Zugriff auf Abschluss- und Qualitätsdaten',
	'kuendigungsfrist' => 'Kündigungsfrist bekannt',
];

$checkfox_faqs = function_exists( 'nexus_get_checkfox_faq_items' ) ? nexus_get_checkfox_faq_items() : [];

$toc_items = [
	'kurzantwort'          => 'Kurzantwort',
	'portal-kostenrechner' => 'Kostenrechner',
	'vertragscheck'        => 'Vertragscheck',
	'wann-sinnvoll'        => 'Wann sinnvoll?',
	'faq'                  => 'FAQ',
	'quellen'              => 'Quellen',
];
?>

<article class="hu-checkfox" id="article-content" data-checkfox-cockpit data-track-section="checkfox_decision_page">
	<header class="hu-checkfox__hero" data-track-section="checkfox_hero" aria-labelledby="nexus-article-title">
		<div class="hu-checkfox__hero-copy">
			<p class="hu-checkfox__eyebrow">Markteinordnung für Solar- &amp; SHK-Betriebe</p>
			<?php /* Kein h1: Der Hero ist im Leserlayout ausgeblendet, die einzige H1 traegt der Redaktionskopf (single-reader.php). */ ?>
				<p class="hu-checkfox__hero-title">Checkfox seriös? Erst Vertrag prüfen, dann Kosten pro Auftrag rechnen.</p>
			<p class="hu-checkfox__hero-lead">Seriosität lässt sich über Anbieterangaben, Datenschutz und Vertragsregeln prüfen. Ob sich der Kanal für Ihren Betrieb lohnt, zeigen erst Abschlussquote, Vertriebszeit und Marge.</p>
			<div class="hu-checkfox__hero-actions">
				<a class="hu-checkfox__button hu-checkfox__button--primary" href="#portal-kostenrechner" data-track-action="jump_checkfox_calculator" data-track-category="engagement" data-track-section="checkfox_hero">Kosten pro Auftrag berechnen</a>
				<a class="hu-checkfox__button hu-checkfox__button--secondary" href="#vertragscheck" data-track-action="jump_checkfox_contract" data-track-category="engagement" data-track-section="checkfox_hero">8 Vertragspunkte prüfen</a>
			</div>
			<p class="hu-checkfox__hero-note">Unabhängige Einordnung · keine Rechtsberatung · Stand August 2026</p>
		</div>

		<figure class="hu-checkfox__decision-visual" aria-labelledby="hu-checkfox-visual-caption">
			<div class="hu-checkfox__decision-side">
				<span class="hu-checkfox__decision-number">01</span>
				<strong>Seriosität prüfen</strong>
				<small>Vertrag · Datenschutz · Regeln</small>
			</div>
			<div class="hu-checkfox__decision-divider" aria-hidden="true"><span></span></div>
			<div class="hu-checkfox__decision-side">
				<span class="hu-checkfox__decision-number">02</span>
				<strong>Wirtschaft&shy;lichkeit berechnen</strong>
				<small>Abschlussquote · Zeit · Marge</small>
			</div>
			<figcaption id="hu-checkfox-visual-caption">Zwei getrennte Prüfungen, eine Kanalentscheidung.</figcaption>
		</figure>
	</header>

	<?php
	// Die Leiste ersetzt im Artikel den globalen Header: Orientierung links,
	// der Marktcheck-CTA rechts. Der CTA steht bewusst ausserhalb des <nav>,
	// er ist kein Sprungziel auf dieser Seite.
	?>
	<div class="hu-checkfox__bar" data-checkfox-bar>
		<nav class="hu-checkfox__toc" aria-label="Auf dieser Seite" data-checkfox-toc>
			<ul>
				<?php foreach ( $toc_items as $toc_target => $toc_label ) : ?>
					<li><a href="#<?php echo esc_attr( $toc_target ); ?>"><?php echo esc_html( $toc_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<a
			class="hu-checkfox__bar-cta"
			href="<?php echo esc_url( $analysis_url ); ?>"
			data-track-action="cta_checkfox_bar_marktcheck"
			data-track-category="lead_gen"
			data-track-section="checkfox_bar"
		>Marktcheck</a>
	</div>

	<?php
	// Die Hauptfrage der Route ("checkfox serioes": 785 Impressionen auf Pos. 8,6
	// bei 0 Klicks, 90d-Export 2026-09-01) wurde bisher erst ueber vier Sektionen
	// verteilt beantwortet. Der Block stellt die Antwort an den Anfang: fuer
	// Leser, die nur die Frage im Kopf haben, und fuer Retrieval-Systeme, die
	// einen Seitenanfang in einen Chunk schneiden.
	?>
	<section class="hu-checkfox__section" id="kurzantwort" tabindex="-1" data-track-section="checkfox_short_answer">
		<h2>Kurzantwort: Ist Checkfox seriös?</h2>
		<p class="hu-checkfox__section-lead"><strong>Seriosität und Wirtschaftlichkeit sind zwei getrennte Fragen — und nur die zweite entscheidet, ob sich der Kanal für Sie lohnt.</strong></p>
		<p>Diese Einordnung richtet sich an Solar-, Wärmepumpen- und SHK-Betriebe, die Checkfox als Anfragequelle prüfen, nicht an Endkunden auf Angebotssuche.</p>
		<p>Ob ein Portal seriös arbeitet, prüfen Sie an belegbaren Merkmalen: Impressum, Datenschutzhinweise und ein Vertragswerk, das Exklusivität, parallele Empfänger, Reklamation und Kündigungsfrist regelt. Das können Sie vor der Unterschrift selbst nachsehen.</p>
		<p>Ob sich der Kanal rechnet, zeigt eine andere Zahl: <strong>Anfragepreis geteilt durch Ihre Abschlussquote</strong> ergibt die Kosten pro gewonnenem Auftrag. Ein seriöser Anbieter kann für Ihren Betrieb trotzdem zu teuer sein — und ein günstiger Stückpreis rettet keine niedrige Abschlussquote.</p>
	</section>

	<section class="hu-checkfox__section" id="portal-kostenrechner" tabindex="-1" data-track-section="checkfox_calculator">
		<h2>Checkfox Kosten: pro Auftrag rechnen, nicht pro Anfrage</h2>
		<p class="hu-checkfox__section-lead">Der Stückpreis einer Anfrage sagt für sich genommen wenig. Entscheidend ist, was ein gewonnener Auftrag kostet: Anfragepreis geteilt durch Ihre Abschlussquote, plus die Vertriebszeit bis zum Abschluss.</p>
		<?php if ( function_exists( 'hu_render_portal_cpo_calculator' ) ) : ?>
			<?php echo hu_render_portal_cpo_calculator(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in renderer. ?>
		<?php endif; ?>
	</section>

	<?php if ( ! empty( $args['context_bridge'] ) ) : ?>
		<?php get_template_part( 'template-parts/article-context-bridge', null, $args['context_bridge'] ); ?>
	<?php endif; ?>

	<section class="hu-checkfox__section" data-track-section="checkfox_contract">
		<h2>Vertragscheck vor der Unterschrift</h2>
		<p class="hu-checkfox__section-lead">Seriosität zeigt sich weniger am Auftritt eines Portals als daran, ob diese acht Punkte vor der Unterschrift schriftlich beantwortet sind. Bleibt einer offen, verschiebt sich das Risiko auf Ihren Betrieb. Der Check bewertet weder Checkfox noch einen konkreten Vertrag, sondern nur, wie belastbar Ihr Informationsstand ist. Es wird nichts gespeichert und nichts versendet.</p>

		<details class="hu-checkfox__contract" id="vertragscheck" data-checkfox-contract>
			<summary>8 Vertragspunkte prüfen</summary>
			<div class="hu-checkfox__contract-body">
				<fieldset>
					<legend>Was ist für Ihren Betrieb schriftlich geklärt?</legend>
					<ul class="hu-checkfox__contract-list">
						<?php foreach ( $contract_items as $item_key => $item_label ) : ?>
							<?php $control_id = 'checkfox-contract-' . $item_key; ?>
							<li>
								<input
									type="checkbox"
									id="<?php echo esc_attr( $control_id ); ?>"
									data-contract-check
									data-track-action="interact_checkfox_contract"
									data-track-category="engagement"
									data-track-section="checkfox_contract"
								>
								<label for="<?php echo esc_attr( $control_id ); ?>"><?php echo esc_html( $item_label ); ?></label>
							</li>
						<?php endforeach; ?>
					</ul>
				</fieldset>

				<p class="hu-checkfox__contract-result" data-track-action="complete_checkfox_contract" data-track-category="engagement" data-track-section="checkfox_contract">
					<strong data-contract-result aria-live="polite" aria-atomic="true">0 von 8 Punkten geklärt</strong>
					<span data-contract-detail>Solange Grundlagen offen sind, rechnet der Kostenrechner mit Annahmen statt mit Ihren Werten.</span>
				</p>
			</div>
		</details>
	</section>

	<section class="hu-checkfox__section" id="wann-sinnvoll" tabindex="-1" data-track-section="checkfox_process">
		<h2>Wann welcher Weg sinnvoll ist</h2>
		<p class="hu-checkfox__section-lead">Beide Wege schließen sich nicht aus. Sie unterscheiden sich darin, wem Reichweite, Daten und Kundenbeziehung gehören — und wie schnell sie wirken. Ein Portal liefert sofort Volumen aus fremder Reichweite, der eigene Weg baut über Monate eine Strecke auf, die dem Betrieb gehört.</p>
		<div class="hu-checkfox__compare">
			<div class="hu-checkfox__compare-lane">
				<h3>Portal-Modell</h3>
				<p class="hu-checkfox__compare-path">Endkunde → Portal → Verteilung laut Vertrag → Betrieb</p>
				<p class="hu-checkfox__compare-fit">Passt, wenn:</p>
				<ul>
					<li>Eine kurzfristige Auslastungslücke soll überbrückt werden.</li>
					<li>Der Vertrieb kann neue Kontakte binnen Minuten bearbeiten.</li>
					<li>Eine neue Region wird geprüft, bevor eigene Nachfrage steht.</li>
					<li>Kosten pro Auftrag und Kanalabhängigkeit werden getrennt gemessen.</li>
				</ul>
			</div>
			<div class="hu-checkfox__compare-lane">
				<h3>Eigener Anfrageweg</h3>
				<p class="hu-checkfox__compare-path">Endkunde → eigene Seite → Vorqualifizierung → CRM</p>
				<p class="hu-checkfox__compare-fit">Passt, wenn:</p>
				<ul>
					<li>Projektwert und Marge tragen einen systematischen Aufbau.</li>
					<li>Vorqualifizierung soll vor dem ersten Gespräch stattfinden.</li>
					<li>Messdaten und Markenbeziehung sollen beim Betrieb bleiben.</li>
					<li>Die Portalabhängigkeit soll über Monate sinken.</li>
				</ul>
			</div>
		</div>
		<p>Wie ein eigener Anfrageweg aufgebaut ist, zeigt die Seite <a href="<?php echo esc_url( $energy_url ); ?>" data-track-action="checkfox_to_energy_hub" data-track-category="internal_link" data-track-section="checkfox_process">eigenes Anfragesystem für Solar- und Wärmepumpen-Betriebe</a>.</p>
	</section>

	<?php
	// Dasselbe Array speist den FAQPage-Node in inc/org-schema.php. Sichtbare
	// Antwort und Schema koennen deshalb nicht auseinanderlaufen — Schema ohne
	// sichtbare Entsprechung waere ein Verstoss gegen die Structured-Data-Regeln.
	?>
	<?php if ( ! empty( $checkfox_faqs ) ) : ?>
		<section class="hu-checkfox__section" id="faq" tabindex="-1" data-track-section="checkfox_faq">
			<h2>Häufige Fragen zu Checkfox: Erfahrungen und Kosten</h2>
			<div class="hu-checkfox__faq">
				<?php foreach ( $checkfox_faqs as $faq_item ) : ?>
					<details
						id="faq-<?php echo esc_attr( $faq_item['key'] ); ?>"
						data-track-action="toggle_checkfox_faq"
						data-track-category="engagement"
						data-track-section="checkfox_faq"
					>
						<summary><?php echo esc_html( $faq_item['question'] ); ?></summary>
						<p><?php echo esc_html( $faq_item['answer'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="hu-checkfox__section hu-checkfox__method" id="quellen" tabindex="-1" data-track-section="checkfox_methodology">
		<h2>Quellen, Methodik und Grenzen</h2>
		<p class="hu-checkfox__section-lead">Diese Seite trennt öffentlich prüfbare Seriositätsmerkmale von der internen Wirtschaftlichkeitsrechnung eines Betriebs. Sie ist kein Erfahrungsbericht, keine Rechtsberatung und keine Aussage über konkrete Checkfox-Verträge, Preise, Exklusivität oder Leadqualität.</p>
		<ul class="hu-checkfox__sources">
			<li><strong>Seriositätsprüfung:</strong> Anbieterangaben, Impressum, Vertragswerk, Datenschutzhinweise und Reklamationsregeln des jeweiligen Anbieters. Öffentliche Bewertungen liefern zusätzliche Perspektiven, ersetzen aber die Prüfung Ihres konkreten Vertrags nicht.</li>
			<li><strong>Rechenlogik:</strong> Der Rechner ist bewusst leer, es gibt keine öffentlichen Checkfox-Konditionen. Anfragepreis, Abschlussquote und Vertriebszeit stammen aus Ihrem Angebot und Ihrem Betrieb.</li>
			<?php
			// Der Rechner ist leer (keine Vorbelegungen). Ein belegter
			// eigener Referenzwert zeigt, welche Groessenordnung ein Kanalwechsel
			// annehmen kann — als Prozentwert, nicht als Betrag, weil die
			// absoluten Zahlen betriebsspezifisch sind und ohne Kontext mehr
			// Genauigkeit vortaeuschen, als sie haben.
			$cpl_reduction = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_reduction' ) : '';
			$case_url      = function_exists( 'hu_e3_canon' ) ? (string) ( hu_e3_canon()['url'] ?? '' ) : '';
			if ( '' !== $cpl_reduction ) :
				?>
			<li><strong>Eigener Referenzwert:</strong> In dem von mir dokumentierten Solar-Projekt sanken die Kosten pro Anfrage um <?php echo esc_html( $cpl_reduction ); ?>, nachdem gekaufte Anfragen durch einen eigenen Anfrageweg ersetzt wurden. Das ist ein Betrieb, kein Marktmittelwert, und es ist keine Aussage über Checkfox — es zeigt nur, in welcher Größenordnung sich die Rechnung oben bewegen kann, wenn der Kanal wechselt. Ihre eigene Ausgangslage kann deutlich darunter oder darüber liegen<?php if ( '' !== $case_url ) : ?>. <a href="<?php echo esc_url( $case_url ); ?>" data-track-action="checkfox_deeper_case" data-track-category="internal_link" data-track-section="checkfox_methodology">Der dokumentierte Fall im Detail</a><?php endif; ?>.</li>
			<?php endif; ?>
			<li><strong>Grenzen:</strong> Diese Seite nennt keine Preise, Exklusivitätsregeln oder Qualitätsquoten eines Anbieters. Solche Angaben sind vertragsabhängig und ohne Einsicht in Ihren Vertrag nicht belegbar. Marktmechaniken ändern sich; maßgeblich ist immer Ihr aktueller Vertragsstand.</li>
			<li><strong>Vertiefung:</strong> <a href="<?php echo esc_url( $tco_url ); ?>" data-track-action="checkfox_deeper_tco" data-track-category="internal_link" data-track-section="checkfox_methodology">Portal-Zukauf und eigenen Anfrageweg vergleichen</a>, <a href="<?php echo esc_url( $solar_url ); ?>" data-track-action="checkfox_deeper_solar" data-track-category="internal_link" data-track-section="checkfox_methodology">Photovoltaik-Anfragen</a>, <a href="<?php echo esc_url( $heatpump_url ); ?>" data-track-action="checkfox_deeper_heatpump" data-track-category="internal_link" data-track-section="checkfox_methodology">Wärmepumpen-Anfragen</a>.</li>
		</ul>
	</section>

	<section class="hu-checkfox__final" id="finaler-marktcheck" data-track-section="checkfox_final">
		<div class="hu-checkfox__final-copy">
			<h2>Mit Ihren Zahlen in den Marktcheck.</h2>
			<p>Wenn Anfragepreis, Abschlussquote und Vertriebsaufwand stehen, ordnen wir den Kanal mit Region, Projektwert und Portalabhängigkeit ein.</p>
			<a class="hu-checkfox__button hu-checkfox__button--primary" href="<?php echo esc_url( $analysis_url ); ?>" data-track-action="cta_checkfox_final_marktcheck" data-track-category="lead_gen" data-track-section="checkfox_final">Marktcheck mit meinen Zahlen starten</a>
			<?php // Das Portrait sitzt in der Autorenbox direkt darunter, hier waere es doppelt. ?>
			<?php
			// get_the_modified_date() liefert das Datum des gespeicherten Posts.
			// Der sichtbare Inhalt dieser Seite steht aber in dieser Datei, und
			// die aendert sich unabhaengig davon. Sonst behauptet die Byline ein
			// Datum, das nicht zu dem passt, was darueber steht. Dieselbe Quelle
			// speist hu_get_decision_cockpit_modified_time() im Schema.
			$byline_date = function_exists( 'hu_get_subpage_last_updated_label' )
				? hu_get_subpage_last_updated_label( __FILE__ )
				: '';
			if ( '' === $byline_date ) {
				$byline_date = get_the_modified_date( 'd. F Y' );
			}
			?>
			<p class="hu-checkfox__byline">Einordnung von <?php echo esc_html( get_the_author() ); ?> · zuletzt aktualisiert am <?php echo esc_html( $byline_date ); ?></p>
		</div>
	</section>
</article>
