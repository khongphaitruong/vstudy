<?php
include_once 'models/PhonghocModel.php';

class PhonghocController {
    private $model;

    public function __construct() {
        $this->model = new PhonghocModel();
    }

    // GET /phonghoc
    public function index() {
        $phongHocs = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/phonghoc/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /phonghoc/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/phonghoc/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /phonghoc/store
    public function store() {
        if (isset($_POST['ten_phonghoc'])) {
            $data = [
                'ten_phonghoc' => $_POST['ten_phonghoc'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->create($data);
        }
        header('Location: /phonghoc');
        exit;
    }

    // GET /phonghoc/edit/{id}
    public function edit($id) {
        $phongHoc = $this->model->getById($id);
        if(!$phongHoc) {
            echo "Không tìm thấy phòng học!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/phonghoc/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /phonghoc/update
    public function update() {
        if (isset($_POST['id_dm_phonghoc'])) {
            $data = [
                'id_dm_phonghoc' => $_POST['id_dm_phonghoc'],
                'ten_phonghoc' => $_POST['ten_phonghoc'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->update($data);
        }
        header('Location: /phonghoc');
        exit;
    }

    // GET /phonghoc/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /phonghoc');
        exit;
    }
}
?>