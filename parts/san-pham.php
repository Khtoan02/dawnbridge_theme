<?php
/** Trang giới thiệu một sản phẩm. Nội dung: inc/san-pham.php */
defined('ABSPATH') || exit;
$slug = $args['slug'];
$sp = db_sp($slug);
$name = db_product_list()[$slug][0];
$img = fn($f, $alt = '', $cls = '', $eager = false) => db_sp_img("$slug/$f", $alt, $cls, $eager); // đường dẫn đã lọc trong hàm
[$c, $p, $n, $l] = $sp['mau'];
$vo = $sp['vo'] ?? 'Hộp';
$b = fn($s) => wp_kses($s, ['b' => [], 'br' => [], 'small' => [], 'i' => [], 'sup' => []]);
// Linh vật Deebe: [dáng trong cảnh đầu trang, ở ảnh lợi ích, ở hướng dẫn]
$dang = ['care-mil' => ['dung', 'bay', 'ngoi'], 'nura-fix' => ['dung', 'bay', 'ngoi'], 'nura-zen' => ['ngoi', 'dung', 'bay'], 'botani-9' => ['bay', 'ngoi', 'dung']][$slug];
$co = ['bay' => [560, 539], 'dung' => [460, 656], 'ngoi' => [420, 586]];
$deebe = fn($i, $alt = '') => sprintf('<span class="sp-deebe sp-deebe-%s"><img data-no-lazy="1" src="%s" alt="%s" width="%d" height="%d"%s></span>', $dang[$i], esc_url(db_asset("img/deebe-{$dang[$i]}.webp")), esc_attr($alt), $co[$dang[$i]][0], $co[$dang[$i]][1], $i ? ' loading="lazy"' : '');
// Hộp tự xoay: ảnh tĩnh là khung đầu của video. Safari dùng HEVC, trình duyệt khác dùng WebM, đều có nền trong suốt.
$hop = sprintf('<div class="sp-hop"><img data-no-lazy="1" src="%s" alt="%s %s" width="760" height="912" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" tabindex="-1" width="760" height="912" data-webm="%s" data-hevc="%s"></video></div>',
    esc_url(db_sp_url("$slug/hop-xoay.webp")), esc_attr($vo), esc_attr($name), esc_url(db_sp_url("$slug/hop-xoay.webm")), esc_url(db_sp_url("$slug/hop-xoay.mov")));
get_header(); ?>
<div class="sp sp-<?php echo esc_attr($slug); ?>" style="--c:<?php echo esc_attr($c); ?>;--p:<?php echo esc_attr($p); ?>;--n:<?php echo esc_attr($n); ?>;--l:<?php echo esc_attr($l); ?>">

