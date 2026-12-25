# Bàn giao Role 2 — Ngô Trọng Đạt

- Tám sơ đồ hoàn chỉnh trong [diagrams/](diagrams/), mỗi hình có tệp Draw.io và PNG.
- Log QA và hai ảnh kiểm tra miền email trên VPS trong [logs/](logs/).
- ZIP minh chứng TC-01 nằm trong [PR #6](https://github.com/nguyenthanhtri5h-bot/EC312-GearForge-HeThongTMDT/pull/6).
- [Bản nháp Role 2 trên Drive](https://docs.google.com/document/d/1tnijLIX8nyQ5a9XXZaKP8y5VyfTLJcRY/edit) gồm đặc tả UC-05, kiến trúc Docker, mục 5.2.3, mục 5.3.2 và Phụ lục B.

## Trạng thái kiểm thử

| Ca | Kết quả |
|---|---|
| TC-01 | PASS. Import đủ 590 sản phẩm và đối chiếu sáu mẫu. |
| TC-02 | FAIL. Bộ lọc đúng kết quả nhưng phản hồi 3.049 ms, vượt ngưỡng 3.000 ms. |
| TC-11 | Một phần. Docker QA có log API qua ba bước. VPS đơn #850 đã xác nhận `SUBMITTED` trên giao diện. Còn thiếu ảnh sau L1 và L2. |
| TC-14 | Một phần. Sandbox nội bộ đã ghi nhận thanh toán trả trước và Query DR. Còn thiếu IPN của cùng giao dịch. |

Tổng kết mục 5.3.2 gồm 13 PASS, 1 FAIL và 2 Một phần.
