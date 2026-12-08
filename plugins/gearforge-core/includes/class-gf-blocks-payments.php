<?php
/**
 * WooCommerce Blocks Checkout payment method integrations for GearForge gateways.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (
    class_exists(\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType::class)
    && !class_exists('GF_Blocks_Gateway_Integration')
) {
    /**
     * Shared Blocks integration wrapper for classic WC_Payment_Gateway instances.
     */
    final class GF_Blocks_Gateway_Integration extends \Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType {
        private string $gateway_id;
        private array $defaults;

        public function __construct(string $gateway_id, array $defaults = []) {
            $this->name       = $gateway_id;
            $this->gateway_id = $gateway_id;
            $this->defaults   = $defaults;
        }

        public function initialize(): void {
            $this->settings = get_option('woocommerce_' . $this->gateway_id . '_settings', []);
        }

        private function resolve_gateway(): ?\WC_Payment_Gateway {
            if (!function_exists('WC') || !WC()->payment_gateways()) {
                return null;
            }
            $gateways = WC()->payment_gateways()->payment_gateways();
            $gw       = $gateways[$this->gateway_id] ?? null;
            return ($gw instanceof \WC_Payment_Gateway) ? $gw : null;
        }

        public function is_active(): bool {
            $gw = $this->resolve_gateway();
            if (!$gw) {
                return false;
            }
            $enabled = $this->get_setting('enabled', $gw->enabled ?? 'yes');
            return filter_var($enabled, FILTER_VALIDATE_BOOLEAN);
        }

        public function get_payment_method_script_handles(): array {
            $script_path = GF_CORE_PATH . 'assets/js/gf-blocks-checkout.js';
            if (!file_exists($script_path)) {
                return [];
            }
            $handle = 'gf-blocks-checkout';
            if (!wp_script_is($handle, 'registered')) {
                wp_register_script(
                    $handle,
                    GF_CORE_URL . 'assets/js/gf-blocks-checkout.js',
                    ['wc-blocks-registry', 'wc-settings', 'wp-element', 'wp-html-entities'],
                    (string) filemtime($script_path),
                    true
                );
            }
            return [$handle];
        }

        public function get_payment_method_data(): array {
            $gw          = $this->resolve_gateway();
            $title       = $this->get_setting('title', $gw ? $gw->get_title() : ($this->defaults['title'] ?? $this->gateway_id));
            $description = $this->get_setting('description', $gw ? $gw->get_description() : ($this->defaults['description'] ?? ''));

            $data = [
                'enabled'     => $this->is_active(),
                'title'       => (string) $title,
                'description' => (string) $description,
                'supports'    => $gw ? array_values((array) $gw->supports) : ['products'],
            ];

            if ($this->gateway_id === 'gearforge_sandbox') {
                $data['providers'] = [
                    ['value' => 'VNPAY', 'label' => 'VNPay-QR / Thẻ nội địa (3D-Secure)'],
                    ['value' => 'MOMO', 'label' => 'Ví MoMo Sandbox'],
                    ['value' => 'FUNDIIN', 'label' => 'Fundiin BNPL (Mua trước trả sau)'],
                ];
            }

            if ($this->gateway_id === 'gearforge_vnpay_sandbox') {
                $configured                = class_exists('GF_VNPay_Sandbox') && GF_VNPay_Sandbox::is_configured();
                $data['isConfigured']      = $configured;
                $data['missingConfigNote'] = 'Lưu ý: Chưa cấu hình vnp_TmnCode / vnp_HashSecret trong WP Admin -> Trả góp SV -> Cấu hình VNPay.';
            }

            return $data;
        }
    }
}

final class GF_Blocks_Payments {
    private static bool $initialized = false;

    public static function init(): void {
        if (self::$initialized) {
            return;
        }
        self::$initialized = true;
        add_action('woocommerce_blocks_payment_method_type_registration', [self::class, 'register_payment_methods']);
    }

    /**
     * Register active GearForge gateways with WooCommerce Blocks PaymentMethodRegistry.
     */
    public static function register_payment_methods($payment_method_registry): void {
        if (!class_exists('GF_Blocks_Gateway_Integration') || !method_exists($payment_method_registry, 'register')) {
            return;
        }
        if (function_exists('WC') && WC()->payment_gateways()) {
            WC()->payment_gateways()->payment_gateways();
        }

        $definitions = [
            'gearforge_sandbox' => [
                'class'    => 'GF_Gateway_Sandbox_WC',
                'defaults' => [
                    'title'       => 'Thanh toán trực tuyến (VNPay / MoMo / Fundiin Sandbox 3DS)',
                    'description' => 'Chọn kênh thanh toán thử nghiệm hỗ trợ bảo mật 3D-Secure.',
                ],
            ],
            'gearforge_vnpay_sandbox' => [
                'class'    => 'GF_Gateway_VNPay_WC',
                'defaults' => [
                    'title'       => 'VNPay Sandbox Portal (Thẻ ATM NCB / VNPay-QR Test)',
                    'description' => 'Chuyển hướng sang cổng thanh toán thử nghiệm chính thức của VNPay (không trừ tiền thật).',
                ],
            ],
        ];

        foreach ($definitions as $gateway_id => $meta) {
            if (class_exists($meta['class'])) {
                $payment_method_registry->register(new GF_Blocks_Gateway_Integration($gateway_id, $meta['defaults']));
            }
        }
    }
}

GF_Blocks_Payments::init();
