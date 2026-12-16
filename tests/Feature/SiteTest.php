<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_successful_responses(): void
    {
        $this->get('/')->assertOk()->assertSee('Building Purpose with', false)->assertSee('Moments of');
        $this->get('/about')->assertOk()->assertSee('Our Story');
        $this->get('/programmes')->assertOk()->assertSee('Rights-Based');
        $this->get('/impact')->assertOk()->assertSee('Building Strong Foundations', false);
        $this->get('/reports')->assertOk()->assertSee('Impact Reports');
        $this->get('/contact')->assertOk()->assertSee('Get In');
        $this->get('/contact?form=donation')->assertOk()->assertSee('Make a Donation');
    }

    public function test_home_page_shows_gallery_items_and_filtering_attributes(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-gallery-item', false);
        $response->assertSee('Children in classroom learning session');
        $response->assertSee('data-gallery-filter="education"', false);
    }

    public function test_legal_pages_are_served_from_database_pages(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/terms-of-service')->assertOk()->assertSee('Terms of Service');
        $this->get('/safeguarding-policy')->assertOk()->assertSee('Child Safeguarding Policy');
    }

    public function test_report_detail_page_is_reachable_by_slug(): void
    {
        $this->get('/positive-paternity-2026-impact')
            ->assertOk()
            ->assertSee('Positive Paternity 2026')
            ->assertSee('293');
    }

    public function test_sitemap_and_robots_are_generated(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<urlset', false)
            ->assertSee('/reports')
            ->assertSee('/positive-paternity-2026-impact');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');

        $this->get('/does-not-exist')->assertNotFound();
    }

    public function test_home_page_has_seo_meta_tags(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Faith &amp; Fun Global Foundation | Faith, Joy &amp; Impact</title>', false)
            ->assertSee('<meta name="description"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('rel="canonical"', false);
    }
}
