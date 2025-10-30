<?php

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['productName'], $_POST['productCategory'], $_POST['productQuantity'], $_POST['productPrice'])) {

    if (isset($_POST['action']) && $_POST['action'] === 'update') {
        $result = $controller->updateProduct(
            $_POST['productId'],
            $_POST['productName'],
            $_POST['productCategory'],
            $_POST['productQuantity'],
            $_POST['productPrice']
        );

       if (!$result['success']) {
            $errorMessage = $result['message'];
        }
    }
}

?>

<div class="modal fade" id="updateProductModal<?= $productId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-pen-to-square me-2"></i>Update Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="productId" value="<?= $productId ?>">

                
                    <div class="alert alert-info border-0 bg-light mb-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fa-solid fa-circle-info text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <small class="text-muted">Updating: <strong><?= htmlspecialchars($product['product_name']) ?></strong></small>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-tag me-1 text-muted"></i>Product Name
                            </label>
                            <input type="text" class="form-control border-1 py-2" name="productName"
                                value="<?= htmlspecialchars($product['product_name']) ?>" 
                                placeholder="Enter product name" required>
                        </div>

                     
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-folder me-1 text-muted"></i>Category
                            </label>
                            <select class="form-select border-1 py-2" name="productCategory" required>
                                <option value="">Select Category</option>
                                <option value="Electronics" <?= $product['product_category'] == 'Electronics' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-laptop me-1"></i>Electronics
                                </option>
                                <option value="Clothing" <?= $product['product_category'] == 'Clothing' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-shirt me-1"></i>Clothing
                                </option>
                                <option value="Accessories" <?= $product['product_category'] == 'Accessories' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-glasses me-1"></i>Accessories
                                </option>
                                <option value="Home & Living" <?= $product['product_category'] == 'Home & Living' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-house me-1"></i>Home & Living
                                </option>
                                <option value="Foods" <?= $product['product_category'] == 'Foods' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-utensils me-1"></i>Foods
                                </option>
                                <option value="Drinks" <?= $product['product_category'] == 'Drinks' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-mug-hot me-1"></i>Drinks
                                </option>
                                <option value="Furniture" <?= $product['product_category'] == 'Furniture' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-couch me-1"></i>Furniture
                                </option>
                                <option value="Others" <?= $product['product_category'] == 'Others' ? 'selected' : '' ?>>
                                    <i class="fa-solid fa-cube me-1"></i>Others
                                </option>
                            </select>
                        </div>

         
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-tag me-1 text-muted"></i>Price
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">₱</span>
                                <input type="number" class="form-control border-start-0 py-2" name="productPrice"
                                    value="<?= htmlspecialchars($product['product_price']) ?>" 
                                    step="0.01" min="0" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-boxes-stacked me-1 text-muted"></i>Stock Quantity
                            </label>
                            <input type="number" class="form-control border-1 py-2" name="productQuantity"
                                value="<?= htmlspecialchars($product['product_quantity']) ?>" 
                                min="0" placeholder="0" required>
                        </div>

             
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body py-3">
                                    <div class="row text-center">
                                        <div class="col-6 border-end">
                                            <small class="text-muted d-block">Current Price</small>
                                            <span class="fw-bold text-success">₱<?= number_format(htmlspecialchars($product['product_price']), 2) ?></span>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Current Stock</small>
                                            <?php 
                                                $stock = htmlspecialchars($product['product_quantity']);
                                                $badgeClass = $stock > 20 ? 'bg-success' : ($stock > 5 ? 'bg-warning' : 'bg-danger');
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $stock ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                        <i class="fa-solid fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i>Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>