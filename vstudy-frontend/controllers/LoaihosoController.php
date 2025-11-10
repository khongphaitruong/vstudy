<?php
include_once 'models/LoaihosoModel.php';

class LoaihosoController {
    private $model;

    public function __construct() {
        $this->model = new LoaihosoModel();
    }

    // GET /loaihoso
    public function index() {
        $loaiHoSos = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/loaihoso/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /loaihoso/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/loaihoso/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /loaihoso/store
    public function store() {
        if (isset($_POST['ten_loai_hoso'])) {
            $data = [
                'ten_loai_hoso' => $_POST['ten_loai_hoso'],
                'mo_ta' => $_POST['mo_ta']
            ];
            $this->model->create($data);
        }
        header('Location: /loaihoso');
        exit;
    }

    // GET /loaihoso/edit/{id}
    public function edit($id) {
        $loaiHoSo = $this->model->getById($id);
        if(!$loaiHoSo) {
            echo "Không tìm thấy loại hồ sơ!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/loaihoso/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /loaihoso/update
    public function update() {
        if (isset($_POST['id_dm_hoso'])) {
            $data = [
                'id_dm_hoso' => $_POST['id_dm_hoso'],
                'ten_loai_hoso' => $_POST['ten_loai_hoso'],
                'mo_ta' => $_POST['mo_ta']
            ];
            $this->model->update($data);
        }
        header('Location: /loaihoso');
        exit;
    }

    // GET /loaihoso/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /loaihoso');
        exit;
    }
}
?>