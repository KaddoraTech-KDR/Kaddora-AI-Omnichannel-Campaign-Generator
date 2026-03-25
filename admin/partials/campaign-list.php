<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="wrap kaocg-list-canvas">
    <div class="kaocg-header-flex">
        <h1>All AI Campaigns</h1>
        <a href="<?php echo admin_url('admin.php?page=kaocg-builder'); ?>" class="page-title-action">New Campaign</a>
    </div>

    <div class="kaocg-table-container">
        <table class="kaocg-modern-table">
            <thead>
                <tr>
                    <th>Campaign Details</th>
                    <th>Status</th>
                    <th>Active Channels</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="campaign-main-info">
                            <strong>Summer Flash Sale 2026</strong>
                            <span>"20% off all sneakers for 48 hours"</span>
                        </div>
                    </td>
                    <td><span class="kaocg-badge badge-active">Active</span></td>
                    <td>
                        <div class="channel-icons">
                            <span class="dashicons dashicons-email" title="Email"></span>
                            <span class="dashicons dashicons-whatsapp" title="WhatsApp"></span>
                            <span class="dashicons dashicons-facebook" title="Ads"></span>
                        </div>
                    </td>
                    <td>March 24, 2026</td>
                    <td class="action-links">
                        <a href="#" class="view-btn">View</a>
                        <a href="#" class="delete-btn">Delete</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>