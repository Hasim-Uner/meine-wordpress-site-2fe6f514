<?php
/**
 * Geschützter Entwurf: Event-Landingpage La Cocina Berlin.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

nocache_headers();
$submitted = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' );
$given     = $submitted && is_string( $_POST['event_password'] ?? null ) ? wp_unslash( $_POST['event_password'] ) : '';

if ( current_user_can( 'manage_options' ) || hash_equals( hu_event_guest_password(), $given ) ) {
	require __DIR__ . '/template-parts/event-berlin.php';
	return;
}

get_header();
?>
<main class="site-main">
	<section class="ct-container-narrow" data-vertical-spacing="top:bottom">
		<h1>La Cocina Berlin · Entwurf der Eventseite</h1>
		<form method="post" action="<?php echo esc_url( home_url( '/la-cocina/berlin/' ) ); ?>" class="post-password-form">
			<?php if ( $submitted ) : ?>
				<p role="alert">Das Passwort stimmt nicht. Bitte versuche es erneut.</p>
			<?php endif; ?>
			<p><label for="event-password">Gästepasswort</label>
				<input id="event-password" name="event_password" type="password" autocomplete="current-password" required></p>
			<button type="submit" class="ct-button">Entwurf öffnen</button>
		</form>
	</section>
</main>
<?php
get_footer();
