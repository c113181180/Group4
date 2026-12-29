<?php
require 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO route_records 
            (route_code, departure_port, arrival_port, wave_height, wind_speed, ai_speed, est_fuel, est_hours) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['route_code'],
        $_POST['departure_port'],
        $_POST['arrival_port'],
        $_POST['wave_height'],
        $_POST['wind_speed'],
        $_POST['ai_speed'],
        $_POST['est_fuel'],
        $_POST['est_hours']
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>新增航線紀錄</title>
    <style>
        body {
            font-family: "Microsoft JhengHei", Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 550px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            color: #0b4f6c;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            color: #fff;
            margin-right: 8px;
        }
        .btn-primary { background-color: #0b4f6c; }
        .btn-gray    { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container" style="max-width: 550px;">
    <h2>新增航線模擬紀錄</h2>
    <form method="POST">
        <div class="form-group"><label>航線編號</label><input type="text" name="route_code" required placeholder="例如 RT-2026-004"></div>
        <div class="form-group"><label>出發港</label><input type="text" name="departure_port" required></div>
        <div class="form-group"><label>目的港</label><input type="text" name="arrival_port" required></div>
        <div class="form-group"><label>預測浪高 (公尺)</label><input type="number" step="0.01" name="wave_height" required></div>
        <div class="form-group"><label>預測風速 (節)</label><input type="number" step="0.01" name="wind_speed" required></div>
        <div class="form-group"><label>AI 建議航速 (節)</label><input type="number" step="0.01" name="ai_speed" required></div>
        <div class="form-group"><label>預估油耗 (公噸)</label><input type="number" step="0.01" name="est_fuel" required></div>
        <div class="form-group"><label>預估航行時間 (小時)</label><input type="number" step="0.01" name="est_hours" required></div>
        <button type="submit" class="btn btn-primary">儲存紀錄</button>
        <a href="index.php" class="btn btn-gray">返回列表</a>
    </form>
</div>
</body>
</html>