/**
 * SMCstylus Google Captcha – view/frontend/web/js/webapi-mixin.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
define(['Magento_ReCaptchaWebapiUi/js/webapiReCaptchaRegistry'], function (registry) {
    'use strict';
    return function (Component) {
        return Component.extend({
            smcClear: function () {
                this._super();
                if (!this.settings || !this.settings.smc) { return; }
                var id = this.getReCaptchaId();
                // Reject a waiting checkout through its ordinary validation-error response.
                if (typeof registry._listeners[id] === 'function') { registry._listeners[id](''); }
                delete registry.tokens[id]; registry.removeListener(id);
            },
            initParentForm: function (form, widgetId) {
                this._super(form, widgetId);
                if (!this.settings || !this.settings.smc) { return; }
                this.smcWidget = widgetId;
                var self = this;
                if (this.getIsInvisibleRecaptcha() && !this.autoTrigger) {
                    registry.triggers[this.getReCaptchaId()] = function () {
                        window.grecaptcha.reset(widgetId);
                        window.grecaptcha.execute(widgetId, {action: self.settings.rendering.action});
                    };
                }
            },
            reCaptchaCallback: function (token) {
                if (!this.settings || !this.settings.smc) { return this._super(token); }
                var self = this, id = this.getReCaptchaId(), consumed = typeof registry._listeners[id] === 'function';
                this._super(token);
                // addListener treats an existing empty token as ready; remove it altogether.
                delete registry.tokens[id]; registry.removeListener(id);
                if (consumed && this.smcWidget !== undefined) {
                    setTimeout(function () { window.grecaptcha.reset(self.smcWidget); self.validateReCaptcha(false); }, 0);
                }
            }
        });
    };
});
