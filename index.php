<?php include 'db.php'; include 'header.php'; ?>
<section class="hero-section d-flex align-items-center text-center text-white">
  <div class="container" data-aos="fade-up">
    <h1 class="display-5 fw-bold">All BCA Study Materials in One Place</h1>
    <p class="lead mt-2">Browse semester-wise notes, assignments and PDFs. Upload and manage with ease.</p>
    <div class="mt-3 d-flex justify-content-center gap-3">
      <a href="materials.php" class="btn btn-light btn-lg">Explore Materials</a>
      <?php if(!isset($_SESSION['user'])): ?>
      <a href="register.php" class="btn btn-outline-light btn-lg">Create Account</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-md-4" data-aos="zoom-in">
      <div class="card h-100 shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="card-title">Semester-wise</h5>
          <p class="card-text text-muted">Organized materials for Sem 1–6 so students can quickly find what they need.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
      <div class="card h-100 shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="card-title">Easy Uploads</h5>
          <p class="card-text text-muted">Admins can upload PDFs with title & semester using a clean form.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
      <div class="card h-100 shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="card-title">Secure Access</h5>
          <p class="card-text text-muted">Passwords are hashed. Only logged-in users can manage materials.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include 'footer.php'; ?>
