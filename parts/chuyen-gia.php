<?php defined('ABSPATH') || exit;
$cg = array_column(db_experts(), null, 'id'); ?>
<section class="section doi-ngu"><div class="wrap">
  <div class="head center"><p class="eyebrow">Đồng hành cùng DawnBridge</p><h2>Một nhịp cầu kết&nbsp;nối chuyên&nbsp;gia <span class="hl">trong từng chặng của hành trình</span></h2></div>
  <ul class="cg-hang">
  <?php foreach (['yee-kok-wah', 'eva-wong', 'leong-cin-dee', 'alvin-lim'] as $id) : if (!isset($cg[$id])) continue; $p = $cg[$id]; ?>
    <li><a href="<?php echo esc_url(db_url('chuyen-gia') . "#cg-$id"); ?>"><span class="cg-pic"><?php db_img("chuyen-gia/$id.webp", ''); ?><span><?php db_img('logo.webp', ''); ?></span></span><h3><?php echo esc_html($p['ten']); ?></h3><p><?php echo esc_html($p['linh_vuc']); ?></p></a></li>
  <?php endforeach; ?>
  </ul>
  <div class="actions"><a class="btn" href="<?php echo esc_url(db_url('chuyen-gia')); ?>">Xem tất cả chuyên gia<i aria-hidden="true"></i></a></div>
</div></section>
