<?php
/**
 * Plugin Name: Faery Age Gate
 * Plugin URI: https://in-spiration.hu
 * Description: 18+ tartalmak védelme age gate-tel. A védett cikkek tartalma csak életkor-ellenőrzés után látható.
 * Version: 1.0.1
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Web in Spiration
 * Author URI: https://in-spiration.hu
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: faery-age-gate
 * Domain Path: /languages
 */

// Közvetlen hozzáférés tiltása
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Minimum követelmények ellenőrzése
if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
    add_action( 'admin_notices', function() {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__( 'Faery Age Gate requires PHP 7.4 or higher.', 'faery-age-gate' );
        echo '</p></div>';
    } );
    return;
}

// Plugin konstansok
define( 'FA_AGE_GATE_VERSION', '1.0.1' );
define( 'FA_AGE_GATE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FA_AGE_GATE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Osztályok betöltése
require_once FA_AGE_GATE_PLUGIN_DIR . 'includes/class-age-gate.php';
require_once FA_AGE_GATE_PLUGIN_DIR . 'includes/class-meta-box.php';
require_once FA_AGE_GATE_PLUGIN_DIR . 'includes/class-settings.php';
require_once FA_AGE_GATE_PLUGIN_DIR . 'includes/class-elementor.php';

/**
 * Plugin inicializálása
 */
function fa_age_gate_init() {
    // Fő Age Gate logika
    $age_gate = new FA_Age_Gate();
    $age_gate->init();

    // Admin meta box
    if ( is_admin() ) {
        $meta_box = new FA_Age_Gate_Meta_Box();
        $meta_box->init();

        // Settings oldal
        $settings = new FA_Age_Gate_Settings();
        $settings->init();
    }

    // Elementor integráció
    $elementor = new FA_Age_Gate_Elementor();
    $elementor->init();
}
add_action( 'plugins_loaded', 'fa_age_gate_init' );

/**
 * Nyelvi fájlok betöltése
 */
function fa_age_gate_load_textdomain() {
    load_plugin_textdomain(
        'faery-age-gate',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );
}
add_action( 'init', 'fa_age_gate_load_textdomain' );

/**
 * Plugin aktiváláskor
 */
function fa_age_gate_activate() {
    // Későbbi használatra (pl. default opciók beállítása)
    update_option( 'fa_age_gate_version', FA_AGE_GATE_VERSION );
}
register_activation_hook( __FILE__, 'fa_age_gate_activate' );

/**
 * Plugin deaktiváláskor
 */
function fa_age_gate_deactivate() {
    // Takarítás ha szükséges
}
register_deactivation_hook( __FILE__, 'fa_age_gate_deactivate' );
