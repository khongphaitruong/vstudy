<?php
class KiHocController {
    private $conn;
    private $table_name = "danh_muc_ki_hoc";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET /kihoc
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY ngay_bat_dau DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($items);
    }

    // GET /kihoc/{id}
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_dm_kihoc = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy kỳ học.']);
        }
    }

    // POST /kihoc
    public function create() {
        $data = json_decode(file_get_contents("php://input"));
        if (empty($data->ten_kihoc) || empty($data->ngay_bat_dau) || empty($data->ngay_ket_thuc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ.']);
            return;
        }
        $query = "INSERT INTO " . $this->table_name . " (ten_kihoc, ngay_bat_dau, ngay_ket_thuc) VALUES (:ten_kihoc, :ngay_bat_dau, :ngay_ket_thuc)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ten_kihoc', $data->ten_kihoc);
        $stmt->bindParam(':ngay_bat_dau', $data->ngay_bat_dau);
        $stmt->bindParam(':ngay_ket_thuc', $data->ngay_ket_thuc);
        
        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo kỳ học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo kỳ học.']);
        }
    }

    // PUT /kihoc
    public function update() {
        $data = json_decode(file_get_contents("php://input"));
        if (empty($data->id_dm_kihoc) || empty($data->ten_kihoc) || empty($data->ngay_bat_dau) || empty($data->ngay_ket_thuc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ.']);
            return;
        }
        $query = "UPDATE " . $this->table_name . " SET ten_kihoc = :ten_kihoc, ngay_bat_dau = :ngay_bat_dau, ngay_ket_thuc = :ngay_ket_thuc WHERE id_dm_kihoc = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $data->id_dm_kihoc);
        $stmt->bindParam(':ten_kihoc', $data->ten_kihoc);
        $stmt->bindParam(':ngay_bat_dau', $data->ngay_bat_dau);
        $stmt->bindParam(':ngay_ket_thuc', $data->ngay_ket_thuc);

        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['message' => 'Cập nhật kỳ học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật kỳ học.']);
        }
    }

    // DELETE /kihoc
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));
        if (empty($data->id_dm_kihoc)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp ID.']);
            return;
        }
        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_kihoc = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $data->id_dm_kihoc);
        
        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['message' => 'Xóa kỳ học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa kỳ học.']);
        }
    }
}
?>