CREATE DATABASE IF NOT EXISTS ship_route_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ship_route_db;

-- 1. 使用者帳號表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    researcher_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. 航線最佳化模擬紀錄表
CREATE TABLE IF NOT EXISTS route_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_code VARCHAR(30) NOT NULL,
    departure_port VARCHAR(50) NOT NULL,
    arrival_port VARCHAR(50) NOT NULL,
    wave_height DECIMAL(4,2) NOT NULL COMMENT '預測浪高(公尺)',
    wind_speed DECIMAL(5,2) NOT NULL COMMENT '預測風速(節)',
    ai_speed DECIMAL(4,2) NOT NULL COMMENT 'AI建議航速(節)',
    est_fuel DECIMAL(8,2) NOT NULL COMMENT '預估油耗(公噸)',
    est_hours DECIMAL(6,2) NOT NULL COMMENT '預估航行時間(小時)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 新增預設帳號 (帳號: admin / 密碼: password)
INSERT INTO users (username, password, researcher_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '系統研究員');

-- 新增 3 筆 AI 航線最佳化測試資料
INSERT INTO route_records (route_code, departure_port, arrival_port, wave_height, wind_speed, ai_speed, est_fuel, est_hours) VALUES
('RT-2026-001', '高雄港 (KHH)', '東京港 (TYO)', 1.80, 14.50, 15.20, 42.50, 72.50),
('RT-2026-002', '基隆港 (KEL)', '釜山港 (PUS)', 2.40, 21.00, 13.50, 31.20, 56.00),
('RT-2026-003', '高雄港 (KHH)', '新加坡港 (SIN)', 1.10, 9.80, 16.50, 58.90, 98.40);
