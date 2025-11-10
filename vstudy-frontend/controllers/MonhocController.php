<?php
include_once 'models/MonhocModel.php';

class MonhocController {
    private $model;

    public function __construct() {
        $this->model = new MonhocModel();
    }

    // GET /monhoc
    public function index() {
        $monHocs = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/monhoc/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /monhoc/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/monhoc/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /monhoc/store
    public function store() {
        if (isset($_POST['ten_monhoc'])) {
            $data = [
                'ten_monhoc' => $_POST['ten_monhoc'],
                'so_tiet' => $_POST['so_tiet']
            ];
            $this->model->create($data);
        }
        header('Location: /monhoc');
        exit;
    }

    // GET /monhoc/edit/{id}
    public function edit($id) {
        $monHoc = $this->model->getById($id);
        if(!$monHoc) {
            echo "Không tìm thấy môn học!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/monhoc/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /monhoc/update
    public function update() {
        if (isset($_POST['id_dm_monhoc'])) {
            $data = [
                'id_dm_monhoc' => $_POST['id_dm_monhoc'],
                'ten_monhoc' => $_POST['ten_monhoc'],
                'so_tiet' => $_POST['so_tiet']
            ];
            $this->model->update($data);
        }
        header('Location: /monhoc');
        exit;
    }

    // GET /monhoc/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /monhoc');
        exit;
    }
}
?>