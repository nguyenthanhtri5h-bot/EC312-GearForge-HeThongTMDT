import { VIBE_PORTFOLIO_CARDS, vibeUrl } from './vibeMedia';

export interface MajorPillar {
  title: string;
  body: string;
}

export interface QuickMajor {
  id: string;
  num: string;
  label: string;
  heroHeadline: string;
  heroLead: string;
  query: string;
  heroImg: string;
  pillars: MajorPillar[];
}

const hw = VIBE_PORTFOLIO_CARDS.hardware;

export const QUICK_MAJORS: QuickMajor[] = [
  {
    id: 'ai',
    num: '01',
    label: 'CNTT / AI-ML',
    heroHeadline: 'Máy cho AI và khoa học dữ liệu',
    heroLead: 'Ưu tiên GPU NVIDIA RTX và RAM từ 16GB để chạy PyTorch, Docker và huấn luyện mô hình nhỏ.',
    query: 'RTX 4060',
    heroImg: hw.ecoHeroAi,
    pillars: [
      { title: 'GPU RTX 4060 8GB', body: 'Chạy CUDA và tinh chỉnh mô hình nhỏ ngay trên máy, ít phụ thuộc vào Colab.' },
      { title: 'RAM 16–32GB DDR5', body: 'Đủ để mở cùng lúc VS Code, Docker và JupyterLab.' },
      { title: 'Đã chạy thử tải nặng', body: 'Kỹ thuật viên chạy thử máy liên tục 30 phút trước khi xuất kho.' },
      { title: 'Hỗ trợ cài đặt', body: 'Hỗ trợ cài CUDA, Python và Conda trước khi giao đến KTX Khu A, B.' },
    ],
  },
  {
    id: 'se',
    num: '02',
    label: 'Kỹ thuật phần mềm',
    heroHeadline: 'Máy cho kỹ thuật phần mềm',
    heroLead: 'Ưu tiên laptop mỏng nhẹ, pin lâu, đủ mạnh cho Android Studio và IntelliJ.',
    query: 'ThinkPad',
    heroImg: hw.ecoHeroSe,
    pillars: [
      { title: 'Đồ họa Intel Arc hoặc Apple M', body: 'Xuất được nhiều màn hình ngoài, đủ cho Figma và trình giả lập di động.' },
      { title: 'RAM 16GB', body: 'Đủ cho IntelliJ IDEA, Android Studio, Node.js và cơ sở dữ liệu trên máy.' },
      { title: 'Pin đủ dùng cả ngày học', body: 'Nên chọn máy có pin khoảng 8–11 giờ để học trên giảng đường không cần sạc.' },
      { title: 'Bàn phím dễ gõ', body: 'Hành trình phím đủ sâu, gõ êm khi viết mã lâu.' },
    ],
  },
  {
    id: 'sec',
    num: '03',
    label: 'An toàn thông tin',
    heroHeadline: 'Máy cho an toàn thông tin',
    heroLead: 'Ưu tiên 32GB RAM để chạy 3–4 máy ảo cùng lúc, mô phỏng mạng và phân tích gói tin.',
    query: 'Katana',
    heroImg: hw.ecoHeroSec,
    pillars: [
      { title: 'GPU RTX 4050 6GB', body: 'Tăng tốc các bài thực hành cần GPU và phân tích dữ liệu nhật ký.' },
      { title: 'RAM 32GB DDR5', body: 'Có thể cấp 8GB RAM cho mỗi máy ảo VMware hoặc VirtualBox khi làm lab.' },
      { title: 'Tương thích Linux và WSL2', body: 'Kiểm tra kỹ driver Wi-Fi, Ethernet và ảo hóa VT-x / AMD-V để sinh viên An toàn Thông tin cài dual-boot thuận lợi.' },
      { title: 'Trả góp cho sinh viên', body: 'Trả trước 20%, 30% hoặc 50%. Đăng ký trực tuyến, không giữ giấy tờ gốc.' },
    ],
  },
  {
    id: 'creator',
    num: '04',
    label: 'Đồ họa 3D',
    heroHeadline: 'Máy cho đồ họa 3D và dựng phim',
    heroLead: 'Ưu tiên màn hình chuẩn màu và RTX 4070 cho Blender, Premiere Pro, DaVinci Resolve.',
    query: 'Creator',
    heroImg: hw.ecoHero3d,
    pillars: [
      { title: 'GPU RTX 4070 8GB', body: 'Rút ngắn thời gian render trong Blender và xuất video 4K.' },
      { title: 'RAM 32–64GB & SSD NVMe Gen4', body: 'Mở tệp thiết kế lớn trên Photoshop, After Effects và Cinema 4D ổn định hơn.' },
      { title: 'Màn hình chuẩn màu DCI-P3', body: 'Nên chọn màn phủ gần 100% DCI-P3, Delta E dưới 2 để màu in và video ít lệch.' },
      { title: 'Cổng kết nối đầy đủ', body: 'Ưu tiên máy có HDMI, USB-C xuất hình và khe thẻ nhớ.' },
    ],
  },
];

export const ECO_HOVER_STEPS = [
  {
    id: 'step-1',
    tag: 'BƯỚC 1 · TƯ VẤN',
    title: 'Chọn cấu hình theo ngành học',
    meta: 'CNTT/AI · Phần mềm · An toàn thông tin · Đồ họa 3D',
    desc: 'Chọn GPU, RAM và pin theo phần mềm bạn học.',
    img: vibeUrl('eco-step-1.jpg'),
  },
  {
    id: 'step-2',
    tag: 'BƯỚC 2 · KIỂM MÁY',
    title: 'Chạy thử 30 phút và đo nhiệt độ',
    meta: 'FurMark · Cinebench · Kiểm tra điểm chết màn hình',
    desc: 'Kỹ thuật viên ghi kết quả và số serial trước khi xuất kho.',
    img: vibeUrl('eco-step-2.jpg'),
  },
  {
    id: 'step-3',
    tag: 'BƯỚC 3 · CÀI ĐẶT',
    title: 'Cài phần mềm học tập và driver',
    meta: 'PyTorch · Docker · WSL2 · CUDA',
    desc: 'Nhận máy là học được ngay, không phải tự cài lại từ đầu.',
    img: vibeUrl('eco-step-3.jpg'),
  },
  {
    id: 'step-4',
    tag: 'BƯỚC 4 · GIAO MÁY',
    title: 'Giao đến KTX trong 2 giờ',
    meta: 'KTX Khu A · KTX Khu B · Hóa đơn PDF',
    desc: 'Bạn kiểm tra máy và số serial cùng kỹ thuật viên khi nhận hàng.',
    img: vibeUrl('eco-step-4.jpg'),
  },
];
