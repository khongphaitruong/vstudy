<?php
class MonhocController {
    private $conn;
    private $table_name = "danh_muc_mon_hoc";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/monhoc
     * Chức năng: Lấy TẤT CẢ môn học, mới nhất lên đầu
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_dm_monhoc DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/monhoc/{id}
     * Chức năng: Lấy MỘT môn học theo ID
     */
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_monhoc = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy môn học.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/monhoc
     * Chức năng: TẠO MỚI một môn học
     * Body (JSON): { "ten_monhoc": "Tên", "so_tiet": 30 }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_monhoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_monhoc.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_monhoc = :ten_monhoc, so_tiet = :so_tiet";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $ten_monhoc = htmlspecialchars(strip_tags($data->ten_monhoc));
        $so_tiet = !empty($data->so_tiet) ? htmlspecialchars(strip_tags($data->so_tiet)) : 0;

        $stmt->bindParam(':ten_monhoc', $ten_monhoc);
        $stmt->bindParam(':so_tiet', $so_tiet);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo môn học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo môn học.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/monhoc
     * Chức năng: CẬP NHẬT một môn học
     * Body (JSON): { "id_dm_monhoc": 1, "ten_monhoc": "Tên mới", "so_tiet": 32 }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_monhoc) || empty($data->ten_monhoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_monhoc và ten_monhoc.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_monhoc = :ten_monhoc, so_tiet = :so_tiet WHERE id_dm_monhoc = :id_dm_monhoc";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_monhoc = htmlspecialchars(strip_tags($data->id_dm_monhoc));
        $ten_monhoc = htmlspecialchars(strip_tags($data->ten_monhoc));
        $so_tiet = !empty($data->so_tiet) ? htmlspecialchars(strip_tags($data->so_tiet)) : 0;

        $stmt->bindParam(':id_dm_monhoc', $id_dm_monhoc);
        $stmt->bindParam(':ten_monhoc', $ten_monhoc);
        $stmt->bindParam(':so_tiet', $so_tiet);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật môn học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy môn học để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật môn học.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/monhoc
     * Chức năng: XÓA một môn học
     * Body (JSON): { "id_dm_monhoc": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_monhoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_monhoc.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_monhoc = :id_dm_monhoc";
        $stmt = $this->conn->prepare($query);
        $id_dm_monhoc = htmlspecialchars(strip_tags($data->id_dm_monhoc));
        $stmt->bindParam(':id_dm_monhoc', $id_dm_monhoc);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa môn học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy môn học để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa môn học.']);
        }
    }
}
?>