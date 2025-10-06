<?php
require "connect.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['matkhau']);

    if (empty($email) || empty($password)) {
        echo json_encode([
            "status" => "fail",
            "message" => "Thiếu email hoặc mật khẩu"
        ]);
        exit;
    }

    // Truy vấn người dùng theo email
    $query = "SELECT * FROM user WHERE email = ? AND role = 'admin'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['matkhau'];

        if (password_verify($password, $hashed_password)) {
            echo json_encode([
                "status" => "success",
                "id_khachhang" => $row['id_khachhang'],
                "tenkhachhang" => $row['tenkhachhang'],
                "email" => $row['email'],
                "matkhau" => $row['matkhau'],
                "role" => $row['role'] 
            ]);
        } else {
            echo json_encode([
                "status" => "fail",
                "message" => "Sai mật khẩu"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "fail",
            "message" => "Không tìm thấy tài khoản admin"
        ]);
    }

    $stmt->close();
    $conn->close();
}
?>
