<?php
/**
 * Debugging and Error Logging utility.
 */
class KAOCG_Logger {

    /**
     * Log a message to the WordPress debug log if WP_DEBUG is on.
     */
    public static function log( $message, $type = 'info' ) {
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            $prefix = '[KAOCG ' . strtoupper( $type ) . '] ';
            if ( is_array( $message ) || is_object( $message ) ) {
                error_log( $prefix . print_r( $message, true ) );
            } else {
                error_log( $prefix . $message );
            }
        }
    }

    /**
     * Specific log for AI API failures.
     */
    public static function log_api_error( $error_message ) {
        self::log( $error_message, 'error' );
    }
}