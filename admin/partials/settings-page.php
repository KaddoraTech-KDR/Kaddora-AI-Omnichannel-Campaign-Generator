<?php
/**
 * UI for the Settings Page
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="wrap kaocg-settings-wrap">
    <div class="kaocg-header">
        <h1 class="wp-heading-inline">
            <span class="dashicons dashicons-superhero"></span> 
            Kaddora AI Settings
        </h1>
        <p class="description">Configure your AI engine and communication channels to start generating campaigns.</p>
    </div>

    <form action="options.php" method="post" class="kaocg-settings-form">
        <?php
        settings_fields( 'kaocg_settings_group' );
        $options = get_option( 'kaocg_settings' );
        ?>

        <div class="kaocg-grid">
            <div class="kaocg-main">
                
                <div class="kaocg-card">
                    <div class="kaocg-card-header">
                        <span class="kaocg-badge badge-ai">Intelligence</span>
                        <h2>AI API Configuration</h2>
                    </div>
                    <div class="kaocg-card-body">
                        <table class="form-table">
                            <tr>
                                <th scope="row">OpenAI API Key</th>
                                <td>
                                    <input type="password" name="kaocg_settings[ai_api_key]" 
                                           value="<?php echo esc_attr( $options['ai_api_key'] ?? '' ); ?>" 
                                           class="regular-text kaocg-input-password" placeholder="sk-...">
                                    <p class="description">Used for generating all Email, WhatsApp, and Ad copy.</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="kaocg-card">
                    <div class="kaocg-card-header">
                        <span class="kaocg-badge badge-channels">Omnichannel</span>
                        <h2>Channel Integrations</h2>
                    </div>
                    <div class="kaocg-card-body">
                        <table class="form-table">
                            <tr>
                                <th scope="row">WhatsApp Token</th>
                                <td>
                                    <input type="text" name="kaocg_settings[whatsapp_token]" 
                                           value="<?php echo esc_attr( $options['whatsapp_token'] ?? '' ); ?>" 
                                           class="regular-text" placeholder="EAAB...">
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Facebook Ads ID</th>
                                <td>
                                    <input type="text" name="kaocg_settings[ads_account_id]" 
                                           value="<?php echo esc_attr( $options['ads_account_id'] ?? '' ); ?>" 
                                           class="regular-text" placeholder="act_12345...">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php submit_button( 'Save Global Settings', 'button-primary button-hero kaocg-save-btn' ); ?>
            </div>

            <div class="kaocg-sidebar">
                <div class="kaocg-card status-card">
                    <h3>Connection Status</h3>
                    <ul class="status-list">
                        <li>
                            AI Engine: 
                            <span class="status-dot <?php echo !empty($options['ai_api_key']) ? 'dot-active' : 'dot-inactive'; ?>"></span>
                            <?php echo !empty($options['ai_api_key']) ? 'Active' : 'Not Set'; ?>
                        </li>
                        <li>
                            WhatsApp: 
                            <span class="status-dot <?php echo !empty($options['whatsapp_token']) ? 'dot-active' : 'dot-inactive'; ?>"></span>
                            <?php echo !empty($options['whatsapp_token']) ? 'Active' : 'Inactive'; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>