<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Output organization and service schemas dynamically.
 * This file centralizes all structured data logic. Include it once in your child theme.
 */
function hu_person_schema_id() {
    return hu_person_profile_url() . '#person';
}

function hu_person_profile_url() {
    return function_exists('nexus_get_primary_public_url')
        ? nexus_get_primary_public_url('about', home_url('/hasim-uener/'))
        : home_url('/hasim-uener/');
}

/**
 * Alternate spellings of the personal brand name.
 *
 * The canonical spelling is "Haşim Üner" (Turkish ş). Search engines learned
 * the entity for years under the pre-rebrand spelling "Hasim Üner" and its
 * ASCII transliterations, so Person, Organization and WebSite nodes must
 * declare these as alternateName until the knowledge graph has re-learned
 * the canonical form. Do not remove them while brand queries without ş
 * still carry search volume.
 *
 * @return array<int, string>
 */
function hu_brand_alternate_names() {
    return [
        'Hasim Üner',
        'Hasim Uner',
        'Hasim Uener',
        'Haşim Uner',
    ];
}

/**
 * Web presences of the natural person Haşim Üner.
 *
 * `sameAs` is an identity claim ("this node IS that presence") and matches the
 * profiles visibly linked via rel="me" on /hasim-uener/: LinkedIn, the personal
 * GitHub account (`Hasim-hannover`).
 *
 * GitHub: `Hasim-hannover` is the personal user account. `Hasim-Uner` is the
 * organization account that owns the production repositories and belongs to
 * the Organization node. Both accounts exist; do not collapse them again.
 *
 * @return array<int, string>
 */
function hu_person_same_as_urls() {
    return [
        'https://www.linkedin.com/in/hasim-uener/',
        'https://github.com/Hasim-hannover',
    ];
}

/**
 * Canonical Google Business Profile (Maps) URL for the business.
 *
 * The CID form identifies the same GBP entity as the older place URL but
 * carries no descriptor in its path. The place URL still spelled out the
 * retired role claim "Architekt für eigene Anfragesysteme", which is a hard ban
 * in docs/standards/BRAND_AND_COPY.md.
 *
 * @return string
 */
function hu_brand_map_url() {
    return 'https://www.google.com/maps?cid=7273014379384770345';
}

/**
 * Web presences of the business entity (Organization / LocalBusiness).
 *
 * Deliberately a different, smaller set than hu_person_same_as_urls(). Person
 * and Organization are two nodes with two @ids; declaring the same `sameAs`
 * list on both tells a knowledge graph they are one entity and makes the
 * founder/worksFor relations between them meaningless. It would also attach the
 * publicist presences — a media-studies journal that explicitly separates
 * itself from the commercial work — to the WordPress/tracking business.
 *
 * Only presences that genuinely represent the business belong here: the Google
 * Business Profile and the GitHub organization that owns the public production
 * code. Fewer, correct entries beat a long mirrored list.
 *
 * @return array<int, string>
 */
function hu_business_same_as_urls() {
    return [
        'https://github.com/Hasim-Uner',
        hu_brand_map_url(),
    ];
}

/**
 * Return a pure @id reference to the canonical Person node.
 *
 * The full Person node is emitted once site-wide by hu_output_schema(), so all
 * author/founder/reviewedBy/mainEntity usages only need to reference it by @id
 * instead of repeating an inline (and potentially divergent) Person object.
 * Parameters are kept for backward compatibility with existing call sites; the
 * canonical node owns every property.
 *
 * @param bool   $include_same_as Unused. Kept for backward compatibility.
 * @param string $name            Unused. Kept for backward compatibility.
 * @return array<string, string>
 */
function hu_person_schema_ref( $include_same_as = false, $name = 'Haşim Üner' ) {
    return [ '@id' => hu_person_schema_id() ];
}

/**
 * Canonical topical profile of the commercial identity.
 *
 * Person and Organization answer the same question — "womit kennt sich diese
 * Entitaet aus" — and must answer it identically. One function so the graph
 * builder here and the normalizer in schema-positioning.php cannot drift
 * apart; they did, and the divergence was invisible because the normalizer
 * overwrote the builder at render time.
 *
 * @return array<int, string>
 */
function hu_get_identity_knows_about() {
    return [
        'WordPress-Entwicklung',
        'Technisches SEO',
        'Tracking & Attribution',
        'Server-Side Tracking',
        'Conversion Rate Optimization',
        'Landingpages',
        'Website-Relaunch',
        'CRM-Integration',
        'White-Label WordPress',
        'Core Web Vitals',
        'Performance Marketing',
        'Solar- und Wärmepumpen-Leadgenerierung',
    ];
}

/**
 * Build the canonical Person node for the site.
 *
 * Emitted once per request (site-wide) so every @id reference resolves to a
 * single authoritative entity.
 *
 * @return array<string, mixed>
 */
function hu_get_person_node() {
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'Person',
        '@id'         => hu_person_schema_id(),
        'name'        => 'Haşim Üner',
        'alternateName' => hu_brand_alternate_names(),
        // Muss mit hu_normalize_positioned_schema_node() uebereinstimmen. Der
        // frueher hier stehende Claim "Architekt fuer eigene Anfragesysteme"
        // ist ein Hard Ban (docs/standards/BRAND_AND_COPY.md) und wurde bisher
        // nur beim Rendern ueberschrieben — im Graph-Builder blieb er stehen.
        'jobTitle'    => 'WordPress-Entwickler und Tracking-Spezialist',
        'url'         => hu_person_profile_url(),
        'image'       => hu_get_profile_image_url(),
        'worksFor'    => [ '@id' => home_url( '/#organization' ) ],
        // Ort ohne Strasse: die Personenseite nennt "Pattensen bei Hannover",
        // die vollstaendige Anschrift bleibt beim Organization-Knoten.
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Pattensen',
            'addressCountry'  => 'DE',
        ],
        // Die eigene Domain gehoert in die Person-sameAs, nicht in die der
        // Geschaeftsknoten — dort ist sie bereits 'url'.
        'sameAs'      => array_values( array_unique( array_merge( [ home_url( '/' ) ], hu_person_same_as_urls() ) ) ),
        'description' => 'Haşim Üner verbindet WordPress-Entwicklung, technisches SEO, Tracking und Conversion für direkte Projekte und White-Label-Agenturarbeit. Anfragesysteme für Solar- und Wärmepumpen-Anbieter sind eine spezialisierte Vertikale.',
        'alumniOf'    => [
            '@type'  => 'CollegeOrUniversity',
            'name'   => 'Universität Paderborn',
            'sameAs' => 'https://de.wikipedia.org/wiki/Universit%C3%A4t_Paderborn',
        ],
        // Muss mit hu_normalize_positioned_schema_node() uebereinstimmen — der
        // Lint prueft, dass der Normalizer auf diesem Knoten ein No-Op ist.
        // 'Medienwissenschaft' und 'B2B-Vertrieb' standen hier als Quellwerte
        // und wurden nur beim Rendern ersetzt. Medienwissenschaft gehoert zur
        // publizistischen Sphaere und hat am
        // kommerziellen Person-Knoten nichts zu suchen: knowsAbout traegt die
        // fachliche Aussage, waehrend sameAs die Identitaet ueber beide
        // Spaeren hinweg belegt.
        'knowsAbout'  => hu_get_identity_knows_about(),
    ];
}

/**
 * Build CollectionPage + ItemList schema for blog archive surfaces.
 *
 * @return array<string, mixed>|null
 */
function hu_get_blog_archive_collection_schema() {
    if ( ! is_home() && ! is_category() ) {
        return null;
    }

    global $wp_query;

    $posts = isset( $wp_query->posts ) && is_array( $wp_query->posts ) ? $wp_query->posts : [];

    if ( is_home() ) {
        $page_url     = hu_get_blog_archive_canonical_url();
        $page_name    = function_exists( 'hu_get_blog_archive_title' ) ? hu_get_blog_archive_title() : 'Blog';
        $description  = function_exists( 'hu_get_blog_archive_description' ) ? hu_get_blog_archive_description() : get_bloginfo( 'description' );
    } else {
        $term = get_queried_object();

        if ( ! ( $term instanceof WP_Term ) ) {
            return null;
        }

        $term_link = get_term_link( $term );

        if ( is_wp_error( $term_link ) ) {
            return null;
        }

        $category_seo = function_exists( 'hu_get_category_archive_seo' ) ? hu_get_category_archive_seo( $term ) : [];
        $page_url     = $term_link;
        $page_name    = ! empty( $category_seo['title'] ) ? (string) $category_seo['title'] : single_term_title( '', false );
        $description  = ! empty( $category_seo['description'] ) ? (string) $category_seo['description'] : wp_strip_all_tags( (string) $term->description );
    }

    $list_items = [];
    $position   = 1;

    foreach ( $posts as $post ) {
        if ( ! ( $post instanceof WP_Post ) || 'post' !== $post->post_type ) {
            continue;
        }

        $post_url   = get_permalink( $post );
        $post_title = get_the_title( $post );

        if ( ! $post_url || ! $post_title ) {
            continue;
        }

        $post_excerpt = get_the_excerpt( $post );
        $post_summary = '' !== trim( (string) $post_excerpt )
            ? wp_trim_words( wp_strip_all_tags( $post_excerpt ), 24, '…' )
            : wp_strip_all_tags( $post_title );

        $post_item = [
            '@type'         => 'BlogPosting',
            '@id'           => trailingslashit( $post_url ) . '#blogposting',
            'url'           => $post_url,
            'headline'      => $post_title,
            'name'          => $post_title,
            'description'   => $post_summary,
            'datePublished' => get_post_time( DATE_W3C, true, $post ),
            'dateModified'  => get_post_modified_time( DATE_W3C, true, $post ),
            'author'        => hu_person_schema_ref( true ),
            'publisher'     => [ '@id' => home_url( '/#organization' ) ],
        ];

        $post_item_image = hu_get_post_schema_image_object( $post->ID );
        if ( is_array( $post_item_image ) ) {
            $post_item['image'] = $post_item_image;
        }

        $list_items[] = [
            '@type'    => 'ListItem',
            'position' => $position++,
            'url'      => $post_url,
            'item'     => $post_item,
        ];
    }

    $collection = [
        '@context'    => 'https://schema.org',
        '@type'       => 'CollectionPage',
        '@id'         => $page_url . '#collection',
        'url'         => $page_url,
        'name'        => $page_name,
        'headline'    => $page_name,
        'description' => $description,
        'inLanguage'  => 'de',
        'isPartOf'    => [ '@id' => home_url( '/#website' ) ],
        'publisher'   => [ '@id' => home_url( '/#organization' ) ],
        'mainEntity'  => [
            '@type'           => 'ItemList',
            '@id'             => $page_url . '#itemlist',
            'name'            => $page_name,
            'itemListOrder'   => is_home() ? 'https://schema.org/ItemListUnordered' : 'https://schema.org/ItemListOrderDescending',
            'numberOfItems'   => count( $list_items ),
            'itemListElement' => $list_items,
        ],
    ];

    if ( is_home() ) {
        $collection['author'] = hu_person_schema_ref( true );
        $collection['about']  = [
            [
                '@type' => 'Thing',
                'name'  => 'Portal-Leads und eigene Anfragesysteme',
            ],
            [
                '@type' => 'Thing',
                'name'  => 'Conversion-Optimierung',
            ],
            [
                '@type' => 'Thing',
                'name'  => 'Server-Side Tracking',
            ],
            [
                '@type' => 'Thing',
                'name'  => 'WordPress Performance',
            ],
        ];
    } elseif ( is_category() ) {
        $collection['about'] = [
            '@type' => 'Thing',
            'name'  => single_term_title( '', false ),
        ];
    }

    return $collection;
}

/**
 * Determine whether the global BreadcrumbList JSON-LD should be emitted.
 *
 * Some hardcoded templates output route-specific BreadcrumbList schema with a
 * more precise hierarchy. Suppressing the generic fallback avoids duplicate
 * breadcrumb graphs for the same URL.
 *
 * @return bool
 */
function hu_should_output_global_breadcrumb_schema() {
    if ( is_front_page() ) {
        return false;
    }

    $request_path = function_exists( 'nexus_get_current_request_path' ) ? nexus_get_current_request_path() : '';

    if ( function_exists( 'hu_is_solar_seo_subpage_path' ) && hu_is_solar_seo_subpage_path( $request_path ) ) {
        return false;
    }

    if ( is_singular() ) {
        $post_id  = get_queried_object_id();
        $template = $post_id ? (string) get_page_template_slug( $post_id ) : '';

        if ( 'page-seo-cornerstone.php' === $template ) {
            return false;
        }
    }

    return true;
}

/**
 * Return the post-meta key used for cached FAQ schema entities.
 *
 * @return string
 */
function hu_get_faq_schema_cache_meta_key() {
    return '_hu_faq_schema_entities_json';
}

