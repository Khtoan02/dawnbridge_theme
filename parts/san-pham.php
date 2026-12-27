<?php
/** Trang giới thiệu một sản phẩm. Nội dung: inc/san-pham.php */
defined('ABSPATH') || exit;
$slug = $args['slug'];
$sp = db_sp($slug);
$name = db_product_list()[$slug][0];
$img = fn($f, $alt = '', $cls = '', $eager = false) => db_sp_img("$slug/$f", $alt, $cls, $eager); // đường dẫn đã lọc trong hàm
[$c, $p, $n, $l] = $sp['mau'];
$b = fn($s) => wp_kses($s, ['b' => [], 'br' => [], 'small' => []]);
// Linh vật Deebe: [dáng trong cảnh đầu trang, ở ảnh lợi ích, ở hướng dẫn]
$dang = ['nura-fix' => ['dung', 'bay', 'ngoi'], 'nura-zen' => ['ngoi', 'dung', 'bay'], 'botani-9' => ['bay', 'ngoi', 'dung']][$slug];
$co = ['bay' => [560, 539], 'dung' => [460, 656], 'ngoi' => [420, 586]];
$deebe = fn($i, $alt = '') => sprintf('<span class="sp-deebe sp-deebe-%s"><img src="%s" alt="%s" width="%d" height="%d"%s></span>', $dang[$i], esc_url(db_asset("img/deebe-{$dang[$i]}.webp")), esc_attr($alt), $co[$dang[$i]][0], $co[$dang[$i]][1], $i ? ' loading="lazy"' : '');
// Hộp tự xoay: ảnh tĩnh là khung đầu của video. Safari dùng HEVC, trình duyệt khác dùng WebM, đều có nền trong suốt.
$hop = sprintf('<div class="sp-hop"><img src="%s" alt="Hộp %s" width="760" height="912" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" tabindex="-1" width="760" height="912" data-webm="%s" data-hevc="%s"></video></div>',
    esc_url(db_sp_url("$slug/hop-xoay.webp")), esc_attr($name), esc_url(db_sp_url("$slug/hop-xoay.webm")), esc_url(db_sp_url("$slug/hop-xoay.mov")));
get_header(); ?>
<div class="sp sp-<?php echo esc_attr($slug); ?>" style="--c:<?php echo esc_attr($c); ?>;--p:<?php echo esc_attr($p); ?>;--n:<?php echo esc_attr($n); ?>;--l:<?php echo esc_attr($l); ?>">

<section class="sp-hero">
  <div class="sp-canh3d"><div class="sp-san" style="--hx:<?php echo $sp['ht'][0]; ?>%;--hy:<?php echo $sp['ht'][1]; ?>%;--hw:<?php echo $sp['ht'][2]; ?>%">
    <img src="<?php echo esc_url(db_sp_url("$slug/canh-nen-rong.webp")); ?>" alt="" width="2880" height="1200" fetchpriority="high">
    <div class="sp-ht"><img src="<?php echo esc_url(db_sp_url("$slug/canh-ht.webp")); ?>" alt="" width="1300" height="1300"></div>
    <img src="<?php echo esc_url(db_sp_url("$slug/canh-hop.webp")); ?>" alt="Hộp <?php echo esc_attr($name); ?>" width="2880" height="1200" fetchpriority="high">
    <?php echo $deebe(0, 'Linh vật Deebe của DawnBridge'); ?>
  </div></div>
  <div class="wrap">
    <div class="sp-loi">
      <?php echo $img($sp['logo'] . '.svg', "Dawn Bridge $name", 'sp-logo', true); ?>
      <h1><?php echo $b($sp['slogan']); ?></h1>
      <ul class="sp-y"><?php foreach ($sp['y'] as $y) echo '<li>' . $img('icon-vo-hop.svg', '', '', true) . '<span>' . esc_html($y) . '</span></li>'; ?></ul>
      <p class="sp-quy"><span><strong>30</strong> gói mỗi hộp</span><span><strong><?php echo esc_html($sp['goi']); ?></strong> mỗi gói</span></p>
    </div>
  </div>
</section>

