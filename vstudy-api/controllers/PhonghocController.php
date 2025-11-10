<?php
class PhonghocController {
    private $conn;
    private $table_name = "danh_muc_phong_hoc";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/phonghoc
     * Chức năng: Lấy TẤT CẢ phòng học, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_phonghoc DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/phonghoc/{id}
     * Chức năng: Lấy MỘT phòng học theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_phonghoc = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy phòng học.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/phonghoc
     * Chức năng: TẠO MỚI một phòng học
     * Body (JSON): { "ten_phonghoc": "Tên", "ghi_chu": "..." }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_phonghoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_phonghoc.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_phonghoc = :ten_phonghoc, ghi_chu = :ghi_chu";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_phonghoc = htmlspecialchars(strip_tags($data->ten_phonghoc));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':ten_phonghoc', $ten_phonghoc);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo phòng học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo phòng học.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/phonghoc
     * Chức năng: CẬP NHẬT một phòng học
     * Body (JSON): { "id_dm_phonghoc": 1, "ten_phonghoc": "Tên mới", "ghi_chu": "..." }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phonghoc) || empty($data->ten_phonghoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_phonghoc và ten_phonghoc.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_phonghoc = :ten_phonghoc, ghi_chu = :ghi_chu WHERE id_dm_phonghoc = :id_dm_phonghoc";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_phonghoc = htmlspecialchars(strip_tags($data->id_dm_phonghoc));
        $ten_phonghoc = htmlspecialchars(strip_tags($data->ten_phonghoc));
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        $stmt->bindParam(':id_dm_phonghoc', $id_dm_phonghoc);
        $stmt->bindParam(':ten_phonghoc', $ten_phonghoc);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật phòng học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phòng học để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật phòng học.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/phonghoc
     * Chức năng: XÓA một phòng học
     * Body (JSON): { "id_dm_phonghoc": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_phonghoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_phonghoc.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_phonghoc = :id_dm_phonghoc";
        $stmt = $this->conn->prepare($query);
        $id_dm_phonghoc = htmlspecialchars(strip_tags($data->id_dm_phonghoc));
        $stmt->bindParam(':id_dm_phonghoc', $id_dm_phonghoc);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa phòng học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy phòng học để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa phòng học.']);
        }
    }
}
?>