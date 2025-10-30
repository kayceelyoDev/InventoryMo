<?php include '../components/header.php' ?>
<?php
require_once __DIR__ . '/../../controler/auth-Controller.php';

$controller = new AuthController();


$errorMessage = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if ($_POST['password'] === $_POST['confirm_password']) {
    $result = $controller-> addUser ($_POST['email'], $_POST['password'], $_POST['username']);
  
    if(!$result['success']){
      $errorMessage = $result['message'];
    }
  }else{
    $errorMessage = "Confirm password dont match to password";
  }
}

?>

<section class="vh-100 d-flex align-items-center justify-content-center bg-light">
  <div class="card shadow-sm border-0" style="max-width: 450px; width: 100%;">
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <h3 class="fw-bold text-primary mb-2">Create Account</h3>
        <p class="text-muted mb-0">Join InventoryMo and manage your products with ease</p>
      </div>

      <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger text-center fw-semibold">
          <?= htmlspecialchars($errorMessage) ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label for="fullname" class="form-label fw-semibold">Full Name</label>
          <input type="text" class="form-control" id="fullname" name="username" placeholder="Enter Username..."
            required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email..." required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter password..."
            required>
        </div>

        <div class="mb-3">
          <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password"
            placeholder="Confirm password..." required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>
      </form>

      <div class="text-center mt-4">
        <p class="text-muted mb-0">Already have an account?
          <a href="login.php" class="text-primary fw-semibold text-decoration-none">Login here</a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php include '../components/footer.php' ?>