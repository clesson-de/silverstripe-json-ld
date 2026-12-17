<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Tests;

use Clesson\JsonLd\Services\LocaleResolver;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\i18n\i18n;
use TractorCow\Fluent\State\FluentState;

/**
 * @package Clesson\JsonLd
 * @subpackage Tests
 */
class LocaleResolverTest extends SapphireTest
{
    protected $usesDatabase = false;

    public function testUsesSilverstripeLocaleWithoutFluentLocale(): void
    {
        i18n::set_locale('nl_NL');

        FluentState::singleton()->withState(function (FluentState $state): void {
            $state->setLocale(null);
            $this->assertSame('nl-NL', LocaleResolver::singleton()->resolve());
        });
    }

    public function testUsesFluentLocale(): void
    {
        FluentState::singleton()->withState(function (FluentState $state): void {
            $state->setLocale('de_CH');
            $this->assertSame('de-CH', LocaleResolver::singleton()->resolve());
        });
    }
}
