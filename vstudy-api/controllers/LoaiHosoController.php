<?php
class LoaihosoController {
    private $conn;
    private $table_name = "danh_muc_ho_so";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/loaihoso
     * Chức năng: Lấy TẤT CẢ loại hồ sơ, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_hoso DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/loaihoso/{id}
     * Chức năng: Lấy MỘT loại hồ sơ theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_hoso = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy loại hồ sơ.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/loaihoso
     * Chức năng: TẠO MỚI một loại hồ sơ
     * Body (JSON): { "ten_loai_hoso": "Tên", "mo_ta": "..." }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_loai_hoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_loai_hoso.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_loai_hoso = :ten_loai_hoso, mo_ta = :mo_ta";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_loai_hoso = htmlspecialchars(strip_tags($data->ten_loai_hoso));
        $mo_ta = !empty($data->mo_ta) ? htmlspecialchars(strip_tags($data->mo_ta)) : null;

        $stmt->bindParam(':ten_loai_hoso', $ten_loai_hoso);
        $stmt->bindParam(':mo_ta', $mo_ta);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo loại hồ sơ thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo loại hồ sơ.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/loaihoso
     * Chức năng: CẬP NHẬT một loại hồ sơ
     * Body (JSON): { "id_dm_hoso": 1, "ten_loai_hoso": "Tên mới", "mo_ta": "..." }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_hoso) || empty($data->ten_loai_hoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_hoso và ten_loai_hoso.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_loai_hoso = :ten_loai_hoso, mo_ta = :mo_ta WHERE id_dm_hoso = :id_dm_hoso";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_hoso = htmlspecialchars(strip_tags($data->id_dm_hoso));
        $ten_loai_hoso = htmlspecialchars(strip_tags($data->ten_loai_hoso));
        $mo_ta = !empty($data->mo_ta) ? htmlspecialchars(strip_tags($data->mo_ta)) : null;

        $stmt->bindParam(':id_dm_hoso', $id_dm_hoso);
        $stmt->bindParam(':ten_loai_hoso', $ten_loai_hoso);
        $stmt->bindParam(':mo_ta', $mo_ta);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật loại hồ sơ thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy loại hồ sơ để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật loại hồ sơ.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/loaihoso
     * Chức năng: XÓA một loại hồ sơ
     * Body (JSON): { "id_dm_hoso": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_hoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_hoso.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_hoso = :id_dm_hoso";
        $stmt = $this->conn->prepare($query);
        $id_dm_hoso = htmlspecialchars(strip_tags($data->id_dm_hoso));
        $stmt->bindParam(':id_dm_hoso', $id_dm_hoso);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa loại hồ sơ thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy loại hồ sơ để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa loại hồ sơ.']);
        }
    }
}
?>