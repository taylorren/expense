<?php
// src/controllers/CategoryController.php
require_once __DIR__ . '/../services/CategoryService.php';
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Views\Twig;

class CategoryController
{
    private $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function index(Request $request, Response $response, $args)
    {
        $categories = $this->categoryService->getAll();
        $view = Twig::fromRequest($request);
        return $view->render($response, 'categories/list.twig', [
            'categories' => $categories
        ]);
    }

    public function create(Request $request, Response $response, $args)
    {
        $data = $request->getParsedBody();
        if (!empty($data['name'])) {
            $this->categoryService->create(['name' => trim($data['name'])]);
        }
        return $response->withHeader('Location', '/categories')->withStatus(302);
    }

    public function edit(Request $request, Response $response, $args)
    {
        $id = (int)($args['id'] ?? 0);
        $data = $request->getParsedBody();
        if ($id && !empty($data['name'])) {
            $this->categoryService->update($id, ['name' => trim($data['name'])]);
        }
        return $response->withHeader('Location', '/categories')->withStatus(302);
    }

    public function delete(Request $request, Response $response, $args)
    {
        $id = (int)($args['id'] ?? 0);
        if ($id) {
            $this->categoryService->delete($id);
        }
        return $response->withHeader('Location', '/categories')->withStatus(302);
    }
}
