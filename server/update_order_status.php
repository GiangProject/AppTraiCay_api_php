<?php
file_put_contents("log.txt", json_encode($_POST) . "\n", FILE_APPEND);

header('Content-Type: application/json');
include "connect.php";

// Yêu cầu các file PHPMailer
try {
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => "Lỗi tải PHPMailer: " . $e->getMessage()]);
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$madonhang = isset($_POST['madonhang']) ? intval($_POST['madonhang']) : 0;
$trangthai = isset($_POST['trangthai']) ? $_POST['trangthai'] : '';

if ($madonhang && $trangthai === 'Đã duyệt') {
    $query_info = "SELECT d.tongtien, d.ngaydat, u.tenkhachhang, u.email 
                   FROM donhang d 
                   JOIN user u ON d.id_khachhang = u.id_khachhang 
                   WHERE d.madonhang = ?";
    $stmt_info = $conn->prepare($query_info);
    if (!$stmt_info) {
        echo json_encode(["success" => false, "error" => "Lỗi chuẩn bị truy vấn: " . $conn->error]);
        exit;
    }
    $stmt_info->bind_param("i", $madonhang);
    $stmt_info->execute();
    $result_info = $stmt_info->get_result();
    if ($result_info->num_rows === 0) {
        echo json_encode(["success" => false, "error" => "Không tìm thấy đơn hàng"]);
        $stmt_info->close();
        exit;
    }
    $row_info = $result_info->fetch_assoc();
    $tenkhachhang = $row_info['tenkhachhang'];
    $email = $row_info['email'];
    $tongtien = $row_info['tongtien'];
    $ngaydat = $row_info['ngaydat'];
    $stmt_info->close();
    if (empty($email)) {
        echo json_encode(["success" => false, "error" => "Email khách hàng không tồn tại"]);
        exit;
    }
    $query_details = "SELECT tensanpham, giasanpham, soluongsanpham 
                     FROM chitietdonhang 
                     WHERE madonhang = ?";
    $stmt_details = $conn->prepare($query_details);
    if (!$stmt_details) {
        echo json_encode(["success" => false, "error" => "Lỗi chuẩn bị truy vấn chi tiết: " . $conn->error]);
        exit;
    }
    $stmt_details->bind_param("i", $madonhang);
    $stmt_details->execute();
    $result_details = $stmt_details->get_result();

    $details = [];
    while ($row = $result_details->fetch_assoc()) {
        $details[] = $row;
    }
    $stmt_details->close();
    $query = "UPDATE donhang SET trangthai = ? WHERE madonhang = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        echo json_encode(["success" => false, "error" => "Lỗi chuẩn bị truy vấn cập nhật: " . $conn->error]);
        exit;
    }
    $stmt->bind_param("si", $trangthai, $madonhang);
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'legiang8880077@gmail.com'; 
            $mail->Password = 'uuso wvbq slyq dxgk'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('legiang8880077@gmail.com', 'Trái Cây Thanh Sang'); 
            $mail->addAddress($email, $tenkhachhang);
            $mail->isHTML(true);
            $mail->Subject = 'Thông báo duyệt đơn hàng #' . $madonhang;
            $mail->CharSet = 'UTF-8';

            // Nội dung email
            $body = "<h3>Kính gửi $tenkhachhang,</h3>";
            $body .= "<p>Đơn hàng #$madonhang của bạn đã được duyệt thành công.</p>";
            $body .= "<p><b>Thông tin đơn hàng:</b></p>";
            $body .= "<ul>";
            $body .= "<li>Mã đơn: $madonhang</li>";
            $body .= "<li>Tổng tiền: " . number_format($tongtien, 2) . " VND</li>";
            $body .= "<li>Ngày đặt: $ngaydat</li>";
            $body .= "</ul>";
            $body .= "<p><b>Chi tiết đơn hàng:</b></p>";
            $body .= "<table border='1' cellpadding='5'>";
            $body .= "<tr><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th></tr>";
            foreach ($details as $item) {
                $body .= "<tr>";
                $body .= "<td>" . htmlspecialchars($item['tensanpham']) . "</td>";
                $body .= "<td>" . number_format($item['giasanpham'], 0) . " VND</td>";
                $body .= "<td>" . $item['soluongsanpham'] . "</td>";
                $body .= "</tr>";
            }
            $body .= "</table>";
            $body .= "<p>Cảm ơn bạn đã mua sắm tại Trái Cây Thanh Sang!</p>";

            $mail->Body = $body;

            if ($mail->send()) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => true, "warning" => "Lỗi gửi email: " . $mail->ErrorInfo]);
            }
        } catch (Exception $e) {
            echo json_encode(["success" => true, "warning" => "Lỗi gửi email: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "error" => "Lỗi cập nhật trạng thái"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Thiếu hoặc sai dữ liệu"]);
}

$conn->close();
?>