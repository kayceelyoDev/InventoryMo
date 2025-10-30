<?php include 'components/header.php' ?>
<?php include 'components/navigation.php' ?>


<section class="bg-light py-5" id="home">
  <div class="container py-5">
    <div class="row align-items-center g-5">

      <div class="col-lg-6">
        <h1 class="display-4 fw-bold mb-4">Manage Your Inventory Smarter</h1>
        <p class="lead text-muted mb-4">
          Streamline your product tracking with <strong>InventoryMo</strong> — a modern and secure inventory management system designed to help you monitor, organize, and grow your business efficiently.
        </p>
        <div class="d-flex flex-column flex-sm-row gap-3">
          <a href="views/auth/register.php" class="btn btn-primary btn-lg px-5">Get Started</a>
          <a href="views/auth/login.php" class="btn btn-outline-secondary btn-lg px-5">Login</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 400px;">
          <span class="text-muted fs-5">Inventory Dashboard Preview</span>
        </div>
      </div>
    </div>
  </div>
</section>



<?php include 'components/about.php' ?>
<?php include 'components/services.php' ?>
<?php include 'components/contact.php' ?>



<?php include 'components/footer.php' ?>