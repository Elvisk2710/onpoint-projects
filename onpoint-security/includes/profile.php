<?php
declare(strict_types=1);

/** Business facts for ShieldTrac Security. Feeds structured data, llms.txt, the sitemap and the RSS feed. */
function site_profile_base(): array
{
    return [
        'name' => 'ShieldTrac Security Zimbabwe',
        'short_name' => 'ShieldTrac Security',
        'home_title' => 'ShieldTrac Security Zimbabwe | Professional Security & Guard Services',
        'home_description' => 'ShieldTrac Security: guard services, CCTV, alarm systems, rapid response, patrols and 24/7 monitoring for businesses and homes across Zimbabwe.',
        'org_type' => 'ProfessionalService',
        'description' => 'ShieldTrac Security Zimbabwe provides professional security services including guard services, CCTV installation, alarm systems, rapid response, patrols, and 24/7 monitoring across Zimbabwe.',
        'logo' => '/assets/favicon.svg',
        'image' => '/assets/images/securityStanding.jpg',
        'phones' => ['+263788094724', '+263712734834', '+263242328474', '+263782381986', '+263775934109'],
        'call' => ['+263788094724', '+263712734834'],
        'whatsapp' => ['+263782381986', '+263775934109'],
        'landline' => '+263242328474',
        'emails' => ['info@shieldtrac.co.zw', 'richard@shieldtrac.co.zw', 'shieldtrac@gmail.com'],
        'address' => ['street' => '1 Ambrose 86 Chosiah Chinamano Avenue', 'locality' => 'Harare'],
        'knows_about' => ['Security guard services', 'CCTV installation', 'Alarm systems', 'Cash in transit', 'Access control', 'Private investigations', 'Rapid response'],
        'services' => [
            ['Manned Security', 'Highly trained security guards providing visible presence and threat deterrence'],
            ['Cash Management', 'Secure cash handling and transportation services'],
            ['Private Investigations', 'Discreet and professional investigative services'],
            ['Alarm Systems', 'Advanced alarm systems with emergency response'],
            ['CCTV Security', 'Complete CCTV installation and monitoring solutions'],
            ['Access Solutions', 'Electronic access control and perimeter security'],
        ],
        'blog_name' => 'Security Insights',
        'blog_description' => 'Advisories, practical tips and industry news from the ShieldTrac security team.',
        'static_pages' => ['/', '/contact', '/blog/'],
    ];
}

/** Content types this site's admin can edit (Admin → Website content). `cols` = which fields each item has, in the order the page templates read them. */
function site_content_kinds(): array
{
    return [
        'service' => ['label' => 'Services', 'single' => 'Service', 'cols' => ['icon', 'title', 'body', 'tags'], 'icons' => 'guard, cash, search, alarm, cctv, gate', 'hint' => 'The service cards in the “Our security services” section.', 'labels' => ['body' => 'Short description', 'tags' => 'Highlights (one per line)']],
        'why' => ['label' => 'Why choose us', 'single' => 'Reason', 'cols' => ['icon', 'title', 'body'], 'icons' => 'team, medal, star, layers, check, phone', 'hint' => 'The reasons in the “Why businesses choose ShieldTrac” section.', 'labels' => ['body' => 'Short description']],
        'testimonial' => ['label' => 'Testimonials', 'single' => 'Testimonial', 'cols' => ['title', 'subtitle', 'body'], 'hint' => 'Only publish quotes your clients have agreed to share.', 'labels' => ['title' => 'Client / company', 'subtitle' => 'Job title', 'body' => 'What they said']],
        'value' => ['label' => 'Values', 'single' => 'Value', 'cols' => ['title'], 'hint' => 'Company values shown in the About section.'],
        'faq' => ['label' => 'FAQs', 'single' => 'Question', 'cols' => ['title', 'body'], 'hint' => 'Questions and answers shown on the Contact page (and helps search engines and AI assistants).', 'labels' => ['title' => 'Question', 'body' => 'Answer']],
    ];
}

/** Slugs that standalone pages can't use because this site serves them itself. */
function site_reserved_page_slugs(): array
{
    return ['contact'];
}

