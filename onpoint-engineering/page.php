<?php
/** Standalone pages added in admin → Pages (e.g. /privacy). About and Contact have their own templates under /pages/. */
require __DIR__ . '/includes/layout.php';

$slug = (string) ($_GET['slug'] ?? '');
$slug = preg_match('/^[a-z0-9-]{1,190}$/', $slug) ? $slug : '';
if ($slug === 'about' || $slug === 'contact') {
    header('Location: /pages/' . $slug . '.php', true, 301);
    exit;
}
$page = $slug !== '' ? content_page($slug) : null;
$p = site_profile();

if (!$page) {
    http_response_code(404);
    page_head(['title' => 'Page not found | ' . $p['short_name'], 'description' => 'This page could not be found.', 'noindex' => true]);
    page_header();
    ?>
  <section class="page-hero"><div class="container">
    <h1>Page not found</h1>
    <p class="lead" style="color:#b7c1cd">It may have been moved or removed.</p>
    <p style="margin-top:24px"><a class="btn" href="/">Back to the home page</a></p>
  </div></section>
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
    <div class="container">
      <h1><?= e($page['title']) ?></h1>
    </div>
  </section>
  <section class="section">
    <div class="container" style="max-width:800px">
      <div class="prose"><?= $page['body_html'] /* sanitised on save */ ?></div>
    </div>
  </section>
<?php page_footer();
