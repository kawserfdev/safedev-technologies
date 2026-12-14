<?php
/**
 * Plugin Name:       Surokkha SMS
 * Plugin URI:        https://surokkhait.com
 * Description:       WooCommerce অর্ডারের SMS নোটিফিকেশন (কাস্টমার ও এডমিন) এবং যেকোনো জায়গা থেকে SMS পাঠানো — Surokkha SMS Gateway দিয়ে।
 * Version:           1.0.0
 * Author:            Surokkha IT
 * Author URI:        https://surokkhait.com
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Text Domain:       surokkha-sms
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SUROKKHA_SMS_VERSION', '1.0.0');
define('SUROKKHA_SMS_DEFAULT_API', '{{SMS_API_URL}}');
define('SUROKKHA_SMS_OPTION', 'surokkha_sms');
define('SUROKKHA_SMS_LOG', 'surokkha_sms_log');

/** Order events: key => [label, default enabled, default text]. */
function surokkha_sms_events()
{
    return [
        'new_customer' => ['নতুন অর্ডার — কাস্টমারকে', true, 'প্রিয় {name}, আপনার অর্ডার #{order_id} ({total} টাকা) আমরা পেয়েছি। ধন্যবাদ - {site_name}'],
        'new_admin'    => ['নতুন অর্ডার — এডমিনকে', true, 'নতুন অর্ডার #{order_id}: {name}, {phone}, মোট {total} টাকা ({payment_method})।'],
        'processing'   => ['স্ট্যাটাস: Processing', false, 'প্রিয় {name}, আপনার অর্ডার #{order_id} প্রসেস করা হচ্ছে। - {site_name}'],
        'completed'    => ['স্ট্যাটাস: Completed', true, 'প্রিয় {name}, আপনার অর্ডার #{order_id} সম্পন্ন হয়েছে। আমাদের সাথে থাকার জন্য ধন্যবাদ। - {site_name}'],
        'on-hold'      => ['স্ট্যাটাস: On hold', false, 'প্রিয় {name}, আপনার অর্ডার #{order_id} পেমেন্ট যাচাইয়ের অপেক্ষায় আছে। - {site_name}'],
        'cancelled'    => ['স্ট্যাটাস: Cancelled', true, 'প্রিয় {name}, আপনার অর্ডার #{order_id} বাতিল করা হয়েছে। - {site_name}'],
        'refunded'     => ['স্ট্যাটাস: Refunded', false, 'প্রিয় {name}, আপনার অর্ডার #{order_id} এর টাকা ফেরত দেওয়া হয়েছে। - {site_name}'],
        'failed'       => ['স্ট্যাটাস: Failed', false, 'প্রিয় {name}, আপনার অর্ডার #{order_id} এর পেমেন্ট সফল হয়নি। - {site_name}'],
    ];
}

function surokkha_sms_settings()
{
    $defaults = ['api_key' => '', 'api_url' => SUROKKHA_SMS_DEFAULT_API, 'admin_numbers' => '', 'events' => []];
    foreach (surokkha_sms_events() as $key => $event) {
        $defaults['events'][$key] = ['on' => $event[1] ? 1 : 0, 'text' => $event[2]];
    }
    $saved = get_option(SUROKKHA_SMS_OPTION, []);
    $settings = array_merge($defaults, is_array($saved) ? $saved : []);
    $settings['events'] = array_replace_recursive($defaults['events'], $settings['events'] ?? []);

    return $settings;
}

/** 01XXXXXXXXX / +8801XXXXXXXXX / 8801XXXXXXXXX → 8801XXXXXXXXX, otherwise null. */
function surokkha_sms_normalize($number)
{
    $digits = preg_replace('/\D+/', '', (string) $number);
    if (strlen($digits) === 11 && strpos($digits, '01') === 0) {
        $digits = '88' . $digits;
    }

    return preg_match('/^8801[3-9]\d{8}$/', $digits) ? $digits : null;
}

/**
 * Public helper — use from any theme/plugin:
 *   surokkha_sms_send('017XXXXXXXX', 'Hello');
 *
 * @return array{success: bool, message: string, balance?: string}
 */
