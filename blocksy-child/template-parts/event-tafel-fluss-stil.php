<?php
/**
 * Stile zu event-tafel-fluss.php, für beide Fassungen.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
?>
/* Fließen */
.wo{display:inline-block}.fliesst .wo{opacity:0;transform:translateY(.55em);transition:opacity .5s ease-out,transform .8s cubic-bezier(.22,1,.36,1)}.fliesst .auf .wo{opacity:1;transform:none}.fliesst .steigt{opacity:0;transform:translateY(26px);transition:opacity .6s ease-out,transform .9s cubic-bezier(.22,1,.36,1)}.fliesst .steigt.auf{opacity:1;transform:none}.fliesst .voll:not(.wurf){overflow:hidden;background:none}
.kopf svg{display:block;width:auto;fill:currentColor}
/* Tastaturrahmen auf dunklem Grund hell, Knöpfe geben beim Drücken nach, Text unter Zahlen enger */
:is(.kopf,.fuss,.leiste) :focus-visible{outline-color:var(--tuch)}
.knopf:active{background:#5f0b0e;transform:translateY(1px)}.leer:active{background:#3a332e;color:var(--tuch)}.anz button.k:active{transform:scale(.95)}
.gang .zahl+small{display:block;margin-top:10px;line-height:1.4}
