<?php
/**
 * Plugin Name:       Tamasino – Floating Contact & Chat Buttons
 * Plugin URI:        https://davoodinia.ir/tamasino/
 * Description:       Floating contact buttons for WhatsApp, Telegram, Bale, Eitaa, Rubika, Soroush Plus, Instagram, phone, SMS and email. One click takes your visitors straight into a chat with your support team.
 * Version:           1.0.2
 * Author:            Alireza Davoodinia
 * Author URI:        https://davoodinia.ir
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tamasino-floating-contact-chat-buttons
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TAMASINO_VERSION', '1.0.2');
define('TAMASINO_OPTION', 'tamasino_settings');
define('TAMASINO_STATS_OPTION', 'tamasino_click_stats');

/* -------------------------------------------------------------------------
 * Channels
 * ---------------------------------------------------------------------- */

function tamasino_messengers() {
    return array(
        'whatsapp'  => array('label' => __('WhatsApp', 'tamasino-floating-contact-chat-buttons'),    'color' => '#25D366', 'type' => 'phone_intl', 'hint' => __('Number with country code, no + or leading 0 — e.g. 989121234567', 'tamasino-floating-contact-chat-buttons')),
        'telegram'  => array('label' => __('Telegram', 'tamasino-floating-contact-chat-buttons'),    'color' => '#229ED9', 'type' => 'username',   'hint' => __('Username without @ — e.g. davoodinia, or a full t.me link', 'tamasino-floating-contact-chat-buttons')),
        'bale'      => array('label' => __('Bale', 'tamasino-floating-contact-chat-buttons'),        'color' => '#00C853', 'type' => 'username',   'hint' => __('Bale ID without @ — e.g. davoodinia, or a full ble.ir link', 'tamasino-floating-contact-chat-buttons')),
        'eitaa'     => array('label' => __('Eitaa', 'tamasino-floating-contact-chat-buttons'),       'color' => '#E65100', 'type' => 'username',   'hint' => __('Username without @ — e.g. davoodinia, or a full eitaa.com link', 'tamasino-floating-contact-chat-buttons')),
        'rubika'    => array('label' => __('Rubika', 'tamasino-floating-contact-chat-buttons'),      'color' => '#7B1FA2', 'type' => 'username',   'hint' => __('Username without @ — e.g. davoodinia, or a full rubika.ir link', 'tamasino-floating-contact-chat-buttons')),
        'soroush'   => array('label' => __('Soroush Plus', 'tamasino-floating-contact-chat-buttons'), 'color' => '#0288D1', 'type' => 'username',  'hint' => __('Username without @ — e.g. davoodinia, or a full splus.ir link', 'tamasino-floating-contact-chat-buttons')),
        'instagram' => array('label' => __('Instagram', 'tamasino-floating-contact-chat-buttons'),   'color' => '#E1306C', 'type' => 'username',   'hint' => __('Username without @ — e.g. davoodinia_ai', 'tamasino-floating-contact-chat-buttons')),
        'phone'     => array('label' => __('Phone call', 'tamasino-floating-contact-chat-buttons'),  'color' => '#43A047', 'type' => 'phone',      'hint' => __('Phone number — e.g. 09121234567', 'tamasino-floating-contact-chat-buttons')),
        'sms'       => array('label' => __('SMS', 'tamasino-floating-contact-chat-buttons'),         'color' => '#FB8C00', 'type' => 'phone',      'hint' => __('Mobile number for SMS — e.g. 09121234567', 'tamasino-floating-contact-chat-buttons')),
        'email'     => array('label' => __('Email', 'tamasino-floating-contact-chat-buttons'),       'color' => '#546E7A', 'type' => 'email',      'hint' => __('Support email address', 'tamasino-floating-contact-chat-buttons')),
    );
}

function tamasino_base_domains() {
    return array(
        'telegram'  => 'https://t.me/',
        'bale'      => 'https://ble.ir/',
        'eitaa'     => 'https://eitaa.com/',
        'rubika'    => 'https://rubika.ir/',
        'soroush'   => 'https://splus.ir/',
        'instagram' => 'https://www.instagram.com/',
    );
}

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function tamasino_defaults() {
    $channels = array();
    foreach (array_keys(tamasino_messengers()) as $key) {
        $channels[$key] = array('enabled' => 0, 'value' => '', 'label' => '');
    }
    return array(
        'channels'        => $channels,
        'position'        => 'bottom-left',
        'offset_side'     => 20,
        'offset_edge'     => 20,
        'button_size'     => 56,
        'button_shape'    => 'circle',
        'stack_gap'       => 10,
        'label_style'     => 'tooltip',
        'channel_order'   => '',
        'show_label'      => 1,
        'label_text'      => __('Online support', 'tamasino-floating-contact-chat-buttons'),
        'show_greeting'   => 1,
        'greeting_title'  => __('Hello!', 'tamasino-floating-contact-chat-buttons'),
        'greeting_text'   => __('How can we help you? Reach us through any of these channels.', 'tamasino-floating-contact-chat-buttons'),
        'greeting_delay'  => 3,
        'prefilled_text'  => __('Hello, I am messaging from your website. I have a question.', 'tamasino-floating-contact-chat-buttons'),
        'product_message' => 1,
        'show_mobile'     => 1,
        'show_desktop'    => 1,
        'work_hours_on'   => 0,
        'work_start'      => '08:00',
        'work_end'        => '22:00',
        'off_hours_text'  => __('We are outside working hours right now, but leave a message and we will reply as soon as possible.', 'tamasino-floating-contact-chat-buttons'),
        'animation'       => 'pulse',
        'hide_pages'      => '',
    );
}

