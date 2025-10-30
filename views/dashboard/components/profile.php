<?php include __DIR__ . '/../../components/header.php'; 

?>

<div class="px-4 py-5">
  <div class="d-flex flex-column align-items-start gap-3">
    <div class="d-flex align-items-center gap-3">
      <i class="fa-solid fa-user-circle fa-4x text-primary"></i>
      <div>
        <?php

        echo '<h1>' . htmlspecialchars($_SESSION['user']['username'] ?? 'Guest User') . '</h1>'
          ?>
        <?php

        echo '<p>' . htmlspecialchars($_SESSION['user']['email'] ?? 'Guest User') . '</p>'
          ?>
      </div>
    </div>

    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#updateUsernameModal">
        <i class="fa-solid fa-pen me-1"></i> Update Username
      </button>
      <a href="/inventory/views/auth/logout.php" class="btn btn-outline-danger">
        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
      </a>
    </div>
  </div>
</div>

<div class="modal fade" id="updateUsernameModal" tabindex="-1" aria-labelledby="updateUsernameModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold" id="updateUsernameModalLabel">
          <i class="fa-solid fa-user-edit me-2"></i>Update Username
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="updateUsername.php" method="POST">
        <div class="modal-body p-4">

          <div class="alert alert-info border-0 bg-light mb-4">
            <div class="d-flex">
              <div class="flex-shrink-0">
                <i class="fa-solid fa-circle-info text-primary"></i>
              </div>
              <div class="flex-grow-1 ms-2">
                <small class="text-muted">Updating username for your account</small>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label for="newUsername" class="form-label fw-semibold text-dark mb-2">
              <i class="fa-solid fa-user me-1 text-muted"></i>New Username
            </label>
            <input type="text" name="username" id="newUsername" class="form-control border-1 py-2" 
              placeholder="Enter new username" required 
              value="<?= htmlspecialchars($_SESSION['user']['username'] ?? 'Guest User') ?>">
          </div>


          <div class="card border-0 bg-light">
            <div class="card-body py-3">
              <h6 class="small fw-semibold text-muted mb-2">
                <i class="fa-solid fa-lightbulb me-1"></i>Username Guidelines
              </h6>
              <ul class="small text-muted mb-0 ps-3">
                <li>3-20 characters long</li>
                <li>Letters, numbers, and underscores only</li>
                <li>Must be unique</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0 bg-light rounded-bottom">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
            <i class="fa-solid fa-times me-1"></i>Cancel
          </button>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fa-solid fa-floppy-disk me-1"></i>Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../components/footer.php'; ?>