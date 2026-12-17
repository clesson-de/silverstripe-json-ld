<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Models\JsonLdGraph;
use Clesson\JsonLd\Services\JsonLdRenderer;
use SilverStripe\Dev\SapphireTest;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class JsonLdRendererTest extends SapphireTest
{
    protected $usesDatabase = false;

    public function testRendersNothingForEmptyGraph(): void
    {
        $this->assertSame('', JsonLdRenderer::singleton()->render(JsonLdGraph::create()));
    }

    public function testRendersScriptBlock(): void
    {
        $html = JsonLdRenderer::singleton()->render(JsonLdGraph::create()->add(['@type' => 'Person', 'name' => 'Jörg']));

        $this->assertSame(
            '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Person","name":"Jörg"}]}</script>',
            $html
        );
    }

    public function testContentCannotCloseTheScriptElement(): void
    {
        $html = JsonLdRenderer::singleton()->render(
            JsonLdGraph::create()->add(['@type' => 'Thing', 'name' => '</script><script>alert(1)</script> & <!--'])
        );

        $this->assertSame(1, substr_count($html, '</script>'));
        $this->assertStringNotContainsString('<!--', $html);
        $this->assertStringContainsString('</script>', $html);
    }
}
