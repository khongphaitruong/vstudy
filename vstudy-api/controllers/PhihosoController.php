<?php
class PhihosoController {
    private $conn;
    private $table_name = "danh_muc_phi_lam_ho_so";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/phihoso
     * Chức năng: Lấy TẤT CẢ phí hồ sơ, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_phihoso DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/phihoso/{id}
     * Chức năng: Lấy MỘT phí hồ sơ theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_phihoso = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy phí hồ sơ.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/phihoso
     * Chức năng: TẠO MỚI một phí hồ sơ
     * Body (JSON): { "ten_phi_hoso": "Tên", "ghi_chu": "..." }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_phi_hoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_phi_hoso.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_phi_hoso = :ten_phi_hoso, ghi_chu = :ghi_chu";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_phi_hoso = htmlspecialchars(strip_tags($data->ten_phi_hoso));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':ten_phi_hoso', $ten_phi_hoso);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo phí hồ sơ thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo phí hồ sơ.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/phihoso
     * Chức năng: CẬP NHẬT một phí hồ sơ
     * Body (JSON): { "id_dm_phihoso": 1, "ten_phi_hoso": "Tên mới", "ghi_chu": "..." }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phihoso) || empty($data->ten_phi_hoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_phihoso và ten_phi_hoso.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_phi_hoso = :ten_phi_hoso, ghi_chu = :ghi_chu WHERE id_dm_phihoso = :id_dm_phihoso";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_phihoso = htmlspecialchars(strip_tags($data->id_dm_phihoso));
        $ten_phi_hoso = htmlspecialchars(strip_tags($data->ten_phi_hoso));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':id_dm_phihoso', $id_dm_phihoso);
        $stmt->bindParam(':ten_phi_hoso', $ten_phi_hoso);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật phí hồ sơ thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phí hồ sơ để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật phí hồ sơ.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/phihoso
     * Chức năng: XÓA một phí hồ sơ
     * Body (JSON): { "id_dm_phihoso": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phihoso)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_phihoso.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_phihoso = :id_dm_phihoso";
        $stmt = $this->conn->prepare($query);
        $id_dm_phihoso = htmlspecialchars(strip_tags($data->id_dm_phihoso));
        $stmt->bindParam(':id_dm_phihoso', $id_dm_phihoso);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa phí hồ sơ thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phí hồ sơ để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa phí hồ sơ.']);
        }
    }
}
?>