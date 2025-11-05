<?php
// Bật hiển thị lỗi
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Khởi tạo phiên làm việc
session_start();

// Kiểm tra nếu người dùng chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: Dangnhap/login.php");
    exit();
}

// Lấy thông tin người dùng từ session
$user_id = $_SESSION['user_id'];
$ten = htmlspecialchars($_SESSION['ten']); // Bảo vệ đầu vào
$anh_dai_dien = isset($_SESSION['anh_dai_dien']) && !empty($_SESSION['anh_dai_dien']) 
    ? $_SESSION['anh_dai_dien'] 
    : 'assets/images/default.png';

// Kết nối CSDL
include('config/config.php');

// Kiểm tra nếu người dùng đã chọn tour
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['dat_tour'])) {
    // Lấy thông tin tour_id từ form và kiểm tra giá trị
    $tour_id = isset($_POST['tour_id']) ? (int) $_POST['tour_id'] : 0;

    if ($tour_id <= 0) {
        echo "<script>alert('❌ Vui lòng chọn tour hợp lệ!');</script>";
        exit;
    }

    $ngay_dang_ky = date('Y-m-d H:i:s'); // Lấy thời gian hiện tại

    // Kiểm tra xem tour đã được đăng ký hay chưa
    $sql_check = "SELECT * FROM tour_dang_ky WHERE tour_id = ? AND khach_hang_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $tour_id, $user_id);

    try {
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // Nếu tour đã được đăng ký
            echo "<script>alert('❌ Bạn đã đăng ký tour này rồi!');</script>";
        } else {
            // Nếu tour chưa được đăng ký, tiến hành đăng ký
            $sql = "INSERT INTO tour_dang_ky (tour_id, khach_hang_id, ngay_dang_ky) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iis", $tour_id, $user_id, $ngay_dang_ky);

            // Kiểm tra xem việc đăng ký có thành công không
            if ($stmt->execute()) {
                echo "<script>alert('✅ Bạn đã đặt tour thành công!'); window.location='dat_tour.php';</script>";
            } else {
                // Thêm thông báo lỗi nếu không thành công
                echo "<script>alert('❌ Lỗi khi đăng ký tour. Vui lòng thử lại sau!');</script>";
            }
        }
    } catch (Exception $e) {
        // Xử lý lỗi cơ sở dữ liệu
        echo "<script>alert('❌ Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage() . "');</script>";
    }
}
?>
