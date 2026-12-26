<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) : the_post(); ?>
<nav class="wrap crumbs" aria-label="Đường dẫn"><a href="<?php echo esc_url(db_url()); ?>">Trang chủ</a><span>/</span><a href="<?php echo esc_url(db_url('tai-nguyen')); ?>">Tài nguyên</a></nav>
<article class="article"><h1><?php the_title(); ?></h1>
<p class="meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j/n/Y')); ?></time></p>
<?php echo db_thumb('large', ['class' => 'thumb', 'loading' => 'eager']); // phpcs:ignore ?>
<div class="prose"><?php the_content(); wp_link_pages(); ?></div></article>
<?php endwhile;
if (db_latest(1)) : ?>
<section class="wrap" style="padding-bottom:var(--section)"><h2 style="margin-bottom:32px">Bài viết khác</h2><?php db_posts(3); ?></section>
<?php endif;
get_footer();
