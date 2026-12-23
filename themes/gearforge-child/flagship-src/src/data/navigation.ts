import { VIBE_PORTFOLIO_CARDS } from './vibeAssets';

export interface NavSubItem {
  label: string;
  href: string;
  category?: string;
  drawer?: 'oms' | 'installment' | 'compare';
  icon?: string;
}

export interface TopNavItem {
  id: string;
  label: string;
  href: string;
  icon: string;
  isNew?: boolean;
  isProductMega?: boolean;
  isAiPulse?: boolean;
  dropdownKey?: string;
}

export const SIMPLE_DROPDOWNS: Record<string, NavSubItem[]> = {
  ecosystem: [
    { label: 'Chọn máy theo ngành học', href: '/he-sinh-thai/', icon: VIBE_PORTFOLIO_CARDS.hardware.laptopRogRgb },
    { label: 'Quy trình kiểm máy', href: '/he-sinh-thai/', icon: VIBE_PORTFOLIO_CARDS.hardware.campusBkCad },
    { label: 'Góc máy sinh viên', href: '/cau-hinh-mau/', icon: VIBE_PORTFOLIO_CARDS.hardware.campusUitAi },
    { label: 'Tính trả góp', href: '#gf-installment', drawer: 'installment', icon: VIBE_PORTFOLIO_CARDS.hardware.galleryEsportsDesk },
  ],
  support: [
    { label: 'Tra cứu đơn hàng', href: '/tra-cuu-don-hang/' },
    { label: 'So sánh cấu hình', href: '/so-sanh-cau-hinh/', drawer: 'compare' },
    { label: 'Tính trả góp', href: '#gf-installment', drawer: 'installment' },
  ],
};

export const TOP_NAV_ITEMS: TopNavItem[] = [
  {
    id: 'catalog',
    label: 'Sản phẩm',
    href: '/shop/',
    icon: VIBE_PORTFOLIO_CARDS.hardware.laptopCreator,
    isProductMega: true,
  },
  {
    id: 'services',
    label: 'Chọn theo ngành',
    href: '/he-sinh-thai/',
    icon: VIBE_PORTFOLIO_CARDS.hardware.pcWorkstation,
    dropdownKey: 'ecosystem',
  },
  {
    id: 'gallery',
    label: 'Góc máy',
    href: '/cau-hinh-mau/',
    icon: VIBE_PORTFOLIO_CARDS.hardware.laptopGaming,
  },
  {
    id: 'oms',
    label: 'Tra cứu đơn',
    href: '/tra-cuu-don-hang/',
    icon: VIBE_PORTFOLIO_CARDS.hardware.gearPeripherals,
    dropdownKey: 'support',
  },
];
