<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

class KAOCG_Admin
{

    private $plugin_name;
    private $version;

    /**
     * Initialize the class and set its properties.
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        $this->load_dependencies();
    }

    /**
     * Load the required admin sub-classes.
     */
    private function load_dependencies()
    {
        require_once KAOCG_PATH . 'includes/admin/class-kaocg-admin-menu.php';
        require_once KAOCG_PATH . 'includes/admin/class-kaocg-admin-assets.php';
        require_once KAOCG_PATH . 'includes/admin/class-kaocg-admin-notices.php';
    }

    /**
     * Register the hooks for the admin area.
     * This is called by the main KAOCG class via the Loader.
     */
    public function init($loader)
    {
        $admin_menu = new KAOCG_Admin_Menu();
        $admin_assets = new KAOCG_Admin_Assets($this->version);
        $admin_notices = new KAOCG_Admin_Notices();

        // Register Menus
        $loader->add_action('admin_menu', $admin_menu, 'register_menus');

        // Register Assets (CSS/JS)
        $loader->add_action('admin_enqueue_scripts', $admin_assets, 'enqueue_styles');
        $loader->add_action('admin_enqueue_scripts', $admin_assets, 'enqueue_scripts');

        // Register Notices (e.g., missing API keys)
        $loader->add_action('admin_init', $admin_notices, 'check_api_keys');
        // Inside class-kaocg-admin.php -> init() method:

        require_once KAOCG_PATH . 'includes/admin/class-kaocg-ajax-handler.php';
        $ajax_handler = new KAOCG_Ajax_Handler();

        // Register the AJAX action for logged-in admin users
        $loader->add_action('wp_ajax_kaocg_generate_campaign', $ajax_handler, 'handle_generate_campaign');

        require_once KAOCG_PATH . 'includes/settings/class-kaocg-settings.php';
        $settings_manager = new KAOCG_Settings();

        $loader->add_action('admin_init', $settings_manager, 'register_settings');

        $loader->add_action('wp_ajax_kaocg_save_campaign', $ajax_handler, 'handle_save_campaign');
    }
}