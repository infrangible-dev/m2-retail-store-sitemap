# Infrangible Retail Store Sitemap

Adds the pages of the retail stores of
[Infrangible Retail Store](https://www.infrangible.dev/modules/retail-store) to the XML sitemap of Magento and to the
sitemap of [Infrangible Sitemap](https://www.infrangible.dev/modules/sitemap).

## Behavior

- The sitemaps contain the active retail stores, with the date of their last change.
- Only stores with a page are listed: they need a URL key and an active CMS block in the store view, either their own
  or the one of the configuration.
- URLs have the URL suffix of categories of the store view, like the pages of the retail stores.
- Single stores can be left out: set "Exclude from Sitemap" to "Yes" in the section "Sitemap" of the retail store
  (Infrangible Solutions > Retail Store > Manage Retail Stores).

## Configuration

Per website and store view:

| Sitemap             | Stores > Configuration                         | Settings                                 |
|---------------------|------------------------------------------------|------------------------------------------|
| Magento             | Catalog > XML Sitemap > Retail Store           | "Export", "Frequency", "Priority"        |
| Infrangible Sitemap | Infrangible Solutions > Sitemap > Retail Store | "Export", "Change Frequency", "Priority" |

By default, the stores are exported to both sitemaps with the frequency "monthly" and the priority 1.0.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-retail-store-sitemap
bin/magento module:enable Infrangible_RetailStoreSitemap
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Retail Store Sitemap is licensed under the MIT License - see the LICENSE file for details.
