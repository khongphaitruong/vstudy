<?php
// (File: vstudy-frontend/views/layouts/header.php)

// 1. PHÂN TÍCH URL ĐỂ XÁC ĐỊNH TRANG HIỆN TẠI
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$segments = explode('/', trim($request_uri, '/'));
$current_resource = $segments[0] ?? 'default';

// 2. ĐỊNH NGHĨA CÁC NHÓM MENU
// (Bạn có thể thêm các resource khác vào đây sau)
$heThongResources = ['dangnhap', 'nguoidung', 'saoluu', 'phanquyen'];
$danhMucResources = [
    'truonghoc', 'loaihoso', 'monhoc', 'phonghoc', 
    'giaovien', 'kihoc', 'phihoso', 'phidaotao', 'chitraluong'
];
$hoSoResources = ['thongtinhosoduhoc', 'tiendolamhoso', 
    'tiendophongvantruong', 'tiendophongvandsq', 'thuphihoso', 'nangluctaichinh'];
$daoTaoResources = ['...']; // (Thêm sau)
$baoCaoResources = ['...']; // (Thêm sau)


// 3. KIỂM TRA XEM NHÓM NÀO ĐANG ĐƯỢC CHỌN
$isHeThongActive = in_array($current_resource, $heThongResources);
$isDanhMucActive = in_array($current_resource, $danhMucResources);
$isHoSoActive = in_array($current_resource, $hoSoResources);
$isDaoTaoActive = in_array($current_resource, $daoTaoResources);
$isBaoCaoActive = in_array($current_resource, $baoCaoResources);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý VStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css"> 
</head>
<body>
    
<header class="navbar navbar-dark sticky-top bg-primary flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="/">VStudy</a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
</header>

<div class="container-fluid">
    <div class="row">
        
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_resource == 'default') ? 'active' : ''; ?>" href="/">
                            <span class="align-text-bottom">🏠</span> Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link collapse-toggle <?php echo $isHeThongActive ? 'active' : ''; ?>" 
                           data-bs-toggle="collapse" 
                           href="#menuHeThong" 
                           role="button" 
                           aria-expanded="<?php echo $isHeThongActive ? 'true' : 'false'; ?>" 
                           aria-controls="menuHeThong">
                            <span class="align-text-bottom">⚙️</span> Hệ thống
                        </a>
                        <div class="collapse <?php echo $isHeThongActive ? 'show' : ''; ?>" id="menuHeThong">
                            <ul class="nav flex-column nav-collapse">
                                <li class="nav-item"><a class="nav-link <?php echo ($current_resource == 'dangnhap') ? 'active' : ''; ?>" href="#">Đăng nhập</a></li>
                                <li class="nav-item"><a class="nav-link <?php echo ($current_resource == 'nguoidung') ? 'active' : ''; ?>" href="#">Người dùng</a></li>
                                <li class="nav-item"><a class="nav-link <?php echo ($current_resource == 'saoluu') ? 'active' : ''; ?>" href="#">Sao lưu dữ liệu</a></li>
                                <li class="nav-item"><a class="nav-link <?php echo ($current_resource == 'phanquyen') ? 'active' : ''; ?>" href="#">Phân quyền</a></li>
                            </ul>
                        </div>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link collapse-toggle <?php echo $isDanhMucActive ? 'active' : ''; ?>" 
                           data-bs-toggle="collapse" 
                           href="#menuDanhMuc" 
                           role="button" 
                           aria-expanded="<?php echo $isDanhMucActive ? 'true' : 'false'; ?>" 
                           aria-controls="menuDanhMuc">
                            <span class="align-text-bottom">📚</span> Danh mục
                        </a>
                        <div class="collapse <?php echo $isDanhMucActive ? 'show' : ''; ?>" id="menuDanhMuc">
                            <ul class="nav flex-column nav-collapse">
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'truonghoc') ? 'active' : ''; ?>" href="/truonghoc">
                                        Trường học
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'loaihoso') ? 'active' : ''; ?>" href="/loaihoso">
                                        Loại hồ sơ
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'monhoc') ? 'active' : ''; ?>" href="/monhoc">
                                        Môn học
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'phonghoc') ? 'active' : ''; ?>" href="/phonghoc">
                                        Phòng học
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'giaovien') ? 'active' : ''; ?>" href="/giaovien">
                                        Giáo viên
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'kihoc') ? 'active' : ''; ?>" href="/kihoc">
                                        Kỳ học
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'phihoso') ? 'active' : ''; ?>" href="/phihoso">
                                        Phí hồ sơ
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'phidaotao') ? 'active' : ''; ?>" href="/phidaotao">
                                        Phí đào tạo
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'chitraluong') ? 'active' : ''; ?>" href="/chitraluong">
                                        Chi trả lương
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link collapse-toggle <?php echo $isHoSoActive ? 'active' : ''; ?>"
                           data-bs-toggle="collapse" href="#menuHoSo" role="button"
                           aria-expanded="<?php echo $isHoSoActive ? 'true' : 'false'; ?>" aria-controls="menuHoSo">
                            <span class="align-text-bottom">🗂️</span> Hồ sơ
                        </a>
                        <div class="collapse <?php echo $isHoSoActive ? 'show' : ''; ?>" id="menuHoSo">
                        <ul class="nav flex-column nav-collapse">
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'thongtinhosoduhoc') ? 'active' : ''; ?>" href="/thongtinhosoduhoc">
                                        Thông tin hồ sơ du học
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'tiendolamhoso') ? 'active' : ''; ?>" href="/tiendolamhoso">
                                        Tiến độ làm hồ sơ
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'tiendophongvantruong') ? 'active' : ''; ?>" href="/tiendophongvantruong">
                                        Tiến độ phỏng vấn trường
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'tiendophongvandsq') ? 'active' : ''; ?>" href="/tiendophongvandsq">
                                        Tiến độ phỏng vấn ĐSQ và cấp thị thực
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'thuphihoso') ? 'active' : ''; ?>" href="/thuphihoso">
                                        Thu phí hồ sơ
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo ($current_resource == 'nangluctaichinh') ? 'active' : ''; ?>" href="/nangluctaichinh">
                                        Năng lực tài chính khách hàng
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapse-toggle <?php echo $isDaoTaoActive ? 'active' : ''; ?>"
                           data-bs-toggle="collapse" href="#menuDaoTao" role="button"
                           aria-expanded="<?php echo $isDaoTaoActive ? 'true' : 'false'; ?>" aria-controls="menuDaoTao">
                            <span class="align-text-bottom">🎓</span> Đào tạo
                        </a>
                        <div class="collapse <?php echo $isDaoTaoActive ? 'show' : ''; ?>" id="menuDaoTao">
                            </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link collapse-toggle <?php echo $isBaoCaoActive ? 'active' : ''; ?>"
                           data-bs-toggle="collapse" href="#menuBaoCao" role="button"
                           aria-expanded="<?php echo $isBaoCaoActive ? 'true' : 'false'; ?>" aria-controls="menuBaoCao">
                            <span class="align-text-bottom">📊</span> Báo cáo
                        </a>
                        <div class="collapse <?php echo $isBaoCaoActive ? 'show' : ''; ?>" id="menuBaoCao">
                            </div>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                </div>