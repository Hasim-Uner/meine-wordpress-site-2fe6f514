<?php
/**
 * Template Name: Meta-Ads-Betreuung für PV-Betriebe
 * Description: Laufende Facebook- und Instagram-Kampagnen für Photovoltaikbetriebe, persönlich betreut.
 *
 * Fragenkette: Wer betreut? → Wie sieht die Arbeit aus (Monatsbericht)? →
 * Wer macht was? → Was ist belegt? → Was muss vor einer Übergabe klar sein?
 * → Gespräch. Jeder Abschnitt beantwortet genau eine dieser Fragen.
 *
 * Zahlen kommen aus inc/canon/e3-proof-canon.php, Kontaktwege und Antwortzeit
 * aus inc/canon/messaging-canon.php, Übergabeprotokoll und Datenherkunft aus
 * inc/meta-ads-solar.php. Die Seite führt nicht zum Solar-Marktcheck, sondern
 * in den Kontaktfokus meta_ads_betreuung.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url     = hu_meta_ads_solar_contact_url();
$page_url        = hu_get_commercial_route( 'meta_ads_solar' );
$about_url       = hu_get_commercial_route( 'about' );
$response_window = hu_response_promise( 'window' );
$mailto          = hu_get_contact_mailto();
$phone_display   = hu_get_contact_phone( 'display' );
$phone_link      = hu_get_contact_phone( 'link' );

$e3_canon       = hu_e3_canon();
$case_url       = $e3_canon['url'];
$case_label     = $e3_canon['case_label'] ?? HU_E3_CASE_LABEL;
$case_label_acc = $e3_canon['case_label_accusative'] ?? HU_E3_CASE_LABEL_ACCUSATIVE;
$lead_count     = hu_e3_metric( 'lead_count' );
$timeframe      = hu_e3_metric( 'timeframe', 'display_dative' );
$cpl_before     = hu_e3_metric( 'cpl_before' );
$cpl_after      = hu_e3_metric( 'cpl_after' );
$sales_conv     = hu_e3_metric( 'sales_conversion' );
$sales_label    = hu_e3_metric( 'sales_conversion', 'label' );
$cpl_reached    = $e3_canon['cpl_reached_month'] ?? 3;
$comparison     = $e3_canon['timeline']['comparison'] ?? '';

$handover_items = hu_meta_ads_solar_handover_items();
$data_notes     = hu_meta_ads_solar_data_notes();
$asset_base     = get_stylesheet_directory_uri() . '/assets/img/';

get_header();
?>
<div id="primary" class="doku mas" data-track-page="meta_ads_solar">

	<header class="kopfteil mas-kopf" data-track-section="meta_solar_hero">
		<div class="blatt">
			<nav class="mas-pfad" aria-label="Brotkrumennavigation">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-track-action="breadcrumb_home" data-track-category="navigation" data-track-section="breadcrumb">Start</a></li>
					<li aria-current="page">Meta-Ads-Betreuung für PV-Betriebe</li>
				</ol>
			</nav>

			<div class="mas-kopf__raster">
				<div class="mas-kopf__text">
					<p class="gegenstand">Facebook &amp; Instagram für Photovoltaikbetriebe</p>
					<h1>Ich übernehme Ihre laufenden <span class="mas-ganz">Meta-Kampagnen.</span></h1>
					<p class="aufriss">Sie sprechen direkt mit mir, Haşim Üner. Ich betreue Ihre Anzeigen und prüfe mit Ihrem Vertrieb, welche Anfragen zu Beratungsterminen und Angeboten führen.</p>

					<div class="ausgang">
						<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_meta_solar_hero_request" data-track-category="lead_gen" data-track-section="meta_solar_hero">Betreuung besprechen <span class="pf" aria-hidden="true">→</span></a>
						<a class="textlink" href="#bericht" data-track-action="meta_solar_hero_to_report" data-track-category="navigation" data-track-section="meta_solar_hero">So sieht mein Bericht aus <span aria-hidden="true">↓</span></a>
					</div>
					<p class="mas-mailweg">Sie haben eine E-Mail von mir bekommen? Dann antworten Sie einfach darauf.</p>
				</div>

				<figure class="mas-person">
					<img
						src="<?php echo esc_url( $asset_base . 'hasim-freelancer-portrait-480x600.webp' ); ?>"
						srcset="<?php echo esc_url( $asset_base . 'hasim-freelancer-portrait-480x600.webp' ); ?> 480w, <?php echo esc_url( $asset_base . 'hasim-freelancer-portrait-800x1000.webp' ); ?> 800w"
						sizes="(max-width: 760px) 9rem, 18rem"
						width="480"
						height="600"
						alt="Haşim Üner"
						fetchpriority="high"
						decoding="async"
					>
					<figcaption><b>Haşim Üner</b> Betreut Kampagnen und Tracking, kommt aus dem Vertrieb. Pattensen bei Hannover.</figcaption>
				</figure>
			</div>

			<p class="mas-beleg">
				<span class="mono">Referenz</span>
				<span><?php echo esc_html( sprintf( '%1$s Anfragen insgesamt in %2$s für einen %3$s in DACH, mit Kampagnen, Landingpages, Tracking und CRM-Übergabe.', $lead_count, $timeframe, $case_label_acc ) ); ?></span>
				<a class="textlink" href="<?php echo esc_url( $case_url ); ?>" data-track-action="meta_solar_hero_case" data-track-category="proof" data-track-section="meta_solar_hero">PV-Fallstudie ansehen</a>
			</p>

			<div class="meta" aria-label="Betreuung im Überblick">
				<dl>
					<div><dt>Kanäle</dt><dd>Facebook und Instagram, im Werbekonto Ihres Betriebs</dd></div>
					<div><dt>Für</dt><dd>PV-Betriebe mit eigenem Vertrieb und laufenden Anzeigen</dd></div>
					<div><dt>Ansprechpartner</dt><dd>Haşim Üner, ohne Weitergabe an ein Team</dd></div>
					<div><dt>Einsatz</dt><dd>Remote in DACH, Termine bei Ihnen vor Ort nach Absprache</dd></div>
				</dl>
			</div>
		</div>
	</header>

	<section id="bericht" class="mas-arbeitsprobe" aria-labelledby="bericht-titel" data-track-section="meta_solar_report">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">01</span><span class="titel">Arbeitsprobe</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Beispiel für die Zusammenarbeit</p>
				<h2 class="kopf" id="bericht-titel">Was würde ich mit Ihrem Werbebudget als Nächstes tun?</h2>
				<p class="vorspann">Das steht in meinem Monatsbericht: eine Frage aus Ihrem Werbekonto, die Prüfung mit Ihrem Vertrieb und die Änderung, die daraus folgt. Das Beispiel zeigt den Aufbau einer solchen Entscheidung, keine Zahlen aus einem echten Werbekonto.</p>
			</div>

			<div class="voll">
				<article class="mas-bericht" aria-labelledby="bericht-leitfrage">
					<header class="mas-bericht__kopf">
						<span class="mono">Monatsbericht · Beispiel</span>
						<span class="mono">Entscheidung 1 von 3</span>
					</header>

					<div class="mas-bericht__leitfrage">
						<span class="mono stempelfarbe">Leitfrage</span>
						<p id="bericht-leitfrage">Mehr Anfragen, aber zu wenige im Montagegebiet?</p>
					</div>

					<ol class="mas-strang" aria-label="Woraus die Entscheidung entsteht">
						<li><span class="mono">Motiv</span><b>Aus welcher Anzeige kommt die Anfrage?</b></li>
						<li><span class="mono">Vertrieb</span><b>Liegt sie im Gebiet, gab es einen Termin?</b></li>
						<li><span class="mono">Entscheidung</span><b>Was ändert sich im Konto?</b></li>
					</ol>

					<div class="mas-bericht__koerper">
						<dl class="mas-befund">
							<div>
								<dt>Was ich prüfe</dt>
								<dd>Ich gleiche die Postleitzahlen der eingegangenen Anfragen mit Ihrem Einsatzgebiet ab und prüfe, aus welchen Anzeigen die unpassenden Anfragen kommen.</dd>
							</div>
							<div>
								<dt>Was ich ändern würde</dt>
								<dd>Häuft sich das Muster bei einem Motiv, teste ich eine Variante, die das Einsatzgebiet schon im Bild nennt. Das Budget halte ich bis zur Auswertung.</dd>
							</div>
							<div>
								<dt>Was ich von Ihrem Vertrieb brauche</dt>
								<dd>Eine kurze Rückmeldung, welche Anfragen ins Gebiet passen und welche zu einem Beratungstermin geführt haben.</dd>
							</div>
							<div class="mas-befund__massstab">
								<dt>Woran wir die Variante beurteilen</dt>
								<dd><mark>Wie viel Werbebudget kostet ein vereinbarter Beratungstermin im Einsatzgebiet?</mark> Dafür müssen Termine eindeutig einer Kampagne zugeordnet sein. Fehlt diese Zuordnung, benenne ich die Lücke.</dd>
							</div>
						</dl>

						<aside class="mas-entscheid" aria-label="Entscheidung">
							<span class="mono stempelfarbe">Entscheidung</span>
							<p><b>Budget halten.</b> Eine Motivvariante mit Einsatzgebiet im Bild testen.</p>
							<p class="mas-entscheid__fuss">Bewertet wird nach Terminen im Gebiet, nicht nach Anfragen.</p>
						</aside>
					</div>
				</article>

				<div class="mas-weitere">
					<h3 class="mono">Zwei weitere Entscheidungen aus demselben Bericht</h3>
					<ol>
						<li>
							<p class="mas-weitere__sieht"><span class="mono">Beobachtung</span>Die Anfragen werden günstiger, die Beratungstermine nicht mehr.</p>
							<p class="mas-weitere__tut"><span class="mono stempelfarbe">Entscheidung</span>Ich kläre mit Ihrem Vertrieb, was diesen Anfragen fehlt, bevor das Budget steigt.</p>
						</li>
						<li>
							<p class="mas-weitere__sieht"><span class="mono">Beobachtung</span>Aus einer Kampagne werden deutlich mehr Anfragen zu Aufträgen als aus den anderen.</p>
							<p class="mas-weitere__tut"><span class="mono stempelfarbe">Entscheidung</span>Bevor sie mehr Budget bekommt, rechnen wir zusammen nach, ob sich der zusätzliche Auftrag nach Werbekosten noch lohnt.</p>
						</li>
					</ol>
				</div>

				<details class="mas-technik">
					<summary data-track-action="meta_solar_report_data" data-track-category="navigation" data-track-section="meta_solar_report">Woher die Zahlen im Bericht kommen</summary>
					<dl>
						<?php foreach ( $data_notes as $note ) : ?>
							<div>
								<dt><?php echo esc_html( $note['label'] ); ?></dt>
								<dd><?php echo esc_html( $note['text'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</details>
			</div>
		</div>
	</section>

	<section id="zusammenarbeit" aria-labelledby="zusammenarbeit-titel" data-track-section="meta_solar_work">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">02</span><span class="titel">Zusammenarbeit</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Wer was macht</p>
				<h2 class="kopf" id="zusammenarbeit-titel">Ich steuere die Kampagnen. Sie behalten die Freigaben.</h2>
				<p class="vorspann">Sie haben eine feste Person für Ihre Meta-Anzeigen: Ich arbeite selbst in Ihrem Werbekonto. Budget, neue Motive und das Einsatzgebiet geben Sie frei. Was Ihr Vertrieb über die Anfragen weiß, prüfe ich vor jeder Änderung.</p>

				<div class="mas-rollen">
					<div class="mas-rolle">
						<h3 class="mono">Ich übernehme</h3>
						<ul>
							<li>Kampagnen, Zielgruppen und Budgetverteilung im Werbeanzeigenmanager</li>
							<li>Anzeigentexte und die Auswahl passender Bilder aus Ihrem Material</li>
							<li>Tracking mit Pixel und Conversions API bis zur Anfrage in Ihrem CRM</li>
							<li>Den Monatsbericht mit Entscheidungen und Rückfragen an Ihren Vertrieb</li>
						</ul>
					</div>
					<div class="mas-rolle">
						<h3 class="mono">Sie geben frei</h3>
						<ul>
							<li>Monatsbudget und jede Erhöhung</li>
							<li>Neue Motive und Texte, bevor sie laufen</li>
							<li>Einsatzgebiet und die Produkte, die beworben werden</li>
						</ul>
					</div>
					<div class="mas-rolle">
						<h3 class="mono">Von Ihnen kommt</h3>
						<ul>
							<li>Fotos von Baustellen und fertigen Anlagen, gern direkt vom Handy</li>
							<li>Projektinfos wie Produkte, Aktionen und freie Montagekapazität</li>
							<li>Die Rückmeldung Ihres Vertriebs zu den Anfragen, in einem Rhythmus, den wir vor dem Start festlegen</li>
						</ul>
					</div>
				</div>

				<div class="protokoll posten mas-grenzen" aria-label="Abgrenzung">
					<div class="z"><span>Erreichbarkeit</span><b>Wann ich erreichbar bin und wie schnell ich auf Rückfragen antworte, halten wir vor dem Start schriftlich fest.</b></div>
					<div class="z"><span>Google Ads</span><b>Auf Wunsch als zweiter Kanal. Meta und Google Ads zusammen kosten <?php echo esc_html( hu_campaign_prices()['care_two'] ); ?> netto im Monat.</b></div>
					<div class="z"><span>Nicht enthalten</span><b>Organische Beiträge, Antworten auf Kommentare und Nachrichten (Community-Management) und Videoproduktion.</b></div>
				</div>
			</div>
			<aside class="marg">
				<p class="note"><span class="label">Erfahrung</span><b>Performance-Marketing, technisches Tracking und lange Jahre im Vertrieb.</b> Deshalb frage ich zuerst, ob eine Anfrage einen Termin wert war. <a class="satzlink" href="<?php echo esc_url( $about_url ); ?>" data-track-action="meta_solar_work_about" data-track-category="navigation" data-track-section="meta_solar_work">Mein Werdegang</a></p>
				<p class="note"><span class="label">Konten</span>Werbekonto, Seite und Daten bleiben bei Ihrem Betrieb. Meinen Zugriff können Sie jederzeit entziehen.</p>
				<p class="note"><span class="label">Standort</span>Pattensen bei Hannover. Remote in Deutschland, Österreich und der Schweiz, Termine bei Ihnen vor Ort nach Absprache.</p>
			</aside>
		</div>
	</section>

	<section id="fall" aria-labelledby="fall-titel" data-track-section="meta_solar_case">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">03</span><span class="titel">Referenzfall</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Dokumentierter Fall</p>
				<h2 class="kopf" id="fall-titel">Was ich für einen <span class="mas-ganz">PV-Betrieb</span> aufgebaut habe.</h2>
				<p class="vorspann"><?php echo esc_html( sprintf( 'Für einen %1$s in DACH habe ich Kampagnen, Landingpages, Tracking und die Übergabe ans CRM aufgebaut. Das war ein Neuaufbau, keine Übernahme eines laufenden Werbekontos. Er zeigt, wie ich Anzeigen und Anfrageweg mit dem Vertrieb verbinde.', $case_label_acc ) ); ?></p>

				<dl class="mas-zahlen">
					<div>
						<dt class="zahl"><?php echo esc_html( $lead_count ); ?></dt>
						<dd><?php echo esc_html( sprintf( 'Anfragen insgesamt in %s, vor allem aus Meta Ads, organischer Google-Suche und Google Ads.', $timeframe ) ); ?></dd>
					</div>
					<div>
						<dt class="zahl"><?php echo esc_html( $cpl_before ); ?></dt>
						<dd>Einkaufspreis pro Anfrage beim Portal, bevor die eigene Kampagne lief.</dd>
					</div>
					<div>
						<dt class="zahl"><?php echo esc_html( $cpl_after ); ?></dt>
						<dd><?php echo esc_html( sprintf( 'Werbekosten pro Anfrage in der eigenen Kampagne, erreicht ab Projektmonat %d.', (int) $cpl_reached ) ); ?></dd>
					</div>
					<div>
						<dt class="zahl"><?php echo esc_html( $sales_conv ); ?></dt>
						<dd><?php echo esc_html( $sales_label ); ?>. Daran hatte der Vertrieb einen wesentlichen Anteil.</dd>
					</div>
				</dl>
				<?php if ( '' !== $comparison ) : ?>
					<p class="mas-zahlen__hinweis"><?php echo esc_html( $comparison ); ?></p>
				<?php endif; ?>

				<div class="protokoll posten" aria-label="Eigener Beitrag">
					<div class="z"><span>Kampagnen</span><b>Aufbau und laufende Optimierung, qualifizierte Anfragen gingen als Signal zurück an die Werbekonten</b></div>
					<div class="z"><span>Landingpages</span><b>Eigene Seiten und Formulare, die nach Produkt vorqualifizieren</b></div>
					<div class="z"><span>Tracking</span><b>Messung bis zur Anfrage, inklusive Server-Side-Tracking</b></div>
					<div class="z"><span>Übergabe ans CRM</span><b>Anfragen mit Produktinteresse und Herkunft direkt beim Vertrieb</b></div>
				</div>

				<div class="ausgang">
					<a class="textlink" href="<?php echo esc_url( $case_url ); ?>" data-track-action="meta_solar_case_link" data-track-category="proof" data-track-section="meta_solar_case">Fallstudie mit Herleitung ansehen</a>
				</div>
			</div>
			<aside class="marg">
				<p class="note"><span class="label">Einordnung</span>Ob sich das auf Ihren Betrieb überträgt, hängt an Region, Angebot und Wettbewerb. Die Fallstudie zeigt die Herleitung jeder Zahl.</p>
			</aside>
		</div>
	</section>

	<section id="uebergabe" class="mas-uebergabe" aria-labelledby="uebergabe-titel" data-track-section="meta_solar_handover">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">04</span><span class="titel">Übergabe</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Übergabeprotokoll zum Ausdrucken</p>
				<h2 class="kopf" id="uebergabe-titel">Was muss vor dem letzten Tag Ihrer Agentur geklärt sein?</h2>
				<p class="vorspann">Sechs Fragen, die vor einem Wechsel der Betreuung beantwortet sein sollten. Haken Sie ab, was geklärt ist, und drucken Sie die Liste für das Gespräch aus. Gespeichert oder gesendet wird dabei nichts.</p>

				<div class="mas-protokoll" data-mas-protokoll>
					<p class="mas-nur-druck mas-protokoll__druckkopf"><strong>Was muss vor dem letzten Tag Ihrer Agentur geklärt sein?</strong><span><?php echo esc_html( 'Übergabeprotokoll Meta-Werbekonto · ' . preg_replace( '#^https?://#', '', untrailingslashit( $page_url ) ) ); ?></span></p>
					<p class="mas-legende" aria-label="Was die Markierungen bedeuten">
						<span><b>Eigentum</b> Wem es gehört</span>
						<span><b>Zugriff</b> Wer darin arbeiten kann</span>
						<span><b>Nutzungsrechte</b> Wer es verwenden darf</span>
					</p>

					<fieldset>
						<legend class="nur-vorlesen">Übergabeprotokoll: sechs Fragen zum Abhaken</legend>
						<ol class="mas-fragen">
							<?php foreach ( $handover_items as $index => $item ) : ?>
								<?php $field_id = 'uebergabe-' . $item['id']; ?>
								<li>
									<input type="checkbox" id="<?php echo esc_attr( $field_id ); ?>" aria-describedby="<?php echo esc_attr( $field_id . '-hinweis' ); ?>">
									<label for="<?php echo esc_attr( $field_id ); ?>"><span class="mas-fragen__nr zahl" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><?php echo esc_html( $item['question'] ); ?></label>
									<p class="mas-fragen__hinweis" id="<?php echo esc_attr( $field_id . '-hinweis' ); ?>"><?php echo esc_html( $item['hint'] ); ?> <span class="mas-fragen__tags"><?php echo esc_html( implode( ' · ', $item['tags'] ) ); ?></span></p>
								</li>
							<?php endforeach; ?>
						</ol>
					</fieldset>

					<div class="mas-protokoll__fuss" data-mas-fuss hidden>
						<p class="mono" data-mas-stand aria-live="polite"></p>
						<button type="button" class="tun still" data-mas-drucken data-track-action="meta_solar_handover_print" data-track-category="navigation" data-track-section="meta_solar_handover">Protokoll drucken</button>
					</div>
				</div>

				<h3 class="mas-schritte__titel">So fange ich an</h3>
				<ol class="mas-schritte">
					<li><b>Bestand und Zuständigkeiten dokumentieren.</b> Ich sehe mir Konten, Kampagnen und Zugänge an und schreibe auf, wer wofür zuständig ist.</li>
					<li><b>Anfrageweg prüfen.</b> Eine Testanfrage läuft von der Anzeige bis zu Ihrem Vertrieb. Was unterwegs fehlt, steht im Protokoll.</li>
					<li><b>Erste Änderung vereinbaren.</b> Wir legen fest, was sich zuerst ändert und woran wir es messen.</li>
				</ol>

				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_meta_solar_handover_request" data-track-category="lead_gen" data-track-section="meta_solar_handover">Betreuung besprechen <span class="pf" aria-hidden="true">→</span></a>
				</div>
			</div>
			<aside class="marg">
				<p class="note"><span class="label">Übertragbar?</span>Was sich übertragen lässt, hängt davon ab, wie Konten und Verträge angelegt sind. Das klären wir im Bestand, bevor sich etwas ändert.</p>
			</aside>
		</div>
	</section>

	<section class="abschluss" id="gespraech" aria-labelledby="gespraech-titel" data-track-section="meta_solar_close">
		<div class="blatt reihe"><div class="ganz"><div class="tafel"><div class="reihe">
			<div class="haupt">
				<p class="mono stempelfarbe">Nächster Schritt</p>
				<h2 id="gespraech-titel">Sprechen wir über Ihre laufenden Kampagnen.</h2>
				<p class="aufriss">Schreiben Sie kurz, welche Kampagnen laufen, wo Sie montieren und wie Anfragen heute bei Ihrem Vertrieb ankommen. <?php echo esc_html( sprintf( 'Ich antworte persönlich %s.', $response_window ) ); ?></p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_meta_solar_close_request" data-track-category="lead_gen" data-track-section="meta_solar_close">Betreuung besprechen <span class="pf" aria-hidden="true">→</span></a>
					<a class="textlink" href="<?php echo esc_url( $mailto ); ?>" data-track-action="meta_solar_close_mail" data-track-category="lead_gen" data-track-section="meta_solar_close">Lieber per E-Mail</a>
				</div>
			</div>
			<aside class="marg">
				<p class="note"><span class="label">Preis</span>Die Betreuung kostet <?php echo esc_html( hu_campaign_prices()['care_one'] ); ?> netto im Monat und ist monatlich kündbar. Baue ich Ihre Kampagnen neu auf, kommen einmalig <?php echo esc_html( hu_campaign_prices()['setup'] ); ?> dazu. Das Werbebudget zahlen Sie direkt an Meta.</p>
				<p class="note"><span class="label">Telefon</span><a class="satzlink" href="<?php echo esc_url( $phone_link ); ?>" data-track-action="meta_solar_close_phone" data-track-category="lead_gen" data-track-section="meta_solar_close"><?php echo esc_html( $phone_display ); ?></a></p>
			</aside>
		</div></div></div></div>
	</section>

</div>
<?php
get_footer();
