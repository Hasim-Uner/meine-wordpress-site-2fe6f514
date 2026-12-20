<?php
/**
 * Personal page at /hasim-uener/.
 *
 * Die Seite beantwortet zuerst die Vertrauensfrage: Wer ist das und woher
 * kommt dieser Blick? Vier Kapitel auf system.css:
 * 01 Mein Weg, 02 Mein Blick, 03 Arbeitsweise, 04 Zusammenarbeit.
 *
 * Die öffentlichen Anker (#hintergrund, #geschichte, #werkzeuge,
 * #arbeitsweise, #schwaechstes-glied, #defekt-oder-stellschraube,
 * #zugaenge, #gestaltung, #ueberzeugen, #zusammenarbeit) bleiben stabil.
 * Zahlen zum Referenzfall stehen eingeordnet in der Fallstudie, nicht auf
 * dieser Seite. Kontakt und Antwortzeit kommen ausschließlich aus dem Kanon.
 *
 * @package Blocksy_Child
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$routes         = hu_get_commercial_route_map();
$request_url    = $routes['project_request'];
$whitelabel_url = $routes['whitelabel'];
$references_url = $routes['references'];
$mail_address   = hu_get_contact_email();
$mail_href      = hu_get_contact_mailto();
$response       = hu_response_promise( 'phrase' );

$linkedin_url = 'https://www.linkedin.com/in/hasim-uener/';
$github_url   = 'https://github.com/Hasim-hannover';
$repo_url     = 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514';

$portrait_alt  = 'Haşim Üner, WordPress-Entwickler aus Pattensen bei Hannover';
$portrait_html = wp_get_attachment_image( 15933, 'full', false, [
	'alt'           => $portrait_alt,
	'sizes'         => '(max-width: 760px) min(100vw, 24rem), (max-width: 1080px) 22rem, 26rem',
	'loading'       => false,
	'fetchpriority' => 'high',
	'decoding'      => 'async',
] );

$e3_case_url = hu_e3_canon()['url'];

get_header();
?>

<div class="doku hu-about" id="about-content">
	<header class="about-intro">
		<div class="blatt kopfteil about-head">
			<div class="about-hero">
				<div class="about-hero-copy">
					<p class="gegenstand">Über Haşim Üner · WordPress-Entwickler</p>
					<h1>Ihre Website führt Gespräche, bei denen Sie nicht dabei sind.</h1>
					<p class="aufriss">Ich bin Haşim Üner. Ich bin in einem Bauunternehmen aufgewachsen, war im B2B-Vertrieb und habe meinen eigenen Online-Shop geführt. Heute baue ich WordPress-Websites, die diese Gespräche klar führen und zeigen, was am Ende daraus wird.</p>

					<div class="about-hero-actions">
						<a class="tun about-start" href="#arbeitsweise" data-track-action="about_read_method" data-track-category="navigation" data-track-section="about_hero">Wie ich arbeite <span class="pf" aria-hidden="true">↓</span></a>
						<ul class="about-hero-chips" aria-label="Schwerpunkte">
							<li data-chip-tone="bau">WordPress</li>
							<li data-chip-tone="messung">Tracking</li>
							<li data-chip-tone="vertrieb">Conversion</li>
						</ul>
					</div>
				</div>

				<figure class="about-portrait">
					<div class="about-portrait-frame">
						<?php if ( $portrait_html ) : ?>
							<?php echo $portrait_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by WordPress. ?>
						<?php else : ?>
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/hasim-portrait-office-440x550.webp' ); ?>" width="440" height="550" alt="<?php echo esc_attr( $portrait_alt ); ?>" fetchpriority="high" decoding="async">
						<?php endif; ?>
					</div>
					<figcaption>
						<strong>Haşim Üner</strong>
						<span>Pattensen bei Hannover · Zusammenarbeit im DACH-Raum</span>
					</figcaption>
				</figure>
			</div>

			<nav class="about-index" aria-label="Auf dieser Seite">
				<a href="#hintergrund"><span>01</span><strong>Mein Weg</strong></a>
				<a href="#geschichte"><span>02</span><strong>Mein Blick</strong></a>
				<a href="#arbeitsweise"><span>03</span><strong>Arbeitsweise</strong></a>
				<a href="#zugaenge"><span>04</span><strong>Zusammenarbeit</strong></a>
			</nav>
		</div>
	</header>

	<div class="about-story" data-about-story>
		<section id="hintergrund" class="about-step about-step-origin" aria-labelledby="hintergrund-h" data-about-step>
			<div class="blatt reihe">
				<div class="spalte-links">
					<div class="kapitel"><span class="nr">01</span><span class="titel">Mein Weg</span><span class="strich" aria-hidden="true"></span></div>
				</div>
				<div class="voll">
					<div class="about-origin">
						<div class="about-origin-copy about-copy">
							<p class="about-section-kicker">Vom Familienbetrieb ins Netz</p>
							<h2 class="kopf" id="hintergrund-h">Woher mein Blick auf Websites kommt.</h2>
							<p>Ich bin in einem Unternehmerhaushalt aufgewachsen. Mein Vater hat ein Bauunternehmen aufgebaut, und ich habe das von klein auf mitbekommen: Kundengespräche vor Ort, genaues Aufmaß, Preiskalkulation, Rechnungen, Steuern. Auf der Baustelle weiß jeder: Wer falsch misst, kalkuliert daneben. Wer so groß wird, schaut später anders auf Websites. Sie sind kein hübsches Beiwerk, sondern Teil des Betriebs. Sie müssen echte Aufträge tragen und sich rechnen.</p>
							<p>Im Medienwissenschaftsstudium in Paderborn (Abschluss 2013) kam ich über den Informatik-Anteil zum ersten Mal mit Webentwicklung in Berührung – und war sofort angefixt. Schon neben dem Studium habe ich erste Websites für Familie und Bekannte gebaut. In meiner Bachelorarbeit über persuasive Werbung zeigten die Daten etwas, das bis heute gilt: Die aufdringlichen Online-Werbeformate jener Zeit kamen bei Nutzern schlecht an, weil sie störten. Aufmerksamkeit erzwingen ist nicht dasselbe wie überzeugen.</p>
							<p>Danach war ich im B2B-Vertrieb. Dort habe ich erlebt, was passiert, wenn eine Anfrage auf dem Tisch liegt und man selbst zum Hörer greift. Abschlüsse sind selten allein am Preis gescheitert. Meist hing es an Restlaufzeiten, am falschen Ansprechpartner oder an einem fehlenden Vergleichsmaßstab. Vieles davon kann eine gute Website klären, bevor das erste Telefonat beginnt.</p>
							<p>Während Corona habe ich meinen eigenen Online-Shop gestartet: Domdar, nachhaltige Haushaltsartikel aus Bambus und Glas. Zum ersten Mal lagen Produktseiten, Sets, Kampagnen, Kasse und Kalkulation komplett in meiner Hand. Ob sich ein Rabatt wirklich lohnte, sah ich nicht am Umsatz, sondern an dem, was nach Werbung und Versand pro Bestellung übrig blieb. <a class="satzlink" href="<?php echo esc_url( $references_url . '#eigener-shop' ); ?>" data-track-action="about_domdar" data-track-category="proof" data-track-section="origin">Die Zahlen aus meinem Shop →</a></p>
							<p>Bei Domdar hat es bei mir richtig Klick gemacht. Früher brauchte ein Betrieb gewaltige Werbebudgets, um überhaupt sichtbar zu werden. Natürlich gibt es heute noch große Anbieter mit tiefen Taschen. Aber im Netz gewinnt erstaunlich oft nicht der Größte, sondern der, der sein Handwerk sauber aufstellt: klare Sprache, schnelle Technik und Zahlen, denen man trauen kann. Mit überschaubarem Budget lässt sich viel bewegen, wenn alle Teile zusammenspielen.</p>
							<p>Genau das bewegt mich heute. Ich verbinde moderne Webentwicklung in WordPress mit dem Blick aus Betrieb, Vertrieb und eigenem Handel – bei einer Unternehmenswebsite genauso wie bei einem <a class="satzlink" href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/' ) ); ?>">WooCommerce-Shop in der Region Hannover</a>. Wenn ich etwas anfasse, dann nicht halbherzig, sondern so, dass es sauber steht und trägt.</p>
						</div>

						<aside class="about-panel about-stations" aria-label="Stationen im Überblick">
							<p class="about-panel-label">Fünf Stationen · ein roter Faden</p>
							<ol class="about-station-list" role="list">
								<li>
									<span class="about-station-nr">01</span>
									<div>
										<strong>Bauunternehmen des Vaters</strong>
										<small>Aufmaß, Kalkulation, Kundengespräche vor Ort – erst genau messen, dann bauen.</small>
									</div>
								</li>
								<li>
									<span class="about-station-nr">02</span>
									<div>
										<strong>Medienwissenschaft &amp; Informatik</strong>
										<small>Erster Code und der Unterschied zwischen stören und überzeugen.</small>
									</div>
								</li>
								<li>
									<span class="about-station-nr">03</span>
									<div>
										<strong>B2B-Vertrieb</strong>
										<small>Welche Fragen vor dem ersten Rückruf geklärt sein müssen.</small>
									</div>
								</li>
								<li>
									<span class="about-station-nr">04</span>
									<div>
										<strong>Eigener Shop (Domdar)</strong>
										<small>Produktseiten, Kampagnen und echte Marge in einer Hand.</small>
									</div>
								</li>
								<li>
									<span class="about-station-nr">05</span>
									<div>
										<strong>WordPress &amp; Messung</strong>
										<small>Technik und Zahlen verbinden, damit ein Betrieb ohne Konzernbudget gewinnt.</small>
									</div>
								</li>
							</ol>

							<div class="tafel about-conviction">
								<p class="mono">Was geblieben ist</p>
								<p>Im Netz gewinnt nicht automatisch das größte Budget, sondern oft der Betrieb, bei dem Botschaft, Technik und Messung sauber ineinandergreifen.</p>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>

		<section id="geschichte" class="about-step about-step-story" aria-labelledby="geschichte-h" data-about-step>
			<div class="blatt reihe">
				<div class="spalte-links">
					<div class="kapitel"><span class="nr">02</span><span class="titel">Mein Blick</span><span class="strich" aria-hidden="true"></span></div>
				</div>
				<div class="voll about-story-grid">
					<div class="about-copy">
						<p class="about-section-kicker">Technik ist immer auch Kommunikation</p>
						<h2 class="kopf" id="geschichte-h">Man kann nicht nicht kommunizieren.</h2>
						<p>Der Satz von Paul Watzlawick ist mir aus dem Studium geblieben, weil er auf jeder Website sofort sichtbar wird. Niemand schreibt auf seine Startseite: „Wir haben keine Eile“ oder „Hier kümmert sich niemand.“ Aber eine langsame Seite, ein überladenes Formular oder ein verwaistes Menü sagen genau das. Geschrieben hat es niemand. Gelesen wird es trotzdem.</p>
						<p>Im B2B kommt dazu: Interessenten lesen oft abends auf dem Handy, vergleichen zwei oder drei Anbieter und schicken den Link an Kollegen weiter. Von denen, die sich melden, erfahren Sie. Von allen anderen, die vorher still abbrechen, erfahren Sie nie.</p>
						<p>Deshalb trenne ich Gestaltung, Technik und Messung nicht voneinander. Eine gute Website spricht klar und ohne Umwege – und sie liefert den Rückkanal: woher eine Anfrage kam, wie gut sie passte und was im Vertrieb daraus wurde.</p>
						<p id="werkzeuge">Das gilt heute umso mehr, weil die erste Vorauswahl immer öfter schon in Suchmaschinen und KI-Antworten passiert. Wer dort genannt werden und danach auf der eigenen Seite überzeugen will, braucht saubere Struktur und Inhalte, die auf echte Fragen konkret antworten.</p>
					</div>

					<aside class="about-panel about-signals" aria-label="Ungeschriebene Signale einer Website">
						<p class="about-panel-label">Was Besucher lesen, obwohl es nirgends steht</p>
						<dl class="about-signal-list">
							<div>
								<dt>Seite lädt fünf Sekunden</dt>
								<dd>„Wir haben keine Eile.“</dd>
							</div>
							<div>
								<dt>Formular mit vierzehn Feldern</dt>
								<dd>„Ihre Zeit ist uns egal.“</dd>
							</div>
							<div>
								<dt>Letzter Beitrag drei Jahre alt</dt>
								<dd>„Hier passiert nichts mehr.“</dd>
							</div>
							<div>
								<dt>Unklares Angebot ohne Preisrahmen</dt>
								<dd>„Klären wir irgendwann im Termin.“</dd>
							</div>
						</dl>

						<div class="tafel about-signal-return">
							<p class="mono">Rückkanal</p>
							<p>Quelle → Anfrage → CRM → Auftrag. Erst wenn diese Kette geschlossen ist, sehen Sie, was wirklich trägt.</p>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<section id="arbeitsweise" class="about-step about-step-method" aria-labelledby="arbeitsweise-h" data-track-section="about_method" data-about-step>
			<div class="blatt reihe">
				<div class="spalte-links">
					<div class="kapitel"><span class="nr">03</span><span class="titel">Arbeitsweise</span><span class="strich" aria-hidden="true"></span></div>
				</div>
				<div class="voll">
					<div class="about-copy">
						<p class="about-section-kicker">Diagnose vor Dekoration</p>
						<h2 class="kopf" id="arbeitsweise-h">Erst schauen, wo es hakt. Dann bauen.</h2>
						<p id="schwaechstes-glied">Bevor ich eine Zeile Code schreibe, lese ich Ihre Website so, wie ein Kunde sie liest: auf dem Handy, abends, mit einer konkreten Frage im Kopf. Dann schaue ich in die Daten und frage Ihren Vertrieb, welche Anfragen wirklich passen. Findet man Sie nicht? Versteht man nicht, was Sie anbieten? Oder bleibt die Anfrage zwischen Formular und Rückruf liegen?</p>
						<p>Ob auf dem Bau, in der Wissenschaft oder im Netz: Ohne sauberes Messen rät man im Dunkeln. Aber Daten allein reichen mir nicht. Eine Tabelle zeigt, wo Besucher abspringen – nicht immer, warum sie zweifeln. Erst wenn belastbare Zahlen und menschliches Gespür zusammenkommen, entsteht etwas Sinnvolles.</p>
						<p>Was kaputt ist, wird sofort repariert. Wenn eine gezielte Korrektur reicht, verkaufe ich Ihnen keine neue Website. Für alles andere trenne ich sauber zwischen drei Dingen:</p>
					</div>

					<div class="about-decisions" id="defekt-oder-stellschraube">
						<article class="about-decision">
							<div class="about-decision-head">
								<span class="about-decision-index">01</span>
								<span class="about-decision-state" data-chip-tone="bau">feststellen</span>
							</div>
							<div class="about-decision-copy">
								<h3>Ein Fehler.</h3>
								<p>Das Formular verschickt nichts. Eine wichtige Seite ist für Google gesperrt. Eine Anfrage wird doppelt oder gar nicht gezählt. Darüber muss niemand diskutieren.</p>
							</div>
							<p class="about-decision-action"><span aria-hidden="true">→</span> Reparieren, prüfen, abhaken.</p>
						</article>

						<article class="about-decision">
							<div class="about-decision-head">
								<span class="about-decision-index">02</span>
								<span class="about-decision-state" data-chip-tone="qualitaet">abwägen</span>
							</div>
							<div class="about-decision-copy">
								<h3>Eine Entscheidung.</h3>
								<p>Für einen Anfrageweg oder eine Seitenstruktur gibt es oft mehrere gute Lösungen. Ich wäge ab, was Ihre Besucher brauchen und was Ihr Team später selbst pflegen kann.</p>
							</div>
							<p class="about-decision-action"><span aria-hidden="true">→</span> Klare Empfehlung mit Begründung.</p>
						</article>

						<article class="about-decision">
							<div class="about-decision-head">
								<span class="about-decision-index">03</span>
								<span class="about-decision-state" data-chip-tone="messung">messen</span>
							</div>
							<div class="about-decision-copy">
								<h3>Eine Annahme.</h3>
								<p>Ob eine andere Überschrift mehr passende Anfragen bringt, weiß vorher niemand. Bei wenig Besuchern zählen Gespräche und die Qualität der Anfragen mehr als jeder A/B-Test.</p>
							</div>
							<p class="about-decision-action"><span aria-hidden="true">→</span> Messgröße setzen, prüfen, nachschärfen.</p>
						</article>
					</div>

					<p class="about-thesis">Viele Projekte verbrennen Monate, weil Fehler diskutiert, Entscheidungen geraten und Annahmen als Fakten verkauft werden.</p>

					<aside class="about-proof" aria-label="Beleg">
						<span class="mono about-proof-tag">Beleg</span>
						<div class="about-proof-copy">
							<p>Bei einem mittelständischen PV-Installationsbetrieb habe ich Landingpages, Kampagnen, Messung und CRM zu einem eigenen Anfrageweg verbunden, statt weiter nur Portal-Anfragen einzukaufen.</p>
							<p class="about-proof-links">
								<a class="textlink" href="<?php echo esc_url( $e3_case_url ); ?>" data-track-action="about_station_solar_case" data-track-category="trust" data-track-section="about_method">Wie das lief, mit allen Zahlen <span aria-hidden="true">→</span></a>
								<a class="textlink" href="<?php echo esc_url( $references_url ); ?>" data-track-action="about_reference_open" data-track-category="trust" data-track-section="about_method">Weitere Arbeiten <span aria-hidden="true">→</span></a>
							</p>
						</div>
					</aside>
				</div>
			</div>
		</section>

		<section id="zugaenge" class="about-step about-step-collaboration" aria-labelledby="zugaenge-h" data-about-step>
			<div class="blatt reihe">
				<div class="spalte-links">
					<div class="kapitel"><span class="nr">04</span><span class="titel">Zusammenarbeit</span><span class="strich" aria-hidden="true"></span></div>
				</div>
				<div class="voll about-story-grid">
					<div class="about-copy">
						<p class="about-section-kicker">Direkter Weg, sauberer Anspruch</p>
						<h2 class="kopf" id="zugaenge-h">Bei mir gibt es keine stille Post.</h2>
						<p>Sie sprechen mit dem, der plant, baut und vor dem Livegang selbst prüft. Keine Übergabe an ein anonymes Team, das die Gespräche vom Anfang nie gehört hat. Bei <a class="satzlink" href="<?php echo esc_url( home_url( '/wordpress-agentur-hannover/' ) ); ?>">WordPress-Projekten rund um Hannover</a> klären wir zu Beginn direkt – gern auch vor Ort –, welche Aufgaben ich übernehme und wie die Übergabe aussieht.</p>
						<p id="gestaltung"><strong id="ueberzeugen">Überzeugen: ja. Täuschen: nein.</strong> Keine erfundene Knappheit, keine versteckten Kosten, keine künstlichen Hürden. Ich sage Ihnen auch ehrlich, wenn sich ein Vorhaben aus meiner Sicht nicht rechnet. Sie sollen selbst beurteilen können, ob ein Weg zu Ihrem Betrieb passt.</p>
						<p>Neue Technologien und KI nutze ich dort, wo sie Code, Prüfung und Tempo besser machen – nicht als Selbstzweck. Die Architektur, die fachliche Prüfung und die Verantwortung für das Ergebnis bleiben immer bei mir. Wenn schon, denn schon.</p>
						<p>Und für die wichtigste Frage bei einem Freelancer: Was passiert, wenn ich einmal ausfalle? Domain, Hosting, Konten und Daten laufen von Anfang an auf Ihren Namen. Code und Entscheidungen sind so dokumentiert, dass ein anderer Entwickler nahtlos weiterarbeiten kann. Wie das aussieht, prüfen Sie direkt an dieser Website: Ihr Code und jede Änderung sind öffentlich. <a class="satzlink" href="<?php echo esc_url( $repo_url . '/commits/main/' ); ?>" target="_blank" rel="noopener noreferrer" data-track-action="about_code_history" data-track-category="trust" data-track-section="about_handover">Änderungen ansehen ↗</a></p>
					</div>

					<aside class="about-panel about-ownership" aria-label="Eigentum und Übergabe">
						<p class="about-panel-label">Was von Anfang an Ihnen gehört</p>
						<dl class="about-ownership-list">
							<div>
								<dt>Domain &amp; Hosting</dt>
								<dd>Ihr Konto</dd>
							</div>
							<div>
								<dt>Daten &amp; Konten</dt>
								<dd>Ihr Zugriff</dd>
							</div>
							<div>
								<dt>Code</dt>
								<dd>Ihr Repository</dd>
							</div>
							<div>
								<dt>Übergabe</dt>
								<dd>Dokumentiert &amp; prüfbar</dd>
							</div>
						</dl>
						<div class="tafel about-ownership-footer">
							<span>Planen</span><b aria-hidden="true">→</b><span>Bauen</span><b aria-hidden="true">→</b><span>Prüfen</span>
						</div>
					</aside>
				</div>
			</div>
		</section>
	</div>

	<div class="abschluss about-finale" id="zusammenarbeit" data-track-section="about_cta">
		<div class="blatt">
			<div class="tafel about-close">
				<div class="about-close-main">
					<p class="mono">Nächster Schritt</p>
					<h2 id="hu-about-cta-title">Welches Gespräch führt Ihre Website gerade?</h2>
					<p class="aufriss">Beschreiben Sie kurz Ihre Ausgangslage und was besser werden soll. Ich sage Ihnen offen, wo ich ansetzen würde und was wir für ein Angebot noch klären müssen.</p>
					<div class="ausgang"><a class="tun" href="<?php echo esc_url( $request_url ); ?>" data-track-action="cta_about_project" data-track-category="lead_gen" data-track-section="about_cta">Projekt beschreiben <span class="pf" aria-hidden="true">→</span></a></div>
					<p class="about-reply"><?php echo esc_html( $response ); ?>, von mir persönlich.</p>
				</div>

				<div class="about-close-aside">
					<p class="mono">Direkt &amp; persönlich</p>
					<dl class="about-contact-meta">
						<div>
							<dt>Standort</dt>
							<dd>Pattensen bei Hannover · DACH</dd>
						</div>
						<div>
							<dt>E-Mail</dt>
							<dd><a class="satzlink" href="<?php echo esc_url( $mail_href, [ 'mailto' ] ); ?>" data-track-action="link_about_mail" data-track-category="navigation" data-track-section="about_cta"><?php echo esc_html( $mail_address ); ?></a></dd>
						</div>
					</dl>
					<ul class="about-profiles" role="list">
						<li><a class="satzlink" href="<?php echo esc_url( $linkedin_url ); ?>" rel="me noopener noreferrer" target="_blank" data-track-action="link_about_linkedin" data-track-category="navigation" data-track-section="about_cta">LinkedIn ↗</a></li>
						<li><a class="satzlink" href="<?php echo esc_url( $github_url ); ?>" rel="me noopener noreferrer" target="_blank" data-track-action="link_about_github" data-track-category="navigation" data-track-section="about_cta">GitHub-Profil ↗</a></li>
					</ul>
					<p class="about-exits">Sie sind Agentur? <a class="satzlink" href="<?php echo esc_url( $whitelabel_url ); ?>" data-track-action="link_about_whitelabel" data-track-category="lead_gen" data-track-section="about_cta">White-Label ansehen →</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
