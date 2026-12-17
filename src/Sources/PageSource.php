<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Sources;

use Clesson\JsonLd\Helpers\JsonLdNodeResolver;
use Clesson\JsonLd\Interfaces\JsonLdSource;
use Clesson\JsonLd\Models\JsonLdContext;
use Clesson\JsonLd\Models\JsonLdGraph;
use SilverStripe\Core\Injector\Injectable;

/**
 * Adds the nodes of the page itself (JsonLdProvider and updateJsonLd hook).
 *
 * @package Clesson\JsonLd
 * @subpackage Sources
 */
class PageSource implements JsonLdSource
{
    use Injectable;

    /**
     * {@inheritDoc}
     */
    public function collect(JsonLdContext $context, JsonLdGraph $graph): void
    {
        $graph->addAll(JsonLdNodeResolver::resolve($context->getPage(), $context));
    }
}
