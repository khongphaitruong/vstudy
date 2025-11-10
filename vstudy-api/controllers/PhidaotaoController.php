<?php
class PhidaotaoController {
    private $conn;
    private $table_name = "danh_muc_phi_dao_tao";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/phidaotao
     * Chức năng: Lấy TẤT CẢ phí đào tạo, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_phidaotao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/phidaotao/{id}
     * Chức năng: Lấy MỘT phí đào tạo theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_phidaotao = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy phí đào tạo.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/phidaotao
     * Chức năng: TẠO MỚI một phí đào tạo
     * Body (JSON): { "ten_phi_daotao": "Tên", "ghi_chu": "..." }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_phi_daotao)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_phi_daotao.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_phi_daotao = :ten_phi_daotao, ghi_chu = :ghi_chu";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_phi_daotao = htmlspecialchars(strip_tags($data->ten_phi_daotao));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':ten_phi_daotao', $ten_phi_daotao);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo phí đào tạo thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo phí đào tạo.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/phidaotao
     * Chức năng: CẬP NHẬT một phí đào tạo
     * Body (JSON): { "id_dm_phidaotao": 1, "ten_phi_daotao": "Tên mới", "ghi_chu": "..." }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phidaotao) || empty($data->ten_phi_daotao)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_phidaotao và ten_phi_daotao.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_phi_daotao = :ten_phi_daotao, ghi_chu = :ghi_chu WHERE id_dm_phidaotao = :id_dm_phidaotao";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_phidaotao = htmlspecialchars(strip_tags($data->id_dm_phidaotao));
        $ten_phi_daotao = htmlspecialchars(strip_tags($data->ten_phi_daotao));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':id_dm_phidaotao', $id_dm_phidaotao);
        $stmt->bindParam(':ten_phi_daotao', $ten_phi_daotao);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật phí đào tạo thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phí đào tạo để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật phí đào tạo.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/phidaotao
     * Chức năng: XÓA một phí đào tạo
     * Body (JSON): { "id_dm_phidaotao": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phidaotao)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_phidaotao.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_phidaotao = :id_dm_phidaotao";
        $stmt = $this->conn->prepare($query);
        $id_dm_phidaotao = htmlspecialchars(strip_tags($data->id_dm_phidaotao));
        $stmt->bindParam(':id_dm_phidaotao', $id_dm_phidaotao);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa phí đào tạo thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phí đào tạo để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa phí đào tạo.']);
        }
    }
}
?>