<?php
/**
 * Aroundhome: Kosten für Handwerker — Entscheidungsseite.
 *
 * The reader supplies the H1 and opening answer. This article contains the
 * calculator, the Sofortkontakt offer, the contract details and the FAQs.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$primary_urls       = function_exists( 'nexus_get_primary_public_url_map' ) ? nexus_get_primary_public_url_map() : [];
$analysis_url       = function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/' );
$energy_url         = function_exists( 'nexus_get_energy_systems_url' ) ? nexus_get_energy_systems_url() : home_url( '/solar-waermepumpen-leadgenerierung/' );
$heatpump_url       = home_url( '/solar-leads-kaufen-alternative/#waermepumpe' );
$tco_url            = $primary_urls['solar_leads_tco'] ?? home_url( '/solar-leads-kaufen-alternative/#vergleich' );
$case_url           = $primary_urls['e3'] ?? home_url( '/case-study-solar-leadgenerierung/' );
$aroundhome_partner = 'https://www.aroundhome.de/partner-werden/';
$aroundhome_terms   = 'https://www.aroundhome.de/legal/';
$aroundhome_faqs    = function_exists( 'nexus_get_aroundhome_faq_items' ) ? nexus_get_aroundhome_faq_items() : [];
$case_cpl_before    = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_before', 'display', '150 €' ) : '150 €';
$case_cpl_after     = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_after', 'display', '22 €' ) : '22 €';
$source_date        = '4. Dezember 2026';

$contract_items = [
	[
		'key'   => 'preis',
		'title' => 'Was kostet eine Anfrage — und wofür genau?',
		'text'  => 'Preis pro Produkt, und welches Ereignis die Gebühr auslöst.',
	],
	[
		'key'   => 'verteilung',
		'title' => 'Wie viele Betriebe bekommen dieselbe Anfrage?',
		'text'  => 'Verteilung und mögliche Mitbewerber schriftlich festhalten.',
	],
	[
		'key'   => 'region',
		'title' => 'Welche Region und welche Projekte?',
		'text'  => 'Radius, Gewerk, Projektgröße, Ausschlüsse.',
	],
	[
		'key'   => 'reklamation',
		'title' => 'Was passiert mit unbrauchbaren Anfragen?',
		'text'  => 'Gründe, Frist und Gutschrift — schriftlich.',
	],
];
?>

<article
	class="hu-aroundhome hu-aroundhome--simple"
	id="article-content"
	data-provider-decision
	data-aroundhome-decision
	data-track-section="aroundhome_decision_page"
>
	<section class="hu-aroundhome__band hu-aroundhome__lead" id="kostenrechner" tabindex="-1" data-track-section="aroundhome_cpo">
		<div class="hu-aroundhome__inner">
			<h2 class="hu-aroundhome__lead-title">Aroundhome Kosten für Handwerker: pro Auftrag rechnen, nicht pro Anfrage</h2>
			<p class="hu-aroundhome__lead-text">(Anfragen × Preis pro Anfrage + Vertriebsstunden × Stundensatz) ÷ gewonnene Aufträge.</p>

			<?php if ( function_exists( 'hu_render_portal_cpo_calculator' ) ) : ?>
				<?php
				echo hu_render_portal_cpo_calculator( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in renderer.
					[
						'provider_label'   => 'Aroundhome',
						'tracking_prefix'  => 'aroundhome',
						'tracking_section' => 'aroundhome_cpo',
						'heading'          => 'Was kostet Sie ein gewonnener Auftrag?',
						'description'      => 'Der Rechner schätzt anhand Ihrer Abschlussquote, wie viele Aufträge aus den Anfragen entstehen.',
						'example_text'     => 'Verwenden Sie den Preis aus Ihrem Angebot und eigene Vertriebswerte. Ihre Eingaben bleiben im Browser.',
						'cta_label'        => 'Mit meinen Zahlen einordnen lassen',
						'cta_note'         => 'Marktcheck: Wir prüfen Region, Projektwert und Vertriebskapazität und geben eine Grün-, Gelb- oder Rot-Einordnung.',
					]
				);
				?>
			<?php endif; ?>
			<noscript>
				<p class="hu-aroundhome__noscript">Für die automatische Berechnung muss JavaScript aktiviert sein. Mit der Formel oben können Sie von Hand rechnen.</p>
			</noscript>
		</div>
	</section>

	<?php if ( ! empty( $args['context_bridge'] ) ) : ?>
		<div class="hu-aroundhome__inner">
			<?php get_template_part( 'template-parts/article-context-bridge', null, $args['context_bridge'] ); ?>
		</div>
	<?php endif; ?>

	<section class="hu-aroundhome__band hu-aroundhome__band--paper" id="abrechnung-verteilung-laufzeit" tabindex="-1" data-track-section="aroundhome_terms">
		<div class="hu-aroundhome__inner">
			<div class="hu-aroundhome__section-head">
				<h2>Aroundhome-Leads kaufen: Abrechnung, Verteilung, Laufzeit</h2>
			</div>
			<dl class="hu-aroundhome__contract-facts">
				<div>
					<dt>Abrechnung</dt>
					<dd>Aroundhome berechnet jede übermittelte Anfrage und stellt alle zwei Wochen eine Sammelrechnung. <a href="#quelle-aroundhome-partner">Partnerseite</a>. Laut AGB ist die Gebühr auch ohne Auftrag fällig. Sofern nichts anderes vereinbart wurde, sind Rechnungen binnen zwei Wochen zu zahlen. <a href="#quelle-aroundhome-agb">Partner-AGB, Ziffer 8</a>.</dd>
				</div>
				<div>
					<dt>Verteilung</dt>
					<dd>Die Partnerseite nennt bis zu drei Fachbetriebe je qualifizierter Anfrage. <a href="#quelle-aroundhome-partner">Partnerseite</a>. Laut AGB kann Aroundhome eine Anfrage je nach Verfügbarkeit, Eignung und vertraglicher Vereinbarung auch anderen Partnern anbieten. <a href="#quelle-aroundhome-agb">Partner-AGB, Ziffer 2.7</a>.</dd>
				</div>
				<div>
					<dt>Laufzeit und Kündigung</dt>
					<dd>Nach den AGB läuft der Vertrag auf unbestimmte Zeit. Beide Seiten können ihn mit einem Monat Frist zum Monatsende kündigen, sofern sie keine individuelle Frist vereinbart haben. Partner richten die Kündigung an die Geschäftsanschrift oder per E-Mail an contract@aroundhome.de. <a href="#quelle-aroundhome-agb">Partner-AGB, Ziffer 12</a>.</dd>
				</div>
			</dl>
		</div>
	</section>

	<section class="hu-aroundhome__band hu-aroundhome__band--paper" id="erfahrungen" tabindex="-1" data-track-section="aroundhome_experiences" data-toc-anchor>
		<div class="hu-aroundhome__inner">
			<div class="hu-aroundhome__section-head">
				<h2>Aroundhome Erfahrungen aus Sicht von Handwerksbetrieben</h2>
			</div>
			<p>Diese Einordnung richtet sich an Solar-, Wärmepumpen- und SHK-Betriebe, die Anfragen über Aroundhome beziehen wollen. Wer als Endkunde ein Angebot sucht oder Fragen zum eigenen Aroundhome-Konto hat, findet die Antworten direkt bei Aroundhome.</p>
			<p>Öffentliche Bewertungen mischen Endkunden, Partnerbetriebe und verschiedene Gewerke. Sie sagen nichts darüber, wie schnell ein Betrieb zurückgerufen hat, welche Region er bedient und wie viele Anfragen zu Aufträgen wurden. Eine Erfahrung wird erst belastbar, wenn diese drei Punkte bekannt sind.</p>
			<p>Was Ihre eigene Erfahrung aussagekräftig macht:</p>
			<ul>
				<li><strong>Reaktionszeit messen.</strong> Eine Anfrage kann laut <a href="#quelle-aroundhome-partner">Partnerseite</a> an bis zu drei Fachbetriebe gehen. Messen Sie die Zeit vom Eingang bis zum ersten Anruf.</li>
				<li><strong>Quelle im CRM trennen.</strong> Erfassen Sie Aroundhome-Anfragen getrennt von Anfragen über Ihre Website. Sonst lässt sich die Abschlussquote je Kanal nicht vergleichen.</li>
				<li><strong>Testzeitraum vorher festlegen.</strong> Bestimmen Sie vor dem Start Dauer und Budget des Tests und bewerten Sie das Ergebnis danach mit dem Rechner oben.</li>
			</ul>
			<p>Rechnet sich der Kanal nicht, ist die Alternative ein <a href="<?php echo esc_url( $energy_url ); ?>" data-track-action="aroundhome_to_energy_hub" data-track-category="internal_link" data-track-section="aroundhome_experiences">eigenes Anfragesystem für Photovoltaik und Wärmepumpe</a>. Für das Heizungsgewerk gibt es eine eigene Einordnung: <a href="<?php echo esc_url( $heatpump_url ); ?>" data-track-action="aroundhome_to_heatpump" data-track-category="internal_link" data-track-section="aroundhome_experiences">Wärmepumpen-Anfragen ohne Portal</a>.</p>
		</div>
	</section>

	<section class="hu-aroundhome__band hu-aroundhome__band--paper" id="vertragscheck" tabindex="-1" data-track-section="aroundhome_contract">
		<div class="hu-aroundhome__inner">
			<div class="hu-aroundhome__section-head">
				<h2>Vier Fragen vor dem Vertrag</h2>
				<p>Haken Sie ab, was Ihnen schriftlich vorliegt. Es wird nichts gespeichert.</p>
			</div>

			<div class="hu-aroundhome__ledger" data-aroundhome-contract>
				<div class="hu-aroundhome__ledger-head">
					<strong data-contract-result aria-live="polite" aria-atomic="true">0 von <?php echo esc_html( (string) count( $contract_items ) ); ?> schriftlich geklärt</strong>
				</div>
				<fieldset>
					<legend class="screen-reader-text">Welche Punkte liegen Ihnen schriftlich vor?</legend>
					<ul class="hu-aroundhome__contract-list">
						<?php foreach ( $contract_items as $contract_item ) : ?>
							<?php $control_id = 'aroundhome-contract-' . $contract_item['key']; ?>
							<li>
								<input id="<?php echo esc_attr( $control_id ); ?>" type="checkbox" data-contract-check>
								<label for="<?php echo esc_attr( $control_id ); ?>">
									<span aria-hidden="true"></span>
									<strong><?php echo esc_html( $contract_item['title'] ); ?></strong>
									<small><?php echo esc_html( $contract_item['text'] ); ?></small>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
				</fieldset>
				<p class="hu-aroundhome__ledger-status" data-contract-detail role="status" aria-live="polite" aria-atomic="true" data-track-action="complete_aroundhome_contract" data-track-category="engagement" data-track-section="aroundhome_contract">Offene Punkte machen jede Rechnung zur Schätzung.</p>
			</div>
		</div>
	</section>

	<section class="hu-aroundhome__band hu-aroundhome__band--paper" id="faq" tabindex="-1" data-track-section="aroundhome_faq">
		<div class="hu-aroundhome__inner">
			<div class="hu-aroundhome__section-head">
				<h2>Häufige Fragen zu Aroundhome für Fachbetriebe</h2>
			</div>

			<div class="hu-aroundhome__faq-list">
				<?php foreach ( $aroundhome_faqs as $faq_item ) : ?>
					<details id="faq-<?php echo esc_attr( $faq_item['key'] ); ?>" data-track-action="toggle_aroundhome_faq" data-track-category="engagement" data-track-section="aroundhome_faq">
						<summary><h3><?php echo esc_html( $faq_item['question'] ); ?></h3></summary>
						<div class="hu-aroundhome__faq-answer"><p><?php echo esc_html( $faq_item['answer'] ); ?></p></div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="hu-aroundhome__inner hu-aroundhome__method-wrap" id="quellen" tabindex="-1">
			<div class="hu-aroundhome__method" data-track-section="aroundhome_methodology">
				<h2>Quellen und Stand</h2>
				<ul>
					<li id="quelle-aroundhome-partner" tabindex="-1"><a href="<?php echo esc_url( $aroundhome_partner ); ?>" rel="noopener noreferrer" target="_blank" data-track-action="source_aroundhome_partner_method" data-track-category="external_link" data-track-section="aroundhome_methodology">Aroundhome-Partnerseite</a> für Preis, Abrechnung und Verteilung. Abgerufen am <?php echo esc_html( $source_date ); ?>.</li>
					<li id="quelle-aroundhome-agb" tabindex="-1"><a href="<?php echo esc_url( $aroundhome_terms ); ?>" rel="noopener noreferrer" target="_blank" data-track-action="source_aroundhome_terms" data-track-category="external_link" data-track-section="aroundhome_methodology">AGB für Partnerunternehmen</a> für Verteilung, Vergütung und Kündigung. Ihr konkreter Vertrag kann abweichen.</li>
					<li>Der Zeitraum in der Antwort zu Erfahrungsberichten ist eine redaktionelle Empfehlung für die Auswertung eigener CRM-Daten.</li>
					<li>Rückrufziel, Preis und Umsetzungszeit beziehen sich auf das eigene <a href="<?php echo esc_url( home_url( '/solar-waermepumpen-leadgenerierung/#sofortkontakt' ) ); ?>">Sofortkontakt-Setup</a>. Die Referenzwerte zu Anfragekosten stammen aus der <a href="<?php echo esc_url( $case_url ); ?>">dokumentierten PV-Fallstudie</a>.</li>
					<li>Der Rechner nutzt Ihre eigenen Eingaben. Keine Rechtsberatung.</li>
				</ul>
			</div>
		</div>
	</section>

	<section class="hu-aroundhome__band hu-aroundhome__band--ink hu-aroundhome__final" data-track-section="aroundhome_final">
		<div class="hu-aroundhome__inner hu-aroundhome__final-grid">
			<div>
				<h2>Weniger zahlen pro Auftrag?</h2>
				<p>Ein eigener Anfrageweg senkte in einem PV-Betrieb die Kosten pro Anfrage von <?php echo esc_html( $case_cpl_before ); ?> auf <?php echo esc_html( $case_cpl_after ); ?>. <a href="<?php echo esc_url( $case_url ); ?>" data-track-action="aroundhome_open_case" data-track-category="proof" data-track-section="aroundhome_final">Fall ansehen</a> · <a href="<?php echo esc_url( $tco_url ); ?>" data-track-action="aroundhome_deeper_tco" data-track-category="internal_link" data-track-section="aroundhome_final">Portal vs. eigener Weg</a></p>
			</div>
			<div>
				<a class="hu-aroundhome__button hu-aroundhome__button--primary" href="<?php echo esc_url( $analysis_url ); ?>" data-track-action="cta_aroundhome_final_marktcheck" data-track-category="lead_gen" data-track-section="aroundhome_final">Marktcheck starten</a>
				<p class="hu-aroundhome__byline">Anbieterunabhängige Einordnung von <?php echo esc_html( get_the_author() ); ?>, der selbst eigene Anfragesysteme anbietet · Stand <?php echo esc_html( $source_date ); ?></p>
			</div>
		</div>
	</section>
</article>
