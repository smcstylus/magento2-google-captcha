/**
 * SMCstylus Google Captcha – view/frontend/web/js/runtime.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
(function (root, factory) {
    if (typeof define === 'function' && define.amd) { define([], factory); }
    else { root.smcCaptchaRuntime = factory(); }
}(window, function () {
    'use strict';
    var apiPromise, eligibility;
    function eligible(settings) {
        if (!settings.hasExemptions) { return Promise.resolve(true); }
        if (!eligibility) {
            var controller = new AbortController(), timer = setTimeout(function () { controller.abort(); }, 5000);
            eligibility = fetch(settings.eligibilityUrl, {credentials: 'same-origin', cache: 'no-store', signal: controller.signal})
                .then(function (response) { if (!response.ok) { throw new Error('Eligibility'); } return response.json(); })
                .then(function (data) { return data.exempt !== true; })
                .catch(function () { return true; }).finally(function () { clearTimeout(timer); });
        }
        return eligibility;
    }
    function load() {
        if (window.grecaptcha && window.grecaptcha.render) { return Promise.resolve(window.grecaptcha); }
        if (!apiPromise) {
            apiPromise = new Promise(function (resolve, reject) {
                var script = document.createElement('script'), timer;
                window.smcGoogleCaptchaLoaded = function () { clearTimeout(timer); resolve(window.grecaptcha); };
                script.src = 'https://www.google.com/recaptcha/api.js?onload=smcGoogleCaptchaLoaded&render=explicit';
                script.async = true; script.defer = true;
                script.onerror = function () { clearTimeout(timer); script.remove(); apiPromise = null; reject(new Error('reCAPTCHA unavailable')); };
                timer = setTimeout(script.onerror, 15000);
                document.head.appendChild(script);
            });
        }
        return apiPromise;
    }
    function prepare(container, settings) {
        if (settings.configured === false) { error(container, settings.technicalMessage); return false; }
        if (!container || !settings.localMessage || container.querySelector('.smc-captcha-local')) { return true; }
        var node = document.createElement('div'); node.className = 'smc-captcha-local'; node.setAttribute('role', 'status');
        node.textContent = settings.localMessage; container.appendChild(node); return true;
    }
    function clear(container) {
        if (container) { container.querySelectorAll('.smc-captcha-error, .smc-captcha-local').forEach(function (node) { node.remove(); }); }
    }
    function error(container, message) {
        if (!container) { return; }
        container.querySelectorAll('.smc-captcha-local').forEach(function (node) { node.remove(); });
        var node = container.querySelector('.smc-captcha-error');
        if (!node) { node = document.createElement('div'); node.className = 'smc-captcha-error'; node.setAttribute('role', 'alert'); container.appendChild(node); }
        node.textContent = message;
    }
    return {eligible: eligible, load: load, error: error, prepare: prepare, clear: clear};
}));
