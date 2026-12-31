<?php
/** Texto inicial de las páginas legales. Se edita en Páginas; aquí solo se siembra. */
defined('ABSPATH') || exit;

function lobera_legal(string $slug): string {
    $site = esc_html(get_bloginfo('name'));
    $home = esc_url(home_url('/'));
    $privacy = esc_url(home_url('/privacy/'));
    if ($slug === 'terms-of-service') {
        return <<<HTML
<p><em>Last updated: December 31, 2026</em></p>
<p>These terms apply when you visit or use the $site website. By using it you accept them. If you do not agree, please do not use the site.</p>
<h2>1. A demonstration website</h2>
<p>$site is a demonstration and portfolio project. It is not a real estate agency. Properties, prices, services, figures and testimonials are fictional examples and are not offers to sell, rent or provide anything.</p>
<h2>2. Using the site</h2>
<p>You may browse the site for personal, non-commercial purposes. You agree not to:</p>
<ul>
<li>submit another person’s email address or false information through the forms;</li>
<li>send automated or bulk requests, or try to get around spam protection;</li>
<li>probe, attack or disrupt the site, or try to access areas you are not authorized to use;</li>
<li>use the site for anything unlawful.</li>
</ul>
<h2>3. Contact and subscription forms</h2>
<p>When you submit a form you ask to be contacted about listings or services. Because this is a demonstration, a reply is not guaranteed. How your data is handled is described in our <a href="$privacy">Privacy Policy</a>.</p>
<h2>4. Intellectual property</h2>
<p>The visual design and photographs are based on “Real Estate Landing Page – Nestora” by Nure Alam, published on Dribbble, and belong to their author. They are used here for practice only and may not be copied or used commercially.</p>
<h2>5. Links to other sites</h2>
<p>Social media and other external links lead to services we do not control. Their own terms and privacy policies apply.</p>
<h2>6. No warranty</h2>
<p>The site is provided “as is”, without warranties of any kind. It may contain errors, change or go offline at any time.</p>
<h2>7. Limitation of liability</h2>
<p>To the extent permitted by law, we are not liable for any loss or damage resulting from the use of the site or from relying on its content. Do not make financial or property decisions based on it.</p>
<h2>8. Changes</h2>
<p>We may update these terms. The date above shows the latest version.</p>
<h2>9. Contact</h2>
<p>For questions about these terms, leave your email in the form on the <a href="$home#subscribe">home page</a>.</p>
HTML;
    }
    return <<<HTML
<p><em>Last updated: December 31, 2026</em></p>
<p>This policy explains what information the $site website handles and why. $site is a demonstration project, and it collects as little as possible.</p>
<h2>1. Information you give us</h2>
<ul>
<li><strong>Email address</strong>, when you use the subscription or contact form.</li>
<li><strong>Budget range</strong>, if you choose one.</li>
<li><strong>The property or service you asked about</strong>, when you use the form on its page.</li>
</ul>
<p>Please do not send sensitive information through these forms.</p>
<h2>2. Information collected automatically</h2>
<p>To limit spam and password guessing, a scrambled (hashed) form of your IP address is kept for a few minutes. The hosting provider also keeps standard server logs, such as IP address, browser type and pages requested.</p>
<h2>3. How we use it</h2>
<p>Only to reply to your request, to tell you about listings you asked for, and to keep the site secure. We do this based on your consent when you submit a form, and on our legitimate interest in protecting the site. We do not sell or rent your data, and we do not use it for advertising.</p>
<h2>4. Cookies</h2>
<p>The site does not use analytics or advertising cookies. The hosting provider may set a technical cookie to check that visitors are not automated bots. WordPress sets session cookies only for people who log in to the administration area.</p>
<h2>5. Third parties</h2>
<ul>
<li><strong>InfinityFree / iFastNet</strong> hosts the site and stores its database.</li>
<li><strong>Google Fonts</strong> delivers the typeface, so your browser sends Google your IP address when it loads.</li>
<li><strong>Social networks</strong> receive data only if you follow a link to them.</li>
</ul>
<p>These providers may process data outside your country.</p>
<h2>6. How long we keep it</h2>
<p>Form submissions are kept until they are no longer needed or until you ask us to delete them.</p>
<h2>7. Your rights</h2>
<p>You can ask to see, correct or delete your data, or withdraw your consent, at any time. Send your request through the form on the <a href="$home#subscribe">home page</a> using the same email address. You may also complain to your local data protection authority.</p>
<h2>8. Security</h2>
<p>The site uses HTTPS and basic protections against abuse. No system is completely secure.</p>
<h2>9. Children</h2>
<p>The site is not aimed at children under 16, and we do not knowingly collect their data.</p>
<h2>10. Changes</h2>
<p>We may update this policy. The date above shows the latest version.</p>
HTML;
}
