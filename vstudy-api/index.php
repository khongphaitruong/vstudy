<?php
// Bật hiển thị lỗi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Cấu hình Headers (quan trọng cho CORS để frontend gọi được)
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Xử lý pre-flight request (cho PUT, DELETE)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once 'config/database.php';

// Phân tích URL: /kihoc/1
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$segments = explode('/', trim($request_uri, '/'));

$resource = $segments[0] ?? null; // 'kihoc'
$id = $segments[1] ?? null;       // '1'
$method = $_SERVER['REQUEST_METHOD'];

// Tải file Controller dựa trên tên resource
$controllerFile = 'controllers/' . ucfirst($resource) . 'Controller.php';

if (!$resource || !file_exists($controllerFile)) {
    http_response_code(404);
    echo json_encode(['message' => 'Endpoint không tồn tại.']);
    exit;
}

include_once $controllerFile;

// Khởi tạo Controller
$controllerName = ucfirst($resource) . 'Controller';
$database = new Database();
$db = $database->getConnection();
$controller = new $controllerName($db);

// Gọi phương thức dựa trên HTTP Method
switch ($method) {
    case 'GET':
        if ($id) {
            $controller->readOne($id);
        } else {
            $controller->readAll();
        }
        break;
    case 'POST':
        $controller->create();
        break;
    case 'PUT':
        $controller->update();
        break;
    case 'DELETE':
        $controller->delete();
        break;
    default:
        http_response_code(405);
        echo json_encode(['message' => 'Phương thức không được hỗ trợ.']);
        break;
}
?>