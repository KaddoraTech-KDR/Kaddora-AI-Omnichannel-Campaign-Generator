<?php
/**
 * Registers and manages plugin settings.
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class KAOCG_Settings {

    /**
     * Register the settings with WordPress.
     */
    public function register_settings() {
        // Register the main settings array
        register_setting(
            'kaocg_settings_group',
            'kaocg_settings',
            array( $this, 'sanitize_settings' )
        );

        require_once KAOCG_PATH . 'includes/settings/class-kaocg-settings-fields.php';
        $fields = new KAOCG_Settings_Fields();
        $fields->register_sections_and_fields();
    }

    /**
     * Sanitize the settings array before saving.
     */
    public function sanitize_settings( $input ) {
        $sanitized = array();
        
        if ( isset( $input['ai_api_key'] ) ) {
            $sanitized['ai_api_key'] = sanitize_text_field( $input['ai_api_key'] );
        }

        if ( isset( $input['whatsapp_token'] ) ) {
            $sanitized['whatsapp_token'] = sanitize_text_field( $input['whatsapp_token'] );
        }

        if ( isset( $input['ads_account_id'] ) ) {
            $sanitized['ads_account_id'] = sanitize_text_field( $input['ads_account_id'] );
        }

        return $sanitized;
    }
}