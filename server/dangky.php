<?php
include "connect.php";

// Nhận dữ liệu từ client
$tenkhachhang = isset($_POST['tenkhachhang']) ? trim($_POST['tenkhachhang']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$matkhau = isset($_POST['matkhau']) ? trim($_POST['matkhau']) : '';
$confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

// Kiểm tra dữ liệu đầu vào
if (empty($tenkhachhang) || empty($email) || empty($matkhau) || empty($confirm_password)) {
    echo "EMPTY";
    exit;
}

// Kiểm tra định dạng email
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/', $email)) {
    echo "EMAIL_INVALID";
    exit;
}

// Kiểm tra xác nhận mật khẩu
if ($matkhau !== $confirm_password) {
    echo "PASSWORD_MISMATCH";
    exit;
}

// Kiểm tra email đã tồn tại chưa
$checkStmt = $conn->prepare("SELECT id_khachhang FROM user WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo "EXISTS";
    $checkStmt->close();
    exit;
}
$checkStmt->close();

// Mã hóa mật khẩu và thêm người dùng mới
$hashedPassword = password_hash($matkhau, PASSWORD_DEFAULT);
$insertStmt = $conn->prepare("INSERT INTO user (tenkhachhang, email, matkhau, role) VALUES (?, ?, ?, 'user')");
$insertStmt->bind_param("sss", $tenkhachhang, $email, $hashedPassword);

if ($insertStmt->execute()) {
    echo "SUCCESS";
} else {
    echo "ERROR";
}

$insertStmt->close();
$conn->close();
?>
