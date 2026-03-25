<?php
/**
 * Validates and cleans the AI response.
 */
class KAOCG_AI_Response_Parser {

    public function parse_json_response( $json_string ) {
        $data = json_decode( $json_string, true );

        if ( ! $data || ! isset( $data['email'] ) ) {
            return new WP_Error( 'parsing_error', 'AI returned invalid content format.' );
        }

        // Sanitize all outputs
        return array(
            'email'    => array(
                'subject' => sanitize_text_field( $data['email']['subject'] ),
                'body'    => wp_kses_post( $data['email']['body'] )
            ),
            'whatsapp' => array(
                'header' => sanitize_text_field( $data['whatsapp']['header'] ),
                'body'   => sanitize_textarea_field( $data['whatsapp']['body'] ),
                'footer' => sanitize_text_field( $data['whatsapp']['footer'] ),
                'cta'    => sanitize_text_field( $data['whatsapp']['cta'] )
            ),
            'ads'      => array(
                'headline' => sanitize_text_field( $data['ads']['headline'] ),
                'body'     => sanitize_textarea_field( $data['ads']['primary_text'] ),
                'desc'     => sanitize_text_field( $data['ads']['description'] )
            )
        );
    }
}