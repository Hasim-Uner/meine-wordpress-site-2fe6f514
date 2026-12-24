<?php
/**
 * Template Name: Cornerstone - SEO & Sichtbarkeit
 * Description: Long-form cornerstone article for SEO pillar pages.
 * Template Post Type: post, page
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$seo_url          = hu_get_commercial_route( 'technical_seo' );
$cornerstone_seo  = hu_get_seo_cornerstone_identity();
$tracking_url     = function_exists( 'nexus_get_primary_public_url' ) ? nexus_get_primary_public_url( 'tracking', home_url( '/ga4-tracking-setup/' ) ) : home_url( '/ga4-tracking-setup/' );
$tracking_b2b_url  = hu_get_commercial_route( 'tracking_b2b' );
$landingpage_url   = hu_get_commercial_route( 'landingpage' );
$cro_url           = hu_get_commercial_route( 'conversion' );
$seo_category_url = function_exists( 'nexus_get_primary_public_url' ) ? nexus_get_primary_public_url( 'seo_category', home_url( '/category/seo/' ) ) : home_url( '/category/seo/' );
// Fachartikel und Leistungsseite behalten getrennte Rollen. Konkrete
// Projektanfragen tragen den bestehenden SEO-Fokus bis ins CRM.
$project_url      = hu_get_contact_intake_url( 'project', 'seo' );
$project_cta_label = 'SEO-Projekt anfragen';
$seo_price         = hu_seo_finding_price( true );
$seo_cost_answer   = sprintf(
	'Der schriftliche SEO-Befund für eine bestehende WordPress-Website liegt bei %s und prüft Indexierung, Vorlagen, Ladezeit sowie betroffene URLs. Daraus abgeleitete Korrekturen werden nach Befund mit festem Umfang, Preis und Abnahmekriterien separat vereinbart.',
	$seo_price
);
$faq_items = [
	'Was kostet ein technisches SEO-Audit für WordPress?' => $seo_cost_answer,
	'Verbessern gute Core Web Vitals automatisch Rankings und Google-Ads-Klickpreise?' => 'Nein, es gibt weder eine Rankinggarantie noch eine direkte Formel zwischen Core Web Vitals und Klickpreisen. Gute Lade- und Stabilitätswerte verhindern jedoch technische Absprünge auf mobilen Zielseiten und unterstützen eine saubere Nutzererfahrung, auf der Inhalt, Relevanz und Conversion-Führung aufbauen.',
	'Worin unterscheidet sich ein B2B-Audit von einem automatischen Tool-Report?' => 'Ein Tool-Report listet viele theoretische Hinweise unabhängig von ihrer geschäftlichen Bedeutung. Ein belastbares B2B-Audit prüft gezielt die umsatznahen Einstiegsseiten, deren Template-Logik, Indexierung, mobile Nutzbarkeit und die komplette Messkette bis zur Formularübergabe und ordnet jeden Punkt nach tatsächlicher Auswirkung.',
	'Wie schnell zeigen technische SEO-Korrekturen Wirkung?' => 'Behobene Tracking-, Formular- und Statuscode-Fehler sind unmittelbar nach der Abnahme im Live-Betrieb messbar. Änderungen an Indexierung, internen Signalen und Vorlagen brauchen je nach Crawl-Frequenz und Wettbewerb mehrere Wochen bis Monate, bis Suchmaschinen sie stabil neu bewerten.',
	'Wann lohnt sich technisches SEO im Vergleich zur Conversion-Optimierung?' => 'Technisches SEO hat Vorrang, wenn wichtige Seiten nicht sauber indexiert werden, Weiterleitungen brechen, Vorlagen Duplikate erzeugen oder das Tracking falsche Zahlen meldet. Kommen bereits passende Besucher auf die richtige Seite und brechen erst dort ab, setzt die Conversion-Optimierung der Anfragestrecke direkt an.',
];

get_header();
// Einzelbeitraege betreten denselben Lesekopf wie der gemeinsame Reader.
// Bei Pages hat inc/header.php den Kopf bereits ausgegeben.
if ( is_singular( 'post' ) ) {
	get_template_part( 'template-parts/blog-header' );
}
?>

<div class="nexus-reading-progress" aria-hidden="true"></div>

<div class="site-main nexus-single-container nexus-single-container--with-blog-header nexus-single-container--editorial hu-hp seo-cornerstone">

	<?php while ( have_posts() ) : the_post(); ?>

		<header class="nexus-article-hero nexus-article-hero--editorial" data-track-section="article_hero" aria-labelledby="nexus-article-title">

			<div class="nexus-hero-content">

				<div class="nexus-meta-top">
					<span class="nexus-date"><?php echo esc_html( get_the_date( 'd. M Y' ) ); ?></span>
				</div>

				<h1 id="nexus-article-title" class="nexus-title"><?php echo esc_html( $cornerstone_seo['headline'] ); ?></h1>

				<p class="nexus-subtitle">
					Wie Indexierung, WordPress-Vorlagen, Core Web Vitals und Conversion-Tracking zusammenspielen und in welcher Reihenfolge ein technisches SEO-Audit vorgeht.
				</p>

				<div class="seo-cornerstone__meta">
					<span>Zielgruppe: B2B-Unternehmen &amp; Entscheider</span>
					<span class="seo-cornerstone__meta-sep">|</span>
					<span>Technisches SEO, WordPress &amp; Tracking</span>
				</div>

				<div class="nexus-hero-footer">
					<div class="nexus-author-row">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
						<div class="nexus-author-info">
							<span class="by"><?php esc_html_e( 'Geschrieben von', 'blocksy-child' ); ?></span>
							<span class="name"><?php the_author(); ?></span>
						</div>
					</div>

				</div>

			</div>
		</header>

		<figure class="nexus-article-cover" data-track-section="article_cover">
			<div class="nexus-hero-image">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php
					the_post_thumbnail(
						'full',
						[
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
							'sizes'         => '(max-width: 720px) calc(100vw - 2.2rem), (max-width: 1156px) calc(100vw - 3.5rem), 1100px',
						]
					);
					?>
				<?php else : ?>
					<div class="seo-cornerstone__hero-placeholder" aria-hidden="true"></div>
				<?php endif; ?>
			</div>

		</figure>

		<div class="nexus-post-layout">
			<aside class="nexus-sidebar nexus-reader-toc" aria-label="Inhaltsverzeichnis">
				<div class="sticky-toc nexus-reader-toc__shell">
					<h2>Inhalt</h2>
					<ul id="toc-list" data-toc-static>
						<li><a class="toc-link" href="#problem">Ausgangslage</a></li>
						<li><a class="toc-link" href="#pruefbereiche">Sechs Prüfbereiche</a></li>
						<li><a class="toc-link" href="#cwv-ads">Core Web Vitals &amp; Ads</a></li>
						<li><a class="toc-link" href="#seo-tracking">Messung &amp; Zielseiten</a></li>
						<li><a class="toc-link" href="#praxisfall">Praxisfall</a></li>
						<li><a class="toc-link" href="#reihenfolge">Umsetzungsreihenfolge</a></li>
						<li><a class="toc-link" href="#musterbefund">Musterbefund</a></li>
						<li><a class="toc-link" href="#checkliste">Checkliste</a></li>
						<li><a class="toc-link" href="#fazit">Fazit</a></li>
						<li><a class="toc-link" href="#faq">Häufige Fragen</a></li>
					</ul>
				</div>
			</aside>

			<article class="nexus-article-content seo-cornerstone__content" id="article-content" data-track-section="article_content">

				<h2 id="problem">Warum technisches SEO im B2B vor Content und Anzeigen steht</h2>
				<p>Viele B2B-Websites veröffentlichen neue Leistungsseiten und erhöhen Werbebudgets, während Indexierung, Templates und Formularmessung aus mehreren Umbauten stammen. Das Ergebnis ist technisch erklärbar: Wichtige Angebotsseiten stehen wegen falscher Canonical-Signale oder interner Konflikte hinter unwichtigen Archiven, mobile Zielseiten verzögern den Aufbau des Anfrageformulars und erfolgreiche Absendungen werden im Tracking doppelt oder gar nicht erfasst.</p>
				<p>Technisches SEO im B2B ist deshalb keine redaktionelle Nachpflege, sondern die technische Grundlage dafür, dass Suchmaschinen die richtigen Seiten finden, Besucher ohne Reibung anfragen können und jede Auswertung verlässliche Zahlen liefert. Wer konkrete Umsetzungsfehler an einer bestehenden Installation sucht, findet den abgegrenzten Prüfumfang unter <a href="<?php echo esc_url( $seo_url ); ?>">Technisches SEO für WordPress</a>.</p>

				<h2 id="pruefbereiche">Was ein technisches SEO-Audit im B2B wirklich prüfen muss</h2>
				<p>Ein brauchbares B2B-Audit liefert keine exportierte Fehlerliste mit pauschal gewichteten Warnungen aus einem Crawler-Tool. Es prüft sechs Ebenen, die direkt darüber entscheiden, ob kaufnahe Seiten indexiert werden und Anfragen auslösen:</p>
				<ul>
					<li><strong>Crawlability und Indexsteuerung:</strong> <?php echo nexus_glossary_link( 'indexierung', 'Indexierung' ); ?>, <code>robots.txt</code>, XML-Sitemaps, <?php echo nexus_glossary_link( 'canonical-url', 'Canonical-Tags' ); ?>, Weiterleitungsketten und klare Abgrenzung zwischen gewollten Angebotsseiten und internen Archiv- oder Testpfaden.</li>
					<li><strong>Vorlagen und Überschriften-Hierarchie:</strong> Eindeutige H1 je URL, konsistente semantische Auszeichnung in WordPress-Templates, fehlende Duplikate bei paginierten Archiven oder Parameter-URLs und fehlerfreie strukturierte Daten.</li>
					<li><strong>Ladezeit und Core Web Vitals auf Geldseiten:</strong> Server-Antwortzeit (<?php echo nexus_glossary_link( 'ttfb', 'TTFB' ); ?>), blockierende Skripte, Bildgrößen und Layout-Stabilität gezielt auf Einstiegs-, Leistungs- und Formularseiten statt auf globalen Durchschnittswerten.</li>
					<li><strong>Suchintention und interne Verlinkung:</strong> Führt jede kaufnahe Suchanfrage genau auf eine zuständige Leistungsseite oder konkurrieren mehrere Blogbeiträge und alte Unterseiten um denselben Begriff?</li>
					<li><strong>Conversion-Tracking und Consent-Verhalten:</strong> Löst das Mess-Event ausschließlich bei erfolgreicher Formularübermittlung aus, respektiert es den <?php echo nexus_glossary_link( 'consent-mode', 'Consent Mode' ); ?> ohne Tag-Auslösung vor Einwilligung und verhindert es Mehrfachzählungen beim Neuladen der Dankeseite?</li>
					<li><strong>Formular- und CRM-Übergabe:</strong> Kommen Einstiegsseite, <?php echo nexus_glossary_link( 'utm-parameter', 'UTM-Parameter' ); ?> und Qualifizierungsfelder fehlerfrei im Zielpostfach oder im <?php echo nexus_glossary_link( 'crm', 'CRM' ); ?> an?</li>
				</ul>

				<div class="seo-cornerstone__inline-cta">
					<p>Sie möchten wissen, welche technischen Blocker Ihre WordPress-Website heute bremsen?</p>
					<a class="nexus-btn seo-cornerstone__button" href="<?php echo esc_url( $project_url ); ?>" data-track-action="cta_inline_cornerstone_project" data-track-category="lead_gen">
						<?php echo esc_html( $project_cta_label ); ?>
					</a>
				</div>

				<h2 id="cwv-ads">Core Web Vitals, Feld- und Labordaten und Google Ads sauber trennen</h2>
				<p>Rund um Ladezeit und Anzeigenkosten kursieren viele vereinfachte Kausalketten. Technisch sauber eingeordnet greifen drei getrennte Mechanismen:</p>
				<ul>
					<li><strong><?php echo nexus_glossary_link( 'lcp', 'LCP' ); ?> (Largest Contentful Paint):</strong> Misst, wann das größte sichtbare Inhaltselement im ersten Bildschirmbereich vollständig gerendert ist.</li>
					<li><strong><?php echo nexus_glossary_link( 'inp', 'INP' ); ?> (Interaction to Next Paint):</strong> Zeigt, wie verzögerungsfrei Menüs, Akkordeons oder Formularschritte auf Eingaben reagieren.</li>
					<li><strong><?php echo nexus_glossary_link( 'cls', 'CLS' ); ?> (Cumulative Layout Shift):</strong> Bewertet unerwartete Layoutsprünge durch spät nachgeladene Schriften, Banner oder Bilder.</li>
				</ul>
				<p>Wichtig ist die strikte Unterscheidung der Datenquellen: Werkzeuge wie Lighthouse oder PageSpeed-Einzeltests liefern <strong>Labordaten</strong> unter simulierten Bedingungen, während der Chrome User Experience Report (CrUX) echte <strong>Felddaten</strong> realer Besucher abbildet. Stabile Core Web Vitals sind Teil einer sauberen Nutzererfahrung, aber weder eine Rankinggarantie noch ein direkter Hebel, über den sich niedrigere Klickpreise in Google Ads rechnerisch versprechen ließen.</p>
				<p>Für bezahlte Kampagnen zählt das Zusammenspiel auf der konkreten Zielseite: schnelle Auslieferung auf Mobilgeräten, unmittelbare inhaltliche Klarheit passend zur Anzeige und ein Formular ohne unnötige Skript-Last. Wenn eine Kampagne eine eigene fokussierte Zielseite braucht, finden Sie den abgegrenzten Aufbau unter <a href="<?php echo esc_url( $landingpage_url ); ?>">Landingpage mit Text und Formular</a>.</p>

				<h2 id="seo-tracking">Warum technisches SEO ohne sauberes Tracking blind bleibt</h2>
				<p>Technische Bereinigungen und Seitenumbauten zeigen ihren wirtschaftlichen Effekt erst dann, wenn organische Einstiegsseiten eindeutig mit echten Anfragen verbunden sind. Zählt ein Tracking-Setup lediglich Seitenaufrufe oder reagiert bereits auf Klicks auf den Sende-Button statt auf die serverseitige Bestätigung, meldet die Auswertung Scheinerfolge.</p>
				<p>Umgekehrt sorgt ein sauber geprüfter Messaufbau dafür, dass Sie Suchintention, Einstiegs-URL und Anfragequalität zusammen auswerten können. Die technische Basis dafür bildet ein <a href="<?php echo esc_url( $tracking_url ); ?>">Conversion-Tracking mit GA4, Google Tag Manager und Abnahmeprotokoll</a>; bei stark eingeschränkter Browser-Messung oder komplexen CRM-Rückführungen ergänzt durch <a href="<?php echo esc_url( $tracking_b2b_url ); ?>">Server-Side Tracking</a>. Wo Besucher auf einer bereits rankenden Seite vor dem Formular abspringen, setzt anschließend eine gezielte <a href="<?php echo esc_url( $cro_url ); ?>">Conversion-Optimierung für B2B</a> an den konkreten Übergängen an.</p>

				<div class="seo-cornerstone__inline-cta">
					<p>Technik, Indexierung und Messkette an Ihrer Website sauber abgrenzen. <?php echo esc_html( hu_response_promise( 'sentence' ) ); ?></p>
					<a class="nexus-btn seo-cornerstone__button" href="<?php echo esc_url( $project_url ); ?>" data-track-action="cta_inline_cornerstone_reibung" data-track-category="lead_gen">
						Technisches Problem beschreiben
					</a>
				</div>

				<h2 id="praxisfall">Eingeordneter Praxisfall: Zusammenspiel von Zielseite, Messung und Übergabe</h2>
				<p>Wie technische Basis, Zielseitenführung und Messung in einem realen Projekt zusammenwirken, zeigt der dokumentierte Fall eines <?php echo esc_html( hu_e3_canon()['case_label_genitive'] ); ?> im DACH-Raum.</p>
				<p><?php echo esc_html( hu_e3_canon()['timeline']['comparison'] ); ?></p>
				<p>Zum Gesamtprojekt gehörten neben technischem SEO von Beginn an eigene Zielseiten, mehrstufige Formular-Vorqualifizierung, serverseitige Messung und die Anbindung an das CRM. Der erreichte Wert ist ausdrücklich ein dokumentierter Einzelfall, keine allgemeine Prognose und kein isolierter Effekt einzelner Ladezeit-Optimierungen. Alle Zahlen samt Projektverlauf und Bezugsgrößen stehen in der <a href="<?php echo esc_url( hu_e3_canon()['url'] ); ?>">anonymisierten Fallstudie</a>.</p>

				<h2 id="reihenfolge">Priorisierung statt Fehlerlisten: Die sinnvolle Umsetzungsreihenfolge</h2>
				<p>In der Praxis scheitert technisches SEO selten am Wissen über einzelne HTML-Tags, sondern an falscher Priorisierung. Sinnvoll ist eine dreistufige Reihenfolge nach wirtschaftlicher Auswirkung:</p>
				<ol>
					<li><strong>Indexierungs- und Messblocker zuerst beseitigen:</strong> Versehentliches <code>noindex</code>, defekte Canonicals, Weiterleitungsschleifen auf wichtigen Angebotsseiten, fehlerhafte Formular-Conversions und blockierte Sitemaps sofort beheben.</li>
					<li><strong>Vorlagen, Semantik und Ladezeit auf Geldseiten bereinigen:</strong> Überschriftenstruktur, doppelte Titel in Archiven, mobile Ladezeit auf den einstiegstärksten Zielseiten sowie strukturierte Daten ohne Widerspruch zwischen sichtbarem Inhalt und JSON-LD korrigieren.</li>
					<li><strong>Prüfkriterien bei jedem Update festhalten:</strong> Vor jedem Relaunch oder Theme-Update Statuscodes, Weiterleitungen, Formularversand und Event-Auslösung gegen einen dokumentierten Ausgangszustand prüfen.</li>
				</ol>
				<p>Als einfaches Entscheidungsraster für die Aufgabenliste genügt ein Ampelprinzip: <strong>Rot</strong> für direkte Indexierungs- oder Formularfehler auf Umsatzseiten, <strong>Gelb</strong> für Ladezeit- und Template-Schulden mit messbarem Reibungseffekt, <strong>Grün</strong> für kosmetische Meldungen ohne Auswirkung auf Crawling oder Conversion.</p>

				<h2 id="musterbefund">Muster: So sieht ein brauchbarer Befund aus</h2>
				<p>Dieses Beispiel ist erfunden und zeigt den Aufbau. Ein Befund nennt die betroffene Adresse, den Nachweis, die Folge, die Korrektur und die Prüfung für die Abnahme. Fehlt einer dieser Teile, lässt sich die Arbeit weder beauftragen noch prüfen.</p>
				<p><strong>Beobachtung:</strong> Die Leistungsseite <code>/wartung/</code> fehlt in der Google-Suche. Ihr Canonical zeigt auf die Startseite, weil beim letzten Umbau ein fester Wert in die Seitenvorlage geschrieben wurde.</p>
				<pre><code><?php echo esc_html( "Vorher, Quelltext von /wartung/\n<link rel=\"canonical\" href=\"https://example.de/\">\n\nNachher\n<link rel=\"canonical\" href=\"https://example.de/wartung/\">" ); ?></code></pre>
				<ul>
					<li><strong>Folge:</strong> Google erhält den Hinweis, die Startseite sei die maßgebliche Fassung. Die Leistungsseite kann deshalb aus dem Index fallen.</li>
					<li><strong>Priorität:</strong> Rot, weil eine Angebotsseite betroffen ist. Alle anderen Seiten mit derselben Vorlage gehören in dieselbe Prüfung.</li>
					<li><strong>Korrektur:</strong> Den festen Wert aus der Vorlage entfernen. Jede Seite gibt ihre eigene Adresse aus.</li>
					<li><strong>Abnahme:</strong> Den Quelltext jeder betroffenen Seite nach dem Leeren des Caches abrufen. Danach in der Search Console die URL prüfen und dort die von Google gewählte kanonische Adresse kontrollieren. Diese Anzeige ändert sich erst nach dem nächsten Crawl.</li>
				</ul>

				<h2 id="checkliste">Sechs Prüf-Fragen für Ihre B2B-Website</h2>
				<ol>
					<li>Sind alle kaufnahen Leistungsseiten mit eindeutigem Canonical indexierbar und ohne Weiterleitungsketten erreichbar?</li>
					<li>Besitzt jede wichtige Suchintention genau eine zuständige URL statt konkurrierender Beiträge oder Duplikat-Pfade?</li>
					<li>Laden Ihre wichtigsten Einstiegsseiten mobil ohne blockierende Skripte und springende Formularbereiche?</li>
					<li>Zählt Ihr Conversion-Tracking nachweislich nur echte Formularübermittlungen bei erteilter Einwilligung?</li>
					<li>Bleiben Einstiegsseite und Kampagnenparameter bis ins Postfach oder CRM an jeder Anfrage erhalten?</li>
					<li>Gibt es eine dokumentierte Abnahmeprüfung, bevor Änderungen am Theme oder an Plugins live gehen?</li>
				</ol>

				<h2 id="fazit">Fazit: Befund, Korrektur und Abnahme gehören getrennt</h2>
				<p>Technisches SEO prüft, ob Seiten auffindbar, widerspruchsfrei ausgezeichnet und technisch stabil bedienbar sind. Belastbare Arbeit beginnt mit einem schriftlichen Befund samt betroffenen URLs, reproduzierbarem Nachweis und klarer Priorität nach Auswirkung.</p>
				<p>Die technische Korrektur lässt sich anschließend objektiv gegen diesen Prüfkatalog abnehmen. Ob darauf aufbauend Sichtbarkeit und Anfragen wachsen, hängt zusätzlich von Suchnachfrage, Angebot, Wettbewerb und Inhalt ab. Saubere Technik schafft die verlässliche Grundlage, ersetzt aber weder Angebotsklarheit noch Vertriebsarbeit.</p>

				<div class="seo-cornerstone__cta-box">
					<h3>Nächster Schritt: Technischen SEO-Befund prüfen</h3>
					<p>Beschreiben Sie Ihre WordPress-Website und das beobachtete technische Problem. Auf der Leistungsseite sehen Sie den genauen Prüfumfang des technischen SEO-Befunds für <?php echo esc_html( $seo_price ); ?> und wie Befund, Korrektur und Abnahme getrennt vereinbart werden.</p>
					<div class="seo-cornerstone__cta-buttons">
						<a class="nexus-btn seo-cornerstone__button seo-cornerstone__button--primary" href="<?php echo esc_url( $seo_url ); ?>" data-track-action="cta_seo_cornerstone_audit" data-track-category="lead_gen">Technischen SEO-Leistungsumfang ansehen</a>
						<a class="nexus-btn seo-cornerstone__button" href="<?php echo esc_url( $project_url ); ?>" data-track-action="cta_seo_cornerstone_project" data-track-category="lead_gen">SEO-Projekt anfragen</a>
					</div>
				</div>

				<h2 id="faq">Häufige Fragen zu technischem SEO im B2B</h2>
				<?php foreach ( $faq_items as $question => $answer ) : ?>
					<details class="seo-cornerstone__faq" name="hu-faq-cornerstone">
						<summary><?php echo esc_html( $question ); ?></summary>
						<div class="seo-cornerstone__answer"><?php echo esc_html( $answer ); ?></div>
					</details>
				<?php endforeach; ?>

			</article>
		</div>

		<?php if ( is_singular( 'post' ) && function_exists( 'nexus_render_share_buttons' ) ) : ?>
			<div class="nexus-bottom-share" data-track-section="article_share">
				<h3><?php esc_html_e( 'Diesen Artikel teilen', 'blocksy-child' ); ?></h3>
				<?php nexus_render_share_buttons(); ?>
			</div>
		<?php endif; ?>



		<?php
		$article_url         = get_permalink();
		$article_title       = $cornerstone_seo['headline'];
		$article_description = $cornerstone_seo['description'];
		$published_w3c       = get_the_date( DATE_W3C );
		$modified_w3c        = get_the_modified_date( DATE_W3C );
		$author_name         = get_the_author();
		$home_url            = home_url( '/' );
		$author_schema       = function_exists( 'hu_person_schema_ref' )
			? hu_person_schema_ref( true, $author_name )
			: [
				'@type' => 'Person',
				'name'  => $author_name,
				'url'   => home_url( '/hasim-uener/' ),
			];

		$article_schema = [
			'@context'          => 'https://schema.org',
			'@type'             => 'Article',
			'@id'               => trailingslashit( $article_url ) . '#article',
			'headline'          => $article_title,
			'description'       => $article_description,
			'datePublished'     => $published_w3c,
			'dateModified'      => $modified_w3c,
			'mainEntityOfPage'  => [
				'@type' => 'WebPage',
				'@id'   => $article_url,
			],
			'author'            => $author_schema,
			'publisher'         => [ '@id' => home_url( '/#organization' ) ],
			'inLanguage'        => 'de-DE',
			'articleSection'    => 'SEO und Sichtbarkeit',
			'keywords'          => [
				'Technisches SEO',
				'B2B',
				'Indexierung',
				'WordPress',
				'Core Web Vitals',
				'Conversion-Tracking',
				'Conversion Rate Optimierung',
			],
		];

		if ( function_exists( 'hu_get_post_schema_image_object' ) ) {
			$cornerstone_article_image = hu_get_post_schema_image_object( get_the_ID() );
			if ( is_array( $cornerstone_article_image ) ) {
				$article_schema['image'] = $cornerstone_article_image;
			}
		}

		$faq_schema = [
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => [],
		];

		foreach ( $faq_items as $question => $answer ) {
			$faq_schema['mainEntity'][] = [
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => $answer,
				],
			];
		}

		$breadcrumb_schema = [
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => [
				[
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Startseite',
					'item'     => $home_url,
				],
				[
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'SEO und Sichtbarkeit',
					'item'     => $seo_category_url,
				],
				[
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $article_title,
					'item'     => $article_url,
				],
			],
		];
		?>

		<script type="application/ld+json"><?php echo wp_json_encode( $article_schema, JSON_UNESCAPED_SLASHES ); ?></script>
		<script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES ); ?></script>
		<script type="application/ld+json"><?php echo wp_json_encode( $breadcrumb_schema, JSON_UNESCAPED_SLASHES ); ?></script>

	<?php endwhile; ?>

</div>

<?php get_footer(); ?>
