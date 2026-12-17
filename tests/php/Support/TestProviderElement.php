<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests\Support;

use Clesson\JsonLd\Interfaces\JsonLdProvider;
use Clesson\JsonLd\Models\JsonLdContext;
use DNADesign\Elemental\Models\BaseElement;
use SilverStripe\Dev\TestOnly;

/**
 * Element that adds a Question to the FAQPage of the page.
 *
 * @package Clesson\JsonLd
 * @subpackage Tests
 * @property bool $Hidden
 */
class TestProviderElement extends BaseElement implements JsonLdProvider, TestOnly
{
    private static string $table_name = 'JsonLdTest_ProviderElement';

    private static array $db = ['Hidden' => 'Boolean'];

    /**
     * Hidden elements may not be viewed.
     *
     * @param mixed $member
     * @return bool
     */
    public function canView($member = null)
    {
        return !$this->Hidden && parent::canView($member);
    }

    /**
     * {@inheritDoc}
     */
    public function provideJsonLd(JsonLdContext $context): array
    {
        return [
            $context->webPageNode(),
            [
                '@type' => 'FAQPage',
                '@id' => $context->nodeId('faq'),
                'isPartOf' => ['@id' => $context->getPageId()],
                'mainEntity' => [['@type' => 'Question', 'name' => $this->Title]],
            ],
        ];
    }
}
