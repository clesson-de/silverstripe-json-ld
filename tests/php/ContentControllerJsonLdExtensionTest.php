<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Extensions\ContentControllerJsonLdExtension;
use Clesson\JsonLd\Tests\Support\TestProviderPage;
use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\View\Requirements;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class ContentControllerJsonLdExtensionTest extends SapphireTest
{
    protected $usesDatabase = true;

    protected static $extra_dataobjects = [TestProviderPage::class];

    protected function setUp(): void
    {
        parent::setUp();
        Requirements::clear();
    }

    public function testInsertsHeadTagForPageWithData(): void
    {
        $this->initController(TestProviderPage::create(['Title' => 'About']));

        $this->assertStringContainsString('application/ld+json', $this->headTag());
    }

    public function testInsertsNothingForPageWithoutData(): void
    {
        $this->initController(SiteTree::create(['Title' => 'Plain']));

        $this->assertSame('', $this->headTag());
    }

    public function testAutoInjectCanBeSwitchedOff(): void
    {
        Config::modify()->set(ContentController::class, 'json_ld_auto_inject', false);
        $this->initController(TestProviderPage::create(['Title' => 'About']));

        $this->assertSame('', $this->headTag());
    }

    /**
     * Writes the page and runs the onAfterInit hook of its controller.
     */
    private function initController(SiteTree $page): void
    {
        $page->write();
        ContentController::create($page)->extend('onAfterInit');
    }

    /**
     * Returns the inserted head tag or an empty string.
     */
    private function headTag(): string
    {
        $tags = Requirements::backend()->getCustomHeadTags();
        return (string) ($tags[ContentControllerJsonLdExtension::REQUIREMENT_ID] ?? '');
    }
}
