<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Helpers\NodeMerger;
use PHPUnit\Framework\TestCase;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class NodeMergerTest extends TestCase
{
    public function testAddsMissingPropertiesAndKeepsFirstScalar(): void
    {
        $merged = NodeMerger::merge(['name' => 'First'], ['name' => 'Second', 'url' => 'https://example.com']);

        $this->assertSame(['name' => 'First', 'url' => 'https://example.com'], $merged);
    }

    public function testCombinesTypesAndLists(): void
    {
        $merged = NodeMerger::merge(
            ['@type' => 'WebPage', 'mainEntity' => [['name' => 'A']]],
            ['@type' => 'FAQPage', 'mainEntity' => [['name' => 'A'], ['name' => 'B']]]
        );

        $this->assertSame(['WebPage', 'FAQPage'], $merged['@type']);
        $this->assertSame([['name' => 'A'], ['name' => 'B']], $merged['mainEntity']);
    }

    public function testKeepsSingleTypeAsString(): void
    {
        $this->assertSame('WebPage', NodeMerger::merge(['@type' => 'WebPage'], ['@type' => 'WebPage'])['@type']);
    }

    public function testMergesNestedObjects(): void
    {
        $merged = NodeMerger::merge(['author' => ['name' => 'Kai']], ['author' => ['url' => 'https://example.com']]);

        $this->assertSame(['name' => 'Kai', 'url' => 'https://example.com'], $merged['author']);
    }
}
