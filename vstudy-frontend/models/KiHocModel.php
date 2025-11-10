<?php
class KiHocModel {
    // ĐÂY LÀ KẾT NỐI QUAN TRỌNG NHẤT
    private $apiUrl = "http://vstudy-api.test/kihoc";

    // Hàm chung để gọi API bằng cURL
    private function callApi($method, $url, $data = false) {
        $curl = curl_init();
        switch ($method) {
            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data) curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data) curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            case "DELETE":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
                if ($data) curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default: // GET
                if ($data) $url = sprintf("%s?%s", $url, http_build_query($data));
        }

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        // Bỏ qua kiểm tra SSL (rất cần thiết cho môi trường localhost)
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $result = curl_exec($curl);
        
        if (curl_errno($curl)) {
            // Nếu cURL lỗi, in ra lỗi
            trigger_error('cURL Error: ' . curl_error($curl));
            return false;
        }
        curl_close($curl);
        return $result;
    }

    // (R) Lấy tất cả
    public function getAll() {
        $result = $this->callApi('GET', $this->apiUrl);
        return json_decode($result, true);
    }

    // (R) Lấy một
    public function getById($id) {
        $result = $this->callApi('GET', $this->apiUrl . '/' . $id); 
        return json_decode($result, true);
    }

    // (C) Tạo mới
    public function create($data) {
        $jsonData = json_encode($data);
        return $this->callApi('POST', $this->apiUrl, $jsonData);
    }

    // (U) Cập nhật
    public function update($data) {
        $jsonData = json_encode($data);
        return $this->callApi('PUT', $this->apiUrl, $jsonData);
    }

    // (D) Xóa
    public function delete($id) {
        $jsonData = json_encode(['id_dm_kihoc' => $id]);
        return $this->callApi('DELETE', $this->apiUrl, $jsonData);
    }
}
?>