<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Test\Unit\Setup\Patch\Data;

use Infrangible\Core\Helper\Setup;
use Infrangible\RetailStoreSitemap\Setup\Patch\Data\ExcludeFromSitemapAttribute;
use Magento\Eav\Setup\EavSetup;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Validator\ValidateException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the installation and the update of the attribute.
 */
class ExcludeFromSitemapAttributeTest extends TestCase
{
    /**
     * An existing attribute is not created again, but is in the attribute set.
     *
     * @param int|false $attributeId
     * @param int $created
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     *
     * @dataProvider getInstallations
     */
    #[DataProvider('getInstallations')]
    public function testApply(int|false $attributeId, int $created): void
    {
        $eavSetup = $this->createMock(EavSetup::class);
        $eavSetup->method('getAttributeId')->willReturn($attributeId);
        $eavSetup->expects($this->exactly($created))->method('addAttribute');

        $setupHelper = $this->createMock(Setup::class);
        $setupHelper->method('getEavSetup')->willReturn($eavSetup);
        $setupHelper->expects($this->once())->method('addAttributeToSetAndGroup');

        (new ExcludeFromSitemapAttribute($this->createStub(ModuleDataSetupInterface::class), $setupHelper))->apply();
    }

    /**
     * Returns the ID of the existing attribute and the number of new attributes.
     *
     * @return array
     * @phpstan-return array<string, array{int|false, int}>
     */
    public static function getInstallations(): array
    {
        return ['new installation' => [false, 1], 'update' => [165, 0]];
    }
}
