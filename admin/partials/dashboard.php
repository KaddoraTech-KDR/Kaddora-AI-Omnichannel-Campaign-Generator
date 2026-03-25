<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="wrap kaocg-dashboard-wrap">
    <div id="kaocg-notice-anchor"></div>

    <div class="kaocg-welcome-banner">
        <div class="banner-content">
            <div class="banner-text">
                <h1>Welcome to Kaddora AI Studio</h1>
                <p>Your omnichannel marketing hub is ready. What would you like to launch today?</p>
            </div>
            <div class="banner-action">
                <a href="<?php echo admin_url('admin.php?page=kaocg-builder'); ?>" class="kaocg-prime-btn">
                    <span class="dashicons dashicons-plus-alt"></span> Create New Campaign
                </a>
            </div>
        </div>
    </div>

    <div class="kaocg-dashboard-grid">
        <div class="kaocg-stat-card">
            <div class="stat-icon-box"><span class="dashicons dashicons-megaphone"></span></div>
            <div class="stat-info">
                <span class="stat-value">24</span>
                <span class="stat-label">Total Campaigns</span>
            </div>
        </div>
        <div class="kaocg-stat-card">
            <div class="stat-icon-box"><span class="dashicons dashicons-whatsapp"></span></div>
            <div class="stat-info">
                <span class="stat-value">1.2k</span>
                <span class="stat-label">WhatsApp Reach</span>
            </div>
        </div>
        <div class="kaocg-stat-card">
            <div class="stat-icon-box"><span class="dashicons dashicons-email-alt"></span></div>
            <div class="stat-info">
                <span class="stat-value">850</span>
                <span class="stat-label">Emails Generated</span>
            </div>
        </div>
    </div>

    <div class="kaocg-recent-section">
        <div class="kaocg-card modern">
            <div class="kaocg-card-header">
                <h2><span class="dashicons dashicons-clock"></span> Recently Generated</h2>
                <a href="<?php echo admin_url('admin.php?page=kaocg-list'); ?>" class="view-all-link">View All</a>
            </div>
            <div class="kaocg-card-body">
                <div class="kaocg-empty-state">
                    <span class="dashicons dashicons-post-status"></span>
                    <p>You haven't generated any campaigns yet. Let's build one!</p>
                </div>
            </div>
        </div>
    </div>
</div>