/**
 * SMCstylus Google Captcha – Blog on Steroids AJAX comments adapter.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-google-captcha
 */
define(['jquery', 'SMCstylus_GoogleCaptcha/js/runtime'], function ($, runtime) {
    'use strict';
    var installed = false;
    return function (settings) {
        var container = document.querySelector('.default-cmt__content__cmt-block');
        if (!container || installed) { return; }
        installed = true;
        var widget = document.createElement('div'), api, widgetId, pending, timer;
        container.appendChild(widget);
        function finish(token) {
            if (!pending) { return; }
            clearTimeout(timer);
            var resolve = pending; pending = null; resolve(token);
        }
        var ready = runtime.eligible(settings).then(function (required) {
            if (!required) { return false; }
            if (!runtime.prepare(container, settings)) { return null; }
            return runtime.load().then(function (google) {
                api = google;
                widgetId = api.render(widget, Object.assign({}, settings.rendering, {
                    callback: function (token) { runtime.clear(container); finish(token); },
                    'error-callback': function () { runtime.error(container, settings.technicalMessage); finish(''); },
                    'expired-callback': function () { finish(''); }
                }));
                return true;
            });
        }).catch(function () { runtime.error(container, settings.technicalMessage); return null; });
        function token() {
            return ready.then(function (required) {
                if (required === false) { return ''; }
                if (required === null || pending) { throw new Error(settings.technicalMessage); }
                if (!settings.invisible) {
                    var response = api.getResponse(widgetId);
                    if (!response) { throw new Error(settings.errorMessage); }
                    api.reset(widgetId); return response;
                }
                api.reset(widgetId);
                return new Promise(function (resolve, reject) {
                    pending = function (response) { if (response) { resolve(response); } else { reject(new Error(settings.technicalMessage)); } };
                    timer = setTimeout(function () { finish(''); }, 120000);
                    try { api.execute(widgetId, {action: settings.rendering.action}); } catch (error) { finish(''); }
                });
            });
        }
        // Transport waits for Google before sending the blog's existing AJAX request.
        $.ajaxTransport('+*', function (options) {
            var target = new URL(options.url, location.href), current = new URL(location.href);
            if (options.smcCaptchaPrepared || options.type !== 'POST' || target.origin !== current.origin
                || target.pathname !== current.pathname || typeof options.data !== 'string') { return; }
            var data = new URLSearchParams(options.data);
            if (!data.has('cmt_text')) { return; }
            var xhr, aborted = false;
            return {
                send: function (headers, complete) {
                    token().then(function (response) {
                        if (aborted) { return; }
                        data.set('g-recaptcha-response', response);
                        xhr = $.ajax(Object.assign({}, options, {
                            smcCaptchaPrepared: true, global: false, data: data.toString(), headers: headers,
                            success: undefined, error: undefined, complete: undefined, beforeSend: undefined
                        }));
                        xhr.always(function () {
                            complete(xhr.status, xhr.statusText, {text: xhr.responseText}, xhr.getAllResponseHeaders());
                        });
                    }).catch(function (error) {
                        if (aborted) { return; }
                        runtime.error(container, error.message);
                        complete(200, 'OK', {text: JSON.stringify({status: 'error', error: error.message})}, 'Content-Type: application/json');
                    });
                },
                abort: function () { aborted = true; if (xhr) { xhr.abort(); } }
            };
        });
    };
});
