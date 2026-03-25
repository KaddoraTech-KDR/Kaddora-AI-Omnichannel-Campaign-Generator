<?php
/**
 * Handles Email channel logic.
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class KAOCG_Channel_Email {

    /**
     * Prepares the email content by injecting AI data into the template.
     */
    public function format_preview( $ai_data ) {
        ob_start();
        $email_subject = $ai_data['subject'];
        $email_content = $ai_data['body'];
        include KAOCG_PATH . 'templates/email-template.php';
        return ob_get_clean();
    }

    /**
     * Sends the email using WordPress native wp_mail.
     */
    public function send( $to, $subject, $content ) {
        $headers = array('Content-Type: text/html; charset=UTF-8');
        return wp_mail( $to, $subject, $content, $headers );
    }
}