<?php
class ChitraluongController {
    private $conn;
    private $table_name = "danh_muc_chi_tra_luong";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/chitraluong
     * Chức năng: Lấy TẤT CẢ khoản lương, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_luong DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/chitraluong/{id}
     * Chức năng: Lấy MỘT khoản lương theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_luong = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy khoản lương.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/chitraluong
     * Chức năng: TẠO MỚI một khoản lương
     * Body (JSON): { "ten_khoan_luong": "Tên" }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_khoan_luong)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_khoan_luong.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_khoan_luong = :ten_khoan_luong";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_khoan_luong = htmlspecialchars(strip_tags($data->ten_khoan_luong));

        $stmt->bindParam(':ten_khoan_luong', $ten_khoan_luong);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo khoản lương thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo khoản lương.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/chitraluong
     * Chức năng: CẬP NHẬT một khoản lương
     * Body (JSON): { "id_dm_luong": 1, "ten_khoan_luong": "Tên mới" }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_luong) || empty($data->ten_khoan_luong)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_luong và ten_khoan_luong.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_khoan_luong = :ten_khoan_luong WHERE id_dm_luong = :id_dm_luong";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_luong = htmlspecialchars(strip_tags($data->id_dm_luong));
        $ten_khoan_luong = htmlspecialchars(strip_tags($data->ten_khoan_luong));

        $stmt->bindParam(':id_dm_luong', $id_dm_luong);
        $stmt->bindParam(':ten_khoan_luong', $ten_khoan_luong);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật khoản lương thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy khoản lương để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật khoản lương.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/chitraluong
     * Chức năng: XÓA một khoản lương
     * Body (JSON): { "id_dm_luong": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_luong)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_luong.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_luong = :id_dm_luong";
        $stmt = $this->conn->prepare($query);
        $id_dm_luong = htmlspecialchars(strip_tags($data->id_dm_luong));
        $stmt->bindParam(':id_dm_luong', $id_dm_luong);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa khoản lương thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy khoản lương để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa khoản lương.']);
        }
    }
}
?>