<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Phí Hồ sơ</h1>
    <a href="/phihoso/create" class="btn btn-primary">Thêm mới Phí Hồ sơ</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Phí Hồ sơ</th>
                    <th>Ghi chú</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($phiHosos) && is_array($phiHosos)): ?>
                    <?php foreach ($phiHosos as $phiHoSo): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($phiHoSo['ten_phi_hoso']); ?></td>
                            <td><?php echo htmlspecialchars($phiHoSo['ghi_chu']); ?></td>
                            <td class="text-end">
                                <a href="/phihoso/edit/<?php echo $phiHoSo['id_dm_phihoso']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/phihoso/delete/<?php echo $phiHoSo['id_dm_phihoso']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa phí hồ sơ này?');">Xóa</a>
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