<?php
/**
 * Template for AI-generated WhatsApp Messages
 */
?>
<div class="kaocg-whatsapp-preview" style="background-color: #e5ddd5; padding: 15px; border-radius: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; max-width: 350px;">
    <div style="background: #fff; padding: 10px; border-radius: 8px 8px 0 0; border-bottom: 1px solid #f0f0f0;">
        <strong style="color: #075e54; font-size: 14px;">{{whatsapp_header}}</strong>
    </div>

    <div style="background: #fff; padding: 12px; font-size: 14px; line-height: 1.4; color: #111;">
        {{whatsapp_body}}
    </div>

    <div style="background: #fff; padding: 8px 12px; border-radius: 0 0 8px 8px; font-size: 12px; color: #667781; border-top: 1px dotted #ccc;">
        {{whatsapp_footer}}
    </div>

    <div style="margin-top: 8px;">
        <div style="background: #fff; color: #00a884; text-align: center; padding: 10px; border-radius: 8px; font-weight: 600; font-size: 14px; margin-bottom: 5px; box-shadow: 0 1px 1px rgba(0,0,0,0.1);">
            {{whatsapp_cta_text}}
        </div>
    </div>
</div>