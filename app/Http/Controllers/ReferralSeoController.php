<?php

namespace App\Http\Controllers;

use App\Models\WellspringSchool;
use App\Models\WellspringProgram;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;

/**
 * ReferralSeoController
 *
 * Handles SEO meta tags for social media crawlers on referral pages.
 *
 * Architecture (No Lambda Required):
 * - CloudFront routes /seo/* to backend via path-based behavior
 * - Backend detects crawlers by User-Agent
 * - Crawlers receive HTML with OG meta tags
 * - Normal users are redirected to the SPA route
 *
 * Routes:
 * - /seo/referral/school/{id} -> schoolPage()
 * - /seo/referral/school/{id}/levels/{levelId}/programs/{programId} -> programPage()
 */
class ReferralSeoController extends Controller
{
    private const CRAWLERS = [
        'facebookexternalhit',
        'facebot',
        'linkedinbot',
        'twitterbot',
        'slackbot',
        'whatsapp',
        'telegrambot',
        'pinterest',
        'discordbot',
    ];

    /**
     * Handle referral school page SEO
     *
     * @param Request $request
     * @param int $schoolId
     * @return Response|RedirectResponse
     */
    public function schoolPage(Request $request, $schoolId)
    {
        if (!$this->isCrawler($request)) {
            return $this->redirectToSpa($request);
        }

        $school = WellspringSchool::find($schoolId);

        if (!$school) {
            return $this->renderSeoHtml($this->getDefaultMeta($request));
        }

        $meta = [
            'title' => $school->name . ' | Wellspring',
            'description' => $this->truncateDescription($this->stripHtml($school->about ?? '')),
            'image' => $this->getOgImageUrl($schoolId),
            'url' => $this->getFrontendUrl($request),
            'type' => 'website',
            'site_name' => 'Wellspring',
        ];

        if (empty($meta['description'])) {
            $meta['description'] = "Explore {$school->name} programs and apply through Wellspring International Education.";
        }

        return $this->renderSeoHtml($meta);
    }

    /**
     * Serve school image for OG meta tags
     * Returns a redirect to the actual image URL (cached by CloudFront)
     *
     * @param Request $request
     * @param int $schoolId
     * @return Response|RedirectResponse
     */
    public function schoolImage(Request $request, $schoolId)
    {
        $school = WellspringSchool::find($schoolId);

        if (!$school || !$school->logo) {
            // Return default OG image
            return redirect($this->getDefaultImage(), 301);
        }

        // Get the image URL and redirect to it
        $imageUrl = $school->logo_url;

        if (!$imageUrl) {
            return redirect($this->getDefaultImage(), 301);
        }

        // 301 redirect with long cache headers
        return redirect($imageUrl, 301)
            ->header('Cache-Control', 'public, max-age=86400'); // 24 hours
    }

    /**
     * Handle referral program page SEO
     *
     * @param Request $request
     * @param int $schoolId
     * @param int $levelId
     * @param int $programId
     * @return Response|RedirectResponse
     */
    public function programPage(Request $request, $schoolId, $levelId, $programId)
    {
        if (!$this->isCrawler($request)) {
            return $this->redirectToSpa($request);
        }

        $program = WellspringProgram::with(['school'])->find($programId);

        if (!$program || $program->school_id != $schoolId) {
            return $this->renderSeoHtml($this->getDefaultMeta($request));
        }

        $schoolName = $program->school->name ?? 'Wellspring';

        $meta = [
            'title' => $program->name . ' | ' . $schoolName,
            'description' => $this->truncateDescription($this->stripHtml($program->description ?? '')),
            'image' => $this->getOgImageUrl($schoolId),
            'url' => $this->getFrontendUrl($request),
            'type' => 'website',
            'site_name' => 'Wellspring',
        ];

        if (empty($meta['description'])) {
            $meta['description'] = "Apply to {$program->name} at {$schoolName} through Wellspring International Education.";
        }

        return $this->renderSeoHtml($meta);
    }

