<?php
require 'includes/init.php';

$counts = Task::countByStatus($pdo);
$stats = new Stats($pdo, []);
$summary = $stats->summary();
$overdue = Task::getList($pdo, ['due' => 'overdue']);

$active = 0;
foreach ($counts as $row) {
    $active += $row['total'];
}

$title = 'Overview';
require 'includes/header.php';
?>
<h1>Overview</h1>

<div class="panel">
  <div class="big-numbers">
    <div><b><?= $active ?></b><span class="muted">active tasks</span></div>
    <div><b><?= $summary['completed'] ?></b><span class="muted">completed</span></div>
    <div><b><?= $summary['rate'] ?>%</b><span class="muted">completion rate</span></div>
    <div><b><?= count($overdue) ?></b><span class="muted">overdue</span></div>
  </div>

  <h2>Tasks per status</h2>
  <?php if ($active > 0): ?>
    <div class="status-strip">
      <?php foreach ($counts as $row): ?>
        <?php if ($row['total'] > 0): ?>
          <a href="tasks.php?status=<?= $row['id'] ?>" class="s-<?= $row['id'] ?>"
             style="flex: <?= $row['total'] ?>" title="<?= e($row['name']) ?>"><?= $row['total'] ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <ul class="legend">
    <?php foreach ($counts as $row): ?>
      <li>
        <span class="dot s-<?= $row['id'] ?>"></span>
        <a href="tasks.php?status=<?= $row['id'] ?>"><?= e($row['name']) ?></a>: <b><?= $row['total'] ?></b>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<div class="panel">
  <h2>Overdue tasks</h2>
  <?php if (count($overdue) == 0): ?>
    <p class="muted">Nothing is overdue.</p>
  <?php else: ?>
    <ul class="late-list">
      <?php foreach ($overdue as $t): ?>
        <?php $days = (int) ((strtotime(date('Y-m-d')) - strtotime($t['due_date'])) / 86400); ?>
        <li>
          <span>
            <a href="edit_task.php?id=<?= $t['id'] ?>"><?= e($t['title']) ?></a>
            <span class="muted">&middot; <?= e($t['category']) ?> &middot; <?= e($t['priority']) ?></span>
          </span>
          <span class="nowrap"><?= $days ?> day<?= $days == 1 ? '' : 's' ?> late</span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
