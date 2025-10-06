<?php
include("connect.php"); // Kết nối DB

date_default_timezone_set('Asia/Ho_Chi_Minh');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(16));
    $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

    // Kiểm tra email tồn tại
    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Lưu token và thời hạn
        $stmt2 = $conn->prepare("UPDATE user SET reset_token=?, reset_token_expiry=? WHERE email=?");
        $stmt2->bind_param("sss", $token, $expiry, $email);
        $stmt2->execute();

        // Tạo link đặt lại mật khẩu
        $scheme = $_SERVER['REQUEST_SCHEME'];     // http hoặc https
        $host = $_SERVER['HTTP_HOST'];             // localhost:81
        $path = dirname($_SERVER['PHP_SELF']);     // /server
        $link = "$scheme://$host$path/reset_password.php?token=$token";

        // Gửi email bằng PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'tin130604@gmail.com';       // Thay email thật của bạn
            $mail->Password   = 'ceut oiyf wccj jmit';         // Thay app password Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('tin130604@gmail.com', 'App Support');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Yeu cau dat lai mat khau";
            $mail->Body    = "Bạn đã yêu cầu đặt lại mật khẩu. Click vào link sau để tiến hành:<br><br><a href='$link'>$link</a><br><br>Link có hiệu lực trong 1 giờ.";

            $mail->send();
            echo json_encode(['status' => 'success', 'message' => 'Đã gửi email đặt lại mật khẩu!']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Không gửi được email.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email không tồn tại trong hệ thống.']);
    }
}
?>
