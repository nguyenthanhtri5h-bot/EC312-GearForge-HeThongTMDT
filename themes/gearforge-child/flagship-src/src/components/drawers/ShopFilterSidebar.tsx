import { useEffect, useId, useRef } from 'react';
import type { DynamicFacetGroup, FilterParams } from '../../types/gearforge';
import { FACET_GROUPS, PRICE_OPTIONS, ShopFilterFacetGroup } from './ShopFilterFacetGroup';

export { FACET_GROUPS, PRICE_OPTIONS };

export function parseTermFilterMap(termFilter: string): Record<string, string[]> {
  const map: Record<string, string[]> = {};
  for (const entry of (termFilter || '').split(';')) {
    const idx = entry.indexOf(':');
    if (idx <= 0) continue;
    const tax = entry.slice(0, idx).trim();
    const raw = entry.slice(idx + 1).trim();
    if (!tax || !raw) continue;
    const slugs = raw.split(/[,+]/).map((s) => s.trim()).filter(Boolean);
    if (slugs.length > 0) map[tax] = slugs;
  }
  return map;
}

export function serializeTermFilterMap(map: Record<string, string[]>): string {
  return Object.entries(map)
    .filter(([, slugs]) => slugs.length > 0)
    .map(([tax, slugs]) => `${tax}:${slugs.join(',')}`)
    .join(';');
}

interface Props {
  filters: FilterParams;
  facets?: DynamicFacetGroup[];
  scopeLabel?: string;
  onUpdate: (patch: Partial<FilterParams>) => void;
  onResetAll: () => void;
  totalProducts: number;
  loading: boolean;
}

export function ShopFilterSidebar({
  filters,
  facets = [],
  scopeLabel = 'cấu hình',
  onUpdate,
  onResetAll,
  totalProducts,
  loading,
}: Props) {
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

  const termMap = parseTermFilterMap(filters.termFilter);
  const selectedTermCount = Object.values(termMap).reduce((sum, arr) => sum + arr.length, 0);
  const activeCount =
    [
      filters.cpu,
      filters.gpu,
      filters.ram,
      filters.storage,
      filters.minPrice || filters.maxPrice,
      filters.inStockOnly,
      filters.brand,
      filters.search,
    ].filter(Boolean).length + selectedTermCount;

  const customPrice =
    (filters.minPrice || filters.maxPrice) &&
    !PRICE_OPTIONS.some((option) => option.minPrice === filters.minPrice && option.maxPrice === filters.maxPrice);

  const subtypeGroup = facets.find((g) => g.taxonomy.startsWith('__subtype_'));
  const regularFacets = facets.filter((g) => !g.taxonomy.startsWith('__subtype_'));
  const parentCatSlug = subtypeGroup ? subtypeGroup.taxonomy.replace('__subtype_', '') : '';
  const currentCat = filters.category || '';
  const isParentAllSelected = Boolean(
    subtypeGroup &&
      (currentCat === parentCatSlug ||
        (parentCatSlug === 'gear' && (currentCat === 'phu-kien' || currentCat === 'accessories')))
  );

  const toggleDynamicTerm = (taxonomy: string, slug: string) => {
    const nextMap: Record<string, string[]> = { ...termMap };
    if (slug === '') {
      delete nextMap[taxonomy];
    } else {
      const current = new Set(nextMap[taxonomy] || []);
      if (current.has(slug)) current.delete(slug);
      else current.add(slug);
      if (current.size === 0) delete nextMap[taxonomy];
      else nextMap[taxonomy] = Array.from(current);
    }
    onUpdate({ termFilter: serializeTermFilterMap(nextMap), page: 1 });
  };

  const resetSubtype = (category: string) =>
    onUpdate({ category, termFilter: '', brand: '', cpu: '', ram: '', gpu: '', storage: '', page: 1 });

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
                onClick={() => onUpdate({ minPrice: opt.minPrice, maxPrice: opt.maxPrice, page: 1 })}
              >
                {opt.label}
              </button>
            );
          })}
        </div>
      </div>

      {Boolean(customPrice) && (
        <button type="button" className="gf-facet-chip is-active" onClick={() => onUpdate({ minPrice: 0, maxPrice: 0, page: 1 })}>
          {filters.maxPrice ? 'Ngân sách đến ' + filters.maxPrice.toLocaleString('vi-VN') + ' đ' : 'Ngân sách tối thiểu'} ×
        </button>
      )}

      {subtypeGroup && (
        <div className="gf-facet-group">
          <span className="gf-facet-title">{subtypeGroup.label}</span>
          <div className="gf-facet-pills" role="group" aria-label={subtypeGroup.label}>
            <button
              type="button"
              aria-pressed={isParentAllSelected}
              className={`gf-facet-chip ${isParentAllSelected ? 'is-neutral-on' : ''}`}
              onClick={() => resetSubtype(parentCatSlug)}
            >
              Tất cả
            </button>
            {subtypeGroup.options.map((opt) => {
              const active = currentCat === opt.slug || (opt.slug === 'chuot-may-tinh' && currentCat === 'chuot');
              return (
                <button
                  key={opt.slug}
                  type="button"
                  aria-pressed={active}
                  className={`gf-facet-chip ${active ? 'is-active' : ''}`}
                  onClick={() => resetSubtype(active ? parentCatSlug : opt.slug)}
                >
                  {opt.name} ({opt.count})
                </button>
              );
            })}
          </div>
        </div>
      )}

      <label className="gf-facet-title">
        <input
          type="checkbox"
          checked={filters.inStockOnly}
          onChange={(event) => onUpdate({ inStockOnly: event.target.checked, page: 1 })}
        />{' '}
        Chỉ hiện sản phẩm còn hàng
      </label>

      <ShopFilterFacetGroup
        regularFacets={regularFacets}
        hasSubtypeGroup={Boolean(subtypeGroup)}
        termMap={termMap}
        filters={filters}
        onToggleDynamicTerm={toggleDynamicTerm}
        onUpdate={onUpdate}
      />
    </>
  );

  return (
    <aside className="gf-shop-aside" aria-label="Bộ lọc thông số chi tiết">
      <button
        type="button"
        className="gf-filter-mobile-btn"
        aria-haspopup="dialog"
        aria-controls={panelId}
        onClick={() => panel.current?.showModal()}
      >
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
          <h3>Bộ lọc {scopeLabel}</h3>
          {clearButton}
        </div>
        {controls}
      </div>

      <dialog ref={panel} id={panelId} className="gf-filter-dialog" aria-labelledby={panelId + '-title'}>
        <div className="gf-filter-dialog-head">
          <h3 id={panelId + '-title'}>Bộ lọc {scopeLabel}</h3>
          <button type="button" className="gf-filter-close" aria-label="Đóng bộ lọc" onClick={() => panel.current?.close()}>
            ×
          </button>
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
