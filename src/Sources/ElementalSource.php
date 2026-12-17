<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Sources;

use Clesson\JsonLd\Helpers\JsonLdNodeResolver;
use Clesson\JsonLd\Interfaces\JsonLdSource;
use Clesson\JsonLd\Models\JsonLdContext;
use Clesson\JsonLd\Models\JsonLdGraph;
use DNADesign\Elemental\Models\BaseElement;
use DNADesign\Elemental\Models\ElementalArea;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Injector\Injectable;
use SilverStripe\ORM\DataObject;

/**
 * Adds the nodes of all visible elements in all elemental areas of the page.
 *
 * Every has_one relation to an ElementalArea is used, so pages with several areas
 * work. Elements that hold areas themselves (e.g. element lists) are walked
 * recursively up to max_depth. Only registered if Elemental is installed.
 *
 * @package Clesson\JsonLd
 * @subpackage Sources
 */
class ElementalSource implements JsonLdSource
{
    use Injectable;
    use Configurable;

    /** has_one of an element that points to its own area and must not be walked. */
    private const string PARENT_RELATION = 'Parent';

    /**
     * How deep nested areas are walked. The areas of the page are level 1.
     *
     * @config
     * @var int
     */
    private static int $max_depth = 5;

    /**
     * {@inheritDoc}
     */
    public function collect(JsonLdContext $context, JsonLdGraph $graph): void
    {
        $this->collectAreas($context->getPage(), $context, $graph, 1);
    }

    /**
     * Collects the elements of all areas of a record.
     *
     * @param DataObject $record A page or an element.
     * @param JsonLdContext $context
     * @param JsonLdGraph $graph
     * @param int $depth
     * @return void
     */
    private function collectAreas(DataObject $record, JsonLdContext $context, JsonLdGraph $graph, int $depth): void
    {
        if ($depth > (int) static::config()->get('max_depth')) {
            return;
        }
        foreach ($this->areasOf($record) as $area) {
            foreach ($area->Elements() as $element) {
                $this->collectElement($element, $context, $graph, $depth);
            }
        }
    }

    /**
     * Collects one element and its nested areas, if the element may be viewed.
     *
     * @param BaseElement $element
     * @param JsonLdContext $context
     * @param JsonLdGraph $graph
     * @param int $depth
     * @return void
     */
    private function collectElement(BaseElement $element, JsonLdContext $context, JsonLdGraph $graph, int $depth): void
    {
        if (!$element->canView()) {
            return;
        }
        $graph->addAll(JsonLdNodeResolver::resolve($element, $context));
        $this->collectAreas($element, $context, $graph, $depth + 1);
    }

    /**
     * Returns the existing elemental areas a record holds via has_one.
     *
     * @param DataObject $record
     * @return ElementalArea[]
     */
    private function areasOf(DataObject $record): array
    {
        $areas = [];
        foreach ($record->hasOne() as $relation => $spec) {
            $class = is_array($spec) ? ($spec['class'] ?? '') : $spec;
            if ($relation === self::PARENT_RELATION || !is_a($class, ElementalArea::class, true)) {
                continue;
            }
            $area = $record->getComponent($relation);
            if ($area->exists()) {
                $areas[] = $area;
            }
        }
        return $areas;
    }
}
