/* global $ */
(function ($) {
    'use strict';

    const baseUrl = ($('meta[name="app-base-url"]').attr('content') || '').replace(/\/$/, '');
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';

    // Configure default AJAX headers (CSRF token + XMLHttpRequest marker)
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    function apiUrl(path) {
        return baseUrl + path;
    }

    // Escape HTML entities before inserting JSON values into the DOM
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function truncateText(text, maxLen) {
        const str = String(text || '');
        return str.length > maxLen ? str.slice(0, maxLen) + '...' : str;
    }

    // Loading spinner controls
    let activeRequests = 0;

    function showLoading(useOverlay) {
        activeRequests++;
        $('#inline-spinner').show();
        if (useOverlay) {
            $('#loading-overlay').addClass('visible').attr('aria-hidden', 'false');
        }
    }

    function hideLoading() {
        activeRequests = Math.max(0, activeRequests - 1);
        if (activeRequests === 0) {
            $('#inline-spinner').hide();
            $('#loading-overlay').removeClass('visible').attr('aria-hidden', 'true');
        }
    }

    // Toast notifications (auto-dismiss)
    function showToast(message, type, retryCallback) {
        const toastClass = type === 'error' ? 'toast-error' : 'toast-success';
        const $toast = $('<div class="toast ' + toastClass + '"></div>');
        const $msg = $('<span class="toast-msg"></span>').text(message);
        $toast.append($msg);

        if (typeof retryCallback === 'function') {
            const $retryBtn = $('<button type="button" class="toast-retry">Retry</button>');
            $retryBtn.on('click', function () {
                $toast.remove();
                retryCallback();
            });
            $toast.append($retryBtn);
        }

        const $close = $('<button type="button" class="toast-close" aria-label="Dismiss">&times;</button>');
        $close.on('click', function () {
            $toast.fadeOut(200, function () { $(this).remove(); });
        });
        $toast.append($close);

        $('#toast-container').append($toast);
        $toast.hide().fadeIn(200);

        setTimeout(function () {
            $toast.fadeOut(300, function () { $(this).remove(); });
        }, type === 'error' ? 6000 : 3500);
    }

    // Modal helpers
    function openModal(modalId) {
        $('#' + modalId).addClass('open').attr('aria-hidden', 'false');
    }

    function closeModal(modalId) {
        $('#' + modalId).removeClass('open').attr('aria-hidden', 'true');
    }

    // Build a single product table row from JSON
    function buildProductRow(product) {
        const imageHtml = product.image_url
            ? '<img src="' + escapeHtml(product.image_url) + '" alt="' + escapeHtml(product.name) + '" class="thumb">'
            : '<div class="thumb-placeholder">No Img</div>';

        const descHtml = product.description
            ? '<div class="sub-text">' + escapeHtml(truncateText(product.description, 70)) + '</div>'
            : '';

        return $(
            '<tr data-product-id="' + escapeHtml(product.id) + '">' +
                '<td>' + imageHtml + '</td>' +
                '<td><strong>' + escapeHtml(product.name) + '</strong>' + descHtml + '</td>' +
                '<td><span class="code-pill">' + escapeHtml(product.sku) + '</span></td>' +
                '<td><span class="badge">' + escapeHtml(product.category_name) + '</span></td>' +
                '<td class="text-right">$' + escapeHtml(product.price) + '</td>' +
                '<td class="text-center">' + escapeHtml(product.stock) + '</td>' +
                '<td class="text-right actions-cell">' +
                    '<a href="' + escapeHtml(product.edit_url) + '" class="btn btn-sm btn-secondary">Edit</a> ' +
                    '<button type="button" class="btn btn-sm btn-danger js-delete-product" ' +
                        'data-id="' + escapeHtml(product.id) + '" ' +
                        'data-name="' + escapeHtml(product.name) + '">Delete</button>' +
                '</td>' +
            '</tr>'
        );
    }

    function updateProductCount() {
        const count = $('#product-table-body tr[data-product-id]').length;
        $('#product-count-label').text(count === 1 ? 'Showing 1 product' : 'Showing ' + count + ' products');
    }

    function renderEmptyState(message) {
        $('#product-table-body').html(
            '<tr class="empty-row"><td colspan="7" class="empty-cell">' + escapeHtml(message) + '</td></tr>'
        );
        updateProductCount();
    }

    function renderProducts(products) {
        const $tbody = $('#product-table-body');
        $tbody.empty();

        if (!Array.isArray(products) || products.length === 0) {
            renderEmptyState('No products found matching your search or filter.');
            return;
        }

        products.forEach(function (product) {
            $tbody.append(buildProductRow(product));
        });
        updateProductCount();
    }

    // Parse jQuery XHR error into a friendly message
    function extractErrorMessage(xhr, fallback) {
        if (xhr.status === 0) {
            return 'Network error: please check your connection and try again.';
        }
        if (xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        return fallback || 'Something went wrong. Please try again.';
    }

    // Only activate product AJAX logic on the Products page
    $(function () {
        if ($('#products-page-root').length === 0) {
            return;
        }

        let searchTimer = null;
        let pendingDelete = { id: null, $row: null };

        // 1. Load products via GET /api/products
        function loadProducts(useOverlay) {
            const searchTerm = $.trim($('#search-input').val() || '');
            const categoryId = $('#category-filter').val() || '';

            showLoading(Boolean(useOverlay));

            $.ajax({
                url: apiUrl('/api/products'),
                method: 'GET',
                dataType: 'json',
                data: {
                    search: searchTerm,
                    category_id: categoryId
                },
                success: function (response) {
                    if (response && response.success) {
                        renderProducts(response.data);
                    } else {
                        const msg = (response && response.message) || 'Could not load products.';
                        renderEmptyState(msg);
                        showToast(msg, 'error', function () { loadProducts(true); });
                    }
                },
                error: function (xhr) {
                    const msg = extractErrorMessage(xhr, 'Something went wrong while loading products.');
                    $('#product-table-body').html(
                        '<tr class="empty-row"><td colspan="7" class="empty-cell">' +
                            escapeHtml(msg) +
                            ' <button type="button" class="btn btn-sm btn-secondary js-retry-load">Retry</button>' +
                        '</td></tr>'
                    );
                    showToast(msg, 'error', function () { loadProducts(true); });
                },
                complete: function () {
                    hideLoading();
                }
            });
        }

        // Retry button inside table error state
        $(document).on('click', '.js-retry-load', function () {
            loadProducts(true);
        });

        // 2. Live Search with 300ms debounce
        $('#search-input').on('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                loadProducts(false);
            }, 300);
        });

        // Prevent full page reload if user presses Enter in search box
        $('#filter-form').on('submit', function (e) {
            e.preventDefault();
            clearTimeout(searchTimer);
            loadProducts(false);
        });

        // 3. Category Filter without reload
        $('#category-filter').on('change', function () {
            clearTimeout(searchTimer);
            loadProducts(false);
        });

        // Reset search & category filter
        $('#reset-filters-btn').on('click', function () {
            $('#search-input').val('');
            $('#category-filter').val('');
            loadProducts(false);
        });

        // 4. Add Product Modal controls
        function clearModalErrors() {
            $('#modal-form-alert').hide().text('');
            $('#ajax-product-form .field-error').text('');
            $('#ajax-product-form .is-invalid').removeClass('is-invalid');
        }

        $('#open-add-modal-btn').on('click', function () {
            clearModalErrors();
            $('#ajax-product-form')[0].reset();
            openModal('add-product-modal');
            $('#modal_name').trigger('focus');
        });

        $('[data-close-modal]').on('click', function () {
            closeModal($(this).data('close-modal'));
        });

        $('.modal-backdrop').on('click', function (e) {
            if (e.target === this) {
                closeModal($(this).attr('id'));
            }
        });

        // Submit Add Product form via AJAX with FormData (supports image upload)
        $('#ajax-product-form').on('submit', function (e) {
            e.preventDefault();
            clearModalErrors();

            const formEl = this;
            const formData = new FormData(formEl);
            formData.set('csrf_token', csrfToken);

            $('#save-product-btn').prop('disabled', true).text('Saving...');
            showLoading(true);

            $.ajax({
                url: apiUrl('/api/products'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (response) {
                    if (response && response.success && response.data) {
                        const $tbody = $('#product-table-body');
                        $tbody.find('.empty-row').remove();

                        const $newRow = buildProductRow(response.data).hide();
                        $tbody.prepend($newRow);
                        $newRow.fadeIn(300);

                        updateProductCount();
                        formEl.reset();
                        closeModal('add-product-modal');
                        showToast(response.message || 'Product created successfully.', 'success');
                    } else {
                        const msg = (response && response.message) || 'Could not create product.';
                        $('#modal-form-alert').text(msg).show();
                    }
                },
                error: function (xhr) {
                    const res = xhr.responseJSON;
                    if (res && res.errors && typeof res.errors === 'object') {
                        $.each(res.errors, function (field, message) {
                            $('#ajax-product-form [data-error-for="' + field + '"]').text(message);
                            $('#modal_' + field).addClass('is-invalid');
                        });
                        $('#modal-form-alert').text(res.message || 'Please fix the highlighted errors.').show();
                    } else {
                        const msg = extractErrorMessage(xhr, 'Something went wrong. Please try again.');
                        $('#modal-form-alert').text(msg).show();
                        showToast(msg, 'error');
                    }
                },
                complete: function () {
                    $('#save-product-btn').prop('disabled', false).text('Save Product');
                    hideLoading();
                }
            });
        });

        // 5. Delete Product via AJAX (delegated click handler)
        $('#product-table-body').on('click', '.js-delete-product', function () {
            const $btn = $(this);
            pendingDelete = {
                id: $btn.data('id'),
                $row: $btn.closest('tr')
            };
            $('#delete-product-name').text($btn.data('name'));
            openModal('delete-confirm-modal');
        });

        $('#confirm-delete-btn').on('click', function () {
            if (!pendingDelete.id) {
                return;
            }

            const deleteId = pendingDelete.id;
            const $row = pendingDelete.$row;

            $('#confirm-delete-btn').prop('disabled', true).text('Deleting...');
            showLoading(true);

            $.ajax({
                url: apiUrl('/api/products/' + encodeURIComponent(deleteId)),
                method: 'DELETE',
                dataType: 'json',
                success: function (response) {
                    closeModal('delete-confirm-modal');
                    if (response && response.success) {
                        $row.fadeOut(300, function () {
                            $(this).remove();
                            if ($('#product-table-body tr[data-product-id]').length === 0) {
                                renderEmptyState('No products remaining.');
                            } else {
                                updateProductCount();
                            }
                        });
                        showToast(response.message || 'Product deleted successfully.', 'success');
                    } else {
                        showToast((response && response.message) || 'Could not delete product.', 'error');
                    }
                },
                error: function (xhr) {
                    closeModal('delete-confirm-modal');
                    showToast(extractErrorMessage(xhr, 'Failed to delete product. Please try again.'), 'error');
                },
                complete: function () {
                    $('#confirm-delete-btn').prop('disabled', false).text('Delete Product');
                    pendingDelete = { id: null, $row: null };
                    hideLoading();
                }
            });
        });

        // Initial dynamic load on page ready
        loadProducts(true);
    });
})(jQuery);
