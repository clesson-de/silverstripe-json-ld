<?php

declare(strict_types=1);

namespace Clesson\JsonLd\Services;

use SilverStripe\Core\Injector\Injectable;
use SilverStripe\i18n\i18n;
use TractorCow\Fluent\State\FluentState;

/**
 * Returns the content language of the current request as BCP 47 tag.
 *
 * Uses the Fluent locale if Fluent is installed and a locale is active,
 * otherwise the Silverstripe locale.
 *
 * @package Clesson\JsonLd
 * @subpackage Services
 */
class LocaleResolver
{
    use Injectable;

    /**
     * Returns the locale as BCP 47 tag, e.g. "de-DE".
     *
     * @return string
     */
    public function resolve(): string
    {
        return str_replace('_', '-', $this->currentLocale());
    }

    /**
     * Returns the locale in Silverstripe notation, e.g. "de_DE".
     *
     * @return string
     */
    private function currentLocale(): string
    {
        if (class_exists(FluentState::class)) {
            $locale = FluentState::singleton()->getLocale();
            if (is_string($locale) && $locale !== '') {
                return $locale;
            }
        }
        return i18n::get_locale();
    }
}
