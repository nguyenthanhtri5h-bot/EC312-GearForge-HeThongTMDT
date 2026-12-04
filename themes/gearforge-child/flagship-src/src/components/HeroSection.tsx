import { useRef, useState } from 'react';
import { VIBE_VIDEOS } from '../data/vibeAssets';
import { useGearForgeStore } from '../hooks/useGearForgeStore';
import { useHeroAnimation } from '../hooks/useHeroAnimation';
import { useHeroVideoPreview } from '../hooks/useHeroVideoPreview';

function HeroBackgroundVideo() {
  const [playing, setPlaying] = useState(false);

  return (
    <video
      autoPlay
      muted
      loop
      playsInline
      preload="metadata"
      className={playing ? 'is-ready' : ''}
      onPlaying={() => setPlaying(true)}
      onError={() => setPlaying(false)}
      src={VIBE_VIDEOS.heroRiotPreview}
    />
  );
}

export function HeroSection() {
  const { setVideoModalSrc, navigateToPage, openDrawer } = useGearForgeStore();
  const heroRef = useRef<HTMLElement>(null);
  const showVideoPreview = useHeroVideoPreview();
  useHeroAnimation(heroRef);

  return (
    <section
      id="top"
      ref={heroRef}
      className="tc-hero gf-riot-hero"
      data-hero=""
      aria-labelledby="tc-h1"
    >
      <div className="gf-hero-bg" aria-hidden="true">
        <picture>
          <source media="(max-width: 768px)" srcSet={VIBE_VIDEOS.posterHeroMobile} />
          <img
            src={VIBE_VIDEOS.posterHeroRiot}
            alt=""
            fetchPriority="high"
            className="gf-hero-poster-img"
          />
        </picture>
        {showVideoPreview && <HeroBackgroundVideo />}
        <div className="gf-hero-top-scrim" />
        <div className="gf-hero-bottom-scrim" />
      </div>

      <div className="gf-hero-bottom-stack">
        <span className="gf-hero-eyebrow">GEARFORGE · ĐHQG-HCM</span>
        <h1 id="tc-h1" className="gf-hero-title">
          Laptop &amp; PC hiệu năng cao cho sinh viên
        </h1>
        <p className="gf-hero-proof">Giao đến ký túc xá trong 2 giờ. Tra cứu bảo hành bằng số sê-ri.</p>
        <div className="gf-hero-bottom-bar">
          <button
            type="button"
            className="gf-hero-mini-play"
            aria-label="Xem video giới thiệu"
            title="Xem video giới thiệu"
            onClick={() => setVideoModalSrc(VIBE_VIDEOS.heroRiotCinematic)}
          >
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M8 5v14l11-7z" />
            </svg>
          </button>
          <button
            type="button"
            className="gf-hero-cta-primary"
            onClick={() => navigateToPage('shop')}
          >
            Xem sản phẩm
          </button>
          <button
            type="button"
            className="gf-hero-cta-secondary"
            onClick={() => openDrawer('installment')}
          >
            Tính trả góp
          </button>
        </div>
      </div>
    </section>
  );
}