/**
 * Marker attribute for content that must never become part of an FAQ answer.
 *
 * Randnotizen, Abbildungen, Fall-Bausteine und Quellenlisten stehen oft direkt
 * unter einer Frage-Ueberschrift. Ohne Marker landete ihr Text nach
 * wp_strip_all_tags() mitten in acceptedAnswer.text. Die Bausteine in
 * inc/editorial-bausteine.php setzen das Attribut auf ihr aeusseres Element.
 *
 * @return string
 */
function hu_faq_schema_skip_attribute() {
    return 'data-hu-schema-skip';
}

/**
 * Remove every element carrying the FAQ skip marker, including its children.
 *
 * Arbeitet ueber ausbalancierte Tags desselben Namens, damit verschachtelte
 * Elemente (ein <aside> mit <a>, eine <figure> mit <ol>) vollstaendig
 * verschwinden. Ist ein markiertes Element nicht geschlossen, bleibt der Rest
 * unveraendert: lieber ein zu langer Antworttext als eine abgeschnittene
 * Antwort.
 *
 * @param string $html Rendered content.
 * @return string
 */
function hu_strip_faq_schema_skipped_elements( $html ) {
    $html      = (string) $html;
    $attribute = hu_faq_schema_skip_attribute();

    if ( false === strpos( $html, $attribute ) ) {
        return $html;
    }

    $open_pattern = '/<([a-z][a-z0-9]*)\b[^>]*\s' . preg_quote( $attribute, '/' ) . '(?=[\s=>\/])[^>]*>/i';
    $offset       = 0;

    while ( preg_match( $open_pattern, $html, $open, PREG_OFFSET_CAPTURE, $offset ) ) {
        $start       = (int) $open[0][1];
        $cursor      = $start + strlen( $open[0][0] );
        $depth       = 1;
        $tag_pattern = '/<(\/?)' . preg_quote( strtolower( $open[1][0] ), '/' ) . '\b[^>]*>/i';

        while ( $depth > 0 && preg_match( $tag_pattern, $html, $tag, PREG_OFFSET_CAPTURE, $cursor ) ) {
            $cursor = (int) $tag[0][1] + strlen( $tag[0][0] );
            $depth += '/' === $tag[1][0] ? -1 : 1;
        }

        if ( $depth > 0 ) {
            break;
        }

        $html   = substr( $html, 0, $start ) . substr( $html, $cursor );
        $offset = $start;
    }

    return $html;
}

/**
 * Extract FAQ schema entities from post content.
 *
 * This runs on save_post so frontend requests can read cached JSON instead of
 * parsing full post content with regex on every request.
 *
 * @param string $raw_content        Raw post content.
 * @param bool   $force_heading_faq  When true, also parse heading-based Q&A (H2–H4 ending with "?").
 * @return array<int, array<string, mixed>>
 */
function hu_extract_faq_schema_entities_from_content( $raw_content, $force_heading_faq = false ) {
    $raw_content = (string) $raw_content;

    if (
        ! $force_heading_faq
        && false === stripos( $raw_content, 'faq-trigger' )
        && false === stripos( $raw_content, 'faq-content' )
        && false === stripos( $raw_content, '<details' )
        && false === stripos( $raw_content, 'hu_faq' )
        && false === stripos( $raw_content, 'faq-item' )
    ) {
        return [];
    }

    $content      = hu_strip_faq_schema_skipped_elements( do_shortcode( $raw_content ) );
    $faq_entities = [];
    $dedupe       = [];

    $add_qa = static function ( $q, $a ) use ( &$faq_entities, &$dedupe ) {
        $q = trim( (string) $q );
        $a = trim( (string) $a );
        $q = preg_replace( '/\s*\+\s*$/u', '', $q );

        if ( '' === $q || '' === $a ) {
            return;
        }

        $key = mb_strtolower( preg_replace( '/\s+/u', ' ', $q ) );
        if ( isset( $dedupe[ $key ] ) ) {
            return;
        }

        $dedupe[ $key ] = true;

        $faq_entities[] = [
            '@type'          => 'Question',
            'name'           => $q,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $a,
            ],
        ];
    };

    if ( preg_match_all( '/<details[^>]*>.*?<summary[^>]*>(.*?)<\/summary>(.*?)<\/details>/is', $content, $details_matches, PREG_SET_ORDER ) ) {
        foreach ( $details_matches as $match ) {
            $add_qa( wp_strip_all_tags( $match[1] ), wp_strip_all_tags( $match[2] ) );
        }
    }

    if ( preg_match_all( '/<button[^>]*class="[^"]*\bfaq-trigger\b[^"]*"[^>]*>(.*?)<\/button>\s*<div[^>]*class="[^"]*\bfaq-content\b[^"]*"[^>]*>(.*?)<\/div>/is', $content, $button_matches, PREG_SET_ORDER ) ) {
        foreach ( $button_matches as $match ) {
            $add_qa( wp_strip_all_tags( $match[1] ), wp_strip_all_tags( $match[2] ) );
        }
    }

    // Opt-in: Überschrift-basierte FAQ (H2–H4, deren Text auf "?" endet → Frage, Folgeinhalt → Antwort).
    if ( $force_heading_faq && preg_match_all( '/<h([2-4])[^>]*>(.*?)<\/h\1>(.*?)(?=<h[2-4][^>]*>|$)/is', $content, $heading_matches, PREG_SET_ORDER ) ) {
        foreach ( $heading_matches as $match ) {
            $question = trim( wp_strip_all_tags( $match[2] ) );

            if ( '' === $question || ! preg_match( '/\?\s*$/u', $question ) ) {
                continue;
            }

            $add_qa( $question, wp_strip_all_tags( $match[3] ) );
        }
    }

    return $faq_entities;
}

/**
 * Cache FAQ schema entities whenever a post or page is saved.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @return void
 */
function hu_update_post_faq_schema_cache( $post_id, $post ) {
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    if ( ! ( $post instanceof WP_Post ) || ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
        return;
    }

    $force_heading_faq = (bool) get_post_meta( $post_id, 'enable_faq_schema', true );
    $faq_entities      = hu_extract_faq_schema_entities_from_content( (string) $post->post_content, $force_heading_faq );
    $meta_key          = hu_get_faq_schema_cache_meta_key();

    if ( empty( $faq_entities ) ) {
        delete_post_meta( $post_id, $meta_key );
        return;
    }

	update_post_meta(
		$post_id,
		$meta_key,
		wp_slash( wp_json_encode( $faq_entities, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) )
	);
}
add_action( 'save_post', 'hu_update_post_faq_schema_cache', 20, 2 );

/**
 * Return cached FAQ schema entities for one post.
 *
 * @param int $post_id Post ID.
 * @return array<int, array<string, mixed>>
 */
function hu_get_cached_post_faq_schema_entities( $post_id ) {
    $json = get_post_meta( absint( $post_id ), hu_get_faq_schema_cache_meta_key(), true );

    if ( ! is_string( $json ) || '' === trim( $json ) ) {
        return [];
    }

    $decoded = json_decode( $json, true );

    return is_array( $decoded ) ? $decoded : [];
}

/**
 * Build a schema ImageObject for a post, with a brand fallback.
 *
 * Article-type schema (BlogPosting/Article) should always carry an image;
 * Google flags entries without one. Prefer the featured image, fall back to
 * the brand portrait so posts without a thumbnail still resolve. Dimensions
 * are resolved via the shared social-image helper when available.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>|null
 */
function hu_get_post_schema_image_object( $post_id ) {
    $post_id   = absint( $post_id );
    $image_url = $post_id ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';

    // Theme-Kachel statt Beitragsbild, wie im og:image. Ihre Masse stehen
    // fest; die Attachment-Suche unten faende fuer eine Theme-Datei keine.
    $route_image = ( $image_url && function_exists( 'hu_get_route_social_image_meta' ) )
        ? hu_get_route_social_image_meta( $post_id )
        : [];

    if ( $route_image ) {
        return [
            '@type'  => 'ImageObject',
            'url'    => (string) $route_image['url'],
            'width'  => (int) $route_image['width'],
            'height' => (int) $route_image['height'],
        ];
    }

    if ( ! $image_url && function_exists( 'hu_get_portrait_image_url' ) ) {
        $image_url = hu_get_portrait_image_url();
    }

    if ( ! $image_url ) {
        return null;
    }

    // Memoize per URL: archive ItemLists resolve many posts in one request and
    // the brand fallback URL repeats, so avoid redundant dimension lookups.
    static $cache = [];

    if ( isset( $cache[ $image_url ] ) ) {
        return $cache[ $image_url ];
    }

    $image = [
        '@type' => 'ImageObject',
        'url'   => $image_url,
    ];

    if ( function_exists( 'hu_get_social_image_meta' ) ) {
        $meta = hu_get_social_image_meta( $image_url );

        if ( ! empty( $meta['width'] ) ) {
            $image['width'] = absint( $meta['width'] );
        }

        if ( ! empty( $meta['height'] ) ) {
            $image['height'] = absint( $meta['height'] );
        }
    }

    $cache[ $image_url ] = $image;

    return $image;
}

/**
 * Return the cockpit template path for a slug, or an empty string.
 *
 * @param string $slug Post slug.
 * @return string Absolute filesystem path, or '' when the slug has no cockpit.
 */
function hu_get_decision_cockpit_template( $slug ) {
    $templates = [
        'aroundhome-solar-einordnung'           => 'aroundhome-decision-cockpit.php',
        'checkfox-solar-waermepumpe-einordnung' => 'checkfox-decision-cockpit.php',
    ];

    if ( empty( $templates[ (string) $slug ] ) ) {
        return '';
    }

    return get_stylesheet_directory() . '/template-parts/' . $templates[ (string) $slug ];
}

/**
 * Return the effective dateModified for a post whose visible substance lives in
 * a slug-specific decision-cockpit template.
 *
 * Beide Cockpit-Posts sind Sonderfaelle: Der gespeicherte Artikel ist nur noch
 * ein Teil der Seite, den Rest rendert das Theme. `post_modified` steht deshalb
 * still, waehrend sich der sichtbare Inhalt aendert — die Seite behauptet dann
 * ein Aktualisierungsdatum, das nicht zu dem passt, was der Leser sieht.
 *
 * @param int    $post_id Post ID.
 * @param string $slug    Post slug.
 * @return string RFC 3339 timestamp.
 */
function hu_get_decision_cockpit_modified_time( $post_id, $slug ) {
    $modified = (string) get_post_modified_time( DATE_W3C, true, $post_id );
    $template = hu_get_decision_cockpit_template( $slug );

    if ( '' !== $template && is_file( $template ) ) {
        $template_modified = filemtime( $template );
        if ( false !== $template_modified ) {
            $modified = gmdate( DATE_W3C, $template_modified );
        }
    }

    return $modified;
}

/**
 * Return the effective dateModified for a page whose visible substance lives in
 * a theme template rather than in the stored post.
 *
 * Gilt fuer /kontakt/: Der Beitrag steht seit Monaten still, waehrend
 * page-kontakt.php Kopf, Formular und Antwortzusage rendert. Das spaetere von
 * beiden Daten zaehlt, damit auch eine Redaktionsaenderung sichtbar bleibt.
 *
 * @param int    $post_id  Post ID.
 * @param string $template Absolute path of the template file.
 * @return string RFC 3339 timestamp.
 */
function hu_get_template_page_modified_time( $post_id, $template ) {
    $modified          = (string) get_post_modified_time( DATE_W3C, true, $post_id );
    $template_modified = is_file( $template ) ? filemtime( $template ) : false;

    if ( false !== $template_modified && ( '' === $modified || $template_modified > (int) strtotime( $modified ) ) ) {
        $modified = gmdate( DATE_W3C, $template_modified );
    }

    return $modified;
}

/**
 * Return schema copy and modification time for the repo-owned Aroundhome view.
 *
 * The WordPress post remains the route container, but its editor title, excerpt
 * and modified date no longer describe the content rendered by single.php.
 *
 * @param int    $post_id              Queried post ID.
 * @param string $fallback_description Existing schema description.
 * @return array{headline: string, description: string, dateModified: string}
 */
function hu_get_aroundhome_decision_schema_data( $post_id, $fallback_description ) {
    $forced_seo  = function_exists( 'hu_get_forced_singular_seo' ) ? hu_get_forced_singular_seo( $post_id ) : [];
    $description = ! empty( $forced_seo['description'] ) ? (string) $forced_seo['description'] : $fallback_description;
    $modified    = hu_get_decision_cockpit_modified_time( $post_id, 'aroundhome-solar-einordnung' );

    return [
        'headline'     => 'Aroundhome: Kosten für Handwerker',
        'description'  => $description,
        'dateModified' => $modified,
    ];
}

/**
 * Reference overview schema from the same approved cases as the visible page.
 *
 * Project elements describe the own contribution; no result metrics or sole
 * customer-site authorship are asserted here.
 *
 * @return array<string, mixed>
 */
