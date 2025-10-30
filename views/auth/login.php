<?php include '../components/header.php' ?>
<?php
require_once __DIR__ . '/../../controler/auth-Controller.php';
$controller = new AuthController();

$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
  $result = $controller->loginUser($_POST['email'], $_POST['password']);
  
  if (!$result['success']) {
    $errorMessage = $result['message'];
  }
}

?>
<section class="vh-100 d-flex align-items-center justify-content-center bg-light">
  <div class="card shadow-sm border-0" style="max-width: 400px; width: 100%;">
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <h3 class="fw-bold text-primary mb-2">InventoryMo</h3>
        <p class="text-muted mb-0">Sign in to continue</p>
      </div>
      
      <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger text-center fw-semibold">
          <?= htmlspecialchars($errorMessage) ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password"
            required>
        </div>



        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <div class="text-center mt-4">
        <p class="text-muted mb-0">Don’t have an account?
          <a href="register.php" class="text-primary fw-semibold text-decoration-none">Register</a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php include '../components/footer.php' ?>