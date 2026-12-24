<?php
/**
 * Marktcheck intake: dashboard and widget.
 *
 * CRM-Übersicht und Dashboard-Widget. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the custom CRM dashboard page.
 *
 * @return void
 */
function nexus_render_review_crm_dashboard() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'Keine Berechtigung.' );
	}

	$counts = [
		'audit_new'    => nexus_count_review_requests_by_status( 'new' ),
		'projects'     => function_exists( 'nexus_count_project_requests' ) ? nexus_count_project_requests() : 0,
		'blog_active'  => function_exists( 'nexus_count_active_blog_subscribers' ) ? nexus_count_active_blog_subscribers() : 0,
		'blog_pending' => function_exists( 'nexus_count_pending_blog_subscribers' ) ? nexus_count_pending_blog_subscribers() : 0,
	];

	$recent_audits = get_posts(
		[
			'post_type'              => 'nexus_review_request',
			'post_status'            => 'private',
			'posts_per_page'         => 6,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		]
	);

	$recent_projects = function_exists( 'nexus_get_recent_crm_contacts' )
		? nexus_get_recent_crm_contacts(
			[
				'posts_per_page' => 6,
				'meta_query'     => [
					[
						'key'   => '_nexus_contact_segment_project_request',
						'value' => 1,
					],
				],
			]
		)
		: [];

	$recent_blog_subscribers = function_exists( 'nexus_get_recent_crm_contacts' )
		? nexus_get_recent_crm_contacts(
			[
				'posts_per_page' => 6,
				'meta_query'     => [
					[
						'key'   => '_nexus_contact_segment_blog_notify',
						'value' => 1,
					],
				],
			]
		)
		: [];
	?>
	<div class="wrap nexus-review-dashboard">
		<h1>Nexus CRM</h1>
		<p class="nexus-review-dashboard-intro">Hier laufen Audit-Anfragen, Projektanfragen und Blog-Abos zusammen. WordPress bleibt die zentrale Daten- und Logikschicht; Brevo bleibt reine Zustellungsebene für Transaktionsmails.</p>

		<div class="nexus-review-stats">
			<a class="nexus-review-stat-card" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_review_request&nexus_review_status=new' ) ); ?>">
				<span class="nexus-review-stat-label">Audit-Anfragen neu</span>
				<strong class="nexus-review-stat-value"><?php echo esc_html( (string) $counts['audit_new'] ); ?></strong>
			</a>
			<a class="nexus-review-stat-card" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_contact&nexus_contact_segment=project_request' ) ); ?>">
				<span class="nexus-review-stat-label">Projektanfragen</span>
				<strong class="nexus-review-stat-value"><?php echo esc_html( (string) $counts['projects'] ); ?></strong>
			</a>
			<a class="nexus-review-stat-card" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_contact&nexus_contact_segment=blog_notify&nexus_contact_blog_status=active' ) ); ?>">
				<span class="nexus-review-stat-label">Blog-Abos aktiv</span>
				<strong class="nexus-review-stat-value"><?php echo esc_html( (string) $counts['blog_active'] ); ?></strong>
			</a>
			<div class="nexus-review-stat-card nexus-review-stat-card-warning">
				<span class="nexus-review-stat-label">DOI ausstehend</span>
				<strong class="nexus-review-stat-value"><?php echo esc_html( (string) $counts['blog_pending'] ); ?></strong>
			</div>
		</div>

		<div class="nexus-review-panel">
			<div class="nexus-review-panel-head">
				<h2>Letzte Audit-Anfragen</h2>
				<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_review_request' ) ); ?>">Alle Audit-Anfragen</a>
			</div>

			<?php if ( empty( $recent_audits ) ) : ?>
				<p>Noch keine Audit-Anfragen vorhanden.</p>
			<?php else : ?>
				<table class="widefat fixed striped nexus-review-table">
					<thead>
						<tr>
							<th>Lead</th>
							<th>Status</th>
							<th>Seite</th>
							<th>Fällig</th>
							<th>Aktion</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $recent_audits as $request_post ) : ?>
							<?php
							$status   = (string) get_post_meta( $request_post->ID, '_nexus_review_status', true );
							$company  = (string) get_post_meta( $request_post->ID, '_nexus_review_company', true );
							$domain   = (string) get_post_meta( $request_post->ID, '_nexus_review_domain', true );
							$name     = (string) get_post_meta( $request_post->ID, '_nexus_review_name', true );
							$page_url = (string) get_post_meta( $request_post->ID, '_nexus_review_page_url', true );
							$due_at   = (int) get_post_meta( $request_post->ID, '_nexus_review_due_at', true );
							?>
							<tr>
								<td>
									<strong><?php echo esc_html( $company ?: $domain ?: $name ); ?></strong><br>
									<span class="nexus-review-muted"><?php echo esc_html( $name ); ?></span>
								</td>
								<td>
									<span class="nexus-review-badge nexus-review-badge-<?php echo esc_attr( $status ); ?>">
										<?php echo esc_html( nexus_get_review_status_options()[ $status ] ?? 'Unbekannt' ); ?>
									</span>
								</td>
								<td>
									<?php if ( '' !== $page_url ) : ?>
										<a href="<?php echo esc_url( $page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $page_url ); ?></a>
									<?php else : ?>
										<span class="nexus-review-muted"><?php echo esc_html( $domain ? $domain . ' (keine URL)' : 'keine URL angegeben' ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ( $due_at ) : ?>
										<span class="<?php echo esc_attr( $due_at < current_time( 'timestamp', true ) ? 'nexus-review-overdue' : 'nexus-review-due' ); ?>">
											<?php echo esc_html( wp_date( 'd.m.Y H:i', $due_at ) ); ?>
										</span>
									<?php endif; ?>
								</td>
								<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $request_post->ID ) ); ?>">Öffnen</a></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<div class="nexus-review-panel">
			<div class="nexus-review-panel-head">
				<h2>Letzte Projektanfragen</h2>
				<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_contact&nexus_contact_segment=project_request' ) ); ?>">Alle Projektanfragen</a>
			</div>

			<?php if ( empty( $recent_projects ) ) : ?>
				<p>Noch keine Projektanfragen im CRM vorhanden.</p>
			<?php else : ?>
				<table class="widefat fixed striped nexus-review-table">
					<thead>
						<tr>
							<th>Kontakt</th>
							<th>Thema</th>
							<th>Status</th>
							<th>Aktualisiert</th>
							<th>Aktion</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $recent_projects as $contact_post ) : ?>
							<?php
							$name       = (string) get_post_meta( $contact_post->ID, '_nexus_contact_name', true );
							$email      = (string) get_post_meta( $contact_post->ID, '_nexus_contact_email', true );
							$focus      = (string) get_post_meta( $contact_post->ID, '_nexus_contact_focus_label', true );
							$status     = (string) get_post_meta( $contact_post->ID, '_nexus_contact_status', true );
							$updated_at = (int) get_post_meta( $contact_post->ID, '_nexus_contact_updated_at', true );
							?>
							<tr>
								<td>
									<strong><?php echo esc_html( $name ?: get_the_title( $contact_post ) ); ?></strong><br>
									<span class="nexus-review-muted"><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span>
								</td>
								<td><?php echo esc_html( $focus ?: 'Projektanfrage' ); ?></td>
								<td>
									<span class="nexus-review-badge <?php echo esc_attr( function_exists( 'nexus_get_crm_contact_status_badge_class' ) ? nexus_get_crm_contact_status_badge_class( $status ) : 'nexus-review-badge-new' ); ?>">
										<?php echo esc_html( function_exists( 'nexus_get_crm_contact_status_options' ) ? ( nexus_get_crm_contact_status_options()[ $status ] ?? 'Unbekannt' ) : $status ); ?>
									</span>
								</td>
								<td><?php echo esc_html( $updated_at ? wp_date( 'd.m.Y H:i', $updated_at ) : 'n/a' ); ?></td>
								<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $contact_post->ID ) ); ?>">Öffnen</a></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<div class="nexus-review-panel">
			<div class="nexus-review-panel-head">
				<h2>Letzte Blog-Abos</h2>
				<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=nexus_contact&nexus_contact_segment=blog_notify' ) ); ?>">Alle Blog-Abos</a>
			</div>

			<?php if ( empty( $recent_blog_subscribers ) ) : ?>
				<p>Noch keine Blog-Abos im CRM vorhanden.</p>
			<?php else : ?>
				<table class="widefat fixed striped nexus-review-table">
					<thead>
						<tr>
							<th>E-Mail</th>
							<th>Status</th>
							<th>Consent</th>
							<th>Aktualisiert</th>
							<th>Aktion</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $recent_blog_subscribers as $contact_post ) : ?>
							<?php
							$email      = (string) get_post_meta( $contact_post->ID, '_nexus_contact_email', true );
							$status     = (string) get_post_meta( $contact_post->ID, '_nexus_contact_blog_status', true );
							$consent    = (string) get_post_meta( $contact_post->ID, '_nexus_contact_consent_blog_email', true );
							$updated_at = (int) get_post_meta( $contact_post->ID, '_nexus_contact_updated_at', true );
							?>
							<tr>
								<td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td>
								<td>
									<span class="nexus-review-badge <?php echo esc_attr( function_exists( 'nexus_get_crm_contact_status_badge_class' ) ? nexus_get_crm_contact_status_badge_class( $status ) : 'nexus-review-badge-new' ); ?>">
										<?php echo esc_html( function_exists( 'nexus_get_crm_contact_status_options' ) ? ( nexus_get_crm_contact_status_options()[ $status ] ?? 'Unbekannt' ) : $status ); ?>
									</span>
								</td>
								<td><?php echo esc_html( $consent ?: 'n/a' ); ?></td>
								<td><?php echo esc_html( $updated_at ? wp_date( 'd.m.Y H:i', $updated_at ) : 'n/a' ); ?></td>
								<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $contact_post->ID ) ); ?>">Öffnen</a></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Add a CRM snapshot widget to the default WordPress dashboard.
 *
 * @return void
 */
