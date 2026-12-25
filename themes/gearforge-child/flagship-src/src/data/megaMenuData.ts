import { VIBE_PORTFOLIO_CARDS, vibeUrl } from './vibeMedia';

const hw = VIBE_PORTFOLIO_CARDS.hardware;

export interface MegaPreviewItem {
  id: string;
  tag: string;
  title: string;
  desc: string;
  img: string;
}

export const MEGA_PREVIEW_ITEMS: Record<string, MegaPreviewItem> = {
  all: {
    id: 'all',
    tag: '590 SẢN PHẨM',
    title: 'Tất cả sản phẩm',
    desc: 'Lọc theo giá, hãng, CPU, GPU, RAM và ổ cứng.',
    img: vibeUrl('mega-all.jpg'),
  },
  gaming: {
    id: 'gaming',
    tag: 'RTX 4050 / 4060 / 5070',
    title: 'Laptop gaming và AI',
    desc: 'GPU rời cho game và AI, chạy thử 30 phút trước khi giao.',
    img: hw.realGamingLaptop,
  },
  ultrabook: {
    id: 'ultrabook',
    tag: 'MỎNG NHẸ · PIN LÂU',
    title: 'Ultrabook và đồ họa',
    desc: 'Máy nhẹ, pin lâu, dễ mang lên giảng đường.',
    img: hw.realUltrabookStudio,
  },
  pc: {
    id: 'pc',
    tag: 'WORKSTATION CUSTOM',
    title: 'PC cho AI và đồ họa 3D',
    desc: 'PC lắp sẵn cho gaming, đồ họa và văn phòng.',
    img: hw.realPcWorkstation,
  },
  linhKien: {
    id: 'linhKien',
    tag: 'VGA · CPU · RAM DDR5 · NVME',
    title: 'Linh kiện và card đồ họa',
    desc: 'CPU, RAM và card đồ họa để nâng cấp máy.',
    img: vibeUrl('mega-components.jpg'),
  },
  gear: {
    id: 'gear',
    tag: 'OLED 240HZ · GASKET RGB',
    title: 'Bàn phím, chuột, lót chuột',
    desc: 'Phím cơ êm cho phòng KTX, chuột gaming và lót chuột.',
    img: hw.realMechGear,
  },
  ecosystem: {
    id: 'ecosystem',
    tag: 'CHỌN THEO NGÀNH',
    title: 'Gợi ý máy theo ngành học',
    desc: 'Gợi ý cho 4 nhóm ngành, kèm công cụ ước tính ngân sách.',
    img: vibeUrl('mega-ecosystem.jpg'),
  },
  installment: {
    id: 'installment',
    tag: 'LÃI SUẤT 0% · 3 THÁNG',
    title: 'Trả góp cho sinh viên',
    desc: 'Đăng ký trực tuyến, không giữ giấy tờ gốc, xem trước khoản góp mỗi tháng.',
    img: vibeUrl('mega-installment.jpg'),
  },
  compare: {
    id: 'compare',
    tag: 'TỐI ĐA 3 SẢN PHẨM',
    title: 'So sánh cấu hình',
    desc: 'Xem CPU, GPU, RAM, màn hình cạnh nhau và lọc riêng điểm khác biệt.',
    img: vibeUrl('sub-compare-flow.jpg'),
  },
  tracking: {
    id: 'tracking',
    tag: 'TIẾN ĐỘ 7 BƯỚC',
    title: 'Tra cứu đơn và bảo hành',
    desc: 'Xem tiến độ đơn, tải hóa đơn và gửi yêu cầu bảo hành.',
    img: vibeUrl('sub-oms-flow.jpg'),
  },
};
