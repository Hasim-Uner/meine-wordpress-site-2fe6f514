<?php
/**
 * Leiste zum Wechseln zwischen den beiden Fassungen. Nur für die geschützte Vorschau.
 * Erwartet $hu_args und $hu_fassung aus template-event-berlin.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_args    = $hu_args ?? [];
$hu_fassung = $hu_fassung ?? '';
?>
<style>
.wechsel{display:flex;justify-content:center;gap:6px;background:#2a2521;color:#faf8f5;font:600 16px/1.2 Ysabeau,sans-serif}
.wechsel a{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;color:inherit;text-decoration:none;box-shadow:inset 0 0 0 transparent}
.wechsel a:hover{text-decoration:underline;text-underline-offset:5px}
.wechsel a[aria-current]{box-shadow:inset 0 -3px #faf8f5}
.wechsel a:focus-visible{outline:2px solid #faf8f5;outline-offset:-4px}
@media(prefers-reduced-motion:no-preference){@view-transition{navigation:auto}}
@media(max-width:480px){.wechsel{gap:0;justify-content:space-around}.wechsel a{padding:0 8px}}
</style>
<nav class="wechsel" aria-label="Fassungen der Vorschau">
	<a href="<?php echo esc_url( hu_event_tafel_url( $hu_args + [ 'fassung' => '1' ] ) ); ?>"<?php echo '1' === $hu_fassung ? ' aria-current="page"' : ''; ?>>1 Bei Tageslicht</a>
	<a href="<?php echo esc_url( hu_event_tafel_url( $hu_args + [ 'fassung' => '2' ] ) ); ?>"<?php echo '2' === $hu_fassung ? ' aria-current="page"' : ''; ?>>2 Bei Kerzenlicht</a>
	<a href="<?php echo esc_url( hu_event_tafel_url( $hu_args ) ); ?>">Übersicht</a>
</nav>
