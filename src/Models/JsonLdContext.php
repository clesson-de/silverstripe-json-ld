<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Models;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Injector\Injectable;

/**
 * Describes the page JSON-LD is collected for and offers helpers for stable node ids.
 *
 * @package Clesson\JsonLd
 * @subpackage Models
 */
class JsonLdContext
{
    use Injectable;

    /** Fragment of the @id of the WebPage node, e.g. https://example.com/about/#webpage. */
    public const string WEB_PAGE_FRAGMENT = 'webpage';

    /** schema.org type of the page node returned by webPageNode(). */
    public const string WEB_PAGE_TYPE = 'WebPage';

    /**
     * @param SiteTree $page The page that is rendered.
     * @param string $locale The content language as BCP 47 tag, e.g. "de-DE".
     */
    public function __construct(
        private readonly SiteTree $page,
        private readonly string $locale,
    ) {
    }

    /**
     * Returns the page that is rendered.
     *
     * @return SiteTree
     */
    public function getPage(): SiteTree
    {
        return $this->page;
    }

    /**
     * Returns the content language as BCP 47 tag, e.g. "de-DE".
     *
     * @return string
     */
    public function getLocale(): string
    {
        return $this->locale;
    }

    /**
     * Returns the absolute URL of the page (Fluent-aware if Fluent is installed).
     *
     * @return string
     */
    public function getPageUrl(): string
    {
        return (string) $this->page->AbsoluteLink();
    }

    /**
     * Returns a node id on the page URL, e.g. nodeId('faq') → https://example.com/about/#faq.
     *
     * Nodes with the same @id are merged in the graph, so stable ids let several
     * providers contribute to one node.
     *
     * @param string $fragment The fragment without or with leading "#".
     * @return string
     */
    public function nodeId(string $fragment): string
    {
        return $this->getPageUrl() . '#' . ltrim($fragment, '#');
    }

    /**
     * Returns the @id of the WebPage node of this page.
     *
     * @return string
     */
    public function getPageId(): string
    {
        return $this->nodeId(self::WEB_PAGE_FRAGMENT);
    }

    /**
     * Returns a minimal WebPage node for this page.
     *
     * Providers add it when they want to refer to the page, e.g. via isPartOf.
     * It is never added automatically, and several copies merge into one node.
     *
     * @return array<string, string>
     */
    public function webPageNode(): array
    {
        return [
            '@type' => self::WEB_PAGE_TYPE,
            '@id' => $this->getPageId(),
            'url' => $this->getPageUrl(),
            'name' => (string) $this->page->Title,
            'inLanguage' => $this->locale,
        ];
    }
}
