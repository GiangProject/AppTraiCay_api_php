<?php
include "connect.php";

$madonhang = isset($_GET['madonhang']) ? intval($_GET['madonhang']) : 0;

if ($madonhang) {
    // Lấy trạng thái và email khách hàng
    $query_status = "SELECT d.trangthai, u.email 
                     FROM donhang d 
                     JOIN user u ON d.id_khachhang = u.id_khachhang 
                     WHERE d.madonhang = ?";
    $stmt_status = $conn->prepare($query_status);
    $stmt_status->bind_param("i", $madonhang);
    $stmt_status->execute();
    $result_status = $stmt_status->get_result();
    $row_status = $result_status->fetch_assoc();
    $trangthai = $row_status['trangthai'];
    $email = $row_status['email'];
    $stmt_status->close();

    // Lấy chi tiết đơn hàng
    $query_details = "SELECT tensanpham, giasanpham, soluongsanpham 
                     FROM chitietdonhang 
                     WHERE madonhang = ?";
    $stmt_details = $conn->prepare($query_details);
    $stmt_details->bind_param("i", $madonhang);
    $stmt_details->execute();
    $result_details = $stmt_details->get_result();

    $details = [];
    while ($row = $result_details->fetch_assoc()) {
        $details[] = $row;
    }

    // Trả về trạng thái, email và chi tiết
    $response = [
        "trangthai" => $trangthai,
        "email" => $email,
        "details" => $details
    ];

    echo json_encode($response);
    $stmt_details->close();
} else {
    echo json_encode(["error" => "Thiếu mã đơn hàng"]);
}

$conn->close();
?>