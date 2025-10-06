<?php
    include "connect.php";

    if (isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];

        // Bảo mật tránh SQL Injection
        $keyword = mysqli_real_escape_string($conn, $keyword);

        $query = "SELECT * FROM sanpham WHERE tensanpham LIKE '%$keyword%' ORDER BY id_sanpham DESC";
        $data = mysqli_query($conn, $query);

        $result = array();
        while ($row = mysqli_fetch_assoc($data)) {
            $result[] = $row;
        }

        // Trả về JSON
        echo json_encode($result);
    } else {
        echo json_encode([
            "error" => true,
            "message" => "Không có từ khóa tìm kiếm"
        ]);
    }
?>