
<?php
// src/controllers/ExpenseController.php

require_once __DIR__ . '/../services/ExpenseService.php';
require_once __DIR__ . '/../services/CategoryService.php';

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Views\Twig;

class ExpenseController
{
    private $expenseService;
    private $categoryService;

    public function __construct()
    {
        $this->expenseService = new ExpenseService();
        $this->categoryService = new CategoryService();
    }

    public function report(Request $request, Response $response, $args)
    {
        $queryParams = $request->getQueryParams();
        $range = $queryParams['range'] ?? 'all';
        $sort = $queryParams['sort'] ?? 'spent_at';
        $order = strtolower($queryParams['order'] ?? 'desc');
        $order = in_array($order, ['asc', 'desc']) ? $order : 'desc';
        $today = new \DateTimeImmutable();
        if ($range === 'week') {
            $startDate = $today->modify('monday this week');
            $endDate = $today->modify('sunday this week');
            $start = $startDate->format('Y-m-d');
            $end = $endDate->format('Y-m-d');
        } elseif ($range === 'month') {
            $startDate = $today->modify('first day of this month');
            $endDate = $today->modify('last day of this month');
            $start = $startDate->format('Y-m-d');
            $end = $endDate->format('Y-m-d');
        } else {
            $startDate = null;
            $endDate = null;
            $start = null;
            $end = null;
        }
        $expenses = $this->expenseService->getFilteredSorted($range, $start, $end, $sort, $order);
        $categories = $this->categoryService->getAll();
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat->id] = $cat->name;
        }
        $reportData = [];
        foreach ($expenses as $expense) {
            $catName = $categoryMap[$expense->category_id] ?? 'Unknown';
            if (!isset($reportData[$catName])) $reportData[$catName] = 0;
            $reportData[$catName] += $expense->amount;
        }
        $view = Twig::fromRequest($request);
        return $view->render($response, 'reports/index.twig', [
            'reportData' => $reportData,
            'expenses' => $expenses,
            'categoryMap' => $categoryMap,
            'range' => $range,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function exportCsv(Request $request, Response $response, $args)
    {
        $queryParams = $request->getQueryParams();
        $range = $queryParams['range'] ?? 'all';
        $sort = $queryParams['sort'] ?? 'spent_at';
        $order = strtolower($queryParams['order'] ?? 'desc');
        $order = in_array($order, ['asc', 'desc']) ? $order : 'desc';
        $today = new \DateTimeImmutable();
        if ($range === 'week') {
            $start = $today->modify('monday this week')->format('Y-m-d');
            $end = $today->modify('sunday this week')->format('Y-m-d');
        } elseif ($range === 'month') {
            $start = $today->modify('first day of this month')->format('Y-m-d');
            $end = $today->modify('last day of this month')->format('Y-m-d');
        } else {
            $start = null;
            $end = null;
        }
        $expenses = $this->expenseService->getFilteredSorted($range, $start, $end, $sort, $order);
        $categories = $this->categoryService->getAll();
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat->id] = $cat->name;
        }
        $filename = 'expenses_' . date('Ymd_His') . '.csv';
        $response = $response->withHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response = $response->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $lines = [];
        $lines[] = "Date,Category,Amount,Description";
        foreach ($expenses as $expense) {
            // Escape double quotes and wrap fields in quotes
            $row = [
                $expense->spent_at,
                $categoryMap[$expense->category_id] ?? '',
                number_format($expense->amount, 2, '.', ''),
                $expense->description
            ];
            foreach ($row as &$field) {
                $field = '"' . str_replace('"', '""', $field) . '"';
            }
            $lines[] = implode(',', $row);
        }
        $csv = "\xEF\xBB\xBF" . implode("\r\n", $lines) . "\r\n";
        $response->getBody()->write($csv);
        return $response;
    }

    public function list(Request $request, Response $response, $args)
    {
        $categories = $this->categoryService->getAll();
        $errors = [];
        $old = [];
        $queryParams = $request->getQueryParams();
        $range = $queryParams['range'] ?? 'all';
        $sort = $queryParams['sort'] ?? 'spent_at';
        $order = strtolower($queryParams['order'] ?? 'desc');
        $order = in_array($order, ['asc', 'desc']) ? $order : 'desc';
        // Calculate start/end based on range
        $today = new \DateTimeImmutable();
        if ($range === 'week') {
            $start = $today->modify('monday this week')->format('Y-m-d');
            $end = $today->modify('sunday this week')->format('Y-m-d');
        } elseif ($range === 'month') {
            $start = $today->modify('first day of this month')->format('Y-m-d');
            $end = $today->modify('last day of this month')->format('Y-m-d');
        } else { // 'all' or any other
            $start = null;
            $end = null;
        }

        if ($request->getMethod() === 'POST') {
            $data = $request->getParsedBody();
            $errors = $this->validateExpense($data);
            $old = $data;
            if (!$errors) {
                $this->expenseService->create($data);
                $_SESSION['flash_success'] = true;
                return $response->withHeader('Location', '/expenses')->withStatus(302);
            } else {
                $_SESSION['flash_errors'] = $errors;
                $_SESSION['flash_old'] = $old;
                return $response->withHeader('Location', '/expenses')->withStatus(302);
            }
        }
        if (isset($_SESSION['flash_errors'])) {
            $errors = $_SESSION['flash_errors'];
            unset($_SESSION['flash_errors']);
        }
        if (isset($_SESSION['flash_old'])) {
            $old = $_SESSION['flash_old'];
            unset($_SESSION['flash_old']);
        }

        // Filtering and sorting
    $expenses = $this->expenseService->getFilteredSorted($range, $start, $end, $sort, $order);
        $view = Twig::fromRequest($request);
        return $view->render($response, 'expenses/list.twig', [
            'expenses' => $expenses,
            'categories' => $categories,
            'errors' => $errors,
            'old' => $old,
            'start' => $start,
            'end' => $end,
            'sort' => $sort,
            'order' => $order,
            'range' => $range,
            'edit_id' => isset($queryParams['edit_id']) ? (int)$queryParams['edit_id'] : null,
        ]);
    }

    public function edit(Request $request, Response $response, $args)
    {
        $id = (int)$args['id'];
        $categories = $this->categoryService->getAll();
        $expense = $this->expenseService->getById($id);
        if (!$expense) {
            return $response->withHeader('Location', '/expenses')->withStatus(302);
        }
        $errors = [];
        $old = [
            'category_id' => $expense->category_id,
            'amount' => $expense->amount,
            'description' => $expense->description,
            'spent_at' => $expense->spent_at,
        ];
        if ($request->getMethod() === 'POST') {
            $data = $request->getParsedBody();
            $errors = $this->validateExpense($data);
            $old = $data;
            if (!$errors) {
                $this->expenseService->update($id, $data);
                $_SESSION['flash_success'] = true;
                return $response->withHeader('Location', '/expenses')->withStatus(302);
            } else {
                $_SESSION['flash_errors'] = $errors;
                $_SESSION['flash_old'] = $old;
                $_SESSION['flash_edit_id'] = $id;
                return $response->withHeader('Location', '/expenses')->withStatus(302);
            }
        }
        // If redirected back with errors
        if (isset($_SESSION['flash_edit_id']) && $_SESSION['flash_edit_id'] == $id) {
            if (isset($_SESSION['flash_errors'])) {
                $errors = $_SESSION['flash_errors'];
                unset($_SESSION['flash_errors']);
            }
            if (isset($_SESSION['flash_old'])) {
                $old = $_SESSION['flash_old'];
                unset($_SESSION['flash_old']);
            }
            unset($_SESSION['flash_edit_id']);
        }
        $expenses = $this->expenseService->getAll();
        $view = Twig::fromRequest($request);
        return $view->render($response, 'expenses/list.twig', [
            'expenses' => $expenses,
            'categories' => $categories,
            'edit_id' => $id,
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function delete(Request $request, Response $response, $args)
    {
        $id = (int)$args['id'];
        $this->expenseService->delete($id);
        return $response->withHeader('Location', '/expenses')->withStatus(302);
    }

    private function validateExpense($data): array
    {
        $errors = [];
        if (empty($data['category_id'])) {
            $errors['category_id'] = 'Category is required.';
        }
        if (empty($data['amount']) || !is_numeric($data['amount']) || $data['amount'] <= 0) {
            $errors['amount'] = 'Amount must be a positive number.';
        }
        if (empty($data['spent_at'])) {
            $errors['spent_at'] = 'Date is required.';
        }
        return $errors;
    }
}
