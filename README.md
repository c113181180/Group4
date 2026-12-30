# DBSB_第四組_AI 天氣預報與海象資料之船舶航線
https://youtu.be/WKtP-T2x878?si=Qin1Yv-Jdsc5zJvS

<img width="2720" height="1530" alt="image" src="https://github.com/user-attachments/assets/c01e8d7a-eb35-49a1-b67b-ce52e6dfe19a" />

# DBSB_第四組_AI 天氣預報與海象資料之船舶航線

![AI航線最佳化系統指南](https://github.com/user-attachments/assets/c01e8d7a-eb35-49a1-b67b-ce52e6dfe19a)

這是一個以 **LAMP（Linux/Windows、Apache、MySQL、PHP）架構**為基礎的船舶航線資料管理系統。系統使用 **PDO（PHP Data Objects）** 進行資料庫連線，透過 PHP 與 MySQL 管理船舶航線紀錄，並記錄航線代碼、起訖港口、預測海象資料、AI 建議航速、預估燃油及航行時間等資訊。

請在 XAMPP 的 `htdocs` 資料夾下，建立一個新資料夾命名為 `crew_system`，並建立以下資料夾及檔案：

Plaintext

```
htdocs/
└── crew_system/
        ├── config.php       (資料庫連線與登入檢查設定)
        ├── database.sql     (資料庫與測試資料)
        ├── login.php        (登入頁面)
        ├── index.php        (主畫面：顯示航線紀錄 - Read)
        ├── create.php       (新增航線紀錄 - Create)
        ├── edit.php         (修改航線紀錄 - Update)
        ├── delete.php       (刪除航線紀錄 - Delete)
        └── logout.php       (登出)
```

---

### 第一步：建立資料庫 (SQL)

請打開瀏覽器進入 `http://localhost/phpmyadmin`，選擇 SQL 頁面，執行 `ship_route_ai/database.sql` 中的 SQL 指令。這會建立資料庫、資料表，並預先加入一組管理員帳號及測試航線資料。

**預設帳號：`admin` / 密碼：`password`**

SQL

```sql
-- 1. 建立資料庫
CREATE DATABASE IF NOT EXISTS ship_route_db
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ship_route_db;

-- 2. 建立使用者資料表 (用於登入)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    researcher_name VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. 建立船舶航線紀錄資料表
CREATE TABLE IF NOT EXISTS route_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_code VARCHAR(30) NOT NULL COMMENT '航線代碼',
    departure_port VARCHAR(50) NOT NULL COMMENT '出發港口',
    arrival_port VARCHAR(50) NOT NULL COMMENT '抵達港口',
    wave_height DECIMAL(4,2) COMMENT '預測波高 (m)',
    wind_speed DECIMAL(5,2) COMMENT '預測風速 (knots)',
    ai_speed DECIMAL(4,2) COMMENT 'AI 建議航速 (knots)',
    est_fuel DECIMAL(8,2) COMMENT '預估燃油消耗 (tons)',
    est_hours DECIMAL(6,2) COMMENT '預估航行時間 (hours)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. 插入預設管理員帳號
INSERT INTO users (username, password, researcher_name)
VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '系統研究員'
);

-- 5. 插入測試航線資料
INSERT INTO route_records
(route_code, departure_port, arrival_port, wave_height, wind_speed, ai_speed, est_fuel, est_hours)
VALUES
('RT-2026-001', '高雄港 (KHH)', '東京港 (TYO)', 1.80, 14.50, 15.20, 42.50, 72.50),
('RT-2026-002', '基隆港 (KEL)', '釜山港 (PUS)', 2.40, 21.00, 13.50, 31.20, 56.00),
('RT-2026-003', '高雄港 (KHH)', '新加坡港 (SIN)', 1.10, 9.80, 16.50, 58.90, 98.40);
```

---

### 第二步：PHP 程式碼實作

#### 1. 資料庫連線 (`config.php`)

這是所有檔案的基礎，負責連接 MySQL 資料庫，並設定 PDO 的錯誤處理、資料讀取格式及預處理語句。

此外，也包含登入狀態檢查功能，使用者尚未登入時，系統會自動導向登入頁面。

PHP

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$db   = 'ship_route_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

// 登入狀態檢查
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>
```

#### 2. 登入介面 (`login.php`)

使用者進入系統時，會先看到登入頁面。

系統會透過 PDO 預處理語句查詢使用者帳號，再使用 `password_verify()` 驗證密碼。登入成功後，將使用者 ID 與研究人員名稱儲存於 Session，並導向主畫面。

PHP

```php
<?php
require 'config.php';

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
        $error = "帳號或密碼錯誤！";
    }
}
?>
```

#### 3. 主儀表板 (`index.php`)

這是系統的主要操作頁面，負責讀取資料庫中所有船舶航線紀錄，並依照資料 ID 由新到舊顯示紀錄。

畫面包含以下資訊：

- 航線代碼 (Route Code)
- 出發港口 (Departure Port)
- 抵達港口 (Arrival Port)
- 預測波高 (Wave Height)
- 預測風速 (Wind Speed)
- AI 建議航速 (AI Speed)
- 預估燃油消耗 (Estimated Fuel)
- 預估航行時間 (Estimated Hours)

每筆紀錄都提供編輯及刪除功能，並可透過新增按鈕建立新的航線資料。

PHP

```php
<?php
require 'config.php';
checkLogin();

