<?php
/** Standalone pages: /about, /privacy, any page added in admin → Pages, plus /contact. */
require __DIR__ . '/includes/layout.php';

$slug = (string) ($_GET['slug'] ?? '');
$slug = preg_match('/^[a-z0-9-]{1,190}$/', $slug) ? $slug : '';
$isContact = $slug === 'contact';
$page = $isContact ? null : ($slug !== '' && !in_array($slug, site_reserved_page_slugs(), true) ? content_page($slug) : null);

if (!$isContact && !$page) {
    http_response_code(404);
    page_head(['title' => 'Page not found | ' . site_profile()['short_name'], 'description' => 'This page could not be found.', 'noindex' => true]);
    page_header();
    ?>
    <section class="section"><div class="container narrow center-text">
      <h1>Page not found</h1>
      <p class="muted">It may have been moved or removed.</p>
      <p><a class="btn btn-primary" href="/">Back to the home page</a></p>
    </div></section>
    <?php
    page_footer();
    exit;
}

$p = site_profile();
if ($isContact) {
    $title = 'Contact ' . $p['short_name'];
    $desc = 'Call, WhatsApp or email ' . $p['short_name'] . ' at ' . contact_address() . ', Harare. Free consultation and quote.';
    $faqs = content_rows('faq');
    $nodes = [seo_webpage_node(SITE_URL . '/contact', $title, $desc, 'ContactPage')];
    if ($faqs) {
        $nodes[] = ['@type' => 'FAQPage', '@id' => SITE_URL . '/contact#faq', 'mainEntity' => array_map(static fn (array $f): array => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    }
    page_head(['title' => $title . ' | ' . $p['name'], 'description' => $desc, 'path' => '/contact', 'nodes' => $nodes]);
    page_header('contact');
    ?>
<section class="page-hero">
  <div class="container narrow">
    <?= render_breadcrumbs([['Home', '/'], ['Contact', null]]) ?>
    <h1>Get in touch</h1>
    <p class="lead">Free consultation and quote. We reply as soon as we can.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/contact_section.php'; ?>
<?php if ($faqs): ?>
<section class="section"><div class="container narrow">
  <h2>Frequently asked questions</h2>
  <?php foreach ($faqs as [$q, $a]): ?>
    <details class="faq-item"><summary><strong><?= e($q) ?></strong></summary><p class="muted"><?= nl2br(e($a)) ?></p></details>
  <?php endforeach; ?>
</div></section>
<?php endif; ?>
    <?php
    page_footer();
    exit;
}

$desc = $page['meta_description'] ?: excerpt_from_html((string) $page['body_html'], 160);
page_head([
    'title' => $page['title'] . ' | ' . $p['short_name'],
    'description' => $desc,
    'path' => '/' . $page['slug'],
    'modified' => date(DATE_ATOM, strtotime((string) $page['updated_at'])),
    'nodes' => [seo_webpage_node(SITE_URL . '/' . $page['slug'], $page['title'], $desc)],
]);
page_header($page['slug']);
?>
<section class="page-hero">
  <div class="container narrow">
    <?= render_breadcrumbs([['Home', '/'], [$page['title'], null]]) ?>
    <h1><?= e($page['title']) ?></h1>
  </div>
</section>
<section class="section post">
  <div class="container narrow">
    <div class="prose"><?= $page['body_html'] /* sanitised on save */ ?></div>
  </div>
</section>
<?php page_footer();