<section class="sp-hero">
  <div class="sp-canh3d"><div class="sp-san" style="--hx:<?php echo $sp['ht'][0]; ?>%;--hy:<?php echo $sp['ht'][1]; ?>%;--hw:<?php echo $sp['ht'][2]; ?>%">
    <img data-no-lazy="1" src="<?php echo esc_url(db_sp_url("$slug/canh-nen-rong.webp")); ?>" alt="" width="2880" height="1200" fetchpriority="high">
    <div class="sp-ht"><img data-no-lazy="1" src="<?php echo esc_url(db_sp_url("$slug/canh-ht.webp")); ?>" alt="" width="1300" height="1300"></div>
    <img data-no-lazy="1" src="<?php echo esc_url(db_sp_url("$slug/canh-hop.webp")); ?>" alt="<?php echo esc_attr("$vo $name"); ?>" width="2880" height="1200" fetchpriority="high">
    <?php echo $deebe(0, 'Linh vật Deebe của DawnBridge'); ?>
  </div></div>
  <div class="wrap">
    <div class="sp-loi">
      <?php echo $img($sp['logo'] . '.svg', "Dawn Bridge $name", 'sp-logo', true); ?>
      <?php if (isset($sp['mo_ta'])) printf('<p class="sp-mota">%s</p>', $b($sp['mo_ta'])); ?>
      <h1><?php // chữ slogan như bìa tờ rơi, tách lớp để dải màu chuyển động và có vệt sáng lướt qua
        printf('<span class="sp-slogan" style="--mat-mau:url(%s);--mat-than:url(%s);aspect-ratio:1100/%d">', esc_url(db_sp_url("$slug/slogan-xanh.webp")), esc_url(db_sp_url("$slug/slogan-than.webp")), ['care-mil' => 406, 'nura-fix' => 401, 'nura-zen' => 398, 'botani-9' => 385][$slug]);
        echo $img('slogan-nen.webp', wp_strip_all_tags(str_replace('<br>', ', ', $sp['slogan'])), '', true); ?><i class="mau"></i><i class="sang"></i><?php echo $img('slogan-chu.webp', '', 'chu', true), $img('sao-trai.webp', '', 'sao trai', true), $img('sao-phai.webp', '', 'sao phai', true); ?></span></h1>
      <ul class="sp-y"><?php $ghep = ['oxy hóa', 'tế bào', 'thần kinh', 'tập trung', 'vận động', 'ngôn ngữ', 'tương tác', 'chiết xuất', 'thực vật', 'trái cây', 'tự nhiên', 'gốc tự do', 'bảo vệ', 'tình trạng', 'căng thẳng', 'cảm giác', 'bình tĩnh', 'nuôi dưỡng', 'niêm mạc', 'toàn diện', 'hỗ trợ', 'ghi nhớ']; // từ ghép không ngắt đôi khi xuống dòng
        foreach ($sp['y'] as $y) echo '<li>' . $img('icon-vo-hop.svg', '', '', true) . '<span>' . str_replace($ghep, array_map(fn($t) => str_replace(' ', "\u{a0}", $t), $ghep), esc_html($y)) . '</span></li>'; ?></ul>
      <p class="sp-quy"><?php foreach ($sp['quy'] ?? [['30', 'gói mỗi hộp'], [$sp['goi'], 'mỗi gói']] as [$so, $chu]) printf('<span><strong>%s</strong> %s</span>', esc_html($so), esc_html($chu)); ?></p>
    </div>
  </div>
</section>

