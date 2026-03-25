<?php
/**
 * Orchestrates AI generation requests.
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class KAOCG_AI_Manager {

    public function generate_campaign( $user_prompt ) {
        // 1. Get structured prompts
        require_once KAOCG_PATH . 'includes/ai/class-kaocg-ai-prompts.php';
        $prompt_engine = new KAOCG_AI_Prompts();
        $system_prompt = $prompt_engine->get_system_instruction();

        // 2. Call AI API (Example using OpenAI)
        $settings = get_option( 'kaocg_settings' );
        $api_key  = $settings['ai_api_key'] ?? '';

        if ( empty( $api_key ) ) {
            return new WP_Error( 'missing_key', 'Please set your API key in settings.' );
        }

        $response = wp_remote_post( 'https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type'  => 'application/json',
            ),
            'body' => json_encode( array(
                'model' => 'gpt-4o', // 2026 Standard
                'messages' => array(
                    array( 'role' => 'system', 'content' => $system_prompt ),
                    array( 'role' => 'user', 'content' => $user_prompt )
                ),
                'response_format' => array( 'type' => 'json_object' )
            ) ),
            'timeout' => 60,
        ) );

        if ( is_wp_error( $response ) ) return $response;

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        $raw_content = $body['choices'][0]['message']['content'] ?? '';

        // 3. Parse and Format
        require_once KAOCG_PATH . 'includes/ai/class-kaocg-ai-response-parser.php';
        $parser = new KAOCG_AI_Response_Parser();
        return $parser->parse_json_response( $raw_content );
    }
}