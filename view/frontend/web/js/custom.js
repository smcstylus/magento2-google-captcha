/**
 * SMCstylus Google Captcha – view/frontend/web/js/custom.js.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
define(['jquery', 'Magento_ReCaptchaFrontendUi/js/reCaptcha', 'require'], function ($, Captcha, require) {
    'use strict';
    return function (config) {
        var counter = 0, bound = new WeakSet();
        if (config.blog && document.querySelector('.default-cmt__content__cmt-block')) {
            require(['SMCstylus_GoogleCaptcha/js/blog'], function (blog) { blog(config.blog); });
        }
        function attach(form, settings) {
            if (!(form instanceof HTMLFormElement) || bound.has(form) || form.querySelector('.g-recaptcha')) { return; }
            bound.add(form);
            var id = 'smc-custom-captcha-' + (++counter), wrapper = document.createElement('div'), widget = document.createElement('div');
            wrapper.id = id + '-wrapper'; widget.className = 'g-recaptcha'; wrapper.appendChild(widget); form.appendChild(wrapper);
            var component = new Captcha({settings: settings, reCaptchaId: id});
            component.renderReCaptcha();
        }
        function scan(root) {
            if (!root.querySelectorAll) { return; }
            var forms = Array.from(root.querySelectorAll('form'));
            if (root.matches && root.matches('form')) { forms.push(root); }
            forms.forEach(function (form) {
                var action = new URL(form.action || location.href, location.href);
                if (action.origin !== location.origin) { return; }
                if (config.reset && /\/customer\/account\/resetpasswordpost(?:\/|$)/i.test(action.pathname)) { attach(form, config.reset); return; }
                var route = Object.keys(config.standard).find(function (path) {
                    return (action.pathname.toLowerCase() + '/').includes('/' + path + '/');
                });
                if (route) {
                    var settings = JSON.parse(JSON.stringify(config.ui));
                    settings.key = config.standard[route]; settings.rendering.action = 'smc_' + settings.key;
                    attach(form, settings); return;
                }
                config.selectors.some(function (selector) {
                    try { if (form.matches(selector)) { attach(form, config.ui); return true; } } catch (error) { /* Invalid selectors never alter other forms. */ }
                    return false;
                });
            });
        }
        scan(document);
        if (config.selectors.length || Object.keys(config.standard).length) {
            new MutationObserver(function (records) { records.forEach(function (record) { record.addedNodes.forEach(scan); }); })
                .observe(document.body, {childList: true, subtree: true});
        }
    };
});
