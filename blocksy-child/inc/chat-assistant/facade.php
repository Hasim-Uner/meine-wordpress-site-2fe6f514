<?php
/**
 * Chat facade: the launcher plus the footer entry ([data-hu-chat-open]), no
 * AI request before the first message. The launcher shows the page's opening
 * question and shrinks to its round symbol once the visitor reads on. While the footer is visible the
 * launcher steps aside so it never covers footer links; on phones it also yields to
 * links, buttons and form fields underneath. Hover/focus can preload chat-assistant.css
 * and the chat-assistant.js module. Visitors in `preview` mode: administrators
 * only; `live`: everyone.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Routes where the assistant never appears. */
function hu_chat_facade_allowed_here(): bool {
	if ( is_admin() || is_customize_preview() || is_feed() || is_embed() || wp_doing_ajax() ) {
		return false;
	}
	if ( is_page( [ 'datenschutz', 'impressum' ] ) ) {
		return false;
	}
	if ( function_exists( 'hu_get_noindex_nofollow_slugs' ) && is_page( hu_get_noindex_nofollow_slugs() ) ) {
		return false;
	}
	if ( function_exists( 'hu_get_noindex_nofollow_templates' ) && is_page_template( hu_get_noindex_nofollow_templates() ) ) {
		return false;
	}
	return true;
}

/**
 * Greeting and entry points by page family. Each entry names a situation in
 * the visitor's words; it either sends a message (`send`) or opens a link
 * (`href`). The band shows three of them (hu_chat_entries()); the call is
 * always one tap away at the end of the line.
 *
 * @return array{greeting: string, chips: array<int, array<string, string>>, form?: string}
 */
