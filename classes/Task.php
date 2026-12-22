<?php
class Task
{
    public $id = null;
    public $title = '';
    public $description = '';
    public $categoryId = '';
    public $priorityId = '';
    public $statusId = 1;
    public $dueDate = '';
    public $completionPct = 0;
    public $tags = [];
    public $errors = [];

    public function setFromForm($data)
    {
        $this->title = trim(strip_tags((string) ($data['title'] ?? '')));
        $this->description = trim(strip_tags((string) ($data['description'] ?? '')));
        $this->categoryId = $data['category_id'] ?? '';
        $this->priorityId = $data['priority_id'] ?? '';
        $this->statusId = $data['status_id'] ?? '';
        $this->dueDate = trim((string) ($data['due_date'] ?? ''));
        $this->completionPct = trim((string) ($data['completion_pct'] ?? '0'));
        $this->tags = array_map('intval', (array) ($data['tags'] ?? []));
    }

    public function validate($pdo)
    {
        $this->errors = [];

        if ($this->title == '') {
            $this->errors[] = 'Task title is required.';
        } elseif (mb_strlen($this->title) > 150) {
            $this->errors[] = 'Task title must be 150 characters or less.';
        }
        if (mb_strlen($this->description) > 2000) {
            $this->errors[] = 'Description must be 2000 characters or less.';
        }
        if (!Priority::exists($pdo, $this->priorityId)) {
            $this->errors[] = 'Please choose a priority.';
        }
        if (!Category::exists($pdo, $this->categoryId)) {
            $this->errors[] = 'Please choose a category.';
        }
        if (!Status::exists($pdo, $this->statusId)) {
            $this->errors[] = 'Please choose a valid status.';
        }

        if ($this->dueDate != '') {
            $d = DateTime::createFromFormat('Y-m-d', $this->dueDate);
            if (!$d || $d->format('Y-m-d') != $this->dueDate) {
                $this->errors[] = 'Due date is not valid.';
            } elseif ($this->id === null && $this->dueDate < date('Y-m-d')) {
                // only checked for new tasks, an old task can already be late
                $this->errors[] = 'Due date cannot be in the past.';
            }
        }

        if (!ctype_digit($this->completionPct) || $this->completionPct > 100) {
            $this->errors[] = 'Done % must be a number between 0 and 100.';
        }

        foreach ($this->tags as $tagId) {
            if (!Tag::exists($pdo, $tagId)) {
                $this->errors[] = 'One of the tags is not valid.';
                break;
            }
        }

        return count($this->errors) == 0;
    }