function hu_get_reference_collection_schema() {
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'CollectionPage',
        '@id'         => home_url( '/referenzen/#collection' ),
        'url'         => home_url( '/referenzen/' ),
        'name'        => 'WordPress-Referenzen und Projekte',
        'description' => 'Ausgewählte WordPress-Projekte mit Ausgangslage, eigenem Beitrag und öffentlich prüfbaren Websites.',
        'inLanguage'  => 'de',
        'isPartOf'    => [ '@id' => home_url( '/#website' ) ],
        'about'       => [ '@id' => home_url( '/#organization' ) ],
        'hasPart'     => array_map(
            static function ( $project ) {
                return [
                    '@type'       => 'WebPageElement',
                    '@id'         => home_url( '/referenzen/#' . $project['id'] ),
                    'name'        => $project['name'],
                    'description' => $project['text'],
                ];
            },
            hu_reference_case_projects()
        ),
    ];
}

/**
 * Service definition for the existing paid WordPress takeover check.
 * The offer price covers diagnosis, not the subsequent development project.
 *
 * @return array<string, mixed>
 */
function hu_get_wordpress_takeover_service_definition() {
    return [
        'name'          => 'WordPress-Website übernehmen und weiterentwickeln',
        'description'   => 'Bestehende WordPress-Websites prüfen und gezielt weiterentwickeln. Einstieg ist der bezahlte Übernahme-Check; die Umsetzung wird danach separat vereinbart.',
        'serviceType'   => 'WordPress-Übernahme und Weiterentwicklung',
        'serviceOutput' => 'Schriftlicher Befund zu Theme, Plugins, Updates, Backups, Zugängen und Ladezeit mit Prioritäten und Festpreis für den nächsten Schritt',
        'offers'        => [
            [
                '@type'              => 'Offer',
                'name'               => 'WordPress-Übernahme-Check',
                'description'        => 'Prüfung und schriftlicher Befund. ' . hu_takeover_credit_sentence() . ' Reparaturen, Migrationen und neue Seiten separat.',
                'price'              => HU_FREELANCER_TAKEOVER_CHECK_PRICE,
                'priceCurrency'      => 'EUR',
                'priceSpecification' => [
                    '@type'                 => 'UnitPriceSpecification',
                    'price'                 => HU_FREELANCER_TAKEOVER_CHECK_PRICE,
                    'priceCurrency'         => 'EUR',
                    'valueAddedTaxIncluded' => false,
                ],
                'url'                => hu_get_commercial_route( 'takeover' ) . '#uebernahme-check',
            ],
        ],
    ];
}

/**
 * Monthly WordPress maintenance with inquiry test; prices from pricing-canon.php.
 *
 * @return array<string, mixed>
 */
function hu_get_wordpress_maintenance_service_definition() {
    $offer = static function ( $name, $price, $description ) {
        return [
            '@type'              => 'Offer',
            'name'               => $name,
            'description'        => $description,
            'price'              => $price,
            'priceCurrency'      => 'EUR',
            'priceSpecification' => [
                '@type'                 => 'UnitPriceSpecification',
                'price'                 => $price,
                'priceCurrency'         => 'EUR',
                'unitText'              => 'Monat',
                'billingDuration'       => 'P1M',
                'valueAddedTaxIncluded' => false,
            ],
            'url'                => hu_get_commercial_route( 'maintenance' ) . '#preis',
        ];
    };

    return [
        'name'          => 'WordPress-Wartung mit Anfrage-Test',
        'description'   => 'Monatliche WordPress-Wartung mit Updates, externen Backups, Überwachung und einer echten Testanfrage, die prüft, ob Anfragen ankommen und gemessen werden. Monatlich kündbar.',
        'serviceType'   => 'WordPress-Wartung',
        'serviceOutput' => 'Monatsbericht mit Ergebnis des Anfrage-Tests, eingespielten Updates, Backups, Ausfällen und Empfehlungen',
        'areaServed'    => [ '@type' => 'Country', 'name' => 'Deutschland' ],
        'offers'        => [
            $offer( 'WordPress-Wartung', HU_MAINTENANCE_PRICE, 'Monatlicher Anfrage-Test, Updates, tägliche externe Backups, Überwachung und Monatsbericht. Zum Monatsende kündbar.' ),
            $offer( 'WordPress-Wartung für WooCommerce-Shops', HU_MAINTENANCE_SHOP_PRICE, 'Wie die WordPress-Wartung, zusätzlich mit Prüfung von Warenkorb und Kasse.' ),
        ],
    ];
}

/**
 * Technical SEO service with individually agreed scope; no fixed-price Offer.
 *
 * @return array<string, string>
 */
function hu_get_wordpress_technical_seo_service_definition() {
    return [
        'name'          => 'Technisches SEO für WordPress',
        'description'   => 'Technischen Befund und vereinbarte Korrekturen für bestehende WordPress-Websites abgrenzen. Umfang, Preis und Abnahmekriterien stehen vor dem Auftrag fest.',
        'serviceType'   => 'Technisches SEO für WordPress',
        'serviceOutput' => 'Befund mit betroffenen URLs, Nachweis und Prioritäten, auch zur Lesbarkeit und Nennung in KI-Antworten; separat vereinbarte technische Korrekturen mit dokumentierter Prüfung',
    ];
}

/**
 * Return the shared WebPage and breadcrumb name for a tracking route.
 *
 * @param string $slug Page slug.
 * @return string
 */
function hu_get_tracking_schema_page_name( $slug ) {
    $names = [
        'ga4-tracking-setup'       => 'Conversion Tracking einrichten lassen',
        'server-side-tracking-b2b' => 'Server-Side Tracking einrichten lassen',
    ];

    return $names[ $slug ] ?? '';
}

/**
 * Erklaerfilm im Abschnitt #strecke der Startseite (front-page.php).
 *
 * Das Video laedt erst nach einem Klick, Google klickt nicht. Der Knoten nennt
 * deshalb Datei und Standbild direkt. Beschreibung = sichtbare Bildunterschrift.
 *
 * @return array<string,mixed>
 */
function hu_get_homepage_film_schema() {
    $film = get_stylesheet_directory_uri() . '/assets/video/startseite/erklaervideo-berger';

    return [
        '@type'        => 'VideoObject',
        '@id'          => home_url( '/#film' ),
        'name'         => 'Erklärfilm: Wo Anfragen zwischen Klick und Auftrag verloren gehen',
        'description'  => 'Herr Bergers Hallentor klemmt. Er drückt auf Senden, und bei Ihnen kommt nichts an. Der Film zeigt, wo solche Anfragen verloren gehen. Die Zahlen darin sind Beispielzahlen.',
        'thumbnailUrl' => $film . '-1600.webp',
        'contentUrl'   => $film . '.mp4',
        'uploadDate'   => '2027-01-01T19:17:00+01:00',
        'duration'     => 'PT2M',
        'inLanguage'   => 'de',
        'creator'      => hu_person_schema_ref(),
    ];
}

/**
 * Build a generic WebPage node that anchors a singular view in the graph.
 *
 * Pages that already emit a dedicated WebPage subtype (ProfilePage, AboutPage,
 * CollectionPage, or the bespoke agentur WebPage) provide their own page node
 * and are skipped here to avoid two page entities describing one URL.
 *
 * @param int    $post_id Queried post ID.
 * @param string $slug    Post slug.
 * @return array<string, mixed>|null
 */
function hu_build_generic_webpage_schema( $post_id, $slug ) {
    $virtual_ga4 = ! $post_id && 'ga4-tracking-setup' === $slug;
    if ( ! $post_id && ! $virtual_ga4 ) {
        return null;
    }

    // Slugs whose templates already emit a WebPage-subtype page node.
    $page_subtype_slugs = [
        'hasim-uener',                // ProfilePage
        'wordpress-agentur-hannover', // WebPage
        'case-studies',               // CollectionPage
        'case-studies-e-commerce',    // CollectionPage
        'ergebnisse',                 // CollectionPage
        'referenzen',                 // CollectionPage
        'whitelabel-retainer',        // AboutPage
        'whitelabel-retainer-proof',  // AboutPage
        'whitelabel',                 // AboutPage
    ];

    if ( in_array( $slug, $page_subtype_slugs, true ) ) {
        return null;
    }

    $permalink = $virtual_ga4 ? home_url( '/ga4-tracking-setup/' ) : get_permalink( $post_id );

    if ( ! $permalink ) {
        return null;
    }

    $base          = trailingslashit( $permalink );
    $tracking_name = hu_get_tracking_schema_page_name( $slug );
    $title         = '' !== $tracking_name ? $tracking_name : get_the_title( $post_id );
    $excerpt       = $virtual_ga4 ? ( hu_get_forced_singular_seo()['description'] ?? '' ) : get_the_excerpt( $post_id );
    $description   = $excerpt ? wp_strip_all_tags( $excerpt ) : wp_strip_all_tags( $title );
    $route_schema  = [];

    // Die Homepage ist template-owned. Derselbe gefilterte Inhalt wie in
    // Title/Description verhindert veraltete Editor-Texte im WebPage-Knoten.
    if ( is_front_page() ) {
        $title       = html_entity_decode( wp_strip_all_tags( hu_get_homepage_title() ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        $description = html_entity_decode( wp_strip_all_tags( hu_get_homepage_description() ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    }

    if ( 'aroundhome-solar-einordnung' === $slug ) {
        $route_schema = hu_get_aroundhome_decision_schema_data( $post_id, $description );
        $title        = $route_schema['headline'];
        $description  = $route_schema['description'];
    }

    // Checkfox braucht keine eigene Headline, aber dasselbe Datum aus dem
    // Cockpit-Template: der sichtbare Inhalt liegt dort, nicht im Post.
    if ( 'checkfox-solar-waermepumpe-einordnung' === $slug ) {
        $route_schema['dateModified'] = hu_get_decision_cockpit_modified_time( $post_id, $slug );
    }

    // /kontakt/ ist template-owned: das Datum folgt page-kontakt.php.
    if ( 'kontakt' === $slug ) {
        $route_schema['dateModified'] = hu_get_template_page_modified_time( $post_id, get_stylesheet_directory() . '/page-kontakt.php' );
    }

    if ( function_exists( 'hu_is_e3_methodology_case_post' ) && hu_is_e3_methodology_case_post( $post_id ) ) {
        $title = hu_get_e3_methodology_case_schema_name();
        $description = hu_get_e3_methodology_case_description();
    }

    $type = 'WebPage';
    if ( in_array( $slug, [ 'kontakt', 'anfrage' ], true ) ) {
        $type = 'ContactPage';
    }

    $webpage = [
        '@context'    => 'https://schema.org',
        '@type'       => $type,
        '@id'         => $base . '#webpage',
        'url'         => $permalink,
        'name'        => $title,
        'description' => $description,
        'inLanguage'  => 'de',
        'isPartOf'    => [ '@id' => home_url( '/#website' ) ],
    ];

    if ( is_front_page() ) {
        $webpage['about'] = [ '@id' => home_url( '/#organization' ) ];
        $webpage['video'] = hu_get_homepage_film_schema();
    }

    $published = $post_id ? get_post_time( DATE_W3C, true, $post_id ) : false;
    $modified  = $post_id ? get_post_modified_time( DATE_W3C, true, $post_id ) : false;

    if ( ! empty( $route_schema['dateModified'] ) ) {
        $modified = $route_schema['dateModified'];
    }

    if ( $published ) {
        $webpage['datePublished'] = $published;
    }

    if ( $modified ) {
        $webpage['dateModified'] = $modified;
    }

    $image = $post_id ? get_the_post_thumbnail_url( $post_id, 'full' ) : false;

    // Wo die Route eine Theme-Kachel mitbringt, ersetzt sie das Beitragsbild
    // wie im og:image (inc/seo-meta.php). Seiten ohne Beitragsbild bekommen
    // hier weiterhin keins.
    if ( $image && function_exists( 'hu_get_route_social_image' ) ) {
        $route_image = hu_get_route_social_image( $post_id );

        if ( '' !== $route_image ) {
            $image = $route_image;
        }
    }

    // Die Startseite nennt dieselbe Kachel wie ihr og:image.
    if ( $image && is_front_page() && function_exists( 'hu_get_theme_social_image_url' ) ) {
        $image = hu_get_theme_social_image_url( 'standard-og.jpg' ) ?: $image;
    }

    if ( $image ) {
        $webpage['primaryImageOfPage'] = [
            '@type' => 'ImageObject',
            'url'   => $image,
        ];
    }

    // Reference the BreadcrumbList only when the global breadcrumb is actually
    // emitted for this view; otherwise the reference would dangle.
    if ( hu_should_output_global_breadcrumb_schema() ) {
        $webpage['breadcrumb'] = [ '@id' => $base . '#breadcrumb' ];
    }

    // Link the page container to its primary content entity where one is
    // deterministically emitted for this view. Additional links (e.g. service
    // pages) are attached by the caller, which already knows what was emitted.
    // The SEO cornerstone template owns its own Article node, so the global
    // BlogPosting is suppressed there and the reference must follow suit.
    if ( is_singular( 'post' ) ) {
        if ( function_exists( 'hu_is_seo_cornerstone_article' ) && hu_is_seo_cornerstone_article() ) {
            $webpage['mainEntity'] = [ '@id' => $base . '#article' ];
        } else {
            $webpage['mainEntity'] = [ '@id' => $base . '#blogposting' ];
        }
    }

    return $webpage;
}

/**
 * Canonical geo coordinates of the business seat (Pattensen bei Hannover).
 *
 * One source for the `geo` property of the Organization/LocalBusiness node and
 * for the midpoint of the on-site GeoCircle in areaServed. Two hardcoded pairs
 * drift silently: the node would then claim a seat at one point and an on-site
 * radius around another.
 *
 * @return array<string, string>
 */
function hu_get_business_geo_coordinates() {
    return [
        'latitude'  => '52.2736456',
        'longitude' => '9.7559953',
    ];
}

/**
 * Machine-readable service area of the business.
 *
 * Two layers, deliberately:
 *
 * 1. A GeoCircle that states the physical on-site radius as a number instead of
 *    leaving it implicit in a list of city names. `name`/`description` bound the
 *    claim against the remote DACH work — areaServed is a union, not an
 *    exclusion, so the circle narrows nothing.
 * 2. Named places, each with BOTH a Wikidata URI and the German Wikipedia
 *    article. Wikidata is the identifier a knowledge graph resolves; Wikipedia
 *    stays because it is the human-verifiable form and was the previous claim.
 *    sameAs takes an array, so this is additive — not a replacement.
 *
 * The Q-IDs were resolved on 2026-09-05 from the exact Wikipedia titles already
 * asserted here, via the de.wikipedia `pageprops`/`wikibase_item` lookup, so
 * both URIs of a place describe the same subject by construction. Do not paste
 * a Q-ID from a suggestion without that round trip: a plausible-looking ID
 * points anywhere. Two IDs proposed for this change did — Q511874 is a Swedish
 * literary prize, Q3874 is Gießen. scripts/lint-entity-crawler-signals.php
 * guards the shape; only the round trip guards the meaning.
 *
 * DACH stays without sameAs. There is no unambiguous single Wikidata item for
 * the commercial DACH region, and an invented one would be exactly the failure
 * this docblock exists to prevent.
 *
 * @return array<int, array<string, mixed>>
 */
function hu_get_business_area_served() {
    $geo = hu_get_business_geo_coordinates();

    return [
        [
            '@type'       => 'GeoCircle',
            'name'        => 'Vor-Ort-Radius Region Hannover',
            'description' => 'Umkreis um den Sitz in Pattensen bei Hannover für persönliche Termine, Workshops und Reviews. Die laufende Umsetzung erfolgt darüber hinaus remote im DACH-Raum.',
            'geoMidpoint' => array_merge(
                [ '@type' => 'GeoCoordinates' ],
                $geo
            ),
            // Meter. Deckt die Orte ab, die der Standortblock auf
            // /wordpress-agentur-hannover/ als an einem Tag machbar nennt.
            'geoRadius'   => '100000',
        ],
        [
            '@type'  => 'City',
            'name'   => 'Hannover',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q1715',
                'https://de.wikipedia.org/wiki/Hannover',
            ],
        ],
        [
            '@type'  => 'City',
            'name'   => 'Pattensen',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q501636',
                'https://de.wikipedia.org/wiki/Pattensen',
            ],
        ],
        [
            '@type'  => 'City',
            'name'   => 'Braunschweig',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q2773',
                'https://de.wikipedia.org/wiki/Braunschweig',
            ],
        ],
        [
            '@type'  => 'City',
            'name'   => 'Wolfsburg',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q3014',
                'https://de.wikipedia.org/wiki/Wolfsburg',
            ],
        ],
        [
            '@type'  => 'City',
            'name'   => 'Hildesheim',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q3185',
                'https://de.wikipedia.org/wiki/Hildesheim',
            ],
        ],
        [
            '@type'  => 'City',
            'name'   => 'Celle',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q3933',
                'https://de.wikipedia.org/wiki/Celle',
            ],
        ],
        [
            '@type'  => 'AdministrativeArea',
            'name'   => 'Region Hannover',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q5963',
                'https://de.wikipedia.org/wiki/Region_Hannover',
            ],
        ],
        [
            '@type'  => 'AdministrativeArea',
            'name'   => 'Niedersachsen',
            'sameAs' => [
                'https://www.wikidata.org/wiki/Q1197',
                'https://de.wikipedia.org/wiki/Niedersachsen',
            ],
        ],
        [
            '@type' => 'AdministrativeArea',
            'name'  => 'DACH',
        ],
    ];
}

