<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Extensions;

use Clesson\JsonLd\Services\JsonLdCollector;
use Clesson\JsonLd\Services\JsonLdRenderer;
use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Extension;
use SilverStripe\View\Requirements;

/**
 * Inserts the JSON-LD block of the current page into <head>, if there is any data.
 *
 * Switch off with ContentController.json_ld_auto_inject: false and use $JsonLdScript
 * in the template instead.
 *
 * @package Clesson\JsonLd
 * @subpackage Extensions
 * @extends Extension<ContentController>
 */
class ContentControllerJsonLdExtension extends Extension
{
    /** Requirements id of the head tag, so it is inserted only once. */
    public const string REQUIREMENT_ID = 'clesson-json-ld';

    /**
     * Whether the block is inserted into <head> automatically.
     *
     * @config
     * @var bool
     */
    private static bool $json_ld_auto_inject = true;

    /**
     * Collects and inserts the block after the controller was initialised.
     *
     * @return void
     */
    protected function onAfterInit(): void
    {
        $controller = $this->getOwner();
        if (!$controller->config()->get('json_ld_auto_inject')) {
            return;
        }
        $page = $controller->data();
        if (!$page instanceof SiteTree || !$page->exists()) {
            return;
        }
        $html = JsonLdRenderer::singleton()->render(JsonLdCollector::singleton()->collect($page));
        if ($html !== '') {
            Requirements::insertHeadTags($html, self::REQUIREMENT_ID);
        }
    }
}
