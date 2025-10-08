<?php
// src/services/CategoryService.php
require_once __DIR__ . '/../lib/database.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryService
{
    private $db;

    public function __construct()
    {
        $this->db = getDatabaseConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => new Category($row), $rows);
    }

    public function getById(int $id): ?Category
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Category($row) : null;
    }

    public function create(array $data): Category
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute(['name' => $data['name']]);
        $id = (int)$this->db->lastInsertId();
        return $this->getById($id);
    }

    public function update(int $id, array $data): ?Category
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
        ]);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        // Find the NA category id
        $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name LIMIT 1');
        $stmt->execute(['name' => 'NA']);
        $na = $stmt->fetch(PDO::FETCH_ASSOC);
        $naId = $na ? (int)$na['id'] : null;
        if (!$naId) {
            throw new \RuntimeException('NA category not found.');
        }
        // Reassign all expenses to NA
        $stmt = $this->db->prepare('UPDATE expenses SET category_id = :na_id WHERE category_id = :cat_id');
        $stmt->execute(['na_id' => $naId, 'cat_id' => $id]);
        // Delete the category
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
