<?php defined('ABSPATH') || exit; get_header();
$nhom = db_expert_groups();
$cg = db_experts(); ?>
<section class="page-head"><div class="wrap"><p class="eyebrow">Đồng hành cùng DawnBridge</p><h1>Một nhịp cầu kết&nbsp;nối chuyên&nbsp;gia <span class="hl">trong từng chặng của hành trình</span></h1></div></section>
<section class="section experts"><div class="wrap">
  <div class="filter" role="group" aria-label="Lọc theo lĩnh vực" hidden>
    <button type="button" data-nhom="" aria-pressed="true">Tất cả</button><?php foreach ($nhom as $k => $t) printf('<button type="button" data-nhom="%s" aria-pressed="false">%s</button>', esc_attr($k), esc_html($t)); ?>
  </div>
  <ul class="cg-list">
  <?php foreach ($cg as $p) : $id = "cg-$p[id]"; ?>
    <li data-nhom="<?php echo esc_attr(implode(' ', $p['nhom'])); ?>">
      <div class="cg-pic"><?php db_img("chuyen-gia/$p[id].webp", $p['ten']); ?><span><?php db_img('logo.webp', ''); ?></span></div>
      <p class="linh-vuc"><?php echo esc_html($p['linh_vuc']); ?></p>
      <h2><?php echo esc_html($p['ten']); ?></h2><p><?php echo esc_html($p['vai_tro']); ?></p>
      <button type="button" class="link" aria-haspopup="dialog" data-mo="<?php echo esc_attr($id); ?>" aria-label="Xem hồ sơ <?php echo esc_attr($p['ten']); ?>">Xem hồ sơ</button>
    </li>
  <?php endforeach; ?>
  </ul>
  <?php foreach ($cg as $p) : $id = "cg-$p[id]"; $bai = $p['bai'] ? get_page_by_path($p['bai'], OBJECT, 'post') : null; ?>
  <dialog class="cg-ho-so" id="<?php echo esc_attr($id); ?>" aria-labelledby="<?php echo esc_attr($id); ?>-ten">
    <form method="dialog"><button aria-label="Đóng hồ sơ">×</button></form>
    <div class="cg-pic"><?php db_img("chuyen-gia/$p[id].webp", ''); ?><span><?php db_img('logo.webp', ''); ?></span></div>
    <div><p class="eyebrow"><?php echo esc_html($p['linh_vuc']); ?></p><h2 id="<?php echo esc_attr($id); ?>-ten"><?php echo esc_html($p['ten']); ?></h2><p><?php echo esc_html($p['vai_tro']); ?></p>
      <?php foreach (['Vị trí', 'Chuyên môn', 'Học vấn và chứng chỉ', 'Hội nghề nghiệp', 'Hoạt động'] as $muc) {
          if (empty($p[$muc])) continue;
          printf('<h3>%s</h3><ul>', esc_html($muc));
          foreach ($p[$muc] as $dong) printf('<li>%s</li>', esc_html($dong));
          echo '</ul>';
      }
      if ($bai && $bai->post_status === 'publish') printf('<a class="link" href="%s">Đọc bài giới thiệu</a>', esc_url(get_permalink($bai))); ?>
    </div>
  </dialog>
  <?php endforeach; ?>
</div></section>
<?php get_template_part('parts/cta'); ?>
<?php get_footer();
