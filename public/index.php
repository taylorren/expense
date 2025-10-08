<?php
// Start session for flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// public/index.php
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

require __DIR__ . '/../vendor/autoload.php';

// Create App
$app = AppFactory::create();

// Set up Twig
$twig = Twig::create(__DIR__ . '/../src/views', ['cache' => false]);
$app->add(TwigMiddleware::create($app, $twig));

// Error handling (basic)
$app->addErrorMiddleware(true, true, true);


require_once __DIR__ . '/../src/controllers/ExpenseController.php';

$expenseController = new ExpenseController();

$app->map(['GET', 'POST'], '/expenses', [$expenseController, 'list']);
$app->map(['GET', 'POST'], '/expenses/edit/{id}', [$expenseController, 'edit']);
$app->post('/expenses/delete/{id}', [$expenseController, 'delete']);

// Redirect root to /expenses
$app->get('/', function ($request, $response, $args) {
    return $response->withHeader('Location', '/expenses')->withStatus(302);
});

// Include additional routes
$routes = require __DIR__ . '/../src/routes.php';
$routes($app);

$app->run();
