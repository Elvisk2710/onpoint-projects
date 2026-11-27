<?php
declare(strict_types=1);

/** Business facts for OnPoint Hygiene & Fumigation. Feeds structured data, llms.txt, the sitemap and the RSS feed. */
function site_profile_base(): array
{
    return [
        'name' => 'OnPoint Hygiene And Fumigation Zimbabwe',
        'short_name' => 'OnPoint Hygiene & Fumigation',
        'home_title' => 'OnPoint Hygiene And Fumigation Zimbabwe | Professional Cleaning & Fumigation Services',
        'home_description' => 'Professional cleaning, fumigation and pest control for homes, offices and industry across Zimbabwe. 24/7 emergency line. Free quotes.',
        'org_type' => 'ProfessionalService',
        'description' => 'OnPoint Hygiene And Fumigation Zimbabwe provides professional cleaning, fumigation, pest control, office cleaning, deep cleaning, and industrial hygiene solutions. Trusted cleaning experts in Zimbabwe.',
        'logo' => '/assets/favicon.svg',
        'image' => '/assets/images/office_cleaning.png',
        'phones' => ['+263782381986', '+263712734834', '+263242328474', '+263775934109'],
        'call' => ['+263782381986', '+263712734834'],
        'whatsapp' => ['+263782381986', '+263775934109'],
        'landline' => '+263242328474',
        'emails' => ['info@onpointhygienezw.co.zw', 'sales@onpointhygienezw.co.zw', 'elroy@onpointhygienezw.co.zw', 'richard@onpointhygienezw.co.zw'],
        'address' => ['street' => '1 Ambrose 86 Chosiah Chinamano Avenue', 'locality' => 'Harare'],
        'knows_about' => ['Commercial cleaning', 'Industrial cleaning', 'Pest control', 'Fumigation', 'Restroom hygiene', 'Carpet and upholstery cleaning', 'Window cleaning'],
        'services' => [
            ['Daily Contract Cleaning', 'Regular maintenance cleaning for offices, homes and commercial spaces'],
            ['Industrial Deep Cleaning', 'Industrial cleaning for factories and manufacturing plants'],
            ['Carpet & Upholstery Cleaning', 'Deep cleaning for carpets, rugs and furniture upholstery'],
            ['Window Cleaning', 'Professional window cleaning including high-rise rope access'],
            ['Pre & Post Occupancy Cleaning', 'Complete cleaning before moving in or after moving out'],
            ['Floor Surface Treatment', 'Slip resistance treatment and hard-surface floor maintenance'],
            ['Cleaning Chemicals & Fumigation', 'Professional cleaning chemicals and integrated fumigation services'],
            ['Sanitary Disposal', 'Safe and hygienic waste disposal services'],
            ['Basement & Parking Cleaning', 'Specialised cleaning for basements and parking facilities'],
            ['Flood Extraction & Drying', 'Emergency flood water extraction and drying services'],
            ['Restroom & Workplace Hygiene', 'Restroom sanitation, hygiene dispensers and consumables'],
            ['Fumigation', 'Fumigation services for homes, offices and industrial sites'],
            ['Pest Control', 'Control of cockroaches, flying insects, ants, bees and wasps, termites and rodents'],
        ],
        'blog_name' => 'Hygiene Tips',
        'blog_description' => 'Practical cleaning, hygiene and pest-control advice from the Onpoint team.',
        'static_pages' => ['/', '/contact', '/blog/'],
    ];
}

