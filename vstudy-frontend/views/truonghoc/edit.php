<?php
// Lấy ID thành phố hiện tại để so sánh
$id_thanh_pho_hien_tai = $truongHoc['id_thanh_pho_han'];
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Trường học: <?php echo htmlspecialchars($truongHoc['ten_truong']); ?></h1>
            </div>
            <div class="card-body">
                <form action="/truonghoc/update" method="POST">
                    <input type="hidden" name="id_dm_truong" value="<?php echo htmlspecialchars($truongHoc['id_dm_truong']); ?>">

                    <div class="mb-3">
                        <label for="ten_truong" class="form-label">Tên Trường (Tiếng Việt)</label>
                        <input type="text" class="form-control" id="ten_truong" name="ten_truong" 
                               value="<?php echo htmlspecialchars($truongHoc['ten_truong']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ten_tieng_han" class="form-label">Tên Tiếng Hàn</label>
                        <input type="text" class="form-control" id="ten_tieng_han" name="ten_tieng_han" 
                               value="<?php echo htmlspecialchars($truongHoc['ten_tieng_han']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_thanh_pho_han" class="form-label">Thành phố</label>
                        <select class="form-select" id="id_thanh_pho_han" name="id_thanh_pho_han">
                            <option value="">-- Chọn thành phố --</option>
                            <option value="1" <?php echo ($id_thanh_pho_hien_tai == 1) ? 'selected' : ''; ?>>Seoul</option>
                            <option value="2" <?php echo ($id_thanh_pho_hien_tai == 2) ? 'selected' : ''; ?>>Busan</option>
                            <option value="3" <?php echo ($id_thanh_pho_hien_tai == 3) ? 'selected' : ''; ?>>Daegu</option>
                            <option value="4" <?php echo ($id_thanh_pho_hien_tai == 4) ? 'selected' : ''; ?>>Incheon</option>
                            <option value="5" <?php echo ($id_thanh_pho_hien_tai == 5) ? 'selected' : ''; ?>>Gwangju</option>
                            <option value="6" <?php echo ($id_thanh_pho_hien_tai == 6) ? 'selected' : ''; ?>>Daejeon</option>
                            <option value="7" <?php echo ($id_thanh_pho_hien_tai == 7) ? 'selected' : ''; ?>>Ulsan</option>
                            <option value="8" <?php echo ($id_thanh_pho_hien_tai == 8) ? 'selected' : ''; ?>>Suwon</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3"><?php echo htmlspecialchars($truongHoc['ghi_chu']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/truonghoc" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>