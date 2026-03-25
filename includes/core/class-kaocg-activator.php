<?php
/**
 * Fired during plugin activation.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class KAOCG_Activator
 */
class KAOCG_Activator
{

    /**
     * Activation logic.
     *
     * @return void
     */
    public static function activate()
    {
        self::create_campaigns_table();
        self::initialize_default_options();

        // Ensure permalinks are refreshed for any custom routes
        flush_rewrite_rules();
    }

    /**
     * Create custom table for storing AI-generated campaigns.
     *
     * @return void
     */
    private static function create_campaigns_table()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'kaocg_campaigns';
        $charset_collate = $wpdb->get_charset_collate();

        // REMOVED "DEFAULT ''" from all TEXT columns
        $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        campaign_name varchar(255) NOT NULL,
        ai_prompt text,
        email_content longtext,
        whatsapp_content text,
        ads_content text,
        status varchar(50) DEFAULT 'draft',
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    /**
     * Set up initial plugin settings/options.
     *
     * @return void
     */
    private static function initialize_default_options()
    {
        $defaults = array(
            'version' => KAOCG_VERSION,
            'ai_api_key' => '',
            'whatsapp_token' => '',
            'ads_account_id' => '',
            'default_channel' => 'email'
        );

        if (!get_option('kaocg_settings')) {
            update_option('kaocg_settings', $defaults);
        }

        // Also keep the standalone version for easy checking
        update_option('kaocg_version', KAOCG_VERSION);
    }
}