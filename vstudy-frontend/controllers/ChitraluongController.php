<?php
include_once 'models/ChitraluongModel.php';

class ChitraluongController {
    private $model;

    public function __construct() {
        $this->model = new ChitraluongModel();
    }

    // GET /chitraluong
    public function index() {
        $khoanLuongs = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/chitraluong/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /chitraluong/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/chitraluong/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /chitraluong/store
    public function store() {
        if (isset($_POST['ten_khoan_luong'])) {
            $data = [
                'ten_khoan_luong' => $_POST['ten_khoan_luong']
            ];
            $this->model->create($data);
        }
        header('Location: /chitraluong');
        exit;
    }

    // GET /chitraluong/edit/{id}
    public function edit($id) {
        $khoanLuong = $this->model->getById($id);
        if(!$khoanLuong) {
            echo "Không tìm thấy khoản lương!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/chitraluong/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /chitraluong/update
    public function update() {
        if (isset($_POST['id_dm_luong'])) {
            $data = [
                'id_dm_luong' => $_POST['id_dm_luong'],
                'ten_khoan_luong' => $_POST['ten_khoan_luong']
            ];
            $this->model->update($data);
        }
        header('Location: /chitraluong');
        exit;
    }

    // GET /chitraluong/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /chitraluong');
        exit;
    }
}
?>