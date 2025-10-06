<?php
include "connect.php";

header('Content-Type: application/json');

try {
    $stmt = $conn->prepare("SELECT id_loaisanpham, tenloaisanpham FROM loaisanpham");
    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Lỗi chuẩn bị truy vấn: " . $conn->error
        ]);
        exit;
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $categories = [];

    while ($row = $result->fetch_assoc()) {
        $categories[] = array(
            'id_loaisanpham' => (int)$row['id_loaisanpham'], 
            'tenloaisanpham' => $row['tenloaisanpham']
        );
    }

    echo json_encode($categories);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Lỗi server: " . $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>