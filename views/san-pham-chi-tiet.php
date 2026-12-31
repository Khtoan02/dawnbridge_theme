<?php
defined('ABSPATH') || exit;
$slug = basename(get_query_var('db_view'));
if (db_sp($slug)) { get_template_part('parts/san-pham', null, ['slug' => $slug]); return; } // Sản phẩm chưa có nội dung thì giữ trang chờ bên dưới
[$name, $color] = db_product_list()[$slug];
get_header(); ?>
<nav class="wrap crumbs" aria-label="Đường dẫn"><a href="<?php echo esc_url(db_url()); ?>">Trang chủ</a><span>/</span><a href="<?php echo esc_url(db_url('san-pham')); ?>">Sản phẩm</a><span>/</span><?php echo esc_html($name); ?></nav>
<section class="launch" style="--c:<?php echo esc_attr($color); ?>"><div class="wrap">
  <div><p class="eyebrow">Sản phẩm DawnBridge</p><h1><?php echo esc_html($name); ?></h1><h2>Website Online sẽ ra mắt sắp tới</h2></div>
  <div class="stage"><?php db_img("sp-$slug.webp", "Sản phẩm $name", 'pack', true); db_img('deebe-dung.webp', 'Linh vật Deebe của DawnBridge', 'deebe', true); ?></div>
</div></section>
<section class="wrap" style="padding-bottom:var(--section)"><h2 style="margin-bottom:32px">Các sản phẩm khác</h2><?php db_products($slug); ?></section>
<?php get_footer();