function tamasino_settings() {
    $saved = get_option(TAMASINO_OPTION, array());
    if (!is_array($saved)) {
        $saved = array();
    }
    $defaults = tamasino_defaults();
    $merged = array_merge($defaults, $saved);
    if (isset($saved['channels']) && is_array($saved['channels'])) {
        foreach ($defaults['channels'] as $key => $ch) {
            if (isset($saved['channels'][$key]) && is_array($saved['channels'][$key])) {
                $merged['channels'][$key] = array_merge($ch, $saved['channels'][$key]);
            }
        }
    }
    return $merged;
}

function tamasino_ordered_messengers($settings) {
    $messengers = tamasino_messengers();
    $order = array_filter(array_map('trim', explode(',', (string) ($settings['channel_order'] ?? ''))));
    if (empty($order)) {
        return $messengers;
    }
    $sorted = array();
    foreach ($order as $key) {
        if (isset($messengers[$key])) {
            $sorted[$key] = $messengers[$key];
        }
    }
    foreach ($messengers as $key => $m) {
        if (!isset($sorted[$key])) {
            $sorted[$key] = $m;
        }
    }
    return $sorted;
}

function tamasino_asset_version($relative_path) {
    $path = plugin_dir_path(__FILE__) . $relative_path;
    return file_exists($path) ? (string) filemtime($path) : TAMASINO_VERSION;
}

/* -------------------------------------------------------------------------
 * Link building
 * ---------------------------------------------------------------------- */

function tamasino_build_link($key, $raw_value, $settings) {
    $value = trim((string) $raw_value);
    if ($value === '') {
        return '';
    }
    $prefilled = trim((string) ($settings['prefilled_text'] ?? ''));
    if (!empty($settings['product_message']) && function_exists('is_product') && is_product()) {
        $title = get_the_title();
        $url = get_permalink();
        if ($title) {
            $prefilled .= ($prefilled !== '' ? "\n" : '') . sprintf(
                /* translators: 1: product name, 2: product URL */
                __('I have a question about this product: %1$s %2$s', 'tamasino-floating-contact-chat-buttons'),
                $title,
                $url
            );
        }
    }
    $enc = rawurlencode($prefilled);

    if (preg_match('#^https?://#i', $value)) {
        if ($key === 'whatsapp' && $prefilled !== '' && strpos($value, 'text=') === false) {
            $value .= (strpos($value, '?') === false ? '?' : '&') . 'text=' . $enc;
        }
        return $value;
    }

    $username = ltrim($value, '@');
    switch ($key) {
        case 'whatsapp':
            $link = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $value);
            if ($prefilled !== '') {
                $link .= '?text=' . $enc;
            }
            return $link;
        case 'phone':
            return 'tel:' . preg_replace('/[^0-9+]/', '', $value);
        case 'sms':
            $link = 'sms:' . preg_replace('/[^0-9+]/', '', $value);
            if ($prefilled !== '') {
                $link .= '?&body=' . $enc;
            }
            return $link;
        case 'email':
            $link = 'mailto:' . $value;
            if ($prefilled !== '') {
                $link .= '?body=' . $enc;
            }
            return $link;
        default:
            $domains = tamasino_base_domains();
            return isset($domains[$key]) ? $domains[$key] . $username : $value;
    }
}

/* -------------------------------------------------------------------------
 * Admin: registration, sanitizing, assets
 * ---------------------------------------------------------------------- */

add_action('admin_menu', function () {
    add_menu_page(
        __('Tamasino – Floating Contact & Chat Buttons', 'tamasino-floating-contact-chat-buttons'),
        __('Tamasino', 'tamasino-floating-contact-chat-buttons'),
        'manage_options',
        'tamasino',
        'tamasino_render_admin_page',
        'dashicons-format-chat',
        58
    );
});

add_action('admin_init', function () {
    register_setting('tamasino_settings_group', TAMASINO_OPTION, array(
        'type'              => 'array',
        'sanitize_callback' => 'tamasino_sanitize_settings',
    ));
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_tamasino') {
        return;
    }
    wp_enqueue_style('tamasino-admin', plugin_dir_url(__FILE__) . 'assets/admin/tamasino-admin.css', array(), tamasino_asset_version('assets/admin/tamasino-admin.css'));
    $tamasino_font = 'assets/fonts/Vazirmatn-VariableFont_wght.ttf';
    if (file_exists(plugin_dir_path(__FILE__) . $tamasino_font)) {
        wp_add_inline_style('tamasino-admin', "@font-face{font-family:'TamasinoFont';src:url('" . plugin_dir_url(__FILE__) . $tamasino_font . "') format('truetype');font-weight:100 900;font-display:swap}.tamasino-admin,.tamasino-admin *{font-family:'TamasinoFont',Tahoma,sans-serif}"); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotUsed -- Inline CSS for wp_add_inline_style.
    }
    wp_enqueue_script('jquery-ui-sortable');
    wp_enqueue_script('tamasino-admin', plugin_dir_url(__FILE__) . 'assets/admin/tamasino-admin.js', array('jquery', 'jquery-ui-sortable'), tamasino_asset_version('assets/admin/tamasino-admin.js'), true);
});

add_action('admin_post_tamasino_reset_stats', function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to do this.', 'tamasino-floating-contact-chat-buttons'));
    }
    check_admin_referer('tamasino_reset_stats');
    delete_option(TAMASINO_STATS_OPTION);
    wp_safe_redirect(add_query_arg(array('page' => 'tamasino', 'tab' => 'stats', 'tamasino_msg' => 'stats_reset'), admin_url('admin.php')));
    exit;
});

