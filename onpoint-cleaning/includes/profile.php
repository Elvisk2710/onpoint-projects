<?php
declare(strict_types=1);

/** Business facts for OnPoint Hygiene & Fumigation. Feeds structured data, llms.txt, the sitemap and the RSS feed. */
function site_profile_base(): array
{
    return [
        'name' => 'OnPoint Hygiene And Fumigation Zimbabwe',
        'short_name' => 'OnPoint Hygiene & Fumigation',
        'home_title' => 'OnPoint Hygiene And Fumigation Zimbabwe | Professional Cleaning & Fumigation Services',
        'home_description' => 'Professional cleaning, fumigation and pest control for homes, offices and industry across Zimbabwe. Certified team, 24/7 emergency service. Free quotes.',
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
            ['Pest Control', 'Eco-friendly control of cockroaches, flying insects, ants, bees and wasps, termites and rodents'],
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
                    'Comprehensive industrial cleaning for factories and manufacturing plants',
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
                    ['High-rise windows', 'Rope access', 'Crystal clear results'],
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
                    ['Eco-friendly chemicals', 'Integrated solutions', 'Quality products'],
                ],
                [
                    'bin',
                    'Sanitary Disposal',
                    'Safe and hygienic waste disposal services',
                    ['Waste management', 'Hygienic disposal', 'Compliance certified'],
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
                ['restroom', 'Restroom Sanitation', 'Complete restroom hygiene solutions and dispensers'],
                ['pump', 'Sanitation Consumables', 'Supply of hygiene products and consumables'],
                ['gear', 'Dispenser Services', 'Installation and maintenance of hygiene dispensers'],
                ['building', 'Workplace Hygiene', 'Complete workplace hygiene management'],
            ],
            'pest' => [
                ['Cockroach Control', 'Complete elimination of cockroach infestations'],
                ['Flying Insect Control', 'Control of flies, mosquitoes, and other flying insects'],
                ['Ant & Slug Elimination', 'Targeted solutions for ants and slugs'],
                ['Bee & Wasp Removal', 'Safe removal of bees, wasps, and wood bees'],
                ['Termite Control', 'Comprehensive termite prevention and elimination'],
                ['Rodent Control', 'Complete rodent management solutions'],
            ],
            'why' => [
                ['team', 'Highly Professional Staff', 'Our team consists of trained and experienced professionals'],
                ['shield', '100% Satisfaction Guarantee', 'We stand behind our work with a complete satisfaction guarantee'],
                ['badge', 'Quality Control System', 'Rigorous quality checks ensure consistent excellent service'],
                ['leaf', 'Eco-Friendly Solutions', 'Environmentally responsible pest control and cleaning methods'],
                ['check', 'Compliance Certified', 'Fully licensed and insured with all necessary certifications'],
                ['phone', '24/7 Emergency Service', 'Round-the-clock availability for urgent cleaning and pest control needs'],
            ],
            'testimonial' => [
                ['Mr. Innocent Murisa', 'Sterkinekor Movies', 'Operations Manager', 'Professional service with exceptional attention to detail across all our branches. Highly recommended!'],
                ['Mr. Pride', 'Simbisa Branch (Chicken Inn)', 'Operations Manager', 'Reliable and thorough cleaning services that maintain our high standards of hygiene.'],
                ['Mr. Adrian', 'All the Way Restaurant', 'Operations Manager', 'Their fumigation services have completely eliminated our pest problems. Excellent work!'],
                ['Mrs. Kim', 'Café Nush', 'Operations Manager', 'The hygienic services have transformed our restroom facilities. Our customers have noticed the difference.'],
            ],
            'stat' => [
                ['50+', 'Professional Staff'],
                ['1000+', 'Satisfied Clients'],
                ['24/7', 'Emergency Service'],
                ['100%', 'Satisfaction Guarantee'],
            ],
        ],
        'pages' => [
            ['slug' => 'about', 'title' => 'About us', 'footer' => 1, 'description' => 'About OnPoint Hygiene And Fumigation Zimbabwe: professional cleaning, fumigation and pest control for homes, offices and industry across Zimbabwe.',
             'body' => '<p>We\'re an internationally recognised cleaning and fumigation company delivering <strong>authentic services, products and solutions</strong> across Africa, so the places you work, eat and live stay healthy.</p>
<p>OnPoint Hygiene And Fumigation Zimbabwe provides daily contract cleaning, industrial deep cleaning, carpet and upholstery cleaning, window cleaning (including high-rise rope access), restroom and workplace hygiene, and eco-friendly pest control and fumigation for homes, offices, restaurants and industrial sites.</p>
<h2>What we stand for</h2>
<ul><li>Trained and experienced professional staff</li><li>A quality control system that keeps results consistent</li><li>Eco-friendly cleaning and pest-control methods</li><li>24/7 emergency service for urgent cleaning and pest problems</li></ul>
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
