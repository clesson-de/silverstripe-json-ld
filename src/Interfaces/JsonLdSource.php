<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Interfaces;

use Clesson\JsonLd\Models\JsonLdContext;
use Clesson\JsonLd\Models\JsonLdGraph;

/**
 * A source collects nodes for one page and adds them to the graph.
 *
 * Sources are registered under JsonLdCollector.sources and run in the configured order.
 *
 * @package Clesson\JsonLd
 * @subpackage Interfaces
 */
interface JsonLdSource
{
    /**
     * Adds the nodes this source knows about to the graph.
     *
     * @param JsonLdContext $context The page, locale and URL helpers of the current request.
     * @param JsonLdGraph $graph The graph of the current page.
     * @return void
     */
    public function collect(JsonLdContext $context, JsonLdGraph $graph): void;
}
