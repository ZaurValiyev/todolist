<?php
class Priority
{
    public $id;
    public $name;
    public $level;

    public function __construct($id, $name, $level)
    {
        $this->id = $id;
        $this->name = $name;
        $this->level = $level;
    }

    public static function getAll($pdo)
    {
        $list = [];
        $rows = $pdo->query("SELECT * FROM priorities ORDER BY level")->fetchAll();
        foreach ($rows as $row) {
            $list[] = new Priority($row['id'], $row['name'], $row['level']);
        }
        return $list;
    }

    public static function exists($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM priorities WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() == 1;
    }
}
