<?php
/** Danh sách bài viết: chuyên mục, tìm kiếm, lưu trữ. */
defined('ABSPATH') || exit;
get_header(); ?>
<section class="page-head"><div class="wrap"><p class="eyebrow">Tài nguyên cho gia đình</p>
<?php if (is_search()) : ?><h1>Kết quả cho “<?php echo esc_html(get_search_query(false)); ?>”</h1>
<?php elseif (is_archive() && !is_category('blog') && !get_query_var('db_demo')) : ?><h1><?php echo esc_html(wp_strip_all_tags(single_term_title('', false) ?: get_the_archive_title())); ?></h1>
<?php else : ?><h1>Hiểu con hơn <span class="hl">qua từng bài viết.</span></h1><?php endif; ?></div></section>
<section class="section"><div class="wrap">
<?php if (have_posts()) : ?>
<div class="posts"><?php while (have_posts()) { the_post(); db_post_card(); } ?></div>
<?php $links = paginate_links(['type' => 'array', 'prev_text' => 'Trang trước', 'next_text' => 'Trang sau', 'mid_size' => 1]);
if ($links) echo '<nav class="pager" aria-label="Phân trang">' . implode('', array_map('wp_kses_post', $links)) . '</nav>'; ?>
<?php else : ?><p class="lead">Chưa có bài viết nào ở đây.</p><?php endif; ?>
</div></section>
<?php get_footer();
