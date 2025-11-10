<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Môn học</h1>
            </div>
            <div class="card-body">
                <form action="/monhoc/update" method="POST">
                    <input type="hidden" name="id_dm_monhoc" value="<?php echo htmlspecialchars($monHoc['id_dm_monhoc']); ?>">

                    <div class="mb-3">
                        <label for="ten_monhoc" class="form-label">Tên Môn học</label>
                        <input type="text" class="form-control" id="ten_monhoc" name="ten_monhoc" 
                               value="<?php echo htmlspecialchars($monHoc['ten_monhoc']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="so_tiet" class="form-label">Số Tiết</label>
                        <input type="number" class="form-control" id="so_tiet" name="so_tiet" 
                               value="<?php echo htmlspecialchars($monHoc['so_tiet']); ?>" min="0">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/monhoc" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>