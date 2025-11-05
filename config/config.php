<?php
// ===============================
// 🔧 CẤU HÌNH KẾT NỐI CƠ SỞ DỮ LIỆU
// ===============================
$servername = "localhost";
$username   = "root";
$password   = ""; // Mặc định XAMPP để trống
$dbname     = "du_lich01"; // Tên cơ sở dữ liệu

// Kết nối MySQL bằng PDO
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Cấu hình lỗi của PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Lỗi kết nối CSDL: " . $e->getMessage());
}

// ===============================
// 🧩 QUẢN LÝ PHIÊN LÀM VIỆC
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// 📦 HÀM HỖ TRỢ CHUNG
// ===============================

/**
 * 🔹 Lấy thông tin người dùng theo ID
 */
function getUserInfo($conn, $user_id) {
    try {
        // Chuẩn bị và thực thi câu lệnh SQL
        $stmt = $conn->prepare("SELECT id, hoten, email, avatar, role, status FROM nguoidung WHERE id = :id");
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        // Trả về kết quả người dùng dưới dạng mảng
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Xử lý lỗi truy vấn
        die("❌ Lỗi truy vấn khi lấy thông tin người dùng: " . $e->getMessage());
    }
}

/**
 * 🔹 Kiểm tra xem người dùng có bị khóa không
 */
function checkUserStatus($conn, $user_id) {
    try {
        // Chuẩn bị và thực thi câu lệnh kiểm tra trạng thái
        $stmt = $conn->prepare("SELECT status FROM nguoidung WHERE id = :id");
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        // Lấy kết quả và kiểm tra trạng thái
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user && $user['status'] === 'active';
    } catch (PDOException $e) {
        // Xử lý lỗi truy vấn
        die("❌ Lỗi truy vấn khi kiểm tra trạng thái người dùng: " . $e->getMessage());
    }
}

/**
 * 🔹 Các hàm kiểm tra vai trò
 */
function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function isHuongDanVien() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'huongdanvien';
}

function isTaiXe() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'taixe';
}

function isKhachHang() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'khachhang';
}
?>
