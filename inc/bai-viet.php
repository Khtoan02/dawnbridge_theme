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
    ob_start();
    dynamic_sidebar('sidebar-main');
    $html = (string) apply_filters('db_sidebar', ob_get_clean());
    if (trim($html) !== '') {
        echo db_giu_cho_quang_cao($html); // phpcs:ignore -- HTML do widget của WordPress in ra
    } else {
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

/**
 * Plugin Fixed Widget ghim từng widget theo chiều cao đo lúc ảnh chưa tải, làm quảng cáo đè lên widget khác và chân trang.
 * Theme đã giữ cả cột đứng yên bằng CSS nên không nạp script của plugin.
 */
$db_bo_ghim = fn() => wp_dequeue_script('q2w3_fixed_widget');
add_action('wp_enqueue_scripts', $db_bo_ghim, PHP_INT_MAX);
add_action('wp_footer', $db_bo_ghim, 19);

/** Chừa đúng chỗ cho ảnh quảng cáo khi ảnh chưa tải (lazy load), để nội dung không bị nhảy. */
function db_giu_cho_quang_cao(string $html): string {
    $html = db_video_quang_cao($html);
    return preg_replace_callback('#<img\b[^>]*\bfba-billboard-image\b[^>]*>#', function ($m) {
        if (str_contains($m[0], ' style=') || !preg_match('#\swidth="(\d+)"#', $m[0], $w) || !preg_match('#\sheight="(\d+)"#', $m[0], $h) || !(int) $w[1] || !(int) $h[1]) return $m[0];
        return '<img style="aspect-ratio:' . $w[1] . '/' . $h[1] . '"' . substr($m[0], 4);
    }, $html) ?? $html;
}
add_filter('the_content', 'db_giu_cho_quang_cao', PHP_INT_MAX);

/**
 * Quảng cáo loại "Video" (file MP4) của plugin Billboard Ads: hiện như banner động, tự chạy không tiếng, không có trình phát.
 * Chỉ đổi video nằm trong khung .fba-billboard; video trong nội dung bài viết không bị đụng tới.
 * Ảnh và link đã nhập ở tab "Ảnh" của chính quảng cáo đó được dùng làm ảnh bìa và link dự phòng.
 */
function db_video_quang_cao(string $html): string {
    if (!str_contains($html, 'fba-video-box')) return $html;
    $khung = '#(<div class="fba-billboard" id="fba-billboard-(\d+)"(?:(?!class="fba-billboard").)*?)<div class="fba-video-box[^"]*" style="padding-top:([\d.]+)%"><video controls><source src="([^"]+)"[^>]*>[^<]*</video></div>#s';
    return preg_replace_callback($khung, function ($m) {
        $id = (int) $m[2];
        $co_dinh = get_post_meta($id, '_billboard_video_size_preset', true) === 'custom';
        $bia = wp_get_attachment_image_src((int) get_post_meta($id, '_billboard_image', true), 'full');
        $ti_le = !$co_dinh && !empty($bia[1]) && !empty($bia[2]) ? "$bia[1]/$bia[2]" : '100/' . $m[3];
        $video = sprintf('<video class="db-qc-video" src="%s"%s aria-label="%s" style="aspect-ratio:%s" muted loop playsinline preload="%s" disablepictureinpicture disableremoteplayback%s></video>',
            esc_url($m[4]), $bia ? ' poster="' . esc_url($bia[0]) . '"' : '', esc_attr(get_the_title($id)), esc_attr($ti_le), $bia ? 'none' : 'metadata', $co_dinh ? ' data-co-dinh' : '');
        $link = get_post_meta($id, '_billboard_link', true);
        if ($link && !get_post_meta($id, '_billboard_video_link', true)) {
            $video = sprintf('<a href="%s" target="%s">%s</a>', esc_url($link), esc_attr(get_post_meta($id, '_billboard_link_target', true) ?: '_self'), $video);
        }
        return $m[1] . $video;
    }, $html) ?? $html;
}
