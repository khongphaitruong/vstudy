<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Phòng học</h1>
            </div>
            <div class="card-body">
                <form action="/phonghoc/update" method="POST">
                    <input type="hidden" name="id_dm_phonghoc" value="<?php echo htmlspecialchars($phongHoc['id_dm_phonghoc']); ?>">

                    <div class="mb-3">
                        <label for="ten_phonghoc" class="form-label">Tên Phòng học</label>
                        <input type="text" class="form-control" id="ten_phonghoc" name="ten_phonghoc" 
                               value="<?php echo htmlspecialchars($phongHoc['ten_phonghoc']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3"><?php echo htmlspecialchars($phongHoc['ghi_chu']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/phonghoc" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>