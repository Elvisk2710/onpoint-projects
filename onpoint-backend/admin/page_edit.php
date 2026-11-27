<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/layout.php';

require_admin();
$pdo = db();
content_boot();

$id = (int) ($_GET['id'] ?? 0);
$page = ['id' => 0, 'slug' => '', 'title' => '', 'body_html' => '', 'meta_description' => '', 'is_published' => 1, 'show_in_footer' => 1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM pages WHERE id = ?');
    $stmt->execute([$id]);
    $page = $stmt->fetch();
    if (!$page) {
        flash('error', 'That page no longer exists.');
        redirect('pages.php');
    }
}

$errors = [];
if (is_post() && request_too_large()) {
    flash('error', oversize_message());
    redirect('page_edit.php' . ($id ? '?id=' . $id : ''));
}
if (is_post()) {
    csrf_verify();
    $page['title'] = input('title');
    $page['body_html'] = sanitize_html((string) ($_POST['body_html'] ?? ''));
    $page['meta_description'] = input('meta_description');
    $page['is_published'] = isset($_POST['is_published']) ? 1 : 0;
    $page['show_in_footer'] = isset($_POST['show_in_footer']) ? 1 : 0;
    $slug = slugify(input('slug') !== '' ? input('slug') : $page['title']);

    if ($page['title'] === '') {
        $errors[] = 'Give the page a title.';
    }
    if ($slug === '') {
        $errors[] = 'Give the page an address.';
    } elseif (in_array($slug, RESERVED_PAGE_SLUGS, true) || (function_exists('site_reserved_page_slugs') && in_array($slug, site_reserved_page_slugs(), true))) {
        $errors[] = '“' . $slug . '” is used by another part of the website. Choose a different address.';
    } else {
        $dup = $pdo->prepare('SELECT 1 FROM pages WHERE slug = ? AND id <> ?');
        $dup->execute([$slug, (int) $page['id']]);
        if ($dup->fetch()) {
            $errors[] = 'Another page already uses that address.';
        }
    }
    if (mb_strlen($page['meta_description']) > 320) {
        $errors[] = 'The search description is too long (320 characters max).';
    }
    if ($page['is_published'] && trim(strip_tags($page['body_html'])) === '') {
        $errors[] = 'A visible page needs some content.';
    }
    if (!$errors) {
        $page['slug'] = $slug;
        $vals = [$page['slug'], $page['title'], $page['body_html'], $page['meta_description'] ?: null, $page['is_published'], $page['show_in_footer']];
        if ($page['id']) {
            $pdo->prepare('UPDATE pages SET slug=?, title=?, body_html=?, meta_description=?, is_published=?, show_in_footer=? WHERE id=?')->execute([...$vals, $page['id']]);
        } else {
            $next = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM pages')->fetchColumn();
            $pdo->prepare('INSERT INTO pages (slug, title, body_html, meta_description, is_published, show_in_footer, sort_order) VALUES (?,?,?,?,?,?,?)')->execute([...$vals, $next]);
            $page['id'] = (int) $pdo->lastInsertId();
        }
        flash('success', 'Page saved.');
        redirect('page_edit.php?id=' . $page['id']);
    }
}

$isNew = !$page['id'];
$tinymce = '<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js" referrerpolicy="origin"></script>';
admin_header($isNew ? 'New page' : 'Edit page', 'pages', ['actions' => '<a class="btn btn-ghost" href="pages.php">Back to pages</a>']);
?>
<?php foreach ($errors as $err): ?><div class="alert alert-error" role="alert"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" data-dirty-guard>
  <?= csrf_field() ?>
  <div class="form-grid">
    <div class="stack">
      <section class="card card-body">
        <div class="field"><label for="title" class="sr-only">Title</label>
          <input type="text" id="title" name="title" class="title-input" value="<?= e($page['title']) ?>" placeholder="Page title" required maxlength="255"></div>
        <div class="field"><label for="body_html">Content</label>
          <div><button type="button" class="btn btn-ghost btn-sm" data-add-image>📷 Add image</button></div>
          <textarea id="body_html" name="body_html" rows="20"><?= e($page['body_html']) ?></textarea></div>
      </section>
    </div>
    <aside class="stack">
      <section class="card card-body">
        <h2 style="margin-bottom:14px">Page settings</h2>
        <label class="check"><input type="checkbox" name="is_published" value="1" <?= $page['is_published'] ? 'checked' : '' ?>> Show on website</label>
        <label class="check"><input type="checkbox" name="show_in_footer" value="1" <?= $page['show_in_footer'] ? 'checked' : '' ?>> Link from the footer</label>
        <div class="field" style="margin-top:14px"><label for="slug">Address</label>
          <input type="text" id="slug" name="slug" value="<?= e($page['slug']) ?>" maxlength="190" placeholder="e.g. terms">
          <span class="hint"><?= e(SITE_URL) ?>/<strong><?= e($page['slug'] ?: 'your-page') ?></strong></span></div>
        <div class="field"><label for="meta_description">Search description <span class="hint">(optional)</span></label>
          <textarea id="meta_description" name="meta_description" rows="3" maxlength="320"><?= e($page['meta_description']) ?></textarea></div>
        <button class="btn btn-brand" type="submit">Save page</button>
      </section>
    </aside>
  </div>
</form>
<?php
$csrf = json_encode(csrf_token());
admin_footer([$tinymce, <<<HTML
<script>
tinymce.init({
  selector: '#body_html', license_key: 'gpl', height: 520, menubar: false, toolbar_mode: 'wrap', branding: false, promotion: false,
  plugins: 'lists link image table code autoresize media wordcount',
  toolbar: 'blocks | bold italic underline | bullist numlist blockquote | image link table | removeformat code',
  block_formats: 'Paragraph=p; Heading=h2; Subheading=h3; Small heading=h4',
  content_style: 'body{font-family:Manrope,Arial,sans-serif;font-size:16px;line-height:1.7;max-width:760px;margin:16px auto;color:#1a2330} img{max-width:100%;height:auto}',
  link_default_target: '_blank', convert_urls: false, automatic_uploads: true, paste_data_images: true, images_file_types: 'jpg,jpeg,png,webp,gif',
  images_upload_handler: function (blobInfo) { var b = blobInfo.blob(); return OPImage.upload(new File([b], blobInfo.filename(), { type: b.type }), $csrf); },
  setup: function (ed) { ed.on('change input', function () { ed.save(); }); }
});
</script>
HTML]);
