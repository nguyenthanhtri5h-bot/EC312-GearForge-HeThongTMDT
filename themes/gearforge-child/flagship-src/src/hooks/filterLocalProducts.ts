import type { FilterParams, GearForgeProduct } from '../types/gearforge';

export function filterLocalProducts(list: GearForgeProduct[], next: FilterParams): GearForgeProduct[] {
  const normalize = (text: string) => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f®™�]/g, '').replace(/đ/g, 'd');
  const words = normalize(next.search.trim()).split(/\s+/).filter(Boolean);
  const compact = (text: string) => normalize(text).replace(/\s+/g, '');
  const matches = (actual: string, value: string, groups: Record<string, RegExp> = {}) => {
    if (!value || value === 'all') return true;
    const normalized = normalize(actual);
    const pattern = groups[normalize(value)];
    return pattern ? pattern.test(normalized) : compact(actual).includes(compact(value));
  };
  const matchesCapacity = (actual: string, value: string): boolean => {
    if (!value || value === 'all') return true;
    const target = normalize(value).match(/^(\d+)\s*(gb|tb)(\+)?$/);
    if (!target) return matches(actual, value);
    const expected = Number(target[1]) * (target[2] === 'tb' ? 1024 : 1);
    for (const installed of normalize(actual).matchAll(/\b(?:(\d+)\s*x\s*)?(\d+)\s*(gb|tb)\b/g)) {
      const capacity = Number(installed[1] || 1) * Number(installed[2]) * (installed[3] === 'tb' ? 1024 : 1);
      if (target[3] ? capacity >= expected : capacity === expected) return true;
    }
    return false;
  };
  const catAliases: Record<string, string[]> = {
    laptop: ['laptop-2', 'laptop', 'laptop-gaming', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien'],
    'laptop-2': ['laptop-2', 'laptop', 'laptop-gaming', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien'],
    'laptop-gaming': ['laptop-gaming'],
    gaming: ['laptop-gaming'],
    'laptop-ultrabook': ['laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien'],
    ultrabook: ['laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien'],
    'pc-workstation': ['pc', 'pc-nguyen-bo', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong', 'pc-van-phong-do-hoa'],
    workstation: ['pc', 'pc-nguyen-bo', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong', 'pc-van-phong-do-hoa'],
    'linh-kien': ['linh-kien', 'cpu', 'ram', 'vga', 'ram-ssd'],
    gear: ['gear', 'phu-kien', 'ban-phim', 'chuot-may-tinh', 'chuot', 'lot-chuot', 'ban-phim-co', 'chuot-gaming', 'tai-nghe', 'balo-de-tan-nhiet'],
  };
  const filtered = list.filter((p) => {
    const blob = normalize([p.name, p.category, ...Object.values(p.specs).flat()].join(' '));
    if (!words.every((word) => blob.includes(word))) return false;
    if (next.brand) {
      const tokens = blob.split(/[^a-z0-9]+/);
      if (!tokens.includes(next.brand) && !(next.brand === 'apple' && tokens.includes('macbook'))) return false;
    }
    if (next.inStockOnly && p.stockStatus !== 'instock') return false;
    if (next.category) {
      const targets = catAliases[next.category] || [next.category];
      if (!targets.includes(p.categorySlug)) return false;
    }
    if (!matches(p.specs.cpu ?? '', next.cpu, {
      'core i3': /\b(?:core\s*3|(?:core\s*)?i3)(?!\d)/,
      'core i5': /\b(?:core\s*5|(?:core\s*)?i5)(?!\d)/,
      'core i7/i9': /\b(?:core\s*[79]|(?:core\s*)?i[79])(?!\d)/,
      'apple m': /\b(?:apple\s*)?m\d+\b/,
    })) return false;
    const gpu = normalize(p.specs.gpu ?? '');
    if (next.gpu.toLowerCase() === 'integrated' && /\b(?:rtx|gtx|radeon\s*rx|rx\s*\d{4}|arc\s*[ab]\d{3})\b/.test(gpu)) return false;
    if (!matches(gpu, next.gpu, {
      integrated: /\b(?:integrated|onboard|uhd|iris|radeon\s+(?:graphics|[678]\d0m)|intel\s+(?:uhd|iris|graphics)|tich hop|apple)\b/,
      'rtx 3050/4050': /\brtx\s*(?:3050|4050)\b/,
      'rtx 4070+': /\brtx\s*[45]0[789]0\b/,
      'rtx 50': /\brtx\s*50[5-9]0\b/,
      'radeon rx': /\b(?:radeon\s*rx|rx\s*\d{4})\b/,
    })) return false;
    if (!matchesCapacity(p.specs.ram ?? '', next.ram)) return false;
    if (!matchesCapacity(p.specs.storage ?? '', next.storage)) return false;
    return p.price >= next.minPrice && (next.maxPrice === 0 || p.price <= next.maxPrice);
  });
  return [...filtered].sort((a, b) => {
    if (next.sort === 'price_asc') return a.price - b.price;
    if (next.sort === 'price_desc') return b.price - a.price;
    if (next.sort === 'newest') return b.id - a.id;
    return 0;
  });
}
