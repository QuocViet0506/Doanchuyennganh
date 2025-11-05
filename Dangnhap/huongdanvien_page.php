<?php
session.start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['user']['vaitro'];
if ($role !== "HuongDanVien" && $role !== "Admin") {
    header("Location: access_den.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-20" />
  <title>Trang Hướng Dẫn Viên</title>
</html>
<body>
  <h1>Xin chào, <?= $_SESSION['user']['ten'] ?> (<?= $role ?>)</h1>
  <p>Trang này chỉ dành cho Hướng dẫn viên và Admin.</p>
</body>
</html>