/**
 * White-Label page, service catalog and FAQ from the same visible canon.
 *
 * @param string $slug Public White-Label route.
 * @return array<int, array<string, mixed>>
 */
function hu_get_whitelabel_schema_nodes( $slug = 'whitelabel-retainer' ) {
    if ( ! in_array( $slug, [ 'whitelabel-retainer', 'whitelabel-retainer-proof', 'whitelabel' ], true ) ) {
        return [];
    }
    $schemas = [];
    $whitelabel_url = home_url('/' . $slug . '/');
    $whitelabelPage = [
        '@context' => 'https://schema.org',
        '@type'    => 'AboutPage',
        '@id'      => $whitelabel_url . '#about',
        'url'      => $whitelabel_url,
        'name'     => 'White-Label für Agenturen',
        'headline' => 'Gebaut. Gemessen. Abgenommen.',
        'description' => 'White-Label für Agenturen: WordPress-Umsetzung, technisches SEO, Barrierefreiheit und die vollständige Messkette — GA4, Server-Side, Consent Mode V2, CRM-Anbindung — aus einer Hand. Einstieg über ein Erstprojekt mit fixem Scope, Retainer erst danach.',
        'inLanguage' => 'de',
        'about'    => ['@id' => home_url('/#organization')],
        'mainEntity' => hu_person_schema_ref(),
        'image' => hu_get_portrait_image_url(),
    ];

    $schemas[] = $whitelabelPage;

    /*
     * Service-Knoten der Agentur-Route.
     *
     * Die Seite beschrieb bis hierher nur sich selbst (AboutPage) und
     * ihre FAQ. Was sie tatsaechlich anbietet — vier Erstprojekte mit
     * Preisuntergrenze, in DE, AT und CH — stand ausschliesslich als
     * Fliesstext da. Die Betraege kommen aus dem Pricing-Canon, damit
     * Angebotskarte, FAQ und Schema nicht auseinanderlaufen koennen.
     *
     * Bewusst kein zweiter Person- oder Organization-Knoten: `provider`
     * referenziert die bestehende Entity aus /hasim-uener/.
     */
    if ( function_exists( 'hu_whitelabel_pricing_canon' ) ) {
        $whitelabel_prices = hu_whitelabel_pricing_canon();
        $whitelabel_offers = [];

        $whitelabel_offer_map = [
            'test_sprint'    => [
                'name'        => 'WordPress-Test-Sprint',
                'description' => 'Eine vorab schriftlich abgegrenzte technische WordPress-Aufgabe zum Festpreis, maximal ein Arbeitstag — inklusive Umsetzung, Funktionstest, technischer Dokumentation und einer Korrekturrunde.',
                'exact'       => true,
                'anchor'      => 'test-sprint',
            ],
            'tracking_audit' => [
                'name'        => 'Tracking-Audit',
                'description' => 'GA4, GTM und Consent-Bestand geprüft: schriftlicher Befund und priorisierte Fixliste.',
                'exact'       => false,
                'anchor'      => 'angebot-tracking-audit',
            ],
            'server_side'    => [
                'name'        => 'Server-Side-Setup',
                'description' => 'Eigener Server-Side-Container, Enhanced Conversions, Meta CAPI und Consent Mode V2 — produktiv geschaltet, dokumentiert und übergeben.',
                'exact'       => false,
                'anchor'      => 'angebot-server-side',
            ],
            'landingpage'    => [
                'name'        => 'Landingpage',
                'description' => 'Individuelles Template mit Funnel-Logik, sauberen Core Web Vitals und Messbarkeit ab dem ersten Klick.',
                'exact'       => false,
                'anchor'      => 'angebot-landingpage',
            ],
        ];

        foreach ( $whitelabel_offer_map as $offer_key => $offer ) {
            if ( empty( $whitelabel_prices[ $offer_key ]['value'] ) ) {
                continue;
            }

            $price_spec = [
                '@type'                 => 'UnitPriceSpecification',
                'priceCurrency'         => 'EUR',
                'valueAddedTaxIncluded'  => false,
            ];

            // "ab" ist eine Untergrenze, kein Preis. minPrice sagt das
            // maschinenlesbar; price waere eine Zusage, die die Seite
            // ausdruecklich nicht macht.
            if ( $offer['exact'] ) {
                $price_spec['price'] = (int) $whitelabel_prices[ $offer_key ]['value'];
            } else {
                $price_spec['minPrice'] = (int) $whitelabel_prices[ $offer_key ]['value'];
            }

            $whitelabel_offers[] = [
                '@type'           => 'Offer',
                '@id'             => $whitelabel_url . '#' . $offer['anchor'],
                'url'             => $whitelabel_url . '#' . $offer['anchor'],
                'itemOffered'     => [
                    '@type'       => 'Service',
                    'name'        => $offer['name'],
                    'description' => $offer['description'],
                ],
                'priceSpecification' => $price_spec,
                'availability'    => 'https://schema.org/InStock',
            ];
        }

        if ( ! empty( $whitelabel_offers ) ) {
            $schemas[] = [
                '@context'    => 'https://schema.org',
                '@type'       => 'Service',
                '@id'         => $whitelabel_url . '#service',
                'name'        => 'White-Label-Umsetzung für Agenturen',
                'description' => 'WordPress-Entwicklung, technisches SEO, Core Web Vitals, GA4 und GTM, Server-Side-Tracking, Consent Mode V2, Meta CAPI, CRO, Landingpages, CRM-Anbindung und Automation als Subunternehmer für Agenturen — Vertrag mit der Agentur, NDA standardmäßig.',
                'serviceType' => 'White-Label-Umsetzung für Agenturen',
                'url'         => $whitelabel_url,
                'inLanguage'  => 'de',
                'provider'    => hu_person_schema_ref(),
                'areaServed'  => [
                    [ '@type' => 'Country', 'name' => 'DE' ],
                    [ '@type' => 'Country', 'name' => 'AT' ],
                    [ '@type' => 'Country', 'name' => 'CH' ],
                ],
                'audience'    => [
                    '@type'        => 'BusinessAudience',
                    'audienceType' => 'Web-, Performance- und Marketing-Agenturen',
                ],
                'mainEntityOfPage' => [ '@id' => $whitelabel_url . '#about' ],
                'hasOfferCatalog'  => [
                    '@type'           => 'OfferCatalog',
                    'name'            => 'Erstprojekte',
                    'itemListElement' => $whitelabel_offers,
                ],
            ];
        }
    }

    if ( function_exists( 'nexus_get_whitelabel_faq_items' ) ) {
        $whitelabel_faq_entities = array_map(
            static function ( $item ) {
                return [
                    '@type'          => 'Question',
                    'name'           => (string) $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => (string) $item['answer'],
                    ],
                ];
            },
            nexus_get_whitelabel_faq_items()
        );

        if ( ! empty( $whitelabel_faq_entities ) ) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => $whitelabel_url . '#faq',
                'url'        => $whitelabel_url,
                'inLanguage' => 'de',
                'publisher'  => ['@id' => home_url('/#organization')],
                'mainEntity' => $whitelabel_faq_entities,
            ];
        }
    }
    return $schemas;
}

