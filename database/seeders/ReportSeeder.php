<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $body = <<<'HTML'
<p class="report-lead">On 13 June 2026, 293 men gathered at Karisma Parks &amp; Garden, Abuja for Positive Paternity 2026 — a faith-rooted Father's Day programme celebrating the vital role of fathers and father figures in the lives of children and families.</p>

<h2>Programme Overview</h2>
<p>Positive Paternity 2026 brought together fathers, expectant fathers, father figures, and community leaders for a full day of reflection, learning, and fellowship. Guided by a faith-rooted yet inclusive approach, the programme created space for men to explore what it means to be present, protective, and purposeful in the lives of children.</p>

<h2>Sessions Delivered</h2>
<ul>
<li><strong>9 of 9 sessions delivered</strong> — every planned workshop, conversation, and plenary session was completed.</li>
<li>Conversations covered fatherhood, nurturing care, child safeguarding, and building emotionally safe homes.</li>
<li>Participants shared experiences and practical commitments for active, engaged fatherhood.</li>
</ul>

<h2>Reach &amp; Outcomes</h2>
<ul>
<li><strong>293 men reached</strong> at Karisma Parks &amp; Garden, Abuja.</li>
<li><strong>98% satisfaction rate</strong> reported by participants.</li>
<li><strong>53 testimonies</strong> received from attendees.</li>
</ul>

<h2>What We Heard</h2>
<p>Testimonies from participants highlighted the value of having a space for men to speak openly about fatherhood, responsibility, and the wellbeing of children. Many committed to deeper involvement in family life and in the protection and nurturing of children in their communities.</p>

<h2>Looking Ahead</h2>
<p>Faith &amp; Fun Global Foundation will continue to build on the momentum of Positive Paternity 2026 with follow-up conversations, community partnerships, and family-focused programmes that support children to thrive.</p>

<blockquote>"Every child deserves to feel safe, valued, and protected."</blockquote>
HTML;

        Report::query()->updateOrCreate(
            ['slug' => 'positive-paternity-2026-impact'],
            [
                'title' => 'Positive Paternity 2026 — Impact Report',
                'tag' => "Father's Day Programme",
                'date_label' => '13 June 2026',
                'published_at' => '2026-06-13',
                'excerpt' => "293 men gathered at Karisma Parks & Garden, Abuja for a faith-rooted Father's Day programme. 98% satisfaction rate. All 9 sessions delivered.",
                'body' => $body,
                'cover_image' => '/images/report-paternity-cover.jpg',
                'stats' => [
                    ['value' => '293', 'label' => 'Men Reached'],
                    ['value' => '98%', 'label' => 'Satisfaction'],
                    ['value' => '53', 'label' => 'Testimonies'],
                ],
                'is_published' => true,
                'sort_order' => 1,
            ]
        );
    }
}
