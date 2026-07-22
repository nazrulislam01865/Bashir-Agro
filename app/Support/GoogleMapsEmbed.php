<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Throwable;

class GoogleMapsEmbed
{
    private const DEFAULT_ZOOM = 17;

    public static function normalize(string $url): string
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5));

        if (preg_match('/<iframe[^>]+src=[\"\']([^\"\']+)[\"\']/i', $url, $matches)) {
            $url = trim(html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5));
        }

        if (! filter_var($url, FILTER_VALIDATE_URL) || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https') {
            throw new InvalidArgumentException('Enter a valid HTTPS Google Maps link.');
        }

        self::assertGoogleMapsHost($url);

        if (self::isShortUrl($url)) {
            $url = self::resolveShortUrl($url);
            self::assertGoogleMapsHost($url);
        }

        // Keep Google's genuine Share > Embed URL unchanged. It already contains
        // a complete viewport payload. Generic ?output=embed URLs are normalized
        // below so an exact place identifier can be centred correctly.
        if (self::isGoogleGeneratedEmbedUrl($url)) {
            return $url;
        }

        if ($placeReference = self::extractPlaceReference($url)) {
            return self::buildPlaceEmbedUrl($placeReference['type'], $placeReference['value']);
        }

        if ($coordinates = self::extractCoordinates($url)) {
            return self::buildCoordinateEmbedUrl($coordinates);
        }

        if ($query = self::extractSearchQuery($url)) {
            return self::buildSearchEmbedUrl($query);
        }

        throw new InvalidArgumentException(
            'This Google Maps link could not be converted. Open the location in Google Maps and paste its Share link, full location URL, or iframe embed URL.'
        );
    }

    private static function assertGoogleMapsHost(string $url): void
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));
        $allowed = $host === 'google.com'
            || str_ends_with($host, '.google.com')
            || $host === 'maps.app.goo.gl'
            || ($host === 'goo.gl' && str_starts_with($path, '/maps'));

        if (! $allowed) {
            throw new InvalidArgumentException('Only Google Maps links are allowed.');
        }
    }

    private static function isShortUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));

        return $host === 'maps.app.goo.gl'
            || ($host === 'goo.gl' && str_starts_with($path, '/maps'));
    }

    private static function isGoogleGeneratedEmbedUrl(string $url): bool
    {
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        if (str_contains($path, '/maps/embed/v1/')) {
            return true;
        }

        return str_contains($path, '/maps/embed')
            && isset($query['pb'])
            && is_string($query['pb'])
            && trim($query['pb']) !== '';
    }

    private static function resolveShortUrl(string $url): string
    {
        try {
            $response = Http::timeout(10)
                ->connectTimeout(5)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; BashirAgroMapResolver/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->withOptions([
                    'allow_redirects' => [
                        'max' => 8,
                        'strict' => false,
                        'referer' => true,
                        'track_redirects' => true,
                    ],
                ])
                ->get($url);

            $effectiveUri = method_exists($response, 'effectiveUri') ? $response->effectiveUri() : null;
            $resolved = $effectiveUri ? (string) $effectiveUri : null;

            if (is_string($resolved)
                && filter_var($resolved, FILTER_VALIDATE_URL)
                && $resolved !== $url
                && ! self::isShortUrl($resolved)) {
                return $resolved;
            }

            if ($response->failed()) {
                throw new InvalidArgumentException('The Google Maps short link could not be opened. Please check the link and try again.');
            }

            if (! is_string($resolved) || ! filter_var($resolved, FILTER_VALIDATE_URL)) {
                throw new InvalidArgumentException('The Google Maps short link could not be resolved. Please paste the full Google Maps location URL instead.');
            }

            return $resolved;
        } catch (InvalidArgumentException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw new InvalidArgumentException('The Google Maps short link could not be resolved. Please paste the full Google Maps location URL instead.');
        }
    }

    /**
     * @return array{type: 'cid'|'place_id', value: string}|null
     */
    private static function extractPlaceReference(string $url): ?array
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        if (isset($query['ftid']) && is_string($query['ftid'])) {
            $parts = explode(':', trim($query['ftid']));
            $hexCid = end($parts);

            if (is_string($hexCid) && ($cid = self::hexToDecimalString($hexCid)) !== null) {
                return ['type' => 'cid', 'value' => $cid];
            }
        }

        if (isset($query['cid']) && preg_match('/^\d+$/', (string) $query['cid'])) {
            return ['type' => 'cid', 'value' => (string) $query['cid']];
        }

        foreach (['query_place_id', 'place_id'] as $key) {
            if (isset($query[$key]) && is_string($query[$key]) && trim($query[$key]) !== '') {
                return ['type' => 'place_id', 'value' => trim($query[$key])];
            }
        }

        $decoded = rawurldecode($url);

        if (preg_match('/!1s(ChI[A-Za-z0-9_-]+)/', $decoded, $matches)) {
            return ['type' => 'place_id', 'value' => $matches[1]];
        }

        return null;
    }

    private static function extractCoordinates(string $url): ?string
    {
        $decoded = rawurldecode($url);
        $patterns = [
            '/@(-?\d{1,3}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)/',
            '/!3d(-?\d{1,3}(?:\.\d+)?).*?!4d(-?\d{1,3}(?:\.\d+)?)/',
            '/(?:[?&](?:q|query|ll|destination)=)(-?\d{1,3}(?:\.\d+)?)[,%20+\s]+(-?\d{1,3}(?:\.\d+)?)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $decoded, $matches)) {
                $latitude = (float) $matches[1];
                $longitude = (float) $matches[2];

                if ($latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180) {
                    return $matches[1].','.$matches[2];
                }
            }
        }

        return null;
    }

    private static function extractSearchQuery(string $url): ?string
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        foreach (['q', 'query', 'destination', 'address'] as $key) {
            if (isset($query[$key]) && is_string($query[$key]) && trim($query[$key]) !== '') {
                return trim($query[$key]);
            }
        }

        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));

        if (preg_match('~/maps/(?:place|search)/([^/@]+)~i', $path, $matches)) {
            $place = trim(str_replace('+', ' ', $matches[1]));

            if ($place !== '') {
                return $place;
            }
        }

        return null;
    }

    private static function buildPlaceEmbedUrl(string $type, string $value): string
    {
        $parameters = [
            'hl' => 'en',
            'z' => (string) self::DEFAULT_ZOOM,
            'output' => 'embed',
        ];

        if ($type === 'cid') {
            $parameters = ['cid' => $value, ...$parameters];
        } else {
            $parameters = ['q' => 'place_id:'.$value, ...$parameters];
        }

        return 'https://maps.google.com/maps?'.http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    }

    private static function buildCoordinateEmbedUrl(string $coordinates): string
    {
        return 'https://maps.google.com/maps?'.http_build_query([
            'hl' => 'en',
            'll' => $coordinates,
            'q' => $coordinates,
            'z' => (string) self::DEFAULT_ZOOM,
            'output' => 'embed',
        ], '', '&', PHP_QUERY_RFC3986);
    }

    private static function buildSearchEmbedUrl(string $query): string
    {
        return 'https://maps.google.com/maps?'.http_build_query([
            'hl' => 'en',
            'q' => $query,
            'z' => (string) self::DEFAULT_ZOOM,
            'output' => 'embed',
        ], '', '&', PHP_QUERY_RFC3986);
    }

    private static function hexToDecimalString(string $hex): ?string
    {
        $hex = preg_replace('/^0x/i', '', trim($hex)) ?? '';

        if ($hex === '' || ! ctype_xdigit($hex)) {
            return null;
        }

        $decimal = '0';

        foreach (str_split(strtolower($hex)) as $character) {
            $carry = hexdec($character);
            $result = '';

            for ($index = strlen($decimal) - 1; $index >= 0; $index--) {
                $value = ((int) $decimal[$index] * 16) + $carry;
                $result = (string) ($value % 10).$result;
                $carry = intdiv($value, 10);
            }

            while ($carry > 0) {
                $result = (string) ($carry % 10).$result;
                $carry = intdiv($carry, 10);
            }

            $decimal = ltrim($result, '0') ?: '0';
        }

        return $decimal;
    }
}
