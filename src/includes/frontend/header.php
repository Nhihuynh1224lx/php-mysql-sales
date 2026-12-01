<?php

require_once '/var/www/src/config/brand.php';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($pageTitle ?? $brand['name']) ?>
        — <?= htmlspecialchars($brand['name']) ?>
    </title>

    <!--
        Phông chữ Inter (Google Fonts) — sans-serif hình học hiện đại, có đầy
        đủ bộ ký tự tiếng Việt. Khai báo dạng biến thiên (wght 100..900) để
        các mức đậm trung gian như 550 / 650 / 750 hiển thị chính xác, thay vì
        bị làm tròn về mức gần nhất.

        Hai dòng preconnect mở kết nối sớm tới máy chủ phông, giúp chữ hiện
        nhanh hơn. Nếu mạng chậm hoặc không tải được, storefront.css vẫn có
        danh sách phông hệ thống dự phòng nên trang không bị lỗi chữ.
    -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!--
        FontAwesome 6 (CDN) — bộ icon dùng chung cho giao diện cửa hàng.
    -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        referrerpolicy="no-referrer"
    >

    <!--
        Giao diện cửa hàng. Đặt SAU Bootstrap để ghi đè được style mặc định.

        Phần ?v=... là "mã phiên bản" lấy từ thời điểm sửa file lần cuối. Mỗi
        lần storefront.css được sửa, mã này đổi theo, buộc trình duyệt tải bản
        mới thay vì dùng bản cũ trong bộ nhớ đệm (cache).

        LƯU Ý: DOCUMENT_ROOT rỗng khi chạy PHP ở chế độ dòng lệnh, nên có
        toán tử ?: 1 để đường dẫn vẫn hợp lệ trong mọi trường hợp.
    -->
    <?php $storefrontCssFile = ($_SERVER['DOCUMENT_ROOT'] ?? '') . '/assets/css/storefront.css'; ?>
    <link rel="stylesheet" href="/assets/css/storefront.css?v=<?= @filemtime($storefrontCssFile) ?: 1 ?>">

    <!--
        Lớp hoàn thiện UX/UI (modern.css): sticky header, nhịp khoảng trắng,
        thẻ sản phẩm/hero/footer tinh chỉnh cho hiện đại và đồng bộ chủ đề.
        Đặt SAU storefront.css để ghi đè có chọn lọc.
    -->
    <?php $modernCssFile = ($_SERVER['DOCUMENT_ROOT'] ?? '') . '/assets/css/modern.css'; ?>
    <link rel="stylesheet" href="/assets/css/modern.css?v=<?= @filemtime($modernCssFile) ?: 1 ?>">

    <!--
        ATELIER — hướng thiết kế mới: showroom editorial (xài sau modern.css).
    -->
    <?php $atelierCssFile = ($_SERVER['DOCUMENT_ROOT'] ?? '') . '/assets/css/atelier.css'; ?>
    <link rel="stylesheet" href="/assets/css/atelier.css?v=<?= @filemtime($atelierCssFile) ?: 1 ?>">

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
</head>

<body>