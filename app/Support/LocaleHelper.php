<?php

if (!function_exists('dr_supported_locales')) {
    function dr_supported_locales(): array
    {
        return config('app.supported_locales', ['th', 'en']);
    }
}

if (!function_exists('dr_locale')) {
    function dr_locale(): string
    {
        $locale = app()->getLocale();
        return in_array($locale, dr_supported_locales(), true) ? $locale : 'th';
    }
}

if (!function_exists('dr_is_en')) {
    function dr_is_en(): bool
    {
        return dr_locale() === 'en';
    }
}

if (!function_exists('dr_t_field')) {
    /**
     * Resolve a localized field from an Eloquent model, stdClass, or array.
     * Falls back to the Thai primary field when *_en is missing or empty.
     *
     * @param mixed $item
     */
    function dr_t_field($item, string $field, string $fallback = ''): string
    {
        if (empty($item)) {
            return $fallback;
        }

        $readProp = function ($source, string $key) {
            if (is_array($source)) {
                return $source[$key] ?? null;
            }
            if (is_object($source)) {
                return isset($source->{$key}) ? $source->{$key} : null;
            }
            return null;
        };

        if (dr_is_en()) {
            $enVal = $readProp($item, $field . '_en');
            if (is_string($enVal) && trim($enVal) !== '') {
                return $enVal;
            }
        }

        $thVal = $readProp($item, $field);
        if (is_string($thVal) && trim($thVal) !== '') {
            return $thVal;
        }

        return $fallback;
    }
}

if (!function_exists('dr_hreflang_url')) {
    /**
     * Build a canonical/alternate URL with ?lang= query parameter for SEO hreflang tags.
     */
    function dr_hreflang_url(string $locale, ?string $baseUrl = null): string
    {
        $url = $baseUrl ?: url()->current();
        $query = request()->query();
        unset($query['lang']);
        $query['lang'] = $locale;
        return $url . '?' . http_build_query($query);
    }
}
