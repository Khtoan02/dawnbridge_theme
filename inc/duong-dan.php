<?php
/**
 * Các trang cố định do theme tự hiển thị: có ngay khi bật theme, không cần tạo trang
 * và không ghi gì vào cơ sở dữ liệu. Nội dung nằm trong thư mục views/.
 */
defined('ABSPATH') || exit;

/** đường dẫn => [file trong views/, tiêu đề, mô tả] */
function db_routes(): array {
    static $r;
    if ($r) return $r;
    $r = [
        've-chung-toi' => ['ve-chung-toi', 'Về DawnBridge', 'Câu chuyện, tầm nhìn, sứ mệnh và giá trị cốt lõi của DawnBridge.'],
        'san-pham'     => ['san-pham', 'Sản phẩm', 'Các sản phẩm mang thương hiệu DawnBridge.'],
        'chuyen-gia'   => ['chuyen-gia', 'Chuyên gia', 'Những chuyên gia đồng hành cùng DawnBridge.'],
        'lien-he'      => ['lien-he', 'Liên hệ', 'Thông tin liên hệ DawnBridge Việt Nam.'],
    ];
    foreach (db_product_list() as $slug => [$name]) {
        $r[$slug] = ['san-pham-chi-tiet', $name, "$name: Website Online sẽ ra mắt sắp tới."];
        if ($sp = db_sp($slug)) {
            $r[$slug][1] = $name . ' | ' . wp_strip_all_tags(str_replace('<br>', ', ', $sp['slogan']));
            $r[$slug][2] = implode('. ', $sp['y']) . '.';
        }
    }
    return $r;
}

function db_path(): string {
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $base = trim((string) wp_parse_url(home_url(), PHP_URL_PATH), '/');
    return $base !== '' && str_starts_with("$path/", "$base/") ? trim(substr($path, strlen($base)), '/') : $path;
}

/** Trang của theme đang được mở, hoặc null. */
function db_view(): ?array {
    $path = get_query_var('db_view');
    return $path ? (db_routes()[$path] ?? null) : null;
}

add_filter('query_vars', fn($v) => [...$v, 'db_view']);

add_filter('request', function ($vars) {
    unset($vars['db_view']); // chỉ nhận từ đường dẫn, không nhận từ ?db_view=
    if (is_admin()) return $vars;
    $path = db_path();
    return isset(db_routes()[$path]) ? ['db_view' => $path] : $vars;
}, 99);

add_action('parse_query', function ($q) {
    if ($q->is_main_query() && $q->get('db_view')) $q->is_home = false;
});
add_filter('posts_pre_query', fn($posts, $q) => $q->is_main_query() && $q->get('db_view') ? [] : $posts, 10, 2);
add_filter('pre_handle_404', fn($done, $q) => $q->get('db_view') ? true : $done, 10, 2);
add_filter('redirect_canonical', fn($url) => db_view() ? false : $url);

add_filter('template_include', function ($tpl) {
    $v = db_view();
    return $v ? get_template_directory() . "/views/$v[0].php" : $tpl;
}, 99);

/**
 * Bài viết nằm ở /blog/ thay cho /category/blog/, chuyên mục con ở /blog/ten-chuyen-muc/.
 * Trả về tham số truy vấn, hoặc null khi đường dẫn không thuộc Blog.
 */
function db_blog_vars(string $path): ?array {
    if (!preg_match('#^blog(?:/(?!page/|feed(?:/|$))([a-z0-9-]+))?(?:/page/(\d+)|/(feed)(?:/(?:rss2|atom))?)?$#', $path, $m)) return null;
    $con = $m[1] ?? '';
    if ($con !== '') {
        $goc = get_category_by_slug('blog');
        $muc = get_category_by_slug($con);
        if (!$goc || !$muc || $muc->parent !== $goc->term_id) return null;
    }
    return array_filter(['category_name' => $con ?: 'blog', 'paged' => (int) ($m[2] ?? 0), 'feed' => $m[3] ?? '']);
}
add_filter('request', fn($vars) => is_admin() ? $vars : (db_blog_vars(db_path()) ?? $vars), 97);
add_filter('redirect_canonical', fn($url) => db_blog_vars(db_path()) ? false : $url);
add_filter('term_link', fn($url, $term, $tax) => $tax === 'category' ? preg_replace('#/category/blog(?=/|$)#', '/blog', $url, 1) : $url, 10, 3);
add_action('template_redirect', function () {
    if (!preg_match('#^category/(blog(?:/.*)?)$#', db_path(), $m)) return;
    $q = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    wp_safe_redirect(db_url($m[1]) . ($q !== '' ? "?$q" : ''), 301);
    exit;
}, 1);

// Cách viết khác của link sản phẩm (kể cả link cũ /san-pham/...) chuyển về link chính.
add_action('template_redirect', function () {
    if (db_path() === 'list-chuyen-gia') { // trang chuyên gia cũ
        wp_safe_redirect(db_url('chuyen-gia'), 301);
        exit;
    }
    $path = preg_replace('#^san-pham/#', '', db_path());
    $path = ['caremil' => 'care-mil', 'botani9' => 'botani-9'][$path] ?? $path;
    if ($path !== db_path() && isset(db_product_list()[$path])) {
        wp_safe_redirect(db_url($path), 301);
        exit;
    }
}, 1);

function db_title(): string {
    if (is_front_page()) return 'DawnBridge Việt Nam | Nâng đỡ cuộc sống, lan tỏa yêu thương';
    $v = db_view();
    return $v ? "$v[1] | DawnBridge Việt Nam" : '';
}
add_filter('pre_get_document_title', fn($t) => db_title() ?: $t, 99);

// Trang do theme hiển thị không có dữ liệu cho plugin SEO, nên theme tự in mô tả và địa chỉ chuẩn.
add_action('wp', function () {
    $v = db_view();
    if (!$v) return;
    remove_all_actions('rank_math/head');
    add_filter('wpseo_frontend_presenters', '__return_empty_array');
    // Plugin SEO giữ luôn việc in thẻ <title>, tắt nó là mất tiêu đề, nên theme tự in một thẻ duy nhất.
    add_action('wp_head', function () {
        remove_action('wp_head', '_wp_render_title_tag', 1);
        echo '<title>' . esc_html(db_title()) . "</title>\n";
    }, 0);
    add_action('wp_head', function () use ($v) {
        $url = db_url(get_query_var('db_view'));
        printf('<meta name="description" content="%1$s">' . "\n" . '<link rel="canonical" href="%2$s">' . "\n" .
            '<meta property="og:title" content="%3$s">' . "\n" . '<meta property="og:description" content="%1$s">' . "\n" .
            '<meta property="og:url" content="%2$s">' . "\n" . '<meta property="og:image" content="%4$s">' . "\n",
            esc_attr($v[2]), esc_url($url), esc_attr(db_title()), esc_url(db_asset('img/anh-me-con.webp')));
    }, 1);
});
