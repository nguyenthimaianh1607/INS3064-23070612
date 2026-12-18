<?php

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        Auth::requireLogin();
        Security::render('categories/index', [
            'pageTitle'  => 'Categories',
            'categories' => $this->categoryModel->all(),
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        Security::render('categories/create', [
            'pageTitle' => 'Add Category',
            'errors'    => [],
            'form'      => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $form = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'Category name is required.';
        }

        if (empty($errors)) {
            try {
                $this->categoryModel->create($form['name'], $form['description']);
                $_SESSION['flash_success'] = 'Category created successfully.';
                header('Location: ' . Security::url('/categories'));
                exit;
            } catch (PDOException $e) {
                $errors['name'] = 'Category name already exists.';
            }
        }

        Security::render('categories/create', [
            'pageTitle' => 'Add Category',
            'errors'    => $errors,
            'form'      => $form,
        ]);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Category not found.';
            header('Location: ' . Security::url('/categories'));
            exit;
        }

        Security::render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'errors'    => [],
            'form'      => $category,
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->categoryModel->findById($id)) {
            $_SESSION['flash_error'] = 'Category not found.';
            header('Location: ' . Security::url('/categories'));
            exit;
        }

        $form = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'Category name is required.';
        }

        if (empty($errors)) {
            try {
                $this->categoryModel->update($id, $form['name'], $form['description']);
                $_SESSION['flash_success'] = 'Category updated successfully.';
                header('Location: ' . Security::url('/categories'));
                exit;
            } catch (PDOException $e) {
                $errors['name'] = 'Category name already exists.';
            }
        }

        Security::render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'errors'    => $errors,
            'form'      => $form,
        ]);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $id = (int) ($_POST['id'] ?? 0);
        if ($this->categoryModel->countProducts($id) > 0) {
            $_SESSION['flash_error'] = 'Cannot delete a category that still contains products.';
        } else {
            $this->categoryModel->delete($id);
            $_SESSION['flash_success'] = 'Category deleted.';
        }

        header('Location: ' . Security::url('/categories'));
        exit;
    }
}
