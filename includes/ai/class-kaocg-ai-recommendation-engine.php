<?php
/**
 * Analyzes user input to suggest prompt improvements.
 */
class KAOCG_AI_Recommendation_Engine {

    public function get_suggestions( $current_prompt ) {
        if ( strlen( $current_prompt ) < 10 ) {
            return "Try adding a specific target audience (e.g., 'for fitness enthusiasts').";
        }
        return "Your prompt looks good! Generating campaign now...";
    }
}