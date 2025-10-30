<?php


if (isset($_POST['logout'])) {
  // Destroy session and redirect to login page
  session_unset();
  session_destroy();
  header("Location: /inventory");
  exit;
}
?>

<div class="d-flex flex-column flex-lg-row min-vh-100">

  <!-- Mobile Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-primary text-white d-lg-none">
    <div class="container-fluid">
      <h4 class="navbar-brand text-white fw-bold mb-0">
        <i class="fa-solid fa-boxes-stacked me-2"></i>Inventory
      </h4>
      <button class="btn btn-outline-light" type="button" data-bs-toggle="modal" data-bs-target="#mobileMenu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </nav>

  <!-- Desktop Sidebar -->
  <nav class="bg-primary text-white p-3 d-none d-lg-flex flex-column" style="width: 250px;">
    <!-- Logo/Brand Section -->
    <div class="text-center border-bottom border-light border-opacity-25 pb-3 mb-3">
      <div class="mb-2">
        <i class="fa-solid fa-boxes-stacked fa-2x"></i>
      </div>
      <h5 class="fw-bold mb-1">Inventory</h5>
      <small class="text-white-50 d-block">Management</small>
    </div>

    <!-- User Profile Section -->
    <div class="mb-3">
      <div class="d-flex align-items-center bg-white bg-opacity-10 rounded p-2">
        <div class="me-2">
          <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px;">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
        <div class="flex-grow-1 text-truncate">
          <div class="fw-semibold text-white text-truncate small">
            <?php
            echo htmlspecialchars($_SESSION['user']['username'] ?? 'Guest User');
            ?>

          </div>

        </div>
      </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="nav flex-column mb-auto">
      <li class="nav-item mb-2">
        <a href="/inventory/views/dashboard/dashboard.php"
          class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
          <i class="fa-solid fa-chart-line me-2"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="/inventory/views/dashboard/productDashboard.php"
          class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
          <i class="fa-solid fa-box me-2"></i>
          <span>Products</span>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="/inventory/views/dashboard/profiledashboard.php"
          class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
          <i class="fa-solid fa-user-circle me-2"></i>
          <span>Profile</span>
        </a>
      </li>
    </ul>

    <!-- Logout Section -->
    <form method="POST" class="mt-3 pt-3 border-top border-light border-opacity-25">
      <button type="submit" name="logout"
        class="nav-link text-white bg-danger d-flex align-items-center rounded px-2 py-2 fw-semibold border-0 w-100"
        data-bs-dismiss="modal">
        <i class="fa-solid fa-right-from-bracket me-2"></i>
        <span>Logout</span>
      </button>
    </form>

  </nav>

  <!-- Mobile Menu Modal -->
  <div class="modal fade" id="mobileMenu" tabindex="-1" aria-labelledby="mobileMenuLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-sm-down">
      <div class="modal-content bg-primary text-white">
        <div class="modal-header border-bottom border-light border-opacity-25">
          <h5 class="modal-title fw-bold">
            <i class="fa-solid fa-boxes-stacked me-2"></i>Navigation
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Mobile User Profile -->
          <div class="mb-3 pb-3 border-bottom border-light border-opacity-25">
            <div class="d-flex align-items-center bg-white bg-opacity-10 rounded p-2">
              <div class="me-2">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center"
                  style="width: 40px; height: 40px;">
                  <i class="fa-solid fa-user"></i>
                </div>
              </div>
              <div class="flex-grow-1 text-truncate">
                <div class="fw-semibold text-white text-truncate small">
                  <?php

                  echo htmlspecialchars($_SESSION['user']['username'] ?? 'Guest User');
                  ?>

                </div>

              </div>
            </div>
          </div>

          <!-- Mobile Navigation Links -->
          <ul class="nav flex-column mb-auto">
            <li class="nav-item mb-2">
              <a href="/inventory/views/dashboard/dashboard.php"
                class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
                <i class="fa-solid fa-chart-line me-2"></i>
                <span>Dashboard</span>
              </a>
            </li>
            <li class="nav-item mb-2">
              <a href="/inventory/views/dashboard/productDashboard.php"
                class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
                <i class="fa-solid fa-box me-2"></i>
                <span>Products</span>
              </a>
            </li>
            <li class="nav-item mb-2">
              <a href="/inventory/views/dashboard/profiledashboard.php"
                class="nav-link text-white d-flex align-items-center rounded px-2 py-2">
                <i class="fa-solid fa-user-circle me-2"></i>
                <span>Profile</span>
              </a>
            </li>
          </ul>

          <!-- Mobile Logout -->
          <form method="POST" class="mt-3 pt-3 border-top border-light border-opacity-25">
            <button type="submit" name="logout"
              class="nav-link text-white bg-danger d-flex align-items-center rounded px-2 py-2 fw-semibold border-0 w-100"
              data-bs-dismiss="modal">
              <i class="fa-solid fa-right-from-bracket me-2"></i>
              <span>Logout</span>
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>