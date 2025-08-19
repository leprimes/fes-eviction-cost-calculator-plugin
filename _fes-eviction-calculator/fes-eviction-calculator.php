<?php
if (!defined('ABSPATH')) exit;

define('FES_EC_PATH', plugin_dir_path(__FILE__));
define('FES_EC_URL',  plugin_dir_url(__FILE__));

/** Admin submenu under FES Tools */
add_action('admin_menu', function () {
    add_submenu_page(
        'fes-tools',
        'Eviction Cost Calculator',
        'Eviction Cost Calculator',
        'manage_options',
        'fes-eviction-calculator',
        'fes_ec_render_admin_page'
    );
});

/** Admin page content */
function fes_ec_render_admin_page()
{
    include FES_EC_PATH . 'includes/admin-page.php';
}

/** Shortcode + assets */
add_action('wp_enqueue_scripts', function () {
    wp_register_script('fes-ec-js', FES_EC_URL . 'assets/script.js', ['jquery'], '1.0.0', true);
    wp_localize_script('fes-ec-js', 'fes_ec_ajax', ['url' => admin_url('admin-ajax.php')]);
    wp_register_style('fes-ec-css', FES_EC_URL . 'assets/styles.css', [], '1.0.0');
});

add_shortcode('eviction_calculator', function () {
    wp_enqueue_script('fes-ec-js');
    wp_enqueue_style('fes-ec-css');
    ob_start();
    include FES_EC_PATH . 'includes/calculator-form.php';
    return ob_get_clean();
});

/** AJAX handler */
add_action('wp_ajax_fes_ec_calculate', 'fes_ec_calculate');
add_action('wp_ajax_nopriv_fes_ec_calculate', 'fes_ec_calculate');
function fes_ec_calculate()
{
    include FES_EC_PATH . 'includes/calculator-logic.php'; // must set $result
    wp_send_json($result);
}
