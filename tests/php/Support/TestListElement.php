<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests\Support;

use DNADesign\Elemental\Models\BaseElement;
use DNADesign\Elemental\Models\ElementalArea;
use SilverStripe\Dev\TestOnly;

/**
 * Element that holds a nested area, like an element list.
 *
 * @package Clesson\JsonLd
 * @subpackage Tests
 * @method ElementalArea Elements()
 */
class TestListElement extends BaseElement implements TestOnly
{
    private static string $table_name = 'JsonLdTest_ListElement';

    private static array $has_one = ['Elements' => ElementalArea::class];

    private static array $owns = ['Elements'];
}
