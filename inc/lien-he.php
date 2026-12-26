<?php
/** Nhận lời nhắn từ trang Liên hệ và gửi về email trong Tuỳ biến. */
defined('ABSPATH') || exit;

// Form công khai cho khách chưa đăng nhập nên không dùng nonce (sẽ hỏng khi trang được lưu đệm);
// chặn máy gửi rác bằng ô ẩn và giới hạn số lần gửi.
function db_handle_contact(): void {
    $back = function (string $kq) {
        wp_safe_redirect(add_query_arg('ket-qua', $kq, db_url('lien-he')) . '#lien-he');
        exit;
    };
    $in = fn(string $k, int $max) => mb_substr(sanitize_textarea_field(wp_unslash(is_string($_POST[$k] ?? null) ? $_POST[$k] : '')), 0, $max);

    if ($in('website', 50) !== '') $back('xong');
    $ten = sanitize_text_field($in('ten', 100));
    $sdt = sanitize_text_field($in('sdt', 20));
    $mail = sanitize_email($in('email', 100));
    $loi = $in('noi-dung', 3000);
    if ($ten === '' || $loi === '' || strlen(preg_replace('/\D/', '', $sdt)) < 8) $back('thieu');

    $key = 'db_lh_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
    $count = (int) get_transient($key);
    if ($count >= 5) $back('loi');
    set_transient($key, $count + 1, HOUR_IN_SECONDS);

    $ok = wp_mail(db_info('email'), "Lời nhắn từ website: $ten", "Họ tên: $ten\nĐiện thoại: $sdt\nEmail: $mail\n\n$loi", $mail ? ["Reply-To: $mail"] : []);
    $back($ok ? 'xong' : 'loi');
}
add_action('admin_post_nopriv_db_lien_he', 'db_handle_contact');
add_action('admin_post_db_lien_he', 'db_handle_contact');
