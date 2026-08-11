<?php

defined( 'ABSPATH' ) || die();

add_action( 'admin_menu', 'mijnetickets_menu' );
add_action( 'admin_init', 'mijnetickets_register_settings' );

function mijnetickets_menu() {
	$hook = add_menu_page(
		'mijnetickets.nl',
		'mijnetickets.nl',
		'manage_options',
		'mijnetickets.php',
		'mijnetickets_settings_page'
	);

	add_action( 'admin_enqueue_scripts', function( $screen ) use ( $hook ) {
		if ( $screen !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'mijnetickets-admin',
			MIJNETICKETS_URL . 'assets/admin.css',
			array(),
			MIJNETICKETS_VERSION
		);

		wp_enqueue_script(
			'mijnetickets-admin',
			MIJNETICKETS_URL . 'assets/admin.js',
			array(),
			MIJNETICKETS_VERSION,
			true
		);
	} );
}

function mijnetickets_register_settings() {
	register_setting(
		'mijnetickets-settings',
		'mijnetickets_organisation_slug',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'mijnetickets_sanitize_slug',
			'default'           => '',
		)
	);
}

/**
 * De slug is het laatste stukje van de shop link, dus alleen letters, cijfers
 * en streepjes. Een volledige URL of losse spaties worden hier opgeruimd.
 */
function mijnetickets_sanitize_slug( $value ) {
	$value = trim( (string) $value );
	$value = trim( (string) wp_parse_url( $value, PHP_URL_PATH ) ? : $value, '/' );

	return sanitize_title( $value );
}

function mijnetickets_settings_page() {
	$slug = (string) get_option( 'mijnetickets_organisation_slug', '' );
	$shop = $slug ? mijnetickets_get_shop( $slug ) : null;

	$error  = is_wp_error( $shop ) ? $shop->get_error_message() : '';
	$name   = $error || ! $shop ? '' : mijnetickets_text( $shop->organisation->name );
	$events = $error ? array() : mijnetickets_events( $shop );

	// Blijft gevuld voor integraties die deze optie uitlezen.
	update_option( 'mijnetickets_organisation_name', $name ? : 'invalid' );
	?>

	<div class="wrap mijnetickets-settings">

		<img
			src="<?php echo esc_url( MIJNETICKETS_URL . 'images/logo.png' ); ?>"
			class="mijnetickets-logo"
			width="1181"
			height="177"
			alt="mijnetickets.nl"
		/>

		<?php if ( $error ) : ?>
			<div class="notice notice-error">
				<p><?php echo esc_html( $error ); ?></p>
			</div>
		<?php endif; ?>

		<div class="postbox">
			<div class="postbox-header">
				<h2 class="hndle">Instellingen</h2>
			</div>
			<div class="postbox__inner">
				<form method="post" action="options.php">
					<?php settings_fields( 'mijnetickets-settings' ); ?>
					<?php do_settings_sections( 'mijnetickets-settings' ); ?>
					<table class="form-table">
						<tr>
							<th scope="row">
								<label for="mijnetickets-slug">Organisatie slug</label>
							</th>
							<td>
								shop.mijnetickets.nl/<input
									type="text"
									id="mijnetickets-slug"
									name="mijnetickets_organisation_slug"
									value="<?php echo esc_attr( $slug ); ?>"
								/>
							</td>
						</tr>
						<?php if ( $name ) : ?>
						<tr>
							<th scope="row">Organisatie naam</th>
							<td><?php echo esc_html( $name ); ?></td>
						</tr>
						<?php endif; ?>
					</table>
					<?php if ( ! $name ) : ?>
						<p class="howto">De organisatie slug is te vinden onder "Organisatie instellingen &gt; Webshop &gt; Shop link".</p>
					<?php endif; ?>
					<?php submit_button(); ?>
				</form>
			</div>
		</div>

		<?php if ( $name ) : ?>
		<div class="postbox">
			<div class="postbox-header">
				<h2 class="hndle">Shortcode</h2>
			</div>
			<div class="postbox__inner">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="mijnetickets-event">Evenement (optioneel)</label>
						</th>
						<td>
							<?php if ( $events ) : ?>
								<select id="mijnetickets-event">
									<option value="">Selecteer een evenement</option>
									<?php foreach ( $events as $shop_id => $event_name ) : ?>
										<option value="<?php echo esc_attr( $shop_id ); ?>">
											<?php echo esc_html( $event_name ); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<p class="howto">Laat leeg om de volledige ticketshop te tonen.</p>
							<?php else : ?>
								<p class="howto">Deze organisatie heeft nog geen gepubliceerde evenementen. De shortcode hieronder toont de volledige ticketshop.</p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="mijnetickets-shortcode">Shortcode</label>
						</th>
						<td>
							<textarea readonly id="mijnetickets-shortcode" rows="1">[mijnetickets]</textarea>
							<br/>
							<button type="button" class="button" id="mijnetickets-copy">Kopiëren</button>
							<p class="howto">Kopieer deze shortcode en plak hem in de editor waar je de ticketshop wilt weergeven.</p>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<?php endif; ?>

	</div>
	<?php
}
