<?php
include "connect.php";
include "config.php"; // Dùng biến cấu hình IP/đường dẫn
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(["success" => false, "message" => "Yêu cầu không hợp lệ (phải dùng POST)"]);
    exit;
}

$tensanpham     = $_POST['tensanpham'] ?? '';
$giasanpham     = $_POST['giasanpham'] ?? '';
$motasanpham    = $_POST['motasanpham'] ?? '';
$id_loaisanpham = $_POST['id_loaisanpham'] ?? '';

if (empty($tensanpham) || empty($giasanpham) || empty($motasanpham) || empty($id_loaisanpham) || empty($_FILES['hinhanh'])) {
    echo json_encode(["success" => false, "message" => "Thiếu thông tin sản phẩm"]);
    exit;
}

// Kiểm tra ID loại sản phẩm có tồn tại không
$check = $conn->query("SELECT id_loaisanpham FROM loaisanpham WHERE id_loaisanpham = '$id_loaisanpham'");
if ($check->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "ID loại sản phẩm không tồn tại"]);
    exit;
}

// Tạo thư mục nếu chưa có
if (!is_dir(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0755, true);
}

// Tạo tên file duy nhất và lưu ảnh
$filename = uniqid() . "." . strtolower(pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION));
$upload_path = UPLOAD_PATH . $filename;

if (!move_uploaded_file($_FILES['hinhanh']['tmp_name'], $upload_path)) {
    echo json_encode(["success" => false, "message" => "Lỗi khi lưu ảnh: " . $_FILES['hinhanh']['error']]);
    exit;
}

$hinhanh_url = UPLOAD_URL . $filename;

// Thêm sản phẩm vào CSDL
$stmt = $conn->prepare("INSERT INTO sanpham (tensanpham, giasanpham, hinhanhsanpham, motasanpham, id_loaisanpham) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Lỗi prepare: " . $conn->error]);
    exit;
}
$stmt->bind_param("sissi", $tensanpham, $giasanpham, $hinhanh_url, $motasanpham, $id_loaisanpham);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Thêm sản phẩm thành công!", "hinhanh_url" => $hinhanh_url]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi khi ghi CSDL: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
