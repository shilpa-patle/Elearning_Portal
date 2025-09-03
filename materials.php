<?php include 'db.php'; include 'header.php'; 
$sem = isset($_GET['sem']) ? max(1, min(6, intval($_GET['sem']))) : 0;
?>
<section class="page-hero text-center text-white d-flex align-items-center">
  <div class="container">
    <h1 class="fw-bold">Study Materials</h1>
    <p class="lead">Choose your semester to view or manage PDFs.</p>
  </div>
</section>

<div class="container py-5">
  <?php if($sem === 0): ?>
  <div class="row g-4">
    <?php for($i=1;$i<=6;$i++): ?>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="<?= $i*80 ?>">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body text-center">
            <h3 class="fw-bold">Semester <?= $i ?></h3>
            <p class="text-muted">Open all materials for this semester.</p>
            <a href="materials.php?sem=<?= $i ?>" class="btn btn-outline-primary">Open</a>
          </div>
        </div>
      </div>
    <?php endfor; ?>
  </div>
  <?php else: 
    $stmt = $conn->prepare("SELECT * FROM materials WHERE semester=? ORDER BY uploaded_at DESC");
    $stmt->bind_param("i",$sem);
    $stmt->execute();
    $res = $stmt->get_result();
  ?>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Semester <?= $sem ?> Materials</h3>
    <?php if(isset($_SESSION['user'])): ?>
    <a class="btn btn-success" href="add_material.php?sem=<?= $sem ?>">+ Add Material</a>
    <?php endif; ?>
  </div>
  <?php if($res->num_rows): ?>
  <div class="row g-4">
    <?php while($row = $res->fetch_assoc()): ?>
      <div class="col-md-4" data-aos="fade-up">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body d-flex flex-column">
            <h5 class="fw-semibold"><?= htmlspecialchars($row['title']) ?></h5>
            <a class="btn btn-primary btn-sm mt-auto" target="_blank" href="<?= htmlspecialchars($row['file_path']) ?>">View PDF</a>
            <?php if(isset($_SESSION['user'])): ?>
            <div class="mt-2 d-flex gap-2">
              <a class="btn btn-outline-secondary btn-sm" href="edit_material.php?id=<?= $row['id'] ?>">Edit</a>
              <a class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this material?')" href="delete_material.php?id=<?= $row['id'] ?>&sem=<?= $sem ?>">Delete</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php else: ?>
    <div class="alert alert-info">No materials yet. <?php if(isset($_SESSION['user'])): ?>Click "Add Material" to upload a PDF.<?php endif; ?></div>
  <?php endif; ?>
  <a class="btn btn-link mt-3" href="materials.php">&larr; Back to Semesters</a>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
