import { useEffect, useRef, useState } from 'react';

const SERVICE_STEPS = [
  {
    id: 'pick',
    num: '01',
    title: 'Đặt hàng hoặc trả góp',
    detail: 'Đặt hàng ngay hoặc gửi hồ sơ trả góp bằng email .edu.vn.',
  },
  {
    id: 'verify',
    num: '02',
    title: 'Xác nhận sinh viên',
    detail: 'Kiểm tra thẻ sinh viên trực tuyến, không giữ giấy tờ gốc.',
  },
  {
    id: 'check',
    num: '03',
    title: 'Kiểm máy và gắn serial',
    detail: 'Kỹ thuật viên chạy thử 30 phút và ghi số serial vào đơn hàng.',
  },
  {
    id: 'deliver',
    num: '04',
    title: 'Giao đến KTX trong 2 giờ',
    detail: 'Giao máy tận phòng, kiểm tra cùng bạn và gửi hóa đơn PDF.',
  },
];

export function OmsPipelineSimulator() {
  const [activeIdx, setActiveIdx] = useState(0);
  const [running, setRunning] = useState(false);
  const timerRef = useRef<number | null>(null);
  const mountedRef = useRef(true);

  useEffect(() => {
    mountedRef.current = true;
    return () => {
      mountedRef.current = false;
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, []);

  const runPreview = () => {
    if (running) return;
    setRunning(true);
    setActiveIdx(0);
    const stepNext = (idx: number) => {
      if (!mountedRef.current) return;
      if (idx >= SERVICE_STEPS.length) {
        setRunning(false);
        return;
      }
      setActiveIdx(idx);
      timerRef.current = window.setTimeout(() => stepNext(idx + 1), 650);
    };
    timerRef.current = window.setTimeout(() => stepNext(1), 650);
  };

  return (
    <section className="gf-pipe" aria-label="Quy trình đặt hàng đến nhận máy KTX">
      <div className="gf-pipe__head">
        <div>
          <span className="gf-est-kicker">QUY TRÌNH GIAO NHẬN</span>
          <h3 className="gf-pipe__title">4 bước từ lúc đặt đến khi nhận máy</h3>
        </div>
        <button type="button" className="gf-pipe__btn" onClick={runPreview} disabled={running}>
          {running ? 'Đang chạy quy trình...' : 'Xem mô phỏng 4 bước →'}
        </button>
      </div>

      <div className="gf-pipe__grid">
        {SERVICE_STEPS.map((st, idx) => {
          const isActive = idx === activeIdx;
          return (
            <div
              key={st.id}
              role="button"
              tabIndex={0}
              className={`gf-pipe__step ${isActive ? 'is-active' : ''}`}
              onClick={() => setActiveIdx(idx)}
              onKeyDown={(e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                  e.preventDefault();
                  setActiveIdx(idx);
                }
              }}
            >
              <span className="gf-est-kicker" style={{ marginBottom: 4 }}>BƯỚC {st.num}</span>
              <h4>{st.title}</h4>
              <p>{st.detail}</p>
            </div>
          );
        })}
      </div>
    </section>
  );
}
