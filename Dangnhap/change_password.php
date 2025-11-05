<?php
include('../config/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (empty($old_pass) || empty($new_pass) || empty($confirm_pass)) {
        echo "<script>alert('⚠️ Vui lòng nhập đầy đủ thông tin!');</script>";
    } elseif ($new_pass !== $confirm_pass) {
        echo "<script>alert('❌ Mật khẩu xác nhận không khớp!');</script>";
    } else {
        $sql = "SELECT matkhau FROM nguoidung WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            echo "<script>alert('❌ Không tìm thấy người dùng!');</script>";
        } else {
            $current_pass = $user['matkhau'];

            // Kiểm tra nếu dùng hash
            if (password_verify($old_pass, $current_pass)) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

                $sql_update = "UPDATE nguoidung SET matkhau = ? WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("si", $new_hash, $user_id);
                $stmt_update->execute();

                echo "<script>alert('✅ Đổi mật khẩu thành công!'); window.location='profile.php';</script>";
                exit;
            } else {
                echo "<script>alert('❌ Mật khẩu cũ không đúng!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đổi mật khẩu - Thanh Dong Thap Tour</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f7fb;
        text-align: center;
        margin: 0;
        padding: 40px;
    }
    .container {
        background: #fff;
        width: 420px;
        margin: 0 auto;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 { color: #007bff; margin-bottom: 20px; }
    input[type=password] {
        width: 90%;
        padding: 8px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    button {
        padding: 10px 20px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    button:hover { background: #0056b3; }
    a {
        display: inline-block;
        margin-top: 15px;
        color: #dc3545;
        text-decoration: none;
    }
    a:hover { text-decoration: underline; }
</style>
</head>
<body>
    <div class="container">
        <h2>Đổi mật khẩu</h2>
        <form method="POST">
            <input type="password" name="old_password" placeholder="Mật khẩu cũ" required><br>
            <input type="password" name="new_password" placeholder="Mật khẩu mới" required><br>
            <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu mới" required><br>
            <button type="submit">Cập nhật mật khẩu</button>
        </form>

        <a href="profile.php">⬅ Quay lại hồ sơ</a>
    </div>
</body>
</html>
