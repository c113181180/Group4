<?php
require 'config.php';
checkLogin();

$stmt = $pdo->query("SELECT * FROM route_records ORDER BY id DESC");
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>航線最佳化模擬紀錄</title>
    <style>
        body {
            font-family: "Microsoft JhengHei", Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 { margin-top: 0; color: #0b4f6c; }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th { background-color: #0b4f6c; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            color: #fff;
        }
        .btn-success { background-color: #28a745; }
        .btn-warning { background-color: #e0a800; color: #222; }
        .btn-danger  { background-color: #dc3545; }
        .btn-gray    { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container">
    <div class="header-bar">
        <h2>AI 天氣預報與海象資料之船舶航線最佳化紀錄</h2>
        <div>
            <span>研究員：<?= htmlspecialchars($_SESSION['researcher_name']) ?></span>
            <a href="logout.php" class="btn btn-gray" style="margin-left:10px;">登出</a>
        </div>
    </div>

    <a href="create.php" class="btn btn-success">+ 新增航線模擬紀錄</a>

    <table>
        <thead>
            <tr>
                <th>航線編號</th>
                <th>出發港</th>
                <th>目的港</th>
                <th>預測浪高(m)</th>
                <th>預測風速(kt)</th>
                <th>AI建議航速(kt)</th>
                <th>預估油耗(t)</th>
                <th>預估時間(hr)</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['route_code']) ?></td>
                    <td><?= htmlspecialchars($row['departure_port']) ?></td>
                    <td><?= htmlspecialchars($row['arrival_port']) ?></td>
                    <td><?= $row['wave_height'] ?></td>
                    <td><?= $row['wind_speed'] ?></td>
                    <td><?= $row['ai_speed'] ?></td>
                    <td><?= $row['est_fuel'] ?></td>
                    <td><?= $row['est_hours'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">修改</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('確定要刪除這筆紀錄嗎？');">刪除</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9">目前沒有任何資料</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
