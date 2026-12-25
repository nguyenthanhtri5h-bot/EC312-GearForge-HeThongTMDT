import { useEffect, useState, type FormEvent } from 'react';
import { formatVnd, useGearForgeStore } from '../../hooks/useGearForgeStore';
import type { OmsOrder } from '../../types/gearforge';
import { OmsRmaList, type RmaEntry } from './OmsRmaList';

export function OmsWarrantyCard({ order }: { order: OmsOrder }) {
  const { boot } = useGearForgeStore();
  const serialList = order.serials || [];
  const firstSn = serialList[0]?.serial_number || '';

  const hasSerial = serialList.length > 0;
  const pdfUrl = order.invoiceUrl?.includes('gf_download_invoice_pdf') ? order.invoiceUrl : '';

  const [serialNumber, setSerialNumber] = useState(firstSn);
  const [requestType, setRequestType] = useState<'WARRANTY' | 'EXCHANGE' | 'RETURN'>('WARRANTY');
  const [reason, setReason] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [rmaFeedback, setRmaFeedback] = useState<{ ok: boolean; text: string } | null>(null);
  const [rmaHistory, setRmaHistory] = useState<RmaEntry[]>([]);
  const [showInvoice, setShowInvoice] = useState(false);

  const loadRmaStatus = async (orderId: number) => {
    if (!boot.user.loggedIn) {
      setRmaHistory([]);
      return;
    }
    try {
      const res = await fetch(`${boot.restUrl}/rma-status/${orderId}`, {
        credentials: 'same-origin',
        headers: boot.restNonce ? { 'X-WP-Nonce': boot.restNonce } : undefined,
      });
      if (res.ok) {
        const json = await res.json();
        setRmaHistory(Array.isArray(json?.requests) ? (json.requests as RmaEntry[]) : []);
      }
    } catch { /* silent */ }
  };

  useEffect(() => {
    setSerialNumber(firstSn);
    setRmaFeedback(null);
    setShowInvoice(false);
    void loadRmaStatus(order.orderId);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [order.orderId, firstSn]);

  const handleWarrantySubmit = async (e: FormEvent) => {
    e.preventDefault();
    if ((hasSerial && !serialNumber.trim()) || !reason.trim() || submitting) return;

    if (!boot.ajaxUrl) {
      setRmaFeedback({
        ok: true,
        text: `Đã tiếp nhận yêu cầu hỗ trợ cho đơn #${order.orderId}.`,
      });
      setReason('');
      return;
    }

    setSubmitting(true);
    setRmaFeedback(null);
    try {
      const payload = {
        order_id: order.orderId,
        request_type: requestType,
        serial_number: serialNumber.trim(),
        reason: reason.trim(),
      };
      let res = await fetch(`${boot.restUrl}/rma-request`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          ...(boot.restNonce ? { 'X-WP-Nonce': boot.restNonce } : {}),
        },
        body: JSON.stringify(payload),
      });
      if (res.status === 404) {
        res = await fetch(`${boot.restUrl}/warranty/request`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            ...(boot.restNonce ? { 'X-WP-Nonce': boot.restNonce } : {}),
          },
          body: new URLSearchParams({
            order_id: String(order.orderId),
            serial_number: serialNumber.trim(),
            reason: reason.trim(),
          }).toString(),
        });
      }
      const json = await res.json();
      if (res.ok) {
        setRmaFeedback({ ok: true, text: json?.message || 'Đã tiếp nhận yêu cầu bảo hành / đổi trả.' });
        setReason('');
        void loadRmaStatus(order.orderId);
      } else {
        setRmaFeedback({
          ok: false,
          text: json?.error || json?.message || 'Vui lòng đăng nhập bằng tài khoản đặt đơn để gửi yêu cầu.',
        });
      }
    } catch {
      setRmaFeedback({ ok: false, text: 'Không kết nối được máy chủ. Vui lòng thử lại.' });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <>
      <div style={{ display: 'flex', flexWrap: 'wrap', gap: 6, alignItems: 'center' }}>
        <span style={{ fontSize: 12, fontWeight: 700, color: '#475569' }}>Số serial bảo hành:</span>
        {hasSerial ? (
          serialList.map((sn) => (
            <button
              key={sn.serial_number}
              type="button"
              className="gf-oms-chip-btn"
              onClick={() => setSerialNumber(sn.serial_number)}
              title="Chọn số serial này để gửi bảo hành"
            >
              {sn.serial_number}
            </button>
          ))
        ) : (
          <span style={{ fontSize: 12.5, color: '#52525B' }}>Chưa gắn, sẽ có khi máy xuất kho</span>
        )}
        <button
          type="button"
          className="gf-oms-chip-btn"
          style={{ marginLeft: 'auto', color: '#D13639', borderBottomColor: '#D13639' }}
          onClick={() => setShowInvoice((v) => !v)}
        >
          {showInvoice ? 'Ẩn hóa đơn' : 'Xem hóa đơn'}
        </button>
      </div>

      {showInvoice && (
        <div className="gf-oms-tvan-box" role="region" aria-label="Thông tin hóa đơn">
          <div>
            <strong>Hóa đơn bán hàng</strong> · Đơn <code>#{order.orderId}</code> · MST{' '}
            <code>0318202607</code>
          </div>
          <div style={{ marginTop: 4 }}>
            Tổng thanh toán: <strong>{formatVnd(order.total)}</strong> · Số serial:{' '}
            {hasSerial ? <code>{serialList.map((sn) => sn.serial_number).join(', ')}</code> : 'chưa gắn'}
          </div>
          {pdfUrl && (
            <div style={{ marginTop: 6 }}>
              <a
                href={pdfUrl}
                target="_blank"
                rel="noopener noreferrer"
                style={{ color: '#D13639', fontWeight: 700, textDecoration: 'underline' }}
              >
                Mở hóa đơn PDF →
              </a>
            </div>
          )}
        </div>
      )}

      <form className="gf-oms-rma-form" onSubmit={(e) => void handleWarrantySubmit(e)}>
        <div className="gf-oms-rma-row">
          <label className="gf-oms-rma-field">
            <span className="gf-oms-rma-label">Loại yêu cầu</span>
            <select
              aria-label="Loại yêu cầu"
              className="gf-oms-rma-control"
              value={requestType}
              onChange={(e) => setRequestType(e.target.value as 'WARRANTY' | 'EXCHANGE' | 'RETURN')}
            >
              <option value="WARRANTY">Bảo hành</option>
              <option value="EXCHANGE">Đổi máy mới</option>
              <option value="RETURN">Hoàn trả</option>
            </select>
          </label>
          <label className="gf-oms-rma-field">
            <span className="gf-oms-rma-label">Số serial</span>
            <input
              type="text"
              className="gf-oms-rma-control is-mono"
              value={serialNumber}
              onChange={(e) => setSerialNumber(e.target.value)}
              placeholder={hasSerial ? 'VD: SN-GF-E2E-542' : 'Đơn chưa có số serial'}
              required={hasSerial}
            />
          </label>
        </div>
        <label className="gf-oms-rma-field">
          <span className="gf-oms-rma-label">Mô tả tình trạng máy</span>
          <input
            type="text"
            className="gf-oms-rma-control"
            value={reason}
            onChange={(e) => setReason(e.target.value)}
            placeholder="VD: Màn hình chớp khi cắm sạc"
            required
          />
        </label>
        <button type="submit" className="gf-oms-btn" disabled={submitting}>
          {submitting ? 'Đang gửi...' : 'Gửi yêu cầu'}
        </button>
      </form>

      {rmaFeedback && (
        <div
          role="status"
          style={{
            padding: '8px 10px',
            borderRadius: 9,
            fontSize: 12.5,
            fontWeight: 700,
            background: rmaFeedback.ok ? '#ecfdf5' : '#fef2f2',
            color: rmaFeedback.ok ? '#047857' : '#b91c1c',
          }}
        >
          {rmaFeedback.text}
        </div>
      )}

      <OmsRmaList entries={rmaHistory} />
    </>
  );
}
