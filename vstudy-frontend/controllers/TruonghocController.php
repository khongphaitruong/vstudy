<?php
include_once 'models/TruonghocModel.php';

class TruonghocController {
    private $model;

    public function __construct() {
        $this->model = new TruonghocModel();
    }

    // GET /truonghoc
    public function index() {
        $truongHocs = $this->model->getAll(); // Lấy dữ liệu
        
        // Gọi Views để hiển thị
        include 'views/layouts/header.php';
        include 'views/truonghoc/index.php';
        include 'views/layouts/footer.php';
    }

    // GET /truonghoc/create
    public function create() {
        // Chỉ cần hiển thị form
        include 'views/layouts/header.php';
        include 'views/truonghoc/create.php';
        include 'views/layouts/footer.php';
    }

    // POST /truonghoc/store
    public function store() {
        if (isset($_POST['ten_truong'])) {
            $data = [
                'ten_truong' => $_POST['ten_truong'],
                'ten_tieng_han' => $_POST['ten_tieng_han'],
                'id_thanh_pho_han' => $_POST['id_thanh_pho_han'] ? $_POST['id_thanh_pho_han'] : null,
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->create($data);
        }
        // Sau khi lưu, chuyển hướng về trang danh sách
        header('Location: /truonghoc');
        exit;
    }

    // GET /truonghoc/edit/{id}
    public function edit($id) {
        $truongHoc = $this->model->getById($id); // Lấy dữ liệu của 1 trường
        if(!$truongHoc) {
            echo "Không tìm thấy trường học!";
            exit;
        }
        // Hiển thị form edit với dữ liệu đã lấy
        include 'views/layouts/header.php';
        include 'views/truonghoc/edit.php';
        include 'views/layouts/footer.php';
    }

    // POST /truonghoc/update
    public function update() {
        if (isset($_POST['id_dm_truong'])) {
            $data = [
                'id_dm_truong' => $_POST['id_dm_truong'],
                'ten_truong' => $_POST['ten_truong'],
                'ten_tieng_han' => $_POST['ten_tieng_han'],
                'id_thanh_pho_han' => $_POST['id_thanh_pho_han'] ? $_POST['id_thanh_pho_han'] : null,
                'ghi_chu' => $_POST['ghi_chu']
            ];
            $this->model->update($data);
        }
        header('Location: /truonghoc');
        exit;
    }

    // GET /truonghoc/delete/{id}
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /truonghoc');
        exit;
    }
}
?>