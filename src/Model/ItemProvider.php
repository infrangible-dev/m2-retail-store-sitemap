<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\Store;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sitemap\Model\ItemProvider\ItemProviderInterface;
use Magento\Sitemap\Model\SitemapItemInterface;
use Magento\Sitemap\Model\SitemapItemInterfaceFactory;

/**
 * Adds the retail stores to the sitemap of Magento.
 */
class ItemProvider implements ItemProviderInterface
{
    /**
     * @param Stores $storeHelper
     * @param RetailStores $retailStores
     * @param SitemapItemInterfaceFactory $itemFactory
     * @param Variables $variables
     */
    public function __construct(
        protected Stores $storeHelper,
        protected RetailStores $retailStores,
        protected SitemapItemInterfaceFactory $itemFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the retail stores of the store view.
     *
     * @param int|string $storeId
     *
     * @return SitemapItemInterface[]
     * @throws LocalizedException
     */
    public function getItems($storeId): array
    {
        $storeId = $this->variables->intValue($storeId);

        if (! $this->storeHelper->getStoreConfigFlag('sitemap/retail_store/export', true, $storeId)) {
            return [];
        }

        $changeFrequency = $this->getValue('changeFrequency', 'yearly', $storeId);
        $priority = $this->getValue('priority', '0.5', $storeId);

        return array_map(
            fn(Store $retailStore): SitemapItemInterface => $this->itemFactory->create(
                [
                    'url'             => $this->retailStores->getPath($retailStore, $storeId),
                    'updatedAt'       => $retailStore->getData('updated_at'),
                    'changeFrequency' => $changeFrequency,
                    'priority'        => $priority
                ]
            ),
            $this->retailStores->getRetailStores($storeId)
        );
    }

    /**
     * Returns a value of the configuration of the store view.
     *
     * @param string $field
     * @param string $defaultValue
     * @param int $storeId
     *
     * @return string
     */
    protected function getValue(string $field, string $defaultValue, int $storeId): string
    {
        return $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig('sitemap/retail_store/' . $field, $defaultValue, false, $storeId),
            $defaultValue
        );
    }
}
