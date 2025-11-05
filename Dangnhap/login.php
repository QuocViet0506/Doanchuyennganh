<?php
session_start();
include '../config/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $matkhau = $_POST['matkhau'];

    $sql = "SELECT * FROM nguoidung WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($matkhau, $user['matkhau'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['ten'] = $user['ten'];
            header("Location: ../index.php");
            exit();
        } else {
            $error = "❌ Sai mật khẩu!";
        }
    } else {
        $error = "❌ Email không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập - Website Du Lịch</title>
<style>
    /* ===== ẢNH NỀN ===== */
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: url("../assets/images/bg_tour.jpg") no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    /* ===== KHUNG ĐĂNG NHẬP MỜ ===== */
    .login-box {
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        padding: 40px;
        border-radius: 18px;
        width: 400px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.35);
        text-align: center;
    }

    h2 {
        color: #0056b3;
        margin-bottom: 25px;
        font-weight: 600;
    }

    /* ===== Ô NHẬP LIỆU ===== */
    input {
        width: 100%;
        padding: 14px;
        margin: 10px 0;
        border: none;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.95);
        font-size: 15px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        transition: 0.25s;
        display: block;
        box-sizing: border-box;
    }

    input:focus {
        outline: none;
        box-shadow: 0 0 6px #007bff;
        transform: scale(1.02);
    }

    /* ===== NÚT ĐĂNG NHẬP ===== */
    button {
        display: block;
        margin: 20px auto 10px auto; /* căn giữa tuyệt đối */
        width: 60%; /* nhỏ hơn form để nhìn cân */
        background: linear-gradient(90deg, #007bff, #0062cc);
        color: white;
        padding: 14px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    button:hover {
        background: linear-gradient(90deg, #0056b3, #004080);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
    }

    /* ===== LINK VÀ THÔNG BÁO ===== */
    a {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    a:hover {
        text-decoration: underline;
    }

    .error {
        color: red;
        font-size: 14px;
        margin-bottom: 10px;
    }

    p {
        margin-top: 15px;
        color: #222;
    }
</style>
</head>
<body>
<div class="login-box">
    <h2>Đăng nhập</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Nhập Gmail" required>
        <input type="password" name="matkhau" placeholder="Mật khẩu" required>
        <button type="submit">Đăng nhập</button>
    </form>

    <p><a href="forgot_password.php">Quên mật khẩu?</a></p>
    <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
</div>
</body>
</html>
