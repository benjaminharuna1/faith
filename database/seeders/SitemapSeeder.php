<?php

namespace Database\Seeders;

use App\Models\SitemapEntry;
use Illuminate\Database\Seeder;

class SitemapSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            ['path' => '/', 'label' => 'Home', 'priority' => 1.0, 'changefreq' => 'weekly'],
            ['path' => '/about', 'label' => 'About Us', 'priority' => 0.8, 'changefreq' => 'monthly'],
            ['path' => '/programmes', 'label' => 'Programmes', 'priority' => 0.9, 'changefreq' => 'monthly'],
            ['path' => '/impact', 'label' => 'Our Impact', 'priority' => 0.8, 'changefreq' => 'monthly'],
            ['path' => '/reports', 'label' => 'Reports', 'priority' => 0.8, 'changefreq' => 'weekly'],
            ['path' => '/contact', 'label' => 'Contact', 'priority' => 0.7, 'changefreq' => 'monthly'],
            ['path' => '/safeguarding-policy', 'label' => 'Safeguarding Policy', 'priority' => 0.5, 'changefreq' => 'yearly'],
            ['path' => '/privacy-policy', 'label' => 'Privacy Policy', 'priority' => 0.3, 'changefreq' => 'yearly'],
            ['path' => '/terms-of-service', 'label' => 'Terms of Service', 'priority' => 0.3, 'changefreq' => 'yearly'],
            ['path' => '/positive-paternity-2026-impact', 'label' => 'Positive Paternity 2026 — Impact Report', 'priority' => 0.7, 'changefreq' => 'monthly'],
        ];

        foreach ($entries as $entry) {
            SitemapEntry::query()->updateOrCreate(
                ['path' => $entry['path']],
                array_merge($entry, ['is_enabled' => true])
            );
        }
    }
}
