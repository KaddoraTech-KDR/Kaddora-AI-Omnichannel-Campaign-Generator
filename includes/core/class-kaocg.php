<?php
/**
 * The core plugin class.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

class KAOCG
{

    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct()
    {
        $this->plugin_name = 'kaddora-ai-omnichannel-campaign-generator';
        $this->version = KAOCG_VERSION;

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies()
    {
        // The Loader handles all the hooks
        require_once KAOCG_PATH . 'includes/core/class-kaocg-loader.php';
        // The i18n handles internationalization
        require_once KAOCG_PATH . 'includes/core/class-kaocg-i18n.php';

        $this->loader = new KAOCG_Loader();
    }

    private function set_locale()
    {
        $plugin_i18n = new KAOCG_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    private function define_admin_hooks()
    {
        require_once KAOCG_PATH . 'includes/admin/class-kaocg-admin.php';
        require_once KAOCG_PATH . 'includes/campaigns/class-kaocg-campaign-post-type.php';

        $plugin_admin = new KAOCG_Admin($this->get_plugin_name(), $this->get_version());
        $plugin_admin->init($this->loader);

        $campaign_cpt = new KAOCG_Campaign_Post_Type();
        $this->loader->add_action('init', $campaign_cpt, 'register');
    }
    private function define_public_hooks()
    {
        // Public facing hooks (if any)
    }

    public function run()
    {
        $this->loader->run();
    }

    public function get_loader()
    {
        return $this->loader;
    }
    
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * Retrieve the version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }
}