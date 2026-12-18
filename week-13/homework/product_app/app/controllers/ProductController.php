<?php
declare(strict_types=1);

final class ProductController
{
    private const IMAGE_TYPES = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png', 'gif' => 'image/gif'];

    public function index(): void
    {
        $search = mb_substr(trim(input($_GET, 'q')), 0, 200);
        $category = positiveId(input($_GET, 'category'));
        $page = positiveId(input($_GET, 'page')) ?? 1;
        $categories = CategoryModel::all();
        render('products/index', 'Products',
            compact('search', 'category', 'categories') + ProductModel::page($search, $category, $page));
    }

    public function show(string $id): void
    {
        $product = ProductModel::find((int) $id);
        if ($product === null) {
            $this->missing();
            return;
        }
        render('products/show', $product['name'], compact('product'));
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(string $id): void
    {
        $product = ProductModel::find((int) $id);
        if ($product === null) {
            $this->missing();
            return;
        }
        $this->form($product);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(string $id): void
    {
        $product = ProductModel::find((int) $id);
        if ($product === null) {
            $this->missing();
            return;
        }
        $this->save($product);
    }

    public function delete(string $id): void
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $product = ProductModel::lock((int) $id);
            if ($product !== null) {
                ProductModel::delete((int) $id);
            }
            $db->commit();
        } catch (Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
        if ($product === null) {
            $this->missing();
            return;
        }
        $this->removeImage($product['image']);
        flash('success', 'Product deleted.');
        redirect('/products');
    }

    public function image(string $filename): void
    {
        $path = $this->imagePath($filename);
        if (!is_file($path)) {
            http_response_code(404);
            return;
        }
        header('Content-Type: ' . self::IMAGE_TYPES[strtolower(pathinfo($filename, PATHINFO_EXTENSION))]);
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }

    private function form(?array $product, array $old = [], array $errors = []): void
    {
        $categories = CategoryModel::all();
        render($product ? 'products/edit' : 'products/create', $product ? 'Edit product' : 'New product',
            compact('product', 'old', 'categories', 'errors'), $errors ? 422 : 200);
    }

    private function save(?array $product): void
    {
        $old = [
            'name' => trim(input($_POST, 'name')),
            'description' => trim(input($_POST, 'description')),
            'price' => trim(input($_POST, 'price')),
            'category_id' => input($_POST, 'category_id'),
        ];
        $category = positiveId($old['category_id']);
        $errors = [];
        if ($old['name'] === '' || mb_strlen($old['name']) > 200) {
            $errors[] = 'Enter a product name of up to 200 characters.';
        }
        if (mb_strlen($old['description']) > 5000) {
            $errors[] = 'Use at most 5,000 characters for the description.';
        }
        if (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $old['price'])) {
            $errors[] = 'Enter a price from 0 to 99,999,999.99 with up to two decimal places.';
        }
        if ($old['category_id'] !== '' && ($category === null || !CategoryModel::find($category))) {
            $errors[] = 'Choose an existing category or leave the product uncategorized.';
        }
        $upload = $_FILES['image'] ?? null;
        $extension = $this->validateImage($upload, $errors);
        if ($errors) {
            $this->form($product, $old, $errors);
            return;
        }
        $image = null;
        $previousImage = null;
        $db = Database::connection();
        $db->beginTransaction();
        try {
            if ($product !== null) {
                $current = ProductModel::lock((int) $product['id']);
                if ($current === null) {
                    $db->rollBack();
                    $this->missing();
                    return;
                }
                $previousImage = $current['image'];
            }
            if ($extension !== null) {
                $image = bin2hex(random_bytes(16)) . '.' . $extension;
                if (!move_uploaded_file($upload['tmp_name'], $this->imagePath($image))) {
                    $db->rollBack();
                    $this->form($product, $old, ['The image could not be saved. Check upload folder permissions.']);
                    return;
                }
            }
            $data = array_replace($old, ['category_id' => $category]);
            if ($product === null) {
                $id = ProductModel::create($data, $image);
            } else {
                $id = (int) $product['id'];
                ProductModel::update($id, $data, $image ?? $previousImage);
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->removeImage($image);
            if ($exception instanceof PDOException && (int) ($exception->errorInfo[1] ?? 0) === 1452) {
                $this->form($product, $old, ['That category is no longer available. Choose another category.']);
                return;
            }
            throw $exception;
        }
        if ($image !== null) {
            $this->removeImage($previousImage);
        }
        flash('success', $product === null ? 'Product created.' : 'Product updated.');
        redirect('/products/' . $id);
    }

    private function validateImage(?array $file, array &$errors): ?string
    {
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] < 1 || $file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'The image must be uploaded successfully and be no larger than 2 MB.';
            return null;
        }
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::IMAGE_TYPES[$extension]) || self::IMAGE_TYPES[$extension] !== $mime
            || @getimagesize($file['tmp_name']) === false) {
            $errors[] = 'Choose a valid JPEG, PNG or GIF image with a matching file extension.';
            return null;
        }
        return $extension;
    }

    private function imagePath(string $filename): string
    {
        return dirname(__DIR__, 2) . '/public/uploads/' . $filename;
    }

    private function removeImage(?string $filename): void
    {
        if ($filename !== null && preg_match('/^[a-z0-9_-]+\.(?:jpe?g|png|gif)$/iD', $filename)
            && is_file($this->imagePath($filename))) {
            unlink($this->imagePath($filename));
        }
    }

    private function missing(): void
    {
        render('error', 'Product not found', ['message' => 'This product could not be found.'], 404);
    }
}
