<?php
/**
 * Plugin Name:       Custom Login Page of Your Website
 * Plugin URI:        https://getwebsolution.it/custom-login-page/
 * Description:       Customize the WordPress login page with your own logo and a background image or color gradient.
 * Version:           1.3.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Ermald Billa
 * Author URI:        https://getwebsolution.it
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       custom-login-page-of-your-website
 *
 * @package CustomLoginPageOfYourWebsite
 */

// Block direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WEBCLP_VERSION', '1.3.0' );
define( 'WEBCLP_URL', plugin_dir_url( __FILE__ ) );
define( 'WEBCLP_PAGE_SLUG', 'webclp-custom-login-page' );

/**
 * Option names and their default values.
 *
 * @return array<string, string>
 */
function webclp_get_defaults() {
	return array(
		'webclp_background_type'  => 'none',
		'webclp_background_image' => '',
		'webclp_gradient_color_1' => '#000000',
		'webclp_gradient_color_2' => '#ffffff',
		'webclp_custom_logo'      => '',
	);
}

/**
 * Read an option, falling back to the plugin default.
 *
 * @param string $name Option name.
 * @return string
 */
function webclp_get_option( $name ) {
	$defaults = webclp_get_defaults();
	$default  = isset( $defaults[ $name ] ) ? $defaults[ $name ] : '';
	$value    = get_option( $name, $default );

	return is_string( $value ) ? $value : $default;
}

/* -------------------------------------------------------------------------
 * Sanitize callbacks
 * ---------------------------------------------------------------------- */

/**
 * Allow only the known background types.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function webclp_sanitize_background_type( $value ) {
	$value = is_string( $value ) ? sanitize_key( $value ) : '';

	return in_array( $value, array( 'none', 'image', 'gradient' ), true ) ? $value : 'none';
}

/**
 * Sanitize a hex color, falling back to the default of the option being saved.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function webclp_sanitize_color_1( $value ) {
	$color = is_string( $value ) ? sanitize_hex_color( $value ) : null;

	return $color ? $color : '#000000';
}

/**
 * Sanitize a hex color, falling back to the default of the option being saved.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function webclp_sanitize_color_2( $value ) {
	$color = is_string( $value ) ? sanitize_hex_color( $value ) : null;

	return $color ? $color : '#ffffff';
}

/**
 * Sanitize an image URL (http/https only).
 *
 * @param mixed $value Raw value.
 * @return string
 */
function webclp_sanitize_image_url( $value ) {
	return is_string( $value ) ? esc_url_raw( trim( $value ), array( 'http', 'https' ) ) : '';
}

/**
 * Make a URL safe to place inside a CSS url("...") value.
 *
 * @param string $url URL.
 * @return string
 */
function webclp_css_url( $url ) {
	$url = esc_url_raw( $url, array( 'http', 'https' ) );

	return str_replace(
		array( '"', "'", '(', ')', '\\', "\n", "\r" ),
		array( '%22', '%27', '%28', '%29', '%5C', '', '' ),
		$url
	);
}

/* -------------------------------------------------------------------------
 * Admin: menu, settings, fields
 * ---------------------------------------------------------------------- */

/**
 * Add the settings page under Settings.
 */
function webclp_add_settings_menu() {
	add_options_page(
		__( 'Custom Login Page Settings', 'custom-login-page-of-your-website' ),
		__( 'Custom Login Page', 'custom-login-page-of-your-website' ),
		'manage_options',
		WEBCLP_PAGE_SLUG,
		'webclp_render_settings_page'
	);
}
add_action( 'admin_menu', 'webclp_add_settings_menu' );

/**
 * Add a "Settings" link on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function webclp_plugin_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=' . WEBCLP_PAGE_SLUG );

	array_unshift(
		$links,
		sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'custom-login-page-of-your-website' ) )
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'webclp_plugin_action_links' );

/**
 * Register settings, section and fields.
 */
