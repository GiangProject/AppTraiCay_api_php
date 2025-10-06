<?php
include "connect.php";

$id_khachhang = $_POST['id_khachhang'];
$query = "SELECT tenkhachhang, email FROM user WHERE id_khachhang = '$id_khachhang' LIMIT 1";
$data = mysqli_query($conn, $query);

if ($data && mysqli_num_rows($data) > 0) {
    $row = mysqli_fetch_assoc($data);
    echo json_encode($row);
} else {
    echo json_encode(["tenkhachhang" => "", "email" => ""]);
}
?>
