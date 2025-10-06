<?php
include "connect.php";

$sodienthoai = $_POST['sodienthoai'];
$diachi = $_POST['diachi'];
$id_khachhang = $_POST['id_khachhang'];
$tongtien = $_POST['tongtien']; 

// Kiểm tra dữ liệu đầu vào
if (strlen($sodienthoai) > 0 && strlen($diachi) > 0 && strlen($id_khachhang) > 0 && strlen($tongtien) > 0) {
    $query = "INSERT INTO donhang (madonhang, sodienthoai, diachi, id_khachhang, tongtien) 
              VALUES (NULL, '$sodienthoai', '$diachi', '$id_khachhang', '$tongtien')";

    if (mysqli_query($conn, $query)) {
        $iddonhang = $conn->insert_id;
        echo $iddonhang;
    } else {
        echo "Thêm đơn hàng thất bại";
    }
} else {
    echo "Vui lòng kiểm tra lại dữ liệu đầu vào";
}

?>
