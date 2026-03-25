<?php
/**
 * Handles the storage and retrieval of campaign data.
 */
class KAOCG_Campaign_Manager {

    public function save_campaign( $title, $data ) {
        $post_id = wp_insert_post( array(
            'post_title'  => sanitize_text_field( $title ),
            'post_type'   => 'kaocg_campaign',
            'post_status' => 'publish',
        ) );

        if ( ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, '_kaocg_email_data', $data['email'] );
            update_post_meta( $post_id, '_kaocg_whatsapp_data', $data['whatsapp'] );
            update_post_meta( $post_id, '_kaocg_ads_data', $data['ads'] );
            return $post_id;
        }

        return false;
    }

    public function get_campaign_data( $post_id ) {
        return array(
            'email'    => get_post_meta( $post_id, '_kaocg_email_data', true ),
            'whatsapp' => get_post_meta( $post_id, '_kaocg_whatsapp_data', true ),
            'ads'      => get_post_meta( $post_id, '_kaocg_ads_data', true ),
        );
    }
}