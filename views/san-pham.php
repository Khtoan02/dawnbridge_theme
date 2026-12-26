<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="page-head"><div class="wrap"><p class="eyebrow">Sản phẩm DawnBridge</p><h1>Dinh dưỡng được tạo ra <span class="hl">từ sự thấu hiểu.</span></h1><p class="lead">Website Online của từng sản phẩm sẽ ra mắt sắp tới.</p></div></section>
<section class="section"><div class="wrap"><?php db_products('', true); ?></div></section>
<?php get_template_part('parts/cta'); ?>
<?php get_footer();