<section class="sp-kho section">
  <div class="wrap">
    <?php if (isset($sp['tieu_hoa'])) : [$t, $ds] = $sp['tieu_hoa']; ?>
    <div class="sp-th-dau"><h2 class="sp-h2"><?php echo $b($sp['van_de'][0]); ?></h2><p class="lead"><?php echo esc_html($sp['van_de'][1]); ?></p></div>
    <div class="sp-th">
      <div class="sp-th-kho hien"><div class="sp-th-hinh"><?php echo $img('dau-bung.svg'); ?></div><h3><?php echo esc_html($t); ?></h3><ul><?php foreach ($ds as $d) printf('<li>%s</li>', esc_html($d)); ?></ul></div>
      <?php [$t, $ds] = $sp['truc']; ?>
      <div class="sp-th-truc hien"><h3><?php echo esc_html($t); ?></h3><?php echo file_get_contents(get_template_directory() . "/assets/sp/$slug/truc-ruot-nao.svg"); // phpcs:ignore -- hình vẽ của theme, để chữ trong hình sắc nét ?></div>
    </div>
    <ul class="sp-th-ah hien"><?php foreach ($ds as [$f, $d]) printf('<li>%s<p>%s</p></li>', $img("anh-huong_$f.svg"), esc_html($d)); ?></ul>
    <div class="sp-ket hien"><?php foreach ([1, 2, 3, 4] as $i) echo $img('hat-trang.svg', '', "hat$i"); ?><h3><?php echo $b($sp['ket'][0]); ?></h3><p><?php echo esc_html($sp['ket'][1]); ?></p></div>
    <?php elseif (!empty($sp['goc_tu_do'])) : [$t, $doan] = $sp['goc_tu_do']; ?>
    <h2 class="sp-h2 center"><?php echo $b($sp['van_de'][0]); ?></h2>
    <div class="sp-gtd">
      <div class="sp-gtd-la hien"><span class="sp-ah-hinh"><?php echo $img('goc-tu-do.svg'); ?></span><h3><?php echo esc_html($t); ?></h3><div><?php foreach ($doan as $d) printf('<p>%s</p>', esc_html($d)); ?></div></div>
      <figure class="hien"><?php echo $img('so-do_goc-tu-do-va-chat-chong-oxy-hoa.webp', 'Cơ chế tác động: gốc tự do tấn công tế bào khỏe mạnh, gây stress oxy hóa; chất chống oxy hóa bù đắp electron, dập tắt gốc tự do, trung hòa và phục hồi tế bào'); ?></figure>
    </div>
    <?php [$t, $ds] = $sp['anh_huong']; ?>
    <h3 class="sp-ah-dau"><?php echo esc_html($t); ?></h3>
    <ul class="sp-ah hien"><?php foreach ($ds as [$t, $f, $d]) printf('<li><span class="sp-ah-hinh">%s</span><div><h4>%s</h4><p>%s</p></div></li>', $img($f), esc_html($t), esc_html($d)); ?></ul>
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
    <div class="sp-li-anh"><div class="sp-khuon"><?php echo $img('anh-bia.webp'), $deebe(1); ?></div>
      <?php if (isset($sp['lua_chon'])) : ?><div class="sp-chon"><h3><?php echo esc_html($sp['lua_chon'][0]); ?></h3><ul><?php foreach ($sp['lua_chon'][1] as $d) printf('<li>%s</li>', esc_html($d)); ?></ul></div><?php endif; ?></div>
    <div><h2 class="sp-h2"><?php echo $b($sp['li_tieu_de']); ?></h2><?php if ($sp['li_mo']) printf('<p class="lead">%s</p>', esc_html($sp['li_mo'])); ?>
      <ul class="sp-li-ds"><?php foreach ($sp['li'] as [$t, $f, $d]) printf('<li class="hien">%s<div><h3>%s</h3><p>%s</p></div></li>', $img("loi-ich_$f.svg"), $b($t), implode('</p><p>', array_map($b, (array) $d))); ?></ul></div>
  </div>
</section>

