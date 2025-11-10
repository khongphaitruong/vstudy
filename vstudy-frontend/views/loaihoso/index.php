<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Loại Hồ sơ</h1>
    <a href="/loaihoso/create" class="btn btn-primary">Thêm mới Loại Hồ sơ</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Loại Hồ sơ</th>
                    <th>Mô tả</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($loaiHoSos) && is_array($loaiHoSos)): ?>
                    <?php foreach ($loaiHoSos as $loaiHoSo): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($loaiHoSo['ten_loai_hoso']); ?></td>
                            <td><?php echo htmlspecialchars($loaiHoSo['mo_ta']); ?></td>
                            <td class="text-end">
                                <a href="/loaihoso/edit/<?php echo $loaiHoSo['id_dm_hoso']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/loaihoso/delete/<?php echo $loaiHoSo['id_dm_hoso']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa loại hồ sơ này?');">Xóa</a>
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