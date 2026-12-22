<?php
require 'includes/init.php';

if (isset($_GET['reset'])) {
    unset($_SESSION['filters']);
    header('Location: tasks.php');
    exit;
}
if (!empty($_GET)) {
    $_SESSION['filters'] = array_filter($_GET, 'is_string');
}
$filters = $_SESSION['filters'] ?? [];

$tasks = Task::getList($pdo, $filters);
$statuses = Status::getAll($pdo);
$priorities = Priority::getAll($pdo);
$categories = Category::getAll($pdo);
$tags = Tag::getAll($pdo);
$archived = ($filters['view'] ?? '') == 'archived';

function sortLink($column, $label, $filters)
{
    $current = $filters['sort'] ?? 'due';
    $dir = 'asc';
    $arrow = '';
    if ($current == $column) {
        $desc = ($filters['dir'] ?? '') == 'desc';
        $dir = $desc ? 'asc' : 'desc';
        $arrow = $desc ? ' &darr;' : ' &uarr;';
    }
    $url = 'tasks.php?' . http_build_query(array_merge($filters, ['sort' => $column, 'dir' => $dir]));
    return '<a href="' . e($url) . '">' . $label . $arrow . '</a>';
}

function options($items, $selected)
{
    $html = '<option value="">All</option>';
    foreach ($items as $item) {
        $sel = $selected == $item->id ? ' selected' : '';
        $html .= '<option value="' . $item->id . '"' . $sel . '>' . e($item->name) . '</option>';
    }
    return $html;
}

$title = 'Tasks';
require 'includes/header.php';
?>
<div class="page-top">
  <h1><?= $archived ? 'Archived tasks' : 'My tasks' ?></h1>
  <a href="index.html" class="btn">+ New task</a>
</div>

<form method="get" class="filters">
  <div class="field search">
    <label for="q">Search</label>
    <input type="search" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Title or description">
  </div>
  <div class="field">
    <label for="status">Status</label>
    <select id="status" name="status"><?= options($statuses, $filters['status'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="priority">Priority</label>
    <select id="priority" name="priority"><?= options($priorities, $filters['priority'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="category">Category</label>
    <select id="category" name="category"><?= options($categories, $filters['category'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="tag">Tag</label>
    <select id="tag" name="tag"><?= options($tags, $filters['tag'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="due">Due</label>
    <select id="due" name="due">
      <option value="">Any</option>
      <option value="overdue" <?= ($filters['due'] ?? '') == 'overdue' ? 'selected' : '' ?>>Overdue</option>
    </select>
  </div>
  <div class="field">
    <label for="view">Show</label>
    <select id="view" name="view">
      <option value="">Active tasks</option>
      <option value="archived" <?= $archived ? 'selected' : '' ?>>Archived tasks</option>
    </select>
  </div>
  <input type="hidden" name="sort" value="<?= e($filters['sort'] ?? 'due') ?>">
  <input type="hidden" name="dir" value="<?= e($filters['dir'] ?? 'asc') ?>">
  <div class="buttons">
    <button type="submit" class="btn">Filter</button>
    <a href="tasks.php?reset=1" class="btn btn-light">Reset</a>
  </div>
</form>

<p class="count"><?= count($tasks) ?> task(s) found</p>

<?php if (count($tasks) == 0): ?>
  <p class="muted">No tasks found.</p>
<?php else: ?>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th><?= sortLink('title', 'Title', $filters) ?></th>
        <th><?= sortLink('category', 'Category', $filters) ?></th>
        <th><?= sortLink('priority', 'Priority', $filters) ?></th>
        <th>Tags</th>
        <th><?= sortLink('status', 'Status', $filters) ?></th>
        <th><?= sortLink('due', 'Due', $filters) ?></th>
        <th><?= sortLink('done', 'Done', $filters) ?></th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tasks as $t): ?>
        <?php $late = Task::isOverdue($t); ?>
        <tr>
          <td>
            <strong><?= e($t['title']) ?></strong>
            <?php if ($t['description']): ?>
              <br><small class="muted"><?= e($t['description']) ?></small>
            <?php endif; ?>
          </td>
          <td class="nowrap"><span class="dot" style="background: <?= e($t['color']) ?>"></span><?= e($t['category']) ?></td>
          <td><span class="prio prio-<?= strtolower(e($t['priority'])) ?>"><?= e($t['priority']) ?></span></td>
          <td class="tags-cell">
            <?php if ($t['tag_names']): ?>#<?= str_replace(', ', ' #', e($t['tag_names'])) ?><?php endif; ?>
          </td>
          <td>
            <form method="post" action="update_status.php">
              <input type="hidden" name="id" value="<?= $t['id'] ?>">
              <select name="status_id" onchange="this.form.submit()" aria-label="Status">
                <?php foreach ($statuses as $s): ?>
                  <option value="<?= $s->id ?>" <?= $t['status_id'] == $s->id ? 'selected' : '' ?>><?= e($s->name) ?></option>
                <?php endforeach; ?>
              </select>
              <noscript><button type="submit">Set</button></noscript>
            </form>
          </td>
          <td class="nowrap">
            <?= e($t['due_date'] ?? '-') ?>
            <?php if ($late): ?><br><span class="late-text">overdue</span><?php endif; ?>
          </td>
          <td class="nowrap">
            <?= (int) $t['completion_pct'] ?>%
            <span class="mini-bar"><span style="width: <?= (int) $t['completion_pct'] ?>%"></span></span>
          </td>
          <td class="actions">
            <a href="edit_task.php?id=<?= $t['id'] ?>">Edit</a>
            <form method="post" action="archive_task.php">
              <input type="hidden" name="id" value="<?= $t['id'] ?>">
              <input type="hidden" name="archive" value="<?= $archived ? '0' : '1' ?>">
              <button type="submit" class="link"><?= $archived ? 'Restore' : 'Archive' ?></button>
            </form>
            <form method="post" action="delete_task.php" onsubmit="return confirm('Delete this task?')">
              <input type="hidden" name="id" value="<?= $t['id'] ?>">
              <button type="submit" class="link red">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
