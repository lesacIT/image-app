<?php
// index.php
$patientCode = isset($_GET['patient_code']) ? $_GET['patient_code'] : '';

// Kết nối database để kiểm tra ảnh đã có chưa
if ($patientCode) {
    require_once 'config/database.php';
    try {
        $stmt = $pdo->prepare("SELECT * FROM patient_images WHERE medical_code = ?");
        $stmt->execute([$patientCode]);
        $existingImage = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $existingImage = null;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Hệ thống quản lý ảnh bệnh nhân</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            padding: 20px;
        }
        
        header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .nav-bar {
            background: white;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .nav-bar a {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 0 5px;
            display: inline-block;
            font-weight: 600;
        }
        
        .nav-bar a:first-child {
            background: #2196F3;
            color: white;
        }
        
        .nav-bar a:last-child {
            background: #4CAF50;
            color: white;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .card h3 {
            color: #555;
            margin-bottom: 15px;
            margin-top: 20px;
        }
        
        .patient-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .patient-item {
            background: #f0f4f8;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .patient-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .patient-item a {
            text-decoration: none;
            color: #2196F3;
            font-weight: 600;
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            font-family: inherit;
        }
        
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #2196F3;
        }
        
        .form-group input[type="file"] {
            padding: 10px;
            border: 2px dashed #ddd;
            background: #f9f9f9;
        }
        
        .btn {
            padding: 12px 24px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #2196F3;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1976D2;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #4CAF50;
            color: white;
        }
        
        .btn-success:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: #ff9800;
            color: white;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .result-box {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            display: none;
        }
        
        .result-box.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            display: block;
        }
        
        .result-box.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            display: block;
        }
        
        .result-box.info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            display: block;
        }
        
        .image-preview {
            text-align: center;
            margin: 20px 0;
            display: none;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .current-image {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .current-image img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #856404;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #eee;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .card {
                padding: 20px;
            }
            
            .btn {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🏥 Hệ thống quản lý ảnh bệnh nhân</h1>
            <p>Mỗi bệnh nhân chỉ có <strong style="color:#ffeb3b;">1 ảnh duy nhất</strong> (upload mới sẽ ghi đè ảnh cũ)</p>
        </header>
        
        <div class="nav-bar">
            <a href="/image-app/?">🏠 Trang chủ</a>
             <a href="/image-app/all_images.php">📸 Tất cả ảnh</a>
    <a href="/image-app/all_images.php?filter_date=1&date=<?php echo date('Y-m-d'); ?>">📅 Ảnh hôm nay</a>
        </div>
        
        <?php if (empty($patientCode)): ?>
            <!-- Chưa chọn bệnh nhân -->
            <div class="card">
                <h2>📋 Chọn bệnh nhân</h2>
                
                
                <h3>Danh sách bệnh nhân mẫu:</h3>
                <div class="patient-list">
                    <div class="patient-item">
                        <a href="?patient_code=BN001">👤 BN001</a>
                        <p style="font-size:12px; color:#888; margin-top:5px">Nguyễn Văn A</p>
                    </div>
                    <div class="patient-item">
                        <a href="?patient_code=BN002">👩 BN002</a>
                        <p style="font-size:12px; color:#888; margin-top:5px">Trần Thị B</p>
                    </div>
                    <div class="patient-item">
                        <a href="?patient_code=BN003">👤 BN003</a>
                        <p style="font-size:12px; color:#888; margin-top:5px">Lê Văn C</p>
                    </div>
                    <div class="patient-item">
                        <a href="?patient_code=BN004">👩 BN004</a>
                        <p style="font-size:12px; color:#888; margin-top:5px">Phạm Thị D</p>
                    </div>
                </div>
                
                <hr>
                
                <h3>Hoặc nhập mã bệnh nhân:</h3>
                <form method="GET" action="">
                    <div class="form-group">
                        <input type="text" 
                               name="patient_code" 
                               placeholder="Nhập mã bệnh nhân (VD: BN001, BN002, ...)" 
                               required>
                    </div>
                    <button type="submit" class="btn btn-primary">🔍 Tra cứu</button>
                </form>
                
                <div class="warning-box" style="margin-top: 20px;">
                    ⚠️ <strong>Lưu ý:</strong> Mỗi bệnh nhân chỉ được lưu <strong>1 ảnh duy nhất</strong>. 
                    Nếu upload ảnh mới, ảnh cũ sẽ bị <strong>ghi đè</strong>.
                </div>
            </div>
            
        <?php else: ?>
            <!-- Đã chọn bệnh nhân -->
            <div class="card">
                <h2>📸 Quản lý ảnh bệnh nhân</h2>
                
                <div class="info-text" style="background:#e8f5e9; padding:15px; border-radius:10px; margin-bottom:20px;">
                    ✅ <strong>Bệnh nhân:</strong> <?php echo htmlspecialchars($patientCode); ?>
                </div>
                
                <?php if ($existingImage): ?>
                    <!-- Đã có ảnh -->
                    <div class="current-image">
                        <h3>🖼️ Ảnh hiện tại của bệnh nhân</h3>
                        <img src="<?php echo $existingImage['file_path']; ?>" alt="Current image">
                        <p style="margin-top: 10px;">
                            📅 Upload: <?php echo date('d/m/Y H:i:s', strtotime($existingImage['uploaded_at'])); ?><br>
                            📁 Kích thước: <?php echo round($existingImage['file_size'] / 1024, 2); ?> KB
                        </p>
                        <?php if (!empty($existingImage['description'])): ?>
                            <p>📝 Mô tả: <?php echo htmlspecialchars($existingImage['description']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="warning-box">
                        ⚠️ <strong>Cảnh báo:</strong> Upload ảnh mới sẽ <strong>XÓA ảnh cũ</strong> và thay thế bằng ảnh mới!
                    </div>
                <?php else: ?>
                    <div class="warning-box" style="background:#e3f2fd; color:#0c5460;">
                        📭 <strong>Chưa có ảnh</strong> - Hãy upload ảnh đầu tiên cho bệnh nhân này.
                    </div>
                <?php endif; ?>
                
                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>📷 Chọn ảnh mới:</label>
                        <input type="file" name="image" id="image" accept="image/*" required>
                        <small style="color:#999;">Chấp nhận: JPG, PNG, GIF (tối đa 5MB)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>📝 Mô tả ảnh (tùy chọn):</label>
                        <textarea name="description" id="description" rows="2" placeholder="VD:  ngày 25/03/2024"></textarea>
                    </div>
                    
                    <div id="previewContainer" class="image-preview">
                        <label>🔍 Xem trước ảnh mới:</label>
                        <img id="previewImage" src="" alt="Preview">
                    </div>
                    
                    <button type="submit" class="btn btn-success" id="uploadBtn">
                        <?php echo $existingImage ? '🔄 Cập nhật ảnh (ghi đè)' : '⬆️ Upload ảnh'; ?>
                    </button>
                </form>
                
                <div id="resultBox" class="result-box"></div>
                
                <hr>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="?patient_code=<?php echo $patientCode; ?>&view=1" class="btn btn-primary">
                        🖼️ Xem ảnh của bệnh nhân
                    </a>
                    <a href="?" class="btn" style="background:#6c757d; color:white; margin-left:10px;">
                        ← Chọn bệnh nhân khác
                    </a>
                </div>
            </div>
            
            <?php if (isset($_GET['view']) && $existingImage): ?>
            <!-- Hiển thị ảnh đã upload -->
            <div class="card">
                <h2>🖼️ Ảnh của bệnh nhân: <?php echo htmlspecialchars($patientCode); ?></h2>
                <div style="text-align: center;">
                    <img src="<?php echo $existingImage['file_path']; ?>" style="max-width:100%; border-radius:10px;">
                    <p style="margin-top:15px;">
                        📅 Upload: <?php echo date('d/m/Y H:i:s', strtotime($existingImage['uploaded_at'])); ?><br>
                        <?php if (!empty($existingImage['description'])): ?>
                            📝 Mô tả: <?php echo htmlspecialchars($existingImage['description']); ?>
                        <?php endif; ?>
                    </p>
                    <a href="<?php echo $existingImage['file_path']; ?>" download class="btn btn-success" style="margin-top:10px;">
                        💾 Tải ảnh xuống
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>
    
    <script>
        // Preview ảnh
        const imageInput = document.getElementById('image');
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewImg = document.getElementById('previewImage');
                        const previewContainer = document.getElementById('previewContainer');
                        previewImg.src = e.target.result;
                        previewContainer.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Upload form
        const uploadForm = document.getElementById('uploadForm');
        if (uploadForm) {
            uploadForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const patientCode = '<?php echo $patientCode; ?>';
                const fileInput = document.getElementById('image');
                const file = fileInput.files[0];
                
                if (!file) {
                    alert('Vui lòng chọn ảnh');
                    return;
                }
                
                const formData = new FormData();
                formData.append('image', file);
                formData.append('patient_code', patientCode);
                formData.append('description', document.getElementById('description').value);
                
                const uploadBtn = document.getElementById('uploadBtn');
                const resultBox = document.getElementById('resultBox');
                
                uploadBtn.disabled = true;
                uploadBtn.textContent = '⏳ Đang xử lý...';
                resultBox.className = 'result-box';
                resultBox.style.display = 'none';
                
                try {
                    const response = await fetch('api/upload.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        resultBox.className = 'result-box success';
                        resultBox.innerHTML = `
                            ✅ <strong>${result.message}</strong><br>
                            📁 File: ${result.data.file_name}<br>
                            📅 Thời gian: ${new Date().toLocaleString('vi-VN')}
                            <br><br>
                            <a href="?patient_code=${patientCode}&view=1" class="btn btn-primary" style="display:inline-block; margin-top:10px;">
                                🔍 Xem ảnh ngay
                            </a>
                        `;
                        fileInput.value = '';
                        document.getElementById('previewContainer').style.display = 'none';
                        // Reload để hiển thị ảnh mới
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        resultBox.className = 'result-box error';
                        resultBox.innerHTML = `❌ Lỗi: ${result.error}`;
                    }
                    
                    resultBox.style.display = 'block';
                    
                } catch (error) {
                    resultBox.className = 'result-box error';
                    resultBox.innerHTML = `❌ Lỗi kết nối: ${error.message}`;
                    resultBox.style.display = 'block';
                } finally {
                    uploadBtn.disabled = false;
                    uploadBtn.textContent = '<?php echo $existingImage ? '🔄 Cập nhật ảnh (ghi đè)' : '⬆️ Upload ảnh'; ?>';
                }
            });
        }
    </script>
</body>
</html>