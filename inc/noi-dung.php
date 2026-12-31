<?php
/** Dữ liệu và hàm hiển thị dùng chung. */
defined('ABSPATH') || exit;

/** Danh sách sản phẩm: đường dẫn => [tên, màu]. Đường dẫn khớp mã QR trên tờ rơi. Ảnh: assets/img/sp-{đường dẫn}.webp */
function db_product_list(): array {
    return [
        'care-mil' => ['CareMIL', '#1b8fd0'],
        'nura-zen' => ['Nura-Zen', '#009c8f'],
        'nura-fix' => ['Nura-Fix', '#ef7d00'],
        'botani-9' => ['Botani9', '#8fb915'],
    ];
}

/** Link file trong assets, kèm ngày sửa để đổi file là trình duyệt tải bản mới. */
function db_asset(string $path): string {
    return get_template_directory_uri() . "/assets/$path?v=" . (int) @filemtime(get_template_directory() . "/assets/$path");
}

function db_url(string $path = ''): string {
    if ($path === 'tai-nguyen') $path = 'blog';
    return home_url($path === '' ? '/' : "/$path/");
}

/** Website riêng của sản phẩm (nhập ở Tuỳ biến). Rỗng nghĩa là chưa ra mắt. */
function db_product_site(string $slug): string {
    return (string) get_theme_mod('db_web_' . str_replace('-', '_', $slug), '');
}

function db_info(string $key): string {
    return (string) get_theme_mod("db_$key", db_info_defaults()[$key][1] ?? '');
}

function db_tel(): string {
    return 'tel:' . preg_replace('/[^0-9+]/', '', db_info('hotline'));
}

function db_social(string $sep = ' &nbsp; '): void {
    $out = [];
    foreach (['facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $k => $name) {
        if (db_info($k)) $out[] = sprintf('<a href="%s">%s</a>', esc_url(db_info($k)), $name);
    }
    echo implode($sep, $out); // phpcs:ignore -- đã lọc ở trên
}

/** Ảnh trong assets/img kèm kích thước thật để trang không bị giật khi tải. */
function db_img(string $file, string $alt = '', string $class = '', bool $eager = false): void {
    $path = get_template_directory() . "/assets/img/$file";
    $size = getimagesize($path) ?: [0, 0];
    printf('<img src="%s" alt="%s" class="%s" width="%d" height="%d" %s>', esc_url(db_asset("img/$file")),
        esc_attr($alt), esc_attr($class), $size[0], $size[1], $eager ? 'fetchpriority="high"' : 'loading="lazy"');
}

/** Slogan của sản phẩm, giữ đúng chỗ xuống dòng, bọc trong thẻ $tag. */
function db_slogan(string $slug, string $tag): string {
    $dong = array_filter(explode('<br>', db_sp($slug)['slogan'] ?? ''));
    return $dong ? "<$tag>" . implode('<br>', array_map(fn($d) => esc_html(wp_strip_all_tags($d)), $dong)) . "</$tag>" : '';
}

function db_products(string $skip = '', bool $big = false): void {
    $list = array_diff_key(db_product_list(), [$skip => 1]);
    printf('<div class="prods%s" style="--d:%d">', $big ? ' big' : '', count($list));
    foreach ($list as $slug => [$name, $color]) {
        $site = db_product_site($slug);
        printf('<a class="prod" data-sp="%s" style="--c:%s" href="%s"><span class="pic">', esc_attr($slug), esc_attr($color), esc_url($site ?: db_url($slug)));
        db_img("sp-$slug.webp", '');
        printf('</span><h3>%s</h3>%s<span class="soon">%s</span></a>', esc_html($name), db_slogan($slug, 'p'), $site ? 'Xem website' : (db_sp($slug) ? 'Tìm hiểu thêm' : 'Sắp ra mắt'));
    }
    echo '</div>';
}

/** Bốn thẻ sản phẩm trong menu Sản phẩm: di chuột vào là hiện. */
function db_mega(string $path = ''): void {
    echo '<div class="mega-khung"><ul class="wrap">';
    foreach (db_product_list() as $slug => [$name, $color]) {
        printf('<li><a class="mega-the" data-sp="%s" style="--c:%s" href="%s"%s><span class="mega-anh">', esc_attr($slug), esc_attr($color), esc_url(db_product_site($slug) ?: db_url($slug)), $path === $slug ? ' aria-current="page"' : '');
        db_img("sp-$slug.webp");
        printf('</span><span class="mega-chu"><b>%s</b>%s</span></a></li>', esc_html($name), db_slogan($slug, 'small'));
    }
    echo '</ul></div>';
}

/** Một thẻ bài viết, dùng trong vòng lặp. */
function db_post_card(): void {
    printf('<a class="post" href="%s"><span class="post-pic">', esc_url(get_permalink()));
    $thumb = db_thumb('db-the');
    if ($thumb) {
        echo $thumb; // phpcs:ignore -- HTML ảnh do WordPress tạo
    } else {
        echo '<span class="khong-anh">';
        db_img('deebe-ngoi.webp');
        echo '</span>';
    }
    echo '<span class="post-logo">';
    db_img('logo.webp', '');
    echo '</span></span>';
    printf('<div><time datetime="%s">%s</time><h3>%s</h3></div></a>', esc_attr(get_the_date('c')), esc_html(get_the_date('j/n/Y')), wp_kses_post(get_the_title()));
}

function db_thumb(string $size, array $attr = []): string {
    return (string) apply_filters('db_thumb', get_the_post_thumbnail(null, $size, $attr + ['alt' => '']), $attr);
}

/** Bài mới nhất trong chuyên mục Blog. Trả về false khi chưa có bài nào. */
function db_latest(int $n): array {
    $posts = get_posts(['category_name' => 'blog', 'numberposts' => $n, 'post__not_in' => is_single() ? [get_the_ID()] : []]);
    return apply_filters('db_latest', $posts, $n);
}

function db_posts(int $n): void {
    global $post;
    echo '<div class="posts">';
    foreach (db_latest($n) as $post) {
        setup_postdata($post);
        db_post_card();
    }
    wp_reset_postdata();
    echo '</div>';
}

/** Chuyên gia: sửa, thêm, bớt trong inc/chuyen-gia.json; ảnh ở assets/img/chuyen-gia/. */
function db_experts(): array {
    return (array) json_decode((string) file_get_contents(__DIR__ . '/chuyen-gia.json'), true);
}

function db_expert_groups(): array {
    return ['y-khoa' => 'Y khoa', 'giao-duc' => 'Giáo dục và tâm lý', 'tri-lieu' => 'Trị liệu', 'dinh-duong' => 'Dinh dưỡng'];
}
