<?php
/**
 * Plugin Name:       Kaddora AI Omnichannel Campaign Generator
 * Description:       Generate AI-powered marketing campaigns across Email, WhatsApp, and Ads from one WordPress dashboard.
 * Version:           1.0.0
 * Author:            Kaddora Tech
 * License:           GPL-2.0-or-later
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Tested up to: 6.5
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kaddora-ai-omnichannel-campaign-generator
 * Domain Path:       /languages
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Current plugin version.
 */
define('KAOCG_VERSION', '1.0.0');

/**
 * Plugin basename.
 */
define('KAOCG_BASENAME', plugin_basename(__FILE__));

/**
 * Plugin file.
 */
define('KAOCG_FILE', __FILE__);

/**
 * Plugin directory path.
 */
define('KAOCG_PATH', plugin_dir_path(__FILE__));

/**
 * Plugin directory URL.
 */
define('KAOCG_URL', plugin_dir_url(__FILE__));

/**
 * Plugin assets URL.
 */
define('KAOCG_ASSETS_URL', KAOCG_URL . 'assets/');

/**
 * Minimum PHP version.
 */
define('KAOCG_MIN_PHP_VERSION', '7.4');

/**
 * Minimum WordPress version.
 */
define('KAOCG_MIN_WP_VERSION', '6.0');

/**
 * Runs on plugin activation.
 *
 * @return void
 */
function kaocg_activate_plugin()
{
    require_once KAOCG_PATH . 'includes/core/class-kaocg-activator.php';
    KAOCG_Activator::activate();
}

/**
 * Runs on plugin deactivation.
 *
 * @return void
 */
function kaocg_deactivate_plugin()
{
    require_once KAOCG_PATH . 'includes/core/class-kaocg-deactivator.php';
    KAOCG_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'kaocg_activate_plugin');
register_deactivation_hook(__FILE__, 'kaocg_deactivate_plugin');

/**
 * Checks minimum requirements.
 *
 * @return bool
 */
function kaocg_check_requirements()
{
    global $wp_version;

    if (version_compare(PHP_VERSION, KAOCG_MIN_PHP_VERSION, '<')) {
        add_action('admin_notices', 'kaocg_php_version_notice');
        return false;
    }

    if (version_compare($wp_version, KAOCG_MIN_WP_VERSION, '<')) {
        add_action('admin_notices', 'kaocg_wp_version_notice');
        return false;
    }

    return true;
}

/**
 * Shows admin notice for unsupported PHP version.
 *
 * @return void
 */
function kaocg_php_version_notice()
{
    ?>
    <div class="notice notice-error">
        <p>
            <?php
            echo esc_html(
                sprintf(
                    /* translators: 1: required PHP version, 2: current PHP version */
                    __('Kaddora AI Omnichannel Campaign Generator requires PHP %1$s or higher. Your current PHP version is %2$s.', 'kaddora-ai-omnichannel-campaign-generator'),
                    KAOCG_MIN_PHP_VERSION,
                    PHP_VERSION
                )
            );
            ?>
        </p>
    </div>
    <?php
}

/**
 * Shows admin notice for unsupported WordPress version.
 *
 * @return void
 */
function kaocg_wp_version_notice()
{
    global $wp_version;
    ?>
    <div class="notice notice-error">
        <p>
            <?php
            echo esc_html(
                sprintf(
                    /* translators: 1: required WordPress version, 2: current WordPress version */
                    __('Kaddora AI Omnichannel Campaign Generator requires WordPress %1$s or higher. Your current WordPress version is %2$s.', 'kaddora-ai-omnichannel-campaign-generator'),
                    KAOCG_MIN_WP_VERSION,
                    $wp_version
                )
            );
            ?>
        </p>
    </div>
    <?php
}

/**
 * Loads the plugin text domain.
 *
 * @return void
 */
function kaocg_load_textdomain()
{
    load_plugin_textdomain(
        'kaddora-ai-omnichannel-campaign-generator',
        false,
        dirname(KAOCG_BASENAME) . '/languages'
    );
}
add_action('plugins_loaded', 'kaocg_load_textdomain');

/**
 * Begins plugin execution.
 *
 * @return void
 */
function kaocg_run_plugin()
{
    if (!kaocg_check_requirements()) {
        return;
    }

    require_once KAOCG_PATH . 'includes/core/class-kaocg-loader.php';
    require_once KAOCG_PATH . 'includes/core/class-kaocg-i18n.php';
    require_once KAOCG_PATH . 'includes/core/class-kaocg.php';

    $plugin = new KAOCG();
    $plugin->run();
}

kaocg_run_plugin();