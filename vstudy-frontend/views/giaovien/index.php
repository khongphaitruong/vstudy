<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Giáo viên</h1>
    <a href="/giaovien/create" class="btn btn-primary">Thêm mới Giáo viên</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Giáo Viên</th>
                    <th>Loại Giáo Viên</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($giaoViens) && is_array($giaoViens)): ?>
                    <?php foreach ($giaoViens as $giaoVien): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($giaoVien['ten_giaovien']); ?></td>
                            <td><?php echo htmlspecialchars($giaoVien['ten_loaigv'] ?? 'N/A'); ?></td>
                            <td class="text-end">
                                <a href="/giaovien/edit/<?php echo $giaoVien['id_giaovien']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/giaovien/delete/<?php echo $giaoVien['id_giaovien']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa giáo viên này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center p-4">
                            Không có dữ liệu hoặc không thể kết nối đến API.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>