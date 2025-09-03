<?php include 'db.php'; include 'header.php'; 
if(isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username']);
  $password = $_POST['password'];
  $stmt = $conn->prepare("SELECT id, username, password, is_admin FROM users WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if($res->num_rows){
    $u = $res->fetch_assoc();
    if(password_verify($password, $u['password'])){
      $_SESSION['user'] = ['id'=>$u['id'],'username'=>$u['username'],'is_admin'=>$u['is_admin']];
      header('Location: dashboard.php'); exit;
    }
  }
  $error = 'Invalid credentials';
}
?>
<div class="container py-5" data-aos="fade-up">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="mb-3">Login</h3>
          <?php if($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary">Login</button>
            <a href="register.php" class="btn btn-link">Create account</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
