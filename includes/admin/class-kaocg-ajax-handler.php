<?php
/**
 * Handles all AJAX requests for the plugin.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

class KAOCG_Ajax_Handler
{

    /**
     * The main entry point for AI generation via AJAX.
     */
    public function handle_generate_campaign()
    {
        // 1. Security Check (Nonce)
        check_ajax_referer('kaocg_ai_nonce', 'nonce');

        // 2. Permission Check
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Unauthorized access.'));
        }

        // 3. Get the Prompt
        $prompt = isset($_POST['prompt']) ? sanitize_textarea_field($_POST['prompt']) : '';

        if (empty($prompt)) {
            wp_send_json_error(array('message' => 'Prompt is required.'));
        }

        // 4. Call the AI Manager
        require_once KAOCG_PATH . 'includes/ai/class-kaocg-ai-manager.php';
        $ai_manager = new KAOCG_AI_Manager();

        $result = $ai_manager->generate_campaign($prompt);

        // 5. Handle Errors or Success
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        wp_send_json_success($result);
    }

    

    public function handle_save_campaign()
    {
        check_ajax_referer('kaocg_ai_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Unauthorized'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'kaocg_campaigns';

        // Get data from the AJAX post
        $campaign_name = sanitize_text_field($_POST['campaign_name']);
        $prompt = sanitize_textarea_field($_POST['prompt']);
        $email = wp_kses_post($_POST['email_content']);
        $whatsapp = sanitize_textarea_field($_POST['whatsapp_content']);
        $ads = sanitize_textarea_field($_POST['ads_content']);

        $inserted = $wpdb->insert(
            $table_name,
            array(
                'campaign_name' => $campaign_name,
                'ai_prompt' => $prompt,
                'email_content' => $email,
                'whatsapp_content' => $whatsapp,
                'ads_content' => $ads,
                'status' => 'draft',
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );

        if ($inserted) {
            wp_send_json_success(array('message' => 'Campaign saved successfully!'));
        } else {
            wp_send_json_error(array('message' => 'Failed to save to database.'));
        }
    }
}