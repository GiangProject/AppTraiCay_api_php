<?php
include "connect.php";
header('Content-Type: application/json');

// Lấy tham số
$type = $_GET['type'] ?? 'total'; 
$date = $_GET['date'] ?? '';
$month = $_GET['month'] ?? '';
$year = $_GET['year'] ?? '';

$where = "";
$params = [];
$types = "";

// Điều kiện lọc theo thời gian
switch ($type) {
    case 'day':
        if (empty($date)) {
            echo json_encode(["success" => false, "message" => "Vui lòng cung cấp ngày (YYYY-MM-DD)"]);
            exit;
        }
        $where = "WHERE DATE(dh.ngaydat) = ?";
        $params[] = $date;
        $types .= "s";
        break;
    case 'month':
        if (empty($month) || empty($year)) {
            echo json_encode(["success" => false, "message" => "Vui lòng cung cấp tháng và năm"]);
            exit;
        }
        $where = "WHERE MONTH(dh.ngaydat) = ? AND YEAR(dh.ngaydat) = ?";
        $params[] = $month;
        $params[] = $year;
        $types .= "ii";
        break;
    case 'year':
        if (empty($year)) {
            echo json_encode(["success" => false, "message" => "Vui lòng cung cấp năm"]);
            exit;
        }
        $where = "WHERE YEAR(dh.ngaydat) = ?";
        $params[] = $year;
        $types .= "i";
        break;
    default:
        // tổng cộng
        break;
}

// Câu truy vấn
$sql = "
    SELECT 
        l.tenloaisanpham AS loai, 
        SUM(ct.soluongsanpham * ct.giasanpham) AS doanhthu,
        SUM(ct.soluongsanpham) AS soluong
    FROM chitietdonhang ct
    JOIN sanpham sp ON ct.id_sanpham = sp.id_sanpham
    JOIN loaisanpham l ON sp.id_loaisanpham = l.id_loaisanpham
    JOIN donhang dh ON ct.madonhang = dh.madonhang
    $where
    GROUP BY l.id_loaisanpham
";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "loai" => $row["loai"],
            "doanhthu" => (float)$row["doanhthu"],
            "soluong" => (int)$row["soluong"]
        ];
    }
    echo json_encode(["success" => true, "data" => $data]);
} else {
    echo json_encode(["success" => false, "message" => "Không có dữ liệu"]);
}

$stmt->close();
$conn->close();
?>
