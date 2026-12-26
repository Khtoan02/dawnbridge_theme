<?php
defined('ABSPATH') || exit;
if (post_password_required() || (!comments_open() && !get_comments_number())) return; ?>
<section id="comments" class="binh-luan">
<?php if (have_comments()) : ?>
<h2><?php printf('%s bình luận', esc_html(number_format_i18n(get_comments_number()))); ?></h2>
<ol><?php wp_list_comments(['style' => 'ol', 'avatar_size' => 44, 'short_ping' => true]); ?></ol>
<?php the_comments_pagination(['prev_text' => 'Trước', 'next_text' => 'Sau']);
endif;
comment_form(['title_reply_before' => '<h2 id="reply-title">', 'title_reply_after' => '</h2>', 'class_submit' => 'gui']); ?>
</section>