    /**
     * Check if request is from a social media crawler
     *
     * @param Request $request
     * @return bool
     */
    private function isCrawler(Request $request): bool
    {
        $userAgent = strtolower($request->header('User-Agent', ''));

        foreach (self::CRAWLERS as $crawler) {
            if (str_contains($userAgent, $crawler)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Redirect normal users to the SPA route (without /seo prefix)
     *
     * @param Request $request
     * @return RedirectResponse
     */
    private function redirectToSpa(Request $request): RedirectResponse
    {
        $path = $request->path();
        // Remove /seo prefix to get the SPA route
        $spaPath = preg_replace('/^seo\//', '', $path);
        $query = $request->getQueryString();

        $spaUrl = rtrim(config('app.url'), '/') . '/' . $spaPath;

        if ($query) {
            $spaUrl .= '?' . $query;
        }

        return redirect($spaUrl, 302);
    }

    /**
     * Render HTML with OG meta tags for social media crawlers
     *
     * @param array $meta Meta tag values
     * @return Response
     */
    private function renderSeoHtml(array $meta): Response
    {
        $title = htmlspecialchars($meta['title'], ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($meta['description'], ENT_QUOTES, 'UTF-8');
        $image = htmlspecialchars($meta['image'], ENT_QUOTES, 'UTF-8');
        $url = htmlspecialchars($meta['url'], ENT_QUOTES, 'UTF-8');
        $type = htmlspecialchars($meta['type'], ENT_QUOTES, 'UTF-8');
        $siteName = htmlspecialchars($meta['site_name'], ENT_QUOTES, 'UTF-8');

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Primary Meta Tags -->
    <title>{$title}</title>
    <meta name="title" content="{$title}" />
    <meta name="description" content="{$description}" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{$type}" />
    <meta property="og:url" content="{$url}" />
    <meta property="og:title" content="{$title}" />
    <meta property="og:description" content="{$description}" />
    <meta property="og:image" content="{$image}" />
    <meta property="og:site_name" content="{$siteName}" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="{$url}" />
    <meta name="twitter:title" content="{$title}" />
    <meta name="twitter:description" content="{$description}" />
    <meta name="twitter:image" content="{$image}" />

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/icons/wellspring-favicon.svg" />
    <link rel="shortcut icon" href="/assets/icons/wellspring-favicon.ico" />
</head>
<body>
    <noscript>
        <h1>{$title}</h1>
        <p>{$description}</p>
        <p><a href="{$url}">Visit Wellspring</a></p>
    </noscript>
</body>
</html>
HTML;

        return response($html, 200)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600')
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * Get the frontend URL for og:url meta tag (without /seo prefix)
     *
     * @param Request $request
     * @return string
     */
    private function getFrontendUrl(Request $request): string
    {
        $path = $request->path();
        $query = $request->getQueryString();

        // Keep the /seo/ prefix to avoid OG tag conflicts with SPA's default tags
        $url = rtrim(config('app.url'), '/') . '/' . $path;

        if ($query) {
            $url .= '?' . $query;
        }

        return $url;
    }

    /**
     * Get default meta tags for fallback scenarios
     *
     * @param Request $request
     * @return array
     */
    private function getDefaultMeta(Request $request): array
    {
        return [
            'title' => 'Wellspring International Education',
            'description' => 'Discover educational opportunities worldwide. Apply to top universities and programs through Wellspring International Education.',
            'image' => $this->getDefaultImage(),
            'url' => $this->getFrontendUrl($request),
            'type' => 'website',
            'site_name' => 'Wellspring',
        ];
    }

    /**
     * Get OG image URL for a school
     * Uses the permanent endpoint instead of temporary URLs
     *
     * @param int $schoolId
     * @return string
     */
    private function getOgImageUrl($schoolId): string
    {
        return rtrim(config('app.url'), '/') . '/seo/og-image/school/' . $schoolId;
    }

    /**
     * Get default OG image URL
     *
     * @return string
     */
    private function getDefaultImage(): string
    {
        return rtrim(config('app.url'), '/') . '/assets/images/wellspring-og.png';
    }

    /**
     * Strip HTML tags and decode entities
     *
     * @param string $html
     * @return string
     */
    private function stripHtml(string $html): string
    {
        return trim(strip_tags(html_entity_decode($html)));
    }

    /**
     * Truncate description to optimal length for social media
     *
     * @param string $description
     * @param int $maxLength
     * @return string
     */
    private function truncateDescription(string $description, int $maxLength = 160): string
    {
        if (strlen($description) <= $maxLength) {
            return $description;
        }

        return substr($description, 0, $maxLength - 3) . '...';
    }
}
