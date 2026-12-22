<?php
class Status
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
        $rows = $pdo->query("SELECT * FROM statuses ORDER BY id")->fetchAll();
        foreach ($rows as $row) {
            $list[] = new Status($row['id'], $row['name']);
        }
        return $list;
    }

    public static function exists($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM statuses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() == 1;
    }

    public static function getName($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT name FROM statuses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn();
    }
}