function webclp_register_settings() {
	$group = 'webclp_options_group';

	register_setting(
		$group,
		'webclp_background_type',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'webclp_sanitize_background_type',
			'default'           => 'none',
			'show_in_rest'      => false,
		)
	);
	register_setting(
		$group,
		'webclp_background_image',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'webclp_sanitize_image_url',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
	register_setting(
		$group,
		'webclp_gradient_color_1',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'webclp_sanitize_color_1',
			'default'           => '#000000',
			'show_in_rest'      => false,
		)
	);
	register_setting(
		$group,
		'webclp_gradient_color_2',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'webclp_sanitize_color_2',
			'default'           => '#ffffff',
			'show_in_rest'      => false,
		)
	);
	register_setting(
		$group,
		'webclp_custom_logo',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'webclp_sanitize_image_url',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);

	add_settings_section(
		'webclp_settings_section',
		__( 'Customize the login page', 'custom-login-page-of-your-website' ),
		'__return_null',
		WEBCLP_PAGE_SLUG
	);

	add_settings_field(
		'webclp_background_type',
		__( 'Background type', 'custom-login-page-of-your-website' ),
		'webclp_field_background_type',
		WEBCLP_PAGE_SLUG,
		'webclp_settings_section',
		array( 'label_for' => 'webclp_background_type' )
	);

	add_settings_field(
		'webclp_background_image',
		__( 'Background image', 'custom-login-page-of-your-website' ),
		'webclp_field_background_image',
		WEBCLP_PAGE_SLUG,
		'webclp_settings_section',
		array(
			'label_for' => 'webclp_background_image',
			'class'     => 'webclp-row webclp-row--image',
		)
	);

	add_settings_field(
		'webclp_gradient_fields',
		__( 'Gradient colors', 'custom-login-page-of-your-website' ),
		'webclp_field_gradient',
		WEBCLP_PAGE_SLUG,
		'webclp_settings_section',
		array( 'class' => 'webclp-row webclp-row--gradient' )
	);

	add_settings_field(
		'webclp_custom_logo',
		__( 'Custom logo', 'custom-login-page-of-your-website' ),
		'webclp_field_logo',
		WEBCLP_PAGE_SLUG,
		'webclp_settings_section',
		array( 'label_for' => 'webclp_custom_logo' )
	);
}
add_action( 'admin_init', 'webclp_register_settings' );

/**
 * Field: background type.
 */
