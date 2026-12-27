<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Test\Unit\Model;

use ArrayIterator;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Cms;
use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\ResourceModel\Store\Collection;
use Infrangible\RetailStore\Model\ResourceModel\Store\CollectionFactory;
use Infrangible\RetailStore\Model\Store;
use Infrangible\RetailStoreSitemap\Model\RetailStores;
use Infrangible\Sitemap\Helper\Data;
use Magento\Cms\Model\ResourceModel\Block\Collection as BlockCollection;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests which retail stores are in the sitemap and the paths of their pages.
 */
class RetailStoresTest extends TestCase
{
    /**
     * Only stores with a page that are not excluded are in the sitemap.
     *
     * The CMS blocks 5 and 7 are active in the store view.
     *
     * @param string $urlKey
     * @param int $cmsBlockId
     * @param string|null $excluded
     * @param string|null $defaultCmsBlockId
     * @param bool $expected
     *
     * @return void
     * @throws LocalizedException
     *
     * @dataProvider getCases
     */
    #[DataProvider('getCases')]
    public function testGetRetailStores(
        string $urlKey,
        int $cmsBlockId,
        ?string $excluded,
        ?string $defaultCmsBlockId,
        bool $expected
    ): void {
        $retailStore = $this->createStub(Store::class);
        $retailStore->method('getUrlKey')->willReturn($urlKey);
        $retailStore->method('getCmsBlockId')->willReturn($cmsBlockId);
        $retailStore->method('getData')->willReturn($excluded);

        $collection = $this->createStub(Collection::class);
        $collection->method('getIterator')->willReturn(new ArrayIterator([$retailStore]));

        $collectionFactory = $this->createStub(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        $blockCollection = $this->createMock(BlockCollection::class);
        $blockCollection->expects($this->once())->method('addStoreFilter')->with(2);
        $blockCollection->method('getColumnValues')->willReturn(['5', '7']);

        $cmsHelper = $this->createStub(Cms::class);
        $cmsHelper->method('getCmsBlockCollection')->willReturn($blockCollection);

        $sitemapHelper = $this->createStub(Data::class);
        $sitemapHelper->method('isExcluded')->willReturnCallback(static fn(mixed $value): bool => $value === '1');

        $retailStores = new RetailStores(
            $collectionFactory,
            $cmsHelper,
            $this->createStoreHelper($defaultCmsBlockId),
            $sitemapHelper,
            new Variables()
        );

        $this->assertSame($expected ? [$retailStore] : [], $retailStores->getRetailStores(2));
    }

    /**
     * Returns the cases: URL key, own CMS block, attribute, CMS block of the configuration, in the sitemap.
     *
     * @return array
     * @phpstan-return array<string, array{string, int, string|null, string|null, bool}>
     */
    public static function getCases(): array
    {
        return [
            'block of the configuration'          => ['berlin', 0, '0', '5', true],
            'own block'                           => ['berlin', 7, null, null, true],
            'own block is not active'             => ['berlin', 8, '0', '5', false],
            'block of configuration not active'   => ['berlin', 0, '0', '8', false],
            'without block'                       => ['berlin', 0, '0', null, false],
            'excluded'                            => ['berlin', 7, '1', '5', false],
            'without URL key'                     => ['', 7, '0', '5', false]
        ];
    }

    /**
     * The path has the suffix of the store view and is encoded for URLs.
     *
     * @return void
     */
    public function testGetPath(): void
    {
        $retailStore = $this->createStub(Store::class);
        $retailStore->method('getUrlKey')->willReturn('stores/köln');

        $retailStores = new RetailStores(
            $this->createStub(CollectionFactory::class),
            $this->createStub(Cms::class),
            $this->createStoreHelper('.htm'),
            $this->createStub(Data::class),
            new Variables()
        );

        $this->assertSame('stores/k%C3%B6ln.htm', $retailStores->getPath($retailStore, 2));
    }

    /**
     * Creates the store helper with a value of the configuration of store view 2.
     *
     * @param string|null $value
     *
     * @return Stores
     */
    private function createStoreHelper(?string $value): Stores
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfig')->willReturnCallback(
            static fn(string $path, mixed $default, bool $isFlag, ?int $storeId): ?string => $storeId === 2 ?
                $value : null
        );

        return $storeHelper;
    }
}