function nexus_register_review_crm_dashboard_widget() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	wp_add_dashboard_widget(
		'nexus_review_crm_dashboard_widget',
		'Nexus CRM Snapshot',
		'nexus_render_review_crm_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'nexus_register_review_crm_dashboard_widget' );

/**
 * Render the dashboard widget markup.
 *
 * @return void
 */
function nexus_render_review_crm_dashboard_widget() {
	$new_count          = nexus_count_review_requests_by_status( 'new' );
	$project_count      = function_exists( 'nexus_count_project_requests' ) ? nexus_count_project_requests() : 0;
	$blog_pending_count = function_exists( 'nexus_count_pending_blog_subscribers' ) ? nexus_count_pending_blog_subscribers() : 0;
	$latest_request     = get_posts(
		[
			'post_type'              => 'nexus_review_request',
			'post_status'            => 'private',
			'posts_per_page'         => 1,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		]
	);
	?>
	<div class="nexus-review-widget">
		<p><strong>Audit neu:</strong> <?php echo esc_html( (string) $new_count ); ?> | <strong>Projektanfragen:</strong> <?php echo esc_html( (string) $project_count ); ?> | <strong>DOI ausstehend:</strong> <?php echo esc_html( (string) $blog_pending_count ); ?></p>
		<?php if ( ! empty( $latest_request ) ) : ?>
			<?php
			$latest  = $latest_request[0];
			$company = (string) get_post_meta( $latest->ID, '_nexus_review_company', true );
			$domain  = (string) get_post_meta( $latest->ID, '_nexus_review_domain', true );
			$page_url = (string) get_post_meta( $latest->ID, '_nexus_review_page_url', true );
			?>
			<p>
				<strong>Letzte Audit-Anfrage:</strong> <?php echo esc_html( $company ?: $domain ?: 'Ohne Unternehmensname' ); ?><br>
				<?php if ( '' !== $page_url ) : ?>
					<a href="<?php echo esc_url( $page_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $page_url ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $domain ? $domain . ' (keine URL)' : 'keine URL angegeben' ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<p><a class="button button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . ( function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm' ) ) ); ?>">Zum Nexus CRM</a></p>
	</div>
	<?php
}
