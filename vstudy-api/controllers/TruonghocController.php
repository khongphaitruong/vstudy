<?php
class TruonghocController {
    private $conn;
    private $table_name = "danh_muc_truong";
    private $table_thanh_pho = "thanh_pho_han";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * API: (GET) /vstudy-api.test/truonghoc
     * Chức năng: Lấy TẤT CẢ trường học
     * Ghi chú: Sử dụng JOIN để lấy tên thành phố
     */
    public function readAll() {
        $query = "SELECT 
                    t.id_dm_truong, 
                    t.ten_truong, 
                    t.ten_tieng_han, 
                    t.ghi_chu,
                    t.id_thanh_pho_han,
                    tp.ten_thanh_pho 
                  FROM " . $this->table_name . " t
                  LEFT JOIN " . $this->table_thanh_pho . " tp ON t.id_thanh_pho_han = tp.id_thanh_pho_han
                  ORDER BY t.id_dm_truong DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode($items);
    }

    /**
     * API: (GET) /vstudy-api.test/truonghoc/{id}
     * Chức năng: Lấy MỘT trường học theo ID
     */
    public function readOne($id) {
        $query = "SELECT 
                    t.id_dm_truong, 
                    t.ten_truong, 
                    t.ten_tieng_han, 
                    t.ghi_chu,
                    t.id_thanh_pho_han,
                    tp.ten_thanh_pho 
                  FROM " . $this->table_name . " t
                  LEFT JOIN " . $this->table_thanh_pho . " tp ON t.id_thanh_pho_han = tp.id_thanh_pho_han
                  WHERE t.id_dm_truong = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if($item) {
            http_response_code(200);
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Không tìm thấy trường học.']);
        }
    }

    /**
     * API: (POST) /vstudy-api.test/truonghoc
     * Chức năng: TẠO MỚI một trường học
     * Body (JSON): { "ten_truong": "Tên", "ten_tieng_han": "Tên tiếng Hàn", "id_thanh_pho_han": 1, "ghi_chu": "..." }
     */
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu bắt buộc
        if (empty($data->ten_truong) || empty($data->ten_tieng_han)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp ten_truong và ten_tieng_han.']);
            return;
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET 
                    ten_truong = :ten_truong, 
                    ten_tieng_han = :ten_tieng_han, 
                    id_thanh_pho_han = :id_thanh_pho_han, 
                    ghi_chu = :ghi_chu";

        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu (ví dụ)
        $ten_truong = htmlspecialchars(strip_tags($data->ten_truong));
        $ten_tieng_han = htmlspecialchars(strip_tags($data->ten_tieng_han));
        $id_thanh_pho_han = !empty($data->id_thanh_pho_han) ? htmlspecialchars(strip_tags($data->id_thanh_pho_han)) : null;
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        // Gán dữ liệu
        $stmt->bindParam(':ten_truong', $ten_truong);
        $stmt->bindParam(':ten_tieng_han', $ten_tieng_han);
        $stmt->bindParam(':id_thanh_pho_han', $id_thanh_pho_han);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['message' => 'Tạo trường học thành công.']);
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể tạo trường học.']);
        }
    }

    /**
     * API: (PUT) /vstudy-api.test/truonghoc
     * Chức năng: CẬP NHẬT một trường học
     * Body (JSON): { "id_dm_truong": 1, "ten_truong": "Tên mới", "ten_tieng_han": "Tên TH mới", "id_thanh_pho_han": 2, "ghi_chu": "..." }
     */
    public function update() {
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu bắt buộc
        if (empty($data->id_dm_truong) || empty($data->ten_truong) || empty($data->ten_tieng_han)) {
            http_response_code(400);
            echo json_encode(['message' => 'Dữ liệu không hợp lệ. Vui lòng cung cấp id_dm_truong, ten_truong và ten_tieng_han.']);
            return;
        }

        $query = "UPDATE " . $this->table_name . "
                  SET 
                    ten_truong = :ten_truong, 
                    ten_tieng_han = :ten_tieng_han, 
                    id_thanh_pho_han = :id_thanh_pho_han, 
                    ghi_chu = :ghi_chu
                  WHERE 
                    id_dm_truong = :id_dm_truong";

        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu
        $id_dm_truong = htmlspecialchars(strip_tags($data->id_dm_truong));
        $ten_truong = htmlspecialchars(strip_tags($data->ten_truong));
        $ten_tieng_han = htmlspecialchars(strip_tags($data->ten_tieng_han));
        $id_thanh_pho_han = !empty($data->id_thanh_pho_han) ? htmlspecialchars(strip_tags($data->id_thanh_pho_han)) : null;
        $ghi_chu = !empty($data->ghi_chu) ? htmlspecialchars(strip_tags($data->ghi_chu)) : null;

        // Gán dữ liệu
        $stmt->bindParam(':id_dm_truong', $id_dm_truong);
        $stmt->bindParam(':ten_truong', $ten_truong);
        $stmt->bindParam(':ten_tieng_han', $ten_tieng_han);
        $stmt->bindParam(':id_thanh_pho_han', $id_thanh_pho_han);
        $stmt->bindParam(':ghi_chu', $ghi_chu);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Cập nhật trường học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy trường học để cập nhật.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể cập nhật trường học.']);
        }
    }

    /**
     * API: (DELETE) /vstudy-api.test/truonghoc
     * Chức năng: XÓA một trường học
     * Body (JSON): { "id_dm_truong": 1 }
     */
    public function delete() {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->id_dm_truong)) {
            http_response_code(400);
            echo json_encode(['message' => 'Vui lòng cung cấp id_dm_truong.']);
            return;
        }

        $query = "DELETE FROM " . $this->table_name . " WHERE id_dm_truong = :id_dm_truong";
        $stmt = $this->conn->prepare($query);
        $id_dm_truong = htmlspecialchars(strip_tags($data->id_dm_truong));
        $stmt->bindParam(':id_dm_truong', $id_dm_truong);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0){
                http_response_code(200);
                echo json_encode(['message' => 'Xóa trường học thành công.']);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Không tìm thấy trường học để xóa.']);
            }
        } else {
            http_response_code(503);
            echo json_encode(['message' => 'Không thể xóa trường học.']);
        }
    }
}
?>