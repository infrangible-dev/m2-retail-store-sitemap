<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Setup\Patch\Data;

use Infrangible\Core\Helper\Setup;
use Infrangible\RetailStore\Model\Store;
use Infrangible\RetailStore\Setup\Patch\Data\RetailStoreEntity;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Validator\ValidateException;

/**
 * Adds the attribute "exclude_from_sitemap" to retail stores.
 *
 * Installations of version 1 already have the attribute; it and its values stay as they are.
 */
class ExcludeFromSitemapAttribute implements DataPatchInterface
{
    /** Code of the attribute. */
    public const ATTRIBUTE_CODE = 'exclude_from_sitemap';

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param Setup $setupHelper
     */
    public function __construct(
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected Setup $setupHelper
    ) {
    }

    /**
     * Adds the attribute, if it does not exist, and adds it to the attribute set.
     *
     * @return $this
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function apply(): static
    {
        $eavSetup = $this->setupHelper->getEavSetup($this->moduleDataSetup);

        if (! $eavSetup->getAttributeId(Store::ENTITY, self::ATTRIBUTE_CODE)) {
            $eavSetup->addAttribute(
                Store::ENTITY,
                self::ATTRIBUTE_CODE,
                [
                    'label'        => 'Exclude from Sitemap',
                    'type'         => 'int',
                    'source'       => Boolean::class,
                    'input'        => 'boolean',
                    'default'      => '0',
                    'global'       => ScopedAttributeInterface::SCOPE_GLOBAL,
                    'required'     => false,
                    'user_defined' => false
                ]
            );
        }

        $this->setupHelper->addAttributeToSetAndGroup(
            $eavSetup,
            Store::ENTITY,
            self::ATTRIBUTE_CODE,
            RetailStoreEntity::ATTRIBUTE_SET,
            RetailStoreEntity::ATTRIBUTE_SET,
            400
        );

        return $this;
    }

    /**
     * Returns the patches that have to run first: the one that adds the retail stores.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [RetailStoreEntity::class];
    }

    /**
     * Returns other names of the patch: none.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
