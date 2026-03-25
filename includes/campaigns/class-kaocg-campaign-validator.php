<?php
/**
 * Validates campaign data before database insertion.
 */
class KAOCG_Campaign_Validator {

    public function is_valid( $data ) {
        if ( empty( $data['email']['body'] ) || empty( $data['whatsapp']['body'] ) ) {
            return false;
        }
        
        // Ensure it's an array and has the required omnichannel keys
        $required_keys = array( 'email', 'whatsapp', 'ads' );
        foreach ( $required_keys as $key ) {
            if ( ! isset( $data[$key] ) ) return false;
        }

        return true;
    }
}