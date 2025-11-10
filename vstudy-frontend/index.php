<?php
// Bật hiển thị lỗi (RẤT QUAN TRỌNG ĐỂ GỠ LỖI)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Phân tích URL
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$segments = explode('/', trim($request_uri, '/'));

$resource = $segments[0] ?? 'default'; // 'kihoc'
$action = $segments[1] ?? 'index';     // 'index', 'create', 'edit'
$id = $segments[2] ?? null;            // '8'

// Định tuyến
switch ($resource) {
    case 'kihoc':
        include_once 'controllers/KiHocController.php';
        $controller = new KiHocController();

        // Xử lý các hành động CRUD
        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'truonghoc':
        include_once 'controllers/TruonghocController.php';
        $controller = new TruonghocController();

        // Xử lý các hành động CRUD
        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index(); // Mặc định là trang danh sách
        }
        break;
    case 'loaihoso':
        include_once 'controllers/LoaihosoController.php';
        $controller = new LoaihosoController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'monhoc':
        include_once 'controllers/MonhocController.php';
        $controller = new MonhocController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'phonghoc':
        include_once 'controllers/PhonghocController.php';
        $controller = new PhonghocController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'giaovien':
        include_once 'controllers/GiaovienController.php';
        $controller = new GiaovienController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index(); // Không có $id
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'phihoso':
        include_once 'controllers/PhihosoController.php';
        $controller = new PhihosoController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'phidaotao':
        include_once 'controllers/PhidaotaoController.php';
        $controller = new PhidaotaoController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    case 'chitraluong':
        include_once 'controllers/ChitraluongController.php';
        $controller = new ChitraluongController();

        if ($action == 'index' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->index();
        } elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->create();
        } elseif ($action == 'store' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->store();
        } elseif ($action == 'edit' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->edit($id);
        } elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->update();
        } elseif ($action == 'delete' && $id && $_SERVER['REQUEST_METHOD'] == 'GET') {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
    default:
        // Trang chủ mặc định
        include_once 'views/layouts/header.php';
        echo "<h1>Trang chủ</h1>";
        echo "<p>Chào mừng đến với trang quản trị VStudy.</p>";
        
        include_once 'views/layouts/footer.php';
        break;
    
}
?>