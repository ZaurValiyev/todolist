<?php
$priorities = Priority::getAll($pdo);
$categories = Category::getAll($pdo);
$statuses = Status::getAll($pdo);
$tags = Tag::getAll($pdo);
?>
<?php if ($task->errors): ?>
  <div class="errors">
    <p>The task was not saved:</p>
    <ul>
      <?php foreach ($task->errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" class="task-form">
  <h1><?= e($heading) ?></h1>

  <div class="field">
    <label for="title">Title *</label>
    <input type="text" id="title" name="title" maxlength="150" required value="<?= e($task->title) ?>">
  </div>

  <div class="field">
    <label for="description">Description <span class="optional">(optional)</span></label>
    <textarea id="description" name="description" rows="3" maxlength="2000"><?= e($task->description) ?></textarea>
  </div>

  <fieldset class="group">
    <legend>Category *</legend>
    <div class="options">
      <?php foreach ($categories as $c): ?>
        <label class="pick">
          <input type="radio" name="category_id" value="<?= $c->id ?>" required <?= $task->categoryId == $c->id ? 'checked' : '' ?>>
          <span><i class="dot" style="background: <?= e($c->color) ?>"></i><?= e($c->name) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <fieldset class="group">
    <legend>Priority *</legend>
    <div class="options">
      <?php foreach ($priorities as $p): ?>
        <label class="pick">
          <input type="radio" name="priority_id" value="<?= $p->id ?>" required <?= $task->priorityId == $p->id ? 'checked' : '' ?>>
          <span><?= e($p->name) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <fieldset class="group">
    <legend>Status</legend>
    <div class="options">
      <?php foreach ($statuses as $s): ?>
        <label class="pick">
          <input type="radio" name="status_id" value="<?= $s->id ?>" <?= $task->statusId == $s->id ? 'checked' : '' ?>>
          <span><?= e($s->name) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <div class="two-cols">
    <div class="field">
      <label for="due_date">Due date</label>
      <input type="date" id="due_date" name="due_date" value="<?= e($task->dueDate) ?>">
    </div>
    <div class="field">
      <label for="completion_pct">Progress <span id="pctOut"><?= (int) $task->completionPct ?>%</span></label>
      <input type="range" id="completion_pct" name="completion_pct" min="0" max="100" step="5" value="<?= (int) $task->completionPct ?>">
    </div>
  </div>

  <fieldset class="group">
    <legend>Tags</legend>
    <div class="options">
      <?php foreach ($tags as $tag): ?>
        <label class="pick">
          <input type="checkbox" name="tags[]" value="<?= $tag->id ?>" <?= in_array($tag->id, $task->tags) ? 'checked' : '' ?>>
          <span><?= e($tag->name) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <div class="form-end">
    <button type="submit" class="btn"><?= e($button) ?></button>
    <a href="tasks.php">Cancel</a>
  </div>
</form>

<script src="js/form.js"></script>
