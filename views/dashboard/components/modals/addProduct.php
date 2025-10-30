<?php

require_once __DIR__ . '/../../../../controler/productController.php';

$controller = new ProductController();
$errorMessage = null;

if (
    $_SERVER['REQUEST_METHOD'] === "POST" &&
    isset($_POST['productName'], $_POST['productCategory'], $_POST['productQuantity'], $_POST['productPrice'])
) {
    if (isset($_POST['action']) && $_POST['action'] === 'create') {
        $result = $controller->addProduct(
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


<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="addProductLabel">
                        <i class="fa-solid fa-box-circle-plus me-2"></i>Add New Product
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger border-0 rounded-0 bg-danger bg-opacity-10 border-danger border-opacity-25">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                            <span class="fw-semibold"><?= htmlspecialchars($errorMessage) ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-tag me-1 text-muted"></i>Product Name
                            </label>
                            <input type="text" name="productName" class="form-control border-1 py-2" 
                                placeholder="Enter product name" required>
                        </div>

                     
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-folder me-1 text-muted"></i>Category
                            </label>
                            <select class="form-select border-1 py-2" required name="productCategory">
                                <option value="" selected disabled>Select Category</option>
                                <option value="Electronics">
                                    <i class="fa-solid fa-laptop me-1"></i>Electronics
                                </option>
                                <option value="Clothing">
                                    <i class="fa-solid fa-shirt me-1"></i>Clothing
                                </option>
                                <option value="Accessories">
                                    <i class="fa-solid fa-glasses me-1"></i>Accessories
                                </option>
                                <option value="Home & Living">
                                    <i class="fa-solid fa-house me-1"></i>Home & Living
                                </option>
                                <option value="Foods">
                                    <i class="fa-solid fa-utensils me-1"></i>Foods
                                </option>
                                <option value="Drinks">
                                    <i class="fa-solid fa-mug-hot me-1"></i>Drinks
                                </option>
                                <option value="Furniture">
                                    <i class="fa-solid fa-couch me-1"></i>Furniture
                                </option>
                                <option value="Others">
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
                                <input type="number" class="form-control border-start-0 py-2" 
                                    placeholder="0.00" step="0.01" min="0" required name="productPrice">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa-solid fa-boxes-stacked me-1 text-muted"></i>Stock Quantity
                            </label>
                            <input type="number" class="form-control border-1 py-2" 
                                placeholder="0" min="0" required name="productQuantity">
                        </div>

       
                        <div class="col-12">
                            <div class="alert alert-info border-0 bg-light mb-0">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fa-solid fa-circle-info text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <small class="text-muted">
                                            Fill in all the required details to add a new product to your inventory.
                                        </small>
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
                        <i class="fa-solid fa-floppy-disk me-1"></i>Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>