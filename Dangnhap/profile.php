<?php
session_start();
include('../config/config.php');

// 🔐 Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 👤 Lấy thông tin người dùng cùng với vai trò từ bảng roles
$sql = "SELECT nguoidung.*, roles.role_name FROM nguoidung 
        LEFT JOIN roles ON nguoidung.role_id = roles.id WHERE nguoidung.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Kiểm tra nếu không có người dùng
if ($result->num_rows == 0) {
    die("❌ Không tìm thấy người dùng!");
}

// Lấy thông tin người dùng
$user = $result->fetch_assoc();

// 🧩 Gán vai trò người dùng vào session nếu chưa có
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = $user['role_name'] ?? 'Khách hàng';
}

// 🖼️ Ảnh đại diện
$avatar = !empty($user['avatar']) ? $user['avatar'] : "default.png";
$avatar_path = "../assets/images/" . $avatar;

// 📝 Cập nhật hồ sơ
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_profile'])) {
    $email = trim($_POST['email']);
    $target_dir = "../assets/images/";

    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    if (!empty($_FILES['avatar']['name'])) {
        $ext = strtolower(pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $avatar_new = "user_" . $user_id . "_" . time() . "." . $ext;
            $target_file = $target_dir . $avatar_new;
            if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                $avatar = $avatar_new;
            }
        }
    }

    $sql_update = "UPDATE nguoidung SET email = ?, avatar = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ssi", $email, $avatar, $user_id);
    $stmt_update->execute();

    echo "<script>alert('✅ Cập nhật hồ sơ thành công!'); window.location='profile.php';</script>";
    exit;
}

// 🔐 Đổi mật khẩu
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        echo "<script>alert('❌ Mật khẩu xác nhận không khớp!');</script>";
    } else {
        $sql = "SELECT matkhau FROM nguoidung WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_pass = $result->fetch_assoc();

        if (password_verify($old_pass, $user_pass['matkhau'])) {
            $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $sql_update = "UPDATE nguoidung SET matkhau = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("si", $new_hash, $user_id);
            $stmt_update->execute();

            echo "<script>alert('✅ Đổi mật khẩu thành công!'); window.location='profile.php';</script>";
        } else {
            echo "<script>alert('❌ Mật khẩu cũ không đúng!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hồ sơ cá nhân - Thanh Dong Thap Tour</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: url('../assets/images/dongthap.png') no-repeat center center/cover;
        background-color: #f0f0f0;
        height: 100vh;
        background-attachment: fixed;
    }

    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(0, 123, 255, 0.9);
        color: white;
        padding: 10px 40px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }

    .navbar img { height: 50px; }

    .navbar ul {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
    }

    .navbar ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .navbar ul li a:hover { text-decoration: underline; }

    .profile-container {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(8px);
        width: 430px;
        margin: 50px auto;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        text-align: center;
    }

    h2 {
        color: #007bff;
        margin-bottom: 15px;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    img.avatar {
        border-radius: 12px;
        width: 160px;
        height: 160px;
        object-fit: cover;
        border: 3px solid #007bff;
        margin-bottom: 15px;
    }

    input[type=email], input[type=file], input[type=password] {
        padding: 8px;
        width: 90%;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
        background: rgba(255,255,255,0.85);
    }

    button {
        padding: 10px 20px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    button:hover {
        background: #0056b3;
        transform: scale(1.05);
    }

    .toggle-pass-btn {
        background: none;
        border: none;
        color: #dc3545;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: underline;
        margin-top: 15px;
    }

    .toggle-pass-btn:hover {
        color: #b02a37;
        transform: scale(1.05);
    }

    a {
        display: inline-block;
        margin-top: 15px;
        color: #007bff;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover { text-decoration: underline; }

    hr {
        margin: 20px 0;
        border: none;
        border-top: 1px solid #ddd;
    }

    #passwordForm {
        display: none;
        margin-top: 15px;
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
</style>
</head>
<body>

<div class="navbar">
    <img src="../assets/images/logo.png" alt="Logo">
    <ul>
        <li><a href="../index.php">🏠 Trang chủ</a></li>
        <li><a href="profile.php">👤 Hồ sơ</a></li>

        <!-- 🌟 Hiển thị menu theo vai trò -->
        <?php if ($_SESSION['role'] === 'Admin'): ?>
            <li><a href="admin_dashboard.php">🛠️ Quản trị</a></li>
        <?php elseif ($_SESSION['role'] === 'TaiXe'): ?>
            <li><a href="taixe_page.php">🚗 Trang Tài xế</a></li>
        <?php elseif ($_SESSION['role'] === 'HuongDanVien'): ?>
            <li><a href="huongdanvien_page.php">🧭 Trang Hướng dẫn viên</a></li>
        <?php else: ?>
            <li><a href="khachhang_page.php">🛎️ Trang Khách hàng</a></li>
        <?php endif; ?>

        <li><a href="logout.php">🚪 Đăng xuất</a></li>
    </ul>
</div>

<div class="profile-container">
    <h2>Hồ sơ cá nhân</h2>

    <img class="avatar" src="<?php echo htmlspecialchars($avatar_path); ?>" 
         alt="Ảnh đại diện" onerror="this.src='../assets/images/default.png'">

    <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($user['ten']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($user['sodienthoai']); ?></p>
    <p><strong>Ngày sinh:</strong> <?php echo htmlspecialchars($user['ngaysinh']); ?></p>
    <p><strong>Vai trò:</strong> <?php echo htmlspecialchars($user['role_name']); ?></p> 

    <form method="POST" enctype="multipart/form-data">
        <label><strong>Email mới:</strong></label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br>

        <label><strong>Ảnh đại diện mới:</strong></label><br>
        <input type="file" name="avatar" accept="image/*"><br>

        <button type="submit" name="update_profile">Cập nhật hồ sơ</button>
    </form>

    <hr>

    <button type="button" class="toggle-pass-btn" onclick="togglePasswordForm()">🔐 Đổi mật khẩu</button>

    <form id="passwordForm" method="POST">
        <input type="password" name="old_password" placeholder="Mật khẩu cũ" required><br>
        <input type="password" name="new_password" placeholder="Mật khẩu mới" required><br>
        <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu mới" required><br>
        <button type="submit" name="change_password">Xác nhận đổi</button>
    </form>

    <div style="margin-top:15px;">
        <a href="logout.php">🚪 Đăng xuất</a> |
        <a href="../index.php">🏠 Về trang chủ</a>
    </div>
</div>

<script>
function togglePasswordForm() {
    const form = document.getElementById('passwordForm');
    form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
}
</script>

</body>
</html>
