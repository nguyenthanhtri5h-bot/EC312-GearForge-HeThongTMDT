import type { GearForgeProduct } from '../../types/gearforge';

export interface CardSpecItem {
  kind: 'cpu' | 'gpu' | 'ram' | 'extra' | 'screen';
  label: string;
  title: string;
}

function cleanRaw(val: string | undefined): string {
  return (val || '')
    .replace(/[®™]/g, '')
    .replace(/\s*\([^)]*\)/g, '')
    .trim();
}

function formatCpu(val: string | undefined): string {
  const clean = cleanRaw(val);
  if (!clean || clean === 'Đang cập nhật') return '';
  const ultra = clean.match(/Core\s*Ultra\s*([579])(?:\s*processor)?\s*[- ]?(\d{3}[A-Z]*)/i);
  if (ultra) return `Ultra ${ultra[1]} ${ultra[2]}`;
  const intel = clean.match(/(?:Intel\s*Core\s*)?(i[3579]|Core\s*[3579])(?:\s*processor)?\s*[- ]?(\d{3,5}[A-Z]*)/i);
  if (intel) return `${intel[1].replace(/^Core\s*/i, 'Core ')}-${intel[2]}`.replace(/\s+/g, ' ');
  const ryzen = clean.match(/Ryzen\s*(?:AI\s*(?:Max\+?\s*)?)?([3579])\s*[- ]?(\d{3,4}[A-Z]*)/i);
  if (ryzen) return `R${ryzen[1]}-${ryzen[2]}`;
  const apple = clean.match(/M[1-6](?:\s*(?:Pro|Max))?/i);
  if (apple) return apple[0];
  return clean.replace(/^CPU\s+(AMD|Intel)\s+/i, '').slice(0, 18);
}

function formatGpu(val: string | undefined): string {
  const clean = cleanRaw(val);
  if (!clean || clean === 'Đang cập nhật') return '';
  const rtx = clean.match(/(?:RTX|GTX)\s*\d{4}(?:\s*(?:Ti|SUPER|4GB|6GB|8GB|12GB|16GB))?/i);
  if (rtx) return rtx[0].replace(/\s+/g, ' ');
  const rx = clean.match(/(?:Radeon\s*)?(RX\s*\d{3,4}[A-Z]*|\d{3}M)/i);
  if (rx) return rx[1].startsWith('RX') ? rx[1] : `Radeon ${rx[1]}`;
  if (/arc/i.test(clean)) return 'Intel Arc';
  if (/tích hợp|iris|uhd|graphics|onboard/i.test(clean)) return 'Card tích hợp';
  return clean.slice(0, 18);
}

function formatRam(val: string | undefined): string {
  const clean = cleanRaw(val);
  if (!clean || clean === 'Đang cập nhật') return '';
  const ram = clean.match(/(\d+\s*GB)(?:\s*(LPDDR[45]X?|DDR[45]))?/i);
  if (ram) return `${ram[1].replace(/\s+/g, '')}${ram[2] ? ` ${ram[2].toUpperCase()}` : ''}`;
  return clean.slice(0, 18);
}

function formatStorage(val: string | undefined, screen: string | undefined): string {
  const clean = cleanRaw(val || screen);
  if (!clean || clean === 'Đang cập nhật') return '';
  const ssd = clean.match(/(\d+\s*(?:GB|TB))/i);
  if (ssd) return `${ssd[1].replace(/\s+/g, '')} SSD`;
  return clean.slice(0, 18);
}

function formatScreenOrBoard(val: string | undefined, isPc: boolean): string {
  const clean = cleanRaw(val).replace(/\\,/g, ',');
  if (!clean || clean === 'Đang cập nhật') return '';
  if (isPc) {
    const mb = clean.match(/\b([BHXZ]\d{3}[A-Z]?)\b/i);
    if (mb) return `Main ${mb[1].toUpperCase()}`;
    return clean.replace(/^Mainboard\s+/i, 'Main ').slice(0, 26);
  }
  const size = clean.match(/(\d{2}(?:\.\d)?)\s*(?:inch|")/i);
  const hz = clean.match(/(\d{2,3}\s*Hz)/i);
  const panel = clean.match(/(OLED|IPS|FHD|QHD|WUXGA|2\.8K|4K|Retina)/i);
  if (size) {
    return `${size[1]}"${panel ? ` ${panel[1].toUpperCase()}` : ''}${hz ? ` ${hz[1].replace(/\s+/g, '')}` : ''}`.trim();
  }
  return clean.slice(0, 26);
}

export function extractCardSpecs(product: GearForgeProduct): CardSpecItem[] {
  const slug = (product.categorySlug || '').toLowerCase();
  const isGear = ['gear', 'chuot', 'ban-phim', 'lot-chuot', 'phu-kien'].some((k) => slug.includes(k));
  const isComponent = ['linh-kien', 'cpu', 'ram', 'vga'].some((k) => slug.includes(k));
  const isPc = slug === 'pc' || slug.startsWith('pc-');
  const details = (product.specs.details || []).filter((d) => d && d.trim() !== '');

  if (isGear || isComponent) {
    const main = isComponent ? cleanRaw(product.specs.cpu || product.specs.gpu || product.specs.ram) : '';
    const labels = [...new Set([main, ...details].filter(Boolean))];
    const kinds = ['cpu', 'gpu', 'ram', 'extra'] as const;
    return (labels.length > 0 ? labels : [product.category])
      .slice(0, kinds.length)
      .map((text, i) => ({ kind: kinds[i], label: text.slice(0, 18), title: text }));
  }

  const screenLabel = formatScreenOrBoard(product.specs.screen, isPc);
  // Ô nào thiếu dữ liệu thì ẩn, không điền thông số giả định.
  const cells: CardSpecItem[] = [
    { kind: 'cpu', label: formatCpu(product.specs.cpu), title: product.specs.cpu || 'CPU' },
    { kind: 'gpu', label: formatGpu(product.specs.gpu), title: product.specs.gpu || 'GPU' },
    { kind: 'ram', label: formatRam(product.specs.ram), title: product.specs.ram || 'RAM' },
    { kind: 'extra', label: formatStorage(product.specs.storage, product.specs.screen), title: product.specs.storage || 'Lưu trữ' },
    { kind: 'screen', label: screenLabel, title: product.specs.screen || screenLabel },
  ];
  return cells.filter((cell) => cell.label !== '');
}
