import { SHOP_BRANCH_CARDS, SHOP_MEDIA_DATA } from '../data/subpageBandsData';
import { useGearForgeStore } from '../hooks/useGearForgeStore';
import { CatalogSection } from './CatalogSection';
import { RiotSubpageHero } from './RiotSubpageHero';
import { SubpageCardsBand } from './subpages/SubpageCardsBand';
import { SubpageMediaBand } from './subpages/SubpageMediaBand';
import './drawers/drawers-extra.css';

const SHOP_TABS = [
  { label: 'TẤT CẢ', slug: '', matches: [''] },
  { label: 'LAPTOP GAMING', slug: 'laptop-gaming', matches: ['laptop-gaming', 'gaming'] },
  { label: 'ULTRABOOK & ĐỒ HỌA', slug: 'laptop-ultrabook', matches: ['laptop-ultrabook', 'ultrabook', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien', 'creator', 'dev'] },
  { label: 'PC WORKSTATION', slug: 'pc-workstation', matches: ['pc-workstation', 'workstation', 'pc-nguyen-bo', 'pc', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong'] },
  { label: 'LINH KIỆN PC', slug: 'linh-kien', matches: ['linh-kien', 'cpu', 'ram', 'vga'] },
  { label: 'GEAR & PHỤ KIỆN', slug: 'gear', matches: ['gear', 'phu-kien', 'accessories', 'ban-phim', 'chuot-may-tinh', 'chuot', 'lot-chuot'] },
];

export function ShopPageView() {
  const { openDrawer, fetchCatalog, filters, navigateToPage } = useGearForgeStore();
  const currentCat = filters.category || '';
  const activeParent = SHOP_TABS.find((t) => t.matches.includes(currentCat))?.slug || '';
  const selectCategory = (slug: string) => {
    void fetchCatalog({
      category: slug,
      termFilter: '',
      cpu: '',
      ram: '',
      gpu: '',
      storage: '',
      brand: '',
      page: 1,
    });
  };

  return (
    <main className="tc gf-shop-page" id="tc-shop">
      <RiotSubpageHero
        crumbLabel="Trang chủ / Sản phẩm"
        title="Laptop, PC và phụ kiện"
        action={
          <button
            type="button"
            className="gf-shop-hero-cta"
            onClick={() => openDrawer('installment')}
          >
            Tính trả góp
          </button>
        }
      >
        <div className="gf-shop-tabs" role="tablist" aria-label="Danh mục chính">
          {SHOP_TABS.map((t) => {
            const isOn = activeParent === t.slug;
            return (
              <button
                key={t.label}
                type="button"
                role="tab"
                aria-selected={isOn}
                className={`gf-shop-tab ${isOn ? 'is-active' : ''}`}
                onClick={() => selectCategory(t.slug)}
              >
                {t.label}
              </button>
            );
          })}
        </div>
      </RiotSubpageHero>

      <div className="gf-shop-body">
        <CatalogSection hideCategoryTabs />
      </div>

      <SubpageMediaBand
        kicker={SHOP_MEDIA_DATA.kicker}
        heading={SHOP_MEDIA_DATA.heading}
        desc={SHOP_MEDIA_DATA.desc}
        videoSrc={SHOP_MEDIA_DATA.videoSrc}
        posterSrc={SHOP_MEDIA_DATA.posterSrc}
        facts={SHOP_MEDIA_DATA.facts}
        ctaLabel="Chọn máy theo ngành học"
        onCta={() => navigateToPage('ecosystem')}
      />

      <SubpageCardsBand
        kicker="CHỌN NHANH THEO NHÓM NGÀNH ĐHQG"
        heading="Chọn máy theo ngành học"
        cards={SHOP_BRANCH_CARDS.map((b) => ({
          id: b.id,
          tag: b.tag,
          title: b.title,
          img: b.img,
          onClick: () => {
            void fetchCatalog({ category: b.category, page: 1 });
            window.scrollTo({ top: 0, behavior: 'smooth' });
          },
        }))}
      />
    </main>
  );
}
