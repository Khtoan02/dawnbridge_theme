<?php
/**
 * Nội dung trang sản phẩm, lấy nguyên văn từ tờ rơi đã chốt (Nura-Fix 18, Nura-Zen 68, Botani9 22).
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
                '<b>University of Cambridge, 2020.</b> Learning difficulties due to poor connectivity, not specific brain regions. sciencedaily.com/releases/2020/02/200227114457.htm [Accessed 21 January 2022].',
                '<b>Maximo, J., Cadena, E. and Kana, R., 2014.</b> The Implications of Brain Connectivity in the Neuropsychology of Autism. Neuropsychology Review, 24(1), pp.16-31.',
                '<b>Smith, J., 2021.</b> Mindset Minds: What is a Neurotransmitter? mindsethealth.com/matter/what-are-neurotransmitters [Accessed 12 January 2022].',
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
                '<b>Westgreen, S., n.d.</b> Sleep for Special Needs Children. Home Educator. [Accessed 11 January 2022].',
                '<b>Byun, J. et al., 2018.</b> Safety and Efficacy of Gamma-Aminobutyric Acid from Fermented Rice Germ in Patients with Insomnia Symptoms. J Clin Neurol, 14(3), p.291.',
                '<b>Huss, M. et al., 2010.</b> Supplementation of polyunsaturated fatty acids, magnesium and zinc in children. Lipids Health Dis, 9(1), p.105.',
                '<b>Rajizadeh, A. et al., 2017.</b> Effect of magnesium supplementation on depression status. Nutrition, 35, pp.56-60.',
                '<b>Khan, F. et al., 2021.</b> Vitamin B6 and Magnesium on Neurobehavioral Status of Autism Spectrum Disorder. Bangladesh J Med, 32(1), pp.12-18.',
                '<b>Xia, R., 2011.</b> Effectiveness of Nutritional Supplements for Reducing Symptoms in Autism-Spectrum Disorder. J Altern Complement Med, 17(3), pp.271-274.',
            ],
        ],
        'botani-9' => [
            'mau' => ['#a0c452', '#86b034', '#f1f8e0', '#d9e8b8'], 'logo' => 'logo-botani9', 'ht' => [75.18, 38.31, 46.54], // vị trí hoạ tiết 3D trong cảnh: tâm x, tâm y, bề rộng (%)
            'slogan' => 'Con <b>ĐỀ KHÁNG</b> khỏe<br><b>PHÁT TRIỂN</b> vững vàng',
            'y' => ['Bổ sung chất chống oxy hóa từ 9 chiết xuất thực vật và trái cây', 'Giúp bảo vệ tế bào, hỗ trợ tăng cường đề kháng, miễn dịch', 'Góp phần nâng cao nền tảng sức khỏe toàn diện cho trẻ'],
            'goi' => '5g',
            'van_de' => ['<b>Stress oxy hóa và gốc tự do</b> ảnh hưởng ra sao với trẻ có nhu cầu đặc biệt?', ''],
            'goc_tu_do' => true,
            'tp_tieu_de' => 'Sản phẩm giàu chất chống oxy hóa từ chiết xuất thực vật và trái cây tự nhiên',
            'tp' => 'Hỗn hợp trái cây (Mâm xôi đen, Phúc bồn tử, Việt quất, Quả cơm cháy), Isomaltitol, Gừng, Chiết xuất bông cải xanh, Chiết xuất hạt nho, Chiết xuất bạch quả (Ginkgo Biloba), Chiết xuất rau má (Centella asiatica), Chiết xuất nghệ (Curcumin), Chiết xuất hương thảo, Chiết xuất quả sơ ri (Acerola), Lycopene.',
            'qua' => ['mam-xoi-den' => 'Mâm xôi đen', 'phuc-bon-tu' => 'Phúc bồn tử', 'viet-quat' => 'Việt quất', 'qua-com-chay' => 'Quả cơm cháy', 'gung' => 'Gừng', 'bong-cai-xanh' => 'Bông cải xanh', 'hat-nho' => 'Hạt nho', 'bach-qua' => 'Bạch quả', 'rau-ma' => 'Rau má', 'nghe' => 'Nghệ', 'huong-thao' => 'Hương thảo', 'qua-so-ri' => 'Quả sơ ri', 'lycopene-ca-chua' => 'Lycopene <small>(từ cà chua)</small>'],
            'li_tieu_de' => 'Vai trò của <b>chất chống oxy hóa</b>', 'li_mo' => '',
            'li' => [
                ['Trung hòa gốc tự do', 'trung-hoa-goc-tu-do', 'Cung cấp chất chống oxy hóa từ thực vật giúp giảm áp lực oxy hóa cho tế bào.'],
                ['Hỗ trợ phục hồi tế bào', 'phuc-hoi-te-bao', 'Bổ sung dưỡng chất thiết yếu giúp duy trì sức khỏe và độ bền vững của mô.'],
                ['Làm dịu phản ứng viêm', 'lam-diu-phan-ung-viem', 'Góp phần bảo vệ tế bào trước các tác nhân gây viêm nhiễm kéo dài trong cơ thể.'],
                ['Tăng cường hệ miễn dịch', 'tang-cuong-mien-dich', 'Củng cố hàng rào bảo vệ tự nhiên, giúp nâng cao sức đề kháng toàn diện cho trẻ.'],
                ['Nền tảng phát triển bền vững', 'nen-tang-phat-trien', 'Đồng hành chăm sóc hệ tiêu hóa, hỗ trợ cân bằng cảm xúc và hành vi tích cực.'],
            ],
            'khong' => ['chat-bao-quan' => 'Không chất bảo quản', 'chat-tao-mau' => 'Không chất tạo màu', 'huong-lieu' => 'Không hương liệu', 'them-duong' => 'Không thêm đường', 'gluten' => 'Không gluten', 'casein' => 'Không casein', 'lactose' => 'Không lactose', 'dau-nanh' => 'Không đậu nành', 'chua-sua' => 'Không chứa sữa'],
            'bang' => [['Năng lượng', '379 kcal<br>1590 kJ', '19 kcal<br>80 kJ'], ['Chất béo', '0 g', '0 g'], ['Carbohydrate', '94 g', '4,7 g'], ['Đường tổng số', '6,1 g', '0,3 g'], ['Chất đạm', '0,8 g', '0,04 g'], ['Natri', '8,26 mg', '0,41 mg']],
            'pha' => 'Hòa tan 1 gói với <b>50ml nước</b> dùng ngay sau khi pha',
            'tai_lieu' => [
                'Antioxidant shows promise as treatment for certain features of autism, study finds. <b>Stanford Medicine.</b>',
                '<b>Brown A.S., Meyer U.</b> Maternal immune activation and neuropsychiatric illness: A translational research perspective. Am. J. Psychiatry.',
                'Phytochemical Profiles and Biological Studies of Selected Botanical Dietary Supplements Used in the United States.',
                'Cardiovascular Activity of Ginkgo biloba-An Insight from Healthy Subjects. <b>Silva H, Martins FG.</b>',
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
