-- Tạo bảng patient_images
CREATE TABLE IF NOT EXISTS patient_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medical_code VARCHAR(50) UNIQUE NOT NULL COMMENT 'Mã bệnh nhân',
    file_name VARCHAR(255) NOT NULL COMMENT 'Tên file',
    file_path VARCHAR(500) NOT NULL COMMENT 'Đường dẫn file',
    file_size INT COMMENT 'Kích thước file (bytes)',
    file_type VARCHAR(100) COMMENT 'Loại file',
    description TEXT COMMENT 'Mô tả ảnh',
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian upload',
    INDEX idx_medical_code (medical_code)
);

-- Tạo bảng upload_history (lịch sử)
CREATE TABLE IF NOT EXISTS upload_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medical_code VARCHAR(50) NOT NULL COMMENT 'Mã bệnh nhân',
    action ENUM('create', 'update', 'delete') DEFAULT 'create' COMMENT 'Hành động',
    old_file_name VARCHAR(255) COMMENT 'Tên file cũ',
    new_file_name VARCHAR(255) COMMENT 'Tên file mới',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian thay đổi',
    INDEX idx_medical_code (medical_code)
);

-- Thêm dữ liệu mẫu (tùy chọn)
INSERT INTO patient_images (medical_code, file_name, file_path, description) VALUES 
('BN001', 'BN001.jpg', 'uploads/BN001.jpg', ' Nguyễn Văn A'),
('BN002', 'BN002.jpg', 'uploads/BN002.jpg', ' Trần Thị B');