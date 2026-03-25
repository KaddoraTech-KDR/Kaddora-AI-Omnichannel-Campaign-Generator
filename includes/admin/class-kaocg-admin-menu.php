<?php
/**
 * Handles the administration menu registration.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

class KAOCG_Admin_Menu
{

    public function register_menus()
    {
        // 1. Create the Main Parent Menu
        // This creates the top-level "Kaddora AI" menu and links it to the Dashboard
        add_menu_page(
            'Kaddora AI Campaign',
            'Kaddora AI Camapign',
            'manage_options',
            'kaocg-dashboard', // THE MASTER SLUG
            array($this, 'render_dashboard'),
            'dashicons-superhero',
            25
        );

        add_submenu_page(
            'kaocg-dashboard',
            'Dashboard',
            null,
            'manage_options',
            'kaocg-dashboard',
            array($this, 'render_dashboard')
        );

        // 3. Campaign Builder
        add_submenu_page(
            'kaocg-dashboard',
            'Campaign Builder',
            'Campaign Builder',
            'manage_options',
            'kaocg-builder',
            array($this, 'render_builder')
        );

        // 4. All Campaigns (NOW ONLY ONCE)
        add_submenu_page(
            'kaocg-dashboard',
            'All Campaigns',
            'All Campaigns',
            'manage_options',
            'kaocg-list',
            array($this, 'render_list')
        );

        // 5. Settings
        add_submenu_page(
            'kaocg-dashboard',
            'Settings',
            'Settings',
            'manage_options',
            'kaocg-settings',
            array($this, 'render_settings')
        );
    }

    public function render_dashboard()
    {
        require_once KAOCG_PATH . 'admin/partials/dashboard.php';
    }

    public function render_builder()
    {
        require_once KAOCG_PATH . 'admin/partials/campaign-builder.php';
    }

    public function render_list()
    {
        require_once KAOCG_PATH . 'admin/partials/campaign-list.php';
    }

    public function render_settings()
    {
        require_once KAOCG_PATH . 'admin/partials/settings-page.php';
    }
}