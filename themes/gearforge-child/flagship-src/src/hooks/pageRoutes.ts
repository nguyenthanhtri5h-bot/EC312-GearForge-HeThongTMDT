import type { DrawerKind, FilterParams, FlagshipPageMode } from '../types/gearforge';

export function getSiteBasePath(): string {
  if (typeof window === 'undefined') return '';
  const raw = window.gfFlagshipBoot?.siteUrl;
  if (!raw) return '';
  try {
    const pathname = new URL(raw, window.location.origin).pathname.replace(/\/+$/, '');
    return pathname === '/' ? '' : pathname;
  } catch {
    return '';
  }
}

export function stripSiteBasePath(pathname: string): string {
  const base = getSiteBasePath();
  if (base && (pathname === base || pathname.startsWith(base + '/'))) {
    const rest = pathname.slice(base.length);
    return rest || '/';
  }
  return pathname || '/';
}

export function detectModeFromLocation(fallback?: FlagshipPageMode): FlagshipPageMode {
  if (typeof window === 'undefined') return fallback || 'showcase';
  const p = stripSiteBasePath(window.location.pathname).replace(/\/+$/, '');
  const q = new URLSearchParams(window.location.search);
  if (p.startsWith('/shop') || p.startsWith('/product-category') || q.get('view') === 'shop' || (q.has('s') && q.get('post_type') === 'product')) return 'shop';
  if (p.startsWith('/he-sinh-thai')) return 'ecosystem';
  if (p.startsWith('/cau-hinh-mau')) return 'gallery';
  if (p.startsWith('/tra-cuu-don-hang')) return 'tracking';
  if (p.startsWith('/tra-gop')) return 'installment';
  if (p.startsWith('/so-sanh-cau-hinh')) return 'compare';
  if (p.startsWith('/gio-hang-sv')) return 'cart';
  return p === '' || p === '/index.php' ? 'showcase' : fallback || 'showcase';
}

export function resolveDrawerPageMode(kind: Exclude<DrawerKind, null>): FlagshipPageMode {
  if (kind === 'installment') return 'installment';
  if (kind === 'compare') return 'compare';
  if (kind === 'oms') return 'tracking';
  return 'cart';
}

const SHOP_TEXT_FILTERS = ['category', 'search', 'brand', 'termFilter', 'cpu', 'gpu', 'ram', 'storage', 'sort'] as const;
const SHOP_NUMBER_FILTERS = ['minPrice', 'maxPrice', 'page'] as const;

export function readShopUrl(): Partial<FilterParams> {
  const params = new URLSearchParams(window.location.search);
  const patch: Partial<FilterParams> = {};
  for (const key of SHOP_TEXT_FILTERS) {
    const value = params.get(key)?.trim();
    if (value) patch[key] = value;
  }
  for (const key of SHOP_NUMBER_FILTERS) {
    const nativeKey = { minPrice: 'min_price', maxPrice: 'max_price', page: 'paged' }[key];
    const value = Number(params.get(key) ?? params.get(nativeKey));
    if (Number.isSafeInteger(value) && value > 0) patch[key] = value;
  }
  if (params.get('inStockOnly') === '1') patch.inStockOnly = true;

  if (!patch.search) {
    const search = params.get('s')?.trim();
    if (search) patch.search = search;
  }
  if (!patch.sort) {
    const sort = params.get('orderby');
    const aliases: Record<string, string> = { price: 'price_asc', 'price-desc': 'price_desc', date: 'newest', popularity: 'popularity' };
    if (sort && aliases[sort]) patch.sort = aliases[sort];
  }
  const terms = patch.termFilter ? [patch.termFilter] : [];
  for (const [key, value] of params) {
    const attribute = key.match(/^filter_([a-z0-9-]+)$/)?.[1];
    if (!attribute || !value.trim()) continue;
    const separator = params.get('query_type_' + attribute) === 'and' ? '+' : ',';
    terms.push('pa_' + attribute + ':' + value.split(',').join(separator));
  }
  if (terms.length) patch.termFilter = terms.join(';');

  const relPath = stripSiteBasePath(window.location.pathname);
  const pathPage = relPath.match(/\/page\/(\d+)\/?$/);
  if (!patch.page && pathPage) patch.page = Number(pathPage[1]);
  const slug = relPath.replace(/\/page\/\d+\/?$/, '').match(/^\/product-category\/.*?([^/]+)\/?$/)?.[1];
  if (!patch.category && slug) patch.category = slug;
  return patch;
}

export function shopFilterQuery(patch: Partial<FilterParams> = {}): string {
  const params = new URLSearchParams();
  for (const key of SHOP_TEXT_FILTERS) {
    const value = patch[key];
    if (value && !(key === 'sort' && ['featured', 'menu_order'].includes(value))) params.set(key, value);
  }
  for (const key of SHOP_NUMBER_FILTERS) {
    const value = patch[key];
    if (value && (key !== 'page' || value > 1)) params.set(key, String(value));
  }
  if (patch.inStockOnly) params.set('inStockOnly', '1');
  return params.size ? '?' + params.toString() : '';
}

export function syncShopUrl(current: FilterParams): void {
  if (detectModeFromLocation() !== 'shop') return;
  const prefix = getSiteBasePath();
  const url = prefix + '/shop/' + shopFilterQuery(current) + window.location.hash;
  if (window.location.pathname + window.location.search + window.location.hash !== url) {
    window.history.replaceState({ pageMode: 'shop' }, '', url);
  }
}

export function resolvePageUrl(mode: FlagshipPageMode, filterPatch?: Partial<FilterParams>, hash?: string): string {
  const prefix = getSiteBasePath();
  switch (mode) {
    case 'shop':
      return prefix + '/shop/' + shopFilterQuery(filterPatch);
    case 'ecosystem':
      return prefix + '/he-sinh-thai/';
    case 'gallery':
      return prefix + '/cau-hinh-mau/';
    case 'tracking':
      return prefix + '/tra-cuu-don-hang/';
    case 'installment':
      return prefix + '/tra-gop/';
    case 'compare':
      return prefix + '/so-sanh-cau-hinh/';
    case 'cart':
      return prefix + '/gio-hang-sv/';
    default:
      return `${prefix}/${hash ? (hash.startsWith('#') ? hash : `#${hash}`) : ''}`;
  }
}
