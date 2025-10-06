<?php
include "connect.php";

$query = "SELECT d.madonhang, u.tenkhachhang, d.tongtien, d.ngaydat, d.trangthai 
          FROM donhang d 
          JOIN user u ON d.id_khachhang = u.id_khachhang 
          ORDER BY d.ngaydat DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode($orders);
$stmt->close();
$conn->close();
?>