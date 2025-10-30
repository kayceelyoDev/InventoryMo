<?php include __DIR__ . '/../../components/header.php';

$products = $controller->fetchLatestProduct();
$allProducts = $controller->fetchAllProduct();

if (!is_array($allProducts)) {
    $allProducts = [];
}

$countProducts = count($allProducts);


if (!is_array($products)) {
    $products = [];
}
?>

<div class="container-fluid p-4 bg-light">

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-primary bg-opacity-10 rounded p-3">
                <i class="fa-solid fa-box-open fa-2x text-primary"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="text-muted mb-1 small">Total Products</h6>
              <h3 class="fw-bold mb-0"><?= htmlspecialchars($countProducts) ?></h3>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-success bg-opacity-10 rounded p-3">
                <i class="fa-solid fa-tags fa-2x text-success"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="text-muted mb-1 small">Total Categories</h6>
              <h3 class="fw-bold mb-0">8</h3>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-warning bg-opacity-10 rounded p-3">
                <i class="fa-solid fa-truck fa-2x text-warning"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="text-muted mb-1 small">Total Suppliers</h6>
              <h3 class="fw-bold mb-0">4</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">
          <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Latest Products
        </h5>
        <a href="/inventory/views/dashboard/dashboard.php" class="btn btn-primary btn-sm text-white text-decoration-none">
          <i class="fa-solid fa-rotate me-1"></i>Refresh
        </a>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
      <table class="table table-hover align-middle mb-0">
          <thead class="bg-light text-muted small text-uppercase" style="position: sticky; top:0; z-index:1;">
            <tr>
              <th scope="col" class="fw-semibold">#</th>
              <th scope="col" class="fw-semibold">Product Name</th>
              <th scope="col" class="fw-semibold">Category</th>
              <th scope="col" class="fw-semibold">Price</th>
              <th scope="col" class="fw-semibold">Stock</th>
              <th scope="col" class="fw-semibold">Date Added</th>
            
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

<?php include __DIR__ . '/../../components/footer.php'; ?>