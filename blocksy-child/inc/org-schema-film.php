<?php
if (!defined('ABSPATH')) {
    exit;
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