function surokkha_sms_send($number, $message, $context = 'manual')
{
    $settings = surokkha_sms_settings();
    $phone    = surokkha_sms_normalize($number);
    $message  = trim(wp_strip_all_tags((string) $message));

    if ($settings['api_key'] === '') {
        $result = ['success' => false, 'message' => 'API key সেট করা হয়নি'];
    } elseif (!$phone) {
        $result = ['success' => false, 'message' => 'নম্বর সঠিক নয়'];
    } elseif ($message === '') {
        $result = ['success' => false, 'message' => 'মেসেজ খালি'];
    } else {
        $response = wp_remote_post($settings['api_url'], [
            'timeout' => 20,
            'headers' => ['Accept' => 'application/json'],
            'body'    => [
                'api_key' => $settings['api_key'],
                'type'    => 'text',
                'number'  => $phone,
                'message' => $message,
            ],
        ]);

        if (is_wp_error($response)) {
            $result = ['success' => false, 'message' => $response->get_error_message()];
        } else {
            $data = json_decode(wp_remote_retrieve_body($response), true);
            $ok   = is_array($data) && ($data['status'] ?? '') === 'success';
            $result = [
                'success' => $ok,
                'message' => is_array($data) && !empty($data['message']) ? $data['message'] : 'HTTP ' . wp_remote_retrieve_response_code($response),
            ];
            if ($ok && isset($data['balance'])) {
                $result['balance'] = (string) $data['balance'];
                update_option('surokkha_sms_balance', $result['balance'], false);
            }
        }
    }

    surokkha_sms_log($phone ?: (string) $number, $message, $result, $context);

    return $result;
}

function surokkha_sms_log($number, $message, array $result, $context)
{
    $log = get_option(SUROKKHA_SMS_LOG, []);
    array_unshift($log, [
        'time'    => current_time('mysql'),
        'number'  => $number,
        'message' => mb_substr($message, 0, 300),
        'ok'      => $result['success'] ? 1 : 0,
        'result'  => mb_substr($result['message'], 0, 200),
        'context' => $context,
    ]);
    update_option(SUROKKHA_SMS_LOG, array_slice($log, 0, 200), false);
}

/* ------------------------------------------------------------------ */
/* WooCommerce                                                          */
/* ------------------------------------------------------------------ */

function surokkha_sms_render($text, $order)
{
    $name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());

    return strtr($text, [
        '{name}'           => $name ?: 'গ্রাহক',
        '{first_name}'     => $order->get_billing_first_name(),
        '{order_id}'       => $order->get_order_number(),
        '{total}'          => wp_strip_all_tags(html_entity_decode(number_format((float) $order->get_total(), 2))),
        '{status}'         => wc_get_order_status_name($order->get_status()),
        '{phone}'          => $order->get_billing_phone(),
        '{payment_method}' => $order->get_payment_method_title(),
        '{site_name}'      => wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
    ]);
}

function surokkha_sms_order_event($order, $event)
{
    $settings = surokkha_sms_settings();
    $config   = $settings['events'][$event] ?? null;
    if (!$order || !$config || empty($config['on']) || trim($config['text']) === '') {
        return;
    }

    $message = surokkha_sms_render($config['text'], $order);

    if ($event === 'new_admin') {
        foreach (preg_split('/[\s,]+/', $settings['admin_numbers'], -1, PREG_SPLIT_NO_EMPTY) as $number) {
            surokkha_sms_send($number, $message, 'order #' . $order->get_id() . ' admin');
        }
        return;
    }

    $phone = $order->get_billing_phone();
    if (!$phone) {
        return;
    }
    $res = surokkha_sms_send($phone, $message, 'order #' . $order->get_id() . ' ' . $event);
    $order->add_order_note('SMS (' . $event . ') → ' . $phone . ': ' . ($res['success'] ? 'পাঠানো হয়েছে' : 'ব্যর্থ — ' . $res['message']));
}

function surokkha_sms_new_order($order_id)
{
    $order = wc_get_order($order_id);
    if (!$order || $order->get_meta('_surokkha_sms_new_sent')) {
        return;
    }
    $order->update_meta_data('_surokkha_sms_new_sent', 1);
    $order->save();

    surokkha_sms_order_event($order, 'new_customer');
    surokkha_sms_order_event($order, 'new_admin');
}

add_action('woocommerce_checkout_order_processed', 'surokkha_sms_new_order', 20, 1);
add_action('woocommerce_store_api_checkout_order_processed', function ($order) {
    surokkha_sms_new_order($order->get_id());
}, 20, 1);

