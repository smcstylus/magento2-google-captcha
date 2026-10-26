/**
 * SMCstylus Google Captcha – view/frontend/web/js/hyva.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
(function () {
    'use strict';
    var initialized = false, config, runtime, checkoutWidget, checkoutBusy = false, checkoutReady = false;
    var forms = new WeakSet();
    function widget(container, settings) {
        var id, pending, used = false, timer;
        var ready = runtime.eligible(settings).then(function (needed) {
            if (!needed) { container.hidden = true; return false; }
            if (!runtime.prepare(container, settings)) { return null; }
            return runtime.load().then(function (api) {
                var rendering = Object.assign({}, settings.rendering, {
                    callback: function (token) {
                        used = false; runtime.clear(container);
                        if (pending) { var resolve = pending.resolve; clearTimeout(timer); pending = null; used = true; resolve(token); }
                    },
                    'expired-callback': function () { used = true; fail(); },
                    'error-callback': function () { runtime.error(container, settings.technicalMessage); fail(settings.technicalMessage); }
                });
                id = api.render(container, rendering);
                return true;
            });
        }).catch(function () { runtime.error(container, settings.technicalMessage); return null; });
        function fail(message) {
            clearTimeout(timer);
            if (pending) { var reject = pending.reject; pending = null; reject(new Error(message || settings.errorMessage)); }
        }
        return {ready: ready, token: async function () {
            var needed = await ready;
            if (needed === null) { throw new Error(settings.technicalMessage); }
            if (!needed) { return ''; }
            if (!settings.invisible) {
                var token = window.grecaptcha.getResponse(id);
                if (token && !used) { used = true; return token; }
                if (used) { window.grecaptcha.reset(id); used = false; }
                throw new Error(settings.errorMessage);
            }
            if (pending) { throw new Error(settings.errorMessage); }
            window.grecaptcha.reset(id);
            return new Promise(function (resolve, reject) {
                pending = {resolve: resolve, reject: reject};
                timer = setTimeout(fail, 120000);
                window.grecaptcha.execute(id, {action: settings.rendering.action});
            });
        }};
    }
    function attach(form, settings) {
        if (forms.has(form)) { return; }
        forms.add(form);
        var container = document.createElement('div'), response = document.createElement('input'), busy = false, pass = false;
        container.className = 'smc-captcha-widget'; response.type = 'hidden'; response.name = 'g-recaptcha-response';
        form.appendChild(container); form.appendChild(response);
        var control = widget(container, settings);
        control.ready.then(function (needed) {
            if (needed !== null) { form.querySelectorAll('#send2').forEach(function (button) { button.disabled = false; }); }
        });
        form.addEventListener('submit', async function (event) {
            if (pass) { pass = false; return; }
            event.preventDefault(); event.stopImmediatePropagation();
            if (busy || !form.reportValidity()) { return; }
            busy = true;
            var submitter = event.submitter;
            try {
                response.value = await control.token();
                // Keep the response field for Alpine validation that submits asynchronously.
                container.querySelectorAll('[name="g-recaptcha-response"]').forEach(function (node) { node.removeAttribute('name'); });
                pass = true;
                form.requestSubmit(submitter && submitter.form === form ? submitter : undefined);
            } catch (error) { runtime.error(container, error.message || settings.errorMessage); }
            finally { busy = false; }
        }, true);
    }
    function scan(root) {
        if (!root.querySelectorAll) { return; }
        var list = Array.from(root.querySelectorAll('form'));
        if (root.matches && root.matches('form')) { list.push(root); }
        list.forEach(function (form) {
            var url = new URL(form.action || location.href, location.href);
            if (url.origin !== location.origin) { return; }
            var route = Object.keys(config.standard).find(function (path) { return (url.pathname.toLowerCase() + '/').includes('/' + path + '/'); });
            if (route) {
                var settings = JSON.parse(JSON.stringify(config.ui));settings.key = config.standard[route];settings.rendering.action = 'smc_' + settings.key;
                attach(form, settings);return;
            }
            config.selectors.some(function (selector) {
                try { if (form.matches(selector)) { attach(form, config.ui);return true; } } catch (error) { /* Ignore invalid selectors. */ }
                return false;
            });
        });
    }
    function registerCheckout() {
        if (!initialized || !checkoutReady || !config.checkout || !window.hyvaCheckout || !window.hyvaCheckout.validation) { return; }
        if (!checkoutWidget) {
            var container = document.createElement('div');container.id = 'smc-captcha-checkout';
            var main = document.querySelector('#checkout') || document.querySelector('main') || document.body;
            // Keep the live Google widget outside the Magewire component being replaced.
            if (main === document.body) { main.appendChild(container); } else { main.insertAdjacentElement('afterend', container); }
            checkoutWidget = widget(container, config.checkout);
        }
        window.hyvaCheckout.validation.register('smc-google-captcha', async function () {
            if (checkoutBusy) { return false; }
            checkoutBusy = true;
            try {
                var token = await checkoutWidget.token();
                var formKey = window.hyva && window.hyva.getFormKey ? window.hyva.getFormKey() : '';
                if (!formKey) { throw new Error('Missing form key'); }
                var controller = new AbortController(), timer = setTimeout(function () { controller.abort(); }, 10000);
                try {
                    var response = await fetch(config.prepareUrl, {method: 'POST', credentials: 'same-origin', cache: 'no-store', signal: controller.signal,
                        body: new URLSearchParams({'form_key': formKey, 'g-recaptcha-response': token})});
                    var result = await response.json();
                    if (!response.ok || result.success !== true) { throw new Error('Verification failed'); }
                } finally { clearTimeout(timer); }
                return true;
            } catch (error) {
                runtime.error(document.getElementById('smc-captcha-checkout'), config.checkout.errorMessage);
                return false;
            } finally { checkoutBusy = false; }
        });
    }
    function init() {
        if (initialized) { return; }
        var node = document.getElementById('smc-captcha-config');
        if (!node) { return; }
        config = JSON.parse(node.dataset.config);runtime = window.smcCaptchaRuntime;
        if (!runtime) { return; }
        initialized = true;scan(document);registerCheckout();
        if (window.hyvaCheckout && window.hyvaCheckout.api && window.hyvaCheckout.api.after) {
            window.hyvaCheckout.api.after(function () { checkoutReady = true; registerCheckout(); });
        }
        new MutationObserver(function (records) { records.forEach(function (record) { record.addedNodes.forEach(scan); }); }).observe(document.body, {childList: true, subtree: true});
    }
    window.addEventListener('checkout:init:validation', init);
    window.addEventListener('checkout:init:after', function () { checkoutReady = true; init();registerCheckout(); });
    window.addEventListener('checkout:step:loaded', function () { checkoutReady = true; registerCheckout(); });
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init, {once: true}); } else { init(); }
}());
