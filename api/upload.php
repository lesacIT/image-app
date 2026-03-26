<?php
// api/upload.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientCode = isset($_POST['patient_code']) ? trim($_POST['patient_code']) : null;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // Kiểm tra mã bệnh nhân
    if (!$patientCode) {
        echo json_encode(['success' => false, 'error' => 'Vui lòng nhập mã bệnh nhân']);
        exit;
    }
    
    // Kiểm tra file upload
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'error' => 'Vui lòng chọn ảnh để upload']);
        exit;
    }
    
    $file = $_FILES['image'];
    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];
    
    // Kiểm tra kích thước (5MB)
    if ($fileSize > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'error' => 'File quá lớn (tối đa 5MB)']);
        exit;
    }
    
    // Kiểm tra định dạng
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($fileTmp);
    
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(['success' => false, 'error' => 'Chỉ chấp nhận file ảnh (JPEG, PNG, GIF)']);
        exit;
    }
    
    // Tạo tên file mới theo mã bệnh nhân (chỉ 1 file duy nhất)
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = $patientCode . '.' . $extension;
    $uploadPath = '../uploads/' . $newFileName;
    
    // Tạo thư mục uploads nếu chưa có
    if (!file_exists('../uploads')) {
        mkdir('../uploads', 0777, true);
    }
    
    try {
        // Kiểm tra bệnh nhân đã có ảnh chưa
        $stmt = $pdo->prepare("SELECT * FROM patient_images WHERE medical_code = ?");
        $stmt->execute([$patientCode]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $isUpdate = false;
        
        if ($existing) {
            // Nếu đã có ảnh -> ghi đè (xóa ảnh cũ)
            $isUpdate = true;
            $oldFilePath = '../' . $existing['file_path'];
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
            
            // Cập nhật database
            $sql = "UPDATE patient_images SET file_name = ?, file_path = ?, file_size = ?, file_type = ?, description = ? WHERE medical_code = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$newFileName, 'uploads/' . $newFileName, $fileSize, $fileType, $description, $patientCode]);
            
            // Lưu lịch sử
            $historySql = "INSERT INTO upload_history (medical_code, action, old_file_name, new_file_name) VALUES (?, 'update', ?, ?)";
            $historyStmt = $pdo->prepare($historySql);
            $historyStmt->execute([$patientCode, $existing['file_name'], $newFileName]);
            
        } else {
            // Nếu chưa có ảnh -> tạo mới
            $sql = "INSERT INTO patient_images (medical_code, file_name, file_path, file_size, file_type, description) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$patientCode, $newFileName, 'uploads/' . $newFileName, $fileSize, $fileType, $description]);
            
            // Lưu lịch sử
            $historySql = "INSERT INTO upload_history (medical_code, action, new_file_name) VALUES (?, 'create', ?)";
            $historyStmt = $pdo->prepare($historySql);
            $historyStmt->execute([$patientCode, $newFileName]);
        }
        
        // Upload file mới
        if (move_uploaded_file($fileTmp, $uploadPath)) {
            echo json_encode([
                'success' => true,
                'message' => $isUpdate ? '✅ Cập nhật ảnh thành công (ghi đè ảnh cũ)!' : '✅ Upload ảnh thành công!',
                'action' => $isUpdate ? 'update' : 'create',
                'data' => [
                    'medical_code' => $patientCode,
                    'file_name' => $newFileName,
                    'url' => 'http://' . $_SERVER['HTTP_HOST'] . '/image_app2/uploads/' . $newFileName,
                    'description' => $description,
                    'uploaded_at' => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            throw new Exception('Không thể lưu file');
        }
        
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Phương thức không được hỗ trợ']);
}
?>