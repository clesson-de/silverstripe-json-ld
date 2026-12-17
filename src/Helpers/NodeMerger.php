<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Helpers;

/**
 * Merges two nodes that share the same @id.
 *
 * Rules: missing properties are added, nested objects are merged recursively,
 * lists are combined without duplicates, several @type values become a list,
 * and for conflicting scalar values the value added first wins.
 *
 * @package Clesson\JsonLd
 * @subpackage Helpers
 */
class NodeMerger
{
    /** JSON-LD keyword for the node type. */
    private const string KEYWORD_TYPE = '@type';

    /**
     * Merges $incoming into $existing.
     *
     * @param array<mixed> $existing The node that is already in the graph.
     * @param array<mixed> $incoming The node that is added.
     * @return array<mixed>
     */
    public static function merge(array $existing, array $incoming): array
    {
        foreach ($incoming as $key => $value) {
            $existing[$key] = array_key_exists($key, $existing)
                ? self::mergeValue((string) $key, $existing[$key], $value)
                : $value;
        }
        return $existing;
    }

    /**
     * Merges one property value.
     *
     * @param string $key
     * @param mixed $existing
     * @param mixed $incoming
     * @return mixed
     */
    private static function mergeValue(string $key, mixed $existing, mixed $incoming): mixed
    {
        if ($key === self::KEYWORD_TYPE) {
            return self::mergeTypes($existing, $incoming);
        }
        if (!is_array($existing) || !is_array($incoming)) {
            return $existing;
        }
        if (array_is_list($existing) && array_is_list($incoming)) {
            return self::mergeLists($existing, $incoming);
        }
        if (!array_is_list($existing) && !array_is_list($incoming)) {
            return self::merge($existing, $incoming);
        }
        return $existing;
    }

    /**
     * Combines two @type values; a single type stays a string.
     *
     * @param mixed $existing
     * @param mixed $incoming
     * @return mixed
     */
    private static function mergeTypes(mixed $existing, mixed $incoming): mixed
    {
        $types = self::mergeLists((array) $existing, (array) $incoming);
        return count($types) === 1 ? $types[0] : $types;
    }

    /**
     * Appends the entries of $incoming that $existing does not contain yet.
     *
     * @param array<mixed> $existing
     * @param array<mixed> $incoming
     * @return array<int, mixed>
     */
    private static function mergeLists(array $existing, array $incoming): array
    {
        $result = array_values($existing);
        foreach ($incoming as $item) {
            if (!in_array($item, $result, true)) {
                $result[] = $item;
            }
        }
        return $result;
    }
}
