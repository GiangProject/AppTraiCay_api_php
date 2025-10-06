<?php
include("connect.php");

$token = $_GET['token'] ?? '';
$valid = false;
$message = "";

if ($token) {
    // Kiểm tra token hợp lệ
    $stmt = $conn->prepare("SELECT * FROM user WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $valid = true;

        // Nếu người dùng gửi form đặt lại mật khẩu
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = $_POST['password'];
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare("UPDATE user SET matkhau=?, reset_token=NULL, reset_token_expiry=NULL WHERE reset_token=?");
            $stmt2->bind_param("ss", $hashed, $token);
            $stmt2->execute();

            $message = "<p style='color:green;'>Mật khẩu đã được đặt lại thành công. Bạn có thể đăng nhập lại.</p>";
            $valid = false; // Đặt lại để ẩn form
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('./background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #f6f0e0;
            padding: 30px 50px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }
        .logo {
            display: block;
            margin: 0 auto 20px auto;
            max-width: 120px;
        }

    </style>
</head>
<body>
    <div class="container">
        <img src="./logo.jpg" alt="Logo" class="logo">
        <h2>Đặt lại mật khẩu</h2>

        <?php
            if (!empty($message)) {
                echo "<div class='message success'>$message</div>";
            } elseif (!$token) {
                echo "<div class='message error'>Link không hợp lệ.</div>";
            } elseif (!$valid) {
                echo "<div class='message error'>Token không hợp lệ hoặc đã hết hạn.</div>";
            }
        ?>

        <?php if ($valid): ?>
            <form method="POST">
                <label for="password">Mật khẩu mới:</label>
                <input type="password" id="password" name="password" required>
                <button type="submit">Xác nhận</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

