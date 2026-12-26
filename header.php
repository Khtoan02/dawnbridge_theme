<?php
defined('ABSPATH') || exit;
$db_path = db_path();
$db_li = function (string $path, string $label, bool $on = false) use ($db_path) {
    printf('<li><a href="%s"%s>%s</a></li>', esc_url(db_url($path)), $on || $db_path === $path ? ' aria-current="page"' : '', esc_html($label));
};
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#noi-dung">Tới nội dung chính</a>
<div class="topbar"><div class="wrap">
  <strong>Đồng hành cùng mỗi đứa trẻ, tiếp sức cho mỗi gia đình</strong>
  <nav aria-label="Kênh liên hệ"><?php db_social(''); ?><a href="<?php echo esc_url(db_tel()); ?>"><?php echo esc_html(db_info('hotline')); ?></a></nav>
</div></div>
<header class="site-head"><div class="wrap">
  <a class="logo" href="<?php echo esc_url(db_url()); ?>"><?php db_img('logo.webp', 'DawnBridge, về trang chủ', '', true); ?></a>
  <button class="burger" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
  <nav class="menu" id="menu" aria-label="Menu chính"><ul>
    <?php $db_li('', 'Trang chủ'); $db_li('ve-chung-toi', 'Về DawnBridge'); ?>
    <li><details<?php echo $db_path === 'san-pham' || isset(db_product_list()[$db_path]) ? ' class="on"' : ''; ?>><summary>Sản phẩm</summary><ul class="sub">
      <?php $db_li('san-pham', 'Tất cả sản phẩm');
      foreach (db_product_list() as $slug => [$name]) {
          $site = db_product_site($slug);
          if ($site) printf('<li><a href="%s">%s</a></li>', esc_url($site), esc_html($name));
          else $db_li($slug, $name);
      } ?>
    </ul></details></li>
    <?php $db_li('chuyen-gia', 'Chuyên gia'); $db_li('tai-nguyen', 'Tài nguyên', is_single() || is_category() || is_home()); $db_li('lien-he', 'Liên hệ'); ?>
  </ul></nav>
</div></header>
<main id="noi-dung">
