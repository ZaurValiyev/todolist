<?php
class Stats
{
    private $pdo;
    private $where = '';
    private $params = [];

    // filters: from, to (creation date), category, priority, status
    public function __construct($pdo, $filters)
    {
        $this->pdo = $pdo;

        if (!empty($filters['from'])) {
            $this->where .= ' AND t.created_at >= ?';
            $this->params[] = $filters['from'];
        }
        if (!empty($filters['to'])) {
            $this->where .= ' AND t.created_at < DATE_ADD(?, INTERVAL 1 DAY)';
            $this->params[] = $filters['to'];
        }
        if (!empty($filters['category'])) {
            $this->where .= ' AND t.category_id = ?';
            $this->params[] = (int) $filters['category'];
        }
        if (!empty($filters['priority'])) {
            $this->where .= ' AND t.priority_id = ?';
            $this->params[] = (int) $filters['priority'];
        }
        if (!empty($filters['status'])) {
            $this->where .= ' AND t.status_id = ?';
            $this->params[] = (int) $filters['status'];
        }
    }

    public function byStatus()
    {
        return $this->count("SELECT x.name, COUNT(t.id) AS total
                             FROM statuses x LEFT JOIN tasks t ON t.status_id = x.id" . $this->where . "
                             GROUP BY x.id, x.name ORDER BY x.id");
    }

    public function byPriority()
    {
        return $this->count("SELECT x.name, COUNT(t.id) AS total
                             FROM priorities x LEFT JOIN tasks t ON t.priority_id = x.id" . $this->where . "
                             GROUP BY x.id, x.name ORDER BY x.level");
    }

    public function byCategory()
    {
        return $this->count("SELECT x.name, COUNT(t.id) AS total
                             FROM categories x LEFT JOIN tasks t ON t.category_id = x.id" . $this->where . "
                             GROUP BY x.id, x.name ORDER BY x.id");
    }

    private function count($sql)
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->params);
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['name']] = (int) $row['total'];
        }
        return $result;
    }

    public function summary()
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total,
                                            SUM(s.name = 'Completed') AS completed,
                                            SUM(s.name = 'Cancelled') AS cancelled,
                                            SUM(t.due_date < CURDATE() AND s.name NOT IN ('Completed', 'Cancelled')) AS overdue,
                                            AVG(t.completion_pct) AS progress
                                     FROM tasks t JOIN statuses s ON s.id = t.status_id
                                     WHERE 1" . $this->where);
        $stmt->execute($this->params);
        $row = $stmt->fetch();

        $total = (int) $row['total'];
        $completed = (int) $row['completed'];
        // cancelled tasks don't count in the completion rate
        $counted = $total - (int) $row['cancelled'];

        return [
            'total' => $total,
            'completed' => $completed,
            'overdue' => (int) $row['overdue'],
            'progress' => round((float) $row['progress']),
            'rate' => $counted > 0 ? round($completed * 100 / $counted) : 0,
        ];
    }

    // tasks created and completed in each of the last 12 months
    public function monthly()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = date('Y-m', mktime(0, 0, 0, date('n') - $i, 1));
            $months[$key] = ['created' => 0, 'completed' => 0];
        }
        $start = array_key_first($months) . '-01';

        foreach (['created' => 'created_at', 'completed' => 'completed_at'] as $key => $column) {
            $stmt = $this->pdo->prepare("SELECT DATE_FORMAT(t.$column, '%Y-%m') AS month, COUNT(*) AS total
                                         FROM tasks t
                                         WHERE t.$column >= ?" . $this->where . "
                                         GROUP BY month");
            $stmt->execute(array_merge([$start], $this->params));
            foreach ($stmt->fetchAll() as $row) {
                if (isset($months[$row['month']])) {
                    $months[$row['month']][$key] = (int) $row['total'];
                }
            }
        }
        return $months;
    }
}
