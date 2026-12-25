import { VIBE_PORTFOLIO_CARDS, vibeUrl } from './vibeMedia';

const hw = VIBE_PORTFOLIO_CARDS.hardware;

export interface SwitcherArtworkItem {
  id: string;
  label: string;
  kicker: string;
  title: string;
  desc: string;
  img: string;
}

export const SWITCHER_ARTWORK: Record<string, SwitcherArtworkItem> = {
  all: {
    id: 'all',
    label: 'TẤT CẢ SẢN PHẨM',
    kicker: '590 SẢN PHẨM',
    title: 'Tất cả sản phẩm',
    desc: 'Laptop, PC, linh kiện và phụ kiện. Lọc theo giá, hãng và cấu hình.',
    img: vibeUrl('sw-catalog-hub.jpg'),
  },
  gaming: {
    id: 'gaming',
    label: 'LAPTOP GAMING RTX 40/50',
    kicker: 'RTX 4050/4060 · MÀN 165HZ+',
    title: 'Laptop Gaming RTX 40/50 Series',
    desc: 'ROG Strix, Lenovo Legion, MSI Katana. Máy được chạy thử 30 phút trước khi giao.',
    img: hw.realGamingLaptop,
  },
  ultrabook: {
    id: 'ultrabook',
    label: 'ULTRABOOK & ĐỒ HỌA OLED',
    kicker: 'MỎNG NHẸ · PIN LÂU',
    title: 'Ultrabook mỏng nhẹ',
    desc: 'MacBook, ThinkPad, Zenbook cho lập trình, thiết kế và học trên giảng đường.',
    img: hw.realUltrabookStudio,
  },
  pc: {
    id: 'pc',
    label: 'PC WORKSTATION AI',
    kicker: 'CUSTOM RTX BUILD · TẢN NƯỚC AIO',
    title: 'Workstation AI & Render CAD',
    desc: 'PC cho PyTorch, SolidWorks, Blender. Bảo hành từng linh kiện theo số serial.',
    img: hw.realPcWorkstation,
  },
  gear: {
    id: 'gear',
    label: 'LINH KIỆN & GAMING GEAR',
    kicker: 'PHÍM CƠ · CHUỘT ESPORTS · MÀN 240HZ',
    title: 'Linh kiện và phụ kiện',
    desc: 'CPU, RAM, card đồ họa, bàn phím cơ, chuột và lót chuột.',
    img: hw.realMechGear,
  },
  ecosystem: {
    id: 'ecosystem',
    label: 'CHỌN MÁY THEO NGÀNH HỌC',
    kicker: 'GỢI Ý THEO NGÀNH',
    title: 'Chọn máy theo ngành học',
    desc: 'Cấu hình gợi ý cho CNTT/AI, Kỹ thuật phần mềm, An toàn thông tin và Đồ họa 3D.',
    img: vibeUrl('sw-ecosystem-dorm.jpg'),
  },
  installment: {
    id: 'installment',
    label: 'TRẢ GÓP 0%',
    kicker: 'ĐĂNG KÝ TRỰC TUYẾN',
    title: 'Trả góp cho sinh viên',
    desc: 'Lãi suất 0% cho kỳ hạn 3 tháng. Đăng ký bằng email .edu.vn, không giữ giấy tờ gốc.',
    img: vibeUrl('sw-installment-edu.jpg'),
  },
  compare: {
    id: 'compare',
    label: 'SO SÁNH CẤU HÌNH',
    kicker: 'CPU · GPU · RAM · MÀN HÌNH',
    title: 'So sánh cấu hình',
    desc: 'Đặt tối đa 3 máy cạnh nhau để xem thông số, giá và mức góp mỗi tháng.',
    img: vibeUrl('sw-compare-specs.jpg'),
  },
  oms: {
    id: 'oms',
    label: 'TRA CỨU ĐƠN HÀNG',
    kicker: 'TIẾN ĐỘ · HÓA ĐƠN · BẢO HÀNH',
    title: 'Theo dõi đơn hàng',
    desc: 'Xem 7 bước xử lý đơn, tải hóa đơn PDF và gửi yêu cầu bảo hành.',
    img: vibeUrl('sw-oms-warranty.jpg'),
  },
  ktxDelivery: {
    id: 'ktxDelivery',
    label: 'QUY TRÌNH GIAO KTX 2 GIỜ',
    kicker: 'KIỂM MÁY · GIAO HÀNG',
    title: 'Kiểm máy rồi giao tận phòng',
    desc: 'Máy được chạy thử 30 phút, ghi số serial rồi giao đến KTX Khu A, B trong 2 giờ.',
    img: vibeUrl('sw-ktx-delivery.jpg'),
  },
  gallerySv: {
    id: 'gallerySv',
    label: 'GÓC MÁY SINH VIÊN',
    kicker: 'Ý TƯỞNG GÓC HỌC TẬP',
    title: 'Góc máy sinh viên',
    desc: 'Tham khảo cách bố trí bàn học, màn hình và phụ kiện theo nhu cầu.',
    img: hw.realAiDev,
  },
  galleryLab: {
    id: 'galleryLab',
    label: 'SETUP AI LAB & CREATOR',
    kicker: 'WORKSTATION · MÀN OLED CHUẨN MÀU',
    title: 'Góc dựng phim và học AI',
    desc: 'Bố trí hai màn hình và PC RTX cho dựng phim, đồ họa và đồ án AI.',
    img: hw.realEsportsDual,
  },
  serialRma: {
    id: 'serialRma',
    label: 'BẢO HÀNH VÀ ĐỔI TRẢ',
    kicker: 'BẢO HÀNH · ĐỔI TRẢ 15 NGÀY',
    title: 'Gửi yêu cầu bảo hành',
    desc: 'Nhập mã đơn, chọn số serial và mô tả lỗi để gửi yêu cầu bảo hành hoặc đổi trả.',
    img: vibeUrl('sw-serial-rma.jpg'),
  },
  vatInvoice: {
    id: 'vatInvoice',
    label: 'HÓA ĐƠN',
    kicker: 'TẢI BẢN PDF',
    title: 'Hóa đơn đơn hàng',
    desc: 'Tải hóa đơn PDF có thông tin đơn hàng, số serial và thuế VAT.',
    img: vibeUrl('sw-vat-invoice.jpg'),
  },
  homeFlagship: {
    id: 'homeFlagship',
    label: 'TRANG CHỦ GEARFORGE',
    kicker: 'TRANG CHỦ',
    title: 'GearForge Flagship Storefront',
    desc: 'Xem sản phẩm nổi bật, ưu đãi và dịch vụ cho sinh viên.',
    img: vibeUrl('sw-home-flagship.jpg'),
  },
  aiAdvisor: {
    id: 'aiAdvisor',
    label: 'TRỢ LÝ AI',
    kicker: 'TƯ VẤN CHỌN MÁY',
    title: 'Trợ lý AI chọn máy',
    desc: 'Nhập ngân sách hoặc phần mềm bạn dùng để nhận gợi ý sản phẩm phù hợp.',
    img: vibeUrl('sw-ai-advisor.jpg'),
  },
};
