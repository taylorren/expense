<?php
// database/seed_categories.php
// Run this script to populate the categories table with some defaults

require_once __DIR__ . '/../src/lib/database.php';

$defaultCategories = [
    'NA',
    'Food',
    'Transport',
    'Utilities',
    'Health',
    'Entertainment',
    'Shopping',
    'Education',
    'Other',
];

try {
    $db = getDatabaseConnection();
    $db->beginTransaction();
    $stmt = $db->prepare('INSERT OR IGNORE INTO categories (name) VALUES (:name)');
    foreach ($defaultCategories as $cat) {
        $stmt->execute(['name' => $cat]);
    }
    $db->commit();
    echo "Categories seeded successfully.\n";
} catch (PDOException $e) {
    $db->rollBack();
    echo "Seeding failed: " . $e->getMessage() . "\n";
    exit(1);
}