add_action('woocommerce_order_status_changed', function ($order_id, $from, $to, $order) {
    if (isset(surokkha_sms_events()[$to]) && strpos($to, 'new_') !== 0) {
        surokkha_sms_order_event($order, $to);
    }
}, 20, 4);

/* ------------------------------------------------------------------ */
/* Admin                                                               */
/* ------------------------------------------------------------------ */

add_action('admin_menu', function () {
    add_menu_page('Surokkha SMS', 'Surokkha SMS', 'manage_options', 'surokkha-sms', 'surokkha_sms_admin_page', 'dashicons-email-alt', 58);
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('admin.php?page=surokkha-sms')) . '">Settings</a>');
    return $links;
});

add_action('admin_post_surokkha_sms_save', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed');
    }
    check_admin_referer('surokkha_sms_save');

    $settings = surokkha_sms_settings();
    $settings['api_key']       = sanitize_text_field(wp_unslash($_POST['api_key'] ?? ''));
    $settings['api_url']       = esc_url_raw(wp_unslash($_POST['api_url'] ?? '')) ?: SUROKKHA_SMS_DEFAULT_API;
    $settings['admin_numbers'] = sanitize_text_field(wp_unslash($_POST['admin_numbers'] ?? ''));
    foreach (array_keys(surokkha_sms_events()) as $key) {
        $settings['events'][$key] = [
            'on'   => empty($_POST['events'][$key]['on']) ? 0 : 1,
            'text' => sanitize_textarea_field(wp_unslash($_POST['events'][$key]['text'] ?? '')),
        ];
    }
    update_option(SUROKKHA_SMS_OPTION, $settings);

    wp_safe_redirect(admin_url('admin.php?page=surokkha-sms&saved=1'));
    exit;
});

add_action('admin_post_surokkha_sms_test', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed');
    }
    check_admin_referer('surokkha_sms_test');

    $res = surokkha_sms_send(
        sanitize_text_field(wp_unslash($_POST['number'] ?? '')),
        sanitize_textarea_field(wp_unslash($_POST['message'] ?? '')),
        'test'
    );
    set_transient('surokkha_sms_notice_' . get_current_user_id(), $res, 60);

    wp_safe_redirect(admin_url('admin.php?page=surokkha-sms&tab=test'));
    exit;
});

