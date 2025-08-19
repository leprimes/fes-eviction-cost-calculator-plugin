<?php

/**
 * Plugin Name: FES Tools
 * Description: Parent plugin that hosts Fast Eviction Service tools with toggleable sub-plugins.
 * Version: 1.0.0
 * Author: FastEvict.com
 */

if (!defined('ABSPATH')) exit;

define('FES_TOOLS_PATH', plugin_dir_path(__FILE__));
define('FES_TOOLS_URL',  plugin_dir_url(__FILE__));
define('FES_TOOLS_OPT',  'fes_tools_modules_enabled'); // stores enabled module slugs

// ---------- Utilities ----------
function fes_tools_get_modules_dir()
{
    return FES_TOOLS_PATH;
}
function fes_tools_modules_glob()
{
    // any subfolder starting with "fes-" or "_fes-"
    return glob(FES_TOOLS_PATH . '{fes-*,_fes-*}', GLOB_BRACE | GLOB_ONLYDIR) ?: [];
}
function fes_tools_read_json($path)
{
    if (!file_exists($path)) return null;
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    return (json_last_error() === JSON_ERROR_NONE) ? $data : null;
}
function fes_tools_get_enabled_slugs()
{
    $opt = get_option(FES_TOOLS_OPT, []);
    return is_array($opt) ? $opt : [];
}

// ---------- Admin Menu ----------
add_action('admin_menu', function () {
    add_menu_page(
        'FES Tools',
        'FES Tools',
        'manage_options',
        'fes-tools',
        'fes_tools_render_main_admin_page',
        'dashicons-admin-tools',
        25
    );

    // Submenus from enabled modules are added AFTER we include modules (see plugins_loaded hook)
});

// Main admin page
function fes_tools_render_main_admin_page()
{
    include FES_TOOLS_PATH . 'includes/admin-page.php';
}

// ---------- Assets (optional global) ----------
add_action('admin_enqueue_scripts', function ($hook) {
    if (strpos($hook, 'fes-tools') !== false) {
        wp_enqueue_style('fes-tools-css', FES_TOOLS_URL . 'assets/styles.css', [], '1.0.0');
        wp_enqueue_script('fes-tools-js', FES_TOOLS_URL . 'assets/script.js', ['jquery'], '1.0.0', true);
    }
});

// ---------- Discover + Conditionally load modules ----------
/**
 * Each module has a module.json like:
 * {
 *   "slug": "fes-eviction-calculator",
 *   "name": "Eviction Cost Calculator",
 *   "description": "Estimate costs by county, type, and add-ons.",
 *   "main": "fes-eviction-calculator.php"
 * }
 */
function fes_tools_discover_modules()
{
    $mods = [];
    foreach (fes_tools_modules_glob() as $dir) {
        $meta = fes_tools_read_json($dir . '/module.json');
        if (!$meta || empty($meta['slug']) || empty($meta['main'])) continue;
        $meta['path'] = trailingslashit($dir);
        $meta['main_file'] = $meta['path'] . $meta['main'];
        $mods[$meta['slug']] = $meta;
    }
    return $mods;
}

add_action('plugins_loaded', function () {
    $all_modules   = fes_tools_discover_modules();
    $enabled_slugs = fes_tools_get_enabled_slugs();

    // Include enabled modules
    foreach ($enabled_slugs as $slug) {
        if (!empty($all_modules[$slug]) && file_exists($all_modules[$slug]['main_file'])) {
            require_once $all_modules[$slug]['main_file'];
            /**
             * MODULE CONTRACT:
             * Each module should hook on admin_menu to add its submenu under parent slug "fes-tools".
             * Example inside module:
             * add_action('admin_menu', function() {
             *   add_submenu_page('fes-tools', 'Eviction Cost Calculator', 'Eviction Cost Calculator', 'manage_options', 'fes-eviction-calculator', 'fes_eviction_calc_admin_page_cb');
             * });
             */
        }
    }

    // Make discovered list available to admin page
    $GLOBALS['fes_tools_discovered_modules'] = $all_modules;
});

// ---------- Settings save (toggle on/off) ----------
add_action('admin_post_fes_tools_save_modules', function () {
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    check_admin_referer('fes_tools_toggle_modules');

    $discovered = fes_tools_discover_modules();
    $posted     = isset($_POST['fes_enabled']) && is_array($_POST['fes_enabled']) ? array_map('sanitize_text_field', $_POST['fes_enabled']) : [];
    // Only keep slugs that exist
    $valid = array_values(array_intersect($posted, array_keys($discovered)));

    update_option(FES_TOOLS_OPT, $valid);
    wp_redirect(add_query_arg(['page' => 'fes-tools', 'updated' => '1'], admin_url('admin.php')));
    exit;
});

// ---------- Activation: seed option ----------
register_activation_hook(__FILE__, function () {
    if (get_option(FES_TOOLS_OPT, null) === null) {
        // default: enable none (or enable all—your call)
        update_option(FES_TOOLS_OPT, []);
    }
});
