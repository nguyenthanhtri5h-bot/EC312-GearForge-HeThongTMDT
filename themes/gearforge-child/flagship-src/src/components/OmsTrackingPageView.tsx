import { useEffect, useState } from 'react';
import { TRACKING_MEDIA_DATA } from '../data/subpageBandsData';
import { useGearForgeStore } from '../hooks/useGearForgeStore';
import { OmsLookupPanel } from './OmsLookupPanel';
import { RiotSubpageHero } from './RiotSubpageHero';
import { SubpageMediaBand } from './subpages/SubpageMediaBand';
import '../styles/tracking-page.css';

const OMS_SLA_FACTS = [
  { key: 'Giao tại Làng Đại học', val: 'Trong 2 giờ, KTX Khu A và B' },
  { key: 'Bảo hành', val: 'Theo số serial gắn với đơn hàng' },
  { key: 'Trả góp 0%', val: 'Kỳ hạn 3 tháng, không giữ giấy tờ gốc' },
  { key: 'Yêu cầu đổi trả, bảo hành', val: 'Gửi trực tuyến mọi lúc, xử lý 08:00–22:00' },
  { key: 'Hóa đơn', val: 'Tải PDF ngay trên trang này' },
  { key: 'Hotline', val: '1900 6868 07 · support@gearforge.vn' },
];

function getOrderIdFromUrl(): number {
  if (typeof window === 'undefined') return 542;
  const q = new URLSearchParams(window.location.search);
  const id = Number(q.get('order_id') || q.get('order') || 542);
  return Number.isFinite(id) && id > 0 ? id : 542;
}

export function OmsTrackingPageView() {
  const { navigateToPage } = useGearForgeStore();
  const initialOrderId = getOrderIdFromUrl();
  const [paidRedirect] = useState(() => {
    if (typeof window === 'undefined') return false;
    return new URLSearchParams(window.location.search).get('gf_paid') === '1';
  });

  useEffect(() => {
    if (!paidRedirect || typeof window === 'undefined') return;
    const url = new URL(window.location.href);
    if (url.searchParams.has('gf_paid')) {
      url.searchParams.delete('gf_paid');
      window.history.replaceState({}, '', `${url.pathname}${url.search}${url.hash}`);
    }
  }, [paidRedirect]);

  return (
    <main className="tc oms-track-page" id="tc-tracking">
      <RiotSubpageHero
        crumbLabel="Trang chủ / Tra cứu đơn hàng"
        kicker="Đơn hàng · Hóa đơn · Bảo hành"
        title={
          <>
            Tra cứu <span style={{ whiteSpace: 'nowrap' }}>đơn hàng</span> và{' '}
            <span style={{ whiteSpace: 'nowrap' }}>bảo hành</span>
          </>
        }
        sub="Nhập mã đơn để xem tiến độ 7 bước, tải hóa đơn hoặc gửi yêu cầu bảo hành, đổi trả."
      />

      <section className="oms-track-body">
        <div className="tc-wrap">
          <div className="oms-track-panel">
            <OmsLookupPanel initialOrderId={initialOrderId} paidRedirect={paidRedirect} />
          </div>

          <section className="oms-sla-block" aria-labelledby="oms-sla-heading">
            <p className="oms-sla-kicker">SAU KHI MUA HÀNG</p>
            <h2 id="oms-sla-heading" className="oms-sla-heading">
              Giao hàng, hóa đơn và bảo hành
            </h2>
            <div className="oms-sla-grid">
              {OMS_SLA_FACTS.map((item) => (
                <div key={item.key} className="oms-sla-row">
                  <span>{item.key}</span>
                  <strong>{item.val}</strong>
                </div>
              ))}
            </div>
          </section>
        </div>
      </section>

      <SubpageMediaBand
        kicker={TRACKING_MEDIA_DATA.kicker}
        heading={TRACKING_MEDIA_DATA.heading}
        desc={TRACKING_MEDIA_DATA.desc}
        videoSrc={TRACKING_MEDIA_DATA.videoSrc}
        posterSrc={TRACKING_MEDIA_DATA.posterSrc}
        verticalReel
        facts={TRACKING_MEDIA_DATA.facts}
        ctaLabel="Xem góc máy sinh viên"
        onCta={() => navigateToPage('gallery')}
      />
    </main>
  );
}