<section class="sp-tp<?php echo isset($sp['qua']) ? ' sp-tp-qua' : ''; ?>">
  <div class="sp-tp-ghim">
    <div class="wrap">
      <div class="sp-tp-chu"><h2 class="sp-h2"><?php echo $b($sp['tp_tieu_de']); ?></h2><?php $lien = fn($s) => preg_replace('/L-(Theanine|Glutamine|Lysine)/', '<span class="sp-lien">$0</span>', esc_html($s)); if (isset($sp['tp_mo'])) printf('<p class="sp-tp-mo">%s</p>', $lien($sp['tp_mo'])); ?><p><?php echo isset($sp['qua']) ? '<b>Thành phần:</b> ' : '', $lien($sp['tp']); ?></p>
        <?php if (isset($sp['bang'])) : ?><div class="sp-bang"><h3>Thông tin dinh dưỡng</h3><p>Khẩu phần: <?php echo esc_html($sp['goi']); ?> <span>|</span> Số khẩu phần mỗi hộp: 30</p>
      <table><thead><tr><td></td><th scope="col">Trong 100g</th><th scope="col">Mỗi khẩu phần (<?php echo esc_html($sp['goi']); ?>)</th></tr></thead><tbody><?php foreach ($sp['bang'] as [$t, $x, $y]) printf('<tr><th scope="row">%s</th><td>%s</td><td>%s</td></tr>', esc_html($t), $b($x), $b($y)); ?></tbody></table></div><?php endif; ?></div>
      <div class="sp-canh">
      <?php if ($slug === 'care-mil') : echo $img('sua-sau.webp', '', 'sp-sua'); else : ?><div class="sp-bt"><img src="<?php echo esc_url(db_sp_url($slug . '/bieu-tuong.' . ($slug === 'nura-fix' ? 'svg' : 'webp'))); ?>" alt="" width="900" height="900" loading="lazy"></div><?php endif; ?>
      <?php if (isset($sp['qua'])) : ?>
        <div class="sp-ly"><?php echo $hop; ?><?php echo $img('ly-nuoc-va-bot.webp', "Ly nước pha $name"); ?></div>
        <ul class="sp-vong"><?php $i = 0; $so = count($sp['qua']); foreach ($sp['qua'] as $f => $t) printf('<li style="--a:%.2fdeg;--i:%d">%s<span>%s</span></li>', 360 / $so * $i, $i++, $img("$f.webp"), $b($t)); ?></ul>
      <?php else : ?>
        <div class="sp-tp-hop"><?php echo $hop; ?></div>
        <ul class="sp-gel"><?php foreach ($sp['bong'] as $q) { [$f, $t, $phu] = $q; printf('<li class="gel-%s"%s>%s<span><b>%s</b>%s</span></li>', esc_attr($f), isset($q[3]) ? sprintf(' style="--x:%s%%;--y:%s%%;--w:%s%%;--co:%scqw"', ...array_slice($q, 3)) : '', $img("bong_{$f}_khong-chu.webp"), $b($t), $phu ? '<small>' . $b($phu) . '</small>' : ''); } ?></ul>
      <?php endif; ?>
      </div>
    </div>
    <?php if (isset($sp['fibregum'])) : ?>
    <div class="sp-fg hien"><?php echo $img('nhanh-acacia.webp', '', 'sp-fg-nhanh'); ?><b class="sp-fg-vang">Thành phần vàng<?php echo $img('hat-trang.svg', ''); ?></b><?php echo $img('fibregum.svg', 'Fibregum™', 'sp-fg-logo'); foreach ($sp['fibregum'] as $d) printf('<p>%s</p>', esc_html($d)); echo $img('hat-fibregum.webp', '', 'sp-fg-hat'), $img('hat-fibregum-nhat.webp', '', 'sp-fg-hat nho'); ?></div>
    <?php endif; ?>
    <?php if (isset($sp['dinh_duong'])) : // trình bày như bảng trên nhãn lon ?>
    <div class="sp-dd hien"><h3>Thông tin dinh dưỡng</h3><p lang="en">Serving Size: 3 scoops (36g)<br>Servings Per Container: 22</p>
      <table lang="en"><thead><tr><td></td><td></td><th scope="col">Per 100g Powder</th><th scope="col">Per Serving (36g)</th></tr></thead>
      <?php foreach ($sp['dinh_duong'] as $nhom => $ds) { echo '<tbody>'; if ($nhom) echo $nhom === '+' ? '<tr class="vach"><td colspan="4"></td></tr>' : '<tr class="nhom"><th scope="colgroup" colspan="4">' . esc_html($nhom) . '</th></tr>';
        foreach ($ds as $q) printf('<tr%s><th scope="row">%s</th><td>%s</td><td>%s</td><td>%s</td></tr>', isset($q[4]) ? ' class="con"' : '', esc_html($q[0]), esc_html($q[1]), $b($q[2]), $b($q[3])); echo '</tbody>'; } ?>
      </table><p class="sp-dd-ghi"><?php echo esc_html($sp['dinh_duong_ghi']); ?></p></div>
    <?php endif; ?>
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
    <div class="sp-dung-dau"><?php echo $deebe(2); ?><h2 class="sp-h2"><?php echo isset($sp['cach_pha']) ? 'Hướng dẫn pha' : 'Hướng dẫn sử dụng'; ?></h2></div>
    <?php if (isset($sp['cach_pha'])) : ?>
    <ol class="sp-cach sp-pha hien"><?php foreach ($sp['cach_pha'] as $i => $d) printf('<li>%s<span><b class="so">%d.</b> %s</span></li>', $img('pha-' . ($i + 1) . '.webp'), $i + 1, $b($d)); ?></ol>
    <div class="sp-kp hien"><div><h3>Khẩu phần gợi ý</h3>
      <table><thead><tr><th rowspan="2" scope="col">Độ tuổi</th><th colspan="2" scope="colgroup">Pha 1 khẩu phần</th><th rowspan="2" scope="col">Số khẩu phần mỗi ngày</th></tr><tr><th scope="col">CareMIL</th><th scope="col">Nước ấm</th></tr></thead><tbody><?php foreach ($sp['khau_phan'] as [$t, $x, $y, $z]) printf('<tr><th scope="row">%s</th><td>%s</td><td>%s</td><td><strong>%s</strong></td></tr>', esc_html($t), esc_html($x), esc_html($y), esc_html($z)); ?></tbody></table></div>
      <div class="sp-bq"><h3>Bảo quản</h3><p><?php echo $b($sp['bao_quan']); ?></p></div></div>
    <?php else : ?>
    <ul class="sp-cach hien"><li><i>1–2</i><span>Dùng <b>1–2 gói/ngày</b></span></li><li><?php echo $img('cach-dung_sau-bua-an-30-phut.svg'); ?><span>Nên dùng <b>sau bữa ăn khoảng 30 phút</b></span></li><li><?php echo $img('cach-dung_pha-voi-nuoc.svg'); ?><span><?php echo $b($sp['pha']); ?></span></li><li><i>3–6</i><span>Nên dùng liên tục <b>từ 3 đến 6 tháng</b></span></li></ul>
    <div class="sp-ghi"><p><b>Bảo quản:</b> nơi khô ráo, thoáng mát, tránh độ ẩm và ánh nắng trực tiếp.</p><p><b>Lưu ý:</b> Sản phẩm không phải là thuốc, không có tác dụng thay thế thuốc chữa bệnh.</p></div>
    <?php endif; ?>
  </div>
