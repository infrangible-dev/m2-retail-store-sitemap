<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\Store;
use Infrangible\RetailStoreSitemap\Model\ItemProvider;
use Infrangible\RetailStoreSitemap\Model\RetailStores;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sitemap\Model\SitemapItemInterface;
use Magento\Sitemap\Model\SitemapItemInterfaceFactory;
use PHPUnit\Framework\TestCase;

/**
 * Tests the items for the sitemap of Magento.
 */
class ItemProviderTest extends TestCase
{
    /**
     * Every retail store is an item with the values of the configuration.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testGetItems(): void
    {
        $retailStore = $this->createStub(Store::class);
        $retailStore->method('getData')->willReturn('2026-11-05 23:30:00');

        $retailStores = $this->createStub(RetailStores::class);
        $retailStores->method('getRetailStores')->willReturn([$retailStore]);
        $retailStores->method('getPath')->willReturn('berlin.html');

        $item = $this->createStub(SitemapItemInterface::class);

        $itemFactory = $this->createMock(SitemapItemInterfaceFactory::class);
        $itemFactory->expects($this->once())
            ->method('create')
            ->with(
                [
                    'url'             => 'berlin.html',
                    'updatedAt'       => '2026-11-05 23:30:00',
                    'changeFrequency' => 'monthly',
                    'priority'        => '0.5'
                ]
            )
            ->willReturn($item);

        $this->assertSame([$item], $this->createProvider(true, $retailStores, $itemFactory)->getItems('2'));
    }

    /**
     * Without the export, no retail stores are loaded.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testExportIsOff(): void
    {
        $retailStores = $this->createMock(RetailStores::class);
        $retailStores->expects($this->never())->method('getRetailStores');

        $itemFactory = $this->createStub(SitemapItemInterfaceFactory::class);

        $this->assertSame([], $this->createProvider(false, $retailStores, $itemFactory)->getItems(2));
    }

    /**
     * Creates the provider; the change frequency is configured, the priority is not.
     *
     * @param bool $export
     * @param RetailStores $retailStores
     * @param SitemapItemInterfaceFactory $itemFactory
     *
     * @return ItemProvider
     */
    private function createProvider(
        bool $export,
        RetailStores $retailStores,
        SitemapItemInterfaceFactory $itemFactory
    ): ItemProvider {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfigFlag')->willReturn($export);
        $storeHelper->method('getStoreConfig')->willReturnCallback(
            static fn(string $path, mixed $default): mixed => $path === 'sitemap/retail_store/changeFrequency' ?
                'monthly' : $default
        );

        return new ItemProvider($storeHelper, $retailStores, $itemFactory, new Variables());
    }
}
