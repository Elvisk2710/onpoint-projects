<?php
require __DIR__ . '/includes/layout.php';

$cleaningServices = content_rows('service');
$hygienicServices = content_rows('hygiene');
$pestControl = content_rows('pest');
$whyChooseUs = content_rows('why');
$testimonials = content_rows('testimonial');
$stats = content_rows('stat');

$latest = latest_posts(3);

page_head([
    'title' => 'OnPoint Hygiene And Fumigation Zimbabwe | Professional Cleaning & Fumigation Services',
    'description' => site_profile()['home_description'],
    'path' => '/',
    'nodes' => seo_home_nodes(),
]);
page_header();
?>
<section class="hero">
  <div class="container hero-inner">
    <div class="hero-copy reveal">
      <span class="pill"><?= icon('sparkle') ?> Cleaning · Fumigation · Pest control · Harare</span>
      <h1>Spotless spaces.<br><em>Pest-free</em> peace of mind.</h1>
      <p class="lead">OnPoint Hygiene &amp; Fumigation provides cleaning, fumigation and pest-control services for offices, restaurants, factories and homes in Harare and across Zimbabwe.</p>
      <div class="actions">
        <a class="btn btn-primary" href="#contact">Book an appointment <?= icon('arrow') ?></a>
        <a class="btn btn-outline" href="#services">See our services</a>
      </div>
      <ul class="trust">
        <li><?= icon('check') ?> Cleaning &amp; hygiene services</li>
        <li><?= icon('flask') ?> Fumigation &amp; pest control</li>
        <li><?= icon('phone') ?> 24/7 emergency line</li>
      </ul>
    </div>
    <div class="collage reveal" aria-hidden="true">
      <img class="c-main" src="/assets/images/cleaning_lady.png" alt="" width="460" height="520" fetchpriority="high">
      <img class="c-side" src="/assets/images/fumigation.png" alt="" width="240" height="240" loading="lazy">
      <div class="c-chip"><strong>Fumigation</strong><span>&amp; pest control<br>services</span></div>
    </div>
  </div>
</section>

<?php if ($stats): ?>
<section class="stats" aria-label="Key figures">
  <div class="container">
    <dl class="stats-grid">
      <?php foreach ($stats as [$n, $t]): ?><div><dd><?= e($n) ?></dd><dt><?= e($t) ?></dt></div><?php endforeach; ?>
    </dl>
  </div>
</section>
<?php endif; ?>

<section class="section about" id="about">
  <div class="container about-inner reveal">
    <span class="eyebrow">About us</span>
    <p class="about-statement">We provide <em>cleaning, fumigation and pest-control services</em> for homes, offices, restaurants and industrial sites in Zimbabwe, so the places you work, eat and live stay clean and hygienic.</p>
  </div>
</section>

<section class="section bg-soft" id="services">
  <div class="container">
    <div class="section-head split">
      <div><span class="eyebrow">Cleaning services</span><h2>From daily upkeep to the deep, difficult jobs.</h2></div>
      <p class="muted">Cleaning services for homes, offices and industry.</p>
    </div>
    <div class="svc-grid">
      <?php foreach ($cleaningServices as $i => [$icon, $title, $desc, $features]): ?>
        <article class="svc reveal<?= $i < 2 ? ' svc-wide' : '' ?>">
          <span class="svc-ico"><?= icon($icon) ?></span>
          <h3><?= e($title) ?></h3>
          <p class="muted"><?= e($desc) ?></p>
          <ul class="chips"><?php foreach ($features as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="hygiene">
  <div class="container hygiene-grid">
    <div class="hygiene-media reveal">
      <img src="/assets/images/office_cleaning.png" alt="Onpoint team cleaning an office" width="520" height="520" loading="lazy">
    </div>
    <div class="reveal">
      <span class="eyebrow">Hygienic solutions</span>
      <h2>Restrooms and workplaces your people feel good about.</h2>
      <p class="muted">Restroom sanitation, dispenser installation and servicing, and a supply of hygiene consumables.</p>
      <ul class="hy-list">
        <?php foreach ($hygienicServices as [$icon, $title, $desc]): ?>
          <li><span class="hy-ico"><?= icon($icon) ?></span><div><h3><?= e($title) ?></h3><p class="muted"><?= e($desc) ?></p></div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="section pest" id="pest-control">
  <div class="container">
    <div class="section-head split">
      <div><span class="eyebrow">Pest control &amp; fumigation</span><h2>Fumigation and pest control for homes, offices and industry.</h2></div>
      <p>Fumigation and treatment for cockroaches, flying insects, ants, bees and wasps, termites and rodents. Call us for a quote.</p>
    </div>
    <div class="pest-grid">
      <?php foreach ($pestControl as [$title, $desc]): ?>
        <article class="pest-card reveal"><h3><?= e($title) ?></h3><p><?= e($desc) ?></p></article>
      <?php endforeach; ?>
    </div>

    <div class="pest-bottom">
      <ul class="why-list">
        <?php foreach ($whyChooseUs as [$icon, $title, $desc]): ?>
          <li class="reveal"><span class="why-icon"><?= icon($icon) ?></span><div><h4><?= e($title) ?></h4><p><?= e($desc) ?></p></div></li>
        <?php endforeach; ?>
      </ul>
      <div class="emergency reveal">
        <span class="em-label"><i class="live-dot" aria-hidden="true"></i> 24/7 emergency pest control</span>
        <p class="em-title">Dial us and consider it done.</p>
        <?php foreach (site_profile()['call'] as $n): ?><a class="em-num" href="tel:<?= e($n) ?>"><?= e(fmt_phone($n)) ?></a>
        <?php endforeach; ?>
        <a class="btn btn-white btn-block" href="tel:<?= e(site_profile()['call'][0]) ?>"><?= icon('phone') ?> Call now</a>
      </div>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section" id="testimonials">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Trusted by industry leaders</span>
      <h2>Kind words from our clients</h2>
    </div>
    <div class="quotes">
      <?php foreach ($testimonials as [$name, $company, $role, $quote]): ?>
        <figure class="quote reveal">
          <blockquote><?= e($quote) ?></blockquote>
          <figcaption>
            <span class="avatar" aria-hidden="true"><?= e(mb_substr($company, 0, 1)) ?></span>
            <span><strong><?= e($name) ?></strong><span class="muted sm"><?= e($role) ?>, <?= e($company) ?></span></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($latest): ?>
<section class="section bg-soft" id="blog">
  <div class="container">
    <div class="section-head split">
      <div><span class="eyebrow">Hygiene tips</span><h2>Advice from our team</h2></div>
      <a class="btn btn-outline" href="<?= e(rtrim(BLOG_PATH, '/')) ?>/">All articles <?= icon('arrow') ?></a>
    </div>
    <div class="cards cards-3">
      <?php foreach ($latest as $p): ?>
        <article class="card post-card">
          <?php if ($p['cover_image']): ?>
            <a href="<?= e(post_path($p['slug'])) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(upload_url($p['cover_image'])) ?>" alt="" loading="lazy"></a>
          <?php endif; ?>
          <div class="post-card-body">
            <time class="muted sm" datetime="<?= e(date('Y-m-d', strtotime($p['published_at']))) ?>"><?= e(format_post_date($p['published_at'])) ?></time>
            <h3><a href="<?= e(post_path($p['slug'])) ?>"><?= e($p['title']) ?></a></h3>
            <p class="muted"><?= e(post_summary($p)) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/contact_section.php'; ?>

<?php page_footer();