<section class="sp-kho section">
  <div class="wrap">
    <?php if (!empty($sp['goc_tu_do'])) : ?>
    <h2 class="sp-h2 center"><?php echo $b($sp['van_de'][0]); ?></h2>
    <div class="sp-gtd">
      <div class="sp-gtd-la hien"><?php echo $img('goc-tu-do.svg'); ?><div><h3>Gốc tự do là gì?</h3><p>Là các phân tử kém ổn định, sinh ra tự nhiên trong quá trình trao đổi chất và tăng cao khi cơ thể chịu căng thẳng, viêm nhiễm.</p></div></div>
      <figure class="hien"><?php echo $img('so-do_goc-tu-do-va-chat-chong-oxy-hoa.webp', 'Sơ đồ: gốc tự do tấn công làm tế bào khỏe mạnh thành tế bào tổn thương; chất chống oxy hóa trung hòa và bảo vệ tế bào'); ?></figure>
      <div class="sp-gtd-ah hien"><p><b>Ảnh hưởng:</b> Nhiều trẻ có xu hướng <strong>tích tụ gốc tự do cao hơn</strong>, dễ dẫn đến tình trạng stress oxy hóa (mất cân bằng giữa gốc tự do và chất chống oxy hóa), có thể ảnh hưởng đến:</p>
        <ul><li><?php echo $img('ton-thuong-te-bao.svg'); ?>Tổn thương tế bào và gây viêm kéo dài</li><li><?php echo $img('suy-giam-mien-dich.svg'); ?>Suy giảm đề kháng và hệ miễn dịch</li><li><?php echo $img('roi-loan-tieu-hoa-cam-xuc.svg'); ?>Rối loạn tiêu hóa, cảm xúc và hành vi</li></ul></div>
    </div>
    <?php elseif (is_array($sp['kho_khan'][0][2])) : ?>
    <h2 class="sp-h2"><?php echo $b($sp['van_de'][0]); ?></h2>
    <div class="sp-doi"><?php foreach ($sp['kho_khan'] as [$t, $f, $ds]) : ?>
      <article class="hien"><div class="sp-doi-hinh"><?php echo $img($f); ?></div><h3><?php echo esc_html($t); ?></h3><ul><?php foreach ($ds as $d) echo '<li>' . esc_html($d) . '</li>'; ?></ul></article>
    <?php endforeach; ?></div>
    <?php else : ?>
    <div class="sp-cuon">
      <div class="sp-cuon-dau"><h2 class="sp-h2"><?php echo $b($sp['van_de'][0]); ?></h2><p class="lead"><?php echo esc_html($sp['van_de'][1]); ?></p></div>
      <div class="sp-cuon-ds"><?php foreach ($sp['kho_khan'] as [$t, $f, $d]) : ?><article class="hien"><?php echo $img($f); ?><div><h3><?php echo esc_html($t); ?></h3><p><?php echo esc_html($d); ?></p></div></article><?php endforeach; ?></div>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="sp-li section">
  <div class="wrap">
    <div class="sp-li-anh"><div class="sp-khuon"><?php echo $img('anh-bia.webp'), $deebe(1); ?></div></div>
    <div><h2 class="sp-h2"><?php echo $b($sp['li_tieu_de']); ?></h2><?php if ($sp['li_mo']) printf('<p class="lead">%s</p>', esc_html($sp['li_mo'])); ?>
      <ul class="sp-li-ds"><?php foreach ($sp['li'] as [$t, $f, $d]) printf('<li class="hien">%s<div><h3>%s</h3><p>%s</p></div></li>', $img("loi-ich_$f.svg"), esc_html($t), esc_html($d)); ?></ul></div>
  </div>
</section>

