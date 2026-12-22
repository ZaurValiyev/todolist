<?php
require 'includes/init.php';

$filters = array_filter($_GET, 'is_string');
$stats = new Stats($pdo, $filters);
$summary = $stats->summary();
$monthly = $stats->monthly();

$categories = Category::getAll($pdo);
$priorities = Priority::getAll($pdo);
$statuses = Status::getAll($pdo);

$categoryColors = [];
foreach ($categories as $c) {
    $categoryColors[] = $c->color;
}

$chartData = [
    'status' => $stats->byStatus(),
    'priority' => $stats->byPriority(),
    'category' => $stats->byCategory(),
    'categoryColors' => $categoryColors,
    'months' => array_keys($monthly),
    'created' => array_column($monthly, 'created'),
    'completed' => array_column($monthly, 'completed'),
];

function options($items, $selected)
{
    $html = '<option value="">All</option>';
    foreach ($items as $item) {
        $sel = $selected == $item->id ? ' selected' : '';
        $html .= '<option value="' . $item->id . '"' . $sel . '>' . e($item->name) . '</option>';
    }
    return $html;
}

$title = 'Statistics';
require 'includes/header.php';
?>
<h1>Statistics</h1>

<form method="get" class="filters">
  <div class="field">
    <label for="from">Created from</label>
    <input type="date" id="from" name="from" value="<?= e($filters['from'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="to">Created to</label>
    <input type="date" id="to" name="to" value="<?= e($filters['to'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="category">Category</label>
    <select id="category" name="category"><?= options($categories, $filters['category'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="priority">Priority</label>
    <select id="priority" name="priority"><?= options($priorities, $filters['priority'] ?? '') ?></select>
  </div>
  <div class="field">
    <label for="status">Status</label>
    <select id="status" name="status"><?= options($statuses, $filters['status'] ?? '') ?></select>
  </div>
  <div class="buttons">
    <button type="submit" class="btn">Filter</button>
    <a href="stats.php" class="btn btn-light">Reset</a>
  </div>
</form>

<div class="cards">
  <div class="card"><span class="number"><?= $summary['total'] ?></span><span>Tasks</span></div>
  <div class="card"><span class="number"><?= $summary['completed'] ?></span><span>Completed</span></div>
  <div class="card"><span class="number"><?= $summary['rate'] ?>%</span><span>Completion rate</span></div>
  <div class="card"><span class="number"><?= $summary['progress'] ?>%</span><span>Average progress</span></div>
  <div class="card"><span class="number"><?= $summary['overdue'] ?></span><span>Overdue</span></div>
</div>
<p class="note-line">Archived tasks are counted too. Cancelled tasks are not counted in the completion rate.</p>

<div class="charts">
  <div class="chart-box">
    <h2>Tasks by status</h2>
    <div class="chart"><canvas id="statusChart"></canvas></div>
  </div>
  <div class="chart-box">
    <h2>Tasks by priority</h2>
    <div class="chart"><canvas id="priorityChart"></canvas></div>
  </div>
  <div class="chart-box">
    <h2>Tasks by category</h2>
    <div class="chart"><canvas id="categoryChart"></canvas></div>
  </div>
  <div class="chart-box">
    <h2>Monthly productivity</h2>
    <div class="chart"><canvas id="monthlyChart"></canvas></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
  const chartData = <?= json_encode($chartData) ?>;
</script>
<script src="js/stats.js"></script>

<?php require 'includes/footer.php'; ?>
