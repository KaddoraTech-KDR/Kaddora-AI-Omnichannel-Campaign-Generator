<?php
/**
 * Handles admin notices.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

class KAOCG_Admin_Notices {

    public function check_api_keys() {
        $settings = get_option( 'kaocg_settings' );
        
        if ( empty( $settings['ai_api_key'] ) ) {
            add_action( 'admin_notices', array( $this, 'notice_missing_api_key' ) );
        }
    }

    public function notice_missing_api_key() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><?php _e( '<strong>Kaddora AI:</strong> Please enter your API Key in the settings to start generating campaigns.', 'kaddora-ai-omnichannel-campaign-generator' ); ?></p>
        </div>
        <?php
    }
}