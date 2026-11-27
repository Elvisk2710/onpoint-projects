<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/layout.php';

require_admin();
$pdo = db();
content_boot();

if (is_post()) {
    csrf_verify();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM pages WHERE id = ?');
    $stmt->execute([$id]);
    $page = $stmt->fetch();
    if (!$page) {
        flash('error', 'That page no longer exists.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM pages WHERE id = ?')->execute([$id]);
        flash('success', '“' . $page['title'] . '” was deleted.');
    } elseif ($action === 'toggle_publish') {
        $pdo->prepare('UPDATE pages SET is_published = 1 - is_published WHERE id = ?')->execute([$id]);
        flash('success', '“' . $page['title'] . '” is now ' . ($page['is_published'] ? 'hidden from' : 'shown on') . ' the website.');
    }
    redirect('pages.php');
}

$pages = $pdo->query('SELECT * FROM pages ORDER BY sort_order, id')->fetchAll();
admin_header('Pages', 'pages', ['actions' => '<a class="btn btn-brand" href="page_edit.php">+ New page</a>']);
?>
<p class="sub" style="margin:0 0 16px">Standalone pages such as About and Privacy. Pages marked “in footer” are linked from the bottom of every page.</p>
<section class="card">
  <?php if (!$pages): ?>
    <div class="empty"><strong>No pages yet</strong><a class="btn btn-brand" href="page_edit.php">Add a page</a></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Page</th><th class="hide-sm">Address</th><th>Website</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($pages as $p): ?>
        <tr>
          <td><a class="title-link" href="page_edit.php?id=<?= (int) $p['id'] ?>"><?= e($p['title']) ?></a><?= $p['show_in_footer'] ? ' <span class="badge">In footer</span>' : '' ?></td>
          <td class="hide-sm"><a href="<?= e(SITE_URL . '/' . $p['slug']) ?>" target="_blank" rel="noopener">/<?= e($p['slug']) ?></a></td>
          <td><?= $p['is_published'] ? '<span class="badge badge-published">Visible</span>' : '<span class="badge">Hidden</span>' ?></td>
          <td class="actions">
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button class="btn btn-ghost btn-sm" name="action" value="toggle_publish"><?= $p['is_published'] ? 'Hide' : 'Show' ?></button></form>
            <a class="btn btn-ghost btn-sm" href="page_edit.php?id=<?= (int) $p['id'] ?>">Edit</a>
            <?= delete_button('pages.php', (int) $p['id'], 'page') ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</section>
<?php admin_footer();
