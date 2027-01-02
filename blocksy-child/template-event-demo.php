<?php
/**
 * Template Name: Interaktive Event-Vorschau
 * Template Post Type: page
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

nocache_headers();
$is_preview = true === get_query_var( 'hu_event_preview' );
$demo_page  = get_queried_object();
if ( $is_preview ) {
    $demo_title = 'La Cocina';
    $is_owner   = current_user_can( 'manage_options' );
    $submitted  = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' );
    $given      = $submitted && is_string( $_POST['event_password'] ?? null ) ? wp_unslash( $_POST['event_password'] ) : '';
    $show_demo  = $is_owner || hash_equals( hu_event_guest_password(), $given );
} elseif ( $demo_page instanceof WP_Post ) {
    $demo_title     = $demo_page->post_title;
    $needs_password = post_password_required( $demo_page );
    $show_demo      = ! $needs_password && (
        '' !== $demo_page->post_password || current_user_can( 'edit_post', $demo_page->ID )
    );
} else {
    return;
}

if ( $show_demo ) {
    hu_enqueue_css( 'hu-event-demo', 'event-demo.css', [ 'nexus-system-css' ] );
    hu_enqueue_js( 'hu-event-demo', 'event-demo.js', [] );
}

get_header();
?>
<main class="site-main">
<?php if ( $is_preview && ! $show_demo ) : ?>
    <section class="ct-container-narrow" data-vertical-spacing="top:bottom">
        <h1>Interaktive Event-Vorschau</h1>
        <form method="post" action="<?php echo esc_url( home_url( '/la-cocina/' ) ); ?>" class="post-password-form">
            <?php if ( $submitted ) : ?>
                <p role="alert">Das Passwort stimmt nicht. Bitte versuche es erneut.</p>
            <?php endif; ?>
            <p><label for="event-password">Gästepasswort</label>
                <input id="event-password" name="event_password" type="password" autocomplete="current-password" required></p>
            <button type="submit" class="ct-button">Vorschau öffnen</button>
        </form>
    </section>
<?php elseif ( ! $is_preview && $needs_password ) : ?>
    <?php echo get_the_password_form( $demo_page ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress core form. ?>
<?php elseif ( ! $show_demo ) : ?>
    <p>Diese Vorschau ist nur für die Bearbeitung freigegeben.</p>
<?php else : ?>
    <?php if ( $is_preview && $is_owner ) : ?>
        <details class="ct-container-narrow">
            <summary>Gästepasswort anzeigen</summary>
            <code><?php echo esc_html( hu_event_guest_password() ); ?></code>
        </details>
    <?php endif; ?>
    <?php $demo_ad_budget = 1500; ?>
    <fieldset id="hu-event-demo" lang="de" aria-label="Firmenabend in Berlin" disabled>
        <div class="top row split">
          <div class="brand">
            <svg aria-hidden="true" viewBox="0 0 40 40">
              <circle cx="20" cy="20" r="20" fill="#b94a28" />
              <g fill="none" stroke="#fff4e1" stroke-width="1.8" stroke-linecap="round">
                <path d="M7 25h26M10 22a10 10 0 0 1 20 0M15 28h10M20 12v-2m-1 0h2" />
                <path d="M14 20q1-3 4-4" />
              </g></svg
            ><?php echo esc_html( $demo_title ); ?>
          </div>
          <nav class="tabs" aria-label="Ansicht">
            <button type="button" data-v="3" aria-pressed="true">Firmenabend</button>
            <button type="button" data-v="0" aria-pressed="false">Abläufe</button
            ><button type="button" data-v="1" aria-pressed="false">Dashboard</button
            ><button type="button" data-v="4" aria-pressed="false">Standorte</button
            ><button type="button" data-v="2" aria-pressed="false">Berlin-Test</button>
          </nav>
        </div>
        <section class="demo-content journey" data-page="3" aria-labelledby="hu-ed-story">
          <div class="row split">
            <div class="eyebrow">Berlin · Firmenabend · Beispieldaten</div>
            <button type="button" id="hu-ed-again">Von vorn beginnen ↺</button>
          </div>
          <h1 id="hu-ed-story">Wie füllt sich <em>die Tafel?</em></h1>
          <div class="supper">
            <?php require __DIR__ . '/template-parts/event-table.php'; ?>
            <button type="button" class="placecard" id="hu-ed-card" aria-expanded="false" aria-controls="hu-ed-route">
              <span id="hu-ed-reservation">Berlin · Google-Suche</span>
              <strong id="hu-ed-table-status" aria-live="polite">24 Gäste geplant</strong>
              <span id="hu-ed-card-label">Leseansicht</span>
            </button>
          </div>
          <nav id="hu-ed-route" aria-labelledby="hu-ed-route-title" hidden>
            <div class="eyebrow">Berlin · Beispiel für 24 Gäste</div>
            <h2 id="hu-ed-route-title" tabindex="-1"></h2>
            <p id="hu-ed-route-note"></p>
            <ol>
              <?php
              $stops = [
                  'start'   => [ 'Entdecken', 'M16 10a6 6 0 1 1-12 0 6 6 0 0 1 12 0zm-2 4 6 6' ],
                  'site'    => [ 'Website', 'M3 4h18v16H3zM3 9h18M7 6.5h1M11 6.5h1' ],
                  'inbox'   => [ 'Anfrage', 'M3 5h18v14H3zM3 6l9 7 9-7' ],
                  'order'   => [ 'Auftrag', 'M5 3h14v18H5zM8 8h8m-8 6 3 3 5-6' ],
                  'money'   => [ 'Zahlung', 'M18 6a8 8 0 1 0 0 12M3 10h11M3 14h10' ],
                  'week'    => [ 'Standorte', 'M3 5h18v16H3zM3 10h18M8 3v4m8-4v4M7 15h3m4 0h3' ],
                  'ads'     => [ 'Werbung', 'M3 9h5l12-5v16L8 15H3zM8 9v6l2 5H6l-2-5' ],
              ];
              foreach ( $stops as $stop => [ $label, $symbol ] ) :
                  ?>
                <li>
                  <button type="button" data-stop="<?php echo esc_attr( $stop ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $symbol ); ?>"/></svg>
                    <b><?php echo esc_html( $label ); ?></b>
                    <span></span>
                    <i aria-hidden="true">→</i>
                  </button>
                </li>
              <?php endforeach; ?>
            </ol>
            <button type="button" id="hu-ed-close-route">← Zurück zur Szene</button>
          </nav>
          <nav class="journey-steps" aria-label="Weg zum Firmenabend">
            <button type="button" data-step="0" aria-pressed="true"><span>01</span>Entdecken</button>
            <button type="button" data-step="1" aria-pressed="false"><span>02</span>Website</button>
            <button type="button" data-step="2" aria-pressed="false"><span>03</span>Anfrage</button>
            <button type="button" data-step="3" aria-pressed="false"><span>04</span>Auftrag</button>
            <button type="button" data-step="4" aria-pressed="false"><span>05</span>Zahlung</button>
          </nav>
          <div class="scene">
            <div>
              <h2 id="hu-ed-question" tabindex="-1">Wie findet die Firma uns?</h2>
              <div class="channels" role="group" aria-label="Einstieg auswählen">
                <button type="button" data-channel="search" aria-pressed="true">Bei Google gefunden</button>
                <button type="button" data-channel="ad" aria-pressed="false">Anzeige gesehen</button>
              </div>
              <p id="hu-ed-effect">Die Firma sucht schon einen Kochabend. Wenn die Seite Stadt und Anlass klar benennt, erkennt das Team den passenden Treffer.</p>
              <div class="payment-actions" id="hu-ed-payments" role="group" aria-labelledby="hu-ed-question" hidden>
                <button type="button" id="hu-ed-bill">Rechnung zuordnen</button>
                <button type="button" id="hu-ed-deposit"></button>
                <button type="button" id="hu-ed-settle"></button>
              </div>
              <div id="hu-ed-routes" hidden>
                <div class="reply-paths" role="group" aria-labelledby="hu-ed-question">
                  <button type="button" id="hu-ed-online">
                    <svg viewBox="0 0 32 32" aria-hidden="true">
                      <path d="M15 25H4V5h24v12M4 11h24M8 8h1m3 0h1M18 15l11 6-5 1 3 6-3 1-3-6-3 4z"/>
                    </svg>
                    <b id="hu-ed-online-label"></b><span id="hu-ed-online-note"></span>
                  </button>
                  <button type="button" id="hu-ed-team">
                    <svg viewBox="0 0 32 32" aria-hidden="true">
                      <path d="M6 5h5l3 7-4 3q2 5 7 7l3-4 7 3v5q0 3-4 3C13 28 4 19 3 9q0-4 3-4ZM19 10l3 3 7-8"/>
                    </svg>
                    <b id="hu-ed-team-label"></b><span id="hu-ed-team-note"></span>
                  </button>
                  <svg class="merge-path" viewBox="0 0 200 30" preserveAspectRatio="none" aria-hidden="true">
                    <path id="hu-ed-online-line" d="M48 0V5Q48 15 58 15H90Q100 15 100 25V30"/>
                    <path id="hu-ed-team-line" d="M152 0V5Q152 15 142 15H110Q100 15 100 25V30"/>
                  </svg>
                  <strong id="hu-ed-result" role="status"></strong>
                </div>
                <details id="hu-ed-match">
                  <summary>Warum zählt der Auftrag nur einmal?</summary>
                  <p>Beide Zusagen gehören zum Angebot B-042. Das System prüft die Nummer und ergänzt die zweite Bestätigung beim bestehenden Auftrag.</p>
                </details>
              </div>
              <div id="hu-ed-sales" role="group" aria-labelledby="hu-ed-question" hidden>
                <button type="button" id="hu-ed-decide"></button>
                <button type="button" id="hu-ed-alternative"></button>
              </div>
              <div class="request-fields" id="hu-ed-request" role="group" aria-label="Beispielanfrage für 24 Gäste" hidden>
                <label>Standort
                  <select id="hu-ed-city" required aria-describedby="hu-ed-effect">
                    <option value="berlin">Berlin</option>
                    <option value="">Stadt fehlt</option>
                  </select>
                </label>
                <label>Terminwunsch
                  <select id="hu-ed-date" required aria-describedby="hu-ed-effect">
                    <option>Donnerstag im März</option>
                    <option>Freitag im April</option>
                    <option value="">Termin fehlt</option>
                  </select>
                </label>
                <label id="hu-ed-allow"><input type="checkbox" id="hu-ed-opt-in" /> Werbemessung erlauben (freiwillig)</label>
                <button type="button" id="hu-ed-fail" hidden>Speicherfehler simulieren</button>
              </div>
              <details id="hu-ed-method" hidden>
                <summary>Wie wird die Anfrage gezählt?</summary>
                <p>Der Server bestätigt, dass die Anfrage gespeichert ist. Erst dann zählt sie. Die Vorgangsnummer verhindert, dass dieselbe Bestätigung zweimal zählt.</p>
                <p>Bei einer Anzeige kann der Server den Eingang mit Zustimmung an die Werbeplattform melden. Die Anfrage erreicht Berlin auch ohne diese Erlaubnis.</p>
              </details>
            </div>
            <div class="scene-example" aria-live="polite">
              <div class="eyebrow" id="hu-ed-context">Suchergebnis · Berlin</div>
              <strong id="hu-ed-message">„Kochevent für Firmen in Berlin“</strong>
              <p id="hu-ed-example">Gemeinsam kochen in Berlin. Menü, Ablauf und freie Termine für Teams entdecken.</p>
              <div id="hu-ed-balance" hidden>
                <svg viewBox="0 0 300 18" preserveAspectRatio="none" aria-hidden="true">
                  <defs>
                    <pattern id="hu-ed-hatch" width="6" height="6" patternUnits="userSpaceOnUse">
                      <path d="M-1 1l2-2M0 6l6-6M5 7l2-2" stroke="currentColor"/>
                    </pattern>
                  </defs>
                  <rect width="300" height="18" fill="url(#hu-ed-hatch)"/>
                  <rect id="hu-ed-fill" width="300" height="18"/>
                  <path d="M100 0v18M200 0v18"/>
                </svg>
                <div class="row split"><span>Auftragswert</span><b id="hu-ed-order-value"></b></div>
                <div class="row split"><span>Davon bezahlt</span><b id="hu-ed-portion"></b></div>
              </div>
              <div id="hu-ed-plan" hidden>
                <div class="seating">
                  <?php for ( $side = 0; $side < 2; $side++ ) : ?>
                    <svg viewBox="0 0 288 18" aria-hidden="true">
                      <?php for ( $seat = 0; $seat < 12; $seat++ ) : ?>
                        <g transform="translate(<?php echo (int) ( 12 + 24 * $seat ); ?> 9)">
                          <circle r="8"/>
                          <path d="M-4 0l3 3 5-6"/>
                        </g>
                      <?php endfor; ?>
                    </svg>
                    <?php if ( 0 === $side ) : ?>
                      <b id="hu-ed-seats"></b>
                    <?php endif; ?>
                  <?php endfor; ?>
                </div>
                <dl>
                  <div><dt>Auftragswert</dt><dd id="hu-ed-value"></dd></div>
                  <div><dt>Geld eingegangen</dt><dd id="hu-ed-paid"></dd></div>
                </dl>
                <div class="order-week">
                  <div class="row split">
                    <b id="hu-ed-occupancy"></b>
                    <span id="hu-ed-available"></span>
                  </div>
                  <ol id="hu-ed-evenings" aria-label="Berliner Beispielwoche">
                    <?php for ( $night = 0; $night < 4; $night++ ) : ?>
                      <li><span></span> <b></b></li>
                    <?php endfor; ?>
                  </ol>
                </div>
              </div>
              <ol id="hu-ed-receipt" aria-label="Weg der Beispielanfrage" hidden>
                <li>
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10 21 3l-6 18-4-7-8-4Zm8 4L21 3"/></svg>
                  <span>Formular</span><b id="hu-ed-attempts"></b>
                </li>
                <li>
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13 6 5h12l3 8v6H3Zm0 0h5l2 3h4l2-3h5"/></svg>
                  <span>Team Berlin</span><b id="hu-ed-inbox"></b>
                </li>
                <li>
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9h6l10-5v15L9 14H3Zm6 0v5H6l2 6h3l-2-6m12-5v5"/></svg>
                  <span>Werbeplattform</span><b id="hu-ed-reported"></b>
                </li>
              </ol>
            </div>
          </div>
          <section class="scene cashbook" id="hu-ed-cashbook" aria-labelledby="hu-ed-book-title" hidden>
            <div>
              <h2 id="hu-ed-book-title">Wie viel ist insgesamt eingegangen?</h2>
              <p id="hu-ed-impact" role="status"></p>
              <div class="payment-actions">
                <button type="button" id="hu-ed-course"></button>
                <button type="button" id="hu-ed-voucher"></button>
              </div>
            </div>
            <div>
              <table>
                <caption>Beispieltag · Alle Beträge</caption>
                <thead><tr><th scope="col">Vorgang</th><th scope="col">Eingang</th><th scope="col">Offen</th></tr></thead>
                <tbody>
                  <tr><th scope="row">Berlin <span>Firmenabend</span></th><td id="hu-ed-berlin-in"></td><td id="hu-ed-berlin-due"></td></tr>
                  <tr><th scope="row">Hamburg <span>Kochkurs</span></th><td id="hu-ed-course-in"></td><td id="hu-ed-course-due"></td></tr>
                  <tr><th scope="row">Hannover <span id="hu-ed-gift-state"></span></th><td id="hu-ed-gift-in"></td><td>0 €</td></tr>
                </tbody>
                <tfoot><tr><th scope="row">Summe</th><td id="hu-ed-total-in"></td><td id="hu-ed-total-due"></td></tr></tfoot>
              </table>
              <details>
                <summary>Wie entsteht die Summe?</summary>
                <p id="hu-ed-addition"></p>
                <p>Der Gutschein zählt beim Verkauf. Bei der Einlösung wird das Guthaben für einen Kurs verwendet.</p>
              </details>
            </div>
          </section>
          <div class="scene-actions row split">
            <button type="button" id="hu-ed-back" hidden>← Zurück</button>
            <button type="button" id="hu-ed-compare" hidden>Standorte vergleichen</button>
            <button type="button" class="next" id="hu-ed-forward">Zur Website →</button>
          </div>
          <details class="scenario">
            <summary>Was könnten <span id="hu-ed-budget-limit"><?php echo esc_html( number_format( $demo_ad_budget, 0, ',', '.' ) ); ?> €</span> Werbung bringen?</summary>
            <p>Bei 50 € pro passender Anfrage ergeben sich <span id="hu-ed-low"><?php echo (int) intdiv( $demo_ad_budget, 50 ); ?></span> Anfragen, bei 30 € sind es <span id="hu-ed-high"><?php echo (int) intdiv( $demo_ad_budget, 30 ); ?></span>. Das ist eine Beispielrechnung. Wie viele Firmen buchen, hängt auch vom Angebot und von freien Terminen ab.</p>
            <button type="button" id="hu-ed-try-budget">Im Berlin-Test nachrechnen →</button>
          </details>
        </section>
        <section class="demo-content" data-page="0" hidden>
          <div class="eyebrow">Zielbild · Vier Städte, eine Marke</div>
          <h1>Vom ersten Klick <em>an die Tafel.</em></h1>
          <div class="row split">
            <div class="choice" aria-label="Geschäftsfall">
              <button type="button" data-c="0"></button><button type="button" data-c="1"></button
              ><button type="button" data-c="2"></button>
            </div>
            <label class="switcher"><input type="checkbox" id="hu-ed-consent" />Werbeeinwilligung im Beispiel</label>
          </div>
          <div class="stage">
            <svg class="wires" aria-hidden="true" viewBox="0 0 900 300" preserveAspectRatio="none">
              <path class="wire" d="M148 80V220H260Q290 220 310 201L590 98Q610 80 640 80H750V220" />
              <path d="M139 144l9 10 9-10m584 0 9 10 9-10" fill="none" stroke="#f6cb83" stroke-width="2" />
            </svg>
            <div class="art" aria-hidden="true"></div>
            <button type="button" class="node" data-n="0"></button>
            <button type="button" class="node" data-n="1"></button>
            <button type="button" class="node" data-n="2"></button>
            <button type="button" class="node" data-n="3"></button>
          </div>
          <div class="insight">
            <div aria-live="polite">
              <div class="eyebrow" id="hu-ed-role"></div>
              <h2 id="hu-ed-title"></h2>
              <p id="hu-ed-note"></p>
            </div>
            <button type="button" class="next" id="hu-ed-next"></button>
          </div>
        </section>
        <section class="demo-content" data-page="1" hidden>
          <div class="eyebrow" id="hu-ed-dashkind">Zielbild · Frei erfundene Beispiele</div>
          <h1 id="hu-ed-dashhead">Was braucht <em>dein Team?</em></h1>
          <div class="choice">
            <button type="button" id="hu-ed-day">Beispieltag</button
            ><button type="button" id="hu-ed-real">Beispielvergleich</button>
          </div>
          <div id="hu-ed-demo">
            <div class="cash" aria-live="polite">
              <div><span id="hu-ed-in"></span>Geldeingang</div>
              <div><span id="hu-ed-due"></span>Offene Zahlungen</div>
              <div><span id="hu-ed-deals"></span>Bestätigte Aufträge</div>
            </div>
            <section class="ledger" aria-labelledby="hu-ed-case-heading">
              <div class="row split">
                <button type="button" id="hu-ed-return">← Zur Tafel</button>
                <button type="button" id="hu-ed-review">Werbung planen →</button>
              </div>
              <div class="row split">
                <h2 id="hu-ed-case-heading">Firmenabend in Berlin</h2>
                <span class="sub" id="hu-ed-origin">Anfrage B-042 · 24 Gäste · Beispiel</span>
              </div>
              <ol class="case-steps" aria-label="Stand der Anfrage">
                <li>Anfrage</li><li>Angebot</li><li>Auftrag</li><li>Rechnung</li><li>Bezahlt</li>
              </ol>
              <div aria-live="polite">
                <b id="hu-ed-case-status"></b>
                <p id="hu-ed-case-text"></p>
              </div>
              <div class="row case-actions">
                <button class="next" type="button" id="hu-ed-case-next"></button>
                <button type="button" id="hu-ed-case-alt"></button>
                <button type="button" id="hu-ed-case-lost"></button>
                <button type="button" id="hu-ed-case-restart">Berlin zurücksetzen</button>
              </div>
              <details>
                <summary>Wie wird das automatisch erfasst?</summary>
                <p>Der Eingang legt einmalig einen Vorgang an. Angebot und Rechnung behalten seine Nummer.
                   Eine verbindliche Online-Annahme oder ein Klick nach der Zusage zählt den Auftrag genau einmal.
                   Die Buchhaltung bestätigt den Geldeingang getrennt. Nur eine eindeutig zugeordnete Zahlung über den
                   ganzen offenen Betrag schließt die Rechnung. Teilzahlungen verringern den Restbetrag.</p>
              </details>
            </section>
            <div class="ledger">
              <div class="activity">
                <div><b>Hamburg</b><span class="sub">Kochkurs</span></div>
                <div id="hu-ed-d1"></div>
                <button type="button" data-a="1"></button>
              </div>
              <div class="activity">
                <div><b>Hannover</b><span class="sub">Gutschein</span></div>
                <div id="hu-ed-d2"></div>
                <button type="button" data-a="2"></button>
              </div>
              <div class="activity">
                <div><b>Bremen</b><span class="sub">Firmenanfrage</span></div>
                <div id="hu-ed-d3"></div>
                <button type="button" data-a="3"></button>
              </div>
            </div>
            <div class="callout" id="hu-ed-journal" aria-live="polite"></div>
            <p class="footnote">
              Vier fiktive Vorgänge zum Ausprobieren. Alle Klicks bleiben in dieser Vorschau. Beträge sind frei gewählt. Die Übersicht zeigt Geldbewegungen
              und offene Zahlungen, keine Umsatzberechnung.
            </p>
          </div>
          <div id="hu-ed-actual" hidden>
            <div class="boards">
              <div class="panel">
                <h2>Anfragen über zwei Formulare</h2>
                <div class="row sub">
                  <span><i class="key year1"></i>2025</span><span><i class="key year2"></i>2026</span
                  ><span>Alle vier Städte · August bis November</span>
                </div>
                <div id="hu-ed-bars"></div>
                <p class="footnote">
                  Fiktive Monatswerte für zwei Formulare. Ein zusätzliches Anfragefenster ist in beiden Reihen
                  ausgeblendet.
                </p>
              </div>
              <div class="side">
                <div class="eyebrow">November · Teilbestand</div>
                <div class="big">80 → 40</div>
                <p>
                  Die zwei Formulare zeigen 40 Anfragen weniger als im Vorjahr. Ob insgesamt weniger Gäste angefragt
                  haben, bleibt offen.
                </p>
                <hr />
                <h2>Was die Zahlen offenlassen</h2>
                <p>
                  Kämen im zweiten November weitere 40 Anfragen über das neue Fenster dazu, läge die Gesamtzahl wieder
                  bei 80. Deshalb alle Wege erfassen und doppelte Eingänge prüfen.
                </p>
              </div>
            </div>
            <div class="callout">
              <b>Im künftigen Tagesbericht</b> · Je Stadt getrennt sehen, wie viele Anfragen eingegangen, beantwortet,
              angeboten und gebucht sind. Kurskäufe und Gutscheine aus dem Shop stehen daneben. Firmenrechnungen
              zählen separat.
            </div>
          </div>
        </section>
        <section class="demo-content venues" data-page="4" aria-labelledby="hu-ed-venue-title" hidden>
          <div class="row split">
            <div class="eyebrow" id="hu-ed-week"></div>
            <button type="button" id="hu-ed-reset-week">Woche zurücksetzen ↺</button>
          </div>
          <h1 id="hu-ed-venue-title" tabindex="-1">Wo ist noch <em>ein Abend frei?</em></h1>
          <p id="hu-ed-booking-note"></p>
          <p class="week-guide" id="hu-ed-week-guide"></p>
          <div class="week-grid">
            <div class="week-head" aria-hidden="true">
              <span>Standort</span>
              <span>Di <b></b></span><span>Mi <b></b></span><span>Do <b></b></span><span>Fr <b></b></span>
              <span>Auslastung</span>
            </div>
            <?php
            $venue_sketches = [
                'Berlin'   => 'M1 39h62M3 38V25h7v-5h6v18m2 0V26h12v12M34 38l2-20m2 0 2 20M37 1v10m-4 4a4 4 0 1 0 8 0 4 4 0 1 0-8 0m0 0h8m-8 5h8M46 38V25h14v13M44 25h18l-9-5zM50 29v8m6-8v8',
                'Hamburg'  => 'M2 36q5-3 10 0t10 0 10 0 10 0 10 0 10 0M7 32V11q14 15 24 4t16-4 10-8v29ZM7 22h50M13 25v4m6-4v4m6-4v4m6-4v4m6-4v4m6-4v4m6-4v4M2 40h60',
                'Hannover' => 'M2 39h60M6 38V23l5-9 5 9v15m-10-15h10m32 15V23l5-9 5 9v15m-10-15h10M16 27h32M21 38V22h22v16M23 22Q23 12 32 8q9 4 9 14M32 2v6M28 38v-5a4 4 0 0 1 8 0v5M11 28v4m42-4v4',
                'Bremen'   => 'M1 39h62M4 38V18h54v20M4 18l6-10h14l7-6 7 6h14l6 10M23 18l8-11 8 11M2 25h58M8 38v-6a4 4 0 0 1 8 0v6m5 0v-6a4 4 0 0 1 8 0v6m5 0v-6a4 4 0 0 1 8 0v6m5 0v-6a4 4 0 0 1 8 0v6M10 21h9m7 0h10m7 0h9',
            ];
            foreach ( $venue_sketches as $venue_name => $sketch ) :
                ?>
              <div class="week-row" role="group" aria-label="<?php echo esc_attr( $venue_name ); ?>">
                <h2>
                  <svg aria-hidden="true" viewBox="0 0 64 42"><path d="<?php echo esc_attr( $sketch ); ?>"/></svg>
                  <?php echo esc_html( $venue_name ); ?>
                </h2>
                <?php for ( $evening = 0; $evening < 4; $evening++ ) : ?>
                  <button type="button" class="evening">
                    <small aria-hidden="true"></small>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M12 5v14"/></svg>
                    <span></span>
                  </button>
                <?php endfor; ?>
                <div class="load"><b></b><span></span></div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="week-key">
            <span>＋ Frei</span><span>✓ Belegt</span>
            <span><svg viewBox="0 0 24 24" aria-hidden="true"><path id="hu-ed-setting" d="M12 6a5 6 0 1 1 0 12 5 6 0 1 1 0-12ZM2 3v5q2 3 4 0V3M4 3v18M21 21V3q-3 2-2 10h2"/></svg>Firmenabend für 24</span>
          </div>
          <div class="week-feedback" role="status" aria-atomic="true">
            <strong id="hu-ed-free"></strong>
            <p id="hu-ed-consequence"></p>
          </div>
          <details>
            <summary>Wie wird die Auslastung berechnet?</summary>
            <p>Je Stadt zählen vier mögliche Firmenabende für je eine Gruppe. Drei belegte Abende von vier ergeben 75 % Auslastung. Die Gästezahl und die Zahlung ändern daran nichts.</p>
            <p>Die übrigen Termine sind frei veränderbare Beispiele. Sie haben keinen Einfluss auf die Aufträge und Zahlungen im Dashboard.</p>
          </details>
          <div class="row split">
            <button type="button" id="hu-ed-back-to-story">← Zurück zur Tafel</button>
            <button type="button" class="next" id="hu-ed-plan-ads">Zum Berlin-Test →</button>
          </div>
        </section>
        <section class="demo-content planning" data-page="2" aria-labelledby="hu-ed-review-title" hidden>
          <div class="eyebrow">Berlin · Geschäftsführung · Beispieldaten</div>
          <h1 id="hu-ed-review-title" tabindex="-1">Reicht es für <em>die nächste Runde?</em></h1>
          <p id="hu-ed-capacity"></p>
          <fieldset id="hu-ed-replan" hidden>
            <legend>Welchen freien Abend wollen wir bewerben?</legend>
            <div class="ad-dates">
              <?php for ( $hu_day = 0; $hu_day < 4; $hu_day++ ) : ?>
                <label>
                  <input type="radio" name="hu-ed-ad-date" />
                  <span><b></b><small></small></span>
                </label>
              <?php endfor; ?>
            </div>
            <p id="hu-ed-selection" role="status"></p>
          </fieldset>
          <div class="boards">
            <div class="panel">
              <div class="eyebrow">Werbung · Zwei Wochen Rückblick</div>
              <label class="rowlabel" for="hu-ed-budget">Werbeausgaben <output id="hu-ed-spend"></output></label>
              <input id="hu-ed-budget" type="range" min="100" max="<?php echo (int) $demo_ad_budget; ?>" step="50" value="600" />
              <label class="rowlabel" for="hu-ed-count">Passende Anfragen <output id="hu-ed-val"></output></label>
              <input id="hu-ed-count" type="range" min="0" max="50" value="12" />
              <label class="rowlabel" for="hu-ed-orders">Davon gebucht <output id="hu-ed-won"></output></label>
              <input id="hu-ed-orders" type="range" min="0" max="12" value="2" />
              <div class="sub" id="hu-ed-threshold"></div>
              <div class="mark" id="hu-ed-mark" aria-hidden="true"></div>
              <div class="row split sub"><span>0</span><span>50 Anfragen</span></div>
              <label class="check"
                ><input type="checkbox" id="hu-ed-proof" />Anfrage kommt an, Einwilligung und Erfolgsmessung sind
                geprüft.</label
              >
              <label class="check"
                ><input type="checkbox" id="hu-ed-slots" />Freie Termine und Zuständigkeit sind bestätigt.</label
              >
              <button type="button" id="hu-ed-check-week"></button>
            </div>
            <div class="side" aria-live="polite">
              <div class="eyebrow">Kosten je passender Anfrage</div>
              <div class="big" id="hu-ed-price"></div>
              <p id="hu-ed-band"></p>
              <hr />
              <div class="eyebrow">Werbekosten je Auftrag</div>
              <div class="big" id="hu-ed-order-price"></div>
              <p id="hu-ed-yield"></p>
              <hr />
              <h2 id="hu-ed-status"></h2>
              <p id="hu-ed-action"></p>
            </div>
          </div>
          <section class="allocation" aria-labelledby="hu-ed-choice-title">
            <div class="row split">
              <div>
                <div class="eyebrow" id="hu-ed-envelope"></div>
                <h2 id="hu-ed-choice-title" tabindex="-1">Was planen wir für Berlin?</h2>
              </div>
              <div class="row" role="group" aria-labelledby="hu-ed-choice-title">
                <button type="button" id="hu-ed-hold" aria-pressed="false">Pausieren</button>
                <button type="button" id="hu-ed-invest" aria-pressed="false" aria-describedby="hu-ed-action"></button>
              </div>
            </div>
            <svg class="budget-line" viewBox="0 0 300 10" preserveAspectRatio="none" aria-hidden="true">
              <defs>
                <pattern id="hu-ed-reserve" patternUnits="userSpaceOnUse" width="5" height="5">
                  <rect width="5" height="5"/>
                  <path d="M-1 1l2-2M0 5l5-5M4 6l2-2"/>
                </pattern>
              </defs>
              <path d="M0 5H300"/>
              <path id="hu-ed-committed"/>
              <path id="hu-ed-spent"/>
            </svg>
            <div class="allocation-key">
              <span>Ausgegeben <b id="hu-ed-used"></b></span>
              <span>Geplant <b id="hu-ed-planned"></b></span>
              <span>Übrig <b id="hu-ed-left"></b></span>
            </div>
            <div class="brief" role="status" aria-atomic="true">
              <h3 id="hu-ed-brief-title"></h3>
              <p id="hu-ed-brief-note"></p>
              <div id="hu-ed-variants" hidden>
                <b>„Heute kocht das ganze Büro.“</b>
                <p id="hu-ed-copy-a"></p>
                <p id="hu-ed-copy-b"></p>
              </div>
            </div>
            <details>
              <summary>Wie kommt die Empfehlung zustande?</summary>
              <p>Der Rückblick endet vor der Anfrage B-042. Diese verändert nur die Belegung bei Zusage. Eine Anfrage passt, wenn die Firma erreichbar ist, der Zeitraum feststeht und die Gruppe Platz hat. Erst die Zusage zählt als Auftrag. Wir teilen die Werbeausgaben durch die Zahl der passenden Anfragen oder der Aufträge.</p>
              <p>Im Beispiel prüfen wir bei 30 bis 50 € je Anfrage und mindestens einem Auftrag eine weitere Runde. Ob sie sich lohnt, hängt auch von den Kosten des Abends ab.</p>
              <p>Wir planen höchstens 300 € vom Rest des Testbudgets ein. Beide Anzeigen bekommen gleich viel Geld. Nur die zweite Zeile ändert sich. Die Planung löst keine Werbung aus.</p>
            </details>
            <div class="row split">
              <button type="button" id="hu-ed-resume">← Zum Firmenabend</button>
              <button type="button" id="hu-ed-revisit">Standorte vergleichen →</button>
            </div>
          </section>
        </section>
        <div class="foot">
          <div class="row split">
            <span>Interaktiver Entwurf · Keine Live-Daten</span
            ><button type="button" id="hu-ed-source" aria-expanded="false" aria-controls="hu-ed-notes">
              Zur Simulation ＋
            </button>
          </div>
          <div id="hu-ed-notes" hidden>
            <ul>
              <li>
                <b>Abläufe</b> · Die dargestellte Automatisierung ist ein Vorschlag. Es werden weder Nachrichten
                verschickt noch Käufe oder Buchungen ausgelöst.
              </li>
              <li>
                <b>Dashboard</b> · Alle Fälle, Zeitreihen und Geldbeträge sind Beispiele. Es werden keine Kundendaten
                geladen.
              </li>
              <li>
                <b>Berlin-Test</b> · Die Regler verändern nur das Rechenbeispiel. Die
                Häkchen simulieren eine Prüfung und geben kein Geld frei.
              </li>
            </ul>
          </div>
        </div>
    </fieldset>
    <section id="hu-event-summary">
        <h2>Wie geht es weiter?</h2>
        <p>Vom ersten Klick an die Tafel. Im Beispiel findet eine Firma über die Suche oder eine Anzeige einen Kochabend in Berlin. Sie fragt für 24 Gäste an.</p>
        <ul>
            <li>Firmenabend · Nur eine gespeicherte Anfrage zählt. Auch ohne Werbeeinwilligung erreicht sie den Standort. Das Team bestätigt den Auftrag. Die Buchhaltung prüft die Zahlung separat.</li>
            <li>Kurs · Erst nach dem Zahlungseingang wird die Buchung bestätigt.</li>
            <li>Gutschein · Die Einlösung erzeugt keinen zweiten Geldeingang.</li>
        </ul>
        <p>Für die interaktive Ansicht ist JavaScript erforderlich.</p>
    </section>
<?php endif; ?>
</main>
<?php get_footer(); ?>
