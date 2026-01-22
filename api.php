<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Password, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Parollar
define('TEACHER_PASSWORD', 'Oqtuvchi234');
define('STUDENT_PASSWORD', 'Oquvchi123');

// Papkalar
$uploadsDir = __DIR__ . '/../uploads';
$dataDir = __DIR__ . '/data';

// Data papkasini yaratish
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Database fayllar
$aboutFile = $dataDir . '/about.json';
$newsFile = $dataDir . '/news.json';
$scheduleFile = $dataDir . '/schedule.json';
$studentsFile = $dataDir . '/students.json';
$olympiadsFile = $dataDir . '/olympiads.json';

// Parolni tekshirish
function checkPassword($password) {
    return $password === TEACHER_PASSWORD || $password === STUDENT_PASSWORD;
}

function isTeacher($password) {
    return $password === TEACHER_PASSWORD;
}

// JSON fayl ochish
function loadJSON($file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }
    return [];
}

// JSON fayl saqlash
function saveJSON($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

// Request action olish
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$password = $_GET['password'] ?? $_POST['password'] ?? ($_SERVER['HTTP_X_PASSWORD'] ?? '');

// ============ ABOUT IMAGES ============

if ($action === 'about_images') {
    $data = loadJSON($aboutFile);
    echo json_encode($data);
    exit;
}

if ($action === 'about_image_upload') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    if (!isset($_FILES['file'])) {
        echo json_encode(['success' => false, 'error' => 'Fayl tanlang']);
        exit;
    }
    
    $file = $_FILES['file'];
    $comment = $_POST['comment'] ?? '';
    
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
    
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
    $filepath = $uploadsDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $data = loadJSON($aboutFile);
        $data[] = [
            'id' => time(),
            'image_url' => './uploads/' . $filename,
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (saveJSON($aboutFile, $data)) {
            echo json_encode(['success' => true, 'message' => 'Rasm qo\'shildi']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Saqlash xatosi']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Upload xatosi']);
    }
    exit;
}

if ($action === 'about_image_delete') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $id = $_GET['id'] ?? 0;
    $data = loadJSON($aboutFile);
    
    foreach ($data as $key => $item) {
        if ($item['id'] == $id) {
            $filePath = __DIR__ . '/../' . $item['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            unset($data[$key]);
            break;
        }
    }
    
    $data = array_values($data);
    if (saveJSON($aboutFile, $data)) {
        echo json_encode(['success' => true, 'message' => "O'chirildi"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'O\'chirish xatosi']);
    }
    exit;
}

if ($action === 'about_image_edit') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? 0;
    $comment = $input['comment'] ?? '';
    
    $data = loadJSON($aboutFile);
    
    foreach ($data as &$item) {
        if ($item['id'] == $id) {
            $item['comment'] = $comment;
            break;
        }
    }
    
    if (saveJSON($aboutFile, $data)) {
        echo json_encode(['success' => true, 'message' => 'Tahrirlandi']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Tahrir xatosi']);
    }
    exit;
}

// ============ NEWS IMAGES ============

if ($action === 'news_images') {
    $data = loadJSON($newsFile);
    echo json_encode($data);
    exit;
}

if ($action === 'news_image_upload') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    if (!isset($_FILES['file'])) {
        echo json_encode(['success' => false, 'error' => 'Fayl tanlang']);
        exit;
    }
    
    $file = $_FILES['file'];
    $comment = $_POST['comment'] ?? '';
    
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
    
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
    $filepath = $uploadsDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $data = loadJSON($newsFile);
        $data[] = [
            'id' => time(),
            'image_url' => './uploads/' . $filename,
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (saveJSON($newsFile, $data)) {
            echo json_encode(['success' => true, 'message' => 'Rasm qo\'shildi']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Saqlash xatosi']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Upload xatosi']);
    }
    exit;
}

if ($action === 'news_image_delete') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $id = $_GET['id'] ?? 0;
    $data = loadJSON($newsFile);
    
    foreach ($data as $key => $item) {
        if ($item['id'] == $id) {
            $filePath = __DIR__ . '/../' . $item['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            unset($data[$key]);
            break;
        }
    }
    
    $data = array_values($data);
    if (saveJSON($newsFile, $data)) {
        echo json_encode(['success' => true, 'message' => "O'chirildi"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'O\'chirish xatosi']);
    }
    exit;
}

// ============ SCHEDULE IMAGES ============

if ($action === 'schedule_images') {
    $data = loadJSON($scheduleFile);
    echo json_encode($data);
    exit;
}

