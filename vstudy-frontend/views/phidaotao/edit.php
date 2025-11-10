<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Phí Đào tạo</h1>
            </div>
            <div class="card-body">
                <form action="/phidaotao/update" method="POST">
                    <input type="hidden" name="id_dm_phidaotao" value="<?php echo htmlspecialchars($phiDaoTao['id_dm_phidaotao']); ?>">

                    <div class="mb-3">
                        <label for="ten_phi_daotao" class="form-label">Tên Phí Đào tạo</label>
                        <input type="text" class="form-control" id="ten_phi_daotao" name="ten_phi_daotao" 
                               value="<?php echo htmlspecialchars($phiDaoTao['ten_phi_daotao']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3"><?php echo htmlspecialchars($phiDaoTao['ghi_chu']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/phidaotao" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>