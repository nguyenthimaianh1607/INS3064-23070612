<?php

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;
    private FileUploader $uploader;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->uploader = new FileUploader();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $search = trim($_GET['q'] ?? '');
        $categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int) $_GET['category'] : null;

        $products   = $this->productModel->all($search, $categoryId);
        $categories = $this->categoryModel->all();
        $pageTitle  = 'Products';

        require dirname(__DIR__) . '/views/products/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();

        $categories = $this->categoryModel->all();
        $errors = [];
        $form = ['name' => '', 'sku' => '', 'category_id' => '', 'price' => '', 'stock' => '0', 'description' => ''];
        $pageTitle = 'Add Product';

        require dirname(__DIR__) . '/views/products/create.php';
    }

    public function store(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $categories = $this->categoryModel->all();
        $form = [
            'name'        => trim($_POST['name'] ?? ''),
            'sku'         => strtoupper(trim($_POST['sku'] ?? '')),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'price'       => trim($_POST['price'] ?? ''),
            'stock'       => trim($_POST['stock'] ?? '0'),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = $this->validateProduct($form);
        $imagePath = null;

        if (empty($errors) && isset($_FILES['image'])) {
            $upload = $this->uploader->uploadImage($_FILES['image']);
            if (!$upload['ok']) {
                $errors['image'] = $upload['error'];
            } else {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            try {
                $this->productModel->create([
                    'category_id' => $form['category_id'],
                    'name'        => $form['name'],
                    'sku'         => $form['sku'],
                    'price'       => (float) $form['price'],
                    'stock'       => (int) $form['stock'],
                    'description' => $form['description'],
                    'image_path'  => $imagePath,
                    'created_by'  => (int) $_SESSION['user_id'],
                ]);
                $_SESSION['flash_success'] = 'Product created successfully.';
                header('Location: ' . Security::url('/products'));
                exit;
            } catch (PDOException $e) {
                $this->uploader->deleteImage($imagePath);
                $errors['sku'] = 'Could not save product. Please ensure the SKU is unique.';
            }
        }

        $pageTitle = 'Add Product';
        require dirname(__DIR__) . '/views/products/create.php';
    }

    public function edit(): void
    {
        Auth::requireLogin();

        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);
        if (!$product) {
            $_SESSION['flash_error'] = 'Product not found.';
            header('Location: ' . Security::url('/products'));
            exit;
        }

        $categories = $this->categoryModel->all();
        $errors = [];
        $form = $product;
        $pageTitle = 'Edit Product';

        require dirname(__DIR__) . '/views/products/edit.php';
    }

    public function update(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->productModel->findById($id);
        if (!$existing) {
            $_SESSION['flash_error'] = 'Product not found.';
            header('Location: ' . Security::url('/products'));
            exit;
        }

        $categories = $this->categoryModel->all();
        $form = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'sku'         => strtoupper(trim($_POST['sku'] ?? '')),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'price'       => trim($_POST['price'] ?? ''),
            'stock'       => trim($_POST['stock'] ?? '0'),
            'description' => trim($_POST['description'] ?? ''),
            'image_path'  => $existing['image_path'],
        ];

        $errors = $this->validateProduct($form);
        $newImagePath = $existing['image_path'];
        $uploadedNew = false;

        if (empty($errors) && isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->uploader->uploadImage($_FILES['image']);
            if (!$upload['ok']) {
                $errors['image'] = $upload['error'];
            } else {
                $newImagePath = $upload['path'];
                $uploadedNew = true;
            }
        }

        if (empty($errors)) {
            try {
                $this->productModel->update($id, [
                    'category_id' => $form['category_id'],
                    'name'        => $form['name'],
                    'sku'         => $form['sku'],
                    'price'       => (float) $form['price'],
                    'stock'       => (int) $form['stock'],
                    'description' => $form['description'],
                    'image_path'  => $newImagePath,
                ]);

                if ($uploadedNew && !empty($existing['image_path'])) {
                    $this->uploader->deleteImage($existing['image_path']);
                }

                $_SESSION['flash_success'] = 'Product updated successfully.';
                header('Location: ' . Security::url('/products'));
                exit;
            } catch (PDOException $e) {
                if ($uploadedNew) {
                    $this->uploader->deleteImage($newImagePath);
                }
                $errors['sku'] = 'Could not update product. Please ensure the SKU is unique.';
            }
        }

        $pageTitle = 'Edit Product';
        require dirname(__DIR__) . '/views/products/edit.php';
    }

    public function delete(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $id = (int) ($_POST['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product) {
            $this->productModel->delete($id);
            $this->uploader->deleteImage($product['image_path']);
            $_SESSION['flash_success'] = 'Product deleted.';
        }

        header('Location: ' . Security::url('/products'));
        exit;
    }

    private function validateProduct(array $form): array
    {
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'Product name is required.';
        }
        if ($form['sku'] === '') {
            $errors['sku'] = 'SKU is required.';
        }
        if ($form['category_id'] <= 0 || !$this->categoryModel->findById($form['category_id'])) {
            $errors['category_id'] = 'Please select a valid category.';
        }
        if ($form['price'] === '' || !is_numeric($form['price']) || (float) $form['price'] < 0) {
            $errors['price'] = 'Price must be a valid non-negative number.';
        }
        if ($form['stock'] === '' || filter_var($form['stock'], FILTER_VALIDATE_INT) === false || (int) $form['stock'] < 0) {
            $errors['stock'] = 'Stock must be a non-negative whole number.';
        }

        return $errors;
    }
}
