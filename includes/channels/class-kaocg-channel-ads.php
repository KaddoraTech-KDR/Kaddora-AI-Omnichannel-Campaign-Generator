<?php
/**
 * Handles Ads channel logic.
 */
class KAOCG_Channel_Ads {

    /**
     * Formats the AI content for the Ad preview mockup.
     */
    public function format_preview( $ai_data ) {
        ob_start();
        $ads_primary_text = $ai_data['body'];
        $ads_headline     = $ai_data['headline'];
        $ads_description  = $ai_data['desc'];
        include KAOCG_PATH . 'templates/ads-template.php';
        return ob_get_clean();
    }

    /**
     * Validates ad copy lengths (Meta has strict character limits).
     */
    public function validate_limits( $ai_data ) {
        if ( strlen( $ai_data['headline'] ) > 40 ) {
            return false; // Headline too long
        }
        return true;
    }
}