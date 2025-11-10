<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Thêm mới Khoản lương</h1>
            </div>
            <div class="card-body">
                <form action="/chitraluong/store" method="POST">
                    <div class="mb-3">
                        <label for="ten_khoan_luong" class="form-label">Tên Khoản Lương</label>
                        <input type="text" class="form-control" id="ten_khoan_luong" name="ten_khoan_luong" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    <a href="/chitraluong" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>