function hu_output_schema()
{
    $google_maps_url = hu_brand_map_url();

    // Organization / LocalBusiness schema
    $org = [
        '@context' => 'https://schema.org',
        '@type'    => ['Organization', 'LocalBusiness'],
        '@id'      => home_url('/#organization'),
        // Name und Description muessen mit hu_normalize_positioned_schema_node()
        // uebereinstimmen. Der Rollen-Claim "Architekt fuer eigene
        // Anfragesysteme" ist ein Hard Ban (docs/standards/BRAND_AND_COPY.md)
        // und wurde bisher nur beim Rendern entfernt.
        'name'     => 'Haşim Üner',
        'alternateName' => hu_brand_alternate_names(),
        'url'      => home_url(),
        'description' => 'WordPress-Entwicklung, technisches SEO, Tracking und Conversion für Unternehmen und Agenturen. Solar- und Wärmepumpen-Anfragesysteme bleiben eine spezialisierte Vertikale mit eigenem Marktcheck.',
        'telephone'   => '+49 176 76596580',
        'email'       => function_exists( 'hu_get_contact_email' ) ? hu_get_contact_email() : 'kontakt@hasimuener.de',
        'vatID'       => str_replace( ' ', '', HU_BUSINESS_VAT_ID ),
        'logo'        => function_exists( 'hu_get_brand_logo_url' ) ? hu_get_brand_logo_url() : content_url( '/uploads/2025/08/cropped-Logo-hasim-uener-1.webp' ),
        'image'       => hu_get_profile_image_url(),
        'founder'     => hu_person_schema_ref(),
        'address'     => [
            '@type' => 'PostalAddress',
            'streetAddress'   => 'Warschauer Str. 5',
            'addressLocality' => 'Pattensen',
            'addressRegion'   => 'Niedersachsen',
            'postalCode'      => '30982',
            'addressCountry'  => 'DE'
        ],
        'geo' => array_merge(
            [ '@type' => 'GeoCoordinates' ],
            hu_get_business_geo_coordinates()
        ),
        'priceRange'  => '€€',
        'currenciesAccepted' => 'EUR',
        'paymentAccepted'    => 'Überweisung',
        'openingHoursSpecification' => [
            [
                '@type'    => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens'     => '08:30',
                'closes'    => '16:00'
            ],
        ],
        'sameAs' => hu_business_same_as_urls(),
        'hasMap' => $google_maps_url,
        'knowsAbout' => [
            'WordPress',
            'Technisches SEO',
            'Core Web Vitals',
            'Conversion Rate Optimization',
            'GA4 Tracking',
            'Server-Side Tagging',
            'B2B Lead Generation',
        ],
        'knowsLanguage' => ['de', 'en', 'tr'],
        'areaServed' => hu_get_business_area_served(),
        // Eine Quelle fuer den Katalog, wie bei knowsAbout. Hier stand bis
        // 2026-09-05 ein zweiter, eigener OfferCatalog — Energy-benannt, mit
        // Money-Page als "Sekundaere lokale B2B-Seite" bezeichnete. Er hat nie
        // eine Seite erreicht: hu_normalize_positioned_schema_node() ersetzt
        // hasOfferCatalog beim Rendern vollstaendig. Genau die Drift, vor der
        // die Kommentare an 'name', 'description' und knowsAbout weiter oben
        // warnen — nur unbemerkt, weil fuer diesen Knoten die No-op-Pruefung
        // fehlte. Sie steht jetzt in scripts/lint-entity-crawler-signals.php.
        'hasOfferCatalog' => function_exists( 'hu_get_positioned_schema_offer_catalog' )
            ? hu_get_positioned_schema_offer_catalog()
            : null,
    ];

    // Der Guard oben haelt den Knoten gueltig, falls die Positionierungsschicht
    // einmal nicht geladen ist. Ein 'hasOfferCatalog' => null im JSON-LD waere
    // eine Aussage ueber ein leeres Angebot; die Eigenschaft gehoert dann raus.
    if ( null === $org['hasOfferCatalog'] ) {
        unset( $org['hasOfferCatalog'] );
    }

    // WebSite schema — root node of the knowledge graph.
    // Multiple schemas (blog/category CollectionPage, agentur WebPage,
    // Ergebnisse CollectionPage) reference this node via isPartOf, so it must
    // exist site-wide; otherwise those references dangle.
    $website = [
        '@context'    => 'https://schema.org',
        '@type'       => 'WebSite',
        '@id'         => home_url('/#website'),
        'url'         => home_url('/'),
        // Wie beim Organization-Knoten: mit hu_normalize_positioned_schema_node()
        // konsistent halten, statt den Hard-Ban-Claim erst beim Rendern zu ersetzen.
        'name'        => 'Haşim Üner',
        'alternateName' => hu_brand_alternate_names(),
        'description' => 'WordPress, technisches SEO, Tracking und Conversion als zusammenhängendes System. Direkte Projekte, White-Label für Agenturen und eine spezialisierte Solar-/Wärmepumpen-Vertikale.',
        'inLanguage'  => 'de',
        'publisher'   => ['@id' => home_url('/#organization')],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => [
                '@type'       => 'EntryPoint',
                'urlTemplate' => home_url('/?s={search_term_string}'),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];

    // Canonical Person node — emitted site-wide so every author/founder @id
    // reference resolves to one authoritative entity instead of inline copies.
    $schemas = [$org, $website, hu_get_person_node()];

    $archive_collection = hu_get_blog_archive_collection_schema();
    if ( is_array( $archive_collection ) ) {
        $schemas[] = $archive_collection;
    }

    // Service definitions (slug => data)
    $service_definitions = [
        'wordpress-website-uebernehmen' => hu_get_wordpress_takeover_service_definition(),
        'webdesign-hannover' => [
            'name'          => 'Webdesign Hannover',
            'description'   => 'Gestaltung und Relaunch von WordPress-Websites für Unternehmen in Hannover und der Region.',
            'serviceType'   => 'Webdesign',
            'serviceOutput' => 'WordPress-Website für mobile Geräte und Desktop',
            'areaServed'    => [
                [ '@type' => 'City', 'name' => 'Hannover' ],
                [ '@type' => 'AdministrativeArea', 'name' => 'Region Hannover' ],
            ],
        ],
        'woocommerce-agentur-hannover' => [
            'name'          => 'WooCommerce Agentur Hannover',
            'description'   => 'Entwicklung, Relaunch und Betreuung von WooCommerce-Shops in der Region Hannover.',
            'serviceType'   => 'WooCommerce-Entwicklung',
            'serviceOutput' => 'WooCommerce-Shop mit geprüftem Checkout und Bestellmessung',
            'areaServed'    => [
                [ '@type' => 'City', 'name' => 'Hannover' ],
                [ '@type' => 'AdministrativeArea', 'name' => 'Region Hannover' ],
            ],
        ],
        'wordpress-wartung' => hu_get_wordpress_maintenance_service_definition(),
        // Der Preis steht auf der Seite (hu_campaign_prices()); die Offers traegt
        // der Service performance-marketing.
        // Sichtbarer Text und Schema nennen dieselbe Leistung, Branche und Region.
        'meta-ads-solar-betreuung' => [
            'name'          => 'Meta-Ads-Betreuung für PV-Betriebe',
            'description'   => 'Persönliche Betreuung laufender Facebook- und Instagram-Kampagnen für Photovoltaikbetriebe mit eigenem Vertrieb: Kampagnensteuerung, Tracking mit Pixel und Conversions API und monatlicher Bericht, der mit dem Vertrieb prüft, welche Anfragen zu Beratungsterminen und Angeboten führen.',
            'serviceType'   => 'Meta-Ads-Betreuung',
            'serviceOutput' => 'Laufend betreute Meta-Kampagnen im Werbekonto des Betriebs und ein Monatsbericht mit Entscheidungen, Prüfmaßstab und Rückfragen an den Vertrieb',
            'areaServed'    => [
                [ '@type' => 'Country', 'name' => 'Deutschland' ],
                [ '@type' => 'Country', 'name' => 'Österreich' ],
                [ '@type' => 'Country', 'name' => 'Schweiz' ],
            ],
        ],
        // Preise und Umfang wie auf der Seite; Betraege aus pricing-canon.php.
        'online-marketing-freelancer' => [
            'name'          => 'Online Marketing Freelancer: laufende Betreuung',
            'description'   => sprintf( 'Laufende Betreuung von WordPress-Website, Google Ads, Meta und Messung mit festem Monatsumfang. Laufzeit %s Monate, danach monatlich kündbar.', hu_pricing_count_word( hu_care_role_term_months() ) ),
            'serviceType'   => 'Online-Marketing-Betreuung',
            'serviceOutput' => 'Betreute Kampagnen, weiterentwickelte und gewartete WordPress-Website, geprüfte Messung, monatliche Testanfrage und Monatsbericht',
            'offers'        => array_map(
                static function ( $offer ) {
                    return [
                        '@type'              => 'Offer',
                        'name'               => $offer[0],
                        'url'                => home_url( '/online-marketing-freelancer/#umfang' ),
                        'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => $offer[1], 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'unitCode' => 'MON' ],
                    ];
                },
                [ [ 'Laufende Betreuung, zwei Werbekanäle', HU_CARE_ROLE_PRICE ], [ 'Laufende Betreuung, ein Werbekanal', HU_CARE_ROLE_ONE_CHANNEL ] ]
            ),
        ],
        'technisches-seo-wordpress' => hu_get_wordpress_technical_seo_service_definition(),

        // Schema == sichtbare Seite: Beschreibung und Angebotskatalog folgen
        // page-wordpress-agentur.php. Jedes Angebot verweist auf den
        // Service-Knoten seiner eigenen Angebotsseite; Preise stehen dort
        // (aus dem Kanon) und werden hier nicht dupliziert.
        'wordpress-agentur-hannover' => [
            'name'          => 'WordPress Agentur Hannover',
            'description'   => hu_get_agentur_meta_description(),
            'serviceType'   => 'WordPress-Entwicklung, Relaunch, Übernahme, technisches SEO und Conversion-Tracking',
            'serviceOutput' => 'WordPress-Website mit technischem SEO, sauberer Messung und geprüfter Anfragestrecke; bei bestehendem Bestand schriftlicher Befund vor dem Umbau; Domain, Hosting, Code und Zugänge laufen auf den Namen des Kunden',
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'Leistungen der WordPress Agentur Hannover',
                'itemListElement' => array_merge( array_map(
                    static function ( $item ) {
                        return [
                            '@type'       => 'Offer',
                            'name'        => $item[1],
                            'url'         => hu_get_commercial_route( $item[0] ),
                            'itemOffered' => [ '@id' => home_url( '/' . $item[2] . '/#service' ) ],
                        ];
                    },
                    [
                        [ 'website', 'WordPress-Website erstellen lassen', 'wordpress-website-erstellen-lassen' ],
                        [ 'landingpage', 'Landingpage für ein Angebot', 'landingpage-erstellen-lassen' ],
                        [ 'takeover', 'Bestehende Website übernehmen', 'wordpress-website-uebernehmen' ],
                        [ 'technical_seo', 'Technisches SEO für WordPress', 'technisches-seo-wordpress' ],
                        [ 'tracking_setup', 'Conversion-Tracking einrichten lassen', 'ga4-tracking-setup' ],
                        [ 'conversion', 'Conversion-Optimierung für B2B', 'conversion-optimierung' ],
                        [ 'maintenance', 'WordPress-Wartung mit Anfrage-Test', 'wordpress-wartung' ],
                    ]
                ), [
                    [
                        '@type'       => 'Offer',
                        'name'        => 'WooCommerce-Bestandsoptimierung',
                        'url'         => home_url( '/wordpress-agentur-hannover/#woocommerce' ),
                        'itemOffered' => [
                            '@type'       => 'Service',
                            '@id'         => home_url( '/wordpress-agentur-hannover/#woocommerce' ),
                            'name'        => 'WooCommerce-Bestandsoptimierung',
                            'description' => 'Bei bestehenden WooCommerce-Shops prüfe ich die Kaufmessung, behebe Probleme im Warenkorb und an der Kasse und übernehme die Wartung.',
                            'provider'    => [ '@id' => home_url( '/#organization' ) ],
                        ],
                    ],
                ] ),
            ],
        ],

        'customer-journey-audit' => [
            'name'        => 'Marktcheck',
            'description' => 'Persönlicher Marktcheck für Solar- und Wärmepumpen-Anbieter: erste Einordnung der Anfragebremsen, eine klare Priorität und der nächste sinnvolle Schritt.',
            'serviceType' => 'Marktcheck',
            'serviceOutput' => 'Persönliche Einschätzung der größten Anfragebremsen auf einer Startseite oder kaufnahen Angebotsseite',
            'offers'      => [
                [
                    '@type'         => 'Offer',
                    'name'          => 'Marktcheck',
                    'price'         => 0,
                    'priceCurrency' => 'EUR',
                    'isAccessibleForFree' => true,
                    'description'   => 'Händischer Marktcheck für Solar- und Wärmepumpen-Anbieter mit unklarer Anfragequalität oder Portal-Abhängigkeit'
                ]
            ]
        ],

        'growth-audit' => [
            'name'        => 'Marktcheck',
            'description' => 'Persönlicher Marktcheck für Solar- und Wärmepumpen-Anbieter: erste Einordnung der Anfragebremsen, eine klare Priorität und der nächste sinnvolle Schritt.',
            'serviceType' => 'Marktcheck',
            'serviceOutput' => 'Persönliche Einschätzung der größten Anfragebremsen auf einer Startseite oder kaufnahen Angebotsseite',
            'offers'      => [
                [
                    '@type'         => 'Offer',
                    'name'          => 'Marktcheck',
                    'price'         => 0,
                    'priceCurrency' => 'EUR',
                    'isAccessibleForFree' => true,
                    'description'   => 'Händischer Marktcheck für Solar- und Wärmepumpen-Anbieter mit unklarer Anfragequalität oder Portal-Abhängigkeit'
                ]
            ]
        ],

        'audit' => [
            'name'        => 'Marktcheck',
            'description' => 'Persönlicher Marktcheck für Solar- und Wärmepumpen-Anbieter: erste Einordnung der Anfragebremsen, eine klare Priorität und der nächste sinnvolle Schritt.',
            'serviceType' => 'Marktcheck',
            'serviceOutput' => 'Persönliche Einschätzung der größten Anfragebremsen auf einer Startseite oder kaufnahen Angebotsseite'
        ],

        '360-deep-dive' => [
            'name'        => 'Vertiefte Folgeanalyse nach dem Marktcheck',
            'description' => 'Persönliche Folgeanalyse nach dem Audit mit priorisierter Entscheidungsvorlage für Positionierung, IA, Measurement und Conversion.',
            'serviceType' => 'Folgeanalyse nach dem Marktcheck',
            'serviceOutput' => 'Priorisierte Entscheidungsvorlage für die nächsten sinnvollen Struktur- und Umsetzungsentscheidungen'
        ],

        // Legacy-Services wordpress-wartung-hannover, wordpress-seo, wordpress-seo-hannover entfernt:
        // Seiten sind 301 auf vorhandene Anker der Agentur-Money-Page konsolidiert,
        // daher keine eigenständigen Service-Schemas mehr — gehören jetzt in die Agentur-Service-Beschreibung.

        'core-web-vitals-optimierung' => [
            'name'        => 'Speed & Core Web Vitals Optimierung',
            'description' => 'Performance-Optimierung mit Fokus auf Ladezeit, LCP, INP, CLS und tragfähige WordPress-Basis.',
            'serviceType' => 'Performance Optimierung',
            'serviceOutput' => 'Stabilere Core Web Vitals, bessere Ladezeiten und priorisierte technische Korrekturen'
        ],

        'core-web-vitals' => [
            'name'        => 'Speed & Core Web Vitals Optimierung',
            'description' => 'Performance-Optimierung mit Fokus auf Ladezeit, LCP, INP, CLS und tragfähige WordPress-Basis.',
            'serviceType' => 'Performance Optimierung',
            'serviceOutput' => 'Stabilere Core Web Vitals, bessere Ladezeiten und priorisierte technische Korrekturen'
        ],

        'tracking-data' => [
            'name'        => 'GA4 & Server-Side Tracking',
            'description' => 'Implementation von GA4, Server-Side GTM und DSGVO-konformem Tracking.',
            'serviceType' => 'Tracking & Analytics',
            'serviceOutput' => 'Saubere Daten & Conversion-Insights'
        ],

        // Einstieg ist die Anfragesystem-Analyse; ihr Preis kommt aus dem Kanon
        // (HU_ANALYSIS_PRICE), wie der sichtbare Betrag auf /conversion-optimierung/.
        'conversion-optimierung' => [
            'name'        => 'Conversion-Optimierung für B2B-Websites',
            'description' => 'Conversion-Optimierung für B2B-Websites mit wenig Traffic: ein schriftlicher Befund der Strecke vom Besuch bis zur Rückmeldung im Vertrieb, danach Umsetzung zu festen Preisen.',
            'serviceType' => 'Conversion-Optimierung',
            'serviceOutput' => 'Schriftlicher Befund mit drei priorisierten Hebeln für mehr brauchbare Anfragen',
            'offers'      => [
                [
                    '@type'         => 'Offer',
                    'name'          => 'Anfragesystem-Analyse',
                    'description'   => 'Festpreis, netto. ' . ( function_exists( 'hu_credit_sentence' ) ? hu_credit_sentence( HU_ANALYSIS_PRICE ) : 'Wird bei Umsetzung angerechnet.' ),
                    'price'         => HU_ANALYSIS_PRICE,
                    'priceCurrency' => 'EUR',
                    'priceSpecification' => [
                        '@type'                 => 'UnitPriceSpecification',
                        'price'                 => HU_ANALYSIS_PRICE,
                        'priceCurrency'         => 'EUR',
                        'valueAddedTaxIncluded' => false,
                    ],
                    'url'           => home_url('/conversion-optimierung/'),
                ],
            ],
        ],

        'wordpress-tech-audit' => [
            'name'        => 'WordPress Tech-Audit',
            'description' => 'KI-gestütztes Tech-Audit, das in 5 Minuten die nackten Zahlen zu Technik, PageSpeed und Tracking-Lücken liefert.',
            'serviceType' => 'Technisches Audit & Analyse',
            'serviceOutput' => 'Objektives Protokoll mit Core Web Vitals, Data-Integrity und Conversion-Insights',
            'offers'      => [
                [
                    '@type'         => 'Offer',
                    'name'          => 'Kostenloses Tech-Audit',
                    'price'         => 0,
                    'priceCurrency' => 'EUR',
                    'isAccessibleForFree' => true,
                    'description'   => 'Kostenlose 5-Minuten-Analyse, die Technik, Speed und Tracking-Lücken aufdeckt'
                ]
            ]
        ],

        'conversion-rate-optimization' => [
            'name'        => 'Conversion Rate Optimierung für WordPress',
            'description' => 'Conversion Rate Optimierung auf WordPress: Angebotsseiten, Proof, CTA-Führung und Formulare für mehr qualifizierte B2B-Anfragen.',
            'serviceType' => 'Conversion Rate Optimierung für WordPress',
            'serviceOutput' => 'Klarere Angebotsseiten, bessere Anfragequalität und belastbarere Leadpfade auf B2B-WordPress-Websites'
        ],

        // Seit 2026-10-30 mit den vier Stufen der Messleiter als Offers, aus
        // demselben Kanon wie die sichtbare Leiter (hu_tracking_product_ladder()).
        'ga4-tracking-setup' => [
            'name'        => 'Conversion Tracking einrichten lassen',
            'description' => 'Conversion-Tracking für eine WordPress-Website mit Messplan, GA4, GTM, Consent-Anbindung, Google Ads und bis zu drei Haupt-Conversions. Server-Side, Meta Conversion API und CRM-Rücksignal als eigene Stufen mit vorab festem Preis.',
            'serviceType' => 'GA4 Tracking Setup & Conversion Tracking',
            'serviceOutput' => 'Geprüfte Haupt-Conversions im Browser mit Messplan, Abnahmeprotokoll und Übergabe in den eigenen Konten',
            'offers'      => function_exists( 'hu_tracking_ladder_offers' ) ? hu_tracking_ladder_offers() : [],
        ],

        // Festpreis aus dem Kanon (HU_LANDINGPAGE_PRICE); Service und
        // sichtbarer Preis auf /landingpage-erstellen-lassen/ lesen dieselbe Zahl.
        'landingpage-erstellen-lassen' => [
            'name'        => 'Landingpage erstellen lassen',
            'description' => 'Landingpage in WordPress zum Festpreis: eine Seite für ein Angebot mit Konzept, Text, Anfrageformular, seitenbezogener Herkunfts- und Conversion-Erfassung sowie Abnahme. Die Messung nutzt verfügbare Kampagnenparameter und vorhandene Konten.',
            'serviceType' => 'Landingpage-Erstellung',
            'serviceOutput' => 'Eine abgenommene WordPress-Landingpage mit Anfrageformular, Einstiegsseite, verfügbaren Kampagnenparametern und der vereinbarten Seiten-Conversion im vorhandenen Setup',
            'offers'      => [
                [
                    '@type'         => 'Offer',
                    'name'          => 'Landingpage zum Festpreis',
                    'price'         => HU_LANDINGPAGE_PRICE,
                    'priceCurrency' => 'EUR',
                    'priceSpecification' => [
                        '@type'                 => 'UnitPriceSpecification',
                        'price'                 => HU_LANDINGPAGE_PRICE,
                        'priceCurrency'         => 'EUR',
                        'valueAddedTaxIncluded' => false,
                    ],
                    'url'           => home_url('/landingpage-erstellen-lassen/'),
                ],
            ],
        ],

        // Einstiegspreis aus dem Kanon (HU_FREELANCER_WEBSITE_MIN); Service und
        // sichtbarer Preis auf /wordpress-website-erstellen-lassen/ lesen dieselbe Zahl.
        'wordpress-website-erstellen-lassen' => [
            'name' => 'Die Anfrage-Website: WordPress-Website erstellen lassen',
            'description' => 'WordPress-Website mit technischer SEO-Basis, geprüfter Anfrage-Strecke und Basis-Daten-Cockpit; Festpreis vorab ausrechnen, alles auf Ihren Namen.',
            'serviceType' => 'WordPress-Website',
            'serviceOutput' => 'Eine abgenommene WordPress-Website mit technischem SEO, geprüfter Anfrage-Strecke, Basis-Daten-Cockpit und Übergabe auf Ihren Namen',
            'offers' => [
                [
                    '@type' => 'Offer',
                    'name' => 'Die Anfrage-Website',
                    'price' => HU_FREELANCER_WEBSITE_MIN,
                    'priceCurrency' => 'EUR',
                    'priceSpecification' => [
                        [ '@type' => 'UnitPriceSpecification', 'price' => HU_FREELANCER_WEBSITE_MIN, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'description' => 'Grundsystem und erste Hauptseite' ],
                        [ '@type' => 'UnitPriceSpecification', 'price' => HU_WEBSITE_PAGE_STANDARD, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'description' => 'zusätzliche Standardseite' ],
                        [ '@type' => 'UnitPriceSpecification', 'price' => HU_WEBSITE_PAGE_SALES, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'description' => 'zusätzliche Leistungs- oder Verkaufsseite' ],
                    ],
                    'url' => home_url('/wordpress-website-erstellen-lassen/'),
                ],
            ],
        ],

        'performance-marketing' => [
            'name'        => 'Google Ads Betreuung',
            'description' => 'Aufbau und persönliche Betreuung von Google Ads, auf Wunsch auch Meta: wöchentliche Kontrolle, ein Anzeigentest je Kanal im Monat, Bericht und Gespräch zum festen Monatspreis, monatlich kündbar, ohne Provision auf das Werbebudget. Die Kampagnen starten erst, wenn eine Testanfrage ankommt.',
            'serviceType' => 'Google Ads',
            'serviceOutput' => 'Laufende Kampagnen mit geprüfter Messung, ein Anzeigentest je Kanal und ein einseitiger Bericht im Monat sowie nach 90 Tagen die Entscheidung: ausbauen, ändern oder beenden',
            'offers'      => [
                [
                    '@type' => 'Offer',
                    'name' => 'Kampagnenaufbau je Kanal',
                    'url' => home_url('/performance-marketing/#betreuung'),
                    'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => HU_CAMPAIGN_SETUP_PRICE, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false ],
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Kampagnenbetreuung, ein Kanal',
                    'url' => home_url('/performance-marketing/#betreuung'),
                    'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => HU_CAMPAIGN_CARE_ONE_CHANNEL, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'unitCode' => 'MON' ],
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Kampagnenbetreuung, zwei Kanäle',
                    'url' => home_url('/performance-marketing/#betreuung'),
                    'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => HU_CAMPAIGN_CARE_TWO_CHANNELS, 'priceCurrency' => 'EUR', 'valueAddedTaxIncluded' => false, 'unitCode' => 'MON' ],
                ],
            ],
        ],

    ];

    /**
     * WICHTIGER FIX:
     * Viele deiner “Seiten” sind Posts (Insights). Daher NICHT nur is_page(),
     * sondern is_singular() (Pages + Posts + CPTs).
     */
    $virtual_ga4 = false;
    if (is_singular() && !is_attachment()) {

        $post_id = get_queried_object_id();
        $slug = $post_id ? get_post_field('post_name', $post_id) : '';

        if (!$slug && function_exists('nexus_get_current_service_cluster_route_slug')) {
            $slug = nexus_get_current_service_cluster_route_slug();
        }
        $virtual_ga4 = ! $post_id && 'ga4-tracking-setup' === $slug;

        if ( function_exists( 'nexus_is_glossary_hub_page' ) && nexus_is_glossary_hub_page() && function_exists( 'nexus_get_glossary_registry' ) ) {
            $term_set = [
                '@context'    => 'https://schema.org',
                '@type'       => 'DefinedTermSet',
                '@id'         => trailingslashit( get_permalink( $post_id ) ) . '#definedtermset',
                'name'        => get_the_title( $post_id ),
                'description' => get_the_excerpt( $post_id ) ? wp_strip_all_tags( get_the_excerpt( $post_id ) ) : 'Glossar für SEO, Tracking, Performance und Conversion mit sauberer Rückführung auf die passenden Primary URLs.',
                'url'         => get_permalink( $post_id ),
                'inLanguage'  => 'de',
            ];

            $defined_terms = [];

            foreach ( nexus_get_glossary_registry() as $term ) {
                if ( 'publish' !== ( $term['status'] ?? '' ) || 'alias' === ( $term['index_policy'] ?? '' ) ) {
                    continue;
                }

                if ( ! function_exists( 'nexus_get_glossary_term_detail_url' ) ) {
                    continue;
                }

                $term_url = nexus_get_glossary_term_detail_url( $term );

                if ( '' === $term_url ) {
                    continue;
                }

                $defined_terms[] = [
                    '@type'       => 'DefinedTerm',
                    '@id'         => trailingslashit( $term_url ) . '#definedterm',
                    'name'        => (string) $term['title'],
                    'description' => (string) ( $term['short_definition'] ?? $term['excerpt'] ?? '' ),
                    'url'         => $term_url,
                    'termCode'    => (string) $term['slug'],
                ];
            }

            if ( ! empty( $defined_terms ) ) {
                $term_set['hasDefinedTerm'] = $defined_terms;
            }

            $schemas[] = $term_set;
        }

        if ( is_singular( 'glossary_term' ) && function_exists( 'nexus_get_glossary_definition' ) ) {
            $term = nexus_get_glossary_definition( get_post( $post_id ) );

            if ( is_array( $term ) ) {
                $term_schema = [
                    '@context'         => 'https://schema.org',
                    '@type'            => 'DefinedTerm',
                    '@id'              => trailingslashit( get_permalink( $post_id ) ) . '#definedterm',
                    'name'             => (string) $term['title'],
                    'description'      => (string) ( $term['short_definition'] ?? $term['excerpt'] ?? '' ),
                    'url'              => get_permalink( $post_id ),
                    'termCode'         => (string) $term['slug'],
                    'inDefinedTermSet' => [
                        '@id' => trailingslashit( function_exists( 'nexus_get_glossary_hub_url' ) ? nexus_get_glossary_hub_url() : home_url( '/glossar/' ) ) . '#definedtermset',
                    ],
                ];

                $schemas[] = $term_schema;
            }
        }

        // Service schema, falls slug matcht
        if ($slug && array_key_exists($slug, $service_definitions)) {
            $def = $service_definitions[$slug];

            $service = [
                '@context'   => 'https://schema.org',
                '@type'      => 'Service',
                '@id'        => home_url('/' . $slug . '/#service'),
                'name'       => $def['name'],
                'description'=> $def['description'],
                'provider'   => ['@id' => home_url('/#organization')],
                'serviceType'=> $def['serviceType'],
                'serviceOutput' => $def['serviceOutput'],
            ];

            if (isset($def['offers'])) {
                $service['offers'] = $def['offers'];
            }

            if (isset($def['areaServed'])) {
                $service['areaServed'] = $def['areaServed'];
            }

            if (isset($def['hasOfferCatalog'])) {
                $service['hasOfferCatalog'] = $def['hasOfferCatalog'];
            }

            $schemas[] = $service;

            if ('wordpress-agentur-hannover' === $slug) {
                // Kein eigener LocalBusiness-Node fuer diese Seite. Der
                // sitewide #organization-Node ist bereits
                // [Organization, LocalBusiness] und traegt dieselbe Adresse,
                // Geo, Telefon, E-Mail, Oeffnungszeiten, hasMap und sameAs —
                // sein areaServed ist sogar eine Obermenge. Ein zweiter Node
                // beschriebe denselben physischen Betrieb unter einer zweiten
                // @id und zwaenge Google zu einer Entitaetsentscheidung, die
                // es nicht treffen muesste. Der lokale Bezug der Seite haengt
                // an Service, Copy und WebPage, nicht an einer Dublette.

                // Kommerzielle Leistungsseite, kein redaktioneller Beitrag: die
                // Seitenentitaet bleibt WebPage, Hauptentitaet ist der Service.
                // Ein zusaetzlicher Article-Node waere hier weder Rich-Result-
                // berechtigt noch inhaltlich zutreffend und setzte nur eine
                // zweite Inhaltsentitaet auf dieselbe URL.
                $agentur_webpage = [
                    '@context'    => 'https://schema.org',
                    '@type'       => 'WebPage',
                    '@id'         => home_url('/wordpress-agentur-hannover/#webpage'),
                    'url'         => home_url('/wordpress-agentur-hannover/'),
                    'name'        => 'WordPress Agentur Hannover',
                    'description' => $def['description'],
                    'inLanguage'  => 'de',
                    'isPartOf'    => ['@id' => home_url('/#website')],
                    'about'       => ['@id' => home_url('/#organization')],
                    'mainEntity'  => ['@id' => home_url('/wordpress-agentur-hannover/#service')],
                    'author'      => hu_person_schema_ref(),
                    'reviewedBy'  => hu_person_schema_ref(),
                ];

                // Aktualitaets- und Bildsignale bleiben erhalten, haengen aber am
                // korrekten Typ statt am entfernten Article-Node.
                $agentur_published_date = get_post_time( DATE_W3C, true, $post_id );
                // Inhalt lebt im Template, nicht im Beitrag: das spätere Datum zählt.
                $agentur_modified_date  = hu_get_template_page_modified_time( $post_id, get_stylesheet_directory() . '/page-wordpress-agentur.php' );

                if ( $agentur_published_date ) {
                    $agentur_webpage['datePublished'] = $agentur_published_date;
                }

                if ( $agentur_modified_date ) {
                    $agentur_webpage['dateModified'] = $agentur_modified_date;
                }

                $agentur_page_image = hu_get_post_schema_image_object( $post_id );
                if ( is_array( $agentur_page_image ) ) {
                    $agentur_webpage['primaryImageOfPage'] = $agentur_page_image;
                }

                if ( hu_should_output_global_breadcrumb_schema() ) {
                    $agentur_webpage['breadcrumb'] = [
                        '@id' => home_url('/wordpress-agentur-hannover/#breadcrumb'),
                    ];
                }

                $schemas[] = $agentur_webpage;
            }
        }

        // Einwand-Sektion der Solar Case Study. Gleiche Quelle wie die
        // sichtbaren Antworten im Template, damit beide nicht auseinanderlaufen.
        if (
            function_exists('hu_is_e3_methodology_case_post')
            && hu_is_e3_methodology_case_post($post_id)
            && function_exists('nexus_get_e3_case_faq_items')
        ) {
            $e3_faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                nexus_get_e3_case_faq_items()
            );

            if (!empty($e3_faq_entities)) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url('/case-study-solar-leadgenerierung/#faq'),
                    'url'        => home_url('/case-study-solar-leadgenerierung/'),
                    'inLanguage' => 'de',
                    'publisher'  => ['@id' => home_url('/#organization')],
                    'mainEntity' => $e3_faq_entities,
                ];
            }
        }

        if ('wordpress-agentur-hannover' === $slug && function_exists('nexus_get_agentur_faq_items')) {
            // Alle sichtbaren FAQ-Items ins Schema spiegeln (Seite rendert den
            // vollen Satz aus nexus_get_agentur_faq_items()); Schema == sichtbarer
            // Inhalt bleibt so konsistent.
            $agentur_faq_items = nexus_get_agentur_faq_items();
            $faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                $agentur_faq_items
            );

            if (!empty($faq_entities)) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url('/wordpress-agentur-hannover/#faq'),
                    'url'        => home_url('/wordpress-agentur-hannover/'),
                    'inLanguage' => 'de',
                    'publisher'  => ['@id' => home_url('/#organization')],
                    'mainEntity' => $faq_entities,
                ];
            }
        }

        // Dieselbe Quelle wie die sichtbaren Fragen im Template.
        $offer_faq_source = [
            'landingpage-erstellen-lassen' => 'nexus_get_landingpage_faq_items',
            'online-marketing-freelancer'  => 'nexus_get_online_marketing_freelancer_faq_items',
        ][ $slug ] ?? '';
        if ('' !== $offer_faq_source && function_exists($offer_faq_source)) {
            $offer_faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                $offer_faq_source()
            );

            if (!empty($offer_faq_entities)) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url('/' . $slug . '/#faq'),
                    'url'        => home_url('/' . $slug . '/'),
                    'inLanguage' => 'de',
                    'publisher'  => ['@id' => home_url('/#organization')],
                    'mainEntity' => $offer_faq_entities,
                ];
            }
        }

        if ('wordpress-website-erstellen-lassen' === $slug && function_exists('nexus_get_website_faq_items')) {
            // Dieselbe Quelle wie die sichtbaren Fragen im Template.
            $website_faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                nexus_get_website_faq_items()
            );

            if (!empty($website_faq_entities)) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url('/wordpress-website-erstellen-lassen/#fragen'),
                    'url'        => home_url('/wordpress-website-erstellen-lassen/'),
                    'inLanguage' => 'de',
                    'publisher'  => ['@id' => home_url('/#organization')],
                    'mainEntity' => $website_faq_entities,
                ];
            }
        }

        if ('woocommerce-agentur-hannover' === $slug) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => home_url('/woocommerce-agentur-hannover/#fragen'),
                'mainEntity' => array_map(static function ($item) {
                    return [
                        '@type' => 'Question',
                        'name' => $item['question'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
                    ];
                }, hu_shop_faq_items()),
            ];
        }

        if ('webdesign-hannover' === $slug && function_exists('hu_webdesign_faq_items')) {
            // Dieselbe Quelle wie die sichtbaren Fragen im Template.
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => home_url('/webdesign-hannover/#fragen'),
                'url'        => home_url('/webdesign-hannover/'),
                'inLanguage' => 'de',
                'mainEntity' => array_map(static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => (string) $item['answer']],
                    ];
                }, hu_webdesign_faq_items()),
            ];
        }

        if ('wordpress-wartung' === $slug && function_exists('hu_maintenance_faq_items')) {
            // Dieselbe Quelle wie die sichtbaren Fragen im Template.
            $maintenance_faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                hu_maintenance_faq_items()
            );

            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => home_url('/wordpress-wartung/#fragen'),
                'url'        => home_url('/wordpress-wartung/'),
                'inLanguage' => 'de',
                'publisher'  => ['@id' => home_url('/#organization')],
                'mainEntity' => $maintenance_faq_entities,
            ];
        }

        if ('conversion-optimierung' === $slug && function_exists('nexus_get_conversion_faq_items')) {
            // Dieselbe Quelle wie die sichtbaren Fragen im Template.
            $conversion_faq_entities = array_map(
                static function ($item) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                nexus_get_conversion_faq_items()
            );

            if (!empty($conversion_faq_entities)) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url('/conversion-optimierung/#faq'),
                    'url'        => home_url('/conversion-optimierung/'),
                    'inLanguage' => 'de',
                    'publisher'  => ['@id' => home_url('/#organization')],
                    'mainEntity' => $conversion_faq_entities,
                ];
            }
        }

        if ( $slug && function_exists( 'nexus_get_service_cluster_page_faq_entities' ) ) {
            $cluster_faq_entities = nexus_get_service_cluster_page_faq_entities( $slug );

            if ( ! empty( $cluster_faq_entities ) ) {
                $faq_schema = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => home_url( '/' . $slug . '/#faq' ),
                    'url'        => home_url( '/' . $slug . '/' ),
                    'inLanguage' => 'de',
                    'publisher'  => [ '@id' => home_url( '/#organization' ) ],
                    'mainEntity' => $cluster_faq_entities,
                ];

                $schemas[] = $faq_schema;
            }
        }

        // Personenseite: ProfilePage referencing the canonical Person node,
        // which is emitted site-wide — no second inline Person needed here.
        if ($slug === 'hasim-uener') {
            $profilePage = [
                '@context' => 'https://schema.org',
                '@type'    => 'ProfilePage',
                '@id'      => hu_person_profile_url() . '#profile',
                'url'      => hu_person_profile_url(),
                'name'     => 'Haşim Üner',
                'mainEntity' => ['@id' => hu_person_schema_id()],
                'inLanguage' => 'de',
                'about'    => ['@id' => hu_person_schema_id()]
            ];

            $schemas[] = $profilePage;
        }

        // The SEO cornerstone template emits its own Article node; a second
        // BlogPosting for the same URL would duplicate the content entity.
        if ( is_singular( 'post' ) && $post_id
            && ! ( function_exists( 'hu_is_seo_cornerstone_article' ) && hu_is_seo_cornerstone_article() ) ) {
            $author_id         = (int) get_post_field( 'post_author', $post_id );
            $author_name       = $author_id ? get_the_author_meta( 'display_name', $author_id ) : 'Haşim Üner';
            $author_name       = hu_normalize_brand_text( $author_name );
            $post_permalink    = get_permalink( $post_id );
            $post_description  = get_the_excerpt( $post_id );
            $post_description  = $post_description ? wp_strip_all_tags( $post_description ) : wp_strip_all_tags( get_the_title( $post_id ) );
            $post_headline     = get_the_title( $post_id );
            $post_slug         = (string) get_post_field( 'post_name', $post_id );
            $route_schema      = [];

            if ( 'aroundhome-solar-einordnung' === $post_slug ) {
                $route_schema      = hu_get_aroundhome_decision_schema_data( $post_id, $post_description );
                $post_headline     = $route_schema['headline'];
                $post_description  = $route_schema['description'];
            }

            if ( 'checkfox-solar-waermepumpe-einordnung' === $post_slug ) {
                $route_schema['dateModified'] = hu_get_decision_cockpit_modified_time( $post_id, $post_slug );
            }
            $post_image        = hu_get_post_schema_image_object( $post_id );
            $published_date    = get_post_time( DATE_W3C, true, $post_id );
            $modified_date     = get_post_modified_time( DATE_W3C, true, $post_id );

            if ( ! empty( $route_schema['dateModified'] ) ) {
                $modified_date = $route_schema['dateModified'];
            }

            $blog_posting = [
                '@context'         => 'https://schema.org',
                '@type'            => 'BlogPosting',
                '@id'              => trailingslashit( $post_permalink ) . '#blogposting',
                'mainEntityOfPage' => [ '@id' => trailingslashit( $post_permalink ) . '#webpage' ],
                'headline'         => $post_headline,
                'description'      => $post_description,
                'datePublished'    => $published_date,
                'dateModified'     => $modified_date,
                'inLanguage'       => 'de',
                'author'           => hu_person_schema_ref( true, $author_name ),
                'publisher'        => ['@id' => home_url('/#organization')],
                'isPartOf'         => [
                    '@type' => 'Blog',
                    '@id'   => home_url('/blog/#blog'),
                    'url'   => home_url('/blog/'),
                    'name'  => 'Insights',
                ],
            ];

            if ( is_array( $post_image ) ) {
                $blog_posting['image'] = $post_image;
            }

            $schemas[] = $blog_posting;
        }

        if ( function_exists( 'hu_is_e3_methodology_case_post' ) && hu_is_e3_methodology_case_post( $post_id ) ) {
            $e3_article = [
                '@context'         => 'https://schema.org',
                '@type'            => 'Article',
                '@id'              => home_url('/case-study-solar-leadgenerierung/#article'),
                'url'              => home_url('/case-study-solar-leadgenerierung/'),
                'mainEntityOfPage' => home_url('/case-study-solar-leadgenerierung/'),
                'headline'         => function_exists( 'hu_get_e3_methodology_case_title' ) ? hu_get_e3_methodology_case_title() : 'Solar Case Study: Cost per Lead von 150 € auf 22 € gesenkt',
                'description'      => function_exists( 'hu_get_e3_methodology_case_description' ) ? hu_get_e3_methodology_case_description() : '',
                'inLanguage'       => 'de',
                'author'           => hu_person_schema_ref( true ),
                'publisher'        => ['@id' => home_url('/#organization')],
                'about'            => [
                    [
                        '@type' => 'Thing',
                        'name'  => 'Anfragesysteme für Solar- und Wärmepumpen-Anbieter',
                    ],
                ],
            ];

            $modified_date = get_post_modified_time( DATE_W3C, true, $post_id );

            if ( $modified_date ) {
                $e3_article['dateModified'] = $modified_date;
            }

            $e3_article_image = hu_get_post_schema_image_object( $post_id );
            if ( is_array( $e3_article_image ) ) {
                $e3_article['image'] = $e3_article_image;
            }

            $schemas[] = $e3_article;
        }

        if ( 'referenzen' === $slug ) {
            $schemas[] = hu_get_reference_collection_schema();
        }

        // Ergebnisse hub: CollectionPage schema
        if ($slug === 'case-studies' || $slug === 'case-studies-e-commerce' || $slug === 'ergebnisse') {
            $collection = [
                '@context' => 'https://schema.org',
                '@type'    => 'CollectionPage',
                '@id'      => home_url('/' . $slug . '/#collection'),
                'url'      => home_url('/' . $slug . '/'),
                'name'     => 'Ergebnisse',
                'headline' => 'Ergebnisse und Case Studies von Haşim Üner',
                'description' => 'Öffentliche Case Studies und nachvollziehbare Systemlogik als Proof-Layer für WordPress-, SEO-, Tracking- und CRO-Arbeit.',
                'inLanguage' => 'de',
                'isPartOf' => ['@id' => home_url('/#website')],
                'about' => ['@id' => home_url('/#organization')],
                'hasPart' => [
                    [
                        '@type' => 'Article',
                        'name'  => 'Solar Case Study',
                        'url'   => home_url('/case-study-solar-leadgenerierung/')
                    ],
                ],
            ];

            $schemas[] = $collection;
        }

        if ( in_array( $slug, [ 'whitelabel-retainer', 'whitelabel-retainer-proof', 'whitelabel' ], true ) ) {
            $schemas = array_merge( $schemas, hu_get_whitelabel_schema_nodes( $slug ) );
        }

        if ( 'aroundhome-solar-einordnung' === $slug && function_exists( 'nexus_get_aroundhome_faq_items' ) ) {
            $aroundhome_url          = home_url( '/aroundhome-solar-einordnung/' );
            $aroundhome_faq_entities = array_map(
                static function ( $item ) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                nexus_get_aroundhome_faq_items()
            );

            if ( ! empty( $aroundhome_faq_entities ) ) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => $aroundhome_url . '#faq',
                    'url'        => $aroundhome_url,
                    'inLanguage' => 'de',
                    'publisher'  => [ '@id' => home_url( '/#organization' ) ],
                    'mainEntity' => $aroundhome_faq_entities,
                ];
            }
        }

        if ( 'checkfox-solar-waermepumpe-einordnung' === $slug && function_exists( 'nexus_get_checkfox_faq_items' ) ) {
            $checkfox_url          = home_url( '/checkfox-solar-waermepumpe-einordnung/' );
            $checkfox_faq_entities = array_map(
                static function ( $item ) {
                    return [
                        '@type'          => 'Question',
                        'name'           => (string) $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => (string) $item['answer'],
                        ],
                    ];
                },
                nexus_get_checkfox_faq_items()
            );

            if ( ! empty( $checkfox_faq_entities ) ) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    '@id'        => $checkfox_url . '#faq',
                    'url'        => $checkfox_url,
                    'inLanguage' => 'de',
                    'publisher'  => [ '@id' => home_url( '/#organization' ) ],
                    'mainEntity' => $checkfox_faq_entities,
                ];
            }
        }

        /**
         * FAQ schema from save-time cache.
         *
         * Dynamic FAQ extraction is intentionally not run during frontend
         * rendering; save_post fills _hu_faq_schema_entities_json once.
         */
        global $post;
        if ( isset( $post ) && $post instanceof WP_Post ) {
            $template_owns_faq_schema = (
                in_array( $slug, [ 'woocommerce-agentur-hannover', 'technisches-seo-wordpress', 'wordpress-website-uebernehmen', 'referenzen', 'ergebnisse', 'case-studies-e-commerce', 'case-studies', 'hasim-uener', 'wordpress-agentur-hannover', 'wordpress-freelancer-hannover', 'server-side-tracking-b2b', 'aroundhome-solar-einordnung', 'whitelabel-retainer', 'whitelabel-retainer-proof', 'whitelabel', 'landingpage-erstellen-lassen', 'wordpress-website-erstellen-lassen', 'wordpress-wartung', 'meta-ads-solar-betreuung', 'online-marketing-freelancer' ], true )
                // Template-owned pages must not emit FAQs from invisible editor caches.
                || is_page_template( 'page-ergebnisse.php' )
                || is_page_template( 'page-case-studies-e-commerce.php' )
                || is_page_template( 'page-wordpress-freelancer-hannover.php' )
                || ( function_exists( 'nexus_is_service_cluster_page' ) && nexus_is_service_cluster_page( $slug ) )
                || ( function_exists( 'hu_is_seo_cornerstone_article' ) && hu_is_seo_cornerstone_article() )
                // Die Solar Case Study emittiert ihren FAQPage-Knoten oben selbst.
                || ( function_exists( 'hu_is_e3_methodology_case_post' ) && hu_is_e3_methodology_case_post( $post_id ) )
                // Homepage FAQs are template-owned. Never publish stale editor FAQ data.
                // front-page.php builds the FAQPage node from the same array that
                // renders the visible answers.
                || is_front_page()
            );

            if ( ! $template_owns_faq_schema ) {
                $faq_entities = hu_get_cached_post_faq_schema_entities( $post->ID );

                if ( ! empty( $faq_entities ) ) {
                    $faq_base  = is_front_page() ? home_url( '/' ) : home_url( '/' . ( $slug ?: '' ) . '/' );
                    $schemas[] = [
                        '@context'   => 'https://schema.org',
                        '@type'      => 'FAQPage',
                        '@id'        => $faq_base . '#faq',
                        'url'        => $faq_base,
                        'inLanguage' => 'de',
                        'publisher'  => ['@id' => home_url('/#organization')],
                        'mainEntity' => $faq_entities,
                    ];
                }
            }
        }

        // Generic WebPage container — anchors this view in the knowledge graph
        // for the long tail of pages without a dedicated page-type node.
        $generic_webpage = hu_build_generic_webpage_schema( $post_id, $slug );
        if ( is_array( $generic_webpage ) ) {
            if ( empty( $generic_webpage['mainEntity'] ) && $slug && ( array_key_exists( $slug, $service_definitions ) || 'server-side-tracking-b2b' === $slug ) ) {
                $generic_webpage['mainEntity'] = [ '@id' => home_url( '/' . $slug . '/#service' ) ];
            }

            $schemas[] = $generic_webpage;
        }
    }

    // ── BreadcrumbList Schema ─────────────────────────────────────
    // Output on pages that do not already provide route-specific breadcrumbs.
    if ( hu_should_output_global_breadcrumb_schema() ) {
        $breadcrumb_items = [];
        $bc_position      = 1;

        // Always start with Home
        $breadcrumb_items[] = [
            '@type'    => 'ListItem',
            'position' => $bc_position++,
            'name'     => 'Start',
            'item'     => home_url( '/' ),
        ];

        if ( is_singular( 'post' ) ) {
            // Blog > Category > Post
            $blog_page_id = get_option( 'page_for_posts' );
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => $blog_page_id ? get_the_title( $blog_page_id ) : 'Blog',
                'item'     => $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/blog/' ),
            ];

            $categories = get_the_category();
            if ( $categories ) {
                $primary = $categories[0];
                $breadcrumb_items[] = [
                    '@type'    => 'ListItem',
                    'position' => $bc_position++,
                    'name'     => $primary->name,
                    'item'     => get_category_link( $primary->term_id ),
                ];
            }

            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => get_the_title(),
            ];

        } elseif ( is_singular( 'glossary_term' ) ) {
            // Glossar > Term
            $glossar_hub_url = function_exists( 'nexus_get_glossary_hub_url' ) ? nexus_get_glossary_hub_url() : home_url( '/glossar/' );
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => 'Glossar',
                'item'     => $glossar_hub_url,
            ];
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => get_the_title(),
            ];

        } elseif ( is_page() ) {
            // Pages with parent hierarchy
            $page_id   = get_queried_object_id();
            $ancestors = $page_id ? array_reverse( get_post_ancestors( $page_id ) ) : [];
            foreach ( $ancestors as $ancestor_id ) {
                $breadcrumb_items[] = [
                    '@type'    => 'ListItem',
                    'position' => $bc_position++,
                    'name'     => get_the_title( $ancestor_id ),
                    'item'     => get_permalink( $ancestor_id ),
                ];
            }
            $page_name = hu_get_tracking_schema_page_name( $virtual_ga4 ? 'ga4-tracking-setup' : (string) get_post_field( 'post_name', $page_id ) );
            if ( '' === $page_name ) {
                $page_name = function_exists( 'hu_is_e3_methodology_case_post' ) && hu_is_e3_methodology_case_post( $page_id )
                    ? hu_get_e3_methodology_case_schema_name()
                    : get_the_title();
            }
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => $page_name,
                'item'     => $virtual_ga4 ? home_url( '/ga4-tracking-setup/' ) : get_permalink( $page_id ),
            ];

        } elseif ( is_category() ) {
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => single_cat_title( '', false ),
            ];

        } elseif ( is_home() ) {
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => 'Blog',
            ];

        } elseif ( is_tag() || is_tax() ) {
            $breadcrumb_items[] = [
                '@type'    => 'ListItem',
                'position' => $bc_position++,
                'name'     => single_term_title( '', false ),
            ];
        }

        if ( count( $breadcrumb_items ) > 1 ) {
            $breadcrumb_schema = [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $breadcrumb_items,
            ];

            // Stable @id so the generic WebPage node can reference this
            // breadcrumb on singular views.
            $bc_object_id = get_queried_object_id();
            if ( is_singular() && ( $bc_object_id || $virtual_ga4 ) ) {
                $bc_permalink = $virtual_ga4 ? home_url( '/ga4-tracking-setup/' ) : get_permalink( $bc_object_id );
                if ( $bc_permalink ) {
                    $breadcrumb_schema['@id'] = trailingslashit( $bc_permalink ) . '#breadcrumb';
                }
            }

            $schemas[] = $breadcrumb_schema;
        }
    }

    // Output each schema as JSON-LD
    foreach ($schemas as $schema) {
        $json = wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        if ($json) {
            echo '<script type="application/ld+json">' . $json . '</script>';
        }
    }
}

add_action('wp_head', 'hu_output_schema', 10);
