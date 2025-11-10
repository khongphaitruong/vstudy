<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Thêm mới Giáo viên</h1>
            </div>
            <div class="card-body">
                <form action="/giaovien/store" method="POST">
                    <div class="mb-3">
                        <label for="ten_giaovien" class="form-label">Tên Giáo viên</label>
                        <input type="text" class="form-control" id="ten_giaovien" name="ten_giaovien" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_dm_giaovien" class="form-label">Loại Giáo viên</label>
                        <select class="form-select" id="id_dm_giaovien" name="id_dm_giaovien">
                            <option value="">-- Chọn loại giáo viên --</option>
                            <?php foreach ($loai_giao_vien_list as $id => $ten): ?>
                                <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($ten); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    <a href="/giaovien" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>