    public function save($pdo)
    {
        // a completed task is always 100% done, a pending one 0%
        $status = Status::getName($pdo, $this->statusId);
        $completed = $status == 'Completed';
        if ($completed) {
            $this->completionPct = 100;
        } elseif ($status == 'Pending') {
            $this->completionPct = 0;
        }

        $pdo->beginTransaction();

        if ($this->id === null) {
            $stmt = $pdo->prepare("INSERT INTO tasks (title, description, category_id, priority_id, status_id, due_date, completion_pct, completed_at)
                                   VALUES (:title, :description, :category, :priority, :status, :due, :pct, IF(:done = 1, NOW(), NULL))");
        } else {
            $stmt = $pdo->prepare("UPDATE tasks
                                   SET title = :title, description = :description, category_id = :category,
                                       priority_id = :priority, status_id = :status, due_date = :due,
                                       completion_pct = :pct, updated_at = NOW(),
                                       completed_at = IF(:done = 1, IFNULL(completed_at, NOW()), NULL)
                                   WHERE id = :id");
            $stmt->bindValue(':id', (int) $this->id, PDO::PARAM_INT);
        }

        // bindValue: the value is copied now, with its type
        $stmt->bindValue(':title', $this->title, PDO::PARAM_STR);
        if ($this->description != '') {
            $stmt->bindValue(':description', $this->description, PDO::PARAM_STR);
        } else {
            $stmt->bindValue(':description', null, PDO::PARAM_NULL);
        }
        $stmt->bindValue(':category', (int) $this->categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':priority', (int) $this->priorityId, PDO::PARAM_INT);
        $stmt->bindValue(':status', (int) $this->statusId, PDO::PARAM_INT);
        if ($this->dueDate != '') {
            $stmt->bindValue(':due', $this->dueDate, PDO::PARAM_STR);
        } else {
            $stmt->bindValue(':due', null, PDO::PARAM_NULL);
        }
        $stmt->bindValue(':pct', (int) $this->completionPct, PDO::PARAM_INT);
        $stmt->bindValue(':done', $completed ? 1 : 0, PDO::PARAM_INT);
        $stmt->execute();

        if ($this->id === null) {
            $this->id = $pdo->lastInsertId();
        }

        // save the tags again: delete the old links, insert the checked ones
        $stmt = $pdo->prepare("DELETE FROM task_tags WHERE task_id = :task");
        $stmt->bindValue(':task', (int) $this->id, PDO::PARAM_INT);
        $stmt->execute();

        // bindParam: $tagId is read at each execute(), so one statement works for every tag
        $stmt = $pdo->prepare("INSERT INTO task_tags (task_id, tag_id) VALUES (:task, :tag)");
        $stmt->bindValue(':task', (int) $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':tag', $tagId, PDO::PARAM_INT);
        foreach (array_unique($this->tags) as $tagId) {
            $stmt->execute();
        }

        $pdo->commit();
    }

    public static function find($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        $task = new Task();
        $task->id = $row['id'];
        $task->title = $row['title'];
        $task->description = $row['description'] ?? '';
        $task->categoryId = $row['category_id'];
        $task->priorityId = $row['priority_id'];
        $task->statusId = $row['status_id'];
        $task->dueDate = $row['due_date'] ?? '';
        $task->completionPct = (string) $row['completion_pct'];
        $task->tags = Tag::idsForTask($pdo, $task->id);
        return $task;
    }

    public static function delete($pdo, $id)
    {
        // rows in task_tags are deleted too (ON DELETE CASCADE)
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function setArchived($pdo, $id, $archived)
    {
        $stmt = $pdo->prepare("UPDATE tasks SET is_archived = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$archived ? 1 : 0, $id]);
    }

    public static function updateStatus($pdo, $id, $statusId)
    {
        if (!Status::exists($pdo, $statusId)) {
            return false;
        }
        $status = Status::getName($pdo, $statusId);
        $done = $status == 'Completed' ? 1 : 0;
        $pending = $status == 'Pending' ? 1 : 0;

        $stmt = $pdo->prepare("UPDATE tasks
                               SET status_id = ?,
                                   completion_pct = IF(? = 1, 100, IF(? = 1, 0, completion_pct)),
                                   completed_at = IF(? = 1, IFNULL(completed_at, NOW()), NULL),
                                   updated_at = NOW()
                               WHERE id = ?");
        $stmt->execute([$statusId, $done, $pending, $done, $id]);
        return true;
    }

    // list of tasks for tasks.php, with filters, search and sorting
    public static function getList($pdo, $filters)
    {
        $where = ['t.is_archived = ?'];
        $params = [($filters['view'] ?? '') == 'archived' ? 1 : 0];

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search != '') {
            $where[] = '(t.title LIKE ? OR t.description LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if (!empty($filters['status'])) {
            $where[] = 't.status_id = ?';
            $params[] = (int) $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 't.priority_id = ?';
            $params[] = (int) $filters['priority'];
        }
        if (!empty($filters['category'])) {
            $where[] = 't.category_id = ?';
            $params[] = (int) $filters['category'];
        }
        if (!empty($filters['tag'])) {
            $where[] = 't.id IN (SELECT task_id FROM task_tags WHERE tag_id = ?)';
            $params[] = (int) $filters['tag'];
        }
        if (($filters['due'] ?? '') == 'overdue') {
            $where[] = "t.due_date < CURDATE() AND s.name NOT IN ('Completed', 'Cancelled')";
        }

        // column names can't be placeholders, so only these values are allowed
        $columns = [
            'title' => 't.title',
            'category' => 'c.name',
            'priority' => 'p.level',
            'status' => 't.status_id',
            'due' => 't.due_date',
            'done' => 't.completion_pct',
        ];
        $sort = $columns[$filters['sort'] ?? ''] ?? 't.due_date';
        $dir = ($filters['dir'] ?? '') == 'desc' ? 'DESC' : 'ASC';

        $sql = "SELECT t.*, c.name AS category, c.color, p.name AS priority, s.name AS status,
                       (SELECT GROUP_CONCAT(g.name SEPARATOR ', ')
                        FROM task_tags tt JOIN tags g ON g.id = tt.tag_id
                        WHERE tt.task_id = t.id) AS tag_names
                FROM tasks t
                JOIN categories c ON c.id = t.category_id
                JOIN priorities p ON p.id = t.priority_id
                JOIN statuses s ON s.id = t.status_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY $sort IS NULL, $sort $dir, t.id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countByStatus($pdo)
    {
        $sql = "SELECT s.id, s.name, COUNT(t.id) AS total
                FROM statuses s
                LEFT JOIN tasks t ON t.status_id = s.id AND t.is_archived = 0
                GROUP BY s.id, s.name
                ORDER BY s.id";
        return $pdo->query($sql)->fetchAll();
    }

    public static function isOverdue($row)
    {
        return $row['due_date'] != null
            && $row['due_date'] < date('Y-m-d')
            && $row['status'] != 'Completed'
            && $row['status'] != 'Cancelled';
    }
}
