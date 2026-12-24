<?php
/**
 * Nội dung đầy đủ cho bốn trang chính sách (rút gọn từ tài liệu chính sách của Role 1).
 *
 * Chỉ thay thế khi trang trong WordPress còn là đoạn tạm vài câu. Khi quản trị viên
 * soạn nội dung dài hơn trong trang quản trị, nội dung đó được giữ nguyên.
 */

if (!defined('ABSPATH')) {
    exit;
}

const GF_POLICY_TITLES = [
    'chinh-sach-bao-hanh'     => 'Chính sách bảo hành',
    'chinh-sach-doi-tra'      => 'Chính sách đổi trả 15 ngày',
    'chinh-sach-bao-mat-nd13' => 'Chính sách bảo mật',
    'dieu-khoan-su-dung'      => 'Điều khoản sử dụng',
];

const GF_POLICY_STUB_MAX_CHARS = 400;

function gf_policy_page_html(string $slug): string {
    $pages = [
        'chinh-sach-bao-hanh' => <<<'HTML'
<p>Mỗi laptop và PC khi xuất kho đều được ghi số serial lên đơn hàng. Khi bảo hành, kỹ thuật viên đối chiếu số serial trên máy với số đã ghi.</p>
<h2>Thời hạn bảo hành</h2>
<div class="gf-policy-table"><table>
<thead><tr><th>Sản phẩm</th><th>Thời hạn</th><th>Thời gian xử lý dự kiến</th></tr></thead>
<tbody>
<tr><td>Laptop</td><td>12–24 tháng tùy hãng; pin và sạc 12 tháng</td><td>7–15 ngày làm việc</td></tr>
<tr><td>PC nguyên bộ</td><td>12–36 tháng theo từng linh kiện</td><td>Chẩn đoán 24–48 giờ làm việc, thay linh kiện 5–10 ngày làm việc</td></tr>
<tr><td>Chuột, bàn phím, tai nghe</td><td>12–24 tháng</td><td>Đổi sản phẩm tương đương nếu lỗi do nhà sản xuất</td></tr>
<tr><td>RAM, SSD</td><td>36–60 tháng</td><td>Đổi sản phẩm tương đương nếu lỗi do nhà sản xuất</td></tr>
</tbody></table></div>
<h2>Điều kiện bảo hành miễn phí</h2>
<ul>
<li>Còn thời hạn, tính từ ngày giao hàng thành công.</li>
<li>Lỗi phần cứng do nhà sản xuất.</li>
<li>Số serial còn rõ và trùng với đơn hàng, tem niêm phong còn nguyên.</li>
</ul>
<h2>Trường hợp không được bảo hành miễn phí</h2>
<ul>
<li>Rơi vỡ, vào nước, cháy do nguồn điện hoặc dùng sai bộ sạc.</li>
<li>Tự tháo lắp, thay linh kiện hoặc sửa tại nơi không được ủy quyền.</li>
<li>Lỗi phần mềm, virus, trầy xước và hao mòn do sử dụng.</li>
</ul>
<h2>Cách gửi yêu cầu</h2>
<ol>
<li>Đăng nhập và mở trang <a href="/tra-cuu-don-hang/">Tra cứu đơn hàng</a>, nhập mã đơn.</li>
<li>Chọn số serial, mô tả lỗi và gửi yêu cầu.</li>
<li>Nhân viên đối chiếu serial và hướng dẫn bạn gửi máy.</li>
<li>Nhận lại máy, kiểm tra và xác nhận hoàn tất.</li>
</ol>
<p><strong>Trước khi gửi máy:</strong> hãy sao lưu dữ liệu và tắt các khóa bảo mật như BitLocker, iCloud, mật khẩu BIOS. GearForge không chịu trách nhiệm nếu dữ liệu bị mất trong lúc sửa chữa.</p>
<p>Thời gian máy nằm tại nơi bảo hành không tính vào thời hạn bảo hành.</p>
HTML,
        'chinh-sach-doi-tra' => <<<'HTML'
<p>Bạn được đổi hoặc trả hàng trong <strong>15 ngày</strong> kể từ ngày nhận máy.</p>
<h2>Các trường hợp và chi phí</h2>
<div class="gf-policy-table"><table>
<thead><tr><th>Trường hợp</th><th>Cách xử lý</th><th>Chi phí của bạn</th></tr></thead>
<tbody>
<tr><td>Lỗi phần cứng do nhà sản xuất, đã được kỹ thuật xác nhận</td><td>Đổi máy mới cùng mẫu, hoặc hoàn 100% tiền nếu hết hàng</td><td>Miễn phí, gồm cả vận chuyển hai chiều</td></tr>
<tr><td>Giao sai mẫu, sai cấu hình hoặc thiếu phụ kiện</td><td>Đổi đúng sản phẩm hoặc giao bù trong 24–48 giờ</td><td>Miễn phí</td></tr>
<tr><td>Đổi ý, sản phẩm chưa mở niêm phong</td><td>Đổi sang máy khác hoặc hoàn trả</td><td>5% giá trị đơn (tối thiểu 100.000đ) và phí vận chuyển</td></tr>
<tr><td>Đổi ý, sản phẩm đã mở hộp hoặc đã kích hoạt</td><td>Thu lại hoặc đổi máy theo kết quả thẩm định</td><td>15–20% giá trị hóa đơn, cộng phần phụ kiện hoặc quà tặng bị thiếu</td></tr>
</tbody></table></div>
<p>PC lắp theo yêu cầu riêng không áp dụng đổi trả do đổi ý.</p>
<h2>Điều kiện đổi trả</h2>
<ul>
<li>Còn đủ hộp, sạc, cáp, sách hướng dẫn và quà tặng kèm.</li>
<li>Máy không trầy xước, móp, nứt hoặc dính chất lỏng.</li>
<li>Số serial trên hộp và trên máy trùng với đơn hàng.</li>
<li>Đã đăng xuất mọi tài khoản cá nhân và tắt mã hóa ổ cứng.</li>
</ul>
<p>Nếu hàng bị vỡ, móp hoặc thiếu khi nhận, hãy gửi yêu cầu trong vòng 24–48 giờ kèm video mở hộp quay liền mạch, hoặc kiểm hàng cùng nhân viên giao.</p>
<h2>Hoàn tiền</h2>
<ul>
<li><strong>Đơn trả thẳng:</strong> hoàn về đúng tài khoản đã thanh toán trong 3–5 ngày làm việc sau khi kho nhận lại hàng đạt điều kiện.</li>
<li><strong>Đơn trả góp, đổi máy cùng mẫu:</strong> giữ nguyên lịch góp, chỉ cập nhật số serial mới.</li>
<li><strong>Đơn trả góp, hủy do lỗi nhà sản xuất hoặc giao sai:</strong> hoàn 100% khoản trả trước và hủy lịch góp trong 5–7 ngày làm việc.</li>
<li><strong>Đơn trả góp, hủy do đổi ý:</strong> hoàn khoản trả trước sau khi trừ các khoản khấu trừ ở bảng trên và phí hủy giao dịch thực tế của đối tác thanh toán (nếu có).</li>
</ul>
<p>Để gửi yêu cầu, mở trang <a href="/tra-cuu-don-hang/">Tra cứu đơn hàng</a> và nhập mã đơn.</p>
HTML,
        'chinh-sach-bao-mat-nd13' => <<<'HTML'
<p>GearForge xử lý dữ liệu cá nhân theo Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15 và Nghị định 356/2025/NĐ-CP, đồng thời chỉ thu thập khi bạn đồng ý.</p>
<h2>Dữ liệu chúng tôi thu thập</h2>
<div class="gf-policy-table"><table>
<thead><tr><th>Loại dữ liệu</th><th>Gồm</th><th>Dùng để</th></tr></thead>
<tbody>
<tr><td>Cơ bản</td><td>Họ tên, số điện thoại, địa chỉ, email, lịch sử đơn hàng, địa chỉ IP</td><td>Giao hàng, bảo hành, chống gian lận</td></tr>
<tr><td>Sinh viên</td><td>Email .edu.vn, mã số sinh viên, tên trường</td><td>Xác nhận điều kiện trả góp và ưu đãi</td></tr>
<tr><td>Giấy tờ định danh, chỉ khi đăng ký trả góp</td><td>Ảnh CCCD, ảnh thẻ sinh viên</td><td>Xét duyệt hồ sơ trả góp</td></tr>
<tr><td>Thanh toán</td><td>Mã giao dịch và trạng thái thanh toán</td><td>Đối soát đơn hàng</td></tr>
</tbody></table></div>
<p>GearForge không lưu số thẻ đầy đủ, mã CVV hoặc mật khẩu ví của bạn.</p>
<h2>Cách chúng tôi bảo vệ dữ liệu</h2>
<ul>
<li>Ảnh CCCD và thẻ sinh viên được mã hóa AES-256-CBC, lưu ngoài thư mục web công khai.</li>
<li>Chỉ nhân viên duyệt trả góp và quản trị viên được xem. Mỗi lượt xem đều được ghi nhật ký.</li>
<li>Nhân viên kho và giao hàng không xem được giấy tờ của bạn.</li>
</ul>
<h2>Chia sẻ dữ liệu</h2>
<p>Chúng tôi không bán hoặc cho thuê dữ liệu cá nhân. Dữ liệu chỉ được chuyển ở mức cần thiết cho cổng thanh toán, đơn vị vận chuyển, trung tâm bảo hành và cơ quan nhà nước khi pháp luật yêu cầu.</p>
<h2>Thời gian lưu trữ</h2>
<p>Dữ liệu đơn hàng được lưu theo quy định về kế toán và thuế. Ảnh giấy tờ được xóa trong tối đa 30 ngày sau khi hồ sơ bị từ chối hoặc khoản trả góp đã tất toán.</p>
<h2>Quyền của bạn</h2>
<p>Bạn có quyền xem, sửa, yêu cầu xóa dữ liệu, hạn chế xử lý, phản đối xử lý hoặc rút lại sự đồng ý. Gửi yêu cầu tới <a href="mailto:privacy@gearforge.vn">privacy@gearforge.vn</a>.</p>
<ul>
<li>Rút lại đồng ý, hạn chế hoặc phản đối xử lý: phản hồi trong 2 ngày làm việc, thực hiện trong 15 ngày.</li>
<li>Xem, chỉnh sửa hoặc cung cấp dữ liệu: thực hiện trong 10 ngày.</li>
<li>Xóa dữ liệu: thực hiện trong 20 ngày.</li>
</ul>
<p>Nếu có bên khác cùng xử lý dữ liệu, thời hạn có thể dài hơn và chúng tôi sẽ báo lý do cho bạn.</p>
HTML,
        'dieu-khoan-su-dung' => <<<'HTML'
<p><strong>GearForge là website mô phỏng phục vụ đồ án môn EC312, Trường Đại học Công nghệ Thông tin, ĐHQG-HCM.</strong> Website không kinh doanh thật và chưa đăng ký với Bộ Công Thương. Các cổng thanh toán đều ở chế độ thử nghiệm.</p>
<h2>Giá bán và hóa đơn</h2>
<ul>
<li>Giá hiển thị bằng đồng Việt Nam và đã gồm VAT.</li>
<li>Hóa đơn PDF do hệ thống tự tạo để minh họa quy trình, chưa kết nối đơn vị truyền nhận hóa đơn điện tử (T-VAN) và không có giá trị kê khai thuế.</li>
</ul>
<h2>Trả góp sinh viên</h2>
<ul>
<li>Dành cho sinh viên từ đủ 18 tuổi, có CCCD, thẻ sinh viên còn hạn và email .edu.vn.</li>
<li>Áp dụng cho đơn từ 3.000.000đ, trả trước 20%, 30% hoặc 50%.</li>
<li>Kỳ hạn 3 tháng lãi suất 0%, 6 tháng 1,2%/tháng, 12 tháng 1,5%/tháng.</li>
<li>Hồ sơ được duyệt hai lớp: kiểm tra giấy tờ, sau đó xác nhận số điện thoại và email sinh viên.</li>
<li>Khoản góp bắt đầu sau khi bạn thanh toán phần trả trước.</li>
</ul>
<h2>Trách nhiệm của GearForge</h2>
<ul>
<li>Cung cấp đúng thông số, giá bán và chính sách đã công bố.</li>
<li>Ghi đúng số serial khi xuất kho, bảo mật dữ liệu cá nhân.</li>
<li>Phản hồi khiếu nại trong 3 ngày làm việc.</li>
</ul>
<h2>Trách nhiệm của bạn</h2>
<ul>
<li>Cung cấp thông tin trung thực, kiểm tra máy và số serial khi nhận hàng.</li>
<li>Thanh toán đúng hạn các kỳ góp đã cam kết.</li>
<li>Không dùng giấy tờ giả, không lạm dụng mã giảm giá, không tấn công hệ thống.</li>
</ul>
<p>GearForge có thể từ chối đơn hàng hoặc khóa tài khoản khi phát hiện gian lận.</p>
HTML,
    ];

    return $pages[$slug] ?? '';
}