function surokkha_sms_admin_page()
{
    $settings = surokkha_sms_settings();
    $tab      = sanitize_key($_GET['tab'] ?? 'settings');
    $balance  = get_option('surokkha_sms_balance');
    $notice   = get_transient('surokkha_sms_notice_' . get_current_user_id());
    delete_transient('surokkha_sms_notice_' . get_current_user_id());
    $base = admin_url('admin.php?page=surokkha-sms');
    ?>
    <div class="wrap">
        <h1>Surokkha SMS <?php if ($balance !== false) : ?><span style="font-size:14px;font-weight:600;background:#e7f7ed;color:#15803d;padding:4px 10px;border-radius:20px;margin-left:8px">ব্যালেন্স: ৳<?php echo esc_html($balance); ?></span><?php endif; ?></h1>

        <?php if (!empty($_GET['saved'])) : ?><div class="notice notice-success is-dismissible"><p>সেটিংস সেভ হয়েছে।</p></div><?php endif; ?>
        <?php if ($notice) : ?><div class="notice notice-<?php echo $notice['success'] ? 'success' : 'error'; ?> is-dismissible"><p><?php echo esc_html(($notice['success'] ? 'SMS পাঠানো হয়েছে। ' : 'ব্যর্থ: ') . $notice['message']); ?></p></div><?php endif; ?>

        <nav class="nav-tab-wrapper">
            <a href="<?php echo esc_url($base); ?>" class="nav-tab <?php echo $tab === 'settings' ? 'nav-tab-active' : ''; ?>">সেটিংস</a>
            <a href="<?php echo esc_url($base . '&tab=test'); ?>" class="nav-tab <?php echo $tab === 'test' ? 'nav-tab-active' : ''; ?>">টেস্ট SMS</a>
            <a href="<?php echo esc_url($base . '&tab=log'); ?>" class="nav-tab <?php echo $tab === 'log' ? 'nav-tab-active' : ''; ?>">লগ</a>
        </nav>

        <?php if ($tab === 'test') : ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="max-width:520px;margin-top:20px">
                <?php wp_nonce_field('surokkha_sms_test'); ?>
                <input type="hidden" name="action" value="surokkha_sms_test">
                <p><label>মোবাইল নম্বর<br><input type="text" name="number" class="regular-text" placeholder="017XXXXXXXX" required></label></p>
                <p><label>মেসেজ<br><textarea name="message" rows="4" class="large-text" required>Surokkha SMS test message</textarea></label></p>
                <?php submit_button('SMS পাঠান'); ?>
            </form>

        <?php elseif ($tab === 'log') : ?>
            <table class="widefat striped" style="margin-top:20px">
                <thead><tr><th>সময়</th><th>নম্বর</th><th>মেসেজ</th><th>ফলাফল</th><th>উৎস</th></tr></thead>
                <tbody>
                <?php $log = get_option(SUROKKHA_SMS_LOG, []); if (!$log) : ?>
                    <tr><td colspan="5">এখনো কোনো SMS পাঠানো হয়নি।</td></tr>
                <?php endif; foreach ($log as $row) : ?>
                    <tr>
                        <td><?php echo esc_html($row['time']); ?></td>
                        <td><?php echo esc_html($row['number']); ?></td>
                        <td><?php echo esc_html($row['message']); ?></td>
                        <td style="color:<?php echo $row['ok'] ? '#15803d' : '#b91c1c'; ?>"><?php echo esc_html($row['result']); ?></td>
                        <td><?php echo esc_html($row['context']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        <?php else : ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('surokkha_sms_save'); ?>
                <input type="hidden" name="action" value="surokkha_sms_save">
                <table class="form-table">
                    <tr><th>API Key</th><td><input type="text" name="api_key" class="regular-text" value="<?php echo esc_attr($settings['api_key']); ?>" autocomplete="off"><p class="description">Surokkha IT প্যানেল → SMS service → API documentation থেকে কপি করুন।</p></td></tr>
                    <tr><th>API URL</th><td><input type="url" name="api_url" class="regular-text" value="<?php echo esc_attr($settings['api_url']); ?>"><p class="description">সাধারণত বদলানোর দরকার নেই।</p></td></tr>
                    <tr><th>এডমিন নম্বর</th><td><input type="text" name="admin_numbers" class="regular-text" value="<?php echo esc_attr($settings['admin_numbers']); ?>" placeholder="017XXXXXXXX, 018XXXXXXXX"><p class="description">নতুন অর্ডারের SMS এই নম্বরগুলোতে যাবে (কমা দিয়ে একাধিক)।</p></td></tr>
                </table>

                <?php if (class_exists('WooCommerce')) : ?>
                    <h2>WooCommerce অর্ডার SMS</h2>
                    <p class="description">ব্যবহারযোগ্য ট্যাগ: <code>{name}</code> <code>{first_name}</code> <code>{order_id}</code> <code>{total}</code> <code>{status}</code> <code>{phone}</code> <code>{payment_method}</code> <code>{site_name}</code><br>
                    মেসেজে কোনো লিংক/ডোমেইন (যেমন example.com) বা অফার/বোনাস জাতীয় শব্দ দেবেন না — গেটওয়ে সেগুলো ব্লক করে।</p>
                    <table class="form-table">
                        <?php foreach (surokkha_sms_events() as $key => $event) : $cfg = $settings['events'][$key]; ?>
                            <tr>
                                <th><label><input type="checkbox" name="events[<?php echo esc_attr($key); ?>][on]" value="1" <?php checked(!empty($cfg['on'])); ?>> <?php echo esc_html($event[0]); ?></label></th>
                                <td><textarea name="events[<?php echo esc_attr($key); ?>][text]" rows="2" class="large-text"><?php echo esc_textarea($cfg['text']); ?></textarea></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else : ?>
                    <p class="description">WooCommerce চালু থাকলে এখানে অর্ডার SMS এর সেটিংস দেখাবে। অন্য প্লাগিন/থিম থেকে <code>surokkha_sms_send('017XXXXXXXX', 'message');</code> দিয়ে SMS পাঠাতে পারবেন।</p>
                <?php endif; ?>

                <?php submit_button('সেভ করুন'); ?>
            </form>
        <?php endif; ?>
    </div>
    <?php
}
