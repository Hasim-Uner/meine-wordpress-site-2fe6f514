<?php
/**
 * Berliner Event-Entwurf: Dankesseite für beide Fassungen. Zeigt die Tafel des Gastes mit seiner Gästezahl und seinem Namen.
 *
 * Erwartet: $hu_hell (wahr: Fassung bei Tag, dann steht die Überschrift auf dem Tischtuch). Texte setzt event-tafel-danke-skript.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
$hu_tag = ! empty( $hu_hell );
?>
<section id="danke" data-tisch="rot" aria-labelledby="dh">
<div class="dbuehne"<?php echo $hu_tag ? '' : ' data-voll'; ?>>
 <div class="inn dkopf"><h1 id="dh" tabindex="-1"><span data-d="danke">Danke.</span> <span>Jetzt sind wir dran.</span></h1><p>Eure Anfrage liegt in Berlin auf dem Tisch. Unser Team meldet sich <span data-d="weg"></span></p></div>
 <div class="dbild"<?php echo $hu_tag ? ' data-voll' : ''; ?>></div>
 <div class="inn dfuss"><p class="unterbild"><b class="zahl" data-dn aria-hidden="true"></b><span><b data-d="plaetze"></b><span data-d="bild"></span></span></p>
  <div class="karte"><span>Dieser Platz ist für</span><strong data-d="firma"></strong><span data-d="karte"></span></div></div>
</div>
<div class="inn dweiter">
 <div class="dzwei"><div><h2>So geht es weiter.</h2><ol class="folge"><li><b>Wir schauen in den Kalender.</b><span data-d="termin"></span></li><li><b>Ihr bekommt euer Angebot.</b><span data-d="angebot"></span></li><li><b>Ihr entscheidet in Ruhe.</b><span>Bis zu eurer Zusage ist nichts verbindlich.</span></li></ol></div>
 <div class="dangaben"><h3>Das habt ihr uns geschickt</h3><dl><dt>Gäste</dt><dd data-d="gaeste"></dd><dt>Anlass</dt><dd data-d="anlass"></dd><dt>Aufbau</dt><dd data-d="aufbau"></dd><dt>Wann</dt><dd data-d="monat"></dd><dt>Kontakt</dt><dd data-d="kontakt"></dd></dl></div></div>
 <div class="dteam"><div><h2 data-d="frage"></h2><p data-d="fragetext"></p></div><div><blockquote data-d="nachricht"></blockquote><div class="knr"><button class="knopf" type="button" data-kopie>Nachricht kopieren</button><a class="knopf leer" data-team href="#">Als Mail öffnen</a></div><p class="klein" role="status" data-kok></p></div></div>
 <p class="entwurf">Nur im Entwurf: Es wurde nichts verschickt. Auf der fertigen Seite geht eine Kopie an eure E-Mail-Adresse. <button type="button" class="zu" data-neu>Zurück zur Seite</button></p>
</div></section>
