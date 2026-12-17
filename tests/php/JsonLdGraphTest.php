<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Models\JsonLdGraph;
use JsonSerializable;
use SilverStripe\Dev\SapphireTest;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class JsonLdGraphTest extends SapphireTest
{
    protected $usesDatabase = false;

    public function testIsEmptyWithoutNodes(): void
    {
        $graph = JsonLdGraph::create()->addAll([[], 'invalid', null]);

        $this->assertTrue($graph->isEmpty());
        $this->assertSame([], $graph->toArray());
    }

    public function testMergesNodesWithSameId(): void
    {
        $graph = JsonLdGraph::create()
            ->add(['@type' => 'WebPage', '@id' => 'https://example.com/#webpage', 'name' => 'Home'])
            ->add(['@type' => 'Event', 'name' => 'Party'])
            ->add(['@type' => 'WebPage', '@id' => 'https://example.com/#webpage', 'inLanguage' => 'de-DE']);

        $this->assertCount(2, $graph->getNodes());
        $this->assertSame('de-DE', $graph->getNodes()[0]['inLanguage']);
        $this->assertSame('Home', $graph->getNodes()[0]['name']);
    }

    public function testAcceptsJsonSerializableAndDropsSchemaOrgContext(): void
    {
        $node = new class implements JsonSerializable {
            public function jsonSerialize(): array
            {
                return ['@context' => 'https://schema.org', '@type' => 'Person', 'name' => 'Ada'];
            }
        };

        $graph = JsonLdGraph::create()->add($node);

        $this->assertSame([['@type' => 'Person', 'name' => 'Ada']], $graph->getNodes());
        $this->assertSame('https://schema.org', $graph->toArray()['@context']);
    }

    public function testAddsListOfNodes(): void
    {
        $graph = JsonLdGraph::create()->add([['@type' => 'Person'], ['@type' => 'Place']]);

        $this->assertCount(2, $graph->getNodes());
    }
}
