<?php
$products = $controller->fetchAllProduct();



?>

<div class="container-fluid py-4 bg-light">

  <!-- Filters Section -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <!-- Search -->
        <div class="col-md-4">
          <label class="form-label text-muted small mb-1">
            <i class="fa-solid fa-magnifying-glass me-1"></i>Search
          </label>
          <div class="input-group shadow-sm rounded">
            <span class="input-group-text bg-light border-end-0">
              <i class="fa-solid fa-search text-muted"></i>
            </span>
            <input id="searchInput" type="text" class="form-control border-start-0" placeholder="Search products...">
          </div>
        </div>

        <!-- Category Filter -->
        <div class="col-md-4">
          <label class="form-label text-muted small mb-1">
            <i class="fa-solid fa-tags me-1"></i>Category
          </label>
          <select id="categoryFilter" class="form-select shadow-sm">
            <option value="All">All Categories</option>
            <option>Electronics</option>
            <option>Clothing</option>
            <option>Accessories</option>
            <option>Home & Living</option>
            <option>Foods</option>
            <option>Drinks</option>
            <option>Furniture</option>
            <option>Others</option>
          </select>
        </div>

        <!-- Date Range Filter -->
        <div class="col-md-4">
          <label class="form-label text-muted small mb-1">
            <i class="fa-solid fa-calendar-days me-1"></i>Date Range
          </label>
          <select id="dateFilter" class="form-select shadow-sm">
            <option value="All">All Time</option>
            <option value="Week">This Week</option>
            <option value="Month">This Month</option>
            <option value="3Months">Last 3 Months</option>
            <option value="Year">This Year</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Product Table Section -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
      <h5 class="fw-semibold mb-0">
        <i class="fa-solid fa-box-open me-2 text-primary"></i>Products
      </h5>
      <div class="d-flex gap-2">
        <a href="/inventory/views/dashboard/productDashboard.php" class="btn btn-outline-primary btn-sm">
          <i class="fa-solid fa-rotate me-1"></i>Refresh
        </a>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
          <i class="fa-solid fa-plus me-1"></i>Add Product
        </button>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive" style="max-height: 600px; overflow-y:auto;">
        <table class="table table-hover align-middle mb-0">
          <thead class="bg-light text-muted small text-uppercase" style="position: sticky; top:0; z-index:1;">
            <tr>
              <th scope="col" class="fw-semibold">#</th>
              <th scope="col" class="fw-semibold">Product Name</th>
              <th scope="col" class="fw-semibold">Category</th>
              <th scope="col" class="fw-semibold">Price</th>
              <th scope="col" class="fw-semibold">Stock</th>
              <th scope="col" class="fw-semibold">Date Added</th>
              <th scope="col" class="fw-semibold text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="productTable">
            <?php if (!empty($products)): ?>
              <?php foreach ($products as $index => $product): ?>
                <?php $productId = $product['product_id']; ?>
                <tr class="align-middle">
                  <td class="text-muted"><?= htmlspecialchars($product['product_id']) ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($product['product_name']) ?></td>
                  <td><?= htmlspecialchars($product['product_category']) ?></td>
                  <td>₱<?= htmlspecialchars($product['product_price']) ?></td>
                  <td>
                    <?php
                    $stock = htmlspecialchars($product['product_quantity']);
                    $badgeClass = $stock > 20 ? 'bg-success' : ($stock > 5 ? 'bg-warning' : 'bg-danger');
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= $stock ?></span>
                  </td>
                  <td class="text-muted small"><?= htmlspecialchars($product['date_added']) ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                      data-bs-target="#updateProductModal<?= $productId ?>">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                      data-bs-target="#deleteProductModal<?= $productId ?>">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </td>
                </tr>

                <?php include __DIR__ . '/../components/modals/updateProduct.php'; ?>

                <?php include __DIR__ . '/../components/modals/deleteProduct.php'; ?>
                

              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-5">
                  <div class="py-5 text-muted">
                    <i class="fa-solid fa-inbox display-1 opacity-25 d-block mb-3"></i>
                    <h5 class="fw-semibold mb-2">No Products Found</h5>
                    <p class="mb-4">Start by adding your first product.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                      <i class="fa-solid fa-plus-circle me-2"></i>Add Product
                    </button>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>