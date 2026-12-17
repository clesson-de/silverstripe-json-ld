<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Services;

use Clesson\JsonLd\Models\JsonLdGraph;
use JsonException;
use Psr\Log\LoggerInterface;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Injector\Injectable;
use SilverStripe\Core\Injector\Injector;

/**
 * Renders a graph as <script type="application/ld+json"> block.
 *
 * "<", ">" and "&" are escaped as unicode sequences, so content from the CMS
 * cannot close the script element.
 *
 * @package Clesson\JsonLd
 * @subpackage Services
 */
class JsonLdRenderer
{
    use Injectable;
    use Configurable;

    /** Flags that keep the JSON safe inside an HTML script element. */
    private const int JSON_FLAGS = JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_UNESCAPED_SLASHES
        | JSON_UNESCAPED_UNICODE
        | JSON_INVALID_UTF8_SUBSTITUTE
        | JSON_THROW_ON_ERROR;

    /**
     * Whether the JSON is indented, e.g. for debugging.
     *
     * @config
     * @var bool
     */
    private static bool $pretty_print = false;

    /**
     * Returns the script block, or an empty string if the graph is empty.
     *
     * @param JsonLdGraph $graph
     * @return string
     */
    public function render(JsonLdGraph $graph): string
    {
        if ($graph->isEmpty()) {
            return '';
        }
        $json = $this->encode($graph->toArray());
        if ($json === '') {
            return '';
        }
        return '<script type="application/ld+json">' . $json . '</script>';
    }

    /**
     * Encodes data as JSON. Returns an empty string and logs a warning if that fails.
     *
     * @param array<mixed> $data
     * @return string
     */
    public function encode(array $data): string
    {
        try {
            return json_encode($data, $this->flags());
        } catch (JsonException $exception) {
            Injector::inst()->get(LoggerInterface::class)->warning(
                'JSON-LD could not be encoded: ' . $exception->getMessage()
            );
            return '';
        }
    }

    /**
     * Returns the json_encode flags.
     *
     * @return int
     */
    private function flags(): int
    {
        return static::config()->get('pretty_print') ? self::JSON_FLAGS | JSON_PRETTY_PRINT : self::JSON_FLAGS;
    }
}
