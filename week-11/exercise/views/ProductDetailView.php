<?php

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    private array $product;

    public function __construct(array $product)
    {
        parent::__construct('Product Detail — ' . ($product['name'] ?? 'Item'));
        $this->product = $product;
    }

    protected function renderBody(): string
    {
        $name  = $this->escape((string) $this->product['name']);
        $cat   = $this->escape((string) $this->product['category_name']);
        $price = number_format((float) $this->product['price'], 2);
        $stock = (int) $this->product['stock'];
        $id    = (int) $this->product['id'];

        return <<<HTML
<h1>{$name}</h1>
<p><strong>Product ID:</strong> #{$id}</p>
<p><strong>Category:</strong> {$cat}</p>
<p><strong>Price:</strong> \${$price}</p>
<p><strong>Available Stock:</strong> {$stock} units</p>
<p style="margin-top:20px;"><a class="btn btn-muted" href="index.php?action=list">&larr; Back to Product List</a></p>
HTML;
    }
}
