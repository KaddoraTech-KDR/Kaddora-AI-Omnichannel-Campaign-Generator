<?php
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class KAOCG_i18n
 */
class KAOCG_i18n {

    /**
     * Load the plugin text domain for translation.
     *
     * @since    1.0.0
     * @return   void
     */
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'kaddora-ai-omnichannel-campaign-generator',
            false,
            dirname( dirname( plugin_basename( KAOCG_FILE ) ) ) . '/languages/'
        );
    }
}