<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['user']['vaitro'];
if ($role !== "TaiXe" && $role !== "Admin") {
    header("Location: access_den.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-20" />
  <title>Trang Tài Xế</title>
</html>
<body>
  <h1>Xin chào, <?= $_SESSION['user']['ten'] ?> (<?= $role ?>)</h1>
  <p>Trang này chỉ dành cho Tài xế và Admin.</p>
</body>
</html>
