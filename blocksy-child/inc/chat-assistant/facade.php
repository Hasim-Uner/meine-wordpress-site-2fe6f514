<?php
/**
 * Chat facade: a round launcher plus the footer entry ([data-hu-chat-open]),
 * no network request before the first click. While the footer is visible the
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
 * (`href`). Written contact comes first, so no booking link stands here: the
 * assistant offers the call once the project is clear or somebody asks for it.
 *
 * @return array{greeting: string, chips: array<int, array<string, string>>, direct: array<string, string>, form?: string}
 */
function hu_chat_intro( string $path ): array {
	$direct = [ 'label' => 'Lieber direkt an Haşim schreiben', 'href' => home_url( '/kontakt/' ) ];
	$costs  = [ 'label' => 'Was kostet das?', 'send' => 'Was kostet das ungefähr, und wovon hängt der Preis ab?' ];

	if ( 0 === strpos( $path, '/whitelabel-retainer/' ) ) {
		return [
			'greeting' => 'Was liegt bei euch auf dem Tisch?',
			'chips'    => [
				[ 'label' => 'Eine Aufgabe für einen Kunden', 'send' => 'Wir haben eine konkrete Aufgabe für einen Kunden und suchen Umsetzung.' ],
				[ 'label' => 'Erst mal klein testen', 'send' => 'Wir möchten erst mit einer kleinen Aufgabe testen. Wie läuft das ab?' ],
				[ 'label' => 'Wie bleibt der Kunde bei uns?', 'send' => 'Wie ist geregelt, dass unser Kunde bei uns bleibt?' ],
			],
			// The agency form lives on this route; agencies are addressed as „ihr“.
			'direct'   => [],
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
			'direct'   => [],
		];
	}

	$family = [
		'greeting' => 'Wo hakt es gerade?',
		'chips'    => [
			[ 'label' => 'Es kommen zu wenige Anfragen', 'send' => 'Über unsere Website kommen zu wenige Anfragen.' ],
			[ 'label' => 'Wir brauchen eine neue Website', 'send' => 'Wir brauchen eine neue Website.' ],
			[ 'label' => 'Unklar, was die Werbung bringt', 'send' => 'Wir sehen nicht, welche Werbung uns Anfragen bringt.' ],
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
	return $family + [ 'direct' => $direct ];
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
	$config = [
		'endpoint' => rest_url( 'nexus/v1/chat/messages' ),
		'handover' => rest_url( 'nexus/v1/chat/handover' ),
		// Cookie requests need the REST nonce; anonymous pages stay cacheable without one.
		'nonce'    => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
		'css'      => hu_chat_asset_url( 'css/chat-assistant.css' ),
		'js'       => hu_chat_asset_url( 'js/chat-assistant.js' ),
		'privacy'  => home_url( '/datenschutz/#ki-chat' ),
		'page'     => $path,
		'intro'    => hu_chat_intro( $path ),
		'booking'  => array_values( array_unique( hu_chat_booking_urls() ) ),
		'contact'  => hu_get_contact_email(),
		'promise'  => hu_response_promise( 'value' ),
		'projects' => home_url( '/referenzen/' ),
		'preview'  => 'preview' === hu_chat_config()['mode'],
	];
	?>
<div class="hu-chat" hidden data-hu-chat="<?php echo esc_attr( wp_json_encode( $config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?>">
	<button type="button" class="hu-chat__orb tafel tafel--chat" aria-label="KI-Assistent Argos öffnen" aria-expanded="false" aria-controls="hu-chat-bar" data-track-action="chat_open" data-track-category="engagement" data-track-section="chat_orb">
		<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M4.5 6.5A2 2 0 0 1 6.5 4.5h11a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H11l-4.5 3.5v-3.5h0a2 2 0 0 1-2-2z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8.5 9.5h7M8.5 12.5h4.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
	</button>
</div>
<style>
.hu-chat{position:fixed;right:max(var(--s2),env(safe-area-inset-right));bottom:calc(max(var(--s1),env(safe-area-inset-bottom)) + max(var(--hu-sticky-cta-h,0px),var(--hu-chat-keyboard,0px)));z-index:9001;font-family:var(--serif)}
.hu-chat__orb.tafel{position:relative;display:grid;place-items:center;width:56px;height:56px;padding:0;border:1px solid var(--haar);border-radius:50%;color:var(--tinte);cursor:pointer;box-shadow:0 12px 28px -12px color-mix(in srgb,var(--papier) 80%,transparent);transition:transform var(--t-norm,.2s) var(--ease-aus,ease),border-color var(--t-norm,.2s) ease,opacity var(--t-norm,.2s) ease,visibility var(--t-norm,.2s)}
.hu-chat.is-docked:not(.is-open) .hu-chat__orb{opacity:0;visibility:hidden;transform:translateY(8px)}
.hu-chat.is-yielding:not(.is-open) .hu-chat__orb:not(:focus-visible){opacity:0;pointer-events:none;transform:translateY(8px)}
.hu-chat__orb svg{flex:none;color:var(--stempel)}
.hu-chat__orb:hover{transform:translateY(-2px);border-color:var(--grau)}
.hu-chat button:focus-visible{outline:2px solid var(--stempel);outline-offset:4px}
.hu-chat.is-open .hu-chat__orb,.hu-chat [hidden]{display:none!important}
@media (prefers-reduced-motion:reduce){.hu-chat__orb.tafel{animation:none;transition:none}}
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
// Keep the footer and the mobile homepage introduction clear of the launcher.
if(!('IntersectionObserver' in window))return;
const footer=document.querySelector('footer.fuss, #colophon, footer[role="contentinfo"]');
const hero=document.querySelector('[data-st-home] [data-st-hero]');
const compact=matchMedia('(max-width: 767px)');
const visible=new Set();
const dock=()=>root.classList.toggle('is-docked',visible.has(footer)||(compact.matches&&visible.has(hero)));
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
// Phones: yield to whatever can be tapped or typed into underneath. Stays in the
// tab order; keyboard focus brings it back.
const under=new Set();let zone='',zoneObserver;
const give=()=>{const a=document.activeElement;root.classList.toggle('is-yielding',compact.matches&&(under.size>0||(!root.contains(a)&&!!a?.matches('input,textarea,select'))))};
const watch=()=>{
  // The observer root is shrunk to the 56px launcher box.
  const box=root.getBoundingClientRect();
  const margin=compact.matches?[56-box.bottom,box.right-document.documentElement.clientWidth,box.bottom-innerHeight,56-box.right].map(v=>Math.round(v)+'px').join(' '):'';
  if(margin===zone)return;
  zone=margin;zoneObserver?.disconnect();under.clear();
  if(!margin){give();return}
  zoneObserver=new IntersectionObserver(entries=>{
    for(const entry of entries){
      if(entry.isIntersecting)under.add(entry.target);else under.delete(entry.target);
    }
    give();
  },{rootMargin:margin});
  document.querySelectorAll('a[href],button,input,select,textarea,summary,label').forEach(el=>{if(!root.contains(el))zoneObserver.observe(el)});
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
