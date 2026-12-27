<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStoreSitemap\Test\Unit\Observer;

use Infrangible\BackendWidget\Block\Form as FormBlock;
use Infrangible\RetailStoreSitemap\Observer\Form;
use Magento\Framework\Data\Form as DataForm;
use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests the field in the form of retail stores.
 */
class FormTest extends TestCase
{
    /**
     * The field is added in an own fieldset, with "No" as default.
     *
     * @return void
     */
    public function testAddsField(): void
    {
        $fieldSet = $this->createStub(Fieldset::class);

        $form = $this->createStub(DataForm::class);
        $form->method('addFieldset')->willReturn($fieldSet);

        $block = $this->createMock(FormBlock::class);
        $block->expects($this->once())
            ->method('addYesNoDefaultField')
            ->with($fieldSet, 'exclude_from_sitemap', 'Exclude from Sitemap', 0);

        (new Form())->execute(new Observer(['form' => $form, 'block' => $block]));
    }

    /**
     * Events without a form are ignored.
     *
     * @return void
     */
    public function testIgnoresOtherEvents(): void
    {
        $block = $this->createMock(FormBlock::class);
        $block->expects($this->never())->method('addYesNoDefaultField');

        (new Form())->execute(new Observer(['block' => $block]));
    }
}
