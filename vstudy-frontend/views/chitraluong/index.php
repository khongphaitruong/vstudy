<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Chi Trả Lương</h1>
    <a href="/chitraluong/create" class="btn btn-primary">Thêm mới Khoản lương</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Khoản Lương</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($khoanLuongs) && is_array($khoanLuongs)): ?>
                    <?php foreach ($khoanLuongs as $khoanLuong): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($khoanLuong['ten_khoan_luong']); ?></td>
                            <td class="text-end">
                                <a href="/chitraluong/edit/<?php echo $khoanLuong['id_dm_luong']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/chitraluong/delete/<?php echo $khoanLuong['id_dm_luong']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa khoản lương này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="text-center p-4">
                            Không có dữ liệu hoặc không thể kết nối đến API.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>