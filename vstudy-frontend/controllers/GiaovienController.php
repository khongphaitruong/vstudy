<?php
include_once 'models/GiaovienModel.php';

class GiaovienController {
    private $model;
    
    // Dùng cho dropdown
    public $loai_giao_vien_list = [
        1 => 'Giáo viên chính thức',
        2 => 'Giáo viên thỉnh giảng',
        3 => 'Trợ giảng',
        4 => 'Giáo viên bán thời gian',
        5 => 'Giảng viên khách mời',
        6 => 'Giáo viên thực tập'
    ];

    public function __construct() {
        $this->model = new GiaovienModel();
    }

    // GET /giaovien
    public function index() {
        $giaoViens = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/giaovien/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /giaovien/create
    public function create() {
        // Truyền danh sách loại GV cho view
        $loai_giao_vien_list = $this->loai_giao_vien_list; 
        
        include 'views/layouts/header.php';
        include 'views/giaovien/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /giaovien/store
    public function store() {
        if (isset($_POST['ten_giaovien'])) {
            $data = [
                'ten_giaovien' => $_POST['ten_giaovien'],
                'id_dm_giaovien' => $_POST['id_dm_giaovien']
            ];
            $this->model->create($data);
        }
        header('Location: /giaovien');
        exit;
    }

    // GET /giaovien/edit/{id}
    public function edit($id) {
        $giaoVien = $this->model->getById($id);
        if(!$giaoVien) {
            echo "Không tìm thấy giáo viên!";
            exit;
        }
        // Truyền cả dữ liệu GV và danh sách loại GV cho view
        $loai_giao_vien_list = $this->loai_giao_vien_list;
        
        include 'views/layouts/header.php';
        include 'views/giaovien/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /giaovien/update
    public function update() {
        if (isset($_POST['id_giaovien'])) {
            $data = [
                'id_giaovien' => $_POST['id_giaovien'],
                'ten_giaovien' => $_POST['ten_giaovien'],
                'id_dm_giaovien' => $_POST['id_dm_giaovien']
            ];
            $this->model->update($data);
        }
        header('Location: /giaovien');
        exit;
    }

    // GET /giaovien/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /giaovien');
        exit;
    }
}
?>