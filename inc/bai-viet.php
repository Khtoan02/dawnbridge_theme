<?php
/** Trang bài viết: cột bên phải (widget, quảng cáo) và khung lưu ý, giữ bố cục của website cũ. */
defined('ABSPATH') || exit;

// Giữ nguyên mã "sidebar-main" của website cũ để dùng lại đúng các widget đã cài (kể cả widget quảng cáo).
add_action('widgets_init', function () {
    register_sidebar(['id' => 'sidebar-main', 'name' => 'Cột bên bài viết', 'description' => 'Hiện bên phải trang bài viết. Kéo widget quảng cáo, giới thiệu, bài viết mới vào đây.',
        'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="widget-title">', 'after_title' => '</h2>']);
});

/**
 * Khi đổi theme, WordPress cất widget của theme cũ vào "Widget không dùng".
 * Chạy đúng một lần: đưa chúng về cột bên theo thứ tự cũ. Chỉ chuyển chỗ, không xoá hay sửa widget nào.
 */
add_action('wp_loaded', function () {
    if (get_option('db_cot_ben') || wp_installing() || wp_parse_url(home_url(), PHP_URL_HOST) === 'wordpress.local') return;
    update_option('db_cot_ben', '1');
    $all = get_option('sidebars_widgets', []);
    if (!is_array($all) || !empty($all['sidebar-main'])) return;
    $cu = get_option('theme_mods_flatsome', []);
    $ids = $cu['sidebars_widgets']['data']['sidebar-main'] ?? [];
    if (!$ids) $ids = ['billboard_widget-5', 'text-13', 'billboard_widget-6', 'recent-posts-9'];
    $ids = array_values(array_filter($ids, function ($id) {
        return preg_match('/^(.+)-(\d+)$/', (string) $id, $m) && isset(get_option("widget_$m[1]", [])[(int) $m[2]]);
    }));
    if (!$ids) return;
    foreach ($all as $k => $list) {
        if (is_array($list)) $all[$k] = array_values(array_diff($list, $ids));
    }
    $all['sidebar-main'] = $ids;
    wp_set_sidebars_widgets($all);
});

function db_sidebar(): void {
    $html = (string) apply_filters('db_sidebar', '');
    if ($html !== '') {
        echo $html; // phpcs:ignore -- chỉ dùng cho bài mẫu trên máy thử
    } elseif (!dynamic_sidebar('sidebar-main')) {
        echo '<section class="widget"><h2 class="widget-title">Bài viết mới</h2><ul>';
        foreach (db_latest(5) as $p) printf('<li><a href="%s">%s</a></li>', esc_url(get_permalink($p)), esc_html(get_the_title($p)));
        echo '</ul></section>';
    }
}

// Bình luận: cảm ơn, tên, email, nội dung; không cần ô website.
add_filter('comment_form_default_fields', function ($f) {
    unset($f['url']);
    return $f;
});

// Bài soạn có sẵn H1 trong nội dung: hạ xuống H2, vì tiêu đề bài đã là H1 duy nhất của trang.
add_filter('the_content', fn($html) => is_singular('post') ? preg_replace('#<(/?)h1(?=[\s>])#i', '<$1h2', $html) : $html, PHP_INT_MAX);
