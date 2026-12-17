<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Services\JsonLdCollector;
use Clesson\JsonLd\Tests\Support\TestPageExtension;
use Clesson\JsonLd\Tests\Support\TestProviderPage;
use InvalidArgumentException;
use SilverStripe\CMS\Model\RedirectorPage;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\SapphireTest;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class JsonLdCollectorTest extends SapphireTest
{
    protected $usesDatabase = true;

    protected static $extra_dataobjects = [TestProviderPage::class];

    public function testPageWithoutDataHasEmptyGraph(): void
    {
        $page = SiteTree::create(['Title' => 'Plain']);
        $page->write();

        $this->assertTrue(JsonLdCollector::singleton()->collect($page)->isEmpty());
        $this->assertSame('', (string) $page->getJsonLdScript());
    }

    public function testCollectsNodesOfProviderPage(): void
    {
        $page = TestProviderPage::create(['Title' => 'About', 'URLSegment' => 'about']);
        $page->write();

        $nodes = JsonLdCollector::singleton()->collect($page)->getNodes();

        $this->assertSame(['WebPage', 'Event'], array_column($nodes, '@type'));
        $this->assertStringEndsWith('/about#webpage', $nodes[0]['@id']);
        $this->assertSame('About event', $nodes[1]['name']);
    }

    public function testExtensionHooksAddNodes(): void
    {
        SiteTree::add_extension(TestPageExtension::class);
        try {
            $page = SiteTree::create(['Title' => 'Hooked']);
            $page->write();

            $nodes = JsonLdCollector::singleton()->collect($page)->getNodes();
        } finally {
            SiteTree::remove_extension(TestPageExtension::class);
        }

        $this->assertSame(['Organization', 'Thing'], array_column($nodes, '@type'));
        $this->assertSame('Hook Hooked', $nodes[0]['name']);
    }

    public function testExcludedPageTypesCollectNothing(): void
    {
        $page = RedirectorPage::create(['Title' => 'Redirect']);

        $this->assertTrue(JsonLdCollector::singleton()->isExcluded($page));

        Config::modify()->merge(JsonLdCollector::class, 'excluded_page_types', [RedirectorPage::class => false]);
        $this->assertFalse(JsonLdCollector::singleton()->isExcluded($page));
    }

    public function testSourceCanBeDisabled(): void
    {
        Config::modify()->merge(JsonLdCollector::class, 'sources', ['page' => false]);
        $page = TestProviderPage::create(['Title' => 'About']);
        $page->write();

        $this->assertTrue(JsonLdCollector::singleton()->collect($page)->isEmpty());
    }

    public function testRejectsInvalidSource(): void
    {
        Config::modify()->merge(JsonLdCollector::class, 'sources', ['broken' => SiteTree::class]);

        $this->expectException(InvalidArgumentException::class);
        JsonLdCollector::singleton()->getSources();
    }
}
