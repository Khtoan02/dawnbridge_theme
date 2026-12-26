<?php
/** Giao diện > Tuỳ biến: thông tin liên hệ và website từng sản phẩm. */
defined('ABSPATH') || exit;

/** khoá => [nhãn, giá trị mặc định, hàm lọc] */
function db_info_defaults(): array {
    return [
        'hotline'  => ['Điện thoại', '0869 858 268', 'sanitize_text_field'],
        'email'    => ['Email nhận lời nhắn', 'cskh.dawnbridge@gmail.com', 'sanitize_email'],
        'facebook' => ['Facebook', 'https://www.facebook.com/dawnbridgevn', 'esc_url_raw'],
        'tiktok'   => ['TikTok', 'https://www.tiktok.com/@dawnbridge.vn', 'esc_url_raw'],
        'youtube'  => ['YouTube', 'https://www.youtube.com/@DawnBridge', 'esc_url_raw'],
    ];
}

add_action('customize_register', function ($c) {
    $c->add_section('db_lien_he', ['title' => 'DawnBridge: Liên hệ', 'priority' => 20]);
    foreach (db_info_defaults() as $k => [$label, $default, $clean]) {
        $c->add_setting("db_$k", ['default' => $default, 'sanitize_callback' => $clean]);
        $c->add_control("db_$k", ['label' => $label, 'section' => 'db_lien_he']);
    }
    $c->add_section('db_web', ['title' => 'DawnBridge: Website sản phẩm', 'priority' => 21,
        'description' => 'Để trống: hiện "Website Online sẽ ra mắt sắp tới". Khi website sản phẩm chạy, dán địa chỉ vào đây, mọi liên kết sẽ tự trỏ sang.']);
    foreach (db_product_list() as $slug => [$name]) {
        $id = 'db_web_' . str_replace('-', '_', $slug);
        $c->add_setting($id, ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
        $c->add_control($id, ['label' => $name, 'section' => 'db_web', 'type' => 'url']);
    }
});
