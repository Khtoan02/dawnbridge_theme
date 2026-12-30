<?php
/**
 * Nội dung trang sản phẩm, lấy nguyên văn từ tờ rơi đã chốt ngày 30/12/2026 (Nura-Fix 23, Nura-Zen 73, Botani9 48).
 * Không tự thêm công dụng hay số liệu. Tờ rơi đổi chữ thì sửa ở đây.
 */
defined('ABSPATH') || exit;

function db_sp(string $slug): array {
    $khong = ['gluten' => 'Không gluten', 'lactose' => 'Không lactose', 'dau-nanh' => 'Không đậu nành', 'chua-sua' => 'Không chứa sữa', 'chat-tao-mau' => 'Không chất tạo màu', 'huong-lieu' => 'Không hương liệu', 'chat-bao-quan' => 'Không chất bảo quản', 'them-duong' => 'Không thêm đường'];
    $ds = [
        'nura-fix' => [
            'mau' => ['#eb9036', '#e27c16', '#fef3e6', '#f8d9b5'], 'logo' => 'logo-nura-fix', 'ht' => [71.4, 31.52, 40.49], // vị trí hoạ tiết 3D trong cảnh: tâm x, tâm y, bề rộng (%)
            'slogan' => 'Con <b>TẬP TRUNG</b> hơn<br><b>HỌC HỎI</b> nhanh hơn',
            'y' => ['Bổ sung vi chất cho sự tỉnh táo và học hỏi', 'Hỗ trợ tăng sự tập trung và ghi nhớ', 'Góp phần thúc đẩy vận động, ngôn ngữ và tương tác'],
            'goi' => '3g',
            'van_de' => ['Tại sao <b>cân bằng chất dẫn truyền thần kinh</b> lại quan trọng với trẻ có nhu cầu đặc biệt?',
                'Theo các nghiên cứu lâm sàng, trẻ có nhu cầu đặc biệt thường gặp tình trạng mất cân bằng các chất dẫn truyền thần kinh, làm giảm khả năng kết nối giữa các tế bào não và dẫn đến:'],
            'kho_khan' => [
                ['Khó khăn trong tập trung', 'kho-khan-trong-tap-trung.svg', 'Trẻ dễ xao nhãng, khó duy trì sự chú ý, ghi nhớ và thực hiện trọn vẹn các yêu cầu.'],
                ['Khó khăn trong học tập', 'kho-khan-trong-hoc-tap.svg', 'Gặp trở ngại khi tiếp thu kiến thức mới, xử lý thông tin và hoàn thành nhiệm vụ hằng ngày.'],
                ['Hạn chế trong giao tiếp', 'han-che-trong-giao-tiep.svg', 'Chậm phát triển ngôn ngữ, ít giao tiếp mắt, cử chỉ và khó tương tác với người xung quanh.'],
                ['Hạn chế kỹ năng vận động', 'han-che-ky-nang-van-dong.svg', 'Khó phối hợp linh hoạt giữa vận động tinh, vận động thô và xử lý các tín hiệu giác quan.'],
            ],
            'tp_tieu_de' => 'Thành phần', 'tp' => 'Gạo nảy mầm (giàu GABA tự nhiên), Isomalt, L-Theanine và Vitamin D3.',
            'bong' => [['vitamin-d3', 'Vitamin<br>D3', ''], ['l-theanine', 'L-Theanine', ''], ['gao-nay-mam', 'Gạo<br>nảy mầm', '(giàu GABA<br>tự nhiên)']],
            'li_tieu_de' => 'Lợi ích của việc <b>cân bằng dẫn truyền thần kinh</b>',
            'li_mo' => 'Khi các chất dẫn truyền thần kinh được cân bằng, kết nối giữa các tế bào não trở nên ổn định hơn, góp phần:',
            'li' => [
                ['Tập trung và chú ý', 'tap-trung-va-chu-y', 'Giúp trẻ tăng khả năng chú ý, ghi nhớ và hoàn thành tốt các yêu cầu.'],
                ['Tỉnh táo và học tập', 'tinh-tao-va-hoc-tap', 'Duy trì sự tỉnh táo, giúp tiếp thu kiến thức và xử lý thông tin tốt hơn.'],
                ['Ngôn ngữ và giao tiếp', 'ngon-ngu-va-giao-tiep', 'Thúc đẩy sự trôi chảy ngôn ngữ, tăng giao tiếp mắt, cử chỉ và tương tác.'],
                ['Vận động và giác quan', 'van-dong-va-giac-quan', 'Hỗ trợ phối hợp vận động linh hoạt, thăng bằng và xử lý tín hiệu giác quan.'],
                ['Thư giãn và bình tĩnh', 'thu-gian-va-binh-tinh', 'Góp phần làm dịu cảm giác căng thẳng, lo âu để trẻ giữ tâm trạng thoải mái.'],
            ],
            'khong' => $khong,
            'bang' => [['Năng lượng', '343 kcal<br>1441 kJ', '10 kcal<br>43 kJ'], ['Chất béo', '1,2 g', '0,04 g'], ['Carbohydrate', '58,4 g', '1,8 g'], ['Đường tổng số', '4,1 g', '0,1 g'], ['Chất đạm', '24,7 g', '0,7 g'], ['Natri', '12,2 mg', '0,4 mg'], ['Vitamin D3', '33.333 IU', '1.000 IU']],
            'pha' => 'Hòa tan 1 gói với <b>50ml nước ấm 50–60°C</b>, dùng ngay sau khi pha',
            'tai_lieu' => [
                'Lyon et al. (2011). The effects of L-theanine (Suntheanine®) on objective sleep quality in boys with attention deficit hyperactivity disorder (ADHD): A randomized, double-blind, placebo-controlled clinical trial. <i>Alternative Medicine Review, 16</i> (4), 348–354.',
                'Gan et al. (2019). The effect of vitamin D supplementation on attention-deficit/hyperactivity disorder: A systematic review and meta-analysis of randomized controlled trials. <i>Journal of Child and Adolescent Psychopharmacology, 29</i> (9), 670–687.',
                'Williams et al. (2020). The effects of green tea amino acid L-theanine consumption on the ability to manage stress and anxiety levels: A systematic review. <i>Plant Foods for Human Nutrition, 75</i> (1), 12–23.',
                'Beaulieu et al. (2023). Health-promoting germinated rice and value-added foods: A comprehensive and systematic review of germination effects on brown rice. <i>Critical Reviews in Food Science and Nutrition, 63</i> (33), 11570–11603.',
                'Zhang et al. (2023). Effects of vitamin D supplementation on children with autism spectrum disorder: A systematic review and meta-analysis. <i>Clinical Psychopharmacology and Neuroscience, 21</i> (2), 240–251.',
                'Bulman et al. (2025). The effects of L-theanine consumption on sleep outcomes: A systematic review and meta-analysis. <i>Sleep Medicine Reviews, 81</i>, 102076.',
            ],
        ],
        'nura-zen' => [
            'mau' => ['#12af97', '#0b7c79', '#e1f3f2', '#c4e6e3'], 'logo' => 'logo-nura-zen', 'ht' => [75.31, 28.92, 38.05], // vị trí hoạ tiết 3D trong cảnh: tâm x, tâm y, bề rộng (%)
            'slogan' => 'Con <b>NGỦ NGON</b> hơn<br><b>HỢP TÁC</b> nhiều hơn',
            'y' => ['Bổ sung vi chất cho giấc ngủ ngon', 'Giúp thư giãn, hỗ trợ giảm cảm giác căng thẳng', 'Góp phần duy trì sự bình tĩnh và tập trung'],
            'goi' => '3g',
            'van_de' => ['<b>Những khó khăn thường gặp</b> ở trẻ có nhu cầu đặc biệt', ''],
            'kho_khan' => [
                ['Khó khăn về giấc ngủ', 'kho-khan-ve-giac-ngu.webp', ['Khó đi vào giấc ngủ, ngủ chập chờn hoặc hay thức giấc giữa đêm.', 'Ngủ không sâu giấc khiến con mệt mỏi, giảm khả năng tập trung và ghi nhớ.', 'Thiếu ngủ kéo dài làm giảm sự bình tĩnh, ảnh hưởng đến tương tác và khả năng hợp tác của con.']],
                ['Khi cảm xúc bị quá tải', 'cam-xuc-qua-tai.webp', ['Khó giữ bình tĩnh, dễ căng thẳng, cáu gắt hoặc bùng nổ cảm xúc.', 'Căng thẳng kéo dài ảnh hưởng trực tiếp đến chất lượng giấc ngủ và sinh hoạt hằng ngày.', 'Khiến con khó lắng nghe và khó hợp tác trong học tập, vui chơi và hòa nhập.']],
            ],
            'tp_tieu_de' => 'Thành phần', 'tp' => 'Gạo nảy mầm (giàu GABA tự nhiên), Vitamin B6 và khoáng chất (Magie, Kẽm).',
            'bong' => [['vitamin-b6', 'Vitamin<br>B6', ''], ['magie', 'Magie', ''], ['gao-nay-mam', 'Gạo<br>nảy mầm', '(giàu GABA<br>tự nhiên)'], ['kem', 'Kẽm', '']],
            'li_tieu_de' => 'Lợi ích của việc <b>bổ sung vi chất thư giãn thần kinh</b>', 'li_mo' => '',
            'li' => [
                ['Giấc ngủ ngon, sâu giấc', 'giac-ngu-ngon', 'Tăng cường chất lượng giấc ngủ, giảm khó ngủ, thức giấc giữa đêm.'],
                ['Xoa dịu căng thẳng', 'xoa-diu-cang-thang', 'Giải tỏa căng thẳng thần kinh, xoa dịu cảm giác lo âu, bồn chồn.'],
                ['Thư giãn và bình tĩnh', 'thu-gian-va-binh-tinh', 'Thúc đẩy trạng thái thư giãn tự nhiên, giúp trẻ dễ giữ bình tĩnh hơn.'],
                ['Giảm bùng nổ cảm xúc', 'giam-bung-no-cam-xuc', 'Hỗ trợ hạn chế tần suất xuất hiện các cơn cáu gắt và bùng nổ cảm xúc.'],
                ['Cảm xúc và hành vi', 'cam-xuc-va-hanh-vi', 'Góp phần nuôi dưỡng cảm xúc tích cực và kiểm soát hành vi tốt hơn.'],
                ['Tập trung và tương tác', 'tap-trung-va-tuong-tac', 'Hỗ trợ giảm bốc đồng, tăng khả năng tập trung và hỗ trợ tương tác xã hội.'],
            ],
            'khong' => $khong,
            'bang' => [['Năng lượng', '338 kcal<br>1420 kJ', '10 kcal<br>43 kJ'], ['Chất béo', '2,0 g', '0,1 g'], ['Carbohydrate', '62,7 g', '1,9 g'], ['Đường tổng số', '5,8 g', '0,2 g'], ['Chất đạm', '17,3 g', '0,5 g'], ['Natri', '4,7 mg', '0,1 mg'], ['Magie', '1666,7 mg', '50 mg'], ['Kẽm', '166,7 mg', '5 mg'], ['Vitamin B6', '333,3 mg', '10 mg']],
            'pha' => 'Hòa tan 1 gói với <b>50ml nước ấm 50–60°C</b>, dùng ngay sau khi pha',
            'tai_lieu' => [
                'Byun et al. (2018). Safety and efficacy of gamma-aminobutyric acid from fermented rice germ in patients with insomnia symptoms. <i>Journal of Clinical Neurology, 14</i> (3), 291–295.',
                'Effatpanah et al. (2019). Magnesium status and attention deficit hyperactivity disorder (ADHD): A meta-analysis. <i>Psychiatry Research, 274</i>, 228–234.',
                'Hepsomali et al. (2020). Effects of oral gamma-aminobutyric acid (GABA) administration on stress and sleep in humans: A systematic review. <i>Frontiers in Neuroscience, 14</i>, 923.',
                'Khan et al. (2021). Vitamin B6 and magnesium on neurobehavioral status of autism spectrum disorder. <i>Bangladesh Journal of Medicine, 32</i> (1), 12–18.',
                'Talebi et al. (2022). The effect of zinc supplementation in children with attention deficit hyperactivity disorder: A systematic review and dose-response meta-analysis of randomized clinical trials. <i>Critical Reviews in Food Science and Nutrition, 62</i> (32), 9093–9102.',
                'Lopresti et al. (2026). Magnesium supplementation for sleep in adults: A systematic review of randomized controlled trials. <i>Journal of Dietary Supplements, 23</i> (5), 553–581.',
            ],
        ],
        'botani-9' => [
            'mau' => ['#a0c452', '#86b034', '#f1f8e0', '#d9e8b8'], 'logo' => 'logo-botani9', 'ht' => [75.18, 38.31, 46.54], // vị trí hoạ tiết 3D trong cảnh: tâm x, tâm y, bề rộng (%)
            'slogan' => '<b>BẢO VỆ</b> từ tế bào<br><b>VỮNG VÀNG</b> cho trí não',
            'y' => ['Bổ sung chất chống oxy hóa từ 9 chiết xuất thực vật và 4 loại trái cây tự nhiên', 'Hỗ trợ giảm gốc tự do, bảo vệ tế bào trước căng thẳng oxy hóa', 'Góp phần làm dịu tình trạng viêm và bảo vệ tế bào thần kinh'],
            'goi' => '5g',
            'van_de' => ['Vì sao con cần được <b>“bảo vệ từ bên trong”</b>?', ''],
            'goc_tu_do' => ['Căng thẳng oxy hóa và Gốc tự do là gì?', [
                'Gốc tự do là các phân tử kém ổn định sinh ra tự nhiên trong cơ thể, và tăng mạnh khi trẻ chịu căng thẳng hoặc viêm nhiễm kéo dài.',
                'Khi cơ thể thiếu chất chống oxy hóa để trung hòa chúng, căng thẳng oxy hóa sẽ xảy ra, giống như lớp hàng rào bảo vệ tế bào bị bào mòn mỗi ngày.',
            ]],
            'anh_huong' => ['Ảnh hưởng thường gặp ở một số trẻ có nhu cầu đặc biệt', [
                ['Tổn thương tế bào và tình trạng viêm âm ỉ', 'ton-thuong-te-bao.svg', 'Gốc tự do tích tụ tạo áp lực lên tế bào và khiến tình trạng viêm khó dịu lại.'],
                ['Sức đề kháng dễ suy giảm', 'suy-giam-mien-dich.svg', 'Cơ thể nhanh mệt mỏi, dễ nhạy cảm khi thời tiết hoặc nhịp sinh hoạt thay đổi.'],
                ['Ảnh hưởng tiêu hóa, cảm xúc và hành vi', 'roi-loan-tieu-hoa-cam-xuc.svg', 'Nền tảng sức khỏe kém ổn định khiến con dễ khó chịu và khó hợp tác hơn.'],
            ]],
            'chung_nhan' => ['botani-9/kgs-haccp.webp' => 'Chứng nhận HACCP của KGS', 'botani-9/kgs-gmp.webp' => 'Chứng nhận GMP của KGS', 'mesti.webp' => 'Chứng nhận MeSTI', 'malaysia.webp' => 'Made in Malaysia'],
            'tp_tieu_de' => 'Sản phẩm giàu chất chống oxy hóa từ chiết xuất thực vật và trái cây tự nhiên',
            'tp' => 'Hỗn hợp trái cây (Mâm xôi đen, Phúc bồn tử, Việt quất, Quả cơm cháy), Isomaltitol, Gừng, Chiết xuất bông cải xanh, Chiết xuất hạt nho, Chiết xuất bạch quả (Ginkgo Biloba), Chiết xuất rau má (Centella asiatica), Chiết xuất nghệ (Curcumin), Chiết xuất hương thảo, Chiết xuất quả sơ ri (Acerola), Lycopene.',
            'qua' => ['mam-xoi-den' => 'Mâm xôi đen', 'phuc-bon-tu' => 'Phúc bồn tử', 'viet-quat' => 'Việt quất', 'qua-com-chay' => 'Quả cơm cháy', 'gung' => 'Gừng', 'bong-cai-xanh' => 'Bông cải xanh', 'hat-nho' => 'Hạt nho', 'bach-qua' => 'Bạch quả', 'rau-ma' => 'Rau má', 'nghe' => 'Nghệ', 'huong-thao' => 'Hương thảo', 'qua-so-ri' => 'Quả sơ ri', 'lycopene-ca-chua' => 'Lycopene <small>(từ cà chua)</small>'],
            'li_tieu_de' => 'Vai trò của<br><b>chất chống oxy hóa</b>',
            'li_mo' => 'Chất chống oxy hóa đóng vai trò như “lá chắn sinh học”, góp phần hạn chế căng thẳng oxy hóa và duy trì sức khỏe.',
            'li' => [
                ['Trung hòa gốc tự do', 'trung-hoa-goc-tu-do', 'Trung hòa các gốc tự do dư thừa, giúp chặn lại tác động gây hại trước khi chúng kịp làm tổn thương tế bào.'],
                ['Bảo vệ cấu trúc tế bào', 'bao-ve-cau-truc-te-bao', 'Hạn chế quá trình oxy hóa màng tế bào, đồng thời góp phần giữ gìn DNA và protein trước nguy cơ hư hại, biến dạng.'],
                ['Làm dịu tình trạng viêm', 'lam-diu-tinh-trang-viem', 'Hỗ trợ điều hòa các tín hiệu kích hoạt phản ứng viêm, giúp giảm áp lực và tổn thương mô do tình trạng viêm kéo dài.'],
                ['Bảo vệ tế bào thần kinh', 'bao-ve-te-bao-than-kinh', 'Góp phần giảm áp lực oxy hóa và làm dịu viêm trong hệ thần kinh, hỗ trợ nuôi dưỡng nền tảng sức khỏe trí não lâu dài.'],
                ['Tăng cường hệ miễn dịch', 'tang-cuong-mien-dich', 'Bảo vệ các tế bào miễn dịch khỏi bị tổn thương bởi gốc tự do sinh ra trong quá trình cơ thể phản ứng với tác nhân bên ngoài.'],
            ],
            'khong' => ['chat-bao-quan' => 'Không chất bảo quản', 'chat-tao-mau' => 'Không chất tạo màu', 'huong-lieu' => 'Không hương liệu', 'them-duong' => 'Không thêm đường', 'gluten' => 'Không gluten', 'casein' => 'Không casein', 'lactose' => 'Không lactose', 'dau-nanh' => 'Không đậu nành', 'chua-sua' => 'Không chứa sữa'],
            'bang' => [['Năng lượng', '379 kcal<br>1590 kJ', '19 kcal<br>80 kJ'], ['Chất béo', '0 g', '0 g'], ['Carbohydrate', '94 g', '4,7 g'], ['Đường tổng số', '6,1 g', '0,3 g'], ['Chất đạm', '0,8 g', '0,04 g'], ['Natri', '8,26 mg', '0,41 mg']],
            'pha' => 'Hòa tan 1 gói với <b>50ml nước</b> dùng ngay sau khi pha',
            'tai_lieu' => [
                'Bjørklund et al. (2020). Oxidative stress in autism spectrum disorder. <i>Molecular Neurobiology, 57</i>, 2314–2332.',
                'Liu et al. (2022). Oxidative stress in autism spectrum disorder—Current progress of mechanisms and biomarkers. <i>Frontiers in Psychiatry, 13</i>, 813304.',
                'Membrino et al. (2023). The role of oxidative stress in autism spectrum disorder: A narrative literature review. <i>Oxygen, 3</i> (1), 34–44.',
                'Davinelli et al. (2025). Oxidative stress response and NRF2 signaling pathway in autism spectrum disorder. <i>Redox Biology, 83</i>, 103661.',
                'Kuźniar-Pałka (2025). The role of oxidative stress in autism spectrum disorder pathophysiology, diagnosis and treatment. <i>Biomedicines, 13</i> (2), 388.',
                'Scenna et al. (2026). Mitochondrial dysfunction and oxidative stress in autism spectrum disorder: Pharmacological insights into natural antioxidants. <i>Frontiers in Pharmacology, 17</i>, 1783888.',
            ],
        ],
    ];
    return $ds[$slug] ?? [];
}

