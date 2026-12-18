<?php

class ApiController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private FileUploader $uploader;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploader = new FileUploader();
    }

    /**
     * GET /api/products
     * Supports ?search= and ?category_id= query parameters.
     */
    public function getProducts(): void
    {
        Auth::requireLogin();

        try {
            $search = trim((string) ($_GET['search'] ?? ''));
            $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== ''
                ? (int) $_GET['category_id']
                : null;

            $products = $this->productModel->all($search, $categoryId);

            // Attach full image URL and edit URL for front-end rendering
            $formatted = array_map(fn(array $p) => $this->formatProduct($p), $products);

            Security::jsonResponse([
                'success' => true,
                'data'    => $formatted,
                'message' => count($formatted) . ' product(s) loaded.',
            ], 200);
        } catch (Throwable $e) {
            error_log('API getProducts error: ' . $e->getMessage());
            Security::jsonResponse([
                'success' => false,
                'errors'  => [],
                'message' => 'Failed to load products. Please try again.',
            ], 500);
        }
    }

    /**
     * POST /api/products
     * Creates a new product (supports multipart/form-data image upload) and returns JSON.
     */
    public function createProduct(): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $form = [
            'name'        => trim((string) ($_POST['name'] ?? '')),
            'sku'         => strtoupper(trim((string) ($_POST['sku'] ?? ''))),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'price'       => trim((string) ($_POST['price'] ?? '')),
            'stock'       => trim((string) ($_POST['stock'] ?? '0')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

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

        $imagePath = null;
        if (empty($errors) && isset($_FILES['image'])) {
            $upload = $this->uploader->uploadImage($_FILES['image']);
            if (!$upload['ok']) {
                $errors['image'] = $upload['error'];
            } else {
                $imagePath = $upload['path'];
            }
        }

        if (!empty($errors)) {
            Security::jsonResponse([
                'success' => false,
                'errors'  => $errors,
                'message' => 'Validation failed. Please check the highlighted fields.',
            ], 400);
        }

        try {
            $newId = $this->productModel->create([
                'category_id' => $form['category_id'],
                'name'        => $form['name'],
                'sku'         => $form['sku'],
                'price'       => (float) $form['price'],
                'stock'       => (int) $form['stock'],
                'description' => $form['description'],
                'image_path'  => $imagePath,
                'created_by'  => (int) $_SESSION['user_id'],
            ]);

            $created = $this->productModel->findById($newId);
            $formatted = $this->formatProduct($created);

            Security::jsonResponse([
                'success' => true,
                'data'    => $formatted,
                'product' => $formatted,
                'message' => 'Product created successfully.',
            ], 201);
        } catch (PDOException $e) {
            $this->uploader->deleteImage($imagePath);
            error_log('API createProduct DB error: ' . $e->getMessage());
            Security::jsonResponse([
                'success' => false,
                'errors'  => ['sku' => 'This SKU already exists. Please use a unique SKU.'],
                'message' => 'Could not create product.',
            ], 400);
        } catch (Throwable $e) {
            $this->uploader->deleteImage($imagePath);
            error_log('API createProduct error: ' . $e->getMessage());
            Security::jsonResponse([
                'success' => false,
                'errors'  => [],
                'message' => 'An unexpected server error occurred.',
            ], 500);
        }
    }

    /**
     * DELETE /api/products/{id}
     * Deletes a product and its uploaded image, returning JSON.
     */
    public function deleteProduct(string $id): void
    {
        Auth::requireLogin();
        Csrf::verifyOrAbort();

        $productId = (int) $id;
        if ($productId <= 0) {
            Security::jsonResponse([
                'success' => false,
                'errors'  => ['id' => 'Invalid product ID.'],
                'message' => 'Invalid product ID.',
            ], 400);
        }

        try {
            $product = $this->productModel->findById($productId);
            if (!$product) {
                Security::jsonResponse([
                    'success' => false,
                    'errors'  => [],
                    'message' => 'Product not found.',
                ], 404);
            }

            $this->productModel->delete($productId);
            $this->uploader->deleteImage($product['image_path']);

            Security::jsonResponse([
                'success' => true,
                'data'    => ['id' => $productId],
                'message' => 'Product "' . $product['name'] . '" deleted successfully.',
            ], 200);
        } catch (Throwable $e) {
            error_log('API deleteProduct error: ' . $e->getMessage());
            Security::jsonResponse([
                'success' => false,
                'errors'  => [],
                'message' => 'Failed to delete product. Please try again.',
            ], 500);
        }
    }

    /**
     * GET /api/categories
     * Returns JSON list of categories.
     */
    public function getCategories(): void
    {
        Auth::requireLogin();

        try {
            $categories = $this->categoryModel->all();
            Security::jsonResponse([
                'success' => true,
                'data'    => $categories,
                'message' => count($categories) . ' category(ies) loaded.',
            ], 200);
        } catch (Throwable $e) {
            error_log('API getCategories error: ' . $e->getMessage());
            Security::jsonResponse([
                'success' => false,
                'errors'  => [],
                'message' => 'Failed to load categories.',
            ], 500);
        }
    }

    /**
     * Normalize product fields for JSON consumers.
     */
    private function formatProduct(array $product): array
    {
        return [
            'id'            => (int) $product['id'],
            'category_id'   => (int) $product['category_id'],
            'category_name' => $product['category_name'],
            'name'          => $product['name'],
            'sku'           => $product['sku'],
            'price'         => number_format((float) $product['price'], 2, '.', ''),
            'stock'         => (int) $product['stock'],
            'description'   => $product['description'] ?? '',
            'image_path'    => $product['image_path'],
            'image_url'     => !empty($product['image_path']) ? Security::asset($product['image_path']) : null,
            'edit_url'      => Security::url('/products/edit?id=' . (int) $product['id']),
        ];
    }
}
