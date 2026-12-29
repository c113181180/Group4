<?php
require 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['researcher_name'] = $user['researcher_name'];
        header("Location: index.php");
        exit;
    } else {
        $error = '帳號或密碼錯誤！';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>登入 - 航線最佳化研究系統</title>
<head>
    <meta charset="UTF-8">
    <title>登入 - 航線最佳化研究系統</title>
    <style>
        body {
            font-family: "Microsoft JhengHei", Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 360px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 { margin-top: 0; color: #0b4f6c; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
            background-color: #0b4f6c;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        .error { color: #dc3545; margin-bottom: 15px; text-align: center; }
    </style>
</head>
</head>
<body>
<div class="container login-box">
    <h2>AI 航線最佳化研究系統</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>帳號</label>
            <input type="text" name="username" required placeholder="請輸入 admin">
        </div>
        <div class="form-group">
            <label>密碼</label>
            <input type="password" name="password" required placeholder="請輸入 password">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">登入系統</button>
    </form>
</div>
</body>
</html>