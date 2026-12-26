<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="page-head"><div class="wrap"><p class="eyebrow">Liên hệ</p><h1>Chúng tôi luôn sẵn lòng <span class="hl">lắng nghe ba mẹ.</span></h1></div></section>
<section class="section"><div class="wrap contact">
  <div><h2>DawnBridge Việt Nam</h2><dl>
    <dt>Điện thoại</dt><dd><a href="<?php echo esc_url(db_tel()); ?>"><?php echo esc_html(db_info('hotline')); ?></a></dd>
    <dt>Email</dt><dd><a href="mailto:<?php echo esc_attr(db_info('email')); ?>"><?php echo esc_html(db_info('email')); ?></a></dd>
    <dt>Mạng xã hội</dt><dd><?php db_social(', '); ?></dd></dl>
    <img src="<?php echo esc_url(db_asset('img/deebe-ngoi.webp')); ?>" alt="Linh vật Deebe của DawnBridge" width="420" height="586" loading="lazy"></div>
  <form id="lien-he" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="db_lien_he">
    <p class="bay" aria-hidden="true"><label>Để trống ô này<input name="website" tabindex="-1" autocomplete="off"></label></p>
    <?php $db_kq = sanitize_key($_GET['ket-qua'] ?? ''); ?><h2>Gửi lời nhắn</h2>
    <label>Họ và tên<input name="ten" maxlength="100" autocomplete="name" required></label>
    <label>Số điện thoại<input name="sdt" maxlength="20" type="tel" autocomplete="tel" required></label>
    <label>Email (không bắt buộc)<input name="email" type="email" autocomplete="email"></label>
    <label>Ba mẹ muốn chia sẻ điều gì?<textarea name="noi-dung" maxlength="3000" rows="5" required></textarea></label>
    <button class="btn" type="submit">Gửi lời nhắn<i aria-hidden="true"></i></button>
    <p class="form-msg" role="status"><?php
      if ($db_kq === 'xong') echo 'DawnBridge đã nhận được lời nhắn. Cảm ơn ba mẹ.';
      elseif ($db_kq === 'thieu') echo 'Ba mẹ điền giúp họ tên, số điện thoại và lời nhắn nhé.';
      elseif ($db_kq === 'loi') echo esc_html('Lời nhắn chưa gửi được. Ba mẹ gọi giúp ' . db_info('hotline') . ' nhé.');
    ?></p></form>
</div></section>
<?php get_footer();
