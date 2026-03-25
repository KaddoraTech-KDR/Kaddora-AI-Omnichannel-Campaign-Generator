<?php
/**
 * Defines the sections and fields for the settings page.
 */
class KAOCG_Settings_Fields {

    public function register_sections_and_fields() {
        // 1. AI Configuration Section
        add_settings_section(
            'kaocg_ai_section',
            __( 'AI API Configuration', 'kaocg' ),
            null,
            'kaocg-settings'
        );

        add_settings_field(
            'ai_api_key',
            __( 'OpenAI API Key', 'kaocg' ),
            array( $this, 'render_password_field' ),
            'kaocg-settings',
            'kaocg_ai_section',
            array( 'label_for' => 'ai_api_key' )
        );

        // 2. Integrations Section
        add_settings_section(
            'kaocg_integrations_section',
            __( 'Channel Integrations', 'kaocg' ),
            null,
            'kaocg-settings'
        );
    }

    public function render_password_field( $args ) {
        $options = get_option( 'kaocg_settings' );
        $value = isset( $options[$args['label_for']] ) ? $options[$args['label_for']] : '';
        ?>
        <input type="password" 
               name="kaocg_settings[<?php echo esc_attr( $args['label_for'] ); ?>]" 
               value="<?php echo esc_attr( $value ); ?>" 
               class="regular-text">
        <?php
    }
}