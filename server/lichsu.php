<?php
include 'connect.php';

// Lấy tham số POST
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$id_khachhang = isset($_POST['id_khachhang']) ? (int)$_POST['id_khachhang'] : 0;

// Số bản ghi trên mỗi trang
$limit = 10; 
$offset = ($page - 1) * $limit;

if ($id_khachhang <= 0) {
    echo json_encode(["message" => "ID khách hàng không hợp lệ"]);
    exit();
}

$sql = "
    SELECT 
        ct.tensanpham AS ten_san_pham, 
        ct.giasanpham AS gia_san_pham, 
        ct.soluongsanpham AS so_luong, 
        dh.ngaydat AS ngay_dat, 
        dh.tongtien AS tong_tien
    FROM 
        chitietdonhang ct
    JOIN 
        donhang dh ON ct.madonhang = dh.madonhang
    WHERE 
        dh.id_khachhang = $id_khachhang
    ORDER BY 
        dh.ngaydat DESC
    LIMIT $limit OFFSET $offset
";

$lichSuDonHang = [];
if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $lichSuDonHang[] = $row;
    }
    $result->free();
}

if (!empty($lichSuDonHang)) {
    echo json_encode($lichSuDonHang);
} else {
    echo json_encode([]);  // trả về mảng rỗng khi hết dữ liệu
}

$conn->close();
?>