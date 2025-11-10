<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Môn học</h1>
    <a href="/monhoc/create" class="btn btn-primary">Thêm mới Môn học</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Môn Học</th>
                    <th>Số Tiết</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($monHocs) && is_array($monHocs)): ?>
                    <?php foreach ($monHocs as $monHoc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($monHoc['ten_monhoc']); ?></td>
                            <td><?php echo htmlspecialchars($monHoc['so_tiet']); ?></td>
                            <td class="text-end">
                                <a href="/monhoc/edit/<?php echo $monHoc['id_dm_monhoc']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/monhoc/delete/<?php echo $monHoc['id_dm_monhoc']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa môn học này?');">Xóa</a>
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