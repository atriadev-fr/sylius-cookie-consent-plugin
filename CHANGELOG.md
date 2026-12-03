# Changelog

All notable changes to this project are documented in this file. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.2.0] - 2026-12-03

### Changed

- The plugin moves to Atriadev: the package is now `atriadev/sylius-cookie-consent-plugin`, and its namespace
  `Atriadev\SyliusCookieConsentPlugin`. Replace `atriametal/sylius-cookie-consent-plugin` in your `composer.json`,
  and `Atriametal\SyliusCookieConsentPlugin\AtriametalSyliusCookieConsentPlugin` with
  `Atriadev\SyliusCookieConsentPlugin\AtriadevSyliusCookieConsentPlugin` in `config/bundles.php`.
- Everything named after Atriametal is renamed after Atriadev: the configuration key `atriadev_sylius_cookie_consent`,
  the routes `atriadev_cookie_consent_*` (and the resources of the routes to import,
  `@AtriadevSyliusCookieConsentPlugin/config/routes/*.php`), the template namespace `@AtriadevSyliusCookieConsentPlugin`,
  the translation keys `atriadev_cookie_consent.*`, and the public assets, installed in
  `bundles/atriadevsyliuscookieconsentplugin`. Rename them where your project overrides or uses them.
- The table of the records is renamed `atriadev_cookie_consent_record` by the migration `Version20261203000000`,
  which keeps the records. Run `bin/console doctrine:migrations:migrate`, then forget the former migration:
  `bin/console doctrine:migrations:version 'Atriametal\SyliusCookieConsentPlugin\Migrations\Version20261020000000' --delete`.
- The cookie keeps its name: the visitors are not asked again.
- Requires `doctrine/dbal` 3.6 or later.

## [0.1.2] - 2026-12-03

### Fixed

- The titles of the banner and of the preferences are paragraphs instead of `h2` headings. The banner is rendered at
  the top of the page, so its headings came before the main heading of every page and broke its outline, which SEO
  audits report.

## [0.1.1] - 2026-11-05

### Fixed

- Google consent mode: the default state sends the choice already made by the visitor instead of denying everything.
  Google tags evaluate each event of the data layer with the consent of that moment, so the events a page pushes
  before the browser script runs (`add_to_cart`, `begin_checkout`, `purchase`…) were denied even for a visitor who
  had accepted.

## [0.1.0] - 2026-10-20

### Added

- Banner and preferences asking for the consent of the visitor, purpose by purpose, with rejecting as easy as
  accepting.
- Blocking of the scripts and embedded contents until the visitor consents, with a placeholder for the embedded
  contents.
- Deletion of the cookies of a withdrawn purpose.
- Google consent mode v2.
- Records of the choices, listed in the admin, and the `cookie-consent:purge-records` command.
- Translations in English, French and German.
- Support of Sylius 1.14 and 2.x.

[Unreleased]: https://github.com/atriadev-fr/sylius-cookie-consent-plugin/compare/v0.2.0...HEAD
[0.2.0]: https://github.com/atriadev-fr/sylius-cookie-consent-plugin/compare/v0.1.2...v0.2.0
[0.1.2]: https://github.com/atriadev-fr/sylius-cookie-consent-plugin/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/atriadev-fr/sylius-cookie-consent-plugin/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/atriadev-fr/sylius-cookie-consent-plugin/releases/tag/v0.1.0
