<?php
include_once 'models/PhihosoModel.php';

class PhihosoController {
    private $model;

    public function __construct() {
        $this->model = new PhihosoModel();
    }

    // GET /phihoso
    public function index() {
        $phiHosos = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/phihoso/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /phihoso/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/phihoso/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /phihoso/store
    public function store() {
        if (isset($_POST['ten_phi_hoso'])) {
            $data = [
                'ten_phi_hoso' => $_POST['ten_phi_hoso'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->create($data);
        }
        header('Location: /phihoso');
        exit;
    }

    // GET /phihoso/edit/{id}
    public function edit($id) {
        $phiHoSo = $this->model->getById($id);
        if(!$phiHoSo) {
            echo "Không tìm thấy phí hồ sơ!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/phihoso/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /phihoso/update
    public function update() {
        if (isset($_POST['id_dm_phihoso'])) {
            $data = [
                'id_dm_phihoso' => $_POST['id_dm_phihoso'],
                'ten_phi_hoso' => $_POST['ten_phi_hoso'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->update($data);
        }
        header('Location: /phihoso');
        exit;
    }

    // GET /phihoso/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /phihoso');
        exit;
    }
}
?>