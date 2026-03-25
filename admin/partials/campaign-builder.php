<?php
/**
 * UI for the AI Campaign Builder
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="wrap kaocg-builder-canvas">
    <div class="kaocg-builder-header">
        <h1><span class="dashicons dashicons-layout"></span> Omnichannel Campaign Studio</h1>
        <p class="description">Draft, Generate, and Preview your marketing strategy across three platforms simultaneously.</p>
    </div>

    <div class="kaocg-builder-grid">
        <div class="kaocg-builder-sidebar">
            <div class="kaocg-glass-card">
                <h3><span class="dashicons dashicons-edit"></span> 1. Strategy Input</h3>
                <p class="field-hint">What are we promoting today?</p>
                <textarea id="kaocg-prompt" rows="6" placeholder="Example: Promote a 48-hour flash sale for our organic coffee beans. Target coffee lovers who enjoy home brewing."></textarea>
                
                <div class="kaocg-action-zone">
                    <button type="button" id="kaocg-generate-btn" class="kaocg-prime-btn">
                        <span class="dashicons dashicons-superhero"></span> Generate Campaign
                    </button>
                    <div id="kaocg-loader" class="kaocg-spinner" style="display:none;"></div>
                </div>
            </div>

            <div class="kaocg-glass-card secondary">
                <h3>Quick Tips</h3>
                <ul class="tips-list">
                    <li>Include your target audience.</li>
                    <li>Mention your unique selling point.</li>
                    <li>Add a specific call to action.</li>
                </ul>
            </div>
        </div>

        <div class="kaocg-builder-main">
            <div id="kaocg-output-empty" class="kaocg-placeholder">
                <span class="dashicons dashicons-cloud-upload"></span>
                <p>Ready to create? Enter your strategy on the left and hit generate.</p>
            </div>

            <div id="kaocg-output-container" style="display: none;">
                <div class="kaocg-tabs-nav">
                    <button class="kaocg-tab-trigger active" data-target="email"><span class="dashicons dashicons-email"></span> Email</button>
                    <button class="kaocg-tab-trigger" data-target="whatsapp"><span class="dashicons dashicons-whatsapp"></span> WhatsApp</button>
                    <button class="kaocg-tab-trigger" data-target="ads"><span class="dashicons dashicons-facebook"></span> Ad Copy</button>
                </div>

                <div class="kaocg-tabs-window">
                    <div id="kaocg-tab-email" class="kaocg-panel active">
                        <div class="kaocg-panel-header">
                            <label>Subject Line</label>
                            <input type="text" id="kaocg-email-subject" readonly>
                        </div>
                        <div class="kaocg-preview-mockup email-mock">
                            <div id="kaocg-email-preview"></div>
                        </div>
                    </div>

                    <div id="kaocg-tab-whatsapp" class="kaocg-panel">
                        <div class="kaocg-panel-header">
                            <label>WhatsApp Instant Message</label>
                        </div>
                        <div class="kaocg-preview-mockup whatsapp-mock">
                             <textarea id="kaocg-whatsapp-body" readonly></textarea>
                        </div>
                    </div>

                    <div id="kaocg-tab-ads" class="kaocg-panel">
                        <div class="kaocg-panel-header">
                            <label>Social Media Ad Copy</label>
                        </div>
                        <div class="kaocg-preview-mockup ads-mock">
                             <div class="ad-top-text" id="kaocg-ads-body-display"></div>
                             <div class="ad-headline" id="kaocg-ads-headline-display"></div>
                        </div>
                    </div>
                </div>

                <div class="kaocg-footer-actions">
                    <button type="button" id="kaocg-save-campaign" class="button button-large"><span class="dashicons dashicons-download"></span> Save to Campaigns</button>
                </div>
            </div>
        </div>
    </div>
</div>