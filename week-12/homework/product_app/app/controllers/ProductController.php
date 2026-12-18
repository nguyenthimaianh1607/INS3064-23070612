<?php
/**
 * File: app/controllers/ProductController.php
 * Description: Full CRUD controller for products with pagination (10/page),
 *              combined search & category filter, secure image upload validation
 *              (MIME + extension + size <= 2MB), and PRG pattern.
 */

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController
{
    private const PER_PAGE = 10;
    private const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2 MB

    /** @var array<string, string> Map of allowed MIME types to canonical extensions */
    private const ALLOWED_IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
    ];

    /** @var array<int, string> */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];

    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private string $uploadDir;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploadDir     = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads';
    }

    /**
     * GET / or /products — Paginated product list with search and category filter.
     */
    public function index(): void
    {
        $search = trim((string)(filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? ''));
        $catRaw = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
        $categoryId = ($catRaw !== false && $catRaw !== null && $catRaw > 0) ? $catRaw : null;

        $totalProducts = $this->productModel->countFiltered($search, $categoryId);
        $totalPages    = max(1, (int)ceil($totalProducts / self::PER_PAGE));

        $pageRaw = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $currentPage = ($pageRaw !== false && $pageRaw !== null && $pageRaw > 0) ? $pageRaw : 1;
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $products   = $this->productModel->getPaginated($currentPage, self::PER_PAGE, $search, $categoryId);
        $categories = $this->categoryModel->getAll();

        $this->render('products/index', [
            'products'      => $products,
            'categories'    => $categories,
            'totalProducts' => $totalProducts,
            'currentPage'   => $currentPage,
            'totalPages'    => $totalPages,
            'perPage'       => self::PER_PAGE,
            'search'        => $search,
            'categoryId'    => $categoryId,
        ], 'Products');
    }

    /**
     * GET /products/show?id=X — Display single product detail page with image.
     */
    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if (!$product) {
            $this->setFlash('Product not found.', 'error');
            $this->redirect('/products');
        }

        $this->render('products/show', [
            'product' => $product,
        ], $product['name']);
    }

    /**
     * GET /products/create — Display Create Product form.
     */
    public function create(): void
    {
        $categories = $this->categoryModel->getAll();

        $this->render('products/create', [
            'categories' => $categories,
            'formData'   => [
                'name'        => '',
                'description' => '',
                'price'       => '',
                'category_id' => '',
            ],
            'errors'     => [],
        ], 'Add Product');
    }

    /**
     * POST /products/store — Validate input & image upload, then insert product.
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/products/create');
        }

        $formData   = $this->extractFormInput();
        $categories = $this->categoryModel->getAll();
        $errors     = $this->validateProduct($formData, $categories);

        $uploadedFileName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$uploadedFileName, $uploadError] = $this->handleImageUpload($_FILES['image']);
            if ($uploadError !== null) {
                $errors['image'] = $uploadError;
            }
        }

        if (!empty($errors)) {
            // Remove newly uploaded file if other validation errors occurred
            if ($uploadedFileName !== null) {
                $this->deleteImageFile($uploadedFileName);
            }

            $this->render('products/create', [
                'categories' => $categories,
                'formData'   => $formData,
                'errors'     => $errors,
            ], 'Add Product');
            return;
        }

        $this->productModel->create([
            'name'        => $formData['name'],
            'description' => $formData['description'],
            'price'       => number_format((float)$formData['price'], 2, '.', ''),
            'category_id' => $formData['category_id'] !== '' ? (int)$formData['category_id'] : null,
            'image'       => $uploadedFileName,
        ]);

        $this->setFlash('Product "' . $formData['name'] . '" created successfully!', 'success');
        $this->redirect('/products');
    }

    /**
     * GET /products/edit?id=X — Display Edit Product form pre-filled with existing data.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if (!$product) {
            $this->setFlash('Product not found.', 'error');
            $this->redirect('/products');
        }

        $categories = $this->categoryModel->getAll();

        $this->render('products/edit', [
            'id'           => $id,
            'currentImage' => $product['image'],
            'categories'   => $categories,
            'formData'     => [
                'name'        => $product['name'],
                'description' => (string)($product['description'] ?? ''),
                'price'       => (string)$product['price'],
                'category_id' => $product['category_id'] !== null ? (string)$product['category_id'] : '',
            ],
            'errors'       => [],
        ], 'Edit Product');
    }

    /**
     * POST /products/update — Validate and update product, optionally replacing image.
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/products');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if (!$product) {
            $this->setFlash('Product not found.', 'error');
            $this->redirect('/products');
        }

        $formData   = $this->extractFormInput();
        $categories = $this->categoryModel->getAll();
        $errors     = $this->validateProduct($formData, $categories);

        $newImageName = null;
        $removeImage  = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$newImageName, $uploadError] = $this->handleImageUpload($_FILES['image']);
            if ($uploadError !== null) {
                $errors['image'] = $uploadError;
            }
        }

        if (!empty($errors)) {
            if ($newImageName !== null) {
                $this->deleteImageFile($newImageName);
            }

            $this->render('products/edit', [
                'id'           => $id,
                'currentImage' => $product['image'],
                'categories'   => $categories,
                'formData'     => $formData,
                'errors'       => $errors,
            ], 'Edit Product');
            return;
        }

        // Determine final image filename and clean up replaced/removed old image
        $finalImage = $product['image'];
        if ($newImageName !== null) {
            if (!empty($product['image'])) {
                $this->deleteImageFile($product['image']);
            }
            $finalImage = $newImageName;
        } elseif ($removeImage) {
            if (!empty($product['image'])) {
                $this->deleteImageFile($product['image']);
            }
            $finalImage = null;
        }

        $this->productModel->update($id, [
            'name'        => $formData['name'],
            'description' => $formData['description'],
            'price'       => number_format((float)$formData['price'], 2, '.', ''),
            'category_id' => $formData['category_id'] !== '' ? (int)$formData['category_id'] : null,
            'image'       => $finalImage,
        ]);

        $this->setFlash('Product "' . $formData['name'] . '" updated successfully!', 'success');
        $this->redirect('/products');
    }

    /**
     * POST /products/delete — Delete product and its uploaded image file.
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/products');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if (!$product) {
            $this->setFlash('Product not found or already deleted.', 'error');
            $this->redirect('/products');
        }

        $this->productModel->delete($id);
        if (!empty($product['image'])) {
            $this->deleteImageFile($product['image']);
        }

        $this->setFlash('Product "' . $product['name'] . '" deleted successfully!', 'success');
        $this->redirect('/products');
    }

    /**
     * @return array<string, string>
     */
    private function extractFormInput(): array
    {
        return [
            'name'        => trim((string)(filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? '')),
            'description' => trim((string)(filter_input(INPUT_POST, 'description', FILTER_UNSAFE_RAW) ?? '')),
            'price'       => trim((string)(filter_input(INPUT_POST, 'price', FILTER_UNSAFE_RAW) ?? '')),
            'category_id' => trim((string)(filter_input(INPUT_POST, 'category_id', FILTER_UNSAFE_RAW) ?? '')),
        ];
    }

    /**
     * @param array<string, string> $data
     * @param array<int, array<string, mixed>> $categories
     * @return array<string, string>
     */
    private function validateProduct(array $data, array $categories): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Product name is required.';
        } elseif (mb_strlen($data['name']) > 200) {
            $errors['name'] = 'Product name must not exceed 200 characters.';
        }

        if ($data['price'] === '') {
            $errors['price'] = 'Price is required.';
        } elseif (!is_numeric($data['price']) || (float)$data['price'] < 0) {
            $errors['price'] = 'Price must be a valid non-negative number.';
        } elseif ((float)$data['price'] > 99999999.99) {
            $errors['price'] = 'Price exceeds maximum allowed value.';
        }

        if ($data['category_id'] !== '') {
            $validCategoryIds = array_map(static fn(array $c): int => (int)$c['id'], $categories);
            if (!ctype_digit($data['category_id']) || !in_array((int)$data['category_id'], $validCategoryIds, true)) {
                $errors['category_id'] = 'Selected category is invalid.';
            }
        }

        return $errors;
    }

    /**
     * Validates and moves an uploaded image file (JPEG, PNG, GIF; max 2MB).
     * Checks upload error code, file size, extension, real MIME type (finfo), and image signature.
     *
     * @param array<string, mixed> $file
     * @return array{0: string|null, 1: string|null} [savedFilename, errorMessage]
     */
    private function handleImageUpload(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                return [null, 'Image file exceeds the maximum allowed size of 2 MB.'];
            }
            return [null, 'An error occurred while uploading the image. Please try again.'];
        }

        if (($file['size'] ?? 0) > self::MAX_IMAGE_SIZE) {
            return [null, 'Image size must not exceed 2 MB.'];
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return [null, 'Invalid uploaded file.'];
        }

        // 1. Validate file extension
        $originalName = (string)($file['name'] ?? '');
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return [null, 'Invalid file extension. Allowed formats: JPG, JPEG, PNG, GIF.'];
        }

        // 2. Validate actual MIME type via Fileinfo
        $mimeType = null;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = finfo_file($finfo, $tmpPath) ?: null;
                finfo_close($finfo);
            }
        } elseif (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($tmpPath) ?: null;
        }

        if ($mimeType === null || !isset(self::ALLOWED_IMAGE_TYPES[$mimeType])) {
            return [null, 'Invalid image MIME type. Only genuine JPEG, PNG, and GIF images are allowed.'];
        }

        // 3. Verify image structure with getimagesize()
        if (@getimagesize($tmpPath) === false) {
            return [null, 'The uploaded file is not a valid image.'];
        }

        // Ensure uploads directory exists
        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0755, true) && !is_dir($this->uploadDir)) {
            return [null, 'Server upload directory is not writable.'];
        }

        // Generate a safe unique filename using canonical extension from MIME type
        $safeExt  = self::ALLOWED_IMAGE_TYPES[$mimeType];
        $fileName = 'prod_' . bin2hex(random_bytes(8)) . '.' . $safeExt;
        $destPath = $this->uploadDir . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            return [null, 'Failed to save uploaded image on the server.'];
        }

        return [$fileName, null];
    }

    /**
     * Safely deletes an uploaded image from public/uploads/.
     */
    private function deleteImageFile(string $fileName): void
    {
        $safeName = basename($fileName);
        $fullPath = $this->uploadDir . DIRECTORY_SEPARATOR . $safeName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = [], string $pageTitle = 'Products'): void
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
        $activeNav = 'products';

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
