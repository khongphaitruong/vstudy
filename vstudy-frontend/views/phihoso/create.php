<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Thêm mới Phí Hồ sơ</h1>
            </div>
            <div class="card-body">
                <form action="/phihoso/store" method="POST">
                    <div class="mb-3">
                        <label for="ten_phi_hoso" class="form-label">Tên Phí Hồ sơ</label>
                        <input type="text" class="form-control" id="ten_phi_hoso" name="ten_phi_hoso" required>
                    </div>
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    <a href="/phihoso" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>  