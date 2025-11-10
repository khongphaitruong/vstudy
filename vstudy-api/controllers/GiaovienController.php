<?php
class GiaovienController {
    private $conn;
    private $table_name = "giao_vien";
    private $table_loai_gv = "danh_muc_loai_giao_vien";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/giaovien
     * Chức năng: Lấy TẤT CẢ giáo viên (không phân trang)
     */
    public function readAll() {
        // Dùng JOIN để lấy tên loại giáo viên
        $query = "SELECT 
                    g.id_giaovien, 
                    g.ten_giaovien, 
                    g.id_dm_giaovien,
                    dml.ten_loaigv 
                  FROM " . $this->table_name . " g
                  LEFT JOIN " . $this->table_loai_gv . " dml ON g.id_dm_giaovien = dml.id_dm_loaigv
                  ORDER BY g.id_giaovien DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items); // Trả về mảng JSON phẳng
    }

    /**
     * API: (GET) /vstudy-api.test/giaovien/{id}
     * Chức năng: Lấy MỘT giáo viên theo ID
     */
    public function readOne($id) {
        // Dùng JOIN
        $query = "SELECT 
                    g.id_giaovien, 
                    g.ten_giaovien, 
                    g.id_dm_giaovien,
                    dml.ten_loaigv 
                  FROM " . $this->table_name . " g
                  LEFT JOIN " . $this->table_loai_gv . " dml ON g.id_dm_giaovien = dml.id_dm_loaigv
                  WHERE g.id_giaovien = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy giáo viên.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/giaovien
     * Chức năng: TẠO MỚI một giáo viên
     * Body (JSON): { "ten_giaovien": "Tên", "id_dm_giaovien": 1 }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->ten_giaovien)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_giaovien.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " SET ten_giaovien = :ten_giaovien, id_dm_giaovien = :id_dm_giaovien";
        $stmt = $this->conn->prepare($query);

        $ten_giaovien = htmlspecialchars(strip_tags($data->ten_giaovien));
        $id_dm_giaovien = !empty($data->id_dm_giaovien) ? htmlspecialchars(strip_tags($data->id_dm_giaovien)) : null;

        $stmt->bindParam(':ten_giaovien', $ten_giaovien);
        $stmt->bindParam(':id_dm_giaovien', $id_dm_giaovien);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo giáo viên thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo giáo viên.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/giaovien
     * Chức năng: CẬP NHẬT một giáo viên
     * Body (JSON): { "id_giaovien": 1, "ten_giaovien": "Tên mới", "id_dm_giaovien": 2 }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_giaovien) || empty($data->ten_giaovien)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_giaovien và ten_giaovien.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . " SET ten_giaovien = :ten_giaovien, id_dm_giaovien = :id_dm_giaovien WHERE id_giaovien = :id_giaovien";
        $stmt = $this->conn->prepare($query);

        $id_giaovien = htmlspecialchars(strip_tags($data->id_giaovien));
        $ten_giaovien = htmlspecialchars(strip_tags($data->ten_giaovien));
        $id_dm_giaovien = !empty($data->id_dm_giaovien) ? htmlspecialchars(strip_tags($data->id_dm_giaovien)) : null;

        $stmt->bindParam(':id_giaovien', $id_giaovien);
        $stmt->bindParam(':ten_giaovien', $ten_giaovien);
        $stmt->bindParam(':id_dm_giaovien', $id_dm_giaovien);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật giáo viên thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy giáo viên để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật giáo viên.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/giaovien
     * Chức năng: XÓA một giáo viên
     * Body (JSON): { "id_giaovien": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_giaovien)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_giaovien.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_giaovien = :id_giaovien";
        $stmt = $this->conn->prepare($query);
        $id_giaovien = htmlspecialchars(strip_tags($data->id_giaovien));
        $stmt->bindParam(':id_giaovien', $id_giaovien);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa giáo viên thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy giáo viên để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa giáo viên.']);
        }
    }
}
?>