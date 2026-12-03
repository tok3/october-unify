<?php

namespace Hausverw\Tracking;

use GuzzleHttp\Client;
use Symfony\Component\HttpFoundation\Request;
use Throwable;

class ServerSideMatomo
{
    private const ENDPOINT = 'https://tracking.hausverw.de/matomo.php';
    private const SITE_ID = '1';
    private const CAMPAIGN_PARAMETERS = [
        'mtm_campaign',
        'mtm_source',
        'mtm_medium',
        'mtm_content',
    ];

    public static function track(Request $request, callable $sender = null)
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        $payload = self::payload($request);

        try {
            if ($sender !== null) {
                $sender(self::ENDPOINT, $payload);
            } else {
                (new Client())->post(self::ENDPOINT, [
                    'form_params' => $payload,
                    'connect_timeout' => 1,
                    'timeout' => 2,
                    'headers' => [
                        'User-Agent' => 'Mozilla/5.0',
                    ],
                ]);
            }
        } catch (Throwable $exception) {
            return false;
        }

        return true;
    }

    public static function payload(Request $request)
    {
        $campaign = array_intersect_key(
            $request->query->all(),
            array_flip(self::CAMPAIGN_PARAMETERS)
        );

        $url = $request->getSchemeAndHttpHost().$request->getBaseUrl().$request->getPathInfo();
        if ($campaign !== []) {
            $url .= '?'.http_build_query($campaign, '', '&', PHP_QUERY_RFC3986);
        }

        $payload = [
            'idsite' => self::SITE_ID,
            'rec' => 1,
            'apiv' => 1,
            'cookie' => 0,
            'send_image' => 0,
            'url' => $url,
        ];

        $referrer = self::externalReferrerOrigin($request);
        if ($referrer !== null) {
            $payload['urlref'] = $referrer;
        }

        return $payload;
    }

    private static function externalReferrerOrigin(Request $request)
    {
        $referrer = $request->headers->get('referer');
        if (! is_string($referrer) || $referrer === '') {
            return null;
        }

        $parts = parse_url($referrer);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower($parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        if (strcasecmp($parts['host'], $request->getHost()) === 0) {
            return null;
        }

        $origin = $scheme.'://'.$parts['host'];
        if (isset($parts['port']) && ! self::isDefaultPort($scheme, $parts['port'])) {
            $origin .= ':'.$parts['port'];
        }

        return $origin;
    }

    private static function isDefaultPort($scheme, $port)
    {
        return ($scheme === 'http' && (int) $port === 80)
            || ($scheme === 'https' && (int) $port === 443);
    }
}
