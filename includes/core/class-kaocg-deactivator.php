<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class KAOCG_Deactivator
 */
class KAOCG_Deactivator {

    /**
     * Deactivation logic.
     *
     * @since    1.0.0
     * @return   void
     */
    public static function deactivate() {
        // Clear any scheduled AI campaign generation tasks (WP-Cron)
        wp_clear_scheduled_hook( 'kaocg_ai_generation_event' );

        // We flush rewrite rules just in case we had custom endpoints
        flush_rewrite_rules();
    }
}