add_filter('the_content', static function (string $content): string {
    if (is_admin() || !is_page() || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $html = gf_policy_page_html((string) get_post_field('post_name', get_the_ID()));
    if ($html === '' || mb_strlen(trim(wp_strip_all_tags($content)), 'UTF-8') > GF_POLICY_STUB_MAX_CHARS) {
        return $content;
    }
    $html = str_replace('href="/tra-cuu-don-hang/"', 'href="' . esc_url(home_url('/tra-cuu-don-hang/')) . '"', $html);
    return '<div class="gf-policy">' . $html . '</div>';
}, 20);

add_filter('the_title', static function (string $title, $post_id = 0): string {
    if (is_admin() || !$post_id || get_post_type($post_id) !== 'page') {
        return $title;
    }
    return GF_POLICY_TITLES[get_post_field('post_name', $post_id)] ?? $title;
}, 10, 2);

add_filter('document_title_parts', static function (array $parts): array {
    if (is_page(array_keys(GF_POLICY_TITLES))) {
        $parts['title'] = GF_POLICY_TITLES[get_post_field('post_name', get_queried_object_id())] ?? $parts['title'];
    }
    return $parts;
});

// Widget chân trang lưu trong CSDL vẫn ghi tên Nghị định 13/2023 (hết hiệu lực từ 01/01/2026).
add_filter('widget_custom_html_content', static function (string $content): string {
    return str_replace('Bảo mật dữ liệu NĐ 13/2023', 'Chính sách bảo mật', $content);
});

add_action('wp_head', static function (): void {
    if (!is_page(array_keys(GF_POLICY_TITLES))) {
        return;
    }
    echo '<style>.gf-policy{max-width:860px;font-size:16px;line-height:1.65}.gf-policy h2{margin:1.6em 0 .5em;font-size:22px}'
        . '.gf-policy-table{overflow-x:auto;margin-bottom:1em}.gf-policy table{width:100%;min-width:560px;border-collapse:collapse}'
        . '.gf-policy th,.gf-policy td{padding:10px 12px;border:1px solid #dfdedc;text-align:left;vertical-align:top}'
        . '.gf-policy th{background:#f4f3f1}.gf-policy li{margin:.35em 0}</style>' . "\n";
});