function webclp_field_background_type() {
	$value   = webclp_get_option( 'webclp_background_type' );
	$choices = array(
		'none'     => __( 'None (WordPress default)', 'custom-login-page-of-your-website' ),
		'image'    => __( 'Image', 'custom-login-page-of-your-website' ),
		'gradient' => __( 'Gradient', 'custom-login-page-of-your-website' ),
	);
	?>
	<select name="webclp_background_type" id="webclp_background_type" aria-describedby="webclp_background_type_desc">
		<?php foreach ( $choices as $key => $label ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value, $key ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<p class="description" id="webclp_background_type_desc">
		<?php esc_html_e( 'The options for the selected background type are shown below this field.', 'custom-login-page-of-your-website' ); ?>
	</p>
	<?php
}

/**
 * Render a URL input with "Select" and "Remove" media buttons.
 *
 * @param string $id          Field id and option name.
 * @param string $select_text Text of the select button.
 * @param string $remove_text Text of the remove button.
 * @param string $frame_title Media modal title.
 * @param string $frame_btn   Media modal button text.
 * @param string $description Help text.
 */
function webclp_render_media_field( $id, $select_text, $remove_text, $frame_title, $frame_btn, $description ) {
	$value   = webclp_get_option( $id );
	$desc_id = $id . '_desc';
	?>
	<div class="webclp-media-field">
		<input
			type="url"
			name="<?php echo esc_attr( $id ); ?>"
			id="<?php echo esc_attr( $id ); ?>"
			value="<?php echo esc_url( $value ); ?>"
			class="regular-text code"
			inputmode="url"
			placeholder="https://"
			aria-describedby="<?php echo esc_attr( $desc_id ); ?>"
		/>
		<button
			type="button"
			class="button webclp-media-select"
			data-target="<?php echo esc_attr( $id ); ?>"
			data-title="<?php echo esc_attr( $frame_title ); ?>"
			data-button="<?php echo esc_attr( $frame_btn ); ?>"
		><?php echo esc_html( $select_text ); ?></button>
		<button
			type="button"
			class="button webclp-media-remove"
			data-target="<?php echo esc_attr( $id ); ?>"
		><?php echo esc_html( $remove_text ); ?></button>
	</div>
	<p class="description" id="<?php echo esc_attr( $desc_id ); ?>"><?php echo esc_html( $description ); ?></p>
	<?php
}

/**
 * Field: background image.
 */
function webclp_field_background_image() {
	webclp_render_media_field(
		'webclp_background_image',
		__( 'Select image', 'custom-login-page-of-your-website' ),
		__( 'Remove image', 'custom-login-page-of-your-website' ),
		__( 'Select a background image', 'custom-login-page-of-your-website' ),
		__( 'Use this image', 'custom-login-page-of-your-website' ),
		__( 'Choose an image from the media library or paste an image URL. It covers the whole login page.', 'custom-login-page-of-your-website' )
	);
}

/**
 * Field: gradient colors.
 */
function webclp_field_gradient() {
	$color1 = webclp_get_option( 'webclp_gradient_color_1' );
	$color2 = webclp_get_option( 'webclp_gradient_color_2' );
	?>
	<fieldset aria-describedby="webclp_gradient_desc">
		<legend class="screen-reader-text"><?php esc_html_e( 'Gradient colors', 'custom-login-page-of-your-website' ); ?></legend>
		<p>
			<label for="webclp_gradient_color_1"><?php esc_html_e( 'Start color', 'custom-login-page-of-your-website' ); ?></label><br />
			<input type="text" name="webclp_gradient_color_1" id="webclp_gradient_color_1" value="<?php echo esc_attr( $color1 ); ?>" class="webclp-color-picker" data-default-color="#000000" />
		</p>
		<p>
			<label for="webclp_gradient_color_2"><?php esc_html_e( 'End color', 'custom-login-page-of-your-website' ); ?></label><br />
			<input type="text" name="webclp_gradient_color_2" id="webclp_gradient_color_2" value="<?php echo esc_attr( $color2 ); ?>" class="webclp-color-picker" data-default-color="#ffffff" />
		</p>
		<p class="description" id="webclp_gradient_desc">
			<?php esc_html_e( 'Hex colors, for example #1e3a8a. The gradient runs diagonally from the top left corner.', 'custom-login-page-of-your-website' ); ?>
		</p>
	</fieldset>
	<?php
}

/**
 * Field: custom logo.
 */
function webclp_field_logo() {
	webclp_render_media_field(
		'webclp_custom_logo',
		__( 'Select logo', 'custom-login-page-of-your-website' ),
		__( 'Remove logo', 'custom-login-page-of-your-website' ),
		__( 'Select a logo', 'custom-login-page-of-your-website' ),
		__( 'Use this logo', 'custom-login-page-of-your-website' ),
		__( 'Shown above the login form, at up to 100 × 100 pixels. It links to your home page and uses your site title as its text alternative. Leave empty to keep the WordPress logo.', 'custom-login-page-of-your-website' )
	);
}

/**
 * Render the settings page.
 */
function webclp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'webclp_options_group' );
			do_settings_sections( WEBCLP_PAGE_SLUG );
			submit_button();
			?>
		</form>

		<hr />

		<h2><?php esc_html_e( 'Reset', 'custom-login-page-of-your-website' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="webclp_reset_settings" />
			<?php wp_nonce_field( 'webclp_reset_settings', 'webclp_reset_nonce' ); ?>
			<p id="webclp_reset_desc" class="description">
				<?php esc_html_e( 'Restores the default WordPress login page. This cannot be undone.', 'custom-login-page-of-your-website' ); ?>
			</p>
			<?php
			submit_button(
				__( 'Reset settings', 'custom-login-page-of-your-website' ),
				'secondary',
				'webclp_reset_submit',
				true,
				array( 'aria-describedby' => 'webclp_reset_desc' )
			);
			?>
		</form>
	</div>
	<?php
}

/**
 * Delete every plugin option.
 */
function webclp_delete_options() {
	foreach ( array_keys( webclp_get_defaults() ) as $name ) {
		delete_option( $name );
	}
}

/**
 * Handle the reset form (admin-post.php).
 */
