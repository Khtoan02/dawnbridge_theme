<?php defined('ABSPATH') || exit; ?>
</main>
<footer class="foot"><div class="wrap">
  <div class="cols">
    <div><?php db_img('logo.webp', 'DawnBridge'); ?><p>DawnBridge là nền tảng kết nối dinh dưỡng, kiến thức và cộng đồng dành cho trẻ có nhu cầu đặc biệt và gia đình.</p></div>
    <nav aria-label="Khám phá"><h2>Khám phá</h2><ul>
      <?php foreach (['' => 'Trang chủ', 've-chung-toi' => 'Về DawnBridge', 'san-pham' => 'Sản phẩm', 'chuyen-gia' => 'Chuyên gia', 'tai-nguyen' => 'Tài nguyên', 'lien-he' => 'Liên hệ', 'chinh-sach-bao-mat' => 'Chính sách bảo mật'] as $p => $t) {
          printf('<li><a href="%s">%s</a></li>', esc_url(db_url($p)), esc_html($t));
      } ?></ul></nav>
    <nav aria-label="Sản phẩm"><h2>Sản phẩm</h2><ul>
      <?php foreach (db_product_list() as $s => [$n]) {
          printf('<li><a href="%s">%s</a></li>', esc_url(db_product_site($s) ?: db_url($s)), esc_html($n));
      } ?></ul></nav>
    <div><h2>Kết nối</h2><ul>
      <li><a href="<?php echo esc_url(db_tel()); ?>"><?php echo esc_html(db_info('hotline')); ?></a></li>
      <li><a href="mailto:<?php echo esc_attr(db_info('email')); ?>"><?php echo esc_html(db_info('email')); ?></a></li>
      <li><?php db_social(); ?></li></ul></div>
  </div>
  <div class="legal"><span>© <?php echo esc_html(wp_date('Y')); ?> DawnBridge Việt Nam</span><span>Sản phẩm không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.</span></div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
