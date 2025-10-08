    <?php
    // src/routes.php
    // Placeholder for registering all app routes

    return function ($app) {
        // Add route definitions here as you implement features
        $app->get('/report', [new ExpenseController(), 'report']);
        $app->get('/expenses/export', [new ExpenseController(), 'exportCsv']);
    };
