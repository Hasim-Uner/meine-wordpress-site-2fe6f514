<?php
/**
 * Marktcheck intake: wp-admin list and edit screens.
 *
 * Menü, Metaboxen, Spalten und Filter. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the top-level CRM menu.
 *
 * @return void
 */
function nexus_register_review_crm_menu() {
	add_menu_page(
		'Nexus CRM',
		'Nexus CRM',
		'edit_pages',
		function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm',
		'nexus_render_review_crm_dashboard',
		'dashicons-clipboard',
		58
	);

	add_submenu_page(
		function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm',
		'Nexus CRM',
		'Übersicht',
		'edit_pages',
		function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm',
		'nexus_render_review_crm_dashboard'
	);
}
add_action( 'admin_menu', 'nexus_register_review_crm_menu' );

/**
 * Redirect the previous audit-only CRM slug to the shared CRM dashboard.
 *
 * @return void
 */
function nexus_redirect_legacy_review_crm_menu() {
	if ( ! is_admin() ) {
		return;
	}

	$page = isset( $_GET['page'] ) ? sanitize_key( (string) wp_unslash( $_GET['page'] ) ) : '';

	if ( 'nexus-review-crm' !== $page ) {
		return;
	}

	wp_safe_redirect( admin_url( 'admin.php?page=' . ( function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm' ) ) );
	exit;
}
add_action( 'admin_init', 'nexus_redirect_legacy_review_crm_menu' );

/**
 * Enqueue the admin styles for CRM screens.
 *
 * @param string $hook Current admin hook suffix.
 * @return void
 */
function nexus_enqueue_review_crm_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$is_crm_dashboard = 'toplevel_page_nexus-crm' === $hook || 'nexus-crm_page_edit-php' === $hook;
	$is_review_screen = in_array( $screen->post_type, [ 'nexus_review_request', 'nexus_contact' ], true );
	$is_wp_dashboard  = 'dashboard' === $screen->base;

	if ( ! $is_crm_dashboard && ! $is_review_screen && ! $is_wp_dashboard ) {
		return;
	}

	$path = get_stylesheet_directory() . '/assets/css/review-crm-admin.css';
	if ( file_exists( $path ) ) {
		wp_enqueue_style(
			'nexus-review-crm-admin',
			get_stylesheet_directory_uri() . '/assets/css/review-crm-admin.css',
			[],
			filemtime( $path )
		);
	}
}
add_action( 'admin_enqueue_scripts', 'nexus_enqueue_review_crm_admin_assets' );

/**
 * Register the admin meta boxes for request handling.
 *
 * @return void
 */
function nexus_register_review_request_meta_boxes() {
	add_meta_box(
		'nexus-review-request-details',
		'Anfrage',
		'nexus_render_review_request_details_meta_box',
		'nexus_review_request',
		'normal',
		'high'
	);

	add_meta_box(
		'nexus-review-request-workflow',
		'CRM-Workflow',
		'nexus_render_review_request_workflow_meta_box',
		'nexus_review_request',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes_nexus_review_request', 'nexus_register_review_request_meta_boxes' );

/**
 * Render the read-only request detail box.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function nexus_render_review_request_details_meta_box( $post ) {
	$audit_type        = (string) get_post_meta( $post->ID, '_nexus_review_audit_type_label', true );
	$audit_type_key    = (string) get_post_meta( $post->ID, '_nexus_review_audit_type', true );
	$intake_variant    = (string) get_post_meta( $post->ID, '_nexus_review_intake_variant', true );
	$variant_label     = (string) get_post_meta( $post->ID, '_nexus_review_intake_variant_label', true );
	$page_url          = (string) get_post_meta( $post->ID, '_nexus_review_page_url', true );
	$landing_page_url  = (string) get_post_meta( $post->ID, '_nexus_review_landing_page_url', true );
	$entry_page_url    = (string) get_post_meta( $post->ID, '_nexus_review_entry_page_url', true );
	$previous_page_url = (string) get_post_meta( $post->ID, '_nexus_review_previous_internal_url', true );
	$referrer_url      = (string) get_post_meta( $post->ID, '_nexus_review_referrer_url', true );
	$focus_area_label  = nexus_get_review_meta_value( $post->ID, '_nexus_review_focus_area_label' );
	$current_challenge = nexus_get_review_meta_value( $post->ID, '_nexus_review_current_challenge' );
	$primary_goal_label = nexus_get_review_meta_value( $post->ID, '_nexus_review_primary_goal_label' );
	$linkedin          = nexus_get_review_meta_value( $post->ID, '_nexus_review_linkedin' );
	$extra_context     = (string) get_post_meta( $post->ID, '_nexus_review_extra_context', true );
	$name              = (string) get_post_meta( $post->ID, '_nexus_review_name', true );
	$email             = (string) get_post_meta( $post->ID, '_nexus_review_email', true );
	$company           = (string) get_post_meta( $post->ID, '_nexus_review_company', true );
	$position          = (string) get_post_meta( $post->ID, '_nexus_review_position', true );
	$phone             = (string) get_post_meta( $post->ID, '_nexus_review_phone', true );
	$consent_privacy   = (string) get_post_meta( $post->ID, '_nexus_review_consent_privacy', true );
	$offer             = (string) get_post_meta( $post->ID, '_nexus_review_offer', true );
	$audience          = (string) get_post_meta( $post->ID, '_nexus_review_audience', true );
	$issue_label       = (string) get_post_meta( $post->ID, '_nexus_review_biggest_issue_label', true );
	$is_simple_intake  = nexus_is_growth_audit_simple_intake_variant( $intake_variant );
	$is_energy_intake  = 'energy_systems' === $intake_variant;
	$is_order_intake = in_array( $intake_variant, [ 'analyse', 'sofortkontakt' ], true );
	$order_details = [];
	if ( $is_order_intake ) {
		$order_payload = [ 'intake_variant' => $intake_variant, 'page_url' => $page_url, 'phone' => $phone ];
		foreach ( [ 'lead_volume', 'lead_destination', 'crm_name', 'callback_name', 'callback_mobile', 'desired_start', 'analysis_question' ] as $field ) {
			$order_payload[ $field ] = (string) get_post_meta( $post->ID, '_nexus_review_order_' . $field, true );
		}
		$order_payload['request_sources'] = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post->ID, '_nexus_review_order_request_sources', true ) ) ) );
		$order_details = nexus_get_review_request_detail_rows( $order_payload );
	}
	$has_new_intake    = $is_simple_intake || $is_energy_intake || '' !== trim( $focus_area_label . $current_challenge . $primary_goal_label . $linkedin );
	$energy_postal_code = (string) get_post_meta( $post->ID, '_nexus_review_energy_postal_code', true );
	$energy_solution     = (string) get_post_meta( $post->ID, '_nexus_review_energy_solution_focus_label', true );
	$energy_business_fit = (string) get_post_meta( $post->ID, '_nexus_review_energy_business_fit_label', true );
	$energy_audience     = (string) get_post_meta( $post->ID, '_nexus_review_energy_sales_audience_label', true );
	$energy_region       = (string) get_post_meta( $post->ID, '_nexus_review_energy_region_scope_label', true );
	$energy_measurement  = (string) get_post_meta( $post->ID, '_nexus_review_energy_measurement_state_label', true );
	$energy_acquisition  = (string) get_post_meta( $post->ID, '_nexus_review_energy_acquisition_mix_label', true );
	$energy_site_state   = (string) get_post_meta( $post->ID, '_nexus_review_energy_site_state_label', true );
	$energy_timing       = (string) get_post_meta( $post->ID, '_nexus_review_energy_project_timing_label', true );
	$energy_sales_team   = (string) get_post_meta( $post->ID, '_nexus_review_energy_sales_team_size_label', true );
	$energy_margin_loss  = (string) get_post_meta( $post->ID, '_nexus_review_energy_portal_margin_loss_label', true );
	$is_b2b_energy_intake = 'b2b_system_intake' === $audit_type_key || '' !== trim( $energy_sales_team . $energy_margin_loss );
	$qualification_status = (string) get_post_meta( $post->ID, '_nexus_review_qualification_status', true );
	$qualification_reason = (string) get_post_meta( $post->ID, '_nexus_review_qualification_reason', true );
	$qualification_reason_labels = [
		'sweet_spot'              => 'Wirtschaftlicher Fit und Vertriebsverantwortung passen',
		'no_sales_owner'          => 'Keine feste Vertriebsverantwortung',
		'no_sales_infrastructure' => 'Keine Vertriebsstruktur',
		'no_urgency'              => 'Kein wirtschaftlicher Druck',
		'fit_mismatch'            => 'Vermittlung / kurzfristiger Lead-Bedarf',
	];
	?>
	<div class="nexus-review-meta">
		<div class="nexus-review-meta-group">
			<strong>Audit-Typ</strong>
			<p><?php echo esc_html( $audit_type ?: 'Marktcheck' ); ?></p>
		</div>
		<?php if ( '' !== $qualification_status ) :
			$is_qualified = 'qualified' === $qualification_status;
			$badge_bg     = $is_qualified ? '#1f6f3f' : '#8a5a1f';
			$badge_label  = $is_qualified ? 'Qualified' : 'Nurture';
			$reason_label = isset( $qualification_reason_labels[ $qualification_reason ] )
				? $qualification_reason_labels[ $qualification_reason ]
				: $qualification_reason;
			?>
			<div class="nexus-review-meta-group">
				<strong>Qualifikation</strong>
				<p>
					<span style="display:inline-block;padding:2px 10px;border-radius:10px;background:<?php echo esc_attr( $badge_bg ); ?>;color:#fff;font-weight:600;font-size:12px;letter-spacing:0.04em;text-transform:uppercase;"><?php echo esc_html( $badge_label ); ?></span>
					<?php if ( '' !== $reason_label ) : ?>
						<br><span style="color:#5b6470;font-size:12px;"><?php echo esc_html( $reason_label ); ?></span>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>
		<div class="nexus-review-meta-group">
			<strong>Unternehmen</strong>
			<p><?php echo esc_html( $company ?: 'Nicht angegeben' ); ?></p>
		</div>
		<div class="nexus-review-meta-group">
			<strong>Kontakt</strong>
			<p>
				<?php echo esc_html( $name ); ?>
				<?php if ( '' !== $position ) : ?>
					<br><?php echo esc_html( $position ); ?>
				<?php endif; ?>
				<br><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
			</p>
		</div>
		<?php if ( '' !== $phone ) : ?>
			<div class="nexus-review-meta-group">
				<strong>Telefon</strong>
				<p><?php echo esc_html( $phone ); ?></p>
			</div>
		<?php endif; ?>
		<div class="nexus-review-meta-group">
			<strong>Datenschutzhinweis</strong>
			<p><?php echo esc_html( 'accepted' === $consent_privacy ? 'Bestätigt' : 'Fehlt' ); ?></p>
		</div>
		<?php if ( '' !== $variant_label ) : ?>
			<div class="nexus-review-meta-group">
				<strong>Quelle</strong>
				<p><?php echo esc_html( $variant_label ); ?></p>
			</div>
		<?php endif; ?>
		<div class="nexus-review-meta-group">
			<strong>Seite</strong>
			<?php if ( '' !== $page_url ) : ?>
				<p><a href="<?php echo esc_url( $page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $page_url ); ?></a></p>
			<?php else : ?>
				<p>Nicht angegeben</p>
			<?php endif; ?>
		</div>
		<?php foreach ( $order_details as $detail ) : ?>
			<?php if ( in_array( $detail['label'], [ 'Telefon', 'Website' ], true ) ) { continue; } ?>
			<div class="nexus-review-meta-group">
				<strong><?php echo esc_html( $detail['label'] ); ?></strong>
				<p><?php echo esc_html( $detail['value'] ); ?></p>
			</div>
		<?php endforeach; ?>
		<?php if ( '' !== $landing_page_url || '' !== $entry_page_url || '' !== $previous_page_url || '' !== $referrer_url ) : ?>
			<div class="nexus-review-meta-group">
				<strong>Attribution</strong>
				<p>
					<?php if ( '' !== $landing_page_url ) : ?>
						Form-Seite: <a href="<?php echo esc_url( $landing_page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $landing_page_url ); ?></a><br>
					<?php endif; ?>
					<?php if ( '' !== $entry_page_url ) : ?>
						Einstieg intern: <a href="<?php echo esc_url( $entry_page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $entry_page_url ); ?></a><br>
					<?php endif; ?>
					<?php if ( '' !== $previous_page_url ) : ?>
						Vorherige interne Seite: <a href="<?php echo esc_url( $previous_page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $previous_page_url ); ?></a><br>
					<?php endif; ?>
					<?php if ( '' !== $referrer_url ) : ?>
						Referrer: <a href="<?php echo esc_url( $referrer_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $referrer_url ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $has_new_intake ) : ?>
			<?php if ( $is_simple_intake ) : ?>
				<?php if ( '' !== $current_challenge ) : ?>
					<div class="nexus-review-meta-group">
						<strong>Nicht übersehen</strong>
						<p><?php echo nl2br( esc_html( $current_challenge ) ); ?></p>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<?php if ( '' !== $focus_area_label ) : ?>
					<div class="nexus-review-meta-group">
						<strong>Bereich mit Klärungsbedarf</strong>
						<p><?php echo esc_html( $focus_area_label ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $current_challenge ) : ?>
					<div class="nexus-review-meta-group">
						<strong>Kurzkontext</strong>
						<p><?php echo nl2br( esc_html( $current_challenge ) ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $primary_goal_label ) : ?>
					<div class="nexus-review-meta-group">
						<strong>Wichtigstes Ziel</strong>
						<p><?php echo esc_html( $primary_goal_label ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $linkedin ) : ?>
					<div class="nexus-review-meta-group">
						<strong>LinkedIn</strong>
						<p><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $linkedin ); ?></a></p>
					</div>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( $is_energy_intake ) : ?>
				<?php if ( $is_b2b_energy_intake ) : ?>
					<div class="nexus-review-meta-group">
						<strong>Region (Firmen-PLZ)</strong>
						<p><?php echo esc_html( $energy_postal_code ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Leistung</strong>
						<p><?php echo esc_html( $energy_solution ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Wirtschaftlicher Fit</strong>
						<p><?php echo esc_html( $energy_business_fit ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Vertriebsverantwortung</strong>
						<p><?php echo esc_html( $energy_sales_team ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Timing</strong>
						<p><?php echo esc_html( $energy_timing ?: 'Nicht angegeben' ); ?></p>
					</div>
					<?php if ( '' !== $energy_margin_loss ) : ?>
						<div class="nexus-review-meta-group">
							<strong>Portal-Margenverlust (Legacy)</strong>
							<p><?php echo esc_html( $energy_margin_loss ); ?></p>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="nexus-review-meta-group">
						<strong>Leistung</strong>
						<p><?php echo esc_html( $energy_solution ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Wirtschaftlicher Fit</strong>
						<p><?php echo esc_html( $energy_business_fit ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Zielmarkt</strong>
						<p><?php echo esc_html( $energy_audience ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Region</strong>
						<p><?php echo esc_html( $energy_region ?: 'Nicht angegeben' ); ?></p>
					</div>
					<?php if ( '' !== $energy_measurement ) : ?>
						<div class="nexus-review-meta-group">
							<strong>Messbarkeit</strong>
							<p><?php echo esc_html( $energy_measurement ); ?></p>
						</div>
					<?php endif; ?>
					<div class="nexus-review-meta-group">
						<strong>Anfragemix</strong>
						<p><?php echo esc_html( $energy_acquisition ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Aktueller Status</strong>
						<p><?php echo esc_html( $energy_site_state ?: 'Nicht angegeben' ); ?></p>
					</div>
					<div class="nexus-review-meta-group">
						<strong>Timing</strong>
						<p><?php echo esc_html( $energy_timing ?: 'Nicht angegeben' ); ?></p>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		<?php else : ?>
			<div class="nexus-review-meta-group">
				<strong>Was soll die Seite verkaufen?</strong>
				<p><?php echo nl2br( esc_html( $offer ) ); ?></p>
			</div>
			<div class="nexus-review-meta-group">
				<strong>Wen soll die Seite überzeugen?</strong>
				<p><?php echo nl2br( esc_html( $audience ) ); ?></p>
			</div>
			<div class="nexus-review-meta-group">
				<strong>Größter Blocker</strong>
				<p><?php echo esc_html( $issue_label ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $extra_context ) : ?>
			<div class="nexus-review-meta-group">
				<strong>Nicht übersehen</strong>
				<p><?php echo nl2br( esc_html( $extra_context ) ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the editable workflow meta box.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function nexus_render_review_request_workflow_meta_box( $post ) {
	$status_options   = nexus_get_review_status_options();
	$priority_options = nexus_get_review_priority_options();
	$current_status   = (string) get_post_meta( $post->ID, '_nexus_review_status', true );
	$current_priority = (string) get_post_meta( $post->ID, '_nexus_review_priority', true );
	$delivery_url     = (string) get_post_meta( $post->ID, '_nexus_review_delivery_url', true );
	$internal_notes   = (string) get_post_meta( $post->ID, '_nexus_review_internal_notes', true );
	$due_at           = (int) get_post_meta( $post->ID, '_nexus_review_due_at', true );
	$sent_at          = (int) get_post_meta( $post->ID, '_nexus_review_sent_at', true );

	wp_nonce_field( 'nexus_save_review_request_workflow', 'nexus_review_request_workflow_nonce' );
	?>
	<p>
		<label for="nexus-review-status"><strong>Status</strong></label><br>
		<select id="nexus-review-status" name="nexus_review_status" class="widefat">
			<?php foreach ( $status_options as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_status, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="nexus-review-priority"><strong>Priorität</strong></label><br>
		<select id="nexus-review-priority" name="nexus_review_priority" class="widefat">
			<?php foreach ( $priority_options as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_priority, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<strong>Fälligkeitsziel</strong><br>
		<span><?php echo esc_html( $due_at ? wp_date( 'd.m.Y H:i', $due_at ) : 'n/a' ); ?></span>
	</p>
	<p>
		<strong>Rückmeldung gesendet</strong><br>
		<span><?php echo esc_html( $sent_at ? wp_date( 'd.m.Y H:i', $sent_at ) : 'Noch nicht markiert' ); ?></span>
	</p>
	<p>
		<label for="nexus-review-delivery-url"><strong>Audit-Link / Loom</strong></label><br>
		<input id="nexus-review-delivery-url" name="nexus_review_delivery_url" type="url" class="widefat" value="<?php echo esc_attr( $delivery_url ); ?>" placeholder="https://...">
	</p>
	<p>
		<label for="nexus-review-internal-notes"><strong>Interne Notizen</strong></label><br>
		<textarea id="nexus-review-internal-notes" name="nexus_review_internal_notes" class="widefat" rows="8"><?php echo esc_textarea( $internal_notes ); ?></textarea>
	</p>
	<?php
}

/**
 * Persist the workflow fields from the CRM meta box.
 *
 * @param int $post_id Current post ID.
 * @return void
 */
function nexus_save_review_request_workflow_meta( $post_id ) {
	if ( empty( $_POST['nexus_review_request_workflow_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nexus_review_request_workflow_nonce'] ) ), 'nexus_save_review_request_workflow' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$status_options   = nexus_get_review_status_options();
	$priority_options = nexus_get_review_priority_options();
	$old_status       = (string) get_post_meta( $post_id, '_nexus_review_status', true );
	$new_status       = isset( $_POST['nexus_review_status'] ) ? sanitize_key( (string) wp_unslash( $_POST['nexus_review_status'] ) ) : $old_status;
	$new_priority     = isset( $_POST['nexus_review_priority'] ) ? sanitize_key( (string) wp_unslash( $_POST['nexus_review_priority'] ) ) : 'normal';
	$delivery_url     = isset( $_POST['nexus_review_delivery_url'] ) ? esc_url_raw( (string) wp_unslash( $_POST['nexus_review_delivery_url'] ) ) : '';
	$internal_notes   = isset( $_POST['nexus_review_internal_notes'] ) ? sanitize_textarea_field( (string) wp_unslash( $_POST['nexus_review_internal_notes'] ) ) : '';

	if ( isset( $status_options[ $new_status ] ) ) {
		update_post_meta( $post_id, '_nexus_review_status', $new_status );
	}

	if ( isset( $priority_options[ $new_priority ] ) ) {
		update_post_meta( $post_id, '_nexus_review_priority', $new_priority );
	}

	update_post_meta( $post_id, '_nexus_review_delivery_url', $delivery_url );
	update_post_meta( $post_id, '_nexus_review_internal_notes', $internal_notes );

	if ( 'sent' === $new_status && 'sent' !== $old_status ) {
		update_post_meta( $post_id, '_nexus_review_sent_at', current_time( 'timestamp' ) );
	}
}
add_action( 'save_post_nexus_review_request', 'nexus_save_review_request_workflow_meta' );

/**
 * Customize the list table columns.
 *
 * @param array $columns Default columns.
 * @return array
 */
function nexus_filter_review_request_columns( $columns ) {
	$columns = [
		'cb'              => $columns['cb'],
		'title'           => 'Lead',
		'audit_type'      => 'Audit',
		'review_status'   => 'Status',
		'review_priority' => 'Priorität',
		'review_page'     => 'Seite',
		'review_goal'     => 'Audit-Fokus / Hinweis',
		'review_contact'  => 'Kontakt',
		'review_due'      => 'Fällig',
		'date'            => $columns['date'],
	];

	return $columns;
}
add_filter( 'manage_nexus_review_request_posts_columns', 'nexus_filter_review_request_columns' );

/**
 * Render the custom list table columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Current post ID.
 * @return void
 */
function nexus_render_review_request_columns( $column, $post_id ) {
	$status_options   = nexus_get_review_status_options();
	$priority_options = nexus_get_review_priority_options();

	switch ( $column ) {
		case 'audit_type':
			echo esc_html( (string) get_post_meta( $post_id, '_nexus_review_audit_type_label', true ) ?: 'Marktcheck' );
			break;

		case 'review_status':
			$status = (string) get_post_meta( $post_id, '_nexus_review_status', true );
			printf(
				'<span class="nexus-review-badge nexus-review-badge-%1$s">%2$s</span>',
				esc_attr( $status ),
				esc_html( $status_options[ $status ] ?? 'Unbekannt' )
			);
			break;

		case 'review_priority':
			$priority = (string) get_post_meta( $post_id, '_nexus_review_priority', true );
			printf(
				'<span class="nexus-review-badge nexus-review-badge-priority-%1$s">%2$s</span>',
				esc_attr( $priority ),
				esc_html( $priority_options[ $priority ] ?? 'Normal' )
			);
			break;

		case 'review_page':
			$page_url = (string) get_post_meta( $post_id, '_nexus_review_page_url', true );
			$domain   = (string) get_post_meta( $post_id, '_nexus_review_domain', true );
			if ( $page_url ) {
				printf(
					'<a href="%1$s" target="_blank" rel="noopener">%2$s</a><div class="nexus-review-muted">%3$s</div>',
					esc_url( $page_url ),
					esc_html( $domain ?: $page_url ),
					esc_html( $page_url )
				);
			} elseif ( $domain ) {
				echo esc_html( $domain );
				echo '<div class="nexus-review-muted">keine URL angegeben</div>';
			}
			break;

		case 'review_goal':
			$variant            = (string) get_post_meta( $post_id, '_nexus_review_intake_variant', true );
			$focus_area_label   = nexus_get_review_meta_value( $post_id, '_nexus_review_focus_area_label' );
			$primary_goal_label = nexus_get_review_meta_value( $post_id, '_nexus_review_primary_goal_label' );
			$current_challenge  = nexus_get_review_meta_value( $post_id, '_nexus_review_current_challenge' );

			if ( nexus_is_growth_audit_simple_intake_variant( $variant ) ) {
				echo esc_html( $current_challenge ? wp_trim_words( $current_challenge, 12 ) : '1-Schritt-Intake' );
				break;
			}

			if ( $focus_area_label || $primary_goal_label ) {
				echo esc_html( $focus_area_label ?: $primary_goal_label );
				if ( $focus_area_label && $primary_goal_label ) {
					echo '<div class="nexus-review-muted">' . esc_html( $primary_goal_label ) . '</div>';
				}
			} else {
				echo esc_html( wp_trim_words( (string) get_post_meta( $post_id, '_nexus_review_offer', true ), 12 ) );
			}
			break;

		case 'review_contact':
			$company = (string) get_post_meta( $post_id, '_nexus_review_company', true );
			$domain  = (string) get_post_meta( $post_id, '_nexus_review_domain', true );
			$name    = (string) get_post_meta( $post_id, '_nexus_review_name', true );
			$email   = (string) get_post_meta( $post_id, '_nexus_review_email', true );
			echo '<strong>' . esc_html( $company ?: $domain ) . '</strong><br>';
			echo esc_html( $name ) . '<br>';
			echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			break;

		case 'review_due':
			$due_at = (int) get_post_meta( $post_id, '_nexus_review_due_at', true );
			if ( $due_at ) {
				$is_overdue = $due_at < current_time( 'timestamp', true );
				printf(
					'<span class="%1$s">%2$s</span>',
					esc_attr( $is_overdue ? 'nexus-review-overdue' : 'nexus-review-due' ),
					esc_html( wp_date( 'd.m.Y H:i', $due_at ) )
				);
			}
			break;
	}
}
add_action( 'manage_nexus_review_request_posts_custom_column', 'nexus_render_review_request_columns', 10, 2 );

/**
 * Add CRM filters above the request list table.
 *
 * @param string $post_type Current post type.
 * @return void
 */
function nexus_render_review_request_filters( $post_type ) {
	if ( 'nexus_review_request' !== $post_type ) {
		return;
	}

	$current_status   = isset( $_GET['nexus_review_status'] ) ? sanitize_key( (string) wp_unslash( $_GET['nexus_review_status'] ) ) : '';
	$current_priority = isset( $_GET['nexus_review_priority'] ) ? sanitize_key( (string) wp_unslash( $_GET['nexus_review_priority'] ) ) : '';
	?>
	<select name="nexus_review_status">
		<option value="">Alle Status</option>
		<?php foreach ( nexus_get_review_status_options() as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_status, $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<select name="nexus_review_priority">
		<option value="">Alle Prioritäten</option>
		<?php foreach ( nexus_get_review_priority_options() as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_priority, $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'nexus_render_review_request_filters' );

/**
 * Apply CRM filters to the request list query.
 *
 * @param WP_Query $query Query object.
 * @return void
 */
function nexus_filter_review_request_admin_query( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	if ( 'nexus_review_request' !== $post_type ) {
		return;
	}

	$meta_query = (array) $query->get( 'meta_query' );

	if ( ! empty( $_GET['nexus_review_status'] ) ) {
		$meta_query[] = [
			'key'   => '_nexus_review_status',
			'value' => sanitize_key( (string) wp_unslash( $_GET['nexus_review_status'] ) ),
		];
	}

	if ( ! empty( $_GET['nexus_review_priority'] ) ) {
		$meta_query[] = [
			'key'   => '_nexus_review_priority',
			'value' => sanitize_key( (string) wp_unslash( $_GET['nexus_review_priority'] ) ),
		];
	}

	if ( ! empty( $meta_query ) ) {
		$query->set( 'meta_query', $meta_query );
	}

	$query->set( 'orderby', 'date' );
	$query->set( 'order', 'DESC' );
}
add_action( 'pre_get_posts', 'nexus_filter_review_request_admin_query' );
