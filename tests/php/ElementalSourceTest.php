<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Services\JsonLdCollector;
use Clesson\JsonLd\Sources\ElementalSource;
use Clesson\JsonLd\Tests\Support\TestElementalPage;
use Clesson\JsonLd\Tests\Support\TestListElement;
use Clesson\JsonLd\Tests\Support\TestProviderElement;
use DNADesign\Elemental\Models\BaseElement;
use DNADesign\Elemental\Models\ElementalArea;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\SapphireTest;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class ElementalSourceTest extends SapphireTest
{
    protected $usesDatabase = true;

    protected static $extra_dataobjects = [
        TestElementalPage::class,
        TestProviderElement::class,
        TestListElement::class,
    ];

    public function testElementalSourceIsRegistered(): void
    {
        $classes = array_map('get_class', JsonLdCollector::singleton()->getSources());

        $this->assertContains(ElementalSource::class, $classes);
    }

    public function testPageWithoutProvidingElementsHasEmptyGraph(): void
    {
        $page = $this->createPage();
        $this->addElement($page->ElementalArea(), BaseElement::create(['Title' => 'Text']));

        $this->assertTrue(JsonLdCollector::singleton()->collect($page)->isEmpty());
    }

    public function testCollectsAndMergesElementsOfAllAreas(): void
    {
        $page = $this->createPage();
        $this->addElement($page->ElementalArea(), TestProviderElement::create(['Title' => 'Question 1']));
        $this->addElement($page->Sidebar(), TestProviderElement::create(['Title' => 'Question 2']));

        $nodes = JsonLdCollector::singleton()->collect($page)->getNodes();

        $this->assertSame(['WebPage', 'FAQPage'], array_column($nodes, '@type'));
        $this->assertSame(['Question 1', 'Question 2'], array_column($nodes[1]['mainEntity'], 'name'));
    }

    public function testSkipsElementsThatCannotBeViewed(): void
    {
        $page = $this->createPage();
        $this->addElement($page->ElementalArea(), TestProviderElement::create(['Title' => 'Secret', 'Hidden' => true]));

        $this->assertTrue(JsonLdCollector::singleton()->collect($page)->isEmpty());
    }

    public function testWalksNestedAreasUpToMaxDepth(): void
    {
        $page = $this->createPage();
        $list = TestListElement::create(['Title' => 'List']);
        $this->addElement($page->ElementalArea(), $list);
        $nestedArea = ElementalArea::create(['OwnerClassName' => TestListElement::class]);
        $nestedArea->write();
        $list->ElementsID = $nestedArea->ID;
        $list->write();
        $this->addElement($nestedArea, TestProviderElement::create(['Title' => 'Nested']));

        $this->assertFalse(JsonLdCollector::singleton()->collect($page)->isEmpty());

        Config::modify()->set(ElementalSource::class, 'max_depth', 1);
        $this->assertTrue(JsonLdCollector::singleton()->collect($page)->isEmpty());
    }

    /**
     * Creates a page with both areas (Elemental only creates them on dev/build or in the CMS).
     */
    private function createPage(): TestElementalPage
    {
        $page = TestElementalPage::create(['Title' => 'FAQ', 'URLSegment' => 'faq']);
        foreach (['ElementalArea', 'Sidebar'] as $relation) {
            $area = ElementalArea::create(['OwnerClassName' => TestElementalPage::class]);
            $area->write();
            $page->{$relation . 'ID'} = $area->ID;
        }
        $page->write();
        return $page;
    }

    /**
     * Adds an element to an area.
     */
    private function addElement(ElementalArea $area, BaseElement $element): void
    {
        $element->ParentID = $area->ID;
        $element->write();
    }
}
