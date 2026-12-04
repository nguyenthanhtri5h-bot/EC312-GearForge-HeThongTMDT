import { useEffect, useId, useRef } from 'react';
import type { FilterParams } from '../../types/gearforge';

export const PRICE_OPTIONS = [
  { label: 'Tất cả', minPrice: 0, maxPrice: 0 },
  { label: 'Dưới 20 triệu', minPrice: 0, maxPrice: 19_999_999 },
  { label: '20–30 triệu', minPrice: 20_000_000, maxPrice: 29_999_999 },
  { label: '30–50 triệu', minPrice: 30_000_000, maxPrice: 49_999_999 },
  { label: 'Từ 50 triệu', minPrice: 50_000_000, maxPrice: 0 },
];

export const FACET_GROUPS: Array<{
  key: 'cpu' | 'gpu' | 'ram' | 'storage';
  title: string;
  options: Array<{ label: string; value: string }>;
}> = [
  {
    key: 'cpu',
    title: 'CPU',
    options: [
      { label: 'Tất cả', value: '' },
      { label: 'Core i5', value: 'Core i5' },
      { label: 'Core i7/i9', value: 'Core i7/i9' },
      { label: 'Core Ultra', value: 'Core Ultra' },
      { label: 'Ryzen', value: 'Ryzen' },
      { label: 'Apple M', value: 'Apple M' },
    ],
  },
  {
    key: 'gpu',
    title: 'GPU / VGA',
    options: [
      { label: 'Tất cả', value: '' },
      { label: 'RTX 3050/4050', value: 'RTX 3050/4050' },
      { label: 'RTX 4060', value: 'RTX 4060' },
      { label: 'RTX 4070 trở lên', value: 'RTX 4070+' },
      { label: 'RTX 50 Series', value: 'RTX 50' },
      { label: 'Card tích hợp', value: 'Integrated' },
    ],
  },
  {
    key: 'ram',
    title: 'RAM',
    options: [
      { label: 'Tất cả', value: '' },
      { label: '8 GB', value: '8GB' },
      { label: '16 GB', value: '16GB' },
      { label: '32GB', value: '32GB' },
      { label: '64GB+', value: '64GB+' },
    ],
  },
  {
    key: 'storage',
    title: 'Ổ cứng',
    options: [
      { label: 'Tất cả', value: '' },
      { label: '512GB', value: '512GB' },
      { label: '1TB', value: '1TB' },
      { label: '2TB+', value: '2TB+' },
    ],
  },
];

interface Props {
  filters: FilterParams;
  onUpdate: (patch: Partial<FilterParams>) => void;
  onResetAll: () => void;
  totalProducts: number;
  loading: boolean;
}

export function ShopFilterSidebar({ filters, onUpdate, onResetAll, totalProducts, loading }: Props) {
  const panelId = useId();
  const panel = useRef<HTMLDialogElement>(null);
  useEffect(() => {
    const desktop = window.matchMedia('(min-width: 960px)');
    const closeOnDesktop = () => {
      if (desktop.matches) panel.current?.close();
    };
    desktop.addEventListener('change', closeOnDesktop);
    return () => desktop.removeEventListener('change', closeOnDesktop);
  }, []);
  const activeCount = [filters.cpu, filters.gpu, filters.ram, filters.storage,
    filters.minPrice || filters.maxPrice, filters.inStockOnly, filters.brand, filters.search, filters.termFilter,
  ].filter(Boolean).length;
  const customPrice = (filters.minPrice || filters.maxPrice) && !PRICE_OPTIONS.some(
    (option) => option.minPrice === filters.minPrice && option.maxPrice === filters.maxPrice
  );

  const clearButton = (
    <button type="button" className="gf-filter-reset" disabled={!activeCount} onClick={onResetAll}>
      Xóa bộ lọc
    </button>
  );
  const controls = (
    <>
    <div className="gf-facet-group">
      <span className="gf-facet-title">Mức giá</span>
      <div className="gf-facet-pills" role="group" aria-label="Mức giá">
        {PRICE_OPTIONS.map((opt) => {
          const active = filters.minPrice === opt.minPrice && filters.maxPrice === opt.maxPrice;
          return (
            <button
              key={opt.label}
              type="button"
              aria-pressed={active}
              className={`gf-facet-chip ${active ? (!opt.minPrice && !opt.maxPrice ? 'is-neutral-on' : 'is-active') : ''}`}
              onClick={() => {
                onUpdate({ minPrice: opt.minPrice, maxPrice: opt.maxPrice });
              }}
            >
              {opt.label}
            </button>
          );
        })}
      </div>
    </div>

    {Boolean(customPrice) && (
      <button type="button" className="gf-facet-chip is-active" onClick={() => onUpdate({ minPrice: 0, maxPrice: 0 })}>
        {filters.maxPrice ? 'Ngân sách đến ' + filters.maxPrice.toLocaleString('vi-VN') + ' đ' : 'Ngân sách tối thiểu'} ×
      </button>
    )}

    <label className="gf-facet-title">
      <input type="checkbox" checked={filters.inStockOnly} onChange={(event) => onUpdate({ inStockOnly: event.target.checked })} />
      {' '}Chỉ hiện sản phẩm còn hàng
    </label>

    {FACET_GROUPS.map((group) => {
      const current = filters[group.key] || '';
      return (
        <div key={group.key} className="gf-facet-group">
          <span className="gf-facet-title">{group.title}</span>
          <div className="gf-facet-pills" role="group" aria-label={group.title}>
            {group.options.map((opt) => {
              const active = current === opt.value;
              return (
                <button
                  key={opt.label}
                  type="button"
                  aria-pressed={active}
                  className={`gf-facet-chip ${active ? (opt.value === '' ? 'is-neutral-on' : 'is-active') : ''}`}
                  onClick={() => {
                    const nextVal = active && opt.value !== '' ? '' : opt.value;
                    onUpdate({ [group.key]: nextVal, page: 1 });
                  }}
                >
                  {opt.label}
                </button>
              );
            })}
          </div>
        </div>
      );
    })}
    </>
  );

  return (
    <aside className="gf-shop-aside" aria-label="Bộ lọc thông số chi tiết">
      <button type="button" className="gf-filter-mobile-btn" aria-haspopup="dialog" aria-controls={panelId}
        onClick={() => panel.current?.showModal()}>
        <span className="gf-filter-mobile-label">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" aria-hidden="true">
            <path d="M3 5h18M6 12h12M10 19h4" />
          </svg>
          Bộ lọc
          {activeCount > 0 && <b className="gf-filter-badge">{activeCount}</b>}
        </span>
      </button>

      <div className="gf-shop-sidebar">
        <div className="gf-sidebar-head">
          <h3>Bộ lọc cấu hình</h3>
          {clearButton}
        </div>
        {controls}
      </div>

      <dialog ref={panel} id={panelId} className="gf-filter-dialog" aria-labelledby={panelId + '-title'}>
        <div className="gf-filter-dialog-head">
          <h3 id={panelId + '-title'}>Bộ lọc</h3>
          <button type="button" className="gf-filter-close" aria-label="Đóng bộ lọc" onClick={() => panel.current?.close()}>×</button>
        </div>
        <div className="gf-filter-dialog-body">{controls}</div>
        <div className="gf-filter-dialog-footer">
          {clearButton}
          <button type="button" className="gf-filter-results" disabled={loading} onClick={() => panel.current?.close()}>
            {loading ? 'Đang cập nhật…' : 'Xem ' + totalProducts.toLocaleString('vi-VN') + ' sản phẩm'}
          </button>
        </div>
      </dialog>
    </aside>
  );
}
