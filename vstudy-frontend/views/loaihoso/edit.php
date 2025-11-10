<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Loại Hồ sơ</h1>
            </div>
            <div class="card-body">
                <form action="/loaihoso/update" method="POST">
                    <input type="hidden" name="id_dm_hoso" value="<?php echo htmlspecialchars($loaiHoSo['id_dm_hoso']); ?>">

                    <div class="mb-3">
                        <label for="ten_loai_hoso" class="form-label">Tên Loại Hồ sơ</label>
                        <input type="text" class="form-control" id="ten_loai_hoso" name="ten_loai_hoso" 
                               value="<?php echo htmlspecialchars($loaiHoSo['ten_loai_hoso']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="mo_ta" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3"><?php echo htmlspecialchars($loaiHoSo['mo_ta']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/loaihoso" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>