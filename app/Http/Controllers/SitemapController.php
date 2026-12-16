<?php

namespace App\Http\Controllers;

use App\Models\SitemapEntry;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function xml(): Response
    {
        abort_unless(setting_enabled('sitemap_enabled', true), 404);

        $sitemap = Sitemap::create();

        $entries = SitemapEntry::query()
            ->where('is_enabled', true)
            ->orderByDesc('priority')
            ->get();

        foreach ($entries as $entry) {
            $sitemap->add(
                Url::create(url($entry->path))
                    ->setLastModificationDate($entry->updated_at ?? now())
                    ->setChangeFrequency($entry->changefreq ?: 'monthly')
                    ->setPriority((float) $entry->priority)
            );
        }

        return response($sitemap->render(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = trim((string) setting('robots_txt', "User-agent: *\nAllow: /\nDisallow: /admin"));
        $sitemapUrl = url('/sitemap.xml');

        if (setting_enabled('sitemap_enabled', true) && ! str_contains($lines, 'Sitemap:')) {
            $lines .= "\nSitemap: ".$sitemapUrl;
        }

        return response($lines."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
