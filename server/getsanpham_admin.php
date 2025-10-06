<?php
include "connect.php";

$mangsanpham = array();

$query = "SELECT * FROM sanpham";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $mangsanpham[] = array(
        'id_sanpham' => $row['id_sanpham'],
        'tensanpham' => $row['tensanpham'],
        'giasanpham' => $row['giasanpham'],
        'hinhanhsanpham' => $row['hinhanhsanpham'],
        'motasanpham' => $row['motasanpham'],
        'id_loaisanpham' => $row['id_loaisanpham']
    );
}

echo json_encode($mangsanpham);

$stmt->close();
$conn->close();
?>