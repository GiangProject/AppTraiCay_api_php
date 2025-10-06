<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_sanpham = $_POST['id_sanpham'] ?? '';

    if (empty($id_sanpham)) {
        echo json_encode([
            "success" => false,
            "message" => "Vui lòng cung cấp id_sanpham."
        ]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM sanpham WHERE id_sanpham = ?");
    $stmt->bind_param("i", $id_sanpham);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Xóa sản phẩm thành công!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Lỗi khi xóa sản phẩm!"
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        "success" => false,
        "message" => "Yêu cầu không hợp lệ (không phải POST)."
    ]);
}
?>