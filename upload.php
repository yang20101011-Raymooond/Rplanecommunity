<?php
header('Content-Type: application/json; charset=utf-8');

$dbHost = 'localhost';
$dbUser = 'www_rplanecommun';
$dbPass = 'PGSJjtyt6fyB8FSF';
$dbName = 'www_rplanecommn';
$uploadDir = __DIR__ . '/uploads';

$maxFiles = 10;
$masSize = 5 * 1024 *1024;
$allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP, IMAGETYPE_SVG];

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success'=>false, 'error'=>'Only POST allowed']);
    exit;
}

$content = isset($_POST['content']) ? trim($_POST['content']) : '';
if ($content === '' && empty($_FILES['photos'])) {
    echo json_encode(['success'=>false, 'error'=>'Content or image required']);
    exit;
}

if (!file_exists($uploadDir)){
    mkdir($uploadDir, 0755, true);
}

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error){
    echo json_encode(['success'=>false, 'error'=>'database error']);
    exit;
}

$conn->set_charset('utf8mb4');
$conn->begin_transaction();

try{
    $stmt = $conn->prepare("INSERT INTO posts (content, created_at) VALUES (?, NOW())");
    $stmt->bind_param('s', $content);
    $stmt->execute();
    $postId = $stmt->insert_id;
    $stmt->close();
    
    $saveImage = [];
    if (!empty($_FILES['photos'])){
        $files = [];
        foreach ($_FILES['photos']['name'] as $i => $n){
            $files[] = [
                'name' => $_FILES['photos']['name'][$i],
                'tmp' => $_FILES['photos']['tmp_name'][$i],
                'size' => $_FILES['photos']['size'][$i],
                'err' => $_FILES['photos']['error'][$i],
            ];
        }
        if (count($files) > $maxFiles){
            throw new Exception("Upload maximum {$maxFiles} photos");
        }
        $imgStmt = $conn->prepare("INSERT INTO post_images (post_id, image_path, sort_order) VALUES (?, ?, ?)");
        $order = 0;
        foreach ($files as $f){
            if ($f['err'] !== UPLOAD_ERR_OK) continue;
            if ($f['size'] > $maxSize) continue;
        
            $detected = @exif_imagetype($f['tmp']);
            if (!in_array($detected, $allowedTypes)) continue;
            $ext = image_type_to_extension($detected, false);
            $newName = bin2hex(random_bytes(8)) . '.' . $ext;
            $savePath = $uploadDir . '/' . $newName;
            if (!move_uploaded_file($f['tmp'], $savePath)){
                continue;
            }
            $relative = 'uploads/' . $newName;
            $imgStmt->bind_param('isi', $postId, $relative, $order);
            $imgStmt->execute();

            $savedImage[] = $relative;
            $order++;
        }
        $imgStmt->close();
    }

    $conn->commit();
    echo json_encode([
        'success'=>true,
        'post_id'=>$postId,
        'images'=>$savedImage
    ]);    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}

$conn->close();
?>
