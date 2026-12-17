<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Helpers;

use Clesson\JsonLd\Interfaces\JsonLdProvider;
use Clesson\JsonLd\Models\JsonLdContext;

/**
 * Reads the nodes of one record: from JsonLdProvider and from the updateJsonLd extension hook.
 *
 * @package Clesson\JsonLd
 * @subpackage Helpers
 */
class JsonLdNodeResolver
{
    /** Extension hook that lets extensions add or change the nodes of a record. */
    public const string HOOK = 'updateJsonLd';

    /**
     * Returns the nodes the record contributes.
     *
     * Extensions implement updateJsonLd(array &$nodes, JsonLdContext $context).
     *
     * @param object $record A page, element or any other record.
     * @param JsonLdContext $context
     * @return array<int, mixed>
     */
    public static function resolve(object $record, JsonLdContext $context): array
    {
        $nodes = $record instanceof JsonLdProvider ? $record->provideJsonLd($context) : [];
        if (method_exists($record, 'extend')) {
            $record->extend(self::HOOK, $nodes, $context);
        }
        return $nodes;
    }
}
