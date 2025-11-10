<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Phòng học</h1>
    <a href="/phonghoc/create" class="btn btn-primary">Thêm mới Phòng học</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Phòng Học</th>
                    <th>Ghi chú</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($phongHocs) && is_array($phongHocs)): ?>
                    <?php foreach ($phongHocs as $phongHoc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($phongHoc['ten_phonghoc']); ?></td>
                            <td><?php echo htmlspecialchars($phongHoc['ghi_chu']); ?></td>
                            <td class="text-end">
                                <a href="/phonghoc/edit/<?php echo $phongHoc['id_dm_phonghoc']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/phonghoc/delete/<?php echo $phongHoc['id_dm_phonghoc']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa phòng học này?');">Xóa</a>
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