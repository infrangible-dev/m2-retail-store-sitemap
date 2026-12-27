<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Model;

use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\Store;
use Infrangible\Sitemap\Helper\Data;
use Infrangible\Sitemap\Model\ISitemapUrl;
use Infrangible\Sitemap\Model\SitemapUrlFactory;
use Infrangible\Sitemap\Model\Source\ISource;
use Magento\Framework\Exception\LocalizedException;

/**
 * Adds the retail stores to the sitemap of Infrangible Sitemap.
 */
class Source implements ISource
{
    /**
     * @param RetailStores $retailStores
     * @param SitemapUrlFactory $sitemapUrlFactory
     * @param Stores $storeHelper
     * @param Data $sitemapHelper
     */
    public function __construct(
        protected RetailStores $retailStores,
        protected SitemapUrlFactory $sitemapUrlFactory,
        protected Stores $storeHelper,
        protected Data $sitemapHelper
    ) {
    }

    /**
     * Returns the retail stores of the store view.
     *
     * @param int $storeId
     *
     * @return Store[]
     * @throws LocalizedException
     */
    public function getStoreData(int $storeId): array
    {
        return $this->storeHelper->getStoreConfigFlag('infrangible_sitemap/retail_store/export', true, $storeId) ?
            $this->retailStores->getRetailStores($storeId) : [];
    }

    /**
     * Transforms the retail stores into sitemap URLs.
     *
     * @param int $storeId
     * @param array $storeData
     *
     * @phpstan-param array<int|string, mixed> $storeData
     *
     * @return ISitemapUrl[]
     */
    public function transformStoreData(int $storeId, array $storeData): array
    {
        $changeFrequency = $this->sitemapHelper->getChangeFrequency('retail_store', $storeId, 'yearly');
        $priority = $this->sitemapHelper->getPriority('retail_store', $storeId, '0.5');

        $urls = [];

        foreach ($storeData as $retailStore) {
            if (! $retailStore instanceof Store) {
                continue;
            }

            $sitemapUrl = $this->sitemapUrlFactory->create();

            $sitemapUrl->setUrl(
                $this->sitemapHelper->getUrl($this->retailStores->getPath($retailStore, $storeId), $storeId)
            );
            $sitemapUrl->setLastModified($this->sitemapHelper->getLastModified($retailStore->getData('updated_at')));
            $sitemapUrl->setChangeFrequency($changeFrequency);
            $sitemapUrl->setPriority($priority);

            $urls[] = $sitemapUrl;
        }

        return $urls;
    }
}