</section>

<section class="sp-hieu">
  <picture><source media="(max-width: 900px)" srcset="<?php echo esc_url(db_asset('sp/hai-be.webp')); ?>"><img src="<?php echo esc_url(db_asset('sp/hai-be-ngang.webp')); ?>" alt="Hai bé cười tươi bên cửa sổ xe, tay cầm chong chóng" width="3024" height="1084" loading="lazy"></picture>
  <div class="wrap"><div class="sp-hieu-chu"><blockquote>“Dawn Bridge là một nền tảng <b>hỗ trợ và chăm sóc sức khỏe</b> dành riêng cho <b>trẻ có nhu cầu đặc biệt</b>”</blockquote>
    <p class="sp-nsx"><?php echo $b($sp['nha_san_xuat'] ?? '<b>Nhà sản xuất: DAWN BRIDGE SDN BHD</b><br>No 13, Jalan Ekoperniagaan 2/3, Taman&nbsp;Ekoperniagaan, 81100 Johor&nbsp;Bahru, Johor, Malaysia'); ?></p>
    <div class="sp-cn"><?php foreach ($sp['chung_nhan'] ?? ['gmp.webp' => 'Chứng nhận GMP', 'mesti.webp' => 'Chứng nhận MeSTI', 'malaysia-chu-dam.webp' => 'Made in Malaysia'] as $f => $t) echo db_sp_img($f, $t); ?></div></div></div>
</section>

<section class="sp-tl section"><div class="wrap"><h2 class="sp-h2">Tài liệu tham khảo</h2><ol><?php foreach ($sp['tai_lieu'] as $t) echo '<li>' . $b($t) . '</li>'; ?></ol></div></section>
</div>
<section class="section"><div class="wrap"><h2 style="margin-bottom:32px">Các sản phẩm khác</h2><?php db_products($slug); ?></div></section>
<?php get_footer();
