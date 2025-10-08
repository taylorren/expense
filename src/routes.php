
<?php
// src/routes.php
// Register all app routes

require_once __DIR__ . '/controllers/ExpenseController.php';
require_once __DIR__ . '/controllers/CategoryController.php';

return function ($app) {
    // Expense routes
    $app->get('/expenses', [ExpenseController::class, 'list']);
    $app->post('/expenses/create', [ExpenseController::class, 'create']);
    $app->post('/expenses/edit/{id}', [ExpenseController::class, 'edit']);
    $app->get('/expenses/delete/{id}', [ExpenseController::class, 'delete']);
    $app->get('/report', [ExpenseController::class, 'report']);
    $app->get('/expenses/export', [ExpenseController::class, 'exportCsv']);

    // Category routes
    $app->get('/categories', [CategoryController::class, 'index']);
    $app->post('/categories/create', [CategoryController::class, 'create']);
    $app->post('/categories/edit/{id}', [CategoryController::class, 'edit']);
    $app->get('/categories/delete/{id}', [CategoryController::class, 'delete']);
};
