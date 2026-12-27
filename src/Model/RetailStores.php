<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Cms;
use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Helper\Data as RetailStoreHelper;
use Infrangible\RetailStore\Model\ResourceModel\Store\CollectionFactory;
use Infrangible\RetailStore\Model\Store;
use Infrangible\Sitemap\Helper\Data as SitemapHelper;
use Magento\Framework\Exception\LocalizedException;

/**
 * The retail stores of a sitemap and the paths of their pages.
 *
 * Everything is read for the store view of the sitemap, because both sitemaps can be generated for several store views
 * in one run.
 */
class RetailStores
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param Cms $cmsHelper
     * @param Stores $storeHelper
     * @param SitemapHelper $sitemapHelper
     * @param Variables $variables
     */
    public function __construct(
        protected CollectionFactory $collectionFactory,
        protected Cms $cmsHelper,
        protected Stores $storeHelper,
        protected SitemapHelper $sitemapHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the active retail stores that have a page in the store view and are not excluded from the sitemap.
     *
     * Like the router of the retail stores, only stores with a URL key and an active CMS block have a page.
     *
     * @param int $storeId
     *
     * @return Store[]
     * @throws LocalizedException
     */
    public function getRetailStores(int $storeId): array
    {
        $collection = $this->collectionFactory->create();

        $collection->addActiveFilter();
        $collection->addAttributeToSelect(['url_key', 'cms_block_id', 'exclude_from_sitemap']);

        $cmsBlockIds = $this->getCmsBlockIds($storeId);
        $defaultCmsBlockId = $this->getDefaultCmsBlockId($storeId);

        $retailStores = [];

        foreach ($collection as $retailStore) {
            if (! $retailStore instanceof Store || $retailStore->getUrlKey() === '' ||
                $this->sitemapHelper->isExcluded($retailStore->getData('exclude_from_sitemap'))) {

                continue;
            }

            $cmsBlockId = $retailStore->getCmsBlockId() > 0 ? $retailStore->getCmsBlockId() : $defaultCmsBlockId;

            if (in_array($cmsBlockId, $cmsBlockIds, true)) {
                $retailStores[] = $retailStore;
            }
        }

        return $retailStores;
    }

    /**
     * Returns the path of the page of the retail store in the store view, encoded for URLs.
     *
     * @param Store $retailStore
     * @param int $storeId
     *
     * @return string
     */
    public function getPath(Store $retailStore, int $storeId): string
    {
        $suffix = $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig('catalog/seo/category_url_suffix', null, false, $storeId)
        );

        return implode('/', array_map('rawurlencode', explode('/', $retailStore->getUrlKey() . $suffix)));
    }

    /**
     * Returns the IDs of the active CMS blocks of the store view.
     *
     * @param int $storeId
     *
     * @return int[]
     */
    protected function getCmsBlockIds(int $storeId): array
    {
        $collection = $this->cmsHelper->getCmsBlockCollection();
        $collection->addStoreFilter($storeId);
        $collection->addFieldToFilter('is_active', 1);

        return array_map([$this->variables, 'intValue'], $collection->getColumnValues('block_id'));
    }

    /**
     * Returns the ID of the CMS block of retail stores without an own one.
     *
     * @param int $storeId
     *
     * @return int
     */
    protected function getDefaultCmsBlockId(int $storeId): int
    {
        $cmsBlockId =
            $this->storeHelper->getStoreConfig(RetailStoreHelper::CONFIG_CMS_BLOCK_ID, null, false, $storeId);

        return is_numeric($cmsBlockId) ? $this->variables->intValue($cmsBlockId) : 0;
    }
}
