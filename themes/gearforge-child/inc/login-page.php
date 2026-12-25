<?php
/**
 * Trang đăng nhập / đăng ký: một khung ở giữa, chuyển form bằng tab.
 * Khi trình duyệt tắt JavaScript, hai form vẫn hiện nối tiếp nhau.
 */

defined('ABSPATH') || exit;

function gf_is_login_page(): bool
{
    return function_exists('is_account_page') && is_account_page() && !is_user_logged_in();
}

add_action('woocommerce_before_customer_login_form', static function (): void {
    if (get_option('woocommerce_enable_myaccount_registration') !== 'yes') {
        return;
    }
    // Đăng ký lỗi thì mở lại đúng tab Đăng ký.
    $register = isset($_POST['register']); // phpcs:ignore WordPress.Security.NonceVerification
    ?>
    <div class="gf-auth-tabs" role="tablist" aria-label="Tài khoản" data-open="<?php echo $register ? 'register' : 'login'; ?>" hidden>
        <button type="button" role="tab" id="gf-tab-login" aria-controls="gf-panel-login">Đăng nhập</button>
        <button type="button" role="tab" id="gf-tab-register" aria-controls="gf-panel-register">Đăng ký</button>
    </div>
    <?php
});

add_action('woocommerce_login_form_end', static function (): void {
    if (gf_is_login_page() && get_option('woocommerce_enable_myaccount_registration') === 'yes') {
        echo '<p class="gf-auth-switch">Chưa có tài khoản? <a href="#dang-ky" data-gf-auth="register">Đăng ký ngay</a></p>';
    }
});

add_action('woocommerce_register_form_end', static function (): void {
    echo '<p class="gf-auth-switch">Đã có tài khoản? <a href="#dang-nhap" data-gf-auth="login">Đăng nhập</a></p>';
});

add_action('wp_head', static function (): void {
    if (!gf_is_login_page()) {
        return;
    }
    ?>
    <style id="gf-login-page">
    body.woocommerce-account #main:has(.gf-auth-tabs) .hero-section{display:none!important}
    body.woocommerce-account #main .woocommerce{max-width:440px!important;margin:48px auto 72px!important;padding:0 16px;box-sizing:border-box}
    body.woocommerce-account #main #customer_login{display:block!important;width:100%!important;margin:0!important;border:0!important}
    body.woocommerce-account #main #customer_login::before,body.woocommerce-account #main #customer_login::after{display:none!important}
    body.woocommerce-account #main #customer_login>div{float:none!important;width:100%!important;max-width:none!important;margin:0 0 24px!important;padding:0!important;border:0!important}
    body.woocommerce-account #main #customer_login>div[hidden]{display:none!important}
    body.woocommerce-account #main .gf-auth-tabs:not([hidden]){display:grid;grid-template-columns:1fr 1fr;border-bottom:1px solid #DFDEDC;background:#fff;border-radius:12px 12px 0 0;border:1px solid #DFDEDC;border-bottom:0;overflow:hidden}
    body.woocommerce-account #main .gf-auth-tabs button{min-height:54px;border:0;border-bottom:2px solid #DFDEDC;border-radius:0;background:#fff;color:#52525B;font:600 16px/1.2 inherit;font-family:inherit;cursor:pointer;box-shadow:none}
    body.woocommerce-account #main .gf-auth-tabs button[aria-selected=true]{color:#D13639;border-bottom-color:#D13639}
    body.woocommerce-account #main .gf-auth-tabs button:focus-visible{outline:2px solid #D13639;outline-offset:-4px}
    body.woocommerce-account #main .woocommerce form.login,body.woocommerce-account #main .woocommerce form.register{margin:0!important;padding:28px!important;background:#fff!important;border:1px solid #DFDEDC!important;border-radius:12px!important;box-sizing:border-box}
    body.woocommerce-account #main .gf-auth-on form.login,body.woocommerce-account #main .gf-auth-on form.register{border-top:0!important;border-radius:0 0 12px 12px!important}
    body.woocommerce-account #main .gf-auth-on #customer_login h2{display:none}
    body.woocommerce-account #main form.login .form-row,body.woocommerce-account #main form.register .form-row{float:none;width:100%;margin:0 0 18px;padding:0}
    body.woocommerce-account #main form.login label,body.woocommerce-account #main form.register label{font-size:14px;margin-bottom:6px}
    body.woocommerce-account #main form.login input.input-text,body.woocommerce-account #main form.register input.input-text{width:100%;min-height:48px;font-size:16px}
    body.woocommerce-account #main .woocommerce-form-login__rememberme{display:flex;align-items:center;gap:8px;margin:0 0 16px!important}
    body.woocommerce-account #main form.login button[type=submit],body.woocommerce-account #main form.register button[type=submit]{display:block;width:100%!important;float:none;min-height:48px;margin:0!important;font-size:16px}
    body.woocommerce-account #main .lost_password{margin:0 0 4px;text-align:center;font-size:14px}
    body.woocommerce-account #main .gf-auth-switch{margin:16px 0 0;padding-top:16px;border-top:1px solid #EEEDEA;text-align:center;font-size:14px;color:#52525B}
    body.woocommerce-account #main .gf-auth-switch a{color:#D13639;font-weight:600}
    </style>
    <?php
});

add_action('wp_footer', static function (): void {
    if (!gf_is_login_page()) {
        return;
    }
    ?>
    <script id="gf-login-tabs">
    (function () {
        var bar = document.querySelector('.gf-auth-tabs');
        var cols = document.querySelectorAll('#customer_login > div');
        if (!bar || cols.length !== 2) return;
        var names = ['login', 'register'];
        var tabs = bar.querySelectorAll('button');
        function open(name, focus) {
            names.forEach(function (n, i) {
                var on = n === name;
                tabs[i].setAttribute('aria-selected', on ? 'true' : 'false');
                tabs[i].tabIndex = on ? 0 : -1;
                cols[i].hidden = !on;
                if (on && focus === 'field') {
                    var f = cols[i].querySelector('input.input-text');
                    if (f) f.focus();
                }
                if (on && focus === 'tab') tabs[i].focus();
            });
        }
        names.forEach(function (n, i) {
            cols[i].id = 'gf-panel-' + n;
            cols[i].setAttribute('role', 'tabpanel');
            cols[i].setAttribute('aria-labelledby', 'gf-tab-' + n);
            tabs[i].addEventListener('click', function () { open(n); });
            tabs[i].addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') open(names[1 - i], 'tab');
            });
        });
        document.querySelectorAll('[data-gf-auth]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                open(a.getAttribute('data-gf-auth'), 'field');
            });
        });
        bar.parentElement.classList.add('gf-auth-on');
        bar.hidden = false;
        open(location.hash === '#dang-ky' ? 'register' : bar.dataset.open);
    })();
    </script>
    <?php
});

// Thông báo đăng nhập, đăng ký. Sai tên hay sai mật khẩu đều báo như nhau để không lộ tài khoản nào đang tồn tại.
add_filter('gettext', static function (string $translated, string $text): string {
    static $map = null;
    if ($map === null) {
        $wrong = '<strong>Lỗi:</strong> Tên đăng nhập, email hoặc mật khẩu không đúng.';
        $map = [
            '<strong>Error:</strong> The username <strong>%s</strong> is not registered on this site. If you are unsure of your username, try your email address instead.' => $wrong,
            '<strong>Error:</strong> The password you entered for the username %s is incorrect.' => $wrong,
            '<strong>Error:</strong> The password you entered for the email address %s is incorrect.' => $wrong,
            'Unknown email address. Check again or try your username.' => $wrong,
            '<strong>Error:</strong> The password field is empty.' => '<strong>Lỗi:</strong> Vui lòng nhập mật khẩu.',
            'Lost your password?' => 'Quên mật khẩu?',
            'Error:' => 'Lỗi:',
            'Username is required.' => 'Vui lòng nhập tên đăng nhập hoặc email.',
            'Please provide a valid email address.' => 'Vui lòng nhập email hợp lệ.',
            'An account is already registered with %s. Please log in or use a different email address.' => 'Email %s đã có tài khoản. Hãy đăng nhập hoặc dùng email khác.',
            'Please enter an account password.' => 'Vui lòng nhập mật khẩu.',
            'Please enter a stronger password.' => 'Hãy đặt mật khẩu mạnh hơn.',
        ];
    }
    return is_admin() ? $translated : ($map[$text] ?? $translated);
}, 30, 2);

add_filter('gettext_with_context', static function (string $translated, string $text, string $context): string {
    if ($context !== 'password strength' || is_admin()) {
        return $translated;
    }
    return [
        'Password strength unknown' => 'Chưa rõ độ mạnh',
        'Very weak' => 'Rất yếu',
        'Weak' => 'Yếu',
        'Medium' => 'Khá',
        'Strong' => 'Mạnh',
    ][$text] ?? $translated;
}, 30, 3);

add_filter('password_hint', static fn(string $hint): string => is_admin() ? $hint : 'Gợi ý: dùng ít nhất 12 ký tự, có chữ hoa, chữ thường, số và ký hiệu.');
