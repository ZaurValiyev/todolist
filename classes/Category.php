<?php
class Category
{
    public $id;
    public $name;
    public $color;

    public function __construct($id, $name, $color)
    {
        $this->id = $id;
        $this->name = $name;
        $this->color = $color;
    }

    public static function getAll($pdo)
    {
        $list = [];
        $rows = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();
        foreach ($rows as $row) {
            $list[] = new Category($row['id'], $row['name'], $row['color']);
        }
        return $list;
    }

    public static function exists($pdo, $id)
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() == 1;
    }
}