/** Content types this site's admin can edit (Admin → Website content). `cols` = which fields each item has, in the order the page templates read them. */
function site_content_kinds(): array
{
    return [
        'service' => ['label' => 'Cleaning services', 'single' => 'Cleaning service', 'cols' => ['icon', 'title', 'body', 'tags'], 'icons' => 'broom, factory, sofa, window, home, sparkle, flask, bin, car, drop', 'hint' => 'The service cards in the “Cleaning services” section.', 'labels' => ['body' => 'Short description', 'tags' => 'Highlights (one per line)']],
        'hygiene' => ['label' => 'Hygiene solutions', 'single' => 'Hygiene solution', 'cols' => ['icon', 'title', 'body'], 'icons' => 'restroom, pump, gear, building', 'hint' => 'The list beside the office photo.', 'labels' => ['body' => 'Short description']],
        'pest' => ['label' => 'Pest control', 'single' => 'Pest control service', 'cols' => ['title', 'body'], 'hint' => 'The pest cards in the “Pest control & fumigation” section.', 'labels' => ['body' => 'Short description']],
        'why' => ['label' => 'Why choose us', 'single' => 'Reason', 'cols' => ['icon', 'title', 'body'], 'icons' => 'team, shield, badge, leaf, check, phone', 'hint' => 'The reasons listed beside the emergency box.', 'labels' => ['body' => 'Short description']],
        'testimonial' => ['label' => 'Testimonials', 'single' => 'Testimonial', 'cols' => ['title', 'subtitle', 'meta', 'body'], 'hint' => 'Only publish quotes your clients have agreed to share.', 'labels' => ['title' => 'Person’s name', 'subtitle' => 'Company', 'meta' => 'Job title', 'body' => 'What they said']],
        'stat' => ['label' => 'Key figures', 'single' => 'Figure', 'cols' => ['title', 'body'], 'hint' => 'The row of figures under the top banner, e.g. “50+” / “Professional Staff”.', 'labels' => ['title' => 'Figure', 'body' => 'Label']],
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
                    'broom',
                    'Daily Contract Cleaning',
                    'Regular maintenance cleaning for offices, homes, and commercial spaces',
                    ['Daily maintenance', 'Office cleaning', 'Commercial spaces'],
                ],
                [
                    'factory',
                    'Industrial Deep Cleaning',
                    'Industrial cleaning for factories and manufacturing plants',
                    ['Factory cleaning', 'Manufacturing plants', 'Heavy-duty cleaning'],
                ],
                [
                    'sofa',
                    'Carpet & Upholstery Cleaning',
                    'Deep cleaning for carpets, rugs, and furniture upholstery',
                    ['Carpet deep clean', 'Upholstery cleaning', 'Stain removal'],
                ],
                [
                    'window',
                    'Window Cleaning',
                    'Professional window cleaning including high-rise rope access',
                    ['High-rise windows', 'Rope access', 'Interior and exterior'],
                ],
                [
                    'home',
                    'Pre & Post Occupancy Cleaning',
                    'Complete cleaning before moving in or after moving out',
                    ['Move-in cleaning', 'Move-out cleaning', 'Property preparation'],
                ],
                [
                    'sparkle',
                    'Floor Surface Treatment',
                    'Slip resistance treatment and hard surface floor maintenance',
                    ['Slip resistance', 'Floor polishing', 'Surface protection'],
                ],
                [
                    'flask',
                    'Cleaning Chemicals & Fumigation',
                    'Professional cleaning chemicals and integrated fumigation services',
                    ['Cleaning chemicals', 'Fumigation', 'Integrated services'],
                ],
                [
                    'bin',
                    'Sanitary Disposal',
                    'Safe and hygienic waste disposal services',
                    ['Waste management', 'Hygienic disposal'],
                ],
                [
                    'car',
                    'Basement & Parking Cleaning',
                    'Specialized cleaning for basements and parking facilities',
                    ['Basement cleaning', 'Parking bays', 'Large area cleaning'],
                ],
                [
                    'drop',
                    'Flood Extraction & Drying',
                    'Emergency flood water extraction and drying services',
                    ['Emergency response', 'Water extraction', 'Drying equipment'],
                ],
            ],
            'hygiene' => [
                ['restroom', 'Restroom Sanitation', 'Restroom hygiene solutions and dispensers'],
                ['pump', 'Sanitation Consumables', 'Supply of hygiene products and consumables'],
                ['gear', 'Dispenser Services', 'Installation and maintenance of hygiene dispensers'],
                ['building', 'Workplace Hygiene', 'Workplace hygiene management'],
            ],
            'pest' => [
                ['Fumigation', 'Fumigation services for homes, offices and industrial sites'],
                ['Cockroach Control', 'Treatment for cockroach infestations'],
                ['Flying Insect Control', 'Control of flies, mosquitoes and other flying insects'],
                ['Ant & Slug Control', 'Treatment for ants and slugs'],
                ['Bee & Wasp Removal', 'Removal of bees, wasps and wood bees'],
                ['Termite Control', 'Termite prevention and treatment'],
                ['Rodent Control', 'Rodent control solutions'],
            ],
            'why' => [
                ['building', 'Homes, offices & industry', 'We serve homes, offices, restaurants and industrial sites'],
                ['sparkle', 'Cleaning & hygiene', 'Contract cleaning, deep cleaning and restroom hygiene from one company'],
                ['flask', 'Fumigation & pest control', 'Fumigation and pest-control services for a range of common pests'],
                ['phone', '24/7 emergency line', 'Call us for urgent cleaning and pest-control needs'],
                ['check', 'Free quotes', 'Contact us for a free consultation and quote'],
            ],
            'testimonial' => [],
            'stat' => [],
        ],
        'pages' => [
            ['slug' => 'about', 'title' => 'About us', 'footer' => 1, 'description' => 'About OnPoint Hygiene And Fumigation Zimbabwe: professional cleaning, fumigation and pest control for homes, offices and industry across Zimbabwe.',
             'body' => '<p>OnPoint Hygiene And Fumigation Zimbabwe provides cleaning, fumigation and pest-control services for homes, offices, restaurants and industrial sites in Zimbabwe.</p>
<h2>Cleaning and hygiene</h2>
<p>Daily contract cleaning, industrial deep cleaning, carpet and upholstery cleaning, window cleaning (including high-rise rope access), pre and post occupancy cleaning, floor surface treatment, basement and parking cleaning, flood extraction and drying, sanitary disposal, and restroom and workplace hygiene.</p>
<h2>Fumigation and pest control</h2>
<p>Fumigation services, and control of cockroaches, flying insects, ants, bees and wasps, termites and rodents.</p>
<p>Call us or send a message for a free consultation and quote.</p>'],
            ['slug' => 'privacy', 'title' => 'Privacy policy', 'footer' => 1, 'description' => 'How OnPoint Hygiene And Fumigation Zimbabwe collects and uses personal information submitted through this website.',
             'body' => '<p>This page explains what personal information OnPoint Hygiene And Fumigation Zimbabwe collects through this website, why, and what we do with it.</p>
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
