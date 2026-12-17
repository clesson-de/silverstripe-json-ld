<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests\Support;

use DNADesign\Elemental\Extensions\ElementalAreasExtension;
use DNADesign\Elemental\Models\ElementalArea;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Dev\TestOnly;

/**
 * Page with two elemental areas.
 *
 * @package Clesson\JsonLd
 * @subpackage Tests
 * @method ElementalArea ElementalArea()
 * @method ElementalArea Sidebar()
 */
class TestElementalPage extends SiteTree implements TestOnly
{
    private static string $table_name = 'JsonLdTest_ElementalPage';

    private static array $has_one = [
        'ElementalArea' => ElementalArea::class,
        'Sidebar' => ElementalArea::class,
    ];

    private static array $owns = ['ElementalArea', 'Sidebar'];

    private static array $extensions = [ElementalAreasExtension::class];
}
