<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Models;

use Clesson\JsonLd\Helpers\NodeMerger;
use JsonSerializable;
use SilverStripe\Core\Injector\Injectable;

/**
 * Collects the schema.org nodes of one page.
 *
 * Nodes with the same @id are merged into one node. The graph is rendered as a
 * single document with one @context and all nodes under @graph.
 *
 * @package Clesson\JsonLd
 * @subpackage Models
 */
class JsonLdGraph
{
    use Injectable;

    /** JSON-LD keyword for the vocabulary. */
    public const string KEYWORD_CONTEXT = '@context';

    /** JSON-LD keyword for the list of nodes. */
    public const string KEYWORD_GRAPH = '@graph';

    /** JSON-LD keyword for the node identifier. */
    public const string KEYWORD_ID = '@id';

    /** The vocabulary used for every node. */
    public const string SCHEMA_ORG = 'https://schema.org';

    /** @var array<int, array<string, mixed>> */
    private array $nodes = [];

    /** @var array<string, int> Position of each node in $nodes by its @id. */
    private array $idIndex = [];

    /**
     * Adds one node. A list of nodes is added node by node.
     *
     * @param array<mixed>|JsonSerializable $node
     * @return static
     */
    public function add(array|JsonSerializable $node): static
    {
        $data = $this->normalise($node);
        if ($data === []) {
            return $this;
        }
        if (array_is_list($data)) {
            return $this->addAll($data);
        }
        $id = $data[self::KEYWORD_ID] ?? null;
        if (is_string($id) && isset($this->idIndex[$id])) {
            $position = $this->idIndex[$id];
            $this->nodes[$position] = NodeMerger::merge($this->nodes[$position], $data);
            return $this;
        }
        $this->append($data);
        return $this;
    }

    /**
     * Adds several nodes. Entries that are neither arrays nor JsonSerializable are ignored.
     *
     * @param iterable<mixed> $nodes
     * @return static
     */
    public function addAll(iterable $nodes): static
    {
        foreach ($nodes as $node) {
            if (is_array($node) || $node instanceof JsonSerializable) {
                $this->add($node);
            }
        }
        return $this;
    }

    /**
     * Whether no node was added.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->nodes === [];
    }

    /**
     * Returns all nodes in the order they were added.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getNodes(): array
    {
        return $this->nodes;
    }

    /**
     * Returns the JSON-LD document. Empty if the graph is empty.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->isEmpty()) {
            return [];
        }
        return [
            self::KEYWORD_CONTEXT => self::SCHEMA_ORG,
            self::KEYWORD_GRAPH => $this->nodes,
        ];
    }

    /**
     * Appends a new node and remembers its @id.
     *
     * @param array<string, mixed> $data
     * @return void
     */
    private function append(array $data): void
    {
        $this->nodes[] = $data;
        $id = $data[self::KEYWORD_ID] ?? null;
        if (is_string($id)) {
            $this->idIndex[$id] = array_key_last($this->nodes);
        }
    }

    /**
     * Converts a node to an array and drops a schema.org @context, which the graph sets once.
     *
     * @param array<mixed>|JsonSerializable $node
     * @return array<mixed>
     */
    private function normalise(array|JsonSerializable $node): array
    {
        $data = $node instanceof JsonSerializable ? $node->jsonSerialize() : $node;
        if (!is_array($data)) {
            return [];
        }
        if ($this->isSchemaOrgContext($data[self::KEYWORD_CONTEXT] ?? null)) {
            unset($data[self::KEYWORD_CONTEXT]);
        }
        return $data;
    }

    /**
     * Whether the value names the schema.org vocabulary (http or https, with or without slash).
     *
     * @param mixed $value
     * @return bool
     */
    private function isSchemaOrgContext(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }
        return preg_match('#^https?://schema\.org/?$#i', $value) === 1;
    }
}
