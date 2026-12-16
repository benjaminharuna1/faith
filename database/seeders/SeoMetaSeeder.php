<?php

namespace Database\Seeders;

use App\Models\SeoMeta;
use Illuminate\Database\Seeder;

class SeoMetaSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'label' => 'Home',
                'title' => 'Faith & Fun Global Foundation | Faith, Joy & Impact',
                'description' => 'Faith & Fun Global Foundation is committed to nurturing faith, joy, and positive impact through community-focused initiatives, education, and outreach.',
                'keywords' => 'children, nonprofit, Nigeria, faith-based, education, child welfare, SDG, community development, child safeguarding, youth empowerment',
                'og_image' => '/images/og-image.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'about',
                'label' => 'About',
                'title' => 'About Us | Faith & Fun Global Foundation',
                'description' => "Learn about Faith & Fun Global Foundation — our story, vision, mission, values, and leadership nurturing children's wellbeing through values and community.",
                'keywords' => 'about faith and fun foundation, children wellbeing Nigeria, CRC, child rights, nonprofit leadership',
                'og_image' => '/images/about-children-event.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'programmes',
                'label' => 'Programmes',
                'title' => 'Our Programmes | Faith & Fun Global Foundation',
                'description' => "Explore our rights-based and values-driven programmes: Values & Life Skills Development, Family Resilience & Positive Parenting, Leadership & Citizenship, and Child Safeguarding & Well-Being.",
                'keywords' => 'children programmes Nigeria, life skills, positive parenting, leadership, child safeguarding, SDG 3, SDG 4, SDG 16',
                'og_image' => '/images/programmes-hero-1.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'impact',
                'label' => 'Our Impact',
                'title' => 'Our Impact | Faith & Fun Global Foundation',
                'description' => 'See the impact of our programmes: 2,000+ children reached, 350+ families supported, 200+ volunteers, and 20+ community events.',
                'keywords' => 'children reached, families supported, volunteers, community events, Nigeria nonprofit impact',
                'og_image' => '/images/hero-7.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'reports',
                'label' => 'Reports',
                'title' => 'Reports | Faith & Fun Global Foundation',
                'description' => 'Impact reports and programme documentation from Faith & Fun Global Foundation — a record of every programme delivered, its reach, and its outcomes.',
                'keywords' => 'impact reports, programme documentation, positive paternity, fatherhood programme, Abuja',
                'og_image' => '/images/report-paternity-cover.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'contact',
                'label' => 'Contact',
                'title' => 'Contact Us | Faith & Fun Global Foundation',
                'description' => "Get in touch with Faith & Fun Global Foundation. Donate, volunteer, partner with us, sponsor a child, or send a general enquiry — we'd love to hear from you.",
                'keywords' => 'contact faith and fun foundation, donate, volunteer, partner, sponsor a child, Abuja Nigeria',
                'og_image' => '/images/hero-7.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'safeguarding-policy',
                'label' => 'Safeguarding Policy',
                'title' => 'Child Safeguarding Policy | Faith & Fun Global Foundation',
                'description' => 'Our child safeguarding policy and commitment to protecting every child in our care, aligned with the UN Convention on the Rights of the Child.',
                'keywords' => 'child safeguarding policy, child protection, CRC, safe spaces',
                'og_image' => '/images/og-image.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'privacy-policy',
                'label' => 'Privacy Policy',
                'title' => 'Privacy Policy | Faith & Fun Global Foundation',
                'description' => 'How Faith & Fun Global Foundation collects, uses, and protects your personal information.',
                'keywords' => 'privacy policy, data protection',
                'og_image' => '/images/og-image.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'terms-of-service',
                'label' => 'Terms of Service',
                'title' => 'Terms of Service | Faith & Fun Global Foundation',
                'description' => 'The terms and conditions governing the use of the Faith & Fun Global Foundation website and services.',
                'keywords' => 'terms of service, terms and conditions',
                'og_image' => '/images/og-image.jpg',
                'robots' => 'index, follow',
            ],
            [
                'page_key' => 'positive-paternity-2026-impact',
                'label' => 'Positive Paternity 2026 — Impact Report',
                'title' => "Positive Paternity 2026 — Impact Report | Faith & Fun Global Foundation",
                'description' => "293 men gathered at Karisma Parks & Garden, Abuja for a faith-rooted Father's Day programme. 98% satisfaction rate. All 9 sessions delivered.",
                'keywords' => 'positive paternity 2026, fathers day programme, impact report, Abuja',
                'og_image' => '/images/report-paternity-cover.jpg',
                'robots' => 'index, follow',
            ],
        ];

        foreach ($pages as $page) {
            SeoMeta::query()->updateOrCreate(['page_key' => $page['page_key']], $page);
        }
    }
}
