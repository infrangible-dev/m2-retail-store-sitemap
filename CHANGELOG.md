# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-retail-store` 2.0, `infrangible/m2-sitemap` 3.0, `infrangible/m2-backend-widget` 4.0,
  `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- The class `Setup\InstallData` is replaced by the data patch `Setup\Patch\Data\ExcludeFromSitemapAttribute`. The
  existing attribute and its values stay as they are.
- The constructors of `Model\ItemProvider` and `Model\Source` changed.

### Fixed

- The sitemap of Infrangible Sitemap used the URL suffix of the default store view for all store views, so that the
  pages of the retail stores were not found.
- Retail stores without a page were in the sitemaps: stores without a URL key and stores whose CMS block is missing,
  inactive or not assigned to the store view.
- URLs with special characters, for example umlauts, are encoded as the sitemap protocol requires.

### Changed

- The priority for the sitemap of Infrangible Sitemap is checked in the configuration (0.0 to 1.0).

### Added

- Translations into 24 languages and regions.
- Unit tests.
