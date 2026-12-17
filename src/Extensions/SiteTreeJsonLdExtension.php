<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Extensions;

use Clesson\JsonLd\Models\JsonLdGraph;
use Clesson\JsonLd\Services\JsonLdCollector;
use Clesson\JsonLd\Services\JsonLdRenderer;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBField;
use SilverStripe\ORM\FieldType\DBHTMLText;

/**
 * Gives every page access to its JSON-LD graph and script block.
 *
 * Adds no database fields. In templates, $JsonLdScript renders the script block
 * (only needed if automatic output in <head> is switched off).
 *
 * @package Clesson\JsonLd
 * @subpackage Extensions
 * @extends Extension<SiteTree>
 * @property-read JsonLdGraph $JsonLdGraph
 * @property-read DBHTMLText $JsonLdScript
 */
class SiteTreeJsonLdExtension extends Extension
{
    /**
     * Returns the collected graph of the page.
     *
     * @return JsonLdGraph
     */
    public function getJsonLdGraph(): JsonLdGraph
    {
        return JsonLdCollector::singleton()->collect($this->getOwner());
    }

    /**
     * Returns the script block of the page, or an empty fragment without data.
     *
     * @return DBHTMLText
     */
    public function getJsonLdScript(): DBHTMLText
    {
        $html = JsonLdRenderer::singleton()->render($this->getJsonLdGraph());
        return DBField::create_field('HTMLFragment', $html);
    }
}
