<?php
require "connect.php";

header('Content-Type: application/json'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['matkhau']);

    // Truy vấn người dùng theo email
    $query = "SELECT * FROM user WHERE email = '$email' AND role = 'user'";
    $data = mysqli_query($conn, $query);

    if (mysqli_num_rows($data) > 0) {
        $row = mysqli_fetch_assoc($data);
        $hashed_password = $row['matkhau'];

        if (password_verify($password, $hashed_password)) {
            // Thành công: trả về JSON đầy đủ
            $response = array(
                "status" => "success",
                "id_khachhang" => $row['id_khachhang'] ,
                "tenkhachhang" => $row['tenkhachhang'],
                "email" => $row['email'],
                "matkhau" => $row['matkhau'] 
            );
        } else {
            $response = array(
                "status" => "fail",
                "message" => "Sai mật khẩu"
            );
        }
    } else {
        $response = array(
            "status" => "fail",
            "message" => "Tài khoản không tồn tại"
        );
    }

    echo json_encode($response);
}
?>