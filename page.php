<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) : the_post(); ?>
<section class="page-head"><div class="wrap"><h1><?php the_title(); ?></h1></div></section>
<div class="article prose"><?php the_content(); wp_link_pages(); ?></div>
<?php endwhile;
get_footer();
