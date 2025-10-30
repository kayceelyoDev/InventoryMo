<?php include 'header.php' ?>

<section class="bg-light py-5 my-5" id="services">
  <div class="container py-4">

    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold mb-3">System Features</h2>
      <p class="lead text-muted mx-auto" style="max-width: 800px;">
        InventoryMo is designed with practical tools every business needs for efficient product management.
        Each module works together to provide security, control, and real-time visibility of your inventory operations.
      </p>
    </div>

    <!-- Authentication -->
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 350px;">
          <span class="text-muted fs-5">Login/Register Illustration</span>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3"><i class="fas fa-user-lock text-primary me-2"></i> Secure Login & Registration</h3>
        <p class="text-muted mb-4">
          The system includes user authentication with registration and login modules. All passwords are stored as encrypted hashes for
          data protection. Duplicate credentials are automatically restricted to ensure account uniqueness.
        </p>
        <p class="text-muted mb-0">
          Once logged out, users are restricted from re-accessing the dashboard until re-authenticated.
        </p>
      </div>
    </div>

    <!-- Product Management -->
    <div class="row align-items-center g-5 mb-5 flex-lg-row-reverse">
      <div class="col-lg-6">
        <div class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 350px;">
          <span class="text-muted fs-5">Product Table Preview</span>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3"><i class="fas fa-boxes-stacked text-success me-2"></i> Product Management (CRUD)</h3>
        <p class="text-muted mb-4">
          Manage products efficiently using Create, Read, Update, and Delete (CRUD) operations. Each product includes essential details
          such as name, category, price, and quantity — all managed through a dynamic Bootstrap modal.
        </p>
        <p class="text-muted mb-0">
          The system validates entries to prevent duplicate products with the same category and maintains clean, reliable records.
        </p>
      </div>
    </div>

    <!-- Dashboard Interface -->
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 350px;">
          <span class="text-muted fs-5">Dashboard Layout</span>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3"><i class="fas fa-chart-pie text-warning me-2"></i> Dashboard Overview</h3>
        <p class="text-muted mb-4">
          The system provides a centralized dashboard that displays total products, categories, and quick insights.
          It includes a structured layout with a sidebar, topbar, footer, and content panel for a clean user experience.
        </p>
        <p class="text-muted mb-0">
          Users can easily navigate between modules, view summaries, and access key system features in one intuitive interface.
        </p>
      </div>
    </div>

    <!-- Security & Session Handling -->
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="height: 350px;">
          <span class="text-muted fs-5">Security and Session Handling</span>
        </div>
      </div>
      <div class="col-lg-6 order-lg-first">
        <h3 class="fw-bold mb-3"><i class="fas fa-shield-alt text-danger me-2"></i> Data Security & Session Management</h3>
        <p class="text-muted mb-4">
          Security is at the core of InventoryMo. Sessions are handled using PHP’s built-in session management,
          ensuring that once logged out, users cannot access restricted pages without valid credentials.
        </p>
        <p class="text-muted mb-0">
          This prevents unauthorized access and maintains the confidentiality and integrity of stored information.
        </p>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php' ?>
