<?php
declare(strict_types=1);

/** Business facts for OnPoint Civils. Feeds structured data, llms.txt, the sitemap and the RSS feed. */
function site_profile_base(): array
{
    return [
        'name' => 'OnPoint Civils',
        'short_name' => 'OnPoint Civils',
        'home_title' => 'OnPoint Civils | Civil Engineering and Construction',
        'home_description' => 'Civil engineering and construction in Zimbabwe: roads, structures, water and sewer infrastructure and buildings. Call or WhatsApp for a quote.',
        'org_type' => 'GeneralContractor',
        'description' => 'OnPoint Civils is a civil engineering and construction company covering roads, structures, water and sewer infrastructure and buildings. Call or WhatsApp for a quote.',
        'logo' => '/assets/favicon.svg',
        'image' => '/assets/images/team-machinery.png',
        'phones' => ['+263782381986', '+263788094724', '+263712734834', '+263242328474', '+263242328475'],
        'call' => ['+263782381986', '+263788094724', '+263712734834'],
        'whatsapp' => ['+263782381986', '+263788094724'],
        'landline' => '+263242328474',
        'emails' => ['info@onpointcivils.co.zw', 'richard@onpointcivils.co.zw', 'sales@onpointcivils.co.zw'],
        'address' => ['street' => '1 Ambrose 86 Chosiah Chinamano Avenue', 'locality' => 'Harare'],
        'knows_about' => ['Civil engineering', 'Road construction', 'Water and sewer infrastructure', 'Structural construction', 'Building construction'],
        'services' => [
            ['Roads', 'Road construction, rehabilitation and drainage'],
            ['Structures', 'Reinforced-concrete and structural construction'],
            ['Water and Sewer Infrastructure', 'Water reticulation, sewer and associated works'],
            ['Buildings', 'Commercial, institutional and residential building construction'],
        ],
        'blog_name' => 'Project Updates',
        'blog_description' => 'Progress reports, milestones and news from OnPoint Civils roads, water, sewer and building projects.',
        'static_pages' => ['/', '/pages/about.php', '/pages/contact.php', '/projects/', '/blog/'],
    ];
}

/** Content types this site's admin can edit (Admin → Website content). `cols` = which fields each item has, in the order the page templates read them. */
function site_content_kinds(): array
{
    return [
        'service' => ['label' => 'Services', 'single' => 'Service', 'cols' => ['icon', 'title', 'body'], 'icons' => 'roads, structures, water, buildings', 'hint' => 'The cards in the “What we do” section.', 'labels' => ['body' => 'Short description']],
        'step' => ['label' => 'How we work', 'single' => 'Step', 'cols' => ['title', 'body'], 'hint' => 'The steps in “From first call to handover”.', 'labels' => ['body' => 'Short description']],
        'faq' => ['label' => 'FAQs', 'single' => 'Question', 'cols' => ['title', 'body'], 'hint' => 'Questions and answers on the home page (also used by search engines and AI assistants).', 'labels' => ['title' => 'Question', 'body' => 'Answer']],
    ];
}

/** Slugs that standalone pages can't use because this site serves them itself. */
function site_reserved_page_slugs(): array
{
    return ['about', 'contact'];
}

/** Starting content, loaded into the database the first time the site is opened. After that the admin panel owns it. */
function site_content_seed(): array
{
    return [
        'items' => [
            'faq' => [
                ['What kind of projects do you take on?', 'Civil engineering and construction work, including roads, structures, water and sewer infrastructure, and buildings. If you\'re not sure whether your project fits, get in touch and we\'ll talk it through.'],
                ['How do I get a quote?', 'Contact us by phone, WhatsApp or the form below with a short description of the work and where it is. We\'ll arrange to discuss the details and, where needed, visit the site before preparing a quote.'],
                ['Do you handle both design and construction?', 'Yes. We can take a project from design through to completion, so you deal with one team throughout.'],
                ['How do you manage safety on site?', 'Risks are identified and planned for before work starts, everyone on site wears protective equipment and follows clear site rules, and work is inspected as it progresses.'],
                ['What is the best way to reach you?', 'Phone or WhatsApp is quickest. All our numbers are listed in the contact section below.'],
            ],
            'service' => [
                ['roads', 'Roads', 'Road construction and rehabilitation, earthworks, surfacing and drainage.'],
                ['structures', 'Structures', 'Bridges, culverts, retaining walls and reinforced concrete works.'],
                ['water', 'Water and Sewer', 'Water reticulation, sewer lines, stormwater and related civil works.'],
                ['buildings', 'Buildings', 'Commercial, industrial and residential construction, including site works.'],
            ],
            'step' => [
                ['Site visit', 'We meet you, look at the site and agree on what needs to be done.'],
                ['Design and pricing', 'You receive the design, a programme and a quote.'],
                ['Construction', 'The work is carried out and you are kept updated on progress.'],
                ['Handover', 'Final inspection and handover of the completed work.'],
            ],
        ],
        'pages' => [
            ['slug' => 'about', 'title' => 'About us', 'footer' => 0, 'description' => 'Learn about OnPoint Civils, a civil engineering and construction company that takes projects from design through to completion with safety as the first priority.',
             'body' => '<p>We work closely with our clients so that decisions are made quickly and everyone knows where the project stands.</p>
<p>Our work covers roads, structures, water and sewer infrastructure, and buildings. Whatever the size of the job, we aim to plan it properly, price it fairly and build it well.</p>'],
            ['slug' => 'privacy', 'title' => 'Privacy policy', 'footer' => 1, 'description' => 'How OnPoint Civils collects and uses personal information submitted through this website.',
             'body' => '<p>This page explains what personal information OnPoint Civils collects through this website, why, and what we do with it.</p>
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
