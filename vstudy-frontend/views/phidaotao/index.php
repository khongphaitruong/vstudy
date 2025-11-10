<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Phí Đào tạo</h1>
    <a href="/phidaotao/create" class="btn btn-primary">Thêm mới Phí Đào tạo</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên Phí Đào tạo</th>
                    <th>Ghi chú</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($phiDaoTaos) && is_array($phiDaoTaos)): ?>
                    <?php foreach ($phiDaoTaos as $phiDaoTao): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($phiDaoTao['ten_phi_daotao']); ?></td>
                            <td><?php echo htmlspecialchars($phiDaoTao['ghi_chu']); ?></td>
                            <td class="text-end">
                                <a href="/phidaotao/edit/<?php echo $phiDaoTao['id_dm_phidaotao']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/phidaotao/delete/<?php echo $phiDaoTao['id_dm_phidaotao']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa phí đào tạo này?');">Xóa</a>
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