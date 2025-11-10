<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Kỳ học</h1>
    <a href="/kihoc/create" class="btn btn-primary">Thêm mới Kỳ học</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <!--<th>ID</th>-->
                    <th>Tên Kỳ học</th>
                    <th>Ngày Bắt đầu</th>
                    <th>Ngày Kết thúc</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($kyHocs) && is_array($kyHocs)): ?>
                    <?php foreach ($kyHocs as $kyHoc): ?>
                        <tr>
                            <!-- <td><?php echo htmlspecialchars($kyHoc['id_dm_kihoc']); ?></td> -->
                            <td><?php echo htmlspecialchars($kyHoc['ten_kihoc']); ?></td>
                            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($kyHoc['ngay_bat_dau']))); ?></td>
                            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($kyHoc['ngay_ket_thuc']))); ?></td>
                            <td class="text-end">
                                <a href="/kihoc/edit/<?php echo $kyHoc['id_dm_kihoc']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="/kihoc/delete/<?php echo $kyHoc['id_dm_kihoc']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="confirmDelete(event);">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center p-4">
                            Không có dữ liệu hoặc không thể kết nối đến API.
                            <br><small>Hãy đảm bảo dự án `vstudy-api` đang chạy.</small>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Quản lý Trường học</h1>
    <a href="/truonghoc/create" class="btn btn-primary">Thêm mới Trường học</a>
</div>
