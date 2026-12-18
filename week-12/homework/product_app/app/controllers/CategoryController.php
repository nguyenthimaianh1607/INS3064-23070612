<?php
/**
 * File: app/controllers/CategoryController.php
 * Description: Full CRUD controller for managing product categories using PRG pattern.
 */

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    /**
     * GET /categories — List all categories with product counts.
     */
    public function index(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('categories/index', [
            'categories' => $categories,
        ], 'Categories');
    }

    /**
     * GET /categories/create — Show Create Category form.
     */
    public function create(): void
    {
        $this->render('categories/create', [
            'formData' => ['name' => '', 'description' => ''],
            'errors'   => [],
        ], 'Add Category');
    }

    /**
     * POST /categories/store — Validate and create a new category.
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/categories/create');
        }

        $formData = [
            'name'        => trim((string)(filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? '')),
            'description' => trim((string)(filter_input(INPUT_POST, 'description', FILTER_UNSAFE_RAW) ?? '')),
        ];

        $errors = $this->validateCategory($formData);

        if (!empty($errors)) {
            $this->render('categories/create', [
                'formData' => $formData,
                'errors'   => $errors,
            ], 'Add Category');
            return;
        }

        $this->categoryModel->create($formData);
        $this->setFlash('Category "' . $formData['name'] . '" created successfully!', 'success');
        $this->redirect('/categories');
    }

    /**
     * GET /categories/edit?id=X — Show Edit Category form.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $category = ($id && $id > 0) ? $this->categoryModel->findById($id) : null;

        if (!$category) {
            $this->setFlash('Category not found.', 'error');
            $this->redirect('/categories');
        }

        $this->render('categories/edit', [
            'id'       => $id,
            'formData' => [
                'name'        => $category['name'],
                'description' => (string)($category['description'] ?? ''),
            ],
            'errors'   => [],
        ], 'Edit Category');
    }

    /**
     * POST /categories/update — Validate and update an existing category.
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/categories');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $category = ($id && $id > 0) ? $this->categoryModel->findById($id) : null;

        if (!$category) {
            $this->setFlash('Category not found.', 'error');
            $this->redirect('/categories');
        }

        $formData = [
            'name'        => trim((string)(filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? '')),
            'description' => trim((string)(filter_input(INPUT_POST, 'description', FILTER_UNSAFE_RAW) ?? '')),
        ];

        $errors = $this->validateCategory($formData, $id);

        if (!empty($errors)) {
            $this->render('categories/edit', [
                'id'       => $id,
                'formData' => $formData,
                'errors'   => $errors,
            ], 'Edit Category');
            return;
        }

        $this->categoryModel->update($id, $formData);
        $this->setFlash('Category "' . $formData['name'] . '" updated successfully!', 'success');
        $this->redirect('/categories');
    }

    /**
     * POST /categories/delete — Delete category (products keep existing with category_id = NULL).
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/categories');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $category = ($id && $id > 0) ? $this->categoryModel->findById($id) : null;

        if (!$category) {
            $this->setFlash('Category not found or already deleted.', 'error');
            $this->redirect('/categories');
        }

        $linkedCount = (int)$category['product_count'];
        $this->categoryModel->delete($id);

        $extraNote = $linkedCount > 0
            ? " ({$linkedCount} linked product(s) set to Uncategorized via ON DELETE SET NULL)"
            : '';

        $this->setFlash('Category "' . $category['name'] . '" deleted successfully!' . $extraNote, 'success');
        $this->redirect('/categories');
    }

    /**
     * @param array<string, string> $data
     * @return array<string, string>
     */
    private function validateCategory(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Category name must not exceed 100 characters.';
        } elseif ($this->categoryModel->nameExists($data['name'], $excludeId)) {
            $errors['name'] = 'A category with this name already exists.';
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = [], string $pageTitle = 'Categories'): void
    {
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            die('View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8'));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        $activeNav = 'categories';

        require dirname(__DIR__) . '/views/layout.php';
    }

    protected function setFlash(string $message, string $type = 'success'): void
    {
        $_SESSION['message']      = $message;
        $_SESSION['message_type'] = $type;
    }

    protected function redirect(string $route): void
    {
        header('Location: index.php?route=' . urlencode($route));
        exit;
    }
}
