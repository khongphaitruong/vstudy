<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Trường học</h1>
    <a href="/truonghoc/create" class="btn btn-primary">Thêm mới Trường học</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <!-- <th>ID</th> -->
                    <th>Tên Trường</th>
                    <th>Tên Tiếng Hàn</th>
                    <th>Thành phố</th>
                    <th>Ghi chú</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($truongHocs) && is_array($truongHocs)): ?>
                    <?php foreach ($truongHocs as $truongHoc): ?>
                        <tr>
                            <!-- <td><?php echo htmlspecialchars($truongHoc['id_dm_truong']); ?></td> -->
                            <td><?php echo htmlspecialchars($truongHoc['ten_truong']); ?></td>
                            <td><?php echo htmlspecialchars($truongHoc['ten_tieng_han']); ?></td>
                            <td><?php echo htmlspecialchars($truongHoc['ten_thanh_pho'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($truongHoc['ghi_chu']); ?></td>
                            <td class="text-end">
                                <a href="/truonghoc/edit/<?php echo $truongHoc['id_dm_truong']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/truonghoc/delete/<?php echo $truongHoc['id_dm_truong']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa trường này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center p-4">
                            Không có dữ liệu hoặc không thể kết nối đến API.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>