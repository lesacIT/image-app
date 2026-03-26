<?php
// api/delete_image.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, OPTIONS');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Lấy ID từ URL
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'Thiếu ID ảnh']);
        exit;
    }
    
    try {
        // Lấy thông tin ảnh trước khi xóa
        $sql = "SELECT file_path FROM images WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($image) {
            // Xóa file vật lý
            $filePath = '../' . $image['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // Xóa record trong database
            $sql = "DELETE FROM images WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            echo json_encode(['success' => true, 'message' => 'Xóa ảnh thành công']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Không tìm thấy ảnh']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Phương thức không được hỗ trợ']);
}
?>