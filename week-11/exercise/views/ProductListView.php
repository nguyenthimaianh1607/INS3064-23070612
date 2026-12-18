<?php

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    private array $products;

    public function __construct(array $products)
    {
        parent::__construct('Product Catalog');
        $this->products = $products;
    }

    protected function renderBody(): string
    {
        $html = '<h1>Product Catalog</h1>';
        if (empty($this->products)) {
            return $html . '<p>No products available in the database.</p>';
        }

        $html .= '<table><thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead><tbody>';
        foreach ($this->products as $p) {
            $id    = (int) $p['id'];
            $name  = $this->escape((string) $p['name']);
            $cat   = $this->escape((string) $p['category_name']);
            $price = number_format((float) $p['price'], 2);
            $stock = (int) $p['stock'];
            $html .= "<tr><td>{$id}</td><td>{$name}</td><td>{$cat}</td><td>\${$price}</td><td>{$stock}</td>";
            $html .= '<td><a class="btn" href="index.php?action=detail&id=' . $id . '">Details</a></td></tr>';
        }
        $html .= '</tbody></table>';
        return $html;
    }
}
