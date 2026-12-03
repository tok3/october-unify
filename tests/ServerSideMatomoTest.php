<?php

use Hausverw\Tracking\ServerSideMatomo;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

require_once dirname(__DIR__).'/assets/php/ServerSideMatomo.php';

class ServerSideMatomoTest extends TestCase
{
    public function test_it_sends_only_privacy_minimised_page_view_data()
    {
        $request = Request::create(
            'https://www.hausverw.de/leistungen?mtm_campaign=winter&mtm_source=newsletter&utm_source=legacy&email=secret',
            'GET'
        );
        $request->headers->set('referer', 'https://www.google.de/search?q=hausverwaltung');
        $request->headers->set('user-agent', 'A real visitor browser');

        $sent = [];
        $result = ServerSideMatomo::track($request, function ($endpoint, $payload) use (&$sent) {
            $sent = compact('endpoint', 'payload');
        });

        $this->assertTrue($result);
        $this->assertSame('https://tracking.hausverw.de/matomo.php', $sent['endpoint']);
        $this->assertSame([
            'idsite' => '1',
            'rec' => 1,
            'apiv' => 1,
            'cookie' => 0,
            'send_image' => 0,
            'url' => 'https://www.hausverw.de/leistungen?mtm_campaign=winter&mtm_source=newsletter',
            'urlref' => 'https://www.google.de',
        ], $sent['payload']);
    }

    public function test_it_omits_internal_referrers()
    {
        $request = Request::create('https://www.hausverw.de/leistungen', 'GET');
        $request->headers->set('referer', 'https://www.hausverw.de/start?private=value');

        $this->assertArrayNotHasKey('urlref', ServerSideMatomo::payload($request));
    }

    public function test_it_does_not_track_non_get_requests()
    {
        $called = false;
        $result = ServerSideMatomo::track(
            Request::create('https://www.hausverw.de/kontakt', 'POST'),
            function () use (&$called) {
                $called = true;
            }
        );

        $this->assertFalse($result);
        $this->assertFalse($called);
    }

    public function test_head_contains_no_browser_tracking_or_remote_google_fonts()
    {
        $head = file_get_contents(dirname(__DIR__).'/partials/site/head_default.htm');

        foreach ([
            'googletagmanager.com',
            'google-analytics.com',
            'fonts.googleapis.com',
            'fonts.gstatic.com',
            'window._paq',
            'matomo.js',
        ] as $needle) {
            $this->assertFalse(strpos($head, $needle), $needle.' is still present in the public head');
        }
    }
}