<section class="sp-tp<?php echo isset($sp['qua']) ? ' sp-tp-qua' : ''; ?>">
  <div class="sp-tp-ghim">
    <div class="wrap">
      <div class="sp-tp-chu"><h2 class="sp-h2"><?php echo $b($sp['tp_tieu_de']); ?></h2><p><?php echo str_replace('L-Theanine', '<span class="sp-lien">L-Theanine</span>', esc_html($sp['tp'])); ?></p>
        <div class="sp-bang"><h3>Thông tin dinh dưỡng</h3><p>Khẩu phần: <?php echo esc_html($sp['goi']); ?> <span>|</span> Số khẩu phần mỗi hộp: 30</p>
      <table><thead><tr><td></td><th scope="col">Trong 100g</th><th scope="col">Mỗi khẩu phần (<?php echo esc_html($sp['goi']); ?>)</th></tr></thead><tbody><?php foreach ($sp['bang'] as [$t, $x, $y]) printf('<tr><th scope="row">%s</th><td>%s</td><td>%s</td></tr>', esc_html($t), $b($x), $b($y)); ?></tbody></table></div></div>
      <div class="sp-canh">
      <div class="sp-bt"><img src="<?php echo esc_url(db_sp_url($slug . '/bieu-tuong.' . ($slug === 'nura-fix' ? 'svg' : 'webp'))); ?>" alt="" width="900" height="900" loading="lazy"></div>
      <?php if (isset($sp['qua'])) : ?>
        <div class="sp-ly"><?php echo $hop; ?><?php echo $img('ly-nuoc-va-bot.webp', "Ly nước pha $name"); ?></div>
        <ul class="sp-vong"><?php $i = 0; $so = count($sp['qua']); foreach ($sp['qua'] as $f => $t) printf('<li style="--a:%.2fdeg;--i:%d">%s<span>%s</span></li>', 360 / $so * $i, $i++, $img("$f.webp"), $b($t)); ?></ul>
      <?php else : ?>
        <div class="sp-tp-hop"><?php echo $hop; ?></div>
        <ul class="sp-gel"><?php foreach ($sp['bong'] as [$f, $t, $phu]) printf('<li class="gel-%s">%s<span><b>%s</b>%s</span></li>', esc_attr($f), $img("bong_{$f}_khong-chu.webp"), $b($t), $phu ? '<small>' . $b($phu) . '</small>' : ''); ?></ul>
      <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="sp-khong section">
  <div class="wrap">
    <h2 class="sp-h2 center">Tiêu chuẩn <?php echo count($sp['khong']); ?> KHÔNG</h2>
    <ul class="hien k<?php echo count($sp['khong']); ?>"><?php foreach ($sp['khong'] as $f => $t) printf('<li>%s<span>%s</span></li>', $img("tieu-chuan_khong-$f"), esc_html($t)); ?></ul>
  </div>
</section>

<section class="sp-dung section">
  <div class="wrap">
    <div class="sp-dung-dau"><?php echo $deebe(2); ?><h2 class="sp-h2">Hướng dẫn sử dụng</h2></div>
    <ul class="sp-cach hien"><li><i>1–2</i><span>Dùng <b>1–2 gói/ngày</b></span></li><li><?php echo $img('cach-dung_sau-bua-an-30-phut.svg'); ?><span>Nên dùng <b>sau bữa ăn khoảng 30 phút</b></span></li><li><?php echo $img('cach-dung_pha-voi-nuoc.svg'); ?><span><?php echo $b($sp['pha']); ?></span></li><li><i>3–6</i><span>Nên dùng liên tục <b>từ 3 đến 6 tháng</b></span></li></ul>
    <div class="sp-ghi"><p><b>Bảo quản:</b> nơi khô ráo, thoáng mát, tránh độ ẩm và ánh nắng trực tiếp.</p><p><b>Lưu ý:</b> Sản phẩm không phải là thuốc, không có tác dụng thay thế thuốc chữa bệnh.</p></div>
  </div>
</section>

<section class="sp-hieu">
  <picture><source media="(max-width: 900px)" srcset="<?php echo esc_url(db_asset('sp/hai-be.webp')); ?>"><img src="<?php echo esc_url(db_asset('sp/hai-be-ngang.webp')); ?>" alt="Hai bé cười tươi bên cửa sổ xe, tay cầm chong chóng" width="2400" height="860" loading="lazy"></picture>
  <div class="wrap"><div class="sp-hieu-chu"><blockquote>“Dawn Bridge là một nền tảng <b>hỗ trợ và chăm sóc sức khỏe</b> dành riêng cho <b>trẻ có nhu cầu đặc biệt</b>”</blockquote>
    <p>Nhà sản xuất: <b>DAWN BRIDGE SDN BHD</b></p>
    <div class="sp-cn"><?php echo db_sp_img('gmp.webp', 'Chứng nhận GMP'), db_sp_img('mesti.webp', 'Chứng nhận MeSTI'), db_sp_img('malaysia.webp', 'Made in Malaysia'); ?></div></div></div>
</section>

<section class="sp-tl section"><div class="wrap"><h2 class="sp-h2">Tài liệu tham khảo</h2><ol><?php foreach ($sp['tai_lieu'] as $t) echo '<li>' . $b($t) . '</li>'; ?></ol></div></section>
</div>
<section class="section"><div class="wrap"><h2 style="margin-bottom:32px">Các sản phẩm khác</h2><?php db_products($slug); ?></div></section>
<?php get_footer();
