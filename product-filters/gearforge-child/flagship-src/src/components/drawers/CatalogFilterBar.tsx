import type { DynamicFacetGroup, FilterParams } from '../../types/gearforge';
import { FACET_GROUPS, PRICE_OPTIONS, parseTermFilterMap, serializeTermFilterMap } from './ShopFilterSidebar';

const CATEGORY_TABS = [
  { key: '', label: 'Tất cả', aliases: [''] },
  { key: 'laptop-gaming', label: 'Laptop Gaming', aliases: ['laptop-gaming', 'gaming'] },
  { key: 'laptop-ultrabook', label: 'Ultrabook & Đồ họa', aliases: ['laptop-ultrabook', 'ultrabook', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien', 'creator', 'dev'] },
  { key: 'pc-workstation', label: 'PC Workstation', aliases: ['pc-workstation', 'workstation', 'pc-nguyen-bo', 'pc', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong'] },
  { key: 'linh-kien', label: 'Linh kiện PC', aliases: ['linh-kien', 'cpu', 'ram', 'vga'] },
  { key: 'gear', label: 'Gear & Phụ kiện', aliases: ['gear', 'phu-kien', 'accessories', 'ban-phim', 'chuot-may-tinh', 'chuot', 'lot-chuot'] },
];

const BRANDS = [
  { id: '', label: 'Tất cả hãng' },
  { id: 'asus', label: 'ASUS' },
  { id: 'lenovo', label: 'Lenovo' },
  { id: 'msi', label: 'MSI' },
  { id: 'acer', label: 'Acer' },
  { id: 'hp', label: 'HP' },
  { id: 'apple', label: 'Apple' },
  { id: 'dell', label: 'Dell' },
  { id: 'gigabyte', label: 'Gigabyte' },
  { id: 'intel', label: 'Intel' },
  { id: 'amd', label: 'AMD' },
  { id: 'kingston', label: 'Kingston' },
  { id: 'corsair', label: 'Corsair' },
  { id: 'logitech', label: 'Logitech' },
  { id: 'razer', label: 'Razer' },
  { id: 'aula', label: 'Aula' },
  { id: 'inphic', label: 'Inphic' },
  { id: 'asrock', label: 'ASRock' },
];

interface Props {
  filters: FilterParams;
  facets?: DynamicFacetGroup[];
  searchInput: string;
  totalProducts: number;
  hideCategoryTabs?: boolean;
  onSearchChange: (val: string) => void;
  onUpdate: (patch: Partial<FilterParams>) => void;
}

export function CatalogFilterBar({
  filters,
  facets = [],
  searchInput,
  totalProducts,
  hideCategoryTabs = false,
  onSearchChange,
  onUpdate,
}: Props) {
  const hasBrandFacet = facets.some((g) => g.taxonomy === 'pa_thuong-hieu' || g.taxonomy === 'pa_hang-san-xuat');
  const termMap = parseTermFilterMap(filters.termFilter);

  const activeSpecs: { label: string; clear: Partial<FilterParams> }[] = FACET_GROUPS.flatMap(({ key, title, options }) => {
    const value = filters[key];
    if (!value) return [];
    const label = options.find((option) => option.value === value)?.label ?? value;
    return [{ label: title + ' · ' + label, clear: { [key]: '' } }];
  });

  for (const [taxonomy, slugs] of Object.entries(termMap)) {
    const group = facets.find((g) => g.taxonomy === taxonomy);
    const groupLabel = group?.label ?? taxonomy.replace(/^pa_/, '').replace(/-/g, ' ');
    for (const slug of slugs) {
      const optName = group?.options.find((o) => o.slug === slug)?.name ?? slug.replace(/-/g, ' ');
      const nextMap: Record<string, string[]> = { ...termMap };
      const rem = (nextMap[taxonomy] || []).filter((s) => s !== slug);
      if (rem.length > 0) nextMap[taxonomy] = rem;
      else delete nextMap[taxonomy];
      activeSpecs.push({
        label: `${groupLabel} · ${optName}`,
        clear: { termFilter: serializeTermFilterMap(nextMap), page: 1 },
      });
    }
  }

  const subtypeGroup = facets.find((g) => g.taxonomy.startsWith('__subtype_'));
  if (subtypeGroup) {
    const parentCatSlug = subtypeGroup.taxonomy.replace('__subtype_', '');
    const selectedSubtype = subtypeGroup.options.find(
      (opt) => opt.slug === filters.category || (opt.slug === 'chuot-may-tinh' && filters.category === 'chuot')
    );
    if (selectedSubtype) {
      activeSpecs.unshift({
        label: `${subtypeGroup.label} · ${selectedSubtype.name}`,
        clear: { category: parentCatSlug, termFilter: '', brand: '', page: 1 },
      });
    }
  }

  const activeBrand = BRANDS.find((brand) => brand.id === filters.brand);
  const activePrice = PRICE_OPTIONS.find((option) => option.minPrice === filters.minPrice && option.maxPrice === filters.maxPrice);
  if (filters.minPrice || filters.maxPrice) {
    const format = (price: number) => price.toLocaleString('vi-VN') + ' đ';
    const budget = [filters.minPrice ? 'Từ ' + format(filters.minPrice) : '', filters.maxPrice ? 'Đến ' + format(filters.maxPrice) : ''].filter(Boolean).join(' · ');
    activeSpecs.unshift({ label: activePrice?.label ?? budget, clear: { minPrice: 0, maxPrice: 0, page: 1 } });
  }
  if (filters.inStockOnly) activeSpecs.push({ label: 'Còn hàng', clear: { inStockOnly: false, page: 1 } });

  return (
    <div className="gf-cat-bar" role="search" aria-label="Tìm kiếm và thẻ thương hiệu">
      {!hideCategoryTabs && (
        <div className="gf-cat-pills" role="tablist" aria-label="Phân loại chính">
          {CATEGORY_TABS.map((tab) => {
            const active = tab.aliases.includes(filters.category);
            return (
              <button
                key={tab.key || 'all'}
                type="button"
                role="tab"
                aria-selected={active}
                className={`gf-cat-pill ${active ? 'is-active' : ''}`}
                onClick={() => {
                  onSearchChange('');
                  onUpdate({ category: tab.key, search: '', termFilter: '', cpu: '', ram: '', gpu: '', storage: '', brand: '', page: 1 });
                }}
              >
                {tab.label}
              </button>
            );
          })}
        </div>
      )}

      {!hasBrandFacet && (
        <div className="gf-brand-chip-row" role="group" aria-label="Thương hiệu">
          {BRANDS.map((chip) => {
            const active = filters.brand === chip.id;
            return (
              <button
                key={chip.id}
                type="button"
                aria-pressed={active}
                className={`gf-mini-pill ${active ? 'is-active' : ''}`}
                onClick={() => onUpdate({ brand: active ? '' : chip.id, page: 1 })}
              >
                {chip.label}
              </button>
            );
          })}
        </div>
      )}

      {(activeSpecs.length > 0 || filters.brand) && (
        <div className={'gf-brand-chip-row' + (!activeSpecs.length && activeBrand ? ' gf-brand-mobile-active' : '')}
          role="group" aria-label="Bộ lọc đang áp dụng">
          {filters.brand && (
            <button type="button" className={'gf-mini-pill is-active' + (activeBrand ? ' gf-brand-mobile-active' : '')}
              aria-label={'Bỏ lọc hãng ' + (activeBrand?.label ?? filters.brand)}
              onClick={() => onUpdate({ brand: '', page: 1 })}>
              {activeBrand?.label ?? filters.brand.replace(/-/g, ' ')} <span aria-hidden="true">×</span>
            </button>
          )}
          {activeSpecs.map(({ label, clear }) => (
            <button key={label} type="button" className="gf-mini-pill is-active" aria-label={'Bỏ lọc ' + label} onClick={() => onUpdate(clear)}>
              {label} <span aria-hidden="true">×</span>
            </button>
          ))}
        </div>
      )}

      <div className="gf-search-count-row">
        <div className="gf-search-field-wrap">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
          </svg>
          <input
            type="search"
            className="gf-cat-input"
            aria-label="Tìm theo tên máy, CPU, GPU, linh kiện"
            placeholder="Tìm ASUS ROG, Lenovo Legion, MacBook, RTX 4060, RAM DDR5..."
            value={searchInput}
            onChange={(e) => onSearchChange(e.target.value)}
          />
        </div>
        <span className="gf-cat-count" aria-live="polite">
          Tìm thấy <strong>{totalProducts}</strong> sản phẩm
        </span>
      </div>
    </div>
  );
}
