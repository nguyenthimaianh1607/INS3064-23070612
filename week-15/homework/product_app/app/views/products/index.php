<div class="page-header">
    <div>
        <h1>Products</h1>
        <p class="muted">Live search, category filtering, and CRUD powered by jQuery AJAX.</p>
    </div>
    <div class="header-actions">
        <button type="button" id="open-add-modal-btn" class="btn btn-primary">+ Add Product</button>
        <noscript>
            <a href="<?= Security::e(Security::url('/products/create')) ?>" class="btn btn-primary">+ Add Product</a>
        </noscript>
    </div>
</div>

<!-- Live Search & Category Filter Bar -->
<section class="card filter-card">
    <form id="filter-form" action="<?= Security::e(Security::url('/products')) ?>" method="GET" class="filter-bar">
        <div class="search-wrap">
            <input
                type="text"
                id="search-input"
                name="search"
                value="<?= Security::e($search) ?>"
                placeholder="Search products by name or SKU (300ms debounce)..."
                autocomplete="off"
            >
        </div>
        <select id="category-filter" name="category_id" aria-label="Filter by category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= Security::e($cat['id']) ?>" <?= ((int) $categoryId === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= Security::e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="button" id="reset-filters-btn" class="btn btn-secondary">Reset</button>
        <noscript>
            <button type="submit" class="btn btn-primary">Filter</button>
        </noscript>
    </form>
</section>

<!-- Product Table Card (Populated dynamically via AJAX) -->
<section class="card" id="products-page-root" data-ajax-products="true">
    <div class="table-meta">
        <span id="product-count-label" class="muted">Loading products...</span>
        <span id="inline-spinner" class="inline-spinner" style="display: none;">
            <span class="mini-spinner"></span> Syncing...
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Stock</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="product-table-body">
                <!-- Populated dynamically by public/js/app.js -->
            </tbody>
        </table>
    </div>

    <!-- Progressive Enhancement Fallback when JavaScript is disabled -->
    <noscript>
        <div class="table-wrap">
            <table>
                <tbody>
                    <?php if (empty($fallbackProducts)): ?>
                        <tr><td colspan="7" class="empty-cell">No products found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($fallbackProducts as $product): ?>
                            <?php require __DIR__ . '/_product_row.php'; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </noscript>
</section>

<!-- Add Product Modal (AJAX FormData Submission) -->
<div id="add-product-modal" class="modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="add-modal-title">
    <div class="modal-dialog">
        <div class="modal-header">
            <h2 id="add-modal-title">Add New Product</h2>
            <button type="button" class="modal-close" data-close-modal="add-product-modal" aria-label="Close">&times;</button>
        </div>

        <form id="ajax-product-form" action="<?= Security::e(Security::url('/products/store')) ?>" method="POST" enctype="multipart/form-data" novalidate>
            <?= Csrf::inputField() ?>

            <div class="modal-body">
                <div id="modal-form-alert" class="alert alert-error" style="display: none;" role="alert"></div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="modal_name">Product Name <span class="req">*</span></label>
                        <input type="text" id="modal_name" name="name" placeholder="e.g., Wireless Mouse" required>
                        <span class="field-error" data-error-for="name"></span>
                    </div>

                    <div class="form-group">
                        <label for="modal_sku">SKU <span class="req">*</span></label>
                        <input type="text" id="modal_sku" name="sku" placeholder="e.g., ELEC-MS02" required>
                        <span class="field-error" data-error-for="sku"></span>
                    </div>

                    <div class="form-group">
                        <label for="modal_category_id">Category <span class="req">*</span></label>
                        <select id="modal_category_id" name="category_id" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= Security::e($cat['id']) ?>"><?= Security::e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-error" data-error-for="category_id"></span>
                    </div>

                    <div class="form-group">
                        <label for="modal_price">Price (USD) <span class="req">*</span></label>
                        <input type="number" step="0.01" min="0" id="modal_price" name="price" placeholder="29.99" required>
                        <span class="field-error" data-error-for="price"></span>
                    </div>

                    <div class="form-group">
                        <label for="modal_stock">Stock Quantity <span class="req">*</span></label>
                        <input type="number" min="0" id="modal_stock" name="stock" value="10" required>
                        <span class="field-error" data-error-for="stock"></span>
                    </div>

                    <div class="form-group">
                        <label for="modal_image">Product Image (JPG, PNG, GIF &le; 2 MB)</label>
                        <input type="file" id="modal_image" name="image" accept=".jpg,.jpeg,.png,.gif">
                        <span class="field-error" data-error-for="image"></span>
                    </div>

                    <div class="form-group full-width">
                        <label for="modal_description">Description</label>
                        <textarea id="modal_description" name="description" rows="3" placeholder="Short product details..."></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="add-product-modal">Cancel</button>
                <button type="submit" id="save-product-btn" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-confirm-modal" class="modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="delete-modal-title">
    <div class="modal-dialog modal-sm">
        <div class="modal-header">
            <h2 id="delete-modal-title">Confirm Deletion</h2>
            <button type="button" class="modal-close" data-close-modal="delete-confirm-modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete <strong id="delete-product-name"></strong>? This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal="delete-confirm-modal">Cancel</button>
            <button type="button" id="confirm-delete-btn" class="btn btn-danger-solid">Delete Product</button>
        </div>
    </div>
</div>
