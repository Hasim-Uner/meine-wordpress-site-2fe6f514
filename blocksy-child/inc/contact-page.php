<?php
/**
 * Contact page route, lean form handling and email notifications.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Module liegen als Geschwister daneben: Der Deploy überträgt Dateien
// alphabetisch, `contact-page-*` ist damit vor dieser Datei am Ziel.
require_once __DIR__ . '/contact-page-route.php';
require_once __DIR__ . '/contact-page-options.php';
require_once __DIR__ . '/contact-page-rest.php';
require_once __DIR__ . '/contact-page-mail.php';
