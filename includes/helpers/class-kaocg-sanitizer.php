<?php
/**
 * Handles complex data sanitization.
 */
class KAOCG_Sanitizer {

    /**
     * Deep sanitize an array of campaign data.
     */
    public static function sanitize_campaign_data( $data ) {
        if ( ! is_array( $data ) ) return array();

        return array_map( function( $item ) {
            if ( is_array( $item ) ) {
                return self::sanitize_campaign_data( $item );
            }
            return wp_kses_post( $item );
        }, $data );
    }

    /**
     * Clean a prompt before sending it to the AI.
     */
    public static function clean_prompt( $prompt ) {
        return sanitize_textarea_field( trim( $prompt ) );
    }
}