import { useState } from 'react';
import { useGearForgeStore } from '../hooks/useGearForgeStore';
import { OmsLookupPanel } from './OmsLookupPanel';
import '../styles/contact-section.css';

type TabKey = 'support' | 'installment' | 'build';

export function ContactSection() {
  const { boot, setChatOpen, openDrawer, navigateToPage } = useGearForgeStore();
  const [tab, setTab] = useState<TabKey>('support');
  const [name, setName] = useState('');
  const [contact, setContact] = useState('');
  const [details, setDetails] = useState('');
  const [statusMsg, setStatusMsg] = useState<{ ok: boolean; text: string } | null>(null);
  const [sending, setSending] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setStatusMsg(null);
    if (!name.trim() || !contact.trim()) {
      setStatusMsg({ ok: false, text: 'Vui lòng điền họ tên và email / SĐT.' });
      return;
    }
    setSending(true);
    try {
      const url = tab === 'installment'
        ? `${boot.restUrl}/installment/apply`
        : `${boot.restUrl}/support-request`;
      const payload = tab === 'installment'
        ? { product_id: boot.products[0]?.id || 0, full_name: name, contact_info: contact, notes: details }
        : { request_type: tab, full_name: name, contact_info: contact, message: details };
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          ...(boot.restNonce ? { 'X-WP-Nonce': boot.restNonce } : {}),
        },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (res.ok && json) {
        setStatusMsg({ ok: true, text: json.message || 'Đã nhận yêu cầu. GearForge sẽ liên hệ lại với bạn.' });
        setDetails('');
      } else {
        setStatusMsg({ ok: false, text: json?.message || 'Gửi thất bại, vui lòng thử lại hoặc gọi 1900 6868 07.' });
      }
    } catch {
      setStatusMsg({ ok: false, text: 'Không kết nối được máy chủ. Vui lòng thử lại.' });
    } finally {
      setSending(false);
    }
  };

  return (
    <section id="gf-oms-contact" className="contact-box-footer" aria-labelledby="gf-contact-heading">
      <div className="tc-wrap">
        <div className="contact-box-wrap">
          <div className="contact-box-ctn">
            <div className="contact-box-content">
              <p className="contact-kicker">HỖ TRỢ KHÁCH HÀNG</p>
              <h2 id="gf-contact-heading" className="contact-title">
                Tra cứu đơn, trả góp và bảo hành
              </h2>
              <p className="contact-sub">
                Nhập mã đơn để xem tiến độ, tải hóa đơn hoặc gửi yêu cầu bảo hành.
              </p>

              <div className="contact-facts">
                <div className="contact-fact-row">
                  <span>Giờ hỗ trợ tại KTX Khu A, B</span>
                  <strong>08:00 – 22:00 (T2 – CN)</strong>
                </div>
                <div className="contact-fact-row">
                  <span>Giao hàng tại Làng Đại học</span>
                  <strong>Trong 2 giờ</strong>
                </div>
                <div className="contact-fact-row">
                  <span>Hotline và email</span>
                  <strong>1900 6868 07 · support@gearforge.vn</strong>
                </div>
              </div>

              <div className="contact-link-stack">
                <a
                  href="/tra-cuu-don-hang/"
                  className="contact-link-btn"
                  onClick={(e) => {
                    e.preventDefault();
                    navigateToPage('tracking');
                  }}
                >
                  Mở trang tra cứu đơn hàng &rarr;
                </a>
                <button type="button" className="contact-link-btn" onClick={() => setChatOpen(true)}>
                  Hỏi trợ lý AI &rarr;
                </button>
              </div>
            </div>

            <div className="contact-box-form" id="id-form-contact">
              <div className="wrap">
                <div className="form-tab" role="tablist" aria-label="Chức năng hỗ trợ">
                  <button
                    type="button"
                    role="tab"
                    aria-selected={tab === 'support'}
                    className={`tab-btn ${tab === 'support' ? 'active' : ''}`}
                    onClick={() => setTab('support')}
                  >
                    Đơn hàng, bảo hành
                  </button>
                  <button
                    type="button"
                    role="tab"
                    aria-selected={tab === 'installment'}
                    className={`tab-btn ${tab === 'installment' ? 'active' : ''}`}
                    onClick={() => setTab('installment')}
                  >
                    Trả góp 0%
                  </button>
                  <button
                    type="button"
                    role="tab"
                    aria-selected={tab === 'build'}
                    className={`tab-btn ${tab === 'build' ? 'active' : ''}`}
                    onClick={() => setTab('build')}
                  >
                    Tư vấn PC
                  </button>
                </div>

                {tab === 'support' ? (
                  <OmsLookupPanel initialOrderId={542} compact />
                ) : (
                  <form className="gf-flat-form" onSubmit={(e) => void handleSubmit(e)}>
                    <div className="gf-flat-grid-2">
                      <label className="gf-flat-field">
                        <span className="gf-flat-label">Họ và tên</span>
                        <input
                          type="text"
                          className="gf-flat-input"
                          placeholder="Ví dụ: Nguyễn Minh Khoa"
                          value={name}
                          onChange={(e) => setName(e.target.value)}
                          required
                        />
                      </label>
                      <label className="gf-flat-field">
                        <span className="gf-flat-label">Email .edu.vn hoặc SĐT</span>
                        <input
                          type="text"
                          className="gf-flat-input"
                          placeholder="mssv@gm.uit.edu.vn / 09xx"
                          value={contact}
                          onChange={(e) => setContact(e.target.value)}
                          required
                        />
                      </label>
                    </div>
                    <label className="gf-flat-field">
                      <span className="gf-flat-label">
                        {tab === 'installment' ? 'Máy bạn muốn trả góp' : 'Ngân sách và nhu cầu'}
                      </span>
                      <textarea
                        className="gf-flat-input gf-flat-textarea"
                        placeholder={tab === 'installment' ? 'VD: Lenovo IdeaPad Slim 3, trả trước 30%' : 'VD: PC làm đồ họa, khoảng 25 triệu'}
                        value={details}
                        onChange={(e) => setDetails(e.target.value)}
                      />
                    </label>
                    {statusMsg && (
                      <div className={`gf-flat-msg ${statusMsg.ok ? 'is-ok' : 'is-err'}`}>
                        {statusMsg.text}
                      </div>
                    )}
                    <button type="submit" className="gf-flat-submit" disabled={sending}>
                      {sending ? 'Đang gửi...' : tab === 'installment' ? 'Gửi yêu cầu trả góp' : 'Gửi yêu cầu tư vấn'}
                    </button>
                    {tab === 'installment' && (
                      <button
                        type="button"
                        className="contact-link-btn"
                        onClick={() => openDrawer('installment', boot.products[0]?.id)}
                      >
                        Hoặc tự tính khoản góp &rarr;
                      </button>
                    )}
                  </form>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
