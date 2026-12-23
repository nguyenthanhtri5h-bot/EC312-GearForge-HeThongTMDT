<?php
if (!defined('ABSPATH') || !class_exists('WC_Payment_Gateway') || class_exists('GF_Gateway_VNPay_WC')) {
    return;
}

class GF_Gateway_VNPay_WC extends WC_Payment_Gateway {
    public function __construct() {
        $this->id                 = 'gearforge_vnpay_sandbox';
        $this->method_title       = 'VNPay Sandbox Portal (sandbox.vnpayment.vn)';
        $this->method_description = 'Cổng VNPay Sandbox 2.1.0 tách riêng (chuyển hướng sang sandbox.vnpayment.vn, dùng thẻ test NCB & OTP 123456).';
        $this->has_fields         = true;

        $this->init_form_fields();
        $this->init_settings();

        $this->title       = $this->get_option('title', 'VNPay Sandbox Portal (Thẻ ATM NCB / VNPay-QR Test)');
        $this->description = $this->get_option('description', 'Chuyển hướng sang cổng thanh toán thử nghiệm chính thức của VNPay (không trừ tiền thật).');
        $this->enabled     = $this->get_option('enabled', 'yes');

        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }

    public function init_form_fields(): void {
        $this->form_fields = [
            'enabled' => [
                'title'   => 'Kích hoạt',
                'type'    => 'checkbox',
                'label'   => 'Bật cổng VNPay Sandbox Portal (tách riêng với Sandbox 3DS nội bộ)',
                'default' => 'yes',
            ],
            'title' => [
                'title'   => 'Tiêu đề hiển thị',
                'type'    => 'text',
                'default' => 'VNPay Sandbox Portal (Thẻ ATM NCB / VNPay-QR Test)',
            ],
        ];
    }

    public function payment_fields(): void {
        if ($this->description) {
            echo '<p>' . esc_html($this->description) . '</p>';
        }
        if (!GF_VNPay_Sandbox::is_configured()) {
            echo '<p style="color:#b45309;font-size:12px;"><em>Lưu ý: Chưa cấu hình vnp_TmnCode / vnp_HashSecret trong WP Admin &rarr; Trả góp SV &rarr; Cấu hình VNPay.</em></p>';
        }
    }

    public function validate_fields(): bool {
        if (!GF_VNPay_Sandbox::is_configured()) {
            if (function_exists('wc_add_notice')) {
                wc_add_notice(
                    'VNPay Sandbox Portal chưa được cấu hình vnp_TmnCode / vnp_HashSecret trong WP Admin -> Trả góp SV -> Cấu hình VNPay. Vui lòng chọn cổng Sandbox 3DS nội bộ.',
                    'error'
                );
            }
            return false;
        }
        return true;
    }

    public function process_payment($order_id): array {
        $order = wc_get_order($order_id);
        if (!$order) {
            return ['result' => 'fail'];
        }
        $session = GF_Payment_Sandbox::create_sandbox_payment_session((int) $order_id, 'vnpay_portal', 'full');
        if (is_wp_error($session)) {
            if (function_exists('wc_add_notice')) {
                wc_add_notice($session->get_error_message(), 'error');
            }
            return ['result' => 'fail'];
        }
        $order->update_meta_data('_gf_sandbox_provider', 'VNPAY_PORTAL');
        $order->update_status('pending', 'Chờ thanh toán qua VNPay Sandbox Portal (2.1.0).');
        $order->save();
        if (function_exists('WC') && WC()->cart) {
            WC()->cart->empty_cart();
        }
        return [
            'result'   => 'success',
            'redirect' => $session,
        ];
    }
}