function hu_chat_intro( string $path ): array {
	$costs = [ 'label' => 'Was kostet das?', 'send' => 'Was kostet das ungefähr, und wovon hängt der Preis ab?' ];

	if ( 0 === strpos( $path, '/whitelabel-retainer/' ) ) {
		return [
			'greeting' => 'Was liegt bei euch auf dem Tisch?',
			'chips'    => [
				[ 'label' => 'Eine Aufgabe für einen Kunden', 'send' => 'Wir haben eine konkrete Aufgabe für einen Kunden und suchen Umsetzung.' ],
				[ 'label' => 'Erst mal klein testen', 'send' => 'Wir möchten erst mit einer kleinen Aufgabe testen. Wie läuft das ab?' ],
				[ 'label' => 'Wie bleibt der Kunde bei uns?', 'send' => 'Wie ist geregelt, dass unser Kunde bei uns bleibt?' ],
			],
			// The agency form lives on this route; agencies are addressed as „ihr“.
			'form'     => 'ihr',
		];
	}
	if ( 0 === strpos( $path, '/kontakt/' ) ) {
		return [
			'greeting' => 'Noch eine Frage vorab?',
			'chips'    => [
				[ 'label' => 'Was passiert nach der Anfrage?', 'send' => 'Was passiert, nachdem ich eine Anfrage geschickt habe?' ],
				[ 'label' => 'Passt mein Vorhaben überhaupt?', 'send' => 'Ich bin nicht sicher, ob mein Vorhaben zu Haşim passt.' ],
				$costs,
			],
		];
	}

	$family = [
		'greeting' => 'Wo hakt es gerade?',
		'chips'    => [
			[ 'label' => 'Zu wenige Anfragen', 'icon' => 'inbox', 'send' => 'Über unsere Website kommen zu wenige Anfragen.' ],
			[ 'label' => 'Neue Website planen', 'icon' => 'site', 'send' => 'Wir brauchen eine neue Website.' ],
			[ 'label' => 'Was bringt meine Werbung?', 'icon' => 'chart', 'send' => 'Wir sehen nicht, welche Werbung uns Anfragen bringt.' ],
			$costs,
		],
	];
	if ( preg_match( '#solar|waermepumpe|checkfox|aroundhome|leadgenerierung#', $path ) ) {
		$family = [
			'greeting' => 'Woher kommen Ihre Anfragen heute?',
			'chips'    => [
				[ 'label' => 'Wir kaufen Leads', 'send' => 'Wir kaufen unsere Leads bei Portalen.' ],
				[ 'label' => 'Wir schalten eigene Werbung', 'send' => 'Wir schalten eigene Werbung für Solar oder Wärmepumpen.' ],
				[ 'label' => 'Fast nur über Empfehlungen', 'send' => 'Unsere Anfragen kommen fast nur über Empfehlungen.' ],
				[ 'label' => 'Zum kostenlosen Marktcheck', 'href' => home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' ), 'track' => 'chat_marktcheck' ],
			],
		];
	} elseif ( preg_match( '#tracking#', $path ) ) {
		$family = [
			'greeting' => 'Was möchten Sie wissen können?',
			'chips'    => [
				[ 'label' => 'Welche Werbung Anfragen bringt', 'send' => 'Wir möchten sehen, welche Werbung uns Anfragen bringt.' ],
				[ 'label' => 'Warum unsere Zahlen nicht stimmen', 'send' => 'Wir messen schon, aber die Zahlen passen nicht zusammen.' ],
				$costs,
			],
		];
	} elseif ( preg_match( '#performance-marketing|meta-ads#', $path ) ) {
		$family = [
			'greeting' => 'Wie läuft Ihre Werbung heute?',
			'chips'    => [
				[ 'label' => 'Sie läuft, bringt aber zu wenig', 'send' => 'Wir schalten Anzeigen, aber es kommen zu wenige Anfragen.' ],
				[ 'label' => 'Wir fangen gerade erst an', 'send' => 'Wir möchten mit Anzeigen anfangen. Was braucht es zuerst?' ],
				$costs,
			],
		];
	} elseif ( preg_match( '#wartung|uebernehmen#', $path ) ) {
		$family = [
			'greeting' => 'Was braucht Ihre Website?',
			'chips'    => [
				[ 'label' => 'Jemanden, der sie übernimmt', 'send' => 'Wir suchen jemanden, der unsere bestehende Website übernimmt.' ],
				[ 'label' => 'Laufende Wartung', 'send' => 'Wir suchen laufende Wartung für unsere WordPress-Website.' ],
				$costs,
			],
		];
	} elseif ( preg_match( '#woocommerce#', $path ) ) {
		$family = [
			'greeting' => 'Was soll Ihr Shop schaffen?',
			'chips'    => [
				[ 'label' => 'Mehr Bestellungen', 'send' => 'Unser Shop läuft, bringt aber zu wenige Bestellungen.' ],
				[ 'label' => 'Wir planen einen neuen Shop', 'send' => 'Wir planen einen neuen Shop oder einen Relaunch.' ],
				$costs,
			],
		];
	} elseif ( preg_match( '#website-erstellen|landingpage|webdesign#', $path ) ) {
		$family = [
			'greeting' => 'Was soll die neue Seite erreichen?',
			'chips'    => [
				[ 'label' => 'Mehr passende Anfragen', 'send' => 'Die neue Seite soll uns mehr passende Anfragen bringen.' ],
				[ 'label' => 'Die alte Website ablösen', 'send' => 'Unsere bestehende Website ist veraltet und soll ersetzt werden.' ],
				[ 'label' => 'Landingpage oder ganze Website?', 'send' => 'Brauchen wir eine Landingpage oder eine ganze Website?' ],
				$costs,
			],
		];
	}
	return $family;
}

/** Three entries at most; the free Marktcheck keeps its place on energy pages. */
function hu_chat_entries( array $chips ): array {
	$last = end( $chips );
	return 'chat_marktcheck' === ( $last['track'] ?? '' )
		? array_merge( array_slice( $chips, 0, min( 2, count( $chips ) - 1 ) ), [ $last ] )
		: array_slice( $chips, 0, 3 );
}

function hu_chat_asset_url( string $relative ): string {
	$path    = get_stylesheet_directory() . '/assets/' . $relative;
	$version = function_exists( 'hu_get_asset_version' ) ? hu_get_asset_version( $path ) : (string) filemtime( $path );
	return add_query_arg( 'ver', $version, get_stylesheet_directory_uri() . '/assets/' . $relative );
}

function hu_chat_render_facade(): void {
	if ( ! hu_chat_visitor_allowed() || ! hu_chat_facade_allowed_here() ) {
		return;
	}
	$path   = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
	$path   = hu_chat_normalize_page( '' !== $path ? $path : '/' );
	$intro  = hu_chat_intro( $path );
	$urls   = hu_chat_booking_urls();
	$config = [
		'endpoint' => rest_url( 'nexus/v1/chat/messages' ),
		'handover' => rest_url( 'nexus/v1/chat/handover' ),
		'slots'    => rest_url( 'nexus/v1/chat/slots' ),
		'book'     => rest_url( 'nexus/v1/chat/booking' ),
		'calendar' => [ 'projekt' => $urls['general'], 'agentur' => $urls['agency'] ],
		// Cookie requests need the REST nonce; anonymous pages stay cacheable without one.
		'nonce'    => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
		'css'      => hu_chat_asset_url( 'css/chat-assistant.css' ),
		'js'       => hu_chat_asset_url( 'js/chat-assistant.js' ),
		'privacy'  => home_url( '/datenschutz/#ki-chat' ),
		'termin'   => home_url( '/datenschutz/#terminbuchung' ),
		'page'     => $path,
		'intro'    => array_merge( $intro, [ 'chips' => hu_chat_entries( $intro['chips'] ) ] ),
		'booking'  => array_values( array_unique( $urls ) ),
		'contact'  => hu_get_contact_email(),
		'kontakt'  => function_exists( 'nexus_get_contact_url' ) ? nexus_get_contact_url() : home_url( '/kontakt/' ),
		'promise'  => hu_response_promise( 'value' ),
		'projects' => home_url( '/referenzen/' ),
		'preview'  => 'preview' === hu_chat_config()['mode'],
	];
	?>
<div class="hu-chat" hidden data-hu-chat="<?php echo esc_attr( wp_json_encode( $config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?>">
	<button type="button" class="hu-chat__orb tafel tafel--chat" aria-label="<?php echo esc_attr( $config['intro']['greeting'] . ' Argos fragen, KI-Assistent öffnen' ); ?>" aria-expanded="false" aria-controls="hu-chat-bar" data-track-action="chat_open" data-track-category="engagement" data-track-section="chat_orb">
		<span class="hu-chat__face"><svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true" focusable="false"><path d="M9 5h14a6 6 0 0 1 6 6v7a6 6 0 0 1-6 6h-6.2L10.6 29a.9.9 0 0 1-1.5-.7V24A6 6 0 0 1 3 18v-7a6 6 0 0 1 6-6z" fill="currentColor"/><g class="hu-chat__eyes"><rect x="10.4" y="11" width="3.2" height="7" rx="1.6"/><rect x="18.4" y="11" width="3.2" height="7" rx="1.6"/></g></svg></span>
		<span class="hu-chat__label"><strong><?php echo esc_html( $config['intro']['greeting'] ); ?></strong><small>Argos fragen, KI-Assistent</small></span>
	</button>
</div>
<style>
.hu-chat{--knopf:64px;position:fixed;right:max(var(--s2),env(safe-area-inset-right));bottom:calc(max(var(--s1),env(safe-area-inset-bottom)) + max(var(--hu-sticky-cta-h,0px),var(--hu-chat-keyboard,0px)));z-index:9001;font-family:var(--serif)}
.hu-chat__orb.tafel{display:flex;align-items:center;min-width:var(--knopf);height:var(--knopf);padding:0 5px;border:1px solid var(--haar);border-radius:calc(var(--knopf)/2);color:var(--tinte);font:inherit;text-align:left;cursor:pointer;box-shadow:0 14px 34px -12px color-mix(in srgb,var(--papier) 70%,transparent);transition:transform var(--t-norm,.2s) var(--ease-aus,ease),border-color var(--t-norm,.2s) ease,opacity var(--t-norm,.2s) ease,visibility var(--t-norm,.2s)}
.hu-chat__face{flex:none;display:grid;place-items:center;width:calc(var(--knopf) - 12px);height:calc(var(--knopf) - 12px);border-radius:50%;background:var(--stempel);color:var(--papier)}
.hu-chat__eyes{fill:var(--stempel);transform-box:fill-box;transform-origin:center;animation:hu-chat-blink 3.2s ease-in-out 1s 2}
.hu-chat__orb:hover .hu-chat__eyes{animation:hu-chat-blink .9s ease-in-out}
.hu-chat__label{display:grid;gap:2px;max-height:100%;max-width:min(20rem,calc(100vw - var(--knopf) - 2.5rem));padding:0 17px 0 12px;overflow:hidden;line-height:1.2;white-space:nowrap;transition:max-width var(--t-norm,.2s) var(--ease-aus,ease),padding var(--t-norm,.2s) var(--ease-aus,ease),opacity var(--t-norm,.2s) ease}
.hu-chat__label strong,.hu-chat__label small{overflow:hidden;text-overflow:ellipsis}
.hu-chat__label strong{color:var(--tinte);font-size:clamp(.8125rem,3.6vw,1rem);font-weight:600}
.hu-chat__label small{font-size:.8rem;color:var(--grau)}
.hu-chat.is-compact .hu-chat__orb:not(:focus-visible) .hu-chat__label{max-width:0;padding-inline:0;opacity:0}
@media (hover:hover){.hu-chat.is-compact .hu-chat__orb:hover .hu-chat__label{max-width:min(20rem,calc(100vw - var(--knopf) - 2.5rem));padding:0 17px 0 12px;opacity:1}}
@media (max-width:767px){.hu-chat{--knopf:56px}}
@media (max-width:359px){.hu-chat__label strong{font-size:.8125rem;white-space:normal}}
@keyframes hu-chat-blink{0%,86%,100%{transform:scaleY(1)}93%{transform:scaleY(.1)}}
.hu-chat.is-docked:not(.is-open) .hu-chat__orb{opacity:0;visibility:hidden;transform:translateY(8px)}
.hu-chat.is-yielding:not(.is-open) .hu-chat__orb:not(:focus-visible){opacity:0;pointer-events:none;transform:translateY(8px)}
.hu-chat__orb:hover{transform:translateY(-2px);border-color:var(--grau)}
.hu-chat button:focus-visible{outline:2px solid var(--stempel);outline-offset:4px}
.hu-chat.is-open .hu-chat__orb,.hu-chat [hidden]{display:none!important}
@media (prefers-reduced-motion:reduce){.hu-chat__orb.tafel,.hu-chat__label{transition:none}.hu-chat__orb .hu-chat__eyes,.hu-chat__orb:hover .hu-chat__eyes{animation:none}}
@media print{.hu-chat{display:none}}
</style>
<script>
(()=>{const root=document.querySelector('[data-hu-chat]');if(!root)return;const cfg=JSON.parse(root.dataset.huChat);root.hidden=false;const orb=root.querySelector('.hu-chat__orb');let loading;
const load=()=>loading||(loading=new Promise((ok,fail)=>{const l=document.createElement('link');l.rel='stylesheet';l.href=cfg.css;l.onload=ok;l.onerror=fail;document.head.appendChild(l)}).then(()=>import(cfg.js)).then(m=>m.mount(root,cfg)).catch(e=>{loading=null;throw e}));
const warm=()=>{load().catch(()=>{})};orb.addEventListener('pointerenter',warm,{once:true});orb.addEventListener('focus',warm,{once:true});
const open=from=>{load().then(c=>c.open({returnTo:from})).catch(()=>{location.href=from.href||'mailto:'+cfg.contact})};
orb.addEventListener('click',()=>open(orb));
// Footer entry: a real link to the form, enhanced into the chat.
document.querySelectorAll('[data-hu-chat-open]').forEach(link=>{link.addEventListener('pointerenter',warm,{once:true});link.addEventListener('focus',warm,{once:true});link.addEventListener('click',e=>{e.preventDefault();open(link)})});
// Keep the mobile homepage introduction clear of the launcher. A footer with its
// own chat entry hides it too; any other footer leaves it a free corner and only
// gets the round symbol without the question.
if(!('IntersectionObserver' in window))return;
const footer=document.querySelector('footer.fuss, #colophon, footer[role="contentinfo"]');
const hero=document.querySelector('[data-st-home] [data-st-hero]');
const entry=footer?.querySelector('[data-hu-chat-open]');
const compact=matchMedia('(max-width: 767px)');
const visible=new Set();
// The question shows for one screen of reading, and once more in the last third.
let from=null,tick=0;const wide=new Set();
const size=()=>{tick=0;
  if(from===null&&!root.classList.contains('is-docked'))from=scrollY;
  const late=(document.documentElement.scrollHeight-innerHeight)*.66;
  const reading=(from===null||scrollY-from<innerHeight*.9)||(scrollY>late&&scrollY<late+innerHeight*.9);
  root.classList.toggle('is-compact',!reading||wide.size>0||visible.has(footer));
};
addEventListener('scroll',()=>{tick||=requestAnimationFrame(size)},{passive:true});
const dock=()=>{root.classList.toggle('is-docked',(entry&&visible.has(footer))||(compact.matches&&visible.has(hero)));size()};
const observer=new IntersectionObserver(entries=>{
  for(const entry of entries){
    if(entry.isIntersecting)visible.add(entry.target);else visible.delete(entry.target);
  }
  dock();
});
if(footer)observer.observe(footer);
if(hero){
  visible.add(hero);
  dock();
  observer.observe(hero);
  compact.addEventListener('change',dock);
}
// Whatever can be tapped or typed into comes first: under the question the launcher
// shrinks, under the round symbol it yields on phones. It stays in the tab order;
// keyboard focus brings it back.
const orbLabel=orb.querySelector('.hu-chat__label');
const under=new Set();let zone='',zones=[];
const give=()=>{const a=document.activeElement;root.classList.toggle('is-yielding',compact.matches&&(under.size>0||(!root.contains(a)&&!!a?.matches('input,textarea,select'))));size()};
const watch=()=>{
  const box=root.getBoundingClientRect(),d=compact.matches?56:64;
  // Each observer root is shrunk to the box the launcher takes up.
  const margin=w=>[d-box.bottom,box.right-document.documentElement.clientWidth,box.bottom-innerHeight,w-box.right].map(v=>Math.round(v)+'px').join(' ');
  const next=margin(d)+'|'+margin(d+Math.max(orbLabel.scrollWidth,180));
  if(next===zone)return;
  zone=next;zones.forEach(o=>o.disconnect());zones=[];under.clear();wide.clear();
  zones=next.split('|').map((rootMargin,i)=>new IntersectionObserver(entries=>{
    const set=i?wide:under;
    for(const entry of entries){
      if(entry.isIntersecting)set.add(entry.target);else set.delete(entry.target);
    }
    give();
  },{rootMargin}));
  document.querySelectorAll('a[href],button,input,select,textarea,summary,label').forEach(el=>{if(!root.contains(el))zones.forEach(o=>o.observe(el))});
};
watch();
addEventListener('resize',watch,{passive:true});
// Sticky CTA bars lift the launcher through --hu-sticky-cta-h on <body>.
new MutationObserver(watch).observe(document.body,{attributes:true,attributeFilter:['style']});
document.addEventListener('focusin',give);
document.addEventListener('focusout',give);
})();
</script>
	<?php
}
add_action( 'wp_footer', 'hu_chat_render_facade', 50 );