if ($action === 'schedule_image_upload') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    if (!isset($_FILES['file'])) {
        echo json_encode(['success' => false, 'error' => 'Fayl tanlang']);
        exit;
    }
    
    $file = $_FILES['file'];
    $comment = $_POST['comment'] ?? '';
    $class_name = $_POST['class_name'] ?? '';
    
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
    
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
    $filepath = $uploadsDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $data = loadJSON($scheduleFile);
        $data[] = [
            'id' => time(),
            'class_name' => $class_name,
            'image_url' => './uploads/' . $filename,
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (saveJSON($scheduleFile, $data)) {
            echo json_encode(['success' => true, 'message' => 'Rasm qo\'shildi']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Saqlash xatosi']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Upload xatosi']);
    }
    exit;
}

if ($action === 'schedule_image_delete') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $id = $_GET['id'] ?? 0;
    $data = loadJSON($scheduleFile);
    
    foreach ($data as $key => $item) {
        if ($item['id'] == $id) {
            $filePath = __DIR__ . '/../' . $item['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            unset($data[$key]);
            break;
        }
    }
    
    $data = array_values($data);
    if (saveJSON($scheduleFile, $data)) {
        echo json_encode(['success' => true, 'message' => "O'chirildi"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'O\'chirish xatosi']);
    }
    exit;
}

// ============ STUDENTS ============

if ($action === 'get_students') {
    $data = loadJSON($studentsFile);
    echo json_encode($data);
    exit;
}

if ($action === 'add_student') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $class_name = $input['class_name'] ?? '';
    $student_name = $input['student_name'] ?? '';
    
    if (!$class_name || !$student_name) {
        echo json_encode(['success' => false, 'error' => 'Ma\'lumotlar to\'liq emas']);
        exit;
    }
    
    $data = loadJSON($studentsFile);
    $data[] = [
        'id' => time(),
        'class_name' => $class_name,
        'student_name' => $student_name,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if (saveJSON($studentsFile, $data)) {
        echo json_encode(['success' => true, 'message' => "O'quvchi qo'shildi"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Saqlash xatosi']);
    }
    exit;
}

if ($action === 'delete_student') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $id = $_GET['id'] ?? 0;
    $data = loadJSON($studentsFile);
    
    foreach ($data as $key => $item) {
        if ($item['id'] == $id) {
            unset($data[$key]);
            break;
        }
    }
    
    $data = array_values($data);
    if (saveJSON($studentsFile, $data)) {
        echo json_encode(['success' => true, 'message' => "O'chirildi"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'O\'chirish xatosi']);
    }
    exit;
}

if ($action === 'edit_student') {
    if (!isTeacher($password)) {
        echo json_encode(['success' => false, 'error' => "Ruxsat yo'q"]);
        exit;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? 0;
    $student_name = $input['student_name'] ?? '';
    
    $data = loadJSON($studentsFile);
    
    foreach ($data as &$item) {
        if ($item['id'] == $id) {
            $item['student_name'] = $student_name;
            break;
        }
    }
    
    if (saveJSON($studentsFile, $data)) {
        echo json_encode(['success' => true, 'message' => 'Tahrirlandi']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Tahrir xatosi']);
    }
    exit;
}

// ============ OLYMPIADS ============

if ($action === 'get_olympiads') {
    $data = loadJSON($olympiadsFile);
    echo json_encode($data);
    exit;
}

if ($action === 'add_olympiad') {
    $input = json_decode(file_get_contents('php://input'), true);
    $olympiad_type = $input['olympiad_type'] ?? '';
    $fish = $input['fish'] ?? '';
    $class_name = $input['class_name'] ?? '';
    $subject = $input['subject'] ?? '';
    
    if (!$fish || !$class_name || !$subject) {
        echo json_encode(['success' => false, 'error' => 'Ma\'lumotlar to\'liq emas']);
        exit;
    }
    
    $data = loadJSON($olympiadsFile);
    $data[] = [
        'id' => time(),
        'olympiad_type' => $olympiad_type,
        'fish' => $fish,
        'class_name' => $class_name,
        'subject' => $subject,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if (saveJSON($olympiadsFile, $data)) {
        echo json_encode(['success' => true, 'message' => 'Ro\'yxatdan o\'tdingiz']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Saqlash xatosi']);
    }
    exit;
}

// Noto'g'ri action
echo json_encode(['success' => false, 'error' => 'Noto\'g\'ri so\'rov']);
exit;
?>
