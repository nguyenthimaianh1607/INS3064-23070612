<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../views/ProductListView.php';
require_once __DIR__ . '/../views/ProductDetailView.php';
require_once __DIR__ . '/../views/ErrorView.php';

class ProductController
{
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);
    }

    public function index(): void
    {
        $view = new ProductListView($this->productModel->getAll());
        echo $view->render();
    }

    public function detail(int $id): void
    {
        $product = $this->productModel->getById($id);
        if ($product === null) {
            $this->notFound('The requested product could not be found.');
            return;
        }
        $view = new ProductDetailView($product);
        echo $view->render();
    }

    public function notFound(string $message = 'Page not found.'): void
    {
        http_response_code(404);
        $view = new ErrorView(404, $message);
        echo $view->render();
    }
}
