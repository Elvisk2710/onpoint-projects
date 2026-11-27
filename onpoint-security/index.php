<?php
require __DIR__ . '/includes/layout.php';

$services = content_rows('service');
$why = content_rows('why');
$testimonials = content_rows('testimonial');
$values = array_column(content_rows('value'), 0);
$latest = latest_posts(3);

page_head([
    'title' => 'ShieldTrac Security Zimbabwe | Professional Security & Guard Services',
    'description' => site_profile()['home_description'],
    'path' => '/',
    'nodes' => seo_home_nodes(),
]);
page_header();
?>
<section class="hero">
  <div class="hero-grid" aria-hidden="true"></div>
  <div class="container hero-inner">
    <div class="hero-copy reveal">
      <span class="eyebrow">Zimbabwe-approved private security</span>
      <h1>Professional <span class="c-orange">security</span> solutions for your business.</h1>
      <p class="lead">ShieldTrac Security Services Limited is a Zimbabwe-approved private security company protecting businesses of all sizes with vetted security guards, cash management, alarm and CCTV systems, and 24/7 support.</p>
      <div class="actions">
        <a class="btn btn-primary" href="#contact">Get protected <?= icon('arrow') ?></a>
        <a class="btn btn-ghost-light" href="#services">Explore services</a>
      </div>
    </div>
    <aside class="hero-panel reveal" aria-label="Contact">
            <p class="panel-label">Call us, 24/7 support</p>
      <a class="panel-num" href="tel:<?= e(site_profile()['call'][0]) ?>"><?= e(fmt_phone(site_profile()['call'][0])) ?></a>
      <ul class="panel-list">
        <li><?= icon('guard') ?> 500+ security personnel</li>
        <li><?= icon('cctv') ?> CCTV &amp; alarm systems with 24/7 monitoring</li>
        <li><?= icon('pin') ?> Based in Harare, serving businesses throughout Zimbabwe</li>
      </ul>
    </aside>
  </div>
</section>

<section class="section" id="about">
  <div class="container about-grid">
    <div class="about-media reveal">
      <img src="/assets/images/security_guards.png" alt="ShieldTrac security officers on duty" loading="lazy" width="560" height="560">
      <div class="media-badge"><strong>10+</strong><span>years protecting<br>Zimbabwean business</span></div>
    </div>
    <div class="reveal">
      <span class="eyebrow">About ShieldTrac</span>
      <h2>Trusted security partner for over a decade.</h2>
      <p class="muted">ShieldTrac Security Services Limited is a Zimbabwe-approved private security company protecting businesses of all sizes across the private and public sectors, combining proven security technology with experienced guards throughout the country.</p>
      <p class="muted">For over a decade we have provided trained, thoroughly vetted security guards for all business sectors, with high quality at competitive prices.</p>
      <div class="mv">
        <div><h3>Mission</h3><p class="muted">Exceptional security services that exceed expectations, in a culture of trust, integrity and professionalism.</p></div>
        <div><h3>Vision</h3><p class="muted">To lead in innovative security solutions that keep clients and communities safe.</p></div>
      </div>
      <ul class="values"><?php foreach ($values as $v): ?><li><?= e($v) ?></li><?php endforeach; ?></ul>
    </div>
  </div>
</section>

<section class="section section-dark" id="services">
  <div class="container">
    <div class="section-head split">
      <div><span class="eyebrow">Services</span><h2>Our security services</h2></div>
      <p>Complete security solutions tailored to protect your people, property and assets.</p>
    </div>
    <div class="svc-grid">
      <?php foreach ($services as $i => [$icon, $title, $desc, $features]): ?>
        <article class="svc reveal">
          <div class="svc-top"><span class="svc-ico"><?= icon($icon) ?></span><span class="mono">0<?= $i + 1 ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($desc) ?></p>
          <ul class="ticks"><?php foreach ($features as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="why-us">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why ShieldTrac</span>
      <h2>Why businesses choose ShieldTrac</h2>
    </div>
    <div class="why-grid">
      <?php foreach ($why as [$icon, $title, $desc]): ?>
        <div class="why reveal">
          <span class="why-ico"><?= icon($icon) ?></span>
          <div><h3><?= e($title) ?></h3><p class="muted"><?= e($desc) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-light" id="testimonials">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Client voices</span>
      <h2>What our clients say</h2>
    </div>
    <div class="quotes">
      <?php foreach ($testimonials as [$company, $role, $quote]): ?>
        <figure class="quote reveal">
          <blockquote><?= e($quote) ?></blockquote>
          <figcaption><span class="avatar" aria-hidden="true"><?= e(substr($company, 0, 1)) ?></span><span><strong><?= e($company) ?></strong><span class="muted sm"><?= e($role) ?></span></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($latest): ?>
<section class="section" id="blog">
  <div class="container">
    <div class="section-head split">
      <div><span class="eyebrow">Security insights</span><h2>Tips &amp; advisories</h2></div>
      <a class="btn btn-outline" href="<?= e(rtrim(BLOG_PATH, '/')) ?>/">All articles <?= icon('arrow') ?></a>
    </div>
    <div class="cards cards-3">
      <?php foreach ($latest as $p): $href = post_path($p['slug']); ?>
        <article class="card advisory-card">
          <?php if ($p['cover_image']): ?><a href="<?= e($href) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(upload_url($p['cover_image'])) ?>" alt="" loading="lazy"></a><?php endif; ?>
          <div class="advisory-body">
            <span class="advisory-tag">SECURITY INSIGHT</span>
            <h3><a href="<?= e($href) ?>"><?= e($p['title']) ?></a></h3>
            <p class="muted"><?= e(post_summary($p)) ?></p>
            <p class="sm muted advisory-meta"><time datetime="<?= e(date('Y-m-d', strtotime($p['published_at']))) ?>"><?= e(format_post_date($p['published_at'])) ?></time></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/contact_section.php'; ?>

<?php page_footer();
