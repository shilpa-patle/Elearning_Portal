<?php
include 'db.php';
if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sem = isset($_GET['sem']) ? intval($_GET['sem']) : 1;
$stmt = $conn->prepare("DELETE FROM materials WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
header("Location: materials.php?sem=".$sem);
exit;
?>
