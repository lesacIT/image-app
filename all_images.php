<?php
// all_images.php - Xem tất cả ảnh với chức năng lọc theo ngày
require_once 'config/database.php';

// Bật hiển thị lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Lấy ngày được chọn từ URL, mặc định là hôm nay
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$filterByDate = isset($_GET['filter_date']) && $_GET['filter_date'] == '1';

// Lấy tất cả ảnh (có hoặc không lọc theo ngày)
try {
    // Kiểm tra kết nối database
    if (!isset($pdo)) {
        throw new Exception('Không thể kết nối database');
    }
    
    // Kiểm tra bảng có tồn tại không
    $stmt = $pdo->query("SHOW TABLES LIKE 'patient_images'");
    if ($stmt->rowCount() == 0) {
        throw new Exception('Bảng patient_images chưa được tạo! Vui lòng chạy SQL tạo bảng.');
    }
    
    // Xây dựng query dựa trên bộ lọc
    if ($filterByDate) {
        $stmt = $pdo->prepare("SELECT * FROM patient_images WHERE DATE(uploaded_at) = ? ORDER BY uploaded_at DESC");
        $stmt->execute([$selectedDate]);
        $allImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->query("SELECT * FROM patient_images ORDER BY uploaded_at DESC");
        $allImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Thống kê theo ngày
    $stmt = $pdo->query("SELECT DATE(uploaded_at) as upload_date, COUNT(*) as count FROM patient_images GROUP BY DATE(uploaded_at) ORDER BY upload_date DESC");
    $dailyStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $totalImages = count($allImages);
    $error = null;
    
} catch(PDOException $e) {
    $allImages = [];
    $totalImages = 0;
    $dailyStats = [];
    $error = "Database: " . $e->getMessage();
} catch(Exception $e) {
    $allImages = [];
    $totalImages = 0;
    $dailyStats = [];
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Tất cả ảnh bệnh nhân - Lọc theo ngày</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; color: white; margin-bottom: 30px; padding: 20px; }
        header h1 { font-size: 2rem; margin-bottom: 10px; }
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
            font-weight: 600;
            display: inline-block;
        }
        .nav-bar a:first-child { background: #2196F3; color: white; }
        .nav-bar a:last-child { background: #4CAF50; color: white; }
        
        /* Filter section styles */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .filter-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        .date-filter {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .date-input-group {
            flex: 1;
            min-width: 200px;
        }
        .date-input-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: 500;
        }
        .date-input-group input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .date-input-group input:focus {
            outline: none;
            border-color: #2196F3;
        }
        .btn-filter {
            background: #2196F3;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-filter:hover { background: #1976D2; }
        .btn-reset {
            background: #9e9e9e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-reset:hover { background: #757575; }
        
        /* Daily stats styles */
        .daily-stats {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }
        .stat-item {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .stat-item:hover {
            background: #e3f2fd;
            transform: translateY(-2px);
        }
        .stat-date {
            font-weight: bold;
            color: #2196F3;
        }
        .stat-count {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        .current-filter {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
        }
        
        .stats {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2196F3;
        }
        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .image-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .image-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.2); }
        .image-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            cursor: pointer;
            background: #f0f0f0;
        }
        .image-info { padding: 15px; }
        .patient-code {
            background: #e3f2fd;
            color: #1976D2;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 10px;
        }
        .image-info p { margin: 8px 0; color: #666; font-size: 14px; word-break: break-all; }
        .btn-delete {
            background: #f44336;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .btn-delete:hover { background: #d32f2f; }
        .empty {
            background: white;
            border-radius: 20px;
            padding: 60px;
            text-align: center;
            color: #999;
        }
        .debug-info {
            background: #e3f2fd;
            border: 1px solid #bbdef5;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            cursor: pointer;
        }
        .modal-content {
            margin: auto;
            display: block;
            width: 90%;
            max-width: 90%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .modal-content img { width: 100%; height: auto; border-radius: 10px; }
        .close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .gallery { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
            .nav-bar a { display: block; margin: 5px 0; }
            .date-filter { flex-direction: column; }
            .btn-filter, .btn-reset { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📸 Danh sách ảnh bệnh nhân</h1>
            <p>Lọc ảnh theo ngày upload | Mỗi bệnh nhân <strong>chỉ có 1 ảnh duy nhất</strong></p>
        </header>
        
        <div class="nav-bar">
            <a href="/image-app/">🏠 Trang chủ</a>
            <a href="/image-app/all_images.php">📸 Tất cả ảnh</a>
        </div>
        
        <!-- Filter by date section -->
        <div class="filter-section">
            <div class="filter-title">📅 Lọc ảnh theo ngày upload</div>
            <form method="GET" action="" class="date-filter">
                <div class="date-input-group">
                    <label>Chọn ngày:</label>
                    <input type="date" name="date" value="<?php echo $selectedDate; ?>" required>
                </div>
                <input type="hidden" name="filter_date" value="1">
                <button type="submit" class="btn-filter">🔍 Xem ảnh trong ngày</button>
                <a href="all_images.php" class="btn-reset">🔄 Xem tất cả</a>
            </form>
            
            <?php if ($filterByDate): ?>
            <div class="current-filter">
                📌 Đang xem: <strong><?php echo date('d/m/Y', strtotime($selectedDate)); ?></strong> 
                (<?php echo $totalImages; ?> ảnh)
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Daily statistics -->
        <?php if (!empty($dailyStats)): ?>
        <div class="daily-stats">
            <div class="filter-title">📊 Thống kê theo ngày (Click để xem)</div>
            <div class="stats-grid">
                <?php foreach ($dailyStats as $stat): ?>
                <div class="stat-item" onclick="location.href='?date=<?php echo $stat['upload_date']; ?>&filter_date=1'">
                    <div class="stat-date"><?php echo date('d/m/Y', strtotime($stat['upload_date'])); ?></div>
                    <div class="stat-count"><?php echo $stat['count']; ?> ảnh</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Hiển thị lỗi nếu có -->
        <?php if ($error): ?>
            <div class="error-box">
                <strong>❌ Lỗi:</strong> <?php echo htmlspecialchars($error); ?>
                <br><br>
                <strong>🔧 Cách khắc phục:</strong>
                <ol style="margin-left: 20px; margin-top: 10px;">
                    <li>Kiểm tra database đã tạo chưa: <code>image-app</code></li>
                    <li>Chạy SQL tạo bảng <code>patient_images</code></li>
                    <li>Kiểm tra file <code>config/database.php</code></li>
                </ol>
            </div>
        <?php endif; ?>
        
        <!-- Debug: Hiển thị thông tin database -->
        <!-- <div class="debug-info">
            <strong>🔍 Thông tin debug:</strong><br>
            📁 Thư mục dự án: <strong>image-app</strong><br>
            🗄️ Database đang dùng: <strong>image-app</strong><br>
            📊 Số ảnh hiển thị: <strong><?php echo $totalImages; ?></strong><br>
            <?php if ($filterByDate): ?>
            📅 Ngày đang xem: <strong><?php echo date('d/m/Y', strtotime($selectedDate)); ?></strong><br>
            <?php endif; ?>
            <?php if ($totalImages > 0): ?>
                📁 Đường dẫn mẫu: <?php echo htmlspecialchars($allImages[0]['file_path'] ?? 'chưa có'); ?><br>
                🔗 URL đầy đủ: http://localhost/image-app/<?php echo htmlspecialchars($allImages[0]['file_path'] ?? ''); ?>
            <?php endif; ?>
        </div> -->
        
        <?php if ($totalImages > 0): ?>
        
        <div class="stats">
            <span class="stat-number"><?php echo $totalImages; ?></span> 
            <?php echo $filterByDate ? 'ảnh được upload ngày ' . date('d/m/Y', strtotime($selectedDate)) : 'bệnh nhân đã có ảnh'; ?>
        </div>
        
        <div class="gallery">
            <?php foreach ($allImages as $image): ?>
            <div class="image-card" data-id="<?php echo $image['id']; ?>">
                <?php 
                // Tạo đường dẫn đầy đủ cho ảnh
                $imagePath = $image['file_path'];
                // Đảm bảo đường dẫn đúng
                if (strpos($imagePath, 'uploads/') === 0) {
                    $fullImageUrl = '/image-app/' . $imagePath;
                } else {
                    $fullImageUrl = '/image-app/uploads/' . $imagePath;
                }
                ?>
                <img src="<?php echo $fullImageUrl; ?>" 
                     alt="<?php echo htmlspecialchars($image['file_name']); ?>"
                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'%3E%3Crect fill=\'%23ddd\' width=\'100\' height=\'100\'/%3E%3Ctext fill=\'%23999\' x=\'50\' y=\'50\' text-anchor=\'middle\' dy=\'.3em\'%3EKhông tải được%3C/text%3E%3C/svg%3E'; this.onerror=null;"
                     onclick="showModal(this.src)">
                <div class="image-info">
                    <span class="patient-code">🏥 Mã: <?php echo htmlspecialchars($image['medical_code']); ?></span>
                    <p>📅 Upload: <?php echo date('d/m/Y H:i:s', strtotime($image['uploaded_at'])); ?></p>
                    <p>📁 File: <?php echo htmlspecialchars($image['file_name']); ?></p>
                    <?php if (!empty($image['description'])): ?>
                        <p>📝 <?php echo htmlspecialchars($image['description']); ?></p>
                    <?php endif; ?>
                    <button class="btn-delete" onclick="deleteImage(<?php echo $image['id']; ?>, '<?php echo $image['medical_code']; ?>')">
                        🗑️ Xóa ảnh
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php else: ?>
        <div class="empty">
            <div style="font-size:64px; margin-bottom:20px;">📭</div>
            <h3>
                <?php if ($filterByDate): ?>
                    Không có ảnh nào được upload ngày <?php echo date('d/m/Y', strtotime($selectedDate)); ?>
                <?php else: ?>
                    Chưa có bệnh nhân nào có ảnh
                <?php endif; ?>
            </h3>
            <p>Hãy upload ảnh cho bệnh nhân</p>
            <a href="/image-app/" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#2196F3; color:white; text-decoration:none; border-radius:8px;">📸 Upload ảnh ngay</a>
        </div>
        <?php endif; ?>
    </div>
    
    <div id="imageModal" class="modal" onclick="closeModal()">
        <span class="close">&times;</span>
        <div class="modal-content"><img id="modalImage" src=""></div>
    </div>
    
    <script>
        function showModal(src) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = 'block';
            modalImg.src = src;
        }
        
        function closeModal() { 
            document.getElementById('imageModal').style.display = 'none'; 
        }
        
        async function deleteImage(id, medicalCode) {
            if (!confirm(`Xóa ảnh của bệnh nhân ${medicalCode}?`)) return;
            try {
                const response = await fetch(`api/delete_image.php?id=${id}`, { method: 'DELETE' });
                const result = await response.json();
                if (result.success) {
                    alert('✅ Xóa thành công!');
                    location.reload();
                } else {
                    alert('❌ ' + result.error);
                }
            } catch (error) {
                alert('❌ Lỗi: ' + error.message);
            }
        }
        
        // Đóng modal khi nhấn ESC
        document.addEventListener('keydown', function(e) { 
            if (e.key === 'Escape') closeModal(); 
        });
    </script>
</body>
</html>