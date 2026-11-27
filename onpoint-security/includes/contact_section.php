<?php /** Contact block shared by the home page and the /contact page. Details come from site_profile() (Settings override). */ ?>
<section class="section section-dark contact" id="contact">
  <div class="container grid-2">
    <div>
      <span class="eyebrow">Get in touch</span>
      <h2>Contact ShieldTrac Security</h2>
      <p class="on-dark-p">Contact us for a free security assessment and a customised quote.</p>
      <ul class="contact-list">
        <li><span class="ci"><?= icon('phone') ?></span><div><strong>Phone</strong>
          <?= contact_links('call') ?><br>Landline <?= e(fmt_phone(site_profile()['landline'])) ?></div></li>
        <li><span class="ci wa"><?= icon('chat') ?></span><div><strong>WhatsApp</strong>
          <?= contact_links('whatsapp') ?></div></li>
        <li><span class="ci"><?= icon('mail') ?></span><div><strong>Email</strong>
          <?= contact_email_links() ?></div></li>
        <li><span class="ci"><?= icon('pin') ?></span><div><strong>Head office</strong><?= e(contact_address()) ?></div></li>
      </ul>
    </div>
    <form class="contact-form" data-contact action="/api/contact" method="post" novalidate>
      <h3>Request a quote</h3>
      <div class="field"><label for="c-name">Full name</label><input id="c-name" name="name" type="text" autocomplete="name" required maxlength="120"></div>
      <div class="field-row">
        <div class="field"><label for="c-email">Email</label><input id="c-email" name="email" type="email" autocomplete="email" maxlength="190"></div>
        <div class="field"><label for="c-phone">Phone</label><input id="c-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></div>
      </div>
      <div class="field"><label for="c-message">What do you need protected?</label><textarea id="c-message" name="message" rows="5" required maxlength="5000"></textarea></div>
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <button class="btn btn-primary btn-block" type="submit">Send request</button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
  </div>
</section>
