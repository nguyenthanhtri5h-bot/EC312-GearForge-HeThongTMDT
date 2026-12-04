import { SHOP_BRANCH_CARDS, SHOP_MEDIA_DATA } from '../data/subpageBandsData';
import { useGearForgeStore } from '../hooks/useGearForgeStore';
import { CatalogSection } from './CatalogSection';
import { RiotSubpageHero } from './RiotSubpageHero';
import { SubpageCardsBand } from './subpages/SubpageCardsBand';
import { SubpageMediaBand } from './subpages/SubpageMediaBand';
import './drawers/drawers-extra.css';

const SHOP_TABS = [
  { label: 'TẤT CẢ', slug: '' },
  { label: 'LAPTOP GAMING', slug: 'laptop-gaming' },
  { label: 'ULTRABOOK & ĐỒ HỌA', slug: 'laptop-ultrabook' },
  { label: 'PC WORKSTATION', slug: 'pc-workstation' },
  { label: 'LINH KIỆN PC', slug: 'linh-kien' },
  { label: 'GEAR & PHỤ KIỆN', slug: 'gear' },
];

export function ShopPageView() {
  const { openDrawer, fetchCatalog, filters, navigateToPage } = useGearForgeStore();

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
            const isOn = (filters.category || '') === t.slug;
            return (
              <button
                key={t.label}
                type="button"
                role="tab"
                aria-selected={isOn}
                className={`gf-shop-tab ${isOn ? 'is-active' : ''}`}
                onClick={() => void fetchCatalog({ category: t.slug, page: 1 })}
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