function webclp_handle_reset() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change these settings.', 'custom-login-page-of-your-website' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'webclp_reset_settings', 'webclp_reset_nonce' );

	webclp_delete_options();

	// Same mechanism options.php uses, so the notice is shown by settings_errors().
	add_settings_error(
		'webclp_messages',
		'webclp_reset_done',
		__( 'Settings have been reset to their default values.', 'custom-login-page-of-your-website' ),
		'success'
	);
	set_transient( 'settings_errors', get_settings_errors(), 30 );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'             => WEBCLP_PAGE_SLUG,
				'settings-updated' => 'true',
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_webclp_reset_settings', 'webclp_handle_reset' );

/**
 * Load admin assets on the plugin settings page only.
 *
 * @param string $hook_suffix Current admin page.
 */
function webclp_enqueue_admin_assets( $hook_suffix ) {
	if ( 'settings_page_' . WEBCLP_PAGE_SLUG !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script(
		'webclp-admin',
		WEBCLP_URL . 'assets/js/scripts.js',
		array( 'jquery', 'wp-color-picker', 'wp-a11y' ),
		WEBCLP_VERSION,
		array( 'in_footer' => true )
	);
	wp_localize_script(
		'webclp-admin',
		'webclpL10n',
		array(
			'selected' => __( 'Image selected.', 'custom-login-page-of-your-website' ),
			'removed'  => __( 'Image removed.', 'custom-login-page-of-your-website' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'webclp_enqueue_admin_assets' );

/* -------------------------------------------------------------------------
 * Front end: wp-login.php only
 * ---------------------------------------------------------------------- */

/**
 * Enqueue the login page styles.
 */
function webclp_enqueue_login_styles() {
	$type   = webclp_sanitize_background_type( webclp_get_option( 'webclp_background_type' ) );
	$image  = webclp_css_url( webclp_get_option( 'webclp_background_image' ) );
	$logo   = webclp_css_url( webclp_get_option( 'webclp_custom_logo' ) );
	$color1 = webclp_sanitize_color_1( webclp_get_option( 'webclp_gradient_color_1' ) );
	$color2 = webclp_sanitize_color_2( webclp_get_option( 'webclp_gradient_color_2' ) );

	$css = '';

	if ( 'image' === $type && '' !== $image ) {
		$css .= 'body.login{background:#1d2327 url("' . $image . '") center / cover no-repeat;}';
	} elseif ( 'gradient' === $type ) {
		$css .= 'body.login{background:linear-gradient(135deg,' . $color1 . ',' . $color2 . ');}';
	}

	if ( '' !== $logo ) {
		$css .= 'body.login h1 a{background-image:url("' . $logo . '");}';
	}

	wp_enqueue_style( 'webclp-login', WEBCLP_URL . 'assets/css/style.css', array( 'login' ), WEBCLP_VERSION );

	if ( '' !== $css ) {
		wp_add_inline_style( 'webclp-login', $css );
	}
}
add_action( 'login_enqueue_scripts', 'webclp_enqueue_login_styles' );

/**
 * Add body classes used by the stylesheet.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function webclp_login_body_class( $classes ) {
	$type = webclp_sanitize_background_type( webclp_get_option( 'webclp_background_type' ) );

	if ( 'gradient' === $type || ( 'image' === $type && '' !== webclp_get_option( 'webclp_background_image' ) ) ) {
		$classes[] = 'webclp-has-background';
	}

	if ( '' !== webclp_get_option( 'webclp_custom_logo' ) ) {
		$classes[] = 'webclp-has-logo';
	}

	return $classes;
}
add_filter( 'login_body_class', 'webclp_login_body_class' );

/**
 * With a custom logo, link it to the site home page instead of WordPress.org.
 *
 * @param string $url Header URL.
 * @return string
 */
function webclp_login_header_url( $url ) {
	return '' !== webclp_get_option( 'webclp_custom_logo' ) ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'webclp_login_header_url' );

/**
 * With a custom logo, use the site title as the link text (read by screen readers).
 *
 * @param string $text Header text.
 * @return string
 */
function webclp_login_header_text( $text ) {
	if ( '' === webclp_get_option( 'webclp_custom_logo' ) ) {
		return $text;
	}

	$name = get_bloginfo( 'name', 'display' );

	return '' !== $name ? $name : $text;
}
add_filter( 'login_headertext', 'webclp_login_header_text' );
