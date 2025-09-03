<?php include 'db.php'; if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; } include 'header.php';
$sem = isset($_GET['sem']) ? max(1, min(6, intval($_GET['sem']))) : 1;
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = trim($_POST['title']);
  $semester = intval($_POST['semester']);
  if(!isset($_FILES['file']) || $_FILES['file']['error']!==UPLOAD_ERR_OK){
    $err = 'Please choose a PDF file.';
  } else {
    $allowed = ['pdf'];
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    if(!in_array($ext,$allowed)){ $err = 'Only PDF allowed.'; }
    else {
      $safe = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','_', $_FILES['file']['name']);
      $dest = 'uploads/' . $safe;
      if(move_uploaded_file($_FILES['file']['tmp_name'], $dest)){
        $stmt = $conn->prepare("INSERT INTO materials(title, semester, file_path) VALUES(?,?,?)");
        $stmt->bind_param("sis", $title, $semester, $dest);
        if($stmt->execute()){ $msg='Material added!'; }
        else { $err='DB error.'; }
      } else { $err='Upload failed.'; }
    }
  }
}
?>
<div class="container py-5">
  <h3 class="fw-bold mb-3">Add Material (Sem <?= $sem ?>)</h3>
  <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Semester</label>
      <select name="semester" class="form-select">
        <?php for($i=1;$i<=6;$i++): ?>
        <option value="<?= $i ?>" <?= $i==$sem?'selected':''; ?>><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">PDF File</label>
      <input type="file" name="file" accept="application/pdf" class="form-control" required>
    </div>
    <div class="col-12">
      <button class="btn btn-success">Save</button>
      <a class="btn btn-link" href="materials.php?sem=<?= $sem ?>">Back</a>
    </div>
  </form>
</div>
<?php include 'footer.php'; ?>
