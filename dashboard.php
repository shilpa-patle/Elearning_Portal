<?php include 'db.php'; if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; } include 'header.php'; ?>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <a class="btn btn-primary" href="materials.php">Go to Materials</a>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="card-title">Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></h5>
          <p class="text-muted">Use the materials section to upload PDFs semester-wise.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
