<?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if (isset($_POST['action']) && $_POST['action'] === 'delete'){
            $controller -> deleteProduct(
                $_POST['product_id'],
            );
        }
    }
?>

<div class="modal fade" id="deleteProductModal<?= $productId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>Delete Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="product_id" value="<?= $productId ?>">
                    <p class="mb-2">Are you sure you want to delete this product?</p>
                    <div class="alert alert-warning mb-0">
                        <strong><?= htmlspecialchars($product['product_name']) ?></strong>
                        <p class="mb-0 mt-2 small">This action cannot be undone.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-trash-can me-1"></i>Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>