<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests\Support;

use Clesson\JsonLd\Interfaces\JsonLdProvider;
use Clesson\JsonLd\Models\JsonLdContext;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Dev\TestOnly;

/**
 * Page that provides a WebPage and an Event node.
 *
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class TestProviderPage extends SiteTree implements JsonLdProvider, TestOnly
{
    private static string $table_name = 'JsonLdTest_ProviderPage';

    /**
     * {@inheritDoc}
     */
    public function provideJsonLd(JsonLdContext $context): array
    {
        return [
            $context->webPageNode(),
            ['@type' => 'Event', 'name' => $this->Title . ' event'],
        ];
    }
}
