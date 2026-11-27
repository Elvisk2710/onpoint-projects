<?php /** Contact block shared by the home page and the /contact page. Details come from site_profile() (Settings override). */ ?>
<section class="section" id="contact">
  <div class="container">
    <div class="contact-wrap">
      <div class="contact-info">
        <span class="eyebrow">Get in touch</span>
        <h2>Let's make your space shine.</h2>
        <p>Free consultation and quote for homes, offices, restaurants and industrial sites.</p>
        <ul class="contact-list">
          <li><span class="ci"><?= icon('phone') ?></span><div><strong>Call us</strong>
            <?= contact_links('call') ?><br>Landline <?= e(fmt_phone(site_profile()['landline'])) ?></div></li>
          <li><span class="ci"><?= icon('chat') ?></span><div><strong>WhatsApp</strong>
            <?= contact_links('whatsapp') ?></div></li>
          <li><span class="ci"><?= icon('mail') ?></span><div><strong>Email</strong>
            <?= contact_email_links() ?></div></li>
          <li><span class="ci"><?= icon('pin') ?></span><div><strong>Visit us</strong><?= e(contact_address()) ?></div></li>
        </ul>
      </div>
      <form class="contact-form" data-contact action="/api/contact" method="post" novalidate>
        <h3>Send us a message</h3>
        <div class="field"><label for="c-name">Your name</label><input id="c-name" name="name" type="text" autocomplete="name" required maxlength="120"></div>
        <div class="field-row">
          <div class="field"><label for="c-email">Email</label><input id="c-email" name="email" type="email" autocomplete="email" maxlength="190"></div>
          <div class="field"><label for="c-phone">Phone</label><input id="c-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></div>
        </div>
        <div class="field"><label for="c-message">How can we help?</label><textarea id="c-message" name="message" rows="4" required maxlength="5000"></textarea></div>
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <button class="btn btn-primary btn-block" type="submit">Send message</button>
        <p class="form-status" role="status" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>
