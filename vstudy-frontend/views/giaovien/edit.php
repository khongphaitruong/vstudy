<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Giáo viên</h1>
            </div>
            <div class="card-body">
                <form action="/giaovien/update" method="POST">
                    <input type="hidden" name="id_giaovien" value="<?php echo htmlspecialchars($giaoVien['id_giaovien']); ?>">

                    <div class="mb-3">
                        <label for="ten_giaovien" class="form-label">Tên Giáo viên</label>
                        <input type="text" class="form-control" id="ten_giaovien" name="ten_giaovien" 
                               value="<?php echo htmlspecialchars($giaoVien['ten_giaovien']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_dm_giaovien" class="form-label">Loại Giáo viên</label>
                        <select class="form-select" id="id_dm_giaovien" name="id_dm_giaovien">
                            <option value="">-- Chọn loại giáo viên --</option>
                            <?php foreach ($loai_giao_vien_list as $id => $ten): ?>
                                <option value="<?php echo $id; ?>" <?php echo ($id == $giaoVien['id_dm_giaovien']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($ten); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/giaovien" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>