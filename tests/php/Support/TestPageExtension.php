<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests\Support;

use Clesson\JsonLd\Models\JsonLdContext;
use Clesson\JsonLd\Models\JsonLdGraph;
use SilverStripe\Core\Extension;
use SilverStripe\Dev\TestOnly;

/**
 * Uses both extension hooks.
 *
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class TestPageExtension extends Extension implements TestOnly
{
    /**
     * Adds an Organization node.
     *
     * @param array<int, mixed> $nodes
     * @param JsonLdContext $context
     * @return void
     */
    protected function updateJsonLd(array &$nodes, JsonLdContext $context): void
    {
        $nodes[] = ['@type' => 'Organization', 'name' => 'Hook ' . $context->getPage()->Title];
    }

    /**
     * Marks the graph as touched.
     *
     * @param JsonLdGraph $graph
     * @param JsonLdContext $context
     * @return void
     */
    protected function updateJsonLdGraph(JsonLdGraph $graph, JsonLdContext $context): void
    {
        $graph->add(['@type' => 'Thing', 'name' => 'graph hook']);
    }
}
