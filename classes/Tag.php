<?php
class Tag
{
    public $id;
    public $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getAll($pdo)
    {
        $list = [];
        $rows = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
        foreach ($rows as $row) {
            $list[] = new Tag($row['id'], $row['name']);
        }
        return $list;
    }

    public static function exists($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tags WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() == 1;
    }

    // tag ids of one task (task_tags is the many-to-many table)
    public static function idsForTask($pdo, $taskId)
    {
        $stmt = $pdo->prepare("SELECT tag_id FROM task_tags WHERE task_id = ?");
        $stmt->execute([$taskId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
