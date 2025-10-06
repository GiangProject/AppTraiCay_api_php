<?php
include "connect.php";
include "config.php"; // Thêm dòng này để dùng biến chung
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(["success" => false, "message" => "Yêu cầu không hợp lệ (phải dùng POST)"]));
}

$id_sanpham = trim($_POST['id_sanpham'] ?? '');
if (!is_numeric($id_sanpham) || $id_sanpham <= 0) {
    exit(json_encode(["success" => false, "message" => "id_sanpham không hợp lệ"]));
}

$stmt = $conn->prepare("SELECT tensanpham, giasanpham, hinhanhsanpham, motasanpham, id_loaisanpham FROM sanpham WHERE id_sanpham = ?");
$stmt->bind_param("i", $id_sanpham);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    exit(json_encode(["success" => false, "message" => "Sản phẩm không tồn tại"]));
}
$current = $result->fetch_assoc();
$stmt->close();

// Lấy dữ liệu mới hoặc giữ nguyên
$tensanpham     = trim($_POST['tensanpham'] ?? $current['tensanpham']);
$giasanpham     = trim($_POST['giasanpham'] ?? $current['giasanpham']);
$motasanpham    = trim($_POST['motasanpham'] ?? $current['motasanpham']);
$id_loaisanpham = trim($_POST['id_loaisanpham'] ?? $current['id_loaisanpham']);
$hinhanh_url    = $current['hinhanhsanpham'];

if (isset($_POST['giasanpham']) && (!is_numeric($giasanpham) || $giasanpham < 0)) {
    exit(json_encode(["success" => false, "message" => "Giá sản phẩm không hợp lệ"]));
}

if (isset($_POST['id_loaisanpham'])) {
    if (!is_numeric($id_loaisanpham) || $id_loaisanpham <= 0) {
        exit(json_encode(["success" => false, "message" => "id_loaisanpham không hợp lệ"]));
    }
    $stmt = $conn->prepare("SELECT 1 FROM loaisanpham WHERE id_loaisanpham = ?");
    $stmt->bind_param("i", $id_loaisanpham);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        exit(json_encode(["success" => false, "message" => "Loại sản phẩm không tồn tại"]));
    }
    $stmt->close();
}

// Xử lý ảnh nếu có
if (!empty($_FILES['hinhanh']['name'])) {
    @mkdir(UPLOAD_PATH, 0755, true);
    $filename = uniqid() . "." . strtolower(pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION));
    $upload_path = UPLOAD_PATH . $filename;

    if ($_FILES['hinhanh']['error'] === UPLOAD_ERR_OK) {
        if (move_uploaded_file($_FILES['hinhanh']['tmp_name'], $upload_path)) {
            $hinhanh_url = UPLOAD_URL . $filename;
        } else {
            exit(json_encode(["success" => false, "message" => "Lỗi lưu ảnh"]));
        }
    } else {
        exit(json_encode(["success" => false, "message" => "Lỗi upload ảnh"]));
    }
}

// Kiểm tra nếu không có thay đổi
if (
    $tensanpham === $current['tensanpham'] &&
    $giasanpham == $current['giasanpham'] &&
    $motasanpham === $current['motasanpham'] &&
    $id_loaisanpham == $current['id_loaisanpham'] &&
    $hinhanh_url === $current['hinhanhsanpham']
) {
    exit(json_encode(["success" => true, "message" => "Không có thay đổi nào để cập nhật", "hinhanh_url" => $hinhanh_url]));
}

// Cập nhật vào CSDL
$stmt = $conn->prepare("UPDATE sanpham SET tensanpham = ?, giasanpham = ?, hinhanhsanpham = ?, motasanpham = ?, id_loaisanpham = ? WHERE id_sanpham = ?");
$stmt->bind_param("sdssii", $tensanpham, $giasanpham, $hinhanh_url, $motasanpham, $id_loaisanpham, $id_sanpham);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Cập nhật sản phẩm thành công!", "hinhanh_url" => $hinhanh_url]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi khi cập nhật: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