/** Link ảnh trong assets/sp kèm phiên bản, để thay ảnh là trình duyệt tải bản mới. */
function db_sp_url(string $file): string {
    return db_asset("sp/$file") . '?ver=' . (int) @filemtime(get_template_directory() . "/assets/sp/$file");
}

/** Ảnh trong assets/sp. Tự tìm đuôi svg hoặc webp khi không ghi. */
function db_sp_img(string $file, string $alt = '', string $class = '', bool $eager = false): string {
    $dir = get_template_directory() . '/assets/sp/';
    if (!pathinfo($file, PATHINFO_EXTENSION)) $file .= is_file("$dir$file.svg") ? '.svg' : '.webp';
    $size = str_ends_with($file, '.svg') ? null : getimagesize($dir . $file);
    if (!$size) {
        preg_match('/viewBox="[-\d.]+ [-\d.]+ ([\d.]+) ([\d.]+)"/', (string) file_get_contents($dir . $file, false, null, 0, 600), $m);
        $size = [(int) round((float) ($m[1] ?? 100)), (int) round((float) ($m[2] ?? 100))];
    }
    return sprintf('<img src="%s?ver=%d" alt="%s" class="%s" width="%d" height="%d" %s>', esc_url(db_asset("sp/$file")), filemtime($dir . $file), esc_attr($alt), esc_attr($class), $size[0], $size[1], $eager ? 'fetchpriority="high"' : 'loading="lazy"');
}

add_action('wp_enqueue_scripts', function () {
    if (!db_sp(basename((string) get_query_var('db_view')))) return;
    $v = fn($f) => (string) filemtime(get_template_directory() . "/assets/$f");
    wp_enqueue_style('db-sp', db_asset('san-pham.css'), ['db-main'], $v('san-pham.css'));
    wp_enqueue_script('db-sp', db_asset('san-pham.js'), [], $v('san-pham.js'), ['strategy' => 'defer', 'in_footer' => true]);
}, 20);
