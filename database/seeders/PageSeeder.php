<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'safeguarding-policy',
                'title' => 'Child Safeguarding Policy',
                'content' => <<<'HTML'
<p class="report-lead">Faith &amp; Fun Global Foundation is committed to protecting every child in our care. Child safeguarding is at the core of everything we do, and we uphold the highest standards of child protection so that every child is safe, respected, and empowered.</p>

<h2>Our Commitment</h2>
<p>Our safeguarding approach aligns with international best practices and the United Nations Convention on the Rights of the Child (CRC). We believe protection is not just a policy — it is a culture we nurture daily across all of our programmes, activities, and partnerships.</p>

<h2>Zero Tolerance</h2>
<p>We maintain a strict zero-tolerance approach to any form of child abuse, exploitation, or harm. Every concern is taken seriously and addressed promptly.</p>

<h2>Our Safeguarding Standards</h2>
<ul>
<li><strong>Vetted team members:</strong> All staff and volunteers undergo background checks and safeguarding training.</li>
<li><strong>Safe spaces:</strong> Our programmes create physically and emotionally safe environments for every child.</li>
<li><strong>Supervision and accountability:</strong> Children are always supervised, and clear reporting mechanisms are in place.</li>
<li><strong>Ethical storytelling:</strong> We share stories with dignity, consent, and respect — never exploiting children's images or circumstances.</li>
<li><strong>Incident response:</strong> Clear protocols guide the reporting, investigation, and resolution of safeguarding concerns.</li>
</ul>

<h2>Reporting a Concern</h2>
<p>If you have a safeguarding concern about a child or about any of our activities, please contact us immediately through our <a href="/contact">contact page</a> or by email. All reports are handled confidentially and with the child's best interests at heart.</p>

<blockquote>"Every child deserves to feel safe, valued, and protected."</blockquote>
HTML,
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'content' => <<<'HTML'
<p class="report-lead">Faith &amp; Fun Global Foundation respects your privacy. This policy explains what information we collect when you use our website, contact us, or make a donation, and how we use and protect that information.</p>

<h2>Information We Collect</h2>
<ul>
<li>Information you provide directly, such as your name, email address, phone number, organisation, and message when you fill out a contact, volunteer, partnership, sponsorship, or donation form.</li>
<li>Donation details, including the amount, purpose, payment reference, and payment channel. Card and bank details for online payments are processed securely by our payment provider and are not stored on our servers.</li>
<li>Basic technical information such as IP address and browser type, used for security and abuse prevention.</li>
</ul>

<h2>How We Use Your Information</h2>
<ul>
<li>To respond to your enquiries and process requests for volunteering, partnership, sponsorship, or donations.</li>
<li>To acknowledge and administer donations and provide receipts or confirmations.</li>
<li>To communicate with you about our programmes and activities where you have asked us to.</li>
<li>To protect our website and forms against spam and abuse, including through captcha verification.</li>
</ul>

<h2>Sharing Your Information</h2>
<p>We do not sell or rent your personal information. We may share limited information with trusted service providers (such as payment processors) strictly to deliver services you request, or where required by law.</p>

<h2>Data Retention &amp; Security</h2>
<p>We retain personal information only for as long as necessary to fulfil the purposes described in this policy. We use appropriate technical and organisational measures to protect your information against unauthorised access, loss, or misuse.</p>

<h2>Your Rights</h2>
<p>You may request access to, correction of, or deletion of the personal information you have provided by contacting us at <a href="mailto:hello@faithandfunglobalfoundation.org">hello@faithandfunglobalfoundation.org</a>.</p>

<h2>Contact</h2>
<p>For questions about this privacy policy, please contact Faith &amp; Fun Global Foundation at hello@faithandfunglobalfoundation.org.</p>
HTML,
            ],
            [
                'slug' => 'terms-of-service',
                'title' => 'Terms of Service',
                'content' => <<<'HTML'
<p class="report-lead">These terms govern your use of the Faith &amp; Fun Global Foundation website. By accessing or using this website, you agree to these terms.</p>

<h2>Use of the Website</h2>
<p>This website is provided to share information about Faith &amp; Fun Global Foundation, our programmes, and ways to support our work. You agree to use the website only for lawful purposes and in a manner that does not infringe the rights of, or restrict the use of, this website by others.</p>

<h2>Donations</h2>
<p>All donations are voluntary contributions in support of our charitable programmes. Donations are processed through our payment provider or via direct bank transfer; the details shown at checkout or in our confirmation messages apply. Please contact us if you have a question about a donation or need assistance with a transfer reference.</p>

<h2>Intellectual Property</h2>
<p>Content on this website, including text, images, logos, and programme materials, belongs to Faith &amp; Fun Global Foundation or is used with permission. You may not reproduce or redistribute this content without written permission, except for personal, non-commercial use.</p>

<h2>Third-Party Links</h2>
<p>Our website may link to third-party websites or services, such as photo galleries, social media, or maps. We are not responsible for the content or practices of those third parties.</p>

<h2>Limitation of Liability</h2>
<p>We work to keep the information on this website accurate and up to date, but the website is provided on an "as is" basis without warranties of any kind. To the fullest extent permitted by law, Faith &amp; Fun Global Foundation is not liable for any loss arising from use of this website.</p>

<h2>Changes to These Terms</h2>
<p>We may update these terms from time to time. Continued use of the website after changes are posted constitutes acceptance of the updated terms.</p>

<h2>Contact</h2>
<p>Questions about these terms may be sent to <a href="mailto:hello@faithandfunglobalfoundation.org">hello@faithandfunglobalfoundation.org</a>.</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['is_published' => true, 'show_in_sitemap' => true])
            );
        }
    }
}
