import { VIBE_PORTFOLIO_CARDS, VIBE_VIDEOS, vibeUrl } from './vibeMedia';
import type { HoverBandItem } from '../components/subpages/SubpageHoverBand';

const hw = VIBE_PORTFOLIO_CARDS.hardware;

export const SHOP_BRANCH_CARDS = [
  {
    id: 'branch-ai',
    tag: 'UIT · KHOA KHMT / AI',
    title: 'Laptop và PC cho AI',
    img: hw.branchAi,
    category: 'laptop-gaming',
  },
  {
    id: 'branch-se',
    tag: 'HỌC TẬP · LẬP TRÌNH',
    title: 'Ultrabook mỏng nhẹ, pin lâu',
    img: vibeUrl('shop-branch-dev.jpg'),
    category: 'laptop-ultrabook',
  },
  {
    id: 'branch-cad',
    tag: 'WORKSTATION · RENDER 3D',
    title: 'PC có GPU rời',
    img: hw.branchCad,
    category: 'pc-workstation',
  },
  {
    id: 'branch-gear',
    tag: 'KTX DESK · GAMING GEAR',
    title: 'Bàn phím cơ, chuột, lót chuột',
    img: vibeUrl('shop-branch-gear.jpg'),
    category: 'gear',
  },
];

export const SHOP_MEDIA_DATA = {
  kicker: 'TRƯỚC KHI GIAO MÁY',
  heading: 'Máy được kiểm tra trước khi giao',
  desc: 'Laptop và PC được kiểm tra ngoại quan, chạy thử 30 phút và ghi số serial vào đơn hàng.',
  videoSrc: VIBE_VIDEOS.shopShowcase,
  posterSrc: VIBE_VIDEOS.posterShopShowcase,
  facts: [
    { label: 'Giao tại Làng Đại học', value: 'Trong 2 giờ' },
    { label: 'Trả góp 0%', value: 'Kỳ hạn 3 tháng' },
    { label: 'Kiểm máy', value: '30 phút, ghi số serial' },
  ],
};

export const GALLERY_MEDIA_DATA = {
  kicker: 'GIAO VÀ LẮP ĐẶT',
  heading: 'Giao máy tận phòng KTX',
  desc: 'Kỹ thuật viên giao máy đến KTX Khu A, B, lắp đặt và cùng bạn kiểm tra trước khi ký nhận.',
  videoSrc: VIBE_VIDEOS.reelUnbox,
  posterSrc: VIBE_VIDEOS.posterReelUnbox,
  facts: [
    { label: 'Khu vực giao', value: 'KTX Khu A, B và Làng Đại học' },
    { label: 'Kiểm tra khi nhận', value: 'Ngoại quan, màn hình, số serial' },
    { label: 'Đổi trả', value: 'Trong 15 ngày nếu có lỗi phần cứng' },
  ],
};

export const INSTALLMENT_HOVER_STEPS: HoverBandItem[] = [
  {
    id: 'inst-1',
    tag: 'BƯỚC 1 · ĐĂNG KÝ',
    title: 'Chọn máy và gửi hồ sơ',
    meta: 'Trả trước 20%, 30% hoặc 50%',
    desc: 'Hệ thống tính khoản góp mỗi tháng. Bạn tải lên ảnh CCCD và thẻ sinh viên.',
    img: hw.riotNewsBooth,
  },
  {
    id: 'inst-2',
    tag: 'BƯỚC 2 · XÉT DUYỆT',
    title: 'Nhân viên duyệt hồ sơ qua 2 lớp',
    meta: 'Kiểm tra giấy tờ, xác nhận SĐT và email',
    desc: 'Giấy tờ được mã hóa, chỉ nhân viên duyệt trả góp mới xem được.',
    img: hw.subInstallmentFlow,
  },
  {
    id: 'inst-3',
    tag: 'BƯỚC 3 · NHẬN MÁY',
    title: 'Trả trước rồi nhận máy',
    meta: 'Lãi suất 0% cho kỳ hạn 3 tháng',
    desc: 'Thanh toán khoản trả trước, nhận máy và xem khoản góp tại trang tra cứu đơn.',
    img: vibeUrl('sub-installment-3.jpg'),
  },
];

export const TRACKING_MEDIA_DATA = {
  kicker: 'TIẾN ĐỘ ĐƠN HÀNG',
  heading: '7 bước xử lý đơn hàng',
  desc: 'Trang tra cứu cho biết đơn đang ở bước nào, từ lúc tiếp nhận đến khi hoàn tất.',
  videoSrc: VIBE_VIDEOS.reelTour,
  posterSrc: VIBE_VIDEOS.posterReelTour,
  facts: [
    { label: 'Bước 1–3', value: 'Tiếp nhận, xác nhận, kiểm máy' },
    { label: 'Bước 4–5', value: 'Gắn serial, giao hàng' },
    { label: 'Bước 6–7', value: 'Đã giao, hoàn tất' },
  ],
};

export const COMPARE_MEDIA_DATA = {
  kicker: 'CÁCH ĐỌC THÔNG SỐ',
  heading: 'Cùng tên GPU, hiệu năng vẫn có thể khác',
  desc: 'Ngoài tên CPU và dung lượng RAM, hãy xem công suất GPU (TGP), tản nhiệt và độ phủ màu màn hình.',
  videoSrc: VIBE_VIDEOS.reelMacro,
  posterSrc: VIBE_VIDEOS.posterReelMacro,
  facts: [
    { label: 'TGP RTX 4060 Laptop', value: 'Tùy máy, 35–115W' },
    { label: 'Màn hình cho đồ họa', value: 'Gần 100% DCI-P3' },
    { label: 'Khả năng nâng cấp', value: 'Số khe RAM và khe M.2' },
  ],
};

export const CART_MEDIA_DATA = {
  kicker: 'ƯU ĐÃI ĐƠN HÀNG',
  heading: 'Giảm 500.000đ cho đơn từ 10 triệu',
  desc: 'Nhập mã BACKTOSCHOOL trong giỏ hàng. Máy được kiểm tra và hỗ trợ cài phần mềm học tập trước khi giao.',
  videoSrc: VIBE_VIDEOS.campusLaptop,
  posterSrc: hw.subCartDorm,
  facts: [
    { label: 'Mã giảm giá', value: 'BACKTOSCHOOL (giảm 500.000đ)' },
    { label: 'Giao hàng', value: 'KTX Khu A, B trong 2 giờ' },
    { label: 'Đổi trả', value: 'Trong 15 ngày nếu có lỗi phần cứng' },
  ],
};
