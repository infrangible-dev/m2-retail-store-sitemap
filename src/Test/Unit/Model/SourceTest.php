<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Test\Unit\Model;

use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\Store;
use Infrangible\RetailStoreSitemap\Model\RetailStores;
use Infrangible\RetailStoreSitemap\Model\Source;
use Infrangible\Sitemap\Helper\Data;
use Infrangible\Sitemap\Model\SitemapUrl;
use Infrangible\Sitemap\Model\SitemapUrlFactory;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\TestCase;

/**
 * Tests the URLs for the sitemap of Infrangible Sitemap.
 */
class SourceTest extends TestCase
{
    /**
     * The retail stores are only loaded if they are exported.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testGetStoreData(): void
    {
        $retailStore = $this->createStub(Store::class);

        $this->assertSame([$retailStore], $this->createSource(true, $retailStore)->getStoreData(2));
        $this->assertSame([], $this->createSource(false, $retailStore)->getStoreData(2));
    }

    /**
     * Every retail store gets a URL with the values of the store view.
     *
     * @return void
     */
    public function testTransformStoreData(): void
    {
        $retailStore = $this->createStub(Store::class);

        $urls = $this->createSource(true, $retailStore)->transformStoreData(2, [$retailStore, 'invalid']);

        $this->assertCount(1, $urls);
        $this->assertSame('https://shop/berlin.html?2', $urls[0]->getUrl());
        $this->assertSame('2026-11-05', $urls[0]->getLastModified());
        $this->assertSame('monthly', $urls[0]->getChangeFrequency());
        $this->assertSame('0.8', $urls[0]->getPriority());
    }

    /**
     * Creates the source with a retail store.
     *
     * @param bool $export
     * @param Store $retailStore
     *
     * @return Source
     */
    private function createSource(bool $export, Store $retailStore): Source
    {
        $retailStores = $this->createStub(RetailStores::class);
        $retailStores->method('getRetailStores')->willReturn([$retailStore]);
        $retailStores->method('getPath')->willReturn('berlin.html');

        $sitemapUrlFactory = $this->createStub(SitemapUrlFactory::class);
        $sitemapUrlFactory->method('create')->willReturnCallback(static fn(): SitemapUrl => new SitemapUrl());

        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfigFlag')->willReturn($export);

        $sitemapHelper = $this->createStub(Data::class);
        $sitemapHelper->method('getChangeFrequency')->willReturn('monthly');
        $sitemapHelper->method('getPriority')->willReturn('0.8');
        $sitemapHelper->method('getLastModified')->willReturn('2026-11-05');
        $sitemapHelper->method('getUrl')->willReturnCallback(
            static fn(string $path, int $storeId): string => 'https://shop/' . $path . '?' . $storeId
        );

        return new Source($retailStores, $sitemapUrlFactory, $storeHelper, $sitemapHelper);
    }
}
