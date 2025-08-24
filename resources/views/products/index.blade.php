<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .table th {
            background-color: #495057;
            color: white;
            font-weight: 600;
        }
        .btn-edit {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .edit-mode {
            background-color: #fff3cd;
        }
        .loading {
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-boxes"></i> Product Inventory System
                </h1>
            </div>
        </div>

        <!-- Product Form -->
        <div class="row mb-5">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-plus"></i> Add New Product
                        </h4>
                    </div>
                    <div class="card-body">
                        <form id="productForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label">Quantity in Stock *</label>
                                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price per Item ($) *</label>
                                        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="fas fa-plus"></i> Add Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <!-- Products Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-list"></i> Product Inventory
                        </h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0" id="productsTable">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity in Stock</th>
                                        <th>Price per Item</th>
                                        <th>Datetime Submitted</th>
                                        <th>Total Value</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="productsTableBody">
                                    @foreach($products as $product)
                                    <tr data-id="{{ $product->id }}">
                                        <td class="name">{{ $product->name }}</td>
                                        <td class="quantity">{{ $product->quantity }}</td>
                                        <td class="price">${{ number_format($product->price, 2) }}</td>
                                        <td class="created_at">{{ $product->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td class="total_value">${{ number_format($product->total_value, 2) }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-warning btn-edit" onclick="editProduct({{ $product->id }})">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteProduct({{ $product->id }})">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="total-row">
                                        <td colspan="4"><strong>TOTAL SUM</strong></td>
                                        <td><strong id="totalSum">${{ number_format($totalSum, 2) }}</strong></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        // CSRF setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Add Product Form Submit
        $('#productForm').on('submit', function(e) {
            e.preventDefault();
            
            const btn = $('#submitBtn');
            const originalText = btn.html();
            btn.html('<i class="fas fa-spinner fa-spin"></i> Adding...').prop('disabled', true);

            $.ajax({
                url: '/api/products',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    showAlert('success', response.message);
                    $('#productForm')[0].reset();
                    $('.form-control').removeClass('is-invalid');
                    loadProducts();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    $('.form-control').removeClass('is-invalid');
                    
                    if (errors) {
                        Object.keys(errors).forEach(field => {
                            const input = $(`[name="${field}"]`);
                            input.addClass('is-invalid');
                            input.siblings('.invalid-feedback').text(errors[field][0]);
                        });
                    }
                    
                    showAlert('danger', 'Please check your input and try again.');
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });

        // Load Products
        function loadProducts() {
            $.ajax({
                url: '/api/products',
                type: 'GET',
                success: function(response) {
                    updateProductsTable(response.products);
                    $('#totalSum').text('$' + parseFloat(response.total_sum).toFixed(2));
                }
            });
        }

        // Update Products Table
        function updateProductsTable(products) {
            let tbody = '';
            
            products.forEach(product => {
                tbody += `
                    <tr data-id="${product.id}">
                        <td class="name">${product.name}</td>
                        <td class="quantity">${product.quantity}</td>
                        <td class="price">$${parseFloat(product.price).toFixed(2)}</td>
                        <td class="created_at">${new Date(product.created_at).toLocaleString()}</td>
                        <td class="total_value">$${parseFloat(product.total_value).toFixed(2)}</td>
                        <td>
                            <button class="btn btn-sm btn-warning btn-edit" onclick="editProduct(${product.id})">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                `;
            });

            // Calculate total sum
            const totalSum = products.reduce((sum, product) => sum + parseFloat(product.total_value), 0);
            
            tbody += `
                <tr class="total-row">
                    <td colspan="4"><strong>TOTAL SUM</strong></td>
                    <td><strong>$${totalSum.toFixed(2)}</strong></td>
                    <td></td>
                </tr>
            `;
            
            $('#productsTableBody').html(tbody);
        }

        // Edit Product
        function editProduct(id) {
            const row = $(`tr[data-id="${id}"]`);
            const name = row.find('.name').text();
            const quantity = row.find('.quantity').text();
            const price = row.find('.price').text().replace('$', '');

            row.addClass('edit-mode');
            row.find('td:not(:last-child):not(:nth-child(4))').each(function(index) {
                const currentText = $(this).text();
                let input = '';
                
                switch(index) {
                    case 0: // name
                        input = `<input type="text" class="form-control form-control-sm edit-name" value="${name}">`;
                        break;
                    case 1: // quantity
                        input = `<input type="number" class="form-control form-control-sm edit-quantity" value="${quantity}" min="0">`;
                        break;
                    case 2: // price
                        input = `<input type="number" class="form-control form-control-sm edit-price" value="${price}" min="0" step="0.01">`;
                        break;
                    case 4: // total value (calculated, so skip)
                        return;
                }
                
                if (input && index !== 3 && index !== 4) {
                    $(this).html(input);
                }
            });

            row.find('td:last-child').html(`
                <button class="btn btn-sm btn-success" onclick="saveProduct(${id})">
                    <i class="fas fa-check"></i> Save
                </button>
                <button class="btn btn-sm btn-secondary" onclick="cancelEdit(${id})">
                    <i class="fas fa-times"></i> Cancel
                </button>
            `);
        }

        // Save Product
        function saveProduct(id) {
            const row = $(`tr[data-id="${id}"]`);
            const name = row.find('.edit-name').val();
            const quantity = row.find('.edit-quantity').val();
            const price = row.find('.edit-price').val();

            $.ajax({
                url: `/api/products/${id}`,
                type: 'PUT',
                data: {
                    name: name,
                    quantity: quantity,
                    price: price
                },
                success: function(response) {
                    showAlert('success', response.message);
                    loadProducts();
                },
                error: function(xhr) {
                    showAlert('danger', 'Error updating product. Please try again.');
                    loadProducts();
                }
            });
        }

        // Cancel Edit
        function cancelEdit(id) {
            loadProducts();
        }

        // Delete Product
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                $.ajax({
                    url: `/api/products/${id}`,
                    type: 'DELETE',
                    success: function(response) {
                        showAlert('success', response.message);
                        loadProducts();
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error deleting product. Please try again.');
                    }
                });
            }
        }

        // Show Alert
        function showAlert(type, message) {
            const alert = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('#alertContainer').html(alert);
            
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 5000);
        }
    </script>
</body>
</html>