<?php
// 1. Tính thành tiền của một sản phẩm
function lineTotal(array $product): float {
    return $product['price'] * $product['qty'];
}

// 2. Tính tổng giá trị toàn bộ kho
function inventoryValue(array $products): float {
    $total = 0;
    foreach ($products as $p) {
        $total += lineTotal($p);
    }
    return $total;
}

// 3. Tìm sản phẩm theo SKU
function findProductBySku(array $products, string $sku): ?array {
    foreach ($products as $p) {
        if ($p['sku'] === $sku) {
            return $p;
        }
    }
    return null;
}

// 4. Đếm số lượng loại sản phẩm trong một danh mục
function countByCategory(array $products, int $categoryId): int {
    $count = 0;
    foreach ($products as $p) {
        if ($p['category_id'] === $categoryId) {
            $count++;
        }
    }
    return $count;
}

// 5. Đánh giá mức tồn kho
function stockLevel(array $product): string {
    if ($product['qty'] >= 5) {
        return "Du";
    } elseif ($product['qty'] >= 2) {
        return "Sap het";
    }
    return "Can nhap";
}

// A. Lọc sản phẩm theo danh mục
function filterByCategory(array $products, ?int $categoryId): array {
    if ($categoryId === null) {
        return $products;
    }
    $filtered = [];
    foreach ($products as $p) {
        if ($p['category_id'] === $categoryId) {
            $filtered[] = $p;
        }
    }
    return $filtered;
}

// C. Xếp hạng giá trị kho
function rankInventory(float $totalValue): string {
    if ($totalValue < 15000000) {
        return "Nho";
    } elseif ($totalValue < 35000000) {
        return "Trung binh";
    }
    return "Lon";
}

// D. In các dòng <tr> của bảng sản phẩm
function renderProductRows(array $products, array $categoryMap): void {
    foreach ($products as $p) {
        $sku = htmlspecialchars($p['sku']);
        $name = htmlspecialchars($p['name']);
        $catName = htmlspecialchars($categoryMap[$p['category_id']] ?? 'Unknown');
        $price = number_format($p['price'], 0, ',', '.');
        $qty = $p['qty'];
        $lineTotal = number_format(lineTotal($p), 0, ',', '.');
        $stock = stockLevel($p);

        echo "<tr>
                <td>{$sku}</td>
                <td>{$name}</td>
                <td>{$catName}</td>
                <td>{$price}</td>
                <td>{$qty}</td>
                <td>{$lineTotal}</td>
                <td>{$stock}</td>
            </tr>";
    }
}
?>
