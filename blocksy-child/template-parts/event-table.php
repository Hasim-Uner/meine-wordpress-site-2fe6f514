<?php
/** Draufsicht der Beispieltafel mit zweimal zwölf Gedecken. */
defined( 'ABSPATH' ) || exit;
?>
<svg id="hu-ed-table" role="img" aria-label="Illustration einer langen Tafel mit 24 Gedecken, Kräutern und Kerzen">
  <defs>
    <linearGradient id="ed-wood" x2="0" y2="1">
      <stop stop-color="#855137"/><stop offset=".5" stop-color="#b0774d"/><stop offset="1" stop-color="#785035"/>
    </linearGradient>
    <radialGradient id="ed-china" cx=".42" cy=".42" r=".57">
      <stop stop-color="#fffdf6"/><stop offset=".68" stop-color="#eee3cf"/><stop offset=".78" stop-color="#d8ccb3"/>
      <stop offset=".88" stop-color="#fffcf2"/><stop offset="1" stop-color="#e2d6be"/>
    </radialGradient>
    <radialGradient id="ed-light">
      <stop stop-color="#fffde3"/><stop offset=".16" stop-color="#ffe592"/><stop offset=".49" stop-color="#ffc051" stop-opacity=".35"/>
      <stop offset="1" stop-color="#ffa134" stop-opacity="0"/>
    </radialGradient>
    <pattern id="ed-grain" width="265" height="43" patternUnits="userSpaceOnUse">
      <path d="M0 1h265M0 21q40 3 95 0t170 0M0 34q54 5 85 1t180-1M0 14q80-8 161-3t104 3" stroke="#572a18" fill="none" opacity=".4"/>
      <path d="M0 4h265M0 26q80-6 168 0t97 0" stroke="#efbd85" opacity=".3" fill="none"/>
    </pattern>
    <pattern id="ed-flax" width="4" height="4" patternUnits="userSpaceOnUse">
      <path d="M0 1h4M2 0v4" stroke="#faf2ce" opacity=".13"/>
    </pattern>
    <filter id="ed-shadow" x="-30%" y="-40%" width="170%" height="190%">
      <feDropShadow dx="2" dy="4" stdDeviation="3" flood-color="#26140a" flood-opacity=".5"/>
    </filter>
    <g id="ed-sprig">
      <path d="M-31 9Q-13 0 31-8" fill="none" stroke="#7f914b" stroke-width="2"/>
      <path fill="#476139" d="M-19 4Q-40 4-42-8Q-25-10-19 4M0-2Q-23-5-24-18Q-8-19 0-2M18-6Q1-9 0-23Q16-20 18-6M22-6Q32-25 47-15Q42-6 22-6"/>
      <path fill="#92a458" d="M-14 3Q-11 21-29 22Q-25 7-14 3M3-2Q-8 5-5 16Q7 14 3-2M16-5Q15 10 33 10Q30-3 16-5"/>
      <path fill="none" stroke="#c9c686" d="M-19 4l-17-9M0-2l-19-13M18-6L5-18M23-6l17-8M-14 3l-11 14M16-8l12 14"/>
    </g>
    <g id="ed-place">
      <circle r="35" fill="url(#ed-china)" stroke="#d1b683"/>
      <circle r="31.5" fill="none" stroke="#7e7049"/>
      <circle r="24" fill="none" stroke="#c3b491"/>
      <path d="M-42-27v11m3-11v11m-6-11v11q3 7 6 0m-3 3v39M41-27q-5 4-4 25h4v28" stroke="#ffdfa4" stroke-width="2.2" stroke-linecap="round" fill="none"/>
      <g transform="rotate(22)">
        <rect x="-12" y="-31" width="24" height="62" fill="#8b361d"/>
        <path fill="#c95b2f" d="M-10-31H9v62h-19z"/><path fill="#ab4424" d="M-6-31H-1v62H-6z"/>
        <path stroke="#f6d197" d="M-12-2h24M-12 1h24M-12 4h24" stroke-width="1.5"/>
        <use href="#ed-sprig" transform="translate(0 -5) rotate(-75) scale(.45)"/>
      </g>
      <circle cx="37" cy="-41" r="11" stroke="#f4dbb4" fill="#faf3d4" fill-opacity=".18"/>
      <circle cx="37" cy="-41" r="8" stroke="#fff4de" stroke-dasharray="17 6 8 20" fill="#623124" fill-opacity=".48"/>
    </g>
    <!-- One pair per repeat, with an upright booking mark on both sides. -->
    <pattern id="ed-pair" x="12" width="98" height="300" patternUnits="userSpaceOnUse" viewBox="0 0 98 300">
      <g filter="url(#ed-shadow)">
        <use href="#ed-place" transform="translate(49 51) rotate(180)"/>
        <use href="#ed-place" transform="translate(49 249)"/>
      </g>
    </pattern>
    <pattern id="ed-booking" x="12" width="98" height="300" patternUnits="userSpaceOnUse" viewBox="0 0 98 300">
      <g fill="#233d32" stroke="#fffdf6" stroke-width="2">
        <circle cx="49" cy="51" r="16"/><circle cx="49" cy="249" r="16"/>
        <path d="M41 51l5 5 11-11M41 249l5 5 11-11" fill="none" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
      </g>
    </pattern>
    <g id="ed-candle">
      <circle r="15" fill="#8e5528"/><circle r="12" fill="#fff8d4"/><circle r="8" fill="#df9746"/>
      <circle r="57" fill="url(#ed-light)"/><ellipse rx="3" ry="6" fill="white"/>
    </g>
    <g id="ed-salad">
      <circle r="35" fill="url(#ed-china)"/><circle r="28" fill="#37482e"/>
      <?php for ( $leaf = 0; $leaf < 7; ++$leaf ) : ?>
        <g transform="rotate(<?php echo (int) ( $leaf * 360 / 7 ); ?>)">
          <use href="#ed-sprig" transform="translate(0 15) scale(.42)"/>
          <circle cx="6" cy="19" r="5" fill="#e95223"/><path d="M3 18q2-4 6 0" stroke="#ffd29c" fill="none"/>
          <rect x="-6" y="8" width="6" height="8" fill="#ffedcf"/>
        </g>
      <?php endfor; ?>
    </g>
    <g id="ed-centre">
      <use href="#ed-sprig" transform="translate(56 146) rotate(28) scale(1.2)"/>
      <use href="#ed-sprig" transform="translate(116 159) rotate(-33)"/>
      <use href="#ed-sprig" transform="translate(195 141) rotate(205)"/>
      <use href="#ed-sprig" transform="translate(325 156) rotate(19) scale(1.4)"/>
      <use href="#ed-sprig" transform="translate(451 149) rotate(174) scale(1.15)"/>
      <use href="#ed-salad" x="250" y="150"/>
      <use href="#ed-candle" x="151" y="150"/>
      <use href="#ed-candle" x="385" y="150"/>
    </g>
  </defs>
  <svg viewBox="0 0 1200 300" preserveAspectRatio="xMidYMid slice">
    <rect width="1200" height="300" fill="url(#ed-wood)"/>
    <rect width="1200" height="300" fill="url(#ed-grain)"/>
    <rect y="95" width="1200" height="110" fill="#233d32"/>
    <rect y="95" width="1200" height="110" fill="url(#ed-flax)"/>
    <path d="M0 100h1200M0 200h1200" stroke="#e4bc77" stroke-dasharray="4 3" opacity=".8"/>
    <use href="#ed-centre"/><use href="#ed-centre" transform="rotate(180 600 150)"/>
  </svg>
  <!-- Only the runner can be cropped. Both rows always fit the full table width. -->
  <svg height="50%" viewBox="0 0 1200 150" preserveAspectRatio="xMidYMin meet">
    <rect x="12" width="1176" height="150" fill="url(#ed-pair)"/>
    <rect class="booking-marks" x="12" width="1176" height="150" fill="url(#ed-booking)"/>
  </svg>
  <svg y="50%" height="50%" viewBox="0 150 1200 150" preserveAspectRatio="xMidYMax meet">
    <rect x="12" y="150" width="1176" height="150" fill="url(#ed-pair)"/>
    <rect class="booking-marks" x="12" y="150" width="1176" height="150" fill="url(#ed-booking)"/>
  </svg>
</svg>
