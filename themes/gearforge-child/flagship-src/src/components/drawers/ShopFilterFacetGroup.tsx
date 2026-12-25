import { useState } from 'react';
import type { DynamicFacetGroup, FilterParams } from '../../types/gearforge';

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
      { label: 'Core i3', value: 'Core i3' },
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
      { label: 'Radeon RX', value: 'Radeon RX' },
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
      { label: '256GB', value: '256GB' },
      { label: '512GB', value: '512GB' },
      { label: '1TB', value: '1TB' },
      { label: '2TB+', value: '2TB+' },
    ],
  },
];

interface DynamicFacetListProps {
  regularFacets: DynamicFacetGroup[];
  hasSubtypeGroup: boolean;
  termMap: Record<string, string[]>;
  filters: FilterParams;
  onToggleDynamicTerm: (taxonomy: string, slug: string) => void;
  onUpdate: (patch: Partial<FilterParams>) => void;
}

export function ShopFilterFacetGroup({
  regularFacets,
  hasSubtypeGroup,
  termMap,
  filters,
  onToggleDynamicTerm,
  onUpdate,
}: DynamicFacetListProps) {
  const [expandedGroups, setExpandedGroups] = useState<Record<string, boolean>>({});

  if (regularFacets.length > 0 || hasSubtypeGroup) {
    return (
      <>
        {regularFacets.map((group) => {
          const selected = termMap[group.taxonomy] || [];
          const isExpanded = Boolean(expandedGroups[group.taxonomy]);
          const limit = 8;
          const visibleOptions =
            isExpanded || group.options.length <= limit ? group.options : group.options.slice(0, limit);
          const hiddenCount = group.options.length - visibleOptions.length;

          return (
            <div key={group.taxonomy} className="gf-facet-group">
              <span className="gf-facet-title">{group.label}</span>
              <div className="gf-facet-pills" role="group" aria-label={group.label}>
                <button
                  type="button"
                  aria-pressed={selected.length === 0}
                  className={`gf-facet-chip ${selected.length === 0 ? 'is-neutral-on' : ''}`}
                  onClick={() => onToggleDynamicTerm(group.taxonomy, '')}
                >
                  Tất cả
                </button>
                {visibleOptions.map((opt) => {
                  const active = selected.includes(opt.slug);
                  return (
                    <button
                      key={opt.slug}
                      type="button"
                      aria-pressed={active}
                      className={`gf-facet-chip ${active ? 'is-active' : ''}`}
                      onClick={() => onToggleDynamicTerm(group.taxonomy, opt.slug)}
                    >
                      {opt.name} ({opt.count})
                    </button>
                  );
                })}
                {group.options.length > limit && (
                  <button
                    type="button"
                    className="gf-facet-chip"
                    onClick={() => setExpandedGroups((prev) => ({ ...prev, [group.taxonomy]: !isExpanded }))}
                  >
                    {isExpanded ? 'Thu gọn' : `Xem thêm (${hiddenCount})`}
                  </button>
                )}
              </div>
            </div>
          );
        })}
      </>
    );
  }

  return (
    <>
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
}
