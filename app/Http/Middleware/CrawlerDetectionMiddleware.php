<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CrawlerDetectionMiddleware
{
    private const CRAWLER_USER_AGENTS = [
        'facebookexternalhit',
        'Facebot',
        'LinkedInBot',
        'Twitterbot',
        'Slackbot',
        'WhatsApp',
        'TelegramBot',
        'Pinterest',
        'Discordbot',
        'Googlebot',
        'bingbot',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->header('User-Agent', '');

        foreach (self::CRAWLER_USER_AGENTS as $crawler) {
            if (stripos($userAgent, $crawler) !== false) {
                $request->attributes->set('is_crawler', true);
                return $next($request);
            }
        }

        $request->attributes->set('is_crawler', false);
        return $next($request);
    }
}
