<?php include 'db.php'; if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; } include 'header.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM materials WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
if(!$item){ echo '<div class="container py-5"><div class="alert alert-danger">Material not found.</div></div>'; include 'footer.php'; exit; }
$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = trim($_POST['title']);
  $semester = intval($_POST['semester']);
  $dest = $item['file_path'];
  if(isset($_FILES['file']) && $_FILES['file']['error']===UPLOAD_ERR_OK){
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    if($ext!=='pdf'){ $err='Only PDF allowed.'; }
    else {
      $safe = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','_', $_FILES['file']['name']);
      $dest = 'uploads/' . $safe;
      move_uploaded_file($_FILES['file']['tmp_name'], $dest);
    }
  }
  if(!$err){
    $upd = $conn->prepare("UPDATE materials SET title=?, semester=?, file_path=? WHERE id=?");
    $upd->bind_param("sisi", $title, $semester, $dest, $id);
    if($upd->execute()){ $msg='Updated!'; $item['title']=$title; $item['semester']=$semester; $item['file_path']=$dest; }
    else { $err='Update failed.'; }
  }
}
?>
<div class="container py-5">
  <h3 class="fw-bold mb-3">Edit Material</h3>
  <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" class="form-control" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Semester</label>
      <select name="semester" class="form-select">
        <?php for($i=1;$i<=6;$i++): ?>
        <option value="<?= $i ?>" <?= $i==$item['semester']?'selected':''; ?>><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Replace PDF (optional)</label>
      <input type="file" name="file" accept="application/pdf" class="form-control">
    </div>
    <div class="col-12">
      <a class="btn btn-outline-secondary" target="_blank" href="<?= htmlspecialchars($item['file_path']) ?>">View current PDF</a>
      <button class="btn btn-primary">Save Changes</button>
      <a class="btn btn-link" href="materials.php?sem=<?= $item['semester'] ?>">Back</a>
    </div>
  </form>
</div>
<?php include 'footer.php'; ?>
