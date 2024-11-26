<?php
/*
Plugin Name: Custom Login Page of Your Website
Description: Customize the WordPress login page with your own logo, colors, styles, and background options.
Plugin URI: https://getwebsolution.it/custom-login-page/
Version: 1.2
Author: Ermald Billa
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Author URI: https://getwebsolution.it
*/


// Impedisco l'accesso diretto al file
if (!defined('ABSPATH')) {
    exit;
}

// Aggiungo il menu di impostazioni del plugin
function webclp_custom_login_page_add_settings_menu() {
    add_options_page(
        'Custom Login Page Settings',
        'Custom Login Page',
        'manage_options',
        'webclp-custom-login-page',
        'webclp_custom_login_page_render_settings_page'
    );
}
add_action('admin_menu', 'webclp_custom_login_page_add_settings_menu');

// Funzione per renderizzare la pagina di impostazioni
function webclp_custom_login_page_render_settings_page() {
    // Verifico se è stata inviata la richiesta di reset
    if (isset($_POST['webclp_reset_settings'])) {
        // Sanitizzo il dato in ingresso prima di procedere
        $reset_settings = sanitize_text_field(wp_unslash($_POST['webclp_reset_settings']));

        // Verifico il nonce prima di procedere
    if (isset($_POST['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'webclp_reset_settings_nonce')) {
            // Solo se il valore di reset è valido (uguale a 1), eseguo il reset
            if ($reset_settings === '1') {
                webclp_custom_login_page_reset_settings();
                ?>
                <div class="updated">
                    <p>Settings have been reset to default values.</p>
                </div>
                <?php
            } else {
                ?>
                <div class="error">
                    <p>Error: Invalid reset value.</p>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="error">
                <p>Error: Invalid request or nonce verification failed.</p>
            </div>
            <?php
        }
    }
    ?>
    <div class="wrap">
        <h1>Custom Login Page Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('webclp_options_group');
            do_settings_sections('webclp-custom-login-page');
            submit_button(); 
            ?>
        </form>

        <!-- Form di reset delle impostazioni -->
        <form method="post">
            <?php 
            // Aggiungo il nonce per la sicurezza
            wp_nonce_field('webclp_reset_settings_nonce'); 
            ?>
            <input type="hidden" name="webclp_reset_settings" value="1" />
            <?php submit_button('Reset Settings', 'secondary'); ?>
        </form>
    </div>
    <?php
}

// Registro le impostazioni e i campi del plugin
function webclp_custom_login_page_register_settings() {
    register_setting('webclp_options_group', 'webclp_background_type', 'sanitize_text_field');
    register_setting('webclp_options_group', 'webclp_background_image', 'esc_url_raw');
    register_setting('webclp_options_group', 'webclp_gradient_color_1', 'sanitize_hex_color');
    register_setting('webclp_options_group', 'webclp_gradient_color_2', 'sanitize_hex_color');
    register_setting('webclp_options_group', 'webclp_custom_logo', 'esc_url_raw');

    add_settings_section(
        'webclp_settings_section',
        'Customize Login Background',
        '__return_null',
        'webclp-custom-login-page'
    );

    add_settings_field(
        'webclp_background_type',
        'Background Type',
        'webclp_custom_login_page_background_type_field',
        'webclp-custom-login-page',
        'webclp_settings_section'
    );

    add_settings_field(
        'webclp_background_image',
        'Background Image',
        'webclp_custom_login_page_background_image_field',
        'webclp-custom-login-page',
        'webclp_settings_section'
    );

    add_settings_field(
        'webclp_gradient_fields',
        'Gradient Colors',
        'webclp_custom_login_page_gradient_fields',
        'webclp-custom-login-page',
        'webclp_settings_section'
    );

    add_settings_field(
        'webclp_custom_logo',
        'Custom Logo',
        'webclp_custom_login_page_logo_field',
        'webclp-custom-login-page',
        'webclp_settings_section'
    );
}
add_action('admin_init', 'webclp_custom_login_page_register_settings');

// Callback per i campi di configurazione
function webclp_custom_login_page_background_type_field() {
    $background_type = get_option('webclp_background_type', 'none');
    ?>
    <select name="webclp_background_type" id="webclp_background_type" class="webclp-settings-input">
        <option value="none" <?php selected($background_type, 'none'); ?>>None</option>
        <option value="image" <?php selected($background_type, 'image'); ?>>Image</option>
        <option value="gradient" <?php selected($background_type, 'gradient'); ?>>Gradient</option>
    </select>
    <?php
}

function webclp_custom_login_page_background_image_field() {
    $background_image = get_option('webclp_background_image');
    ?>
    <div id="webclp_background_image_field" style="display: none;">
        <input type="text" name="webclp_background_image" id="webclp_background_image" value="<?php echo esc_attr($background_image); ?>" class="webclp-settings-input" />
        <button type="button" class="button" id="webclp_image_upload_button">Select Image</button>
        <button type="button" class="button" id="webclp_remove_background_image_button">Remove Image</button>
    </div>
    <?php
}

function webclp_custom_login_page_gradient_fields() {
    $color1 = get_option('webclp_gradient_color_1', '#000000');
    $color2 = get_option('webclp_gradient_color_2', '#ffffff');
    ?>
    <div id="webclp_gradient_fields" style="display: none;">
        <p>
            <label for="webclp_gradient_color_1">Gradient Color 1:</label>
            <input type="text" name="webclp_gradient_color_1" value="<?php echo esc_attr($color1); ?>" class="webclp-color-picker webclp-settings-input" />
        </p>
        <p>
            <label for="webclp_gradient_color_2">Gradient Color 2:</label>
            <input type="text" name="webclp_gradient_color_2" value="<?php echo esc_attr($color2); ?>" class="webclp-color-picker webclp-settings-input" />
        </p>
    </div>   
    <?php
}

function webclp_custom_login_page_logo_field() {
    $custom_logo = get_option('webclp_custom_logo');
    ?>
    <input type="text" name="webclp_custom_logo" id="webclp_custom_logo" value="<?php echo esc_url($custom_logo); ?>" class="webclp-settings-input" />
    <button class="button" id="webclp_upload_logo_button">Upload Logo</button>
    <button type="button" class="button" id="webclp_remove_logo_button">Remove Logo</button>
    <p class="description">Upload or select a logo from your media library to display on the login page.</p>
    <?php
}

// Funzione per resettare le impostazioni
function webclp_custom_login_page_reset_settings() {
    // Verifica il nonce per la sicurezza
     if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'webclp_reset_settings_nonce')) {
        wp_die('Invalid request. Nonce verification failed.');
    }

    // Rimuovi le opzioni se il nonce è valido
    delete_option('webclp_background_type');
    delete_option('webclp_background_image');
    delete_option('webclp_gradient_color_1');
    delete_option('webclp_gradient_color_2');
    delete_option('webclp_custom_logo');
}

// Funzione per disinstallare il plugin
function webclp_custom_login_page_uninstall() {
    delete_option('webclp_background_type');
    delete_option('webclp_background_image');
    delete_option('webclp_gradient_color_1');
    delete_option('webclp_gradient_color_2');
    delete_option('webclp_custom_logo');
}
register_uninstall_hook(__FILE__, 'webclp_custom_login_page_uninstall');

// Script di amministrazione
function webclp_custom_login_page_enqueue_admin_scripts($hook) {
    if ($hook !== 'settings_page_webclp-custom-login-page') {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'webclp-admin-scripts',
        plugin_dir_url(__FILE__) . 'assets/js/scripts.js',
        array('jquery', 'wp-color-picker'),
        '1.0',
        true
    );
    wp_enqueue_style('wp-color-picker');
}
add_action('admin_enqueue_scripts', 'webclp_custom_login_page_enqueue_admin_scripts');

// Stile personalizzato del login
function webclp_custom_login_page_enqueue_login_styles() {
    $background_type = get_option('webclp_background_type', 'none');
    $background_image = esc_url(get_option('webclp_background_image'));
    $color1 = esc_attr(get_option('webclp_gradient_color_1', '#000000'));
    $color2 = esc_attr(get_option('webclp_gradient_color_2', '#ffffff'));
    $custom_logo = esc_url(get_option('webclp_custom_logo'));

    $custom_css = '';

    if ($background_type === 'image' && $background_image) {
        $custom_css .= "body.login { background-image: url('{$background_image}'); background-size: cover; }";
    } elseif ($background_type === 'gradient') {
        $custom_css .= "body.login { background: linear-gradient(135deg, {$color1}, {$color2}); }";
    }

    if ($custom_logo) {
        $custom_css .= "#login h1 a { background-image: url('{$custom_logo}'); background-size: contain; width: 100px; height: 100px; }";
    }

    wp_register_style('webclp-login-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '1.0.0');
    wp_enqueue_style('webclp-login-style');
    wp_add_inline_style('webclp-login-style', $custom_css);
}
add_action('login_enqueue_scripts', 'webclp_custom_login_page_enqueue_login_styles');