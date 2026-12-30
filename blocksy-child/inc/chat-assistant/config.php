<?php
/** Secrets are read only from the existing runtime config boundary. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Fixed counting probe: long enough to show whether text arrives in several chunks. */
const HU_CHAT_SPIKE_MAX_TOKENS = 200;
const HU_CHAT_SPIKE_PROMPT     = 'Zähle langsam von 1 bis 30, jede Zahl in eine eigene Zeile.';

/** @return array<string, mixed> */
function hu_chat_config() {
	$config = [
		'mode'       => nexus_get_mail_runtime_value( [ 'HU_CHAT_MODE' ], 'off' ),
		'access_key' => nexus_get_mail_runtime_value( [ 'HU_BEDROCK_ACCESS_KEY_ID' ] ),
		'secret_key' => nexus_get_mail_runtime_value( [ 'HU_BEDROCK_SECRET_ACCESS_KEY' ] ),
		'region'     => nexus_get_mail_runtime_value( [ 'HU_BEDROCK_REGION' ], 'eu-central-1' ),
		'model'      => nexus_get_mail_runtime_value( [ 'HU_BEDROCK_MODEL_ID' ] ),
		'budget'     => nexus_get_mail_runtime_value( [ 'HU_CHAT_MONTHLY_BUDGET_USD' ], '20' ),
		'prices'     => [],
	];
	foreach ( [ 'INPUT', 'OUTPUT', 'CACHE_WRITE', 'CACHE_READ' ] as $type ) {
		$config['prices'][ strtolower( $type ) ] = nexus_get_mail_runtime_value( [ 'HU_CHAT_PRICE_' . $type ] );
	}
	return $config;
}

/** Validate configuration without echoing secrets or choosing an undocumented model. */
function hu_chat_config_valid( array $config ): bool {
	if ( 'preview' !== $config['mode'] || 'eu-central-1' !== $config['region'] ) {
		return false;
	}
	if ( ! preg_match( '/\Aeu\.anthropic\.[a-z0-9.:-]+\z/', $config['model'] ) ) {
		return false;
	}
	foreach ( [ 'access_key', 'secret_key' ] as $key ) {
		if ( '' === $config[ $key ] || preg_match( '/[\x00-\x20\x7f]/', $config[ $key ] ) ) {
			return false;
		}
	}
	foreach ( array_merge( [ $config['budget'] ], array_values( $config['prices'] ) ) as $number ) {
		if ( ! is_numeric( $number ) || ! is_finite( (float) $number ) || (float) $number <= 0 || (float) $number > 100000 ) {
			return false;
		}
	}
	return true;
}

/**
 * Public assistant: same checks as the probe, but `live` is accepted too.
 * `preview` limits the assistant to logged-in administrators.
 */
function hu_chat_public_config_valid( array $config ): bool {
	if ( ! in_array( $config['mode'] ?? '', [ 'preview', 'live' ], true ) ) {
		return false;
	}
	$config['mode'] = 'preview';
	return hu_chat_config_valid( $config );
}

/**
 * Beratungsmodell. Es antwortet zuerst; das Basismodell aus wp-config springt
 * ein, wenn es ablehnt, ausfällt oder seine Kostengrenze erreicht ist.
 * EU-Profil (Verarbeitung nur in EU-Regionen). Gewünscht ist Opus 5.5; AWS gibt
 * es für das Konto noch nicht frei, bis dahin antwortet Opus 4.6.
 * Preise in USD je Million Tokens für das EU-Profil, Stand 30.12.2026 laut
 * pi.dev-Preisliste; die Tabelle auf der AWS-Preisseite war nicht auslesbar.
 * Nach der ersten AWS-Rechnung abgleichen, vor jedem Modellwechsel neu prüfen.
 */
const HU_CHAT_LEAD_MODEL = [
	'label'  => 'Claude Opus 4.6',
	'model'  => 'eu.anthropic.claude-opus-4-6-v1',
	'effort' => 'medium',
	'prices' => [ 'input' => '5.50', 'output' => '27.50', 'cache_write' => '6.875', 'cache_read' => '0.55' ],
];
const HU_CHAT_LEAD_OPTION      = 'hu_chat_lead_enabled';
const HU_CHAT_LEAD_PAUSE       = 'hu_chat_lead_pause';
/** Anteile am Monatsbudget, ab denen nur noch das Basismodell antwortet. */
const HU_CHAT_LEAD_MONTH_SHARE = 0.75;
const HU_CHAT_LEAD_DAY_SHARE   = 0.15;

function hu_chat_lead_day_key(): string {
	return 'hu_chat_lead_cost_' . gmdate( 'Ymd' );
}

/** Warum das Beratungsmodell gerade nicht antwortet; leer, wenn es antwortet. */
function hu_chat_lead_block( array $config ): string {
	if ( '1' !== (string) get_option( HU_CHAT_LEAD_OPTION, '1' ) || HU_CHAT_LEAD_MODEL['model'] === $config['model'] ) {
		return 'aus';
	}
	$status = get_transient( HU_CHAT_LEAD_PAUSE );
	if ( false !== $status ) {
		return 'abgelehnt (HTTP ' . (int) $status . ')';
	}
	$cap = (float) $config['budget'] * 1000000;
	if ( (int) get_transient( hu_chat_lead_day_key() ) >= $cap * HU_CHAT_LEAD_DAY_SHARE ) {
		return 'Tagesgrenze erreicht';
	}
	if ( (int) get_option( 'hu_chat_cost_' . gmdate( 'Ym' ), 0 ) >= $cap * HU_CHAT_LEAD_MONTH_SHARE ) {
		return 'Monatsanteil erreicht';
	}
	return '';
}

/** Konfiguration des Beratungsmodells oder null, wenn das Basismodell antwortet. */
function hu_chat_lead_config( array $config ): ?array {
	if ( '' !== hu_chat_lead_block( $config ) ) {
		return null;
	}
	return array_merge( $config, [ 'model' => HU_CHAT_LEAD_MODEL['model'], 'prices' => HU_CHAT_LEAD_MODEL['prices'] ] );
}

function hu_chat_assistant_enabled(): bool {
	return function_exists( 'curl_init' ) && hu_chat_public_config_valid( hu_chat_config() );
}

/** Who may see and use the assistant right now. */
function hu_chat_visitor_allowed(): bool {
	if ( ! hu_chat_assistant_enabled() ) {
		return false;
	}
	return 'live' === hu_chat_config()['mode'] || current_user_can( 'manage_options' );
}

/** The admin probe is available only with a complete preview configuration. */
function hu_chat_spike_enabled(): bool {
	return hu_chat_config_valid( hu_chat_config() ) && function_exists( 'curl_init' );
}
