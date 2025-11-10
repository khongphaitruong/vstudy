<?php
include_once 'models/PhidaotaoModel.php';

class PhidaotaoController {
    private $model;

    public function __construct() {
        $this->model = new PhidaotaoModel();
    }

    // GET /phidaotao
    public function index() {
        $phiDaoTaos = $this->model->getAll(); // Lấy dữ liệu
        
        include 'views/layouts/header.php';
        include 'views/phidaotao/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /phidaotao/create
    public function create() {
        include 'views/layouts/header.php';
        include 'views/phidaotao/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /phidaotao/store
    public function store() {
        if (isset($_POST['ten_phi_daotao'])) {
            $data = [
                'ten_phi_daotao' => $_POST['ten_phi_daotao'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->create($data);
        }
        header('Location: /phidaotao');
        exit;
    }

    // GET /phidaotao/edit/{id}
    public function edit($id) {
        $phiDaoTao = $this->model->getById($id);
        if(!$phiDaoTao) {
            echo "Không tìm thấy phí đào tạo!";
            exit;
        }
        include 'views/layouts/header.php';
        include 'views/phidaotao/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /phidaotao/update
    public function update() {
        if (isset($_POST['id_dm_phidaotao'])) {
            $data = [
                'id_dm_phidaotao' => $_POST['id_dm_phidaotao'],
                'ten_phi_daotao' => $_POST['ten_phi_daotao'],
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->update($data);
        }
        header('Location: /phidaotao');
        exit;
    }

    // GET /phidaotao/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /phidaotao');
        exit;
    }
}
?>