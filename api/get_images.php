<?php
// api/get_images.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

try {
    $sql = "SELECT * FROM images ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Thêm URL đầy đủ
    foreach ($images as &$image) {
        $image['url'] = 'http://localhost/image-app/' . $image['file_path'];
        $image['created_at_formatted'] = date('d/m/Y H:i:s', strtotime($image['created_at']));
    }
    
    echo json_encode([
        'success' => true,
        'data' => $images,
        'total' => count($images)
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>