function tamasino_sanitize_settings($input) {
    if (!is_array($input)) {
        return tamasino_defaults();
    }
    $out = tamasino_defaults();
    $positions = array('bottom-left', 'bottom-right', 'top-left', 'top-right');
    $out['position'] = in_array($input['position'] ?? '', $positions, true) ? $input['position'] : 'bottom-left';
    $out['offset_side'] = max(0, min(200, intval($input['offset_side'] ?? 20)));
    $out['offset_edge'] = max(0, min(200, intval($input['offset_edge'] ?? 20)));
    $out['button_size'] = max(40, min(90, intval($input['button_size'] ?? 56)));
    $out['button_shape'] = in_array($input['button_shape'] ?? '', array('circle', 'rounded'), true) ? $input['button_shape'] : 'circle';
    $out['stack_gap'] = max(4, min(30, intval($input['stack_gap'] ?? 10)));
    $out['label_style'] = in_array($input['label_style'] ?? '', array('tooltip', 'always', 'none'), true) ? $input['label_style'] : 'tooltip';
    $valid_keys = array_keys(tamasino_messengers());
    $order_in = array_filter(array_map('trim', explode(',', (string) ($input['channel_order'] ?? ''))));
    $out['channel_order'] = implode(',', array_values(array_filter($order_in, function ($k) use ($valid_keys) {
        return in_array($k, $valid_keys, true);
    })));
    $out['show_label'] = empty($input['show_label']) ? 0 : 1;
    $out['label_text'] = sanitize_text_field($input['label_text'] ?? '');
    $out['show_greeting'] = empty($input['show_greeting']) ? 0 : 1;
    $out['greeting_title'] = sanitize_text_field($input['greeting_title'] ?? '');
    $out['greeting_text'] = sanitize_textarea_field($input['greeting_text'] ?? '');
    $out['greeting_delay'] = max(0, min(60, intval($input['greeting_delay'] ?? 3)));
    $out['prefilled_text'] = sanitize_textarea_field($input['prefilled_text'] ?? '');
    $out['product_message'] = empty($input['product_message']) ? 0 : 1;
    $out['show_mobile'] = empty($input['show_mobile']) ? 0 : 1;
    $out['show_desktop'] = empty($input['show_desktop']) ? 0 : 1;
    $out['work_hours_on'] = empty($input['work_hours_on']) ? 0 : 1;
    $out['work_start'] = preg_match('/^\d{2}:\d{2}$/', (string) ($input['work_start'] ?? '')) ? $input['work_start'] : '08:00';
    $out['work_end'] = preg_match('/^\d{2}:\d{2}$/', (string) ($input['work_end'] ?? '')) ? $input['work_end'] : '22:00';
    $out['off_hours_text'] = sanitize_textarea_field($input['off_hours_text'] ?? '');
    $out['animation'] = in_array($input['animation'] ?? '', array('none', 'pulse', 'bounce'), true) ? $input['animation'] : 'pulse';
    $out['hide_pages'] = sanitize_text_field($input['hide_pages'] ?? '');

    if (isset($input['channels']) && is_array($input['channels'])) {
        foreach (tamasino_messengers() as $key => $m) {
            $ch = $input['channels'][$key] ?? array();
            $val = trim((string) ($ch['value'] ?? ''));
            if ($m['type'] === 'email') {
                $val = sanitize_email($val);
            } elseif ($m['type'] === 'url') {
                $val = esc_url_raw($val);
            } else {
                $val = sanitize_text_field($val);
            }
            $out['channels'][$key] = array(
                // A filled-in channel counts as active, so a forgotten toggle never hides the button.
                'enabled' => (!empty($ch['enabled']) || $val !== '') ? 1 : 0,
                'value'   => $val,
                'label'   => sanitize_text_field($ch['label'] ?? ''),
            );
        }
    }
    return $out;
}

/* -------------------------------------------------------------------------
 * Admin: settings page
 * ---------------------------------------------------------------------- */

function tamasino_render_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $s = tamasino_settings();
    $messengers = tamasino_ordered_messengers($s);
    $all_messengers = tamasino_messengers();
    $stats = get_option(TAMASINO_STATS_OPTION, array());
    if (!is_array($stats)) {
        $stats = array();
    }
    $total_clicks = array_sum(array_map('intval', $stats));
    $active_count = 0;
    foreach ($s['channels'] as $ch) {
        if (!empty($ch['enabled']) && trim((string) $ch['value']) !== '') {
            $active_count++;
        }
    }
    $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'channels'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if (!in_array($tab, array('channels', 'design', 'messages', 'stats'), true)) {
        $tab = 'channels';
    }
    $opt = TAMASINO_OPTION;
    ?>
    <div class="wrap tamasino-admin">
        <?php if (isset($_GET['tamasino_msg']) && $_GET['tamasino_msg'] === 'stats_reset') : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Click statistics have been reset.', 'tamasino-floating-contact-chat-buttons'); ?></p></div>
        <?php endif; ?>

        <div class="tamasino-hero">
            <div class="tamasino-hero-info">
                <div class="tamasino-logo"><?php echo esc_html(mb_substr(__('Tamasino', 'tamasino-floating-contact-chat-buttons'), 0, 1)); ?></div>
                <div>
                    <h1><?php esc_html_e('Tamasino', 'tamasino-floating-contact-chat-buttons'); ?></h1>
                    <p><?php esc_html_e('Floating contact & chat buttons — one click takes your visitor straight into a chat with you on their favourite messenger.', 'tamasino-floating-contact-chat-buttons'); ?></p>
                </div>
            </div>
            <div class="tamasino-hero-meta">
                <span class="tamasino-badge"><?php echo esc_html(sprintf(/* translators: %s: plugin version */ __('Version %s', 'tamasino-floating-contact-chat-buttons'), TAMASINO_VERSION)); ?></span>
                <a class="tamasino-hero-link" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('View site', 'tamasino-floating-contact-chat-buttons'); ?></a>
            </div>
        </div>

        <div class="tamasino-kpis">
            <div class="tamasino-kpi"><strong><?php echo esc_html(number_format_i18n($active_count)); ?></strong><span><?php esc_html_e('Active channels', 'tamasino-floating-contact-chat-buttons'); ?></span></div>
            <div class="tamasino-kpi"><strong><?php echo esc_html(number_format_i18n($total_clicks)); ?></strong><span><?php esc_html_e('Total clicks', 'tamasino-floating-contact-chat-buttons'); ?></span></div>
            <div class="tamasino-kpi"><strong><?php echo $active_count > 0 ? esc_html__('Active', 'tamasino-floating-contact-chat-buttons') : esc_html__('Inactive', 'tamasino-floating-contact-chat-buttons'); ?></strong><span><?php esc_html_e('Visibility on the site', 'tamasino-floating-contact-chat-buttons'); ?></span></div>
            <div class="tamasino-kpi"><strong><?php echo !empty($s['work_hours_on']) ? (tamasino_is_off_hours($s) ? esc_html__('Outside working hours', 'tamasino-floating-contact-chat-buttons') : esc_html__('Within working hours', 'tamasino-floating-contact-chat-buttons')) : esc_html__('No restriction', 'tamasino-floating-contact-chat-buttons'); ?></strong><span><?php esc_html_e('Working-hours status now', 'tamasino-floating-contact-chat-buttons'); ?></span></div>
        </div>

        <?php if ($active_count === 0) : ?>
            <div class="tamasino-alert"><?php esc_html_e('No channel is active yet, so no button is shown on your site. Enter the ID or number of at least one messenger in the Channels tab and save.', 'tamasino-floating-contact-chat-buttons'); ?></div>
        <?php endif; ?>

        <div class="tamasino-tabs" role="tablist">
            <button type="button" class="tamasino-tab<?php echo $tab === 'channels' ? ' is-active' : ''; ?>" data-tab="channels"><?php esc_html_e('Channels', 'tamasino-floating-contact-chat-buttons'); ?></button>
            <button type="button" class="tamasino-tab<?php echo $tab === 'design' ? ' is-active' : ''; ?>" data-tab="design"><?php esc_html_e('Design & display', 'tamasino-floating-contact-chat-buttons'); ?></button>
            <button type="button" class="tamasino-tab<?php echo $tab === 'messages' ? ' is-active' : ''; ?>" data-tab="messages"><?php esc_html_e('Messages & working hours', 'tamasino-floating-contact-chat-buttons'); ?></button>
            <button type="button" class="tamasino-tab<?php echo $tab === 'stats' ? ' is-active' : ''; ?>" data-tab="stats"><?php esc_html_e('Click statistics', 'tamasino-floating-contact-chat-buttons'); ?></button>
        </div>

        <form method="post" action="options.php" class="tamasino-form">
            <?php settings_fields('tamasino_settings_group'); ?>
            <input type="hidden" id="tamasinoChannelOrder" name="<?php echo esc_attr($opt); ?>[channel_order]" value="<?php echo esc_attr($s['channel_order']); ?>">

            <div class="tamasino-layout">
                <div class="tamasino-main-col">

                    <section class="tamasino-panel-tab<?php echo $tab === 'channels' ? ' is-active' : ''; ?>" data-panel="channels">
                        <div class="tamasino-card">
                            <div class="tamasino-card-head">
                                <h2><?php esc_html_e('Contact channels', 'tamasino-floating-contact-chat-buttons'); ?></h2>
                                <p><?php esc_html_e('Fill in the ID or number of each messenger to activate its button. Drag the handle of a card to change the display order.', 'tamasino-floating-contact-chat-buttons'); ?></p>
                            </div>
                            <div id="tamasinoChannelList" class="tamasino-channel-list">
                                <?php foreach ($messengers as $key => $m) :
                                    $ch = $s['channels'][$key];
                                    $is_on = !empty($ch['enabled']) && trim((string) $ch['value']) !== ''; ?>
                                    <div class="tamasino-channel<?php echo $is_on ? ' is-on' : ''; ?>" data-key="<?php echo esc_attr($key); ?>" data-color="<?php echo esc_attr($m['color']); ?>" data-name="<?php echo esc_attr($m['label']); ?>">
                                        <span class="tamasino-drag" title="<?php esc_attr_e('Drag to reorder', 'tamasino-floating-contact-chat-buttons'); ?>">⠿</span>
                                        <span class="tamasino-ch-icon" style="background:<?php echo esc_attr($m['color']); ?>"><?php echo tamasino_icon_html($key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                        <div class="tamasino-ch-fields">
                                            <div class="tamasino-ch-top">
                                                <strong><?php echo esc_html($m['label']); ?></strong>
                                                <label class="tamasino-switch">
                                                    <input type="checkbox" class="tamasino-ch-toggle" name="<?php echo esc_attr($opt); ?>[channels][<?php echo esc_attr($key); ?>][enabled]" value="1" <?php checked($ch['enabled'], 1); ?>>
                                                    <span></span>
                                                </label>
                                            </div>
                                            <input type="text" dir="ltr" class="tamasino-ch-value" name="<?php echo esc_attr($opt); ?>[channels][<?php echo esc_attr($key); ?>][value]" value="<?php echo esc_attr($ch['value']); ?>" placeholder="<?php echo esc_attr($m['hint']); ?>">
                                            <small class="tamasino-ch-hint"><?php echo esc_html($m['hint']); ?></small>
                                            <input type="text" class="tamasino-ch-label" name="<?php echo esc_attr($opt); ?>[channels][<?php echo esc_attr($key); ?>][label]" value="<?php echo esc_attr($ch['label']); ?>" placeholder="<?php echo esc_attr(sprintf(/* translators: %s: default channel name */ __('Display name (default: %s)', 'tamasino-floating-contact-chat-buttons'), $m['label'])); ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>

                    <section class="tamasino-panel-tab<?php echo $tab === 'design' ? ' is-active' : ''; ?>" data-panel="design">
                        <div class="tamasino-card">
                            <div class="tamasino-card-head"><h2><?php esc_html_e('Position & appearance', 'tamasino-floating-contact-chat-buttons'); ?></h2></div>
                            <div class="tamasino-grid">
                                <label class="tamasino-field"><span><?php esc_html_e('Button position', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <select id="tamasinoPos" name="<?php echo esc_attr($opt); ?>[position]">
                                        <option value="bottom-left" <?php selected($s['position'], 'bottom-left'); ?>><?php esc_html_e('Bottom — left', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="bottom-right" <?php selected($s['position'], 'bottom-right'); ?>><?php esc_html_e('Bottom — right', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="top-left" <?php selected($s['position'], 'top-left'); ?>><?php esc_html_e('Top — left', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="top-right" <?php selected($s['position'], 'top-right'); ?>><?php esc_html_e('Top — right', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                    </select>
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Button shape', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <select id="tamasinoShape" name="<?php echo esc_attr($opt); ?>[button_shape]">
                                        <option value="circle" <?php selected($s['button_shape'] ?? 'circle', 'circle'); ?>><?php esc_html_e('Circle', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="rounded" <?php selected($s['button_shape'] ?? 'circle', 'rounded'); ?>><?php esc_html_e('Rounded square', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                    </select>
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Button size', 'tamasino-floating-contact-chat-buttons'); ?> — <b class="tamasino-range-val" data-for="tamasinoSize"><?php echo esc_html($s['button_size']); ?></b>px</span>
                                    <input type="range" id="tamasinoSize" min="40" max="90" value="<?php echo esc_attr($s['button_size']); ?>">
                                    <input type="hidden" id="tamasinoSizeVal" name="<?php echo esc_attr($opt); ?>[button_size]" value="<?php echo esc_attr($s['button_size']); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Gap between buttons (px)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="number" id="tamasinoGap" min="4" max="30" name="<?php echo esc_attr($opt); ?>[stack_gap]" value="<?php echo esc_attr($s['stack_gap'] ?? 10); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Distance from the side edge (px)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="number" min="0" max="200" name="<?php echo esc_attr($opt); ?>[offset_side]" value="<?php echo esc_attr($s['offset_side']); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Distance from the top/bottom edge (px)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="number" min="0" max="200" name="<?php echo esc_attr($opt); ?>[offset_edge]" value="<?php echo esc_attr($s['offset_edge']); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Channel name label', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <select id="tamasinoLabelStyle" name="<?php echo esc_attr($opt); ?>[label_style]">
                                        <option value="tooltip" <?php selected($s['label_style'] ?? 'tooltip', 'tooltip'); ?>><?php esc_html_e('On hover only', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="always" <?php selected($s['label_style'] ?? 'tooltip', 'always'); ?>><?php esc_html_e('Always next to the button', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="none" <?php selected($s['label_style'] ?? 'tooltip', 'none'); ?>><?php esc_html_e('No label', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                    </select>
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Animation of the first button', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <select name="<?php echo esc_attr($opt); ?>[animation]">
                                        <option value="none" <?php selected($s['animation'], 'none'); ?>><?php esc_html_e('No animation', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="pulse" <?php selected($s['animation'], 'pulse'); ?>><?php esc_html_e('Soft pulse', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                        <option value="bounce" <?php selected($s['animation'], 'bounce'); ?>><?php esc_html_e('Soft bounce', 'tamasino-floating-contact-chat-buttons'); ?></option>
                                    </select>
                                </label>
                            </div>
                        </div>

                        <div class="tamasino-card">
                            <div class="tamasino-card-head"><h2><?php esc_html_e('Label & visibility rules', 'tamasino-floating-contact-chat-buttons'); ?></h2></div>
                            <div class="tamasino-grid">
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[show_label]" value="1" <?php checked($s['show_label'], 1); ?>> <?php esc_html_e('Show a label above the buttons', 'tamasino-floating-contact-chat-buttons'); ?></label>
                                <label class="tamasino-field"><span><?php esc_html_e('Label text', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="text" name="<?php echo esc_attr($opt); ?>[label_text]" value="<?php echo esc_attr($s['label_text']); ?>" placeholder="<?php esc_attr_e('Online support', 'tamasino-floating-contact-chat-buttons'); ?>">
                                </label>
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[show_desktop]" value="1" <?php checked($s['show_desktop'], 1); ?>> <?php esc_html_e('Show on desktop', 'tamasino-floating-contact-chat-buttons'); ?></label>
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[show_mobile]" value="1" <?php checked($s['show_mobile'], 1); ?>> <?php esc_html_e('Show on mobile', 'tamasino-floating-contact-chat-buttons'); ?></label>
                                <label class="tamasino-field"><span><?php esc_html_e('Hide on these pages (IDs, comma separated)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="text" dir="ltr" name="<?php echo esc_attr($opt); ?>[hide_pages]" value="<?php echo esc_attr($s['hide_pages']); ?>" placeholder="12, 45, 78">
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="tamasino-panel-tab<?php echo $tab === 'messages' ? ' is-active' : ''; ?>" data-panel="messages">
                        <div class="tamasino-card">
                            <div class="tamasino-card-head"><h2><?php esc_html_e('Greeting bubble & pre-filled message', 'tamasino-floating-contact-chat-buttons'); ?></h2></div>
                            <div class="tamasino-grid tamasino-grid-1">
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[show_greeting]" value="1" <?php checked($s['show_greeting'], 1); ?>> <?php esc_html_e('Show a greeting bubble next to the buttons', 'tamasino-floating-contact-chat-buttons'); ?></label>
                                <label class="tamasino-field"><span><?php esc_html_e('Greeting delay (seconds)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="number" min="0" max="60" name="<?php echo esc_attr($opt); ?>[greeting_delay]" value="<?php echo esc_attr($s['greeting_delay']); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Greeting title', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <input type="text" name="<?php echo esc_attr($opt); ?>[greeting_title]" value="<?php echo esc_attr($s['greeting_title']); ?>">
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Greeting text', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <textarea rows="2" name="<?php echo esc_attr($opt); ?>[greeting_text]"><?php echo esc_textarea($s['greeting_text']); ?></textarea>
                                </label>
                                <label class="tamasino-field"><span><?php esc_html_e('Pre-filled message (WhatsApp, SMS and email)', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <textarea rows="2" name="<?php echo esc_attr($opt); ?>[prefilled_text]"><?php echo esc_textarea($s['prefilled_text']); ?></textarea>
                                </label>
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[product_message]" value="1" <?php checked($s['product_message'], 1); ?>> <?php esc_html_e('On WooCommerce product pages, add the product name and link to the pre-filled message', 'tamasino-floating-contact-chat-buttons'); ?></label>
                            </div>
                        </div>

                        <div class="tamasino-card">
                            <div class="tamasino-card-head"><h2><?php esc_html_e('Working hours', 'tamasino-floating-contact-chat-buttons'); ?></h2><p><?php esc_html_e('Outside working hours your message appears above the buttons; the buttons stay visible.', 'tamasino-floating-contact-chat-buttons'); ?></p></div>
                            <div class="tamasino-grid">
                                <label class="tamasino-check"><input type="checkbox" name="<?php echo esc_attr($opt); ?>[work_hours_on]" value="1" <?php checked($s['work_hours_on'], 1); ?>> <?php esc_html_e('Enable working hours', 'tamasino-floating-contact-chat-buttons'); ?></label>
                                <label class="tamasino-field"><span><?php esc_html_e('Start', 'tamasino-floating-contact-chat-buttons'); ?></span><input type="time" name="<?php echo esc_attr($opt); ?>[work_start]" value="<?php echo esc_attr($s['work_start']); ?>"></label>
                                <label class="tamasino-field"><span><?php esc_html_e('End', 'tamasino-floating-contact-chat-buttons'); ?></span><input type="time" name="<?php echo esc_attr($opt); ?>[work_end]" value="<?php echo esc_attr($s['work_end']); ?>"></label>
                                <label class="tamasino-field"><span><?php esc_html_e('Outside-hours message', 'tamasino-floating-contact-chat-buttons'); ?></span>
                                    <textarea rows="2" name="<?php echo esc_attr($opt); ?>[off_hours_text]"><?php echo esc_textarea($s['off_hours_text']); ?></textarea>
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="tamasino-panel-tab<?php echo $tab === 'stats' ? ' is-active' : ''; ?>" data-panel="stats">
                        <div class="tamasino-card">
                            <div class="tamasino-card-head"><h2><?php esc_html_e('Click statistics', 'tamasino-floating-contact-chat-buttons'); ?></h2><p><?php esc_html_e('Every visitor click on a channel button is counted here. Statistics are stored only in your own site database and are never sent anywhere.', 'tamasino-floating-contact-chat-buttons'); ?></p></div>
                            <?php if ($total_clicks === 0) : ?>
                                <p class="tamasino-empty"><?php esc_html_e('No clicks have been recorded yet.', 'tamasino-floating-contact-chat-buttons'); ?></p>
                            <?php else :
                                $max = max(1, max(array_map('intval', $stats))); ?>
                                <div class="tamasino-stats">
                                    <?php foreach ($all_messengers as $key => $m) :
                                        $count = intval($stats[$key] ?? 0);
                                        if ($count === 0) { continue; } ?>
                                        <div class="tamasino-stat-row">
                                            <span class="tamasino-stat-name"><i style="background:<?php echo esc_attr($m['color']); ?>"></i><?php echo esc_html($m['label']); ?></span>
                                            <span class="tamasino-stat-bar"><i style="background:<?php echo esc_attr($m['color']); ?>;width:<?php echo esc_attr((string) round($count / $max * 100)); ?>%"></i></span>
                                            <strong><?php echo esc_html(number_format_i18n($count)); ?></strong>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <p class="tamasino-stats-total"><?php esc_html_e('Total:', 'tamasino-floating-contact-chat-buttons'); ?> <strong><?php echo esc_html(number_format_i18n($total_clicks)); ?></strong> <?php esc_html_e('clicks', 'tamasino-floating-contact-chat-buttons'); ?></p>
                            <?php endif; ?>
                        </div>
                    </section>

                </div>

                <aside class="tamasino-side-col">
                    <div class="tamasino-card tamasino-preview-card">
                        <div class="tamasino-card-head"><h2><?php esc_html_e('Live preview', 'tamasino-floating-contact-chat-buttons'); ?></h2><p><?php esc_html_e('Exactly what your visitors see.', 'tamasino-floating-contact-chat-buttons'); ?></p></div>
                        <div class="tamasino-preview" id="tamasinoPreview">
                            <div class="tamasino-preview-stack" id="tamasinoPreviewStack"></div>
                        </div>
                    </div>
                    <div class="tamasino-save-box">
                        <?php submit_button(__('Save settings', 'tamasino-floating-contact-chat-buttons'), 'primary', 'submit', false); ?>
                        <p><?php esc_html_e('Settings from all tabs are saved together with this button.', 'tamasino-floating-contact-chat-buttons'); ?></p>
                    </div>
                </aside>
            </div>
        </form>

        <?php if ($total_clicks > 0) : ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="tamasino-reset-form" onsubmit="return confirm('<?php echo esc_js(__('Reset all click statistics?', 'tamasino-floating-contact-chat-buttons')); ?>');">
                <input type="hidden" name="action" value="tamasino_reset_stats">
                <?php wp_nonce_field('tamasino_reset_stats'); ?>
                <button type="submit" class="button button-link-delete"><?php esc_html_e('Reset click statistics', 'tamasino-floating-contact-chat-buttons'); ?></button>
            </form>
        <?php endif; ?>

        <p class="tamasino-footer"><?php echo esc_html(sprintf(/* translators: 1: plugin name, 2: version, 3: author */ __('%1$s — version %2$s — by %3$s', 'tamasino-floating-contact-chat-buttons'), __('Tamasino', 'tamasino-floating-contact-chat-buttons'), TAMASINO_VERSION, 'Alireza Davoodinia (davoodinia.ir)')); ?></p>
    </div>
    <?php
}

/* -------------------------------------------------------------------------
 * Click statistics (AJAX, stored locally only)
 * ---------------------------------------------------------------------- */

add_action('wp_ajax_tamasino_track_click', 'tamasino_track_click');
add_action('wp_ajax_nopriv_tamasino_track_click', 'tamasino_track_click');
function tamasino_track_click() {
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'tamasino_click')) {
        wp_send_json_success();
    }
    $key = isset($_POST['channel']) ? sanitize_key(wp_unslash($_POST['channel'])) : '';
    if ($key === '' || !isset(tamasino_messengers()[$key])) {
        wp_send_json_success();
    }
    $stats = get_option(TAMASINO_STATS_OPTION, array());
    if (!is_array($stats)) {
        $stats = array();
    }
    $stats[$key] = intval($stats[$key] ?? 0) + 1;
    update_option(TAMASINO_STATS_OPTION, $stats, false);
    wp_send_json_success();
}

/* -------------------------------------------------------------------------
 * Front end
 * ---------------------------------------------------------------------- */

function tamasino_should_show($settings) {
    if (is_admin()) {
        return false;
    }
    $active = false;
    foreach ($settings['channels'] as $ch) {
        if (!empty($ch['enabled']) && trim((string) $ch['value']) !== '') {
            $active = true;
            break;
        }
    }
    if (!$active) {
        return false;
    }
    if (!empty($settings['hide_pages'])) {
        $ids = array_filter(array_map('intval', explode(',', (string) $settings['hide_pages'])));
        if (!empty($ids) && is_singular() && in_array(get_queried_object_id(), $ids, true)) {
            return false;
        }
    }
    return true;
}

function tamasino_is_off_hours($settings) {
    if (empty($settings['work_hours_on'])) {
        return false;
    }
    $now = current_time('H:i');
    $start = $settings['work_start'];
    $end = $settings['work_end'];
    if ($start <= $end) {
        return ($now < $start || $now >= $end);
    }
    return ($now < $start && $now >= $end);
}

add_action('wp_enqueue_scripts', function () {
    $settings = tamasino_settings();
    if (!tamasino_should_show($settings)) {
        return;
    }
    wp_enqueue_style('tamasino', plugin_dir_url(__FILE__) . 'assets/css/tamasino.css', array(), tamasino_asset_version('assets/css/tamasino.css'));
    $tamasino_font = 'assets/fonts/Vazirmatn-VariableFont_wght.ttf';
    if (file_exists(plugin_dir_path(__FILE__) . $tamasino_font)) {
        wp_add_inline_style('tamasino', "@font-face{font-family:'TamasinoFont';src:url('" . plugin_dir_url(__FILE__) . $tamasino_font . "') format('truetype');font-weight:100 900;font-display:swap}.tamasino-wrap,.tamasino-wrap *{font-family:'TamasinoFont',Tahoma,sans-serif}"); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotUsed -- Inline CSS for wp_add_inline_style.
    }
    wp_enqueue_script('tamasino', plugin_dir_url(__FILE__) . 'assets/js/tamasino.js', array(), tamasino_asset_version('assets/js/tamasino.js'), true);
    wp_localize_script('tamasino', 'TAMASINO', array(
        'ajaxUrl'       => admin_url('admin-ajax.php'),
        'nonce'         => wp_create_nonce('tamasino_click'),
        'greetingDelay' => intval($settings['greeting_delay']),
        'showGreeting'  => !empty($settings['show_greeting']),
    ));
});

function tamasino_icon_html($key) {
    $file = plugin_dir_path(__FILE__) . 'assets/icon/' . $key . '.svg';
    if (is_file($file)) {
        $url = plugin_dir_url(__FILE__) . 'assets/icon/' . $key . '.svg';
        return '<img class="tamasino-btn-img" src="' . esc_url($url) . '" alt="" loading="lazy">';
    }
    return tamasino_icon_svg($key);
}

function tamasino_icon_svg($key) {
    $paths = array(
        'whatsapp'  => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5s.8 1.9.8 2c.1.1.1.3 0 .5l-.4.6-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.3.4-.2.7-.1l2 .9c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/>',
        'telegram'  => '<path d="M21.9 4.6 18.8 19.3c-.2 1-.8 1.3-1.7.8l-4.7-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.7-9.6L19.3 6c.8-.7-.2-1.1-.8-.8L7.2 12.4 2.6 11c-1-.3-1-1 .2-1.5L20.9 3.6c.8-.3 1.6.2 1 1z"/>',
        'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.9.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.9.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8C2.4 4 4 2.4 7.2 2.3c1.2-.1 1.6-.1 4.8-.1zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zm5.2-9.6a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>',
        'phone'     => '<path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/>',
        'sms'       => '<path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"/>',
        'email'     => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>',
    );
    if (isset($paths[$key])) {
        return '<svg viewBox="0 0 24 24" width="26" height="26" fill="#fff" aria-hidden="true">' . $paths[$key] . '</svg>';
    }
    $letters = array(
        'bale'    => __('B', 'tamasino-floating-contact-chat-buttons'),
        'eitaa'   => __('E', 'tamasino-floating-contact-chat-buttons'),
        'rubika'  => __('R', 'tamasino-floating-contact-chat-buttons'),
        'soroush' => __('S', 'tamasino-floating-contact-chat-buttons'),
    );
    $letter = $letters[$key] ?? '•';
    return '<span class="tamasino-letter" aria-hidden="true">' . esc_html($letter) . '</span>';
}

add_action('wp_footer', function () {
    $settings = tamasino_settings();
    if (!tamasino_should_show($settings)) {
        return;
    }
    $messengers = tamasino_ordered_messengers($settings);
    $pos = $settings['position'];
    $is_top = strpos($pos, 'top') === 0;
    $side = (strpos($pos, 'left') !== false) ? 'left' : 'right';

    $classes = array(
        'tamasino-wrap',
        'tamasino-pos-' . $pos,
        'tamasino-shape-' . ($settings['button_shape'] ?? 'circle'),
        'tamasino-labels-' . ($settings['label_style'] ?? 'tooltip'),
    );
    if (!empty($settings['show_mobile'])) {
        $classes[] = 'tamasino-show-mobile';
    }
    if (!empty($settings['show_desktop'])) {
        $classes[] = 'tamasino-show-desktop';
    }
    $style = sprintf(
        '%s:%dpx;%s:%dpx;--tamasino-size:%dpx;--tamasino-gap:%dpx;',
        $side, intval($settings['offset_side']),
        $is_top ? 'top' : 'bottom', intval($settings['offset_edge']),
        intval($settings['button_size']),
        intval($settings['stack_gap'] ?? 10)
    );
    $off_hours = tamasino_is_off_hours($settings);
    ?>
    <div class="<?php echo esc_attr(implode(' ', $classes)); ?>" style="<?php echo esc_attr($style); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
        <?php if (!empty($settings['show_greeting'])) : ?>
            <div class="tamasino-greeting" id="tamasinoGreeting" hidden>
                <span class="tamasino-greeting-close" id="tamasinoGreetingClose" aria-label="<?php esc_attr_e('Close', 'tamasino-floating-contact-chat-buttons'); ?>">×</span>
                <strong><?php echo esc_html($settings['greeting_title']); ?></strong>
                <span><?php echo esc_html($settings['greeting_text']); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($off_hours) : ?>
            <div class="tamasino-offhours-pill"><?php echo esc_html($settings['off_hours_text']); ?></div>
        <?php endif; ?>

        <?php if (!empty($settings['show_label']) && $settings['label_text'] !== '') : ?>
            <div class="tamasino-stack-label"><?php echo esc_html($settings['label_text']); ?></div>
        <?php endif; ?>

        <div class="tamasino-stack">
            <?php
            $first = true;
            foreach ($messengers as $key => $m) :
                $ch = $settings['channels'][$key];
                if (empty($ch['enabled'])) {
                    continue;
                }
                $link = tamasino_build_link($key, $ch['value'], $settings);
                if ($link === '') {
                    continue;
                }
                $label = $ch['label'] !== '' ? $ch['label'] : $m['label'];
                $external = !in_array($key, array('phone', 'sms', 'email'), true);
                $anim = $first ? ' tamasino-anim-' . $settings['animation'] : '';
                $first = false;
                ?>
                <a class="tamasino-btn<?php echo esc_attr($anim); ?>" href="<?php echo esc_url($link); ?>"
                   data-channel="<?php echo esc_attr($key); ?>" aria-label="<?php echo esc_attr($label); ?>"
                   style="background:<?php echo esc_attr($m['color']); ?>"
                   <?php echo $external ? 'target="_blank" rel="noopener"' : ''; ?>>
                    <?php echo tamasino_icon_html($key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="tamasino-tip"><?php echo esc_html($label); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
});
