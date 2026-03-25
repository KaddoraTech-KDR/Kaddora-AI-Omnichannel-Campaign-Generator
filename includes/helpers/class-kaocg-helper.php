<?php
/**
 * General helper functions.
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class KAOCG_Helper {

    /**
     * Get a specific setting from the plugin's settings array.
     */
    public static function get_setting( $key, $default = '' ) {
        $settings = get_option( 'kaocg_settings', array() );
        return isset( $settings[$key] ) ? $settings[$key] : $default;
    }

    /**
     * Check if the AI API key is configured.
     */
    public static function is_ai_ready() {
        return ! empty( self::get_setting( 'ai_api_key' ) );
    }

    /**
     * Format a timestamp to the WordPress site's date/time format.
     */
    public static function format_date( $timestamp ) {
        return date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $timestamp ) );
    }
}