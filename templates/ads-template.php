<?php
/**
 * Template for AI-generated Ad Copy (FB/Instagram Style)
 */
?>
<div class="kaocg-ads-preview" style="background: #fff; border: 1px solid #dddfe2; border-radius: 3px; font-family: Helvetica, Arial, sans-serif; max-width: 500px;">
    <div style="padding: 12px; font-size: 14px; line-height: 1.35; color: #1c1e21;">
        {{ads_primary_text}}
    </div>

    <div style="background: #f0f2f5; height: 260px; display: flex; align-items: center; justify-content: center; border-top: 1px solid #dddfe2; border-bottom: 1px solid #dddfe2;">
        <span class="dashicons dashicons-format-image" style="font-size: 48px; width: 48px; height: 48px; color: #8d949e;"></span>
    </div>

    <div style="padding: 10px 12px; display: flex; justify-content: space-between; align-items: center; background: #f0f2f5;">
        <div style="flex-grow: 1;">
            <div style="font-size: 12px; color: #606770; text-transform: uppercase;"><?php echo esc_html( parse_url(get_site_url(), PHP_URL_HOST) ); ?></div>
            <div style="font-size: 16px; font-weight: 600; color: #1c1e21; margin: 2px 0;">{{ads_headline}}</div>
            <div style="font-size: 14px; color: #606770;">{{ads_description}}</div>
        </div>
        <div style="background: #e4e6eb; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 14px; color: #050505;">
            Learn More
        </div>
    </div>
</div>