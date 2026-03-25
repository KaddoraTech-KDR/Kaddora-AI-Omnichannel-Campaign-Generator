<?php
/**
 * Handles admin-side CSS and JavaScript.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

class KAOCG_Admin_Assets {

    private $version;

    public function __construct( $version ) {
        $this->version = $version;
    }

    public function enqueue_styles( $hook ) {
        // Only load our assets on our plugin pages to keep WP fast
        if ( strpos( $hook, 'kaocg' ) === false ) {
            return;
        }

        wp_enqueue_style(
            'kaocg-admin-css',
            KAOCG_ASSETS_URL . 'css/kaocg-admin.css',
            array(),
            $this->version,
            'all'
        );
    }

    public function enqueue_scripts( $hook ) {
        if ( strpos( $hook, 'kaocg' ) === false ) {
            return;
        }

        wp_enqueue_script(
            'kaocg-admin-js',
            KAOCG_ASSETS_URL . 'js/kaocg-admin.js',
            array( 'jquery' ),
            $this->version,
            true
        );

        // Send variables to JS (like AJAX URL)
        wp_localize_script( 'kaocg-admin-js', 'kaocg_data', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'kaocg_ai_nonce' )
        ));
    }
}