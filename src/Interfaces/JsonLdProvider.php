<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Interfaces;

use Clesson\JsonLd\Models\JsonLdContext;
use JsonSerializable;

/**
 * Implemented by pages, elements or any other record that contributes schema.org nodes.
 *
 * A provider returns a list of nodes. Each node is an associative array (or a
 * JsonSerializable object) such as ['@type' => 'FAQPage', 'mainEntity' => [...]].
 * Returning an empty list contributes nothing.
 *
 * @package Clesson\JsonLd
 * @subpackage Interfaces
 */
interface JsonLdProvider
{
    /**
     * Returns the schema.org nodes of this record.
     *
     * @param JsonLdContext $context The page, locale and URL helpers of the current request.
     * @return array<int, array<string, mixed>|JsonSerializable>
     */
    public function provideJsonLd(JsonLdContext $context): array;
}
