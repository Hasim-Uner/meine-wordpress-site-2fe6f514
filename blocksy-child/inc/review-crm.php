<?php
/**
 * Audit CRM and intake funnel for the marketcheck.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Module liegen als Geschwister daneben: Der Deploy überträgt Dateien
// alphabetisch, `review-crm-*` ist damit vor dieser Datei am Ziel.
require_once __DIR__ . '/review-crm-options.php';
require_once __DIR__ . '/review-crm-calendar.php';
require_once __DIR__ . '/review-crm-storage.php';
require_once __DIR__ . '/review-crm-qualification.php';
require_once __DIR__ . '/review-crm-validation.php';
require_once __DIR__ . '/review-crm-rest.php';
require_once __DIR__ . '/review-crm-mail.php';
require_once __DIR__ . '/review-crm-admin.php';
require_once __DIR__ . '/review-crm-dashboard.php';

const NEXUS_REVIEW_REQUEST_CONTRACT_VERSION = '2026-05-26.audit-request.v1';

/**
 * Return the active public audit-request contract version.
 *
 * @return string
 */
function nexus_get_review_request_contract_version() {
	return NEXUS_REVIEW_REQUEST_CONTRACT_VERSION;
}
