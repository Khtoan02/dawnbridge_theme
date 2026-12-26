<?php
/** Bài viết: nội dung bên trái, cột widget bên phải. Quảng cáo và mục lục do plugin chèn vào nội dung. */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) : the_post();
$muc = get_the_category()[0] ?? null; ?>
<nav class="wrap crumbs" aria-label="Đường dẫn"><a href="<?php echo esc_url(db_url()); ?>">Trang chủ</a><span>/</span><a href="<?php echo esc_url(db_url('tai-nguyen')); ?>">Tài nguyên</a></nav>
<div class="wrap bai">
<div class="bai-chinh">
<article class="article">
<?php if ($muc) printf('<p class="eyebrow"><a href="%s">%s</a></p>', esc_url(get_category_link($muc)), esc_html($muc->name)); ?>
<h1><?php the_title(); ?></h1>
<p class="meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j/n/Y')); ?></time></p>
<?php echo db_thumb('large', ['class' => 'thumb', 'loading' => 'eager']); // phpcs:ignore ?>
<div class="prose"><?php the_content(); wp_link_pages(); ?></div>
</article>
<aside class="luu-y" aria-labelledby="luu-y"><h2 id="luu-y">Lưu ý quan trọng từ DawnBridge</h2>
<p>Bài viết từ <strong>DawnBridge</strong> cung cấp thông tin không thay thế cho lời khuyên y tế. Chúng tôi khuyến khích bạn nói chuyện với các nhà cung cấp dịch vụ chăm sóc sức khỏe của bạn (bác sĩ, chuyên gia dinh dưỡng đã đăng ký, dược sĩ, v.v.) về mối quan tâm của bạn, các câu hỏi về hoặc việc sử dụng thực phẩm bổ sung và những gì có thể tốt nhất cho sức khỏe tổng thể của bạn.</p>
<p>Bất kỳ đề cập nào trong thông tin này về một sản phẩm hoặc dịch vụ cụ thể hoặc khuyến nghị từ một tổ chức hoặc hiệp hội nghề nghiệp đều không thể hiện sự chứng thực của <strong>DawnBridge</strong> về sản phẩm, dịch vụ hoặc lời khuyên chuyên môn đó.</p></aside>
<?php comments_template(); ?>
</div>
<aside class="cot-ben" aria-label="Cột bên"><?php db_sidebar(); ?></aside>
</div>
<?php endwhile;
get_footer();
