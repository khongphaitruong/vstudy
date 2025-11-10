<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Thêm mới Trường học</h1>
            </div>
            <div class="card-body">
                <form action="/truonghoc/store" method="POST">
                    <div class="mb-3">
                        <label for="ten_truong" class="form-label">Tên Trường (Tiếng Việt)</label>
                        <input type="text" class="form-control" id="ten_truong" name="ten_truong" required>
                    </div>
                    <div class="mb-3">
                        <label for="ten_tieng_han" class="form-label">Tên Tiếng Hàn</label>
                        <input type="text" class="form-control" id="ten_tieng_han" name="ten_tieng_han" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_thanh_pho_han" class="form-label">Thành phố</label>
                        <select class="form-select" id="id_thanh_pho_han" name="id_thanh_pho_han">
                            <option value="">-- Chọn thành phố --</option>
                            <option value="1">Seoul</option>
                            <option value="2">Busan</option>
                            <option value="3">Daegu</option>
                            <option value="4">Incheon</option>
                            <option value="5">Gwangju</option>
                            <option value="6">Daejeon</option>
                            <option value="7">Ulsan</option>
                            <option value="8">Suwon</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ghi_chu" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="ghi_chu" name="ghi_chu" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    <a href="/truonghoc" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>