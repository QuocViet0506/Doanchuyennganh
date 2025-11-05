<?php
include("../config/config.php");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = $_POST['ten'];
    $ngaysinh = $_POST['ngaysinh'];
    $sodienthoai = $_POST['sodienthoai'];
    $email = $_POST['email'];
    $matkhau = $_POST['matkhau'];

    if (strlen($matkhau) < 6 || strlen($matkhau) > 20) {
        $message = "Mật khẩu phải từ 6 đến 20 ký tự!";
    } else {
        $matkhau_hash = password_hash($matkhau, PASSWORD_DEFAULT);
        $sql = "INSERT INTO nguoidung (ten, ngaysinh, sodienthoai, email, matkhau) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $ten, $ngaysinh, $sodienthoai, $email, $matkhau_hash);

        if ($stmt->execute()) {
            $message = "Đăng ký thành công! <a href='login.php'>Đăng nhập</a>";
        } else {
            $message = "Lỗi: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        /* Ảnh nền rõ 100% */
        body {
            font-family: Arial, sans-serif;
            background: url("../assets/images/bg_tour.jpg") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Khung mờ (hiệu ứng kính mờ - glass effect) */
        .register-box {
            background: rgba(255, 255, 255, 0.7); /* độ mờ nhẹ */
            backdrop-filter: blur(10px); /* làm mờ nền phía sau */
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            font-size: 15px;
            box-shadow: 0 0 3px rgba(0,0,0,0.2);
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 6px #007bff;
        }

        button {
            width: 100%;
            background-color: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .msg {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            margin-top: 10px;
            color: #333;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Đăng ký tài khoản</h2>
        <div class="msg"><?= $message ?></div>
        <form method="POST">
            <input type="text" name="ten" placeholder="Họ và tên" required>
            <input type="date" name="ngaysinh" required>
            <input type="text" name="sodienthoai" placeholder="Số điện thoại" required>
            <input type="email" name="email" placeholder="Gmail" required>
            <input type="password" name="matkhau" placeholder="Mật khẩu (6-20 ký tự)" required>
            <button type="submit">Đăng ký</button>
        </form>
        <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>
</body>
</html>
