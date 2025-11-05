<?php
// =========================
// 🔹 Kiểm tra & Kết nối DB
// =========================
session_start();
require_once("../config/config.php");

// Nếu chưa đăng nhập → chuyển về login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Nếu không phải admin → chặn truy cập
if ($_SESSION['user']['vaitro'] !== 'Admin') {
    echo "<div style='text-align:center; font-family:Arial; color:red; margin-top:50px;'>
            ⚠️ Trang này chỉ dành cho <b>Quản trị viên</b>!
            <br><a href='profile.php' style='color:blue;'>⬅ Quay lại</a>
          </div>";
    exit();
}

// =========================
// 🔹 Xử lý các hành động (Khóa / Mở / Xóa)
// =========================
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $userId = intval($_GET['id']);

    if ($action === "khoa") {
        $conn->query("UPDATE nguoidung SET status='khoa' WHERE id=$userId");
    } elseif ($action === "mo") {
        $conn->query("UPDATE nguoidung SET status='active' WHERE id=$userId");
    } elseif ($action === "delete") {
        $conn->query("DELETE FROM nguoidung WHERE id=$userId");
    }

    header("Location: admin_dashboard.php");
    exit();
}

// =========================
// 🔹 Lấy danh sách tài khoản
// =========================
$result = $conn->query("SELECT * FROM nguoidung");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Tài Khoản - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #74b9ff, #81ecec);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        h1 {
    text-align: center;
    color: #2c6db8;
    margin-bottom: 20px;
    font-size: 28px;
    font-weight: 600;
}
        .top-bar {
            text-align: right;
            margin-bottom = 20px;
        }
        .btn-logout {
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
        }
        .btn-logout:hover {
            background-color: #0056b8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px 15px;
            text-align: center;
        }
        th {
            background-color: #2c6db8;
            color: white;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f0f8ff;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            margin: 0 4px;
            display: inline-block;
        }
        .btn-khoa { background-color: #e74c3c; }
        .btn-khoa:hover { background-color: #c0392b; }
        .btn-mo { background-color: #27ae60; }
        .btn-mo:hover { background-color: #1e8449; }
        .btn-delete { background-color: #c0392b; }
        .btn-delete:hover { background-color: #962d22; }
        .avatar {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            object-fit: cover;
            border: 2px solid #ddd;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>👨‍💻 Quản Lý Tài Khoản - ADMIN</h1>
        <div class="top-bar">
            <a href="profile.php" class="btn-logout">⬅ Quay lại</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Avatar</th>
                <th>Hành động</th>
            <!-- Lặp danh sách -->
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['hoten']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['vaitro']) ?></td>
                    <td style="color:<?= ($row['status'] === 'active') ? 'green' : 'red' ?>;">
                        <?= htmlspecialchars($row['status']) ?>
                    </td>
                    <td>
                        <?php if (!empty($row['avatar'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['avatar']) ?>" class="avatar">
                        <?php else: ?>
                            <img src="../assets/images/default.png" class="avatar">
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'active'): ?>
                            <a href="?action=khoa&id=<?= $row['id'] ?>" class="btn btn-khoa">Khóa</a>
                        <?php else: ?>
                            <a href="?action=mo&id=<?= $row['id'] ?>" class="btn btn-mo">Mở</a>
                        <?php endif; ?>
                        <a href="?action=delete&id=<?= $row['id'] ?>" class="btn btn-delete"
                           onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
