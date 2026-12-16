<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Report;
use App\Models\SeoMeta;
use App\Models\Setting;
use App\Models\SitemapEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function admin(): User
    {
        return User::query()->where('is_admin', true)->firstOrFail();
    }

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/gallery')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Dashboard')->assertSee('Recent Donations');
    }

    public function test_admin_login_fails_with_wrong_password(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_all_admin_index_pages_load(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            '/admin/dashboard',
            '/admin/submissions',
            '/admin/donations',
            '/admin/reports',
            '/admin/reports/create',
            '/admin/gallery',
            '/admin/gallery/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/seo',
            '/admin/seo/create',
            '/admin/sitemap',
            '/admin/settings',
            '/admin/settings?tab=seo',
            '/admin/settings?tab=payments',
            '/admin/settings?tab=captcha',
            '/admin/settings?tab=sitemap',
            '/admin/profile',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_can_update_settings_without_wiping_other_tabs(): void
    {
        $this->actingAs($this->admin());

        $this->put('/admin/settings', [
            'active_tab' => 'general',
            'site_name' => 'Faith & Fun Updated',
            'contact_email' => 'new@example.com',
            'contact_phone' => '+234 800 000 0000',
            'contact_phone_raw' => '+2348000000000',
            'contact_address' => "Line 1\nLine 2",
            'office_hours' => 'Mon-Fri 9-5',
            'instagram_url' => 'https://instagram.com/test',
            'youtube_url' => 'https://youtube.com/@test',
            'map_embed_url' => 'https://www.google.com/maps?q=test&output=embed',
            'gallery_external_url' => 'https://example.com/gallery',
            'footer_description' => 'Footer text',
            'footer_copyright' => '© Test',
            'footer_credit' => 'with love',
            'site_tagline' => 'Tagline',
        ])->assertRedirect();

        Setting::flushCache();

        $this->assertSame('Faith & Fun Updated', setting('site_name'));
        $this->assertSame('new@example.com', setting('contact_email'));
        // untouched settings in other tabs must remain
        $this->assertSame('1', setting('captcha_enabled'));
        $this->assertSame('math', setting('captcha_provider'));
        $this->assertSame('Faith & Fun Global Foundation | Faith, Joy & Impact', setting('default_meta_title'));
    }

    public function test_admin_can_update_paystack_and_captcha_settings(): void
    {
        $this->actingAs($this->admin());

        $this->put('/admin/settings', [
            'active_tab' => 'payments',
            'paystack_enabled' => '1',
            'paystack_public_key' => 'pk_test_abc',
            'paystack_secret_key' => 'sk_test_abc',
            'paystack_currency' => 'NGN',
            'donation_preset_amounts' => '1000,2000',
            'bank_name' => 'Test Bank',
            'bank_account_name' => 'FFG',
            'bank_account_number' => '1234567890',
            'bank_instructions' => 'Send proof.',
        ])->assertRedirect();

        Setting::flushCache();
        $this->assertSame('1', setting('paystack_enabled'));
        $this->assertSame('sk_test_abc', setting('paystack_secret_key'));
        $this->assertSame('Test Bank', setting('bank_name'));

        // saving payments tab again without secret must keep the existing secret
        $this->put('/admin/settings', [
            'active_tab' => 'payments',
            'paystack_enabled' => '0',
            'paystack_public_key' => 'pk_test_abc',
            'paystack_secret_key' => '',
            'paystack_currency' => 'NGN',
            'donation_preset_amounts' => '1000,2000',
            'bank_name' => 'Test Bank',
            'bank_account_name' => 'FFG',
            'bank_account_number' => '1234567890',
            'bank_instructions' => 'Send proof.',
        ])->assertRedirect();

        Setting::flushCache();
        $this->assertSame('0', setting('paystack_enabled'));
        $this->assertSame('sk_test_abc', setting('paystack_secret_key'));
    }

    public function test_admin_can_update_contact_submission_status_and_delete(): void
    {
        $this->actingAs($this->admin());

        $submission = \App\Models\ContactSubmission::query()->create([
            'type' => 'enquiry',
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'subject' => 'Hello',
            'message' => 'Test message',
            'status' => 'new',
        ]);

        $this->patch('/admin/submissions/'.$submission->id.'/status', ['status' => 'replied'])->assertRedirect();
        $this->assertSame('replied', $submission->fresh()->status);

        $this->delete('/admin/submissions/'.$submission->id)->assertRedirect('/admin/submissions');
        $this->assertDatabaseMissing('contact_submissions', ['id' => $submission->id]);
    }

    public function test_admin_can_confirm_donation_status(): void
    {
        $this->actingAs($this->admin());

        $donation = Donation::query()->create([
            'reference' => 'FFG-ADMIN01',
            'name' => 'Donor',
            'email' => 'donor@example.com',
            'amount' => 2500,
            'currency' => 'NGN',
            'channel' => 'bank_transfer',
            'status' => 'pending',
        ]);

        $this->patch('/admin/donations/'.$donation->id.'/status', ['status' => 'completed'])->assertRedirect();
        $donation->refresh();
        $this->assertSame('completed', $donation->status);
        $this->assertNotNull($donation->paid_at);

        $this->patch('/admin/donations/'.$donation->id.'/status', ['status' => 'pending'])->assertRedirect();
        $this->assertNull($donation->fresh()->paid_at);
    }

    public function test_admin_can_create_update_and_delete_a_gallery_item(): void
    {
        $this->actingAs($this->admin());

        $file = UploadedFile::fake()->image('new-photo.jpg', 800, 600);

        $this->post('/admin/gallery', [
            'title' => 'Test Gallery Photo',
            'category' => 'education',
            'image' => $file,
            'alt' => 'A test photo',
            'sort_order' => 5,
            'featured' => '1',
            'is_visible' => '1',
        ])->assertRedirect('/admin/gallery');

        $item = GalleryItem::query()->where('title', 'Test Gallery Photo')->firstOrFail();
        $this->assertSame('education', $item->category);
        $this->assertTrue($item->featured);
        $this->assertStringStartsWith('/uploads/gallery/', $item->image);
        $this->assertFileExists(public_path(ltrim($item->image, '/')));

        $this->put('/admin/gallery/'.$item->id, [
            'title' => 'Updated Gallery Photo',
            'category' => 'events',
            'alt' => 'Updated alt',
            'sort_order' => 2,
            'featured' => '0',
            'is_visible' => '1',
        ])->assertRedirect('/admin/gallery');

        $item->refresh();
        $this->assertSame('Updated Gallery Photo', $item->title);
        $this->assertSame('events', $item->category);
        $this->assertFalse($item->featured);

        $path = public_path(ltrim($item->image, '/'));
        $this->delete('/admin/gallery/'.$item->id)->assertRedirect('/admin/gallery');
        $this->assertDatabaseMissing('gallery_items', ['id' => $item->id]);
        $this->assertFileDoesNotExist($path);
    }

    public function test_admin_can_create_update_and_delete_a_report_and_it_syncs_sitemap_and_seo(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/reports', [
            'title' => 'Annual Report 2026',
            'slug' => 'annual-report-2026',
            'tag' => 'Annual Report',
            'date_label' => 'December 2026',
            'published_at' => '2026-12-01',
            'excerpt' => 'A summary of the year.',
            'body' => '<p>Full report content.</p>',
            'stats_values' => ['2,000+', '10+', '', ''],
            'stats_labels' => ['Children Reached', 'Communities', '', ''],
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect('/admin/reports');

        $report = Report::query()->where('slug', 'annual-report-2026')->firstOrFail();
        $this->assertCount(2, $report->stats);
        $this->assertDatabaseHas('sitemap_entries', ['path' => '/annual-report-2026', 'is_enabled' => 1]);
        $this->assertDatabaseHas('seo_metas', ['page_key' => 'annual-report-2026']);

        $this->get('/annual-report-2026')->assertOk()->assertSee('Annual Report 2026');

        $this->put('/admin/reports/'.$report->id, [
            'title' => 'Annual Report 2026 (Updated)',
            'slug' => 'annual-report-2026',
            'stat_sort_order' => 3,
            'stats_values' => ['2,000+', '', '', ''],
            'stats_labels' => ['Children Reached', '', '', ''],
            'sort_order' => 3,
            'is_published' => '1',
        ])->assertRedirect('/admin/reports');

        $this->assertSame('Annual Report 2026 (Updated)', $report->fresh()->title);

        $this->delete('/admin/reports/'.$report->id)->assertRedirect('/admin/reports');
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        $this->assertDatabaseMissing('sitemap_entries', ['path' => '/annual-report-2026']);
        $this->assertDatabaseMissing('seo_metas', ['page_key' => 'annual-report-2026']);
    }

    public function test_admin_can_manage_pages_seo_and_sitemap_entries(): void
    {
        $this->actingAs($this->admin());

        // Pages
        $this->post('/admin/pages', [
            'title' => 'Child Protection Statement',
            'slug' => 'child-protection-statement',
            'content' => '<p>Our statement.</p>',
            'is_published' => '1',
            'show_in_sitemap' => '1',
        ])->assertRedirect('/admin/pages');

        $page = Page::query()->where('slug', 'child-protection-statement')->firstOrFail();
        $this->assertDatabaseHas('sitemap_entries', ['path' => '/child-protection-statement']);
        $this->get('/child-protection-statement')->assertOk()->assertSee('Child Protection Statement');

        // SEO entry is auto-created for new pages; update it with custom values
        $meta = SeoMeta::query()->where('page_key', 'child-protection-statement')->firstOrFail();

        $this->put('/admin/seo/'.$meta->id, [
            'page_key' => 'child-protection-statement',
            'label' => 'Child Protection Statement',
            'title' => 'Child Protection Statement | Test',
            'description' => 'Meta description for the statement.',
            'keywords' => 'child protection',
            'robots' => 'index, follow',
        ])->assertRedirect('/admin/seo');

        $this->get('/child-protection-statement')->assertSee('<title>Child Protection Statement | Test</title>', false);

        // Sitemap entry toggle
        $this->post('/admin/sitemap', [
            'path' => '/custom-entry',
            'label' => 'Custom Entry',
            'priority' => '0.6',
            'changefreq' => 'weekly',
            'is_enabled' => '1',
        ])->assertRedirect();

        $entry = SitemapEntry::query()->where('path', '/custom-entry')->firstOrFail();
        $this->get('/sitemap.xml')->assertSee('/custom-entry');

        $this->put('/admin/sitemap/'.$entry->id, [
            'path' => '/custom-entry',
            'label' => 'Custom Entry',
            'priority' => '0.4',
            'changefreq' => 'monthly',
            'is_enabled' => '0',
        ])->assertRedirect();

        $this->get('/sitemap.xml')->assertDontSee('/custom-entry');

        $this->delete('/admin/sitemap/'.$entry->id)->assertRedirect();
        $this->assertDatabaseMissing('sitemap_entries', ['id' => $entry->id]);

        // cleanup page (also removes its sitemap + SEO entries)
        $this->delete('/admin/pages/'.$page->id)->assertRedirect('/admin/pages');
        $this->assertDatabaseMissing('seo_metas', ['page_key' => 'child-protection-statement']);
        $this->assertDatabaseMissing('sitemap_entries', ['path' => '/child-protection-statement']);
    }

    public function test_admin_can_update_profile_password(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->put('/admin/profile', [
            'name' => 'Super Admin',
            'email' => $admin->email,
            'current_password' => 'password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Super Admin', $admin->fresh()->name);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('new-secure-password', $admin->fresh()->password));
    }
}