// 讀取所有船舶航線紀錄
$stmt = $pdo->query("SELECT * FROM route_records ORDER BY id DESC");
$records = $stmt->fetchAll();
?>
```

#### 4. 新增頁面 (`create.php`)

使用者可以透過新增頁面輸入船舶航線資料，包含航線代碼、出發港口、抵達港口、預測波高、預測風速、AI 建議航速、預估燃油及預估航行時間。

提交表單後，系統會使用 PDO 預處理語句將資料新增至 `route_records` 資料表，完成後自動返回主畫面。

PHP

```php
<?php
require 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO route_records
    (route_code, departure_port, arrival_port, wave_height,
    wind_speed, ai_speed, est_fuel, est_hours)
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
```

#### 5. 編輯頁面 (`edit.php`)

使用者可以選擇主畫面中的航線紀錄，進入編輯頁面修改原有資料。

系統會先根據網址傳入的 ID 查詢資料庫，取得該筆航線紀錄，再將原始資料顯示於表單中。

修改完成後，透過 PDO 預處理語句執行 UPDATE，更新資料庫中的航線紀錄。

PHP

```php
<?php
require 'config.php';
checkLogin();

$id = $_GET['id'] ?? null;

// 取得原始資料
$stmt = $pdo->prepare("SELECT * FROM route_records WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch();

if (!$record) {
    die("找不到該筆資料！");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE route_records SET
    route_code = ?,
    departure_port = ?,
    arrival_port = ?,
    wave_height = ?,
    wind_speed = ?,
    ai_speed = ?,
    est_fuel = ?,
    est_hours = ?
    WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['route_code'],
        $_POST['departure_port'],
        $_POST['arrival_port'],
        $_POST['wave_height'],
        $_POST['wind_speed'],
        $_POST['ai_speed'],
        $_POST['est_fuel'],
        $_POST['est_hours'],
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>
```

#### 6. 刪除邏輯 (`delete.php`) & 登出 (`logout.php`)

**delete.php：**

使用者在主畫面選擇刪除航線紀錄時，系統會取得該筆資料的 ID，並使用 PDO 預處理語句執行 DELETE，刪除指定的航線資料。

刪除完成後，自動返回主畫面。

PHP

```php
<?php
require 'config.php';
checkLogin();

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM route_records WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
?>
```

**logout.php：**

使用者點擊登出後，系統會清除目前的 Session 資料並結束 Session，最後返回登入頁面。

PHP

```php
<?php
session_start();

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
```

---

### 如何執行

1. 確保 XAMPP 的 Apache 和 MySQL 已經啟動 (Start)。
2. 將 `crew_system` 資料夾放入 `C:\xampp\htdocs\`。
3. 在瀏覽器輸入 `http://localhost/phpmyadmin`，執行 `/database.sql` 中的 SQL 指令。
4. 確認 `Group4/ship_route_ai/config.php` 中的資料庫名稱、帳號及密碼與本機 MySQL 設定一致。
5. 在瀏覽器輸入 `http://localhost/Group4/ship_route_ai/login.php`。
6. 使用帳號：**admin** / 密碼：**password** 登入系統。

完成一個具備基本資安概念（PDO 預處理語句、密碼雜湊、Session 登入驗證）及 CRUD 資料管理功能的船舶航線紀錄系統，可用於管理航線、海象資料及航行效能相關紀錄。

---

### 系統演示影片

[▶ AI 天氣預報與海象資料之船舶航線－演示結果](https://youtu.be/WKtP-T2x878?si=Qin1Yv-Jdsc5zJvS)

