/**
 * SMCstylus Google Captcha – view/frontend/web/js/component-mixin.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
define(['jquery', 'SMCstylus_GoogleCaptcha/js/runtime', 'Magento_ReCaptchaFrontendUi/js/registry'], function ($, runtime, registry) {
    'use strict';
    return function (Component) {
        return Component.extend({
            _loadApi: function () { if (!this.settings || !this.settings.smc) { return this._super(); } },
            renderReCaptcha: function () {
                if (!this.settings || !this.settings.smc) { return this._super(); }
                var self = this;
                Promise.resolve().then(function () { return runtime.eligible(self.settings); }).then(function (needed) {
                    var wrapper = document.getElementById(self.getReCaptchaId() + '-wrapper');
                    if (!needed) {
                        if (wrapper) { wrapper.hidden = true; $(wrapper).find('input').prop('disabled', true); $(wrapper).closest('form').find('#send2').prop('disabled', false); }
                        return;
                    }
                    if (!runtime.prepare(wrapper, self.settings)) { return; }
                    return runtime.load().then(function () { self.initCaptcha(); });
                }).catch(function () { runtime.error(document.getElementById(self.getReCaptchaId() + '-wrapper'), self.settings.technicalMessage); });
            },
            initCaptcha: function () {
                if (!this.settings || !this.settings.smc) { return this._super(); }
                if (this.captchaInitialized) { return; }
                var self = this, id = this.getReCaptchaId(), wrapper = $('#' + id + '-wrapper');
                var element = wrapper.find('.g-recaptcha').attr('id', id)[0];
                if (!element) { return; }
                var parameters = $.extend({}, this.settings.rendering, {
                    callback: function (token) { runtime.clear(wrapper[0]); self.reCaptchaCallback(token); self.validateReCaptcha(true); },
                    'expired-callback': function () { self.smcClear(); self.validateReCaptcha(false); },
                    'error-callback': function () {
                        self.smcClear();
                        runtime.error(wrapper[0], self.settings.technicalMessage);
                    }
                });
                // Render the visible Google badge directly, without a second widget or polling.
                var widgetId = window.grecaptcha.render(element, parameters);
                this.captchaInitialized = true;
                this.initParentForm(wrapper.parents('form'), widgetId);
                registry.ids.push(id); registry.captchaList.push(widgetId); registry.tokenFields.push(this.tokenField);
            },
            smcClear: function () {
                this.smcBusy = false;
                if (this.tokenField) { this.tokenField.value = ''; }
            },
            validateReCaptcha: function (state) {
                if (!this.settings || !this.settings.smc) { return this._super(state); }
                return $('#' + this.getReCaptchaId() + '-wrapper').find('.required-captcha').prop('checked', state);
            },
            initParentForm: function (form, widgetId) {
                if (!this.settings || !this.settings.smc) { return this._super(form, widgetId); }
                this.smcWidget = widgetId;
                if (!form.length) { return; }
                var self = this;
                this.$parentForm = form;
                // A named "token" field would overwrite Magento's password-reset token.
                this.tokenField = $('<input type="hidden">').appendTo(form)[0];
                form.on('submit.smcCaptcha', function (event) {
                    if (self.tokenField.value) {
                        setTimeout(function () { self.smcClear(); window.grecaptcha.reset(widgetId); }, 0);
                        return;
                    }
                    event.preventDefault(); event.stopImmediatePropagation();
                    if (self.smcBusy || (form.data('validator') && !form.valid())) { return; }
                    if (!self.getIsInvisibleRecaptcha()) {
                        runtime.error(document.getElementById(self.getReCaptchaId() + '-wrapper'), self.settings.errorMessage);
                        return;
                    }
                    self.smcBusy = true;
                    window.grecaptcha.reset(widgetId);
                    window.grecaptcha.execute(widgetId, {action: self.settings.rendering.action});
                });
                // Magento AJAX forms bind their submit listener before the CAPTCHA component.
                var listeners = $._data(form[0], 'events').submit;
                listeners.unshift(listeners.pop());
                form.find('#send2').prop('disabled', false);
            },
            reCaptchaCallback: function (token) {
                if (!this.settings || !this.settings.smc) { return this._super(token); }
                this.smcBusy = false;
                if (this.tokenField) { this.tokenField.value = token; }
                this.validateReCaptcha(true);
                if (this.getIsInvisibleRecaptcha() && this.$parentForm) { this.$parentForm.submit(); }
            }
        });
    };
});
