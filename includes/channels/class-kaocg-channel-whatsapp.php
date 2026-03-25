<?php
/**
 * Handles WhatsApp channel logic.
 */
class KAOCG_Channel_WhatsApp {

    /**
     * Prepares WhatsApp preview for the dashboard.
     */
    public function format_preview( $ai_data ) {
        ob_start();
        $whatsapp_header = $ai_data['header'];
        $whatsapp_body   = $ai_data['body'];
        $whatsapp_footer = $ai_data['footer'];
        $whatsapp_cta_text = $ai_data['cta'];
        include KAOCG_PATH . 'templates/whatsapp-template.php';
        return ob_get_clean();
    }

    /**
     * Mock function for sending via WhatsApp API.
     */
    public function send_to_api( $phone_number, $ai_data ) {
        $settings = get_option( 'kaocg_settings' );
        $token = $settings['whatsapp_token'] ?? '';
        
        // Logic for wp_remote_post to Meta Graph API goes here
        return true; 
    }
}