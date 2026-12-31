<?php
/** DawnBridge: website thương hiệu. */
defined('ABSPATH') || exit;

require __DIR__ . '/inc/noi-dung.php';
require __DIR__ . '/inc/duong-dan.php';
require __DIR__ . '/inc/san-pham.php';
require __DIR__ . '/inc/tuy-bien.php';
require __DIR__ . '/inc/lien-he.php';
require __DIR__ . '/inc/bai-viet.php';

// Bài viết mẫu, chỉ chạy trên máy thử. Xoá thư mục demo/ khi không cần nữa.
if (wp_parse_url(home_url(), PHP_URL_HOST) === 'wordpress.local' && is_file(__DIR__ . '/demo/demo.php')) {
    require __DIR__ . '/demo/demo.php';
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_image_size('db-the', 800, 450, true);
});

add_action('wp_enqueue_scripts', function () {
    foreach (['fonts', 'main'] as $f) {
        wp_enqueue_style("db-$f", db_asset("$f.css"), [], null);
    }
    wp_enqueue_script('db-main', db_asset('main.js'), [], null, ['strategy' => 'defer', 'in_footer' => true]);
});

// LiteSpeed trên web thật thay ảnh bằng ô trống rồi mới tải sau, làm các lớp hình động hiện lệch nhịp: không áp dụng cho ảnh của theme.
add_filter('litespeed_media_lazy_img_excludes', fn($ds) => array_merge((array) $ds, [get_template() . '/assets/']));

// Website không bán hàng: không tải giao diện WooCommerce nếu plugin đang bật.
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

// Luôn dùng biểu tượng DawnBridge trên tab trình duyệt.
remove_action('wp_head', 'wp_site_icon', 99);
add_action('wp_head', function () {
    printf('<link rel="icon" href="%s">' . "\n", esc_url(db_asset('img/favicon.png')));
});

// Bài cũ soạn bằng Flatsome: bỏ mã bố cục còn sót, giữ lại nội dung bên trong.
add_filter('the_content', function ($html) {
    return preg_replace('#\[/?(?:(?:section|row|col)(?:_inner)*|gap|button|featured_box|ux_[a-z_]+)(?:\s[^\]]*)?\]#', '', $html);
}, 5);

// 12 bài mỗi lượt: chia hết cho lưới 3, 2 và 1 cột nên hàng nào cũng đủ.
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && !$q->is_feed() && ($q->is_home() || $q->is_archive() || $q->is_search())) $q->set('posts_per_page', 12);
});

add_filter('excerpt_length', fn() => 28);
add_filter('excerpt_more', fn() => '…');
