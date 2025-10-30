

<nav class="navbar navbar-expand-lg navbar-dark p-3 bg-primary shadow-sm sticky-top d-none d-lg-flex">
  <div class="container-fluid">
   <h2 class="fw-bold text-white mb-0">
      <i class="fa-solid fa-chart-line me-2"></i>Dashboard Overview
    </h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
      <i class="fa-solid fa-plus me-2"></i> Add Product
    </button>
  </div>
</nav>


<?php 
  include __DIR__ . "/../components/modals/addProduct.php"
?>



