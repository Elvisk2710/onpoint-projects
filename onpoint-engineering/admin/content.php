<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/layout.php';

require_admin();
$pdo = db();
content_boot();
$kinds = content_kinds();
if (!$kinds) {
    redirect('index.php');
}
$kind = (string) ($_GET['kind'] ?? $_POST['kind'] ?? '');
if (!isset($kinds[$kind])) {
    $kind = array_key_first($kinds);
}
$def = $kinds[$kind];
$labels = ['icon' => 'Icon', 'title' => 'Title', 'subtitle' => 'Subtitle', 'meta' => 'Extra line', 'body' => 'Text', 'tags' => 'Bullet points (one per line)'];
$labels = array_merge($labels, $def['labels'] ?? []);
$self = 'content.php?kind=' . urlencode($kind);

if (is_post()) {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'save') {
        $v = [];
        foreach (['icon' => 40, 'title' => 255, 'subtitle' => 255, 'meta' => 255, 'body' => 4000, 'tags' => 2000] as $c => $max) {
            $v[$c] = in_array($c, $def['cols'], true) ? mb_substr($c === 'body' || $c === 'tags' ? trim((string) ($_POST[$c] ?? '')) : input($c), 0, $max) : null;
        }
        if ($v['tags'] !== null) {
            $v['tags'] = implode("\n", array_filter(array_map('trim', preg_split('/\R/', $v['tags']) ?: [])));
        }
        $main = in_array('title', $def['cols'], true) ? $v['title'] : $v['body'];
        if (trim((string) $main) === '') {
            flash('error', 'Please fill in the ' . strtolower($labels[in_array('title', $def['cols'], true) ? 'title' : 'body']) . '.');
        } elseif ($id) {
            $pdo->prepare('UPDATE content_items SET icon=?, title=?, subtitle=?, meta=?, body=?, tags=?, is_active=? WHERE id=? AND kind=?')
                ->execute([$v['icon'], (string) $v['title'], $v['subtitle'], $v['meta'], $v['body'], $v['tags'], isset($_POST['is_active']) ? 1 : 0, $id, $kind]);
            flash('success', 'Saved.');
        } else {
            $next = (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 10 FROM content_items WHERE kind = " . $pdo->quote($kind))->fetchColumn();
            $pdo->prepare('INSERT INTO content_items (kind, icon, title, subtitle, meta, body, tags, sort_order, is_active) VALUES (?,?,?,?,?,?,?,?,1)')
                ->execute([$kind, $v['icon'], (string) $v['title'], $v['subtitle'], $v['meta'], $v['body'], $v['tags'], $next]);
            flash('success', 'Added. It is live on the website now.');
        }
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM content_items WHERE id = ? AND kind = ?')->execute([$id, $kind]);
        flash('success', 'Deleted.');
    } elseif ($action === 'toggle' && $id) {
        $pdo->prepare('UPDATE content_items SET is_active = 1 - is_active WHERE id = ? AND kind = ?')->execute([$id, $kind]);
        flash('success', 'Updated.');
    } elseif (in_array($action, ['up', 'down'], true) && $id) {
        $rows = $pdo->prepare('SELECT id FROM content_items WHERE kind = ? ORDER BY sort_order, id');
        $rows->execute([$kind]);
        $ids = array_map('intval', array_column($rows->fetchAll(), 'id'));
        $pos = array_search($id, $ids, true);
        $swap = $action === 'up' ? $pos - 1 : $pos + 1;
        if ($pos !== false && isset($ids[$swap])) {
            [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
            $upd = $pdo->prepare('UPDATE content_items SET sort_order = ? WHERE id = ?');
            foreach ($ids as $i => $rid) {
                $upd->execute([($i + 1) * 10, $rid]);
            }
        }
    }
    redirect($self);
}

$stmt = $pdo->prepare('SELECT * FROM content_items WHERE kind = ? ORDER BY sort_order, id');
$stmt->execute([$kind]);
$items = $stmt->fetchAll();
$editId = (int) ($_GET['edit'] ?? 0);
$edit = null;
foreach ($items as $it) {
    if ((int) $it['id'] === $editId) {
        $edit = $it;
    }
}
$isNew = !$edit;
$edit ??= ['id' => 0, 'icon' => '', 'title' => '', 'subtitle' => '', 'meta' => '', 'body' => '', 'tags' => '', 'is_active' => 1];

admin_header('Website content', 'content');
?>
<div class="toolbar">
  <nav class="tabs" aria-label="Content type">
    <?php foreach ($kinds as $k => $d): ?><a href="content.php?kind=<?= e($k) ?>" class="<?= $k === $kind ? 'active' : '' ?>"><?= e($d['label']) ?></a><?php endforeach; ?>
  </nav>
</div>
<p class="sub" style="margin:0 0 16px"><?= e($def['hint'] ?? '') ?> Changes appear on the website straight away.</p>

<div class="form-grid">
  <section class="card">
    <?php if (!$items): ?>
      <div class="empty"><strong>Nothing here yet</strong>Use the form to add the first <?= e(strtolower($def['single'])) ?>.</div>
    <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th><?= e($def['label']) ?></th><th class="hide-sm">Website</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $it):
            $main = in_array('title', $def['cols'], true) ? $it['title'] : $it['body']; ?>
          <tr>
            <td>
              <a class="title-link" href="<?= e($self) ?>&amp;edit=<?= (int) $it['id'] ?>"><?= e(mb_strimwidth((string) $main, 0, 80, '…')) ?></a>
              <?php $sub = implode(' · ', array_filter([$it['subtitle'], $it['meta'], in_array('title', $def['cols'], true) ? mb_strimwidth((string) $it['body'], 0, 70, '…') : ''])); ?>
              <?php if ($sub): ?><div class="sub"><?= e($sub) ?></div><?php endif; ?>
            </td>
            <td class="hide-sm"><?= $it['is_active'] ? '<span class="badge badge-published">Visible</span>' : '<span class="badge">Hidden</span>' ?></td>
            <td class="actions">
              <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="kind" value="<?= e($kind) ?>"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                <button class="btn btn-ghost btn-sm" name="action" value="up" title="Move up" aria-label="Move up">↑</button>
                <button class="btn btn-ghost btn-sm" name="action" value="down" title="Move down" aria-label="Move down">↓</button>
                <button class="btn btn-ghost btn-sm hide-sm" name="action" value="toggle"><?= $it['is_active'] ? 'Hide' : 'Show' ?></button>
              </form>
              <a class="btn btn-ghost btn-sm" href="<?= e($self) ?>&amp;edit=<?= (int) $it['id'] ?>">Edit</a>
              <form method="post" class="inline" data-confirm="Delete this <?= e(strtolower($def['single'])) ?>? This cannot be undone.">
                <?= csrf_field() ?><input type="hidden" name="kind" value="<?= e($kind) ?>"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                <button class="btn btn-ghost btn-danger btn-sm" name="action" value="delete">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </section>

  <aside class="stack">
    <form method="post" class="card card-body" id="content-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="kind" value="<?= e($kind) ?>"><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
      <h2 style="margin-bottom:14px"><?= $isNew ? 'Add ' . e(strtolower($def['single'])) : 'Edit ' . e(strtolower($def['single'])) ?></h2>
      <?php foreach ($def['cols'] as $c): ?>
        <div class="field">
          <label for="f-<?= e($c) ?>"><?= e($labels[$c]) ?></label>
          <?php if ($c === 'body' || $c === 'tags'): ?>
            <textarea id="f-<?= e($c) ?>" name="<?= e($c) ?>" rows="<?= $c === 'body' ? 5 : 4 ?>" maxlength="<?= $c === 'body' ? 4000 : 2000 ?>"><?= e($edit[$c]) ?></textarea>
          <?php else: ?>
            <input type="text" id="f-<?= e($c) ?>" name="<?= e($c) ?>" value="<?= e($edit[$c]) ?>" maxlength="<?= $c === 'icon' ? 40 : 255 ?>" <?= $c === 'title' ? 'required' : '' ?>>
            <?php if ($c === 'icon' && !empty($def['icons'])): ?><span class="hint">Available: <?= e($def['icons']) ?></span><?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (!$isNew): ?><label class="check"><input type="checkbox" name="is_active" value="1" <?= $edit['is_active'] ? 'checked' : '' ?>> Show on website</label><?php endif; ?>
      <div style="display:flex;gap:8px;margin-top:14px">
        <button class="btn btn-brand" type="submit"><?= $isNew ? 'Add' : 'Save changes' ?></button>
        <?php if (!$isNew): ?><a class="btn btn-ghost" href="<?= e($self) ?>">Cancel</a><?php endif; ?>
      </div>
    </form>
  </aside>
</div>
<?php admin_footer();
