/**
 * SMCstylus Google Captcha – view/frontend/requirejs-config.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
var config = {config: {mixins: {
    'Magento_ReCaptchaFrontendUi/js/reCaptcha': {'SMCstylus_GoogleCaptcha/js/component-mixin': true},
    'Magento_ReCaptchaWebapiUi/js/webapiReCaptcha': {'SMCstylus_GoogleCaptcha/js/webapi-mixin': true}
}}};
