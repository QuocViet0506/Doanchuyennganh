<?php
include '../config/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $sql = "SELECT * FROM nguoidung WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $new_pass = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE nguoidung SET matkhau = ? WHERE email = ?");
        $update->bind_param("ss", $hashed_pass, $email);
        $update->execute();

        $message = "✅ Mật khẩu mới của bạn là: <b>$new_pass</b><br>Hãy đăng nhập lại và đổi mật khẩu mới.";
    } else {
        $message = "❌ Email không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quên mật khẩu</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #74b9ff, #0984e3);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.form-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 350px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.2);
    text-align: center;
}
input {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    width: 95%;
    padding: 10px;
    background: #0984e3;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover { background: #74b9ff; }
a { color: #0984e3; text-decoration: none; font-size: 14px; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="form-box">
    <h2>Quên mật khẩu</h2>
    <?php if(isset($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Nhập Gmail đã đăng ký" required><br>
        <button type="submit">Lấy lại mật khẩu</button>
    </form>

    <p><a href="login.php">← Quay lại đăng nhập</a></p>
</div>
</body>
</html>
