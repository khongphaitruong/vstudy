<?php
include_once 'models/KiHocModel.php';

class KiHocController {
    private $model;

    public function __construct() {
        $this->model = new KiHocModel();
    }

    // (R) Hiển thị danh sách
    public function index() {
        $kyHocs = $this->model->getAll();
        // Gọi view để hiển thị
        include 'views/layouts/header.php';
        include 'views/kihoc/index.php';
        include 'views/layouts/footer.php';
    }

    // (C) Hiển thị form tạo mới
    public function create() {
        include 'views/layouts/header.php';
        include 'views/kihoc/create.php';
        include 'views/layouts/footer.php';
    }

    // (C) Xử lý lưu dữ liệu
    public function store() {
        if (isset($_POST['ten_kihoc'])) {
            $data = [
                'ten_kihoc' => $_POST['ten_kihoc'],
                'ngay_bat_dau' => $_POST['ngay_bat_dau'],
                'ngay_ket_thuc' => $_POST['ngay_ket_thuc']
            ];
            $this->model->create($data);
        }
        // Chuyển hướng về trang danh sách
        header('Location: /kihoc');
    }

    // (U) Hiển thị form chỉnh sửa
    public function edit($id) {
        $kyHoc = $this->model->getById($id);
        include 'views/layouts/header.php';
        include 'views/kihoc/edit.php';
        include 'views/layouts/footer.php';
    }

    // (U) Xử lý cập nhật
    public function update() {
        if (isset($_POST['id_dm_kihoc'])) {
            $data = [
                'id_dm_kihoc' => $_POST['id_dm_kihoc'],
                'ten_kihoc' => $_POST['ten_kihoc'],
                'ngay_bat_dau' => $_POST['ngay_bat_dau'],
                'ngay_ket_thuc' => $_POST['ngay_ket_thuc']
            ];
            $this->model->update($data);
        }
        header('Location: /kihoc');
    }

    // (D) Xử lý xóa
    public function delete($id) {
        $this->model->delete($id);
        header('Location: /kihoc');
    }
}
?>