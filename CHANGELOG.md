# Changelog

All notable changes to this project are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.4] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.3] - 2026-11-02

### Fixed

- Site keys and secret keys (live and development): the browser no longer fills them with the administrator's saved login. Needs SMCstylus Main Core 1.21.0.

## [1.0.2] - 2026-10-26

### Changed

- README reorganized on the shared SMCstylus model: feature cards, install steps (prerequisites, first run, update), screenshots inside their sections, configuration defaults and where things are.

## [1.0.1] - 2026-10-26

### Changed

- Stores > Configuration: the section label no longer repeats "SMCstylus" (the SMCstylus tab already says it).

## [1.0.0] - 2026-10-26

### Added
- Separate encrypted localhost key pairs with no production fallback, translated local failure indicator and non-production admin warning.
- Blog on Steroids native AJAX comment/reply protection with fresh tokens and server enforcement; closed comments, likes and view counts unchanged.
- First local public distribution, under the MIT licence.
- reCAPTCHA v2/v3 for Magento forms, native checkout and APIs, custom forms and scoped exemptions.
- Hyva Theme and Checkout adapters, Settings/Help/About pages and five language pairs.
- Requires SMCstylus Main Core 1.8.4 or later; tested on Magento 2.4.6-p15 and PHP 8.1.

### Security
- Strict server verification, bounded timeouts and fresh tokens for retries.

### Known limitations
- Hyva adapters have browser contract tests; acceptance on a complete licensed Hyva installation remains required.
- Google keys must authorize the exact deployment domain. Cloud-native assessments and Universal keys are not implemented.
