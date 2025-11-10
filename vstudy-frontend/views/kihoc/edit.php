<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4">Chỉnh sửa Kỳ học: <?php echo htmlspecialchars($kyHoc['ten_kihoc']); ?></h1>
            </div>
            <div class="card-body">
                <form action="/kihoc/update" method="POST">
                    <input type="hidden" name="id_dm_kihoc" value="<?php echo htmlspecialchars($kyHoc['id_dm_kihoc']); ?>">

                    <div class="mb-3">
                        <label for="ten_kihoc" class="form-label">Tên Kỳ học</label>
                        <input type="text" class="form-control" id="ten_kihoc" name="ten_kihoc" 
                               value="<?php echo htmlspecialchars($kyHoc['ten_kihoc']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ngay_bat_dau" class="form-label">Ngày Bắt đầu</label>
                        <input type="date" class="form-control" id="ngay_bat_dau" name="ngay_bat_dau" 
                               value="<?php echo htmlspecialchars($kyHoc['ngay_bat_dau']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="ngay_ket_thuc" class="form-label">Ngày Kết thúc</label>
                        <input type="date" class="form-control" id="ngay_ket_thuc" name="ngay_ket_thuc" 
                               value="<?php echo htmlspecialchars($kyHoc['ngay_ket_thuc']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="/kihoc" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>

 