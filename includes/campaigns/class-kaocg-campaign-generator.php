<?php
/**
 * Orchestrates the creation process of a new campaign.
 */
class KAOCG_Campaign_Generator {

    public function create_from_ai( $title, $ai_output ) {
        $validator = new KAOCG_Campaign_Validator();
        $manager   = new KAOCG_Campaign_Manager();

        if ( $validator->is_valid( $ai_output ) ) {
            return $manager->save_campaign( $title, $ai_output );
        }

        return new WP_Error( 'invalid_data', 'Campaign data failed validation.' );
    }
}