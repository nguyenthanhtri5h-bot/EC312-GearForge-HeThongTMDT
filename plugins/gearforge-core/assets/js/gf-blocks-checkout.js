/**
 * WooCommerce Blocks Checkout integration for GearForge payment gateways.
 * Registers `gearforge_sandbox` (3DS multi-channel) and `gearforge_vnpay_sandbox`
 * without requiring a separate JS build step.
 */
(function () {
  var wcBlocksRegistry = window.wc && window.wc.wcBlocksRegistry;
  var wcSettings = window.wc && window.wc.wcSettings;
  var wpElement = window.wp && window.wp.element;
  var wpHtmlEntities = window.wp && window.wp.htmlEntities;

  if (!wcBlocksRegistry || !wcSettings || !wpElement) {
    return;
  }

  var el = wpElement.createElement;
  var useState = wpElement.useState;
  var useEffect = wpElement.useEffect;
  var decodeEntities = wpHtmlEntities && wpHtmlEntities.decodeEntities
    ? wpHtmlEntities.decodeEntities
    : function (text) { return text; };

  function getGatewayData(gatewayId) {
    if (typeof wcSettings.getPaymentMethodData === 'function') {
      return wcSettings.getPaymentMethodData(gatewayId, {}) || {};
    }
    if (typeof wcSettings.getSetting === 'function') {
      return wcSettings.getSetting(gatewayId + '_data', {}) || {};
    }
    return {};
  }

  function SandboxLabel(props) {
    var PaymentMethodLabel = props.components && props.components.PaymentMethodLabel;
    if (!PaymentMethodLabel) {
      return el('span', null, props.text);
    }
    return el(PaymentMethodLabel, { text: props.text });
  }

  function Sandbox3DSContent(props) {
    var data = props.data || {};
    var providers = Array.isArray(data.providers) && data.providers.length
      ? data.providers
      : [
          { value: 'VNPAY', label: 'VNPay-QR / Thẻ nội địa (3D-Secure)' },
          { value: 'MOMO', label: 'Ví MoMo Sandbox' },
          { value: 'FUNDIIN', label: 'Fundiin BNPL (Mua trước trả sau)' }
        ];

    var stateTuple = useState(providers[0].value);
    var selectedProvider = stateTuple[0];
    var setSelectedProvider = stateTuple[1];

    var onPaymentSetup = props.eventRegistration && props.eventRegistration.onPaymentSetup;
    var responseTypes = props.emitResponse && props.emitResponse.responseTypes;

    useEffect(function () {
      if (typeof onPaymentSetup !== 'function' || !responseTypes) {
        return undefined;
      }
      var unsubscribe = onPaymentSetup(function () {
        return {
          type: responseTypes.SUCCESS,
          meta: {
            paymentMethodData: {
              gf_sandbox_provider: selectedProvider
            }
          }
        };
      });
      return unsubscribe;
    }, [onPaymentSetup, responseTypes, selectedProvider]);

    return el(
      'div',
      { className: 'gf-blocks-sandbox-box' },
      data.description ? el('p', { style: { marginBottom: '8px' } }, decodeEntities(data.description)) : null,
      el(
        'div',
        { className: 'gf-sandbox-channel-select', style: { display: 'grid', gap: '6px' } },
        providers.map(function (item) {
          return el(
            'label',
            {
              key: item.value,
              style: { display: 'flex', alignItems: 'center', gap: '8px', cursor: 'pointer', fontSize: '14px' }
            },
            el('input', {
              type: 'radio',
              name: 'gf_blocks_sandbox_provider',
              value: item.value,
              checked: selectedProvider === item.value,
              onChange: function () { setSelectedProvider(item.value); }
            }),
            el('span', null, item.label)
          );
        })
      )
    );
  }

  function VNPayPortalContent(props) {
    var data = props.data || {};
    return el(
      'div',
      { className: 'gf-blocks-vnpay-box' },
      data.description ? el('p', { style: { marginBottom: '6px' } }, decodeEntities(data.description)) : null,
      !data.isConfigured
        ? el(
            'p',
            { style: { color: '#b45309', fontSize: '12px', margin: 0 } },
            decodeEntities(
              data.missingConfigNote ||
              'Lưu ý: Chưa cấu hình vnp_TmnCode / vnp_HashSecret trong WP Admin -> Trả góp SV -> Cấu hình VNPay.'
            )
          )
        : null
    );
  }

  function registerGateway(gatewayId, ContentComponent) {
    var data = getGatewayData(gatewayId);
    if (!data || !data.enabled) {
      return;
    }
    var labelText = decodeEntities(data.title || gatewayId);
    wcBlocksRegistry.registerPaymentMethod({
      name: gatewayId,
      label: el(SandboxLabel, { text: labelText }),
      content: el(ContentComponent, { data: data }),
      edit: el(ContentComponent, { data: data }),
      canMakePayment: function () { return true; },
      ariaLabel: labelText,
      supports: {
        features: Array.isArray(data.supports) ? data.supports : ['products']
      }
    });
  }

  registerGateway('gearforge_sandbox', Sandbox3DSContent);
  registerGateway('gearforge_vnpay_sandbox', VNPayPortalContent);
})();
