<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Google Captcha

**Google reCAPTCHA protection for Magento forms, checkout and custom endpoints.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1–8.4-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![i18n](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)](#configuration)

[What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Features](#features) · [Configuration](#configuration) · [Documentation](https://github.com/smcstylus/magento2-google-captcha#readme)

<br>

<a href="media/readme/about.png"><img src="media/readme/about.png" alt="Google Captcha capabilities and requirements in Magento admin" width="900"></a>

<sub>The module overview uses the shared SMCstylus admin interface.</sub>

</div>

---

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 🛡️ Server verification
Validates hostname, token age and Google's response; v3 also checks action and score.

</td>
<td width="33%" valign="top">

### ✅ Three modes
v2 Checkbox, v2 Invisible and v3, with badge, language, theme and checkbox size settings.

</td>
<td width="33%" valign="top">

### 🛒 Forms and checkout
Customer accounts, newsletter, contact, reviews, checkout and native API hooks.

</td>
</tr>
<tr>
<td valign="top">

### 🧩 Custom forms
CSS selectors for widgets and request paths for server enforcement, including dynamic forms.

</td>
<td valign="top">

### ⚡ Small frontend
Asynchronous Google loading, no polling, cacheable pages, fresh tokens on retry.

</td>
<td valign="top">

### 🌍 Store scopes
Website/store overrides, authenticated-customer exemptions and exact IPv4/IPv6 exceptions.

</td>
</tr>
</table>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later (tested up to 2.4.6-p15 with PHP 8.1; package range PHP
  8.1–8.4). Later Magento/PHP releases require acceptance testing.
- [SMCstylus Main Core](https://github.com/smcstylus/magento2-main-core) **1.8.4 or later**. Its shared admin
  resources must be installed first.
- Native Magento reCAPTCHA customer, contact, newsletter, review, checkout, REST, GraphQL and v2/v3 modules enabled.
  See `composer.json` for package dependencies. Optional Email a Friend and Wishlist protection needs
  `Magento_ReCaptchaSendFriend` and `Magento_ReCaptchaWishlist`.
- Matching Google v2 or v3 site/secret keys, authorized storefront domains, HTTPS, PHP cURL and outbound HTTPS access
  to Google. A checkbox key and an invisible v2 key are different types; replace the v2 pair when changing between
  them.
- Magento RequireJS/Knockout storefront or Hyvä Theme. The native Magento checkout integration is supplied. Hyvä
  integration details and verification limits are below.

## Install

### Prerequisites

Start with a working Magento installation and its supported PHP/Composer toolchain. Run commands as the Magento
filesystem owner from the Magento root. Composer installs Main Core with the module; keep the native Magento reCAPTCHA packages enabled.

### Installation

```sh
composer require smcstylus/module-google-captcha
php bin/magento module:enable SMCstylus_GoogleCaptcha
php bin/magento setup:upgrade --keep-generated
php bin/magento cache:clean config layout block_html full_page
```

<details>
<summary>Without Composer</summary>

Copy the package contents into `app/code/SMCstylus/GoogleCaptcha`, without nesting another `GoogleCaptcha` directory
inside it, and [Main Core](https://github.com/smcstylus/magento2-main-core) into `app/code/SMCstylus/MainCore`. Then run the commands above from `module:enable` on,
enabling `SMCstylus_MainCore` together with the module.

</details>

In production mode, also run your normal deployment steps, including `setup:di:compile` and
`setup:static-content:deploy` for every deployed theme and locale.

### First run

Open **SMCstylus Tools → Google Captcha → Settings**. Configure keys and forms before enabling the module. It starts
disabled, with v3 and score **0.5** as defaults. Remove overlapping protection for the same forms, save, clean the
configuration/page caches, then test each selected form. An invalid or unavailable Google configuration blocks
protected submissions.

### Update

`composer update smcstylus/module-google-captcha`, then run the same upgrade/cache commands, and deploy static content/compiled DI as required by
your Magento mode. Test storefront forms, authentication popups and checkout retries after updating.

## Features

### Standard forms and action names

| Form | v3 action |
|---|---|
| Customer login, including native AJAX authentication | `smc_customer_login` |
| Registration | `smc_customer_create` |
| Forgot password | `smc_customer_forgot_password` |
| Reset password | `smc_customer_reset_password` |
| Account changes | `smc_customer_edit` |
| Newsletter | `smc_newsletter` |
| Contact | `smc_contact` |
| Product reviews | `smc_product_review` |
| Place order | `smc_place_order` |
| Email a friend | `smc_sendfriend` |
| Share wishlist | `smc_wishlist` |
| Blog on Steroids comments and replies | `smc_blog_comments` |
| Custom routes | `smc_custom` |

Native Magento modules supply the standard controller/API hooks. Both checkout `payment-information` and direct
cart-order API routes are protected. Existing native CAPTCHA for an unselected form remains independently
configured. The Magento **reCAPTCHA Storefront** and **reCAPTCHA Admin Panel** menus are separate settings sections;
this module does not configure or replace admin login protection.

### Custom forms and APIs

Configure both sides:

1. A **form selector**, such as `form.request-quote`, to render the widget.
2. Its actual **submission path**, such as `/quote/request/post`, to enforce server validation.

Use one entry per line. Paths can contain `*`; selectors must select the form itself. Dynamically inserted forms are
supported. A selector alone is visual integration, not server protection. Normal form posts submit
`g-recaptcha-response`; REST and GraphQL clients send **`X-ReCaptcha`**. Custom AJAX/headless clients must obtain and
send their own fresh token with the action above. An API protection rule does not automatically modify arbitrary
JavaScript clients.

GraphQL path rules affect mutations, not catalog queries. Each protected mutation requires a separate token; do not
batch multiple protected mutations under one token. Do not protect a cart-creation route before its client supplies
a token. Third-party social-login, FAQ, quotation and custom-checkout forms use the same selector/path integration
when they submit normal forms; nonstandard clients require an adapter and acceptance testing.

### Blog on Steroids

Select **Blog comments and replies** to protect the blog's native comments and replies. It is selected by default in
new installations. The adapter attaches Google tokens to the current RequireJS AJAX flow and the server checks the
actual blog controller route, including rewritten article URLs. Missing tokens are rejected; GET submissions are
rejected. Existing comment enablement, moderation, CSRF checks and rate limits remain owned by Blog on Steroids.

Closed comments load no blog widget. Likes and view counters are unaffected. Disqus is external and is not protected
by this adapter. No Blog dependency is required when Blog is absent. The current Magento/Porto blog contract is
tested; an alternative Hyvä blog frontend requires its own adapter/acceptance test.

### Hyvä Theme and Checkout

The package includes a plain JavaScript renderer loaded by `hyva_default` and `hyva_checkout_index_index`. It has no
RequireJS or jQuery dependency. Configuration is escaped into a data attribute; the adapter uses external scripts
without inline executable code or `eval`. Google resource hosts are declared in `csp_whitelist.xml`.

For **Hyvä Checkout**, the adapter registers with `hyvaCheckout.validation.register` and verifies a fresh token
through a CSRF-protected preparation endpoint. Successful verification stores a **single-use approval for the current
session and quote**, expiring after 110 seconds. A server plugin on `Hyva\Checkout\Magewire\Main::placeOrder`
consumes it before ordering. Retrying requires a new approval. Direct REST/GraphQL order endpoints keep their
independent validation.

The adapter's form/checkout browser contracts and approval consumption are tested. A complete licensed Hyvä
Theme/Checkout installation was not available for an end-to-end order test. Before production, verify the exact Hyvä
release, custom payment methods, multi-step navigation, logged-in/guest flows and restrictive CSP. An alternative
order implementation that bypasses `Main::placeOrder` needs its own server integration. Avoid enabling a second Hyvä
reCAPTCHA renderer for the same forms.

### Guests and IP exceptions

“Guests only” exempts authenticated customers. Guest-cart REST requests remain protected. IP exceptions use the
address observed by the application server, with exact IPv4/IPv6 matching; arbitrary forwarded headers are ignored.
Configure trusted proxies at the server and never exempt a shared proxy address.

The browser resolves exemptions with a private, noncached request only when exceptions are configured. Public HTML
does not vary by visitor identity or IP; server checks always decide independently.

### Local development

`localhost`, its subdomains, `127.0.0.1` and `::1` use **Localhost keys** exclusively. Configure a dedicated Google
key of the selected type and authorize the store hostname. Empty local keys never fall back to production keys and
never load a broken Google widget: a locally supplied robot error indicator and translated localhost message are
displayed. With valid keys, normal Google verification still applies. Local messages take precedence over the
general saved error text.

**Local verification error indicator**

<a href="media/readme/local-error.png"><img src="media/readme/local-error.png" alt="The robot indicator and localhost message shown when local keys are empty" width="900"></a>

<sub>Empty localhost keys: the form shows a local message instead of a broken Google widget.</sub>

A warning above the settings page recommends disabling protection when it is not being tested. It appears in Magento
`developer`/`default` mode or for a local store hostname, including local stores running in `production` mode. It
does not automatically disable protection. A remote staging store using production mode cannot be inferred from its
hostname; manage its enablement and keys in the appropriate scope.

**Local development warning**

<a href="media/readme/environment.png"><img src="media/readme/environment.png" alt="The non-production warning above the settings page" width="900"></a>

<sub>The warning shown above the settings on a local or non-production store.</sub>

### Security and performance

- Secrets are encrypted using Magento's encryption service and never sent to the browser or logged.
- Tokens must succeed, match the configured hostname and be no older than two minutes. v3 requires the expected
  action and score. Google rejects reuse; client retries acquire new tokens. See
  [Google verification](https://developers.google.com/recaptcha/docs/verify) and
  [v3 actions](https://developers.google.com/recaptcha/docs/v3).
- Missing/malformed tokens, invalid responses, quota errors and network failures are rejected. Quota errors are
  rejected even when Google reports `success: true`; see [Google FAQ](https://developers.google.com/recaptcha/docs/faq).
- Verification uses a fixed HTTPS endpoint, a two-second connection timeout and a five-second total timeout. There is
  no endpoint configurable by visitors, no token logging and no local verification cache.
- Google loads asynchronously once per page containing protected widgets. No polling or duplicated decorative widget
  is added. Server verification adds one Google request per protected submission.

The implementation was reviewed against official Google documentation on **2026-10-26**. It uses
**`api.js` + `siteverify`**, including migrated v2/v3 keys. Google Cloud-native `createAssessment`, Universal keys,
Account Defense and Password Defense are different integrations and are not implemented. Review
[Google's migration documentation](https://docs.cloud.google.com/recaptcha/docs/migrate-recaptcha), account
ownership and quota/billing before deployment.

### Help and About

**Help**

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="The Help page of the module" width="900"></a>

<sub>The full usage guide, inside the admin.</sub>

## Configuration

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="Google Captcha settings with demonstration values and empty key fields" width="900"></a>

<sub>Settings with demonstration values and empty key fields.</sub>

All settings support **Default / Website / Store View** scope. English source text and en/ro/fr/de/it dictionaries
are included. Customer-facing error messages can be customized per store; these saved messages are plain text.

| Group | Settings |
|---|---|
| General | Enable; guests only; exact IP whitelist, one address per line |
| Google reCAPTCHA | Type; separate v2/v3 key pairs; minimum v3 score; normal/compact checkbox; validation and technical error messages; language; light/dark theme; badge position |
| Localhost keys | Separate v2/v3 site and encrypted secret keys, selected automatically on local hosts |
| Protected forms | Standard form selection; custom request paths; custom form CSS selectors |

Defaults: disabled, v3, minimum score **0.5**. Keep the Google badge visible. Empty language selects automatically.
The expected hostname comes from the current store's configured **secure base URL**. Register each storefront domain
with Google and use matching store configuration; alternate domains do not silently pass validation.

## Uninstall

**Recovery.** If a key, domain or Google service problem blocks forms, disable the module's protection and clean
caches:

```sh
php bin/magento config:set smc_google_captcha/general/enabled 0
php bin/magento cache:clean config full_page
```

Also disable any website/store overrides that explicitly enable protection. Magento admin authentication remains
separate.

**Removal.** Disable the module before removing its files, run the normal Magento upgrade/deployment procedure and
clean caches. The module creates no database tables. Its `smc_google_captcha/` configuration remains in
`core_config_data`, including encrypted secrets; remove those scoped rows through your controlled configuration
cleanup if no longer needed. Native CAPTCHA settings are retained. No automatic destructive uninstall is performed.

## Where things are

- Admin: **SMCstylus Tools → Google Captcha** (Settings, Help, About)
- Configuration path: `smc_google_captcha/*`

## Links

- Repository: <https://github.com/smcstylus/magento2-google-captcha>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-google-captcha/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-google-captcha>

## License

MIT. See [LICENSE](LICENSE), and [NOTICE](NOTICE) for the parts that come from others.

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