/** Starting content, loaded into the database the first time the site is opened. After that the admin panel owns it. */
function site_content_seed(): array
{
    return [
        'items' => [
            'service' => [
                [
                    'guard',
                    'Manned Security',
                    'Highly trained security guards providing visible presence and threat deterrence',
                    ['24/7 Guard Services', 'Access Control', 'Patrol Services'],
                ],
                [
                    'cash',
                    'Cash Management',
                    'Secure cash handling and transportation services',
                    ['Cash in Transit', 'Secure Transport', 'Armored Vehicles'],
                ],
                [
                    'search',
                    'Private Investigations',
                    'Discreet and professional investigative services',
                    ['Background Checks', 'Surveillance', 'Corporate Investigations'],
                ],
                [
                    'alarm',
                    'Alarm Systems',
                    'Advanced alarm systems with emergency response',
                    ['Fire Alarms', 'Emergency Response', '24/7 Monitoring'],
                ],
                [
                    'cctv',
                    'CCTV Security',
                    'Complete CCTV installation and monitoring solutions',
                    ['HD Surveillance', 'Remote Monitoring', 'Recording Systems'],
                ],
                [
                    'gate',
                    'Access Solutions',
                    'Electronic access control and perimeter security',
                    ['Electric Gates', 'Fencing Systems', 'Access Control'],
                ],
            ],
            'why' => [
                ['team', 'Expert Security Team', 'Thoroughly checked, screened, and vetted security professionals'],
                ['medal', 'Proven Experience', 'Over a decade of security service with excellent reputation'],
                ['star', 'Professional Standards', 'Highest level of professionalism and ethical conduct'],
                ['layers', 'Customized Solutions', 'Tailored security plans for each client\'s unique needs'],
                ['check', 'Quality Assurance', 'Unmatchable quality at competitive prices'],
                ['phone', '24/7 Support', 'Round-the-clock customer support and emergency response'],
            ],
            'testimonial' => [
                ['Major Retail Chain', 'Security Manager', 'ShieldTrac\'s manned security services have significantly improved our store safety and reduced incidents by over 60%.'],
                ['Financial Institution', 'Operations Director', 'Their cash management services are reliable and professional. We\'ve trusted them with our cash operations for 5 years.'],
                ['Manufacturing Plant', 'Facility Manager', 'The CCTV and access control systems installed by ShieldTrac have transformed our site security.'],
                ['Office Complex', 'Property Manager', 'Professional, reliable, and always responsive. ShieldTrac delivers exceptional security services.'],
            ],
            'value' => [
                ['Integrity'],
                ['Professionalism'],
                ['Customer Focus'],
                ['Trust'],
            ],
        ],
        'pages' => [
            ['slug' => 'about', 'title' => 'About us', 'footer' => 1, 'description' => 'About ShieldTrac Security Zimbabwe: a Zimbabwe-approved private security company offering guards, CCTV, alarms, cash management and investigations.',
             'body' => '<p>ShieldTrac Security Services Limited is a Zimbabwe-approved private security company protecting businesses of all sizes across the private and public sectors, combining proven security technology with experienced guards throughout the country.</p>
<p>For over a decade we have provided trained, thoroughly vetted security guards for all business sectors, with high quality at competitive prices.</p>
<h2>Mission</h2>
<p>Exceptional security services that exceed expectations, in a culture of trust, integrity and professionalism.</p>
<h2>Vision</h2>
<p>To lead in innovative security solutions that keep clients and communities safe.</p>
<h2>What we offer</h2>
<ul><li>Manned security and guard services</li><li>Cash management</li><li>Private investigations</li><li>Alarm systems with emergency response</li><li>CCTV installation and monitoring</li><li>Access control and perimeter security</li></ul>'],
            ['slug' => 'privacy', 'title' => 'Privacy policy', 'footer' => 1, 'description' => 'How ShieldTrac Security Zimbabwe collects and uses personal information submitted through this website.',
             'body' => '<p>This page explains what personal information ShieldTrac Security Zimbabwe collects through this website, why, and what we do with it.</p>
<h2>What we collect</h2>
<p>When you use the contact form we collect the details you type in: your name, phone number, email address (if you give one) and your message. If you phone, WhatsApp or email us, we receive whatever you send us. Our web server also keeps routine technical logs (such as IP address and pages requested) to keep the site secure and working.</p>
<h2>How we use it</h2>
<p>We use your details only to reply to your enquiry, prepare quotations and deliver the services you ask for. Contact-form messages are stored in our website inbox and may be forwarded to our team by email. We do not sell your information and we do not use it for advertising.</p>
<h2>Third parties</h2>
<p>The website loads fonts from Google Fonts. If you choose to contact us on WhatsApp, that conversation is handled by WhatsApp under its own privacy terms. We do not run advertising or analytics trackers on this website.</p>
<h2>How long we keep it</h2>
<p>We keep enquiries for as long as needed to deal with them and for our business records, then delete them.</p>
<h2>Your rights</h2>
<p>You can ask us what information we hold about you, ask us to correct it, or ask us to delete it, subject to the law in Zimbabwe. Contact us using the details on our contact page.</p>
<h2>Changes</h2>
<p>We may update this page from time to time. The latest version is always on this page.</p>'],
        ],
    ];
}
