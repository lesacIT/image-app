<?php
require_once 'config/database.php';

// Lấy tất cả bệnh nhân đã có ảnh
$stmt = $pdo->query("SELECT DISTINCT medical_code FROM patient_images ORDER BY medical_code");
$patients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách bệnh nhân</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .patient { padding: 10px; margin: 5px; background: #f0f0f0; border-radius: 5px; }
        a { text-decoration: none; color: #2196F3; }
    </style>
</head>
<body>
    <h1>📋 Danh sách bệnh nhân đã có ảnh</h1>
    <?php foreach ($patients as $p): ?>
        <div class="patient">
            <a href="/image-app/?patient_code=<?php echo $p['medical_code']; ?>">
                🏥 Mã: <?php echo $p['medical_code']; ?>
            </a>
        </div>
    <?php endforeach; ?>
    <p><a href="/image-app/">← Về trang chủ</a></p>
</body>
</html>