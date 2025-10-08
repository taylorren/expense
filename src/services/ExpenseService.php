
<?php
// src/services/ExpenseService.php
require_once __DIR__ . '/../lib/database.php';
require_once __DIR__ . '/../models/Expense.php';

class ExpenseService
{
    private $db;

    public function __construct()
    {
        $this->db = getDatabaseConnection();
    }

    public function getFilteredSorted($range, $start, $end, $sort, $order): array
    {
        $allowedSort = [
            'spent_at' => 'spent_at',
            'category' => '(SELECT name FROM categories WHERE id = expenses.category_id)',
            'amount' => 'amount'
        ];
        $sortSql = $allowedSort[$sort] ?? 'spent_at';
        $orderSql = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
        $where = [];
        $params = [];
        if ($range !== 'all') {
            if ($start && $end) {
                $where[] = 'spent_at >= :start AND spent_at <= :end';
                $params['start'] = $start;
                $params['end'] = $end;
            } elseif ($start) {
                $where[] = 'spent_at >= :start';
                $params['start'] = $start;
            } elseif ($end) {
                $where[] = 'spent_at <= :end';
                $params['end'] = $end;
            }
        }
    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
    $sql = "SELECT * FROM expenses $whereSql ORDER BY $sortSql $orderSql, id DESC";
    // Debug: dump SQL and params
    error_log('[ExpenseService] SQL: ' . $sql);
    error_log('[ExpenseService] Params: ' . json_encode($params));
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array_map(fn($row) => new Expense($row), $rows);
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM expenses ORDER BY spent_at DESC, id DESC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => new Expense($row), $rows);
    }

    public function getById(int $id): ?Expense
    {
        $stmt = $this->db->prepare('SELECT * FROM expenses WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Expense($row) : null;
    }

    public function create(array $data): Expense
    {
        $stmt = $this->db->prepare('INSERT INTO expenses (category_id, amount, description, spent_at) VALUES (:category_id, :amount, :description, :spent_at)');
        $stmt->execute([
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'spent_at' => $data['spent_at'],
        ]);
        $id = (int)$this->db->lastInsertId();
        return $this->getById($id);
    }

    public function update(int $id, array $data): ?Expense
    {
        $stmt = $this->db->prepare('UPDATE expenses SET category_id = :category_id, amount = :amount, description = :description, spent_at = :spent_at WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'spent_at' => $data['spent_at'],
        ]);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM expenses WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
