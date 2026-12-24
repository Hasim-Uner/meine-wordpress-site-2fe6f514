# Live-Status: Lokale Seiten Hannover

## `/wordpress-agentur-hannover/`

**`/wordpress-agentur-hannover/`** (`page-wordpress-agentur.php`):
Entscheidungsseite „Agentur oder direkte Umsetzung“ mit den Ankern
`#technik`, `#zusammenarbeit`, `#belege`, `#woocommerce`, `#hannover`, `#faq`,
`#anfrage`. CTAs seit 2026-09-26 auf die Projektanfrage ohne Vorauswahl;
Belege: öffentliche Referenzen (`/#referenzen`) und die Fallstudie. Hält die lokalen Agentur-, SEO- und Wartungs-Queries; die
URL-Karte führt „Technisches SEO“, „Wartung“ und „Methode“ auf
`#zusammenarbeit`.
Plan 07.11.2026 ergänzt ausschließlich Bestands-WooCommerce: Tracking,
Checkout-Conversion und Wartung, kein Shop-Neubau. Leistungskarte und
Service-Katalog führen zum selben Abschnitt. Sein konkreter CTA verwendet
den bestehenden Fokus `implementation_scope`; allgemeine CTAs bleiben offen.
Die alte Freelancer-URL bleibt bei der vorhandenen 301 auf `/`.

## `/webdesign-hannover/`

**`/webdesign-hannover/`** (im Theme vorbereitet, Live-Prüfung ausstehend). Automatische Anlage, Gestaltung und Relaunch mit Arbeitsproben. Eigene lokale Suchintention, unveränderte Agenturseite und Fußnavigation.

## `/woocommerce-agentur-hannover/`

**`/woocommerce-agentur-hannover/`** (Hebel 3). Automatische Seitenanlage, Shop-Template mit eigener Kaufstrecke, Service und FAQ aus dem Theme. Kontakt über den Projekttyp, WooCommerce noch ohne eigene Vorauswahl. Keine Änderung der Agenturseite oder des Footers.
Die Fotoansicht mit Abendlicht funktioniert ohne JavaScript. Erst „3D-Demo starten“ lädt den 3D-Viewer, das Blender-Modell und die Beleuchtung. Bei reduzierter Bewegung beginnt der Film nur auf ausdrücklichen Klick auf „Film starten“.
Der Theme-Build bündelt `scripts/shop-viewer.mjs` mit Three.js in `assets/shop-3d/viewer.js`. Die Namen der GLB-Teile steuern die Montageansicht. Die Beleuchtung stammt aus [Studio Small 08 von Poly Haven](https://polyhaven.com/a/studio_small_08) (CC0). Für die Liveprüfung nach dem Deployment Modell, Licht, Großansicht und Rückkehr zum Foto kontrollieren.
