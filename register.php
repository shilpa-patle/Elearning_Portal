<?php include 'db.php'; include 'header.php'; 
if(isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$msg = ''; $err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $is_admin = 1; // make first user admin by default. Change to 0 later if needed.
  $stmt = $conn->prepare("INSERT INTO users(username,password,is_admin) VALUES(?,?,?)");
  $stmt->bind_param("ssi",$username,$password,$is_admin);
  if($stmt->execute()){
    $msg = 'Registered! You can login now.';
  } else {
    $err = 'Username already taken or error occurred.';
  }
}
?>
<div class="container py-5" data-aos="fade-up">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="mb-3">Create Account</h3>
          <?php if($msg): ?><div class="alert alert-success py-2"><?= $msg ?></div><?php endif; ?>
          <?php if($err): ?><div class="alert alert-danger py-2"><?= $err ?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary">Register</button>
            <a href="login.php" class="btn btn-link">Back to login</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
