<?php
require_once 'data.php';
require_once 'helpers.php';

// Map danh mục
$categoryMap = [
    1 => "Ban phim",
    2 => "Chuot",
    3 => "Man hinh"
];

// Lấy category_id từ GET (nếu có)
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$filteredProducts = filterByCategory($products, $categoryId);

// Tổng giá trị kho
$totalValue = inventoryValue($products);
$rank = rankInventory($totalValue);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo kho</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        h1, h2 { text-align: center; }
        .links { text-align: center; margin: 10px; }
    </style>
</head>
<body>
    <h1>Danh sách sản phẩm</h1>
    <div class="links">
        <a href="index.php">Tat ca</a> |
        <a href="index.php?category_id=1">Ban phim</a> |
        <a href="index.php?category_id=2">Chuot</a> |
        <a href="index.php?category_id=3">Man hinh</a>
    </div>
    <table>
        <tr>
            <th>SKU</th>
            <th>Tên SP</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
            <th>Mức tồn</th>
        </tr>
        <?php renderProductRows($filteredProducts, $categoryMap); ?>
    </table>

    <h2>Báo cáo theo danh mục</h2>
    <table>
        <tr>
            <th>Danh mục</th>
            <th>Số SP</th>
            <th>Tổng giá trị</th>
        </tr>
        <?php foreach ($categoryMap as $id => $name): ?>
            <tr>
                <td><?php echo $name; ?></td>
                <td><?php echo countByCategory($products, $id); ?></td>
                <td><?php echo number_format(inventoryValue(filterByCategory($products, $id)), 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Quy mô kho: <?php echo $rank; ?></h2>

    <!-- MS_EXPECT inventory_value=<?php echo $totalValue; ?> rank=<?php echo $rank; ?> -->
</body>
</html>
