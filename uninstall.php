<?php
/**
 * Tamasino uninstall: remove plugin data when the plugin is deleted.
 */
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
delete_option('tamasino_settings');
delete_option('tamasino_click_stats');
