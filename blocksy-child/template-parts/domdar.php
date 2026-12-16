<?php
/** Neue Bildentwürfe zum ehemaligen eigenen Shop, einmal pro Seite. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$images = get_stylesheet_directory_uri() . '/assets/img/';
?>
<fieldset class="domdar">
	<legend class="nur-vorlesen">Domdar · Bildentwurf auswählen</legend>
	<input class="nur-vorlesen" type="radio" name="domdar" id="domdar-bambus" checked aria-controls="domdar-kueche">
	<label for="domdar-bambus">Küchenhelfer</label>
	<div class="domdar-motiv" id="domdar-kueche">
		<img src="<?php echo esc_url( $images . 'webdesign-domdar.webp' ); ?>" width="1200" height="800" <?php echo ! empty( $args['hero'] ) ? 'fetchpriority="high"' : 'loading="lazy"'; ?> alt="Küchenhelfer aus Bambus und eine Spülbürste im warmen Streiflicht">
		<span>Aus Bambus.<br><i>Für jeden Tag.</i></span>
	</div>
	<input class="nur-vorlesen" type="radio" name="domdar" id="domdar-glas" aria-controls="domdar-vorrat">
	<label for="domdar-glas">Vorratsgläser</label>
	<div class="domdar-motiv" id="domdar-vorrat">
		<img src="<?php echo esc_url( $images . 'webdesign-glas.webp' ); ?>" width="1200" height="800" loading="lazy" alt="Vorratsgläser mit Bambusdeckel und Korkverschluss">
		<span>Unter Glas.<br><i>Luftdicht.</i></span>
	</div>
	<img class="domdar-logo" src="<?php echo esc_url( $images . 'webdesign-domdar.svg' ); ?>" width="560" height="530" alt="Domdar">
</fieldset>
