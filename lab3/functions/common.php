<?php

/**
 * Định dạng giá tiền theo đơn vị và số chữ số thập phân (mặc định: "đ", 0 số thập phân)
 */
function formatPrice(float $price, string $currency = 'đ', int $decimals = 0): string
{
    $formatted = number_format($price, $decimals, ',', '.');
    return $formatted . ' ' . $currency;
}

/**
 * Hiển thị bảng danh sách sản phẩm theo kiểu Bootstrap 5
 *
 * @param string $title Tiêu đề danh sách
 * @param array $products Mảng hai chiều chứa các mảng kết hợp (id, proname, quantity, price)
 * @param string $currency Đơn vị tiền tệ (mặc định: 'đ')
 * @param int $decimals Số chữ số thập phân (mặc định: 0)
 */
function showProductTable(string $title, array $products, string $currency = 'đ', int $decimals = 0): void
{
    $totalQuantity = 0;

    echo '<h2 class="h4 mb-3">' . htmlspecialchars($title) . '</h2>';
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-hover align-middle">';
    echo '<thead class="table-dark">';
    echo '<tr>';
    echo '<th style="width: 70px;">STT</th>';
    echo '<th style="width: 120px;">Mã SP</th>';
    echo '<th>Tên sản phẩm</th>';
    echo '<th class="text-center" style="width: 130px;">Số lượng</th>';
    echo '<th class="text-end" style="width: 190px;">Giá nhập</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    $stt = 1;
    foreach ($products as $item) {
        $id = $item['id'] ?? '';
        $proname = $item['proname'] ?? '';
        $quantity = (int)($item['quantity'] ?? 0);
        $price = (float)($item['price'] ?? 0);

        $totalQuantity += $quantity;

        echo '<tr>';
        echo '<td>' . $stt++ . '</td>';
        echo '<td>' . htmlspecialchars($id) . '</td>';
        echo '<td>' . htmlspecialchars($proname) . '</td>';
        echo '<td class="text-center">' . $quantity . '</td>';
        echo '<td class="text-end">' . htmlspecialchars(formatPrice($price, $currency, $decimals)) . '</td>';
        echo '</tr>';
    }

    echo '<tr class="table-warning fw-bold">';
    echo '<td colspan="3" class="text-end">Tổng cộng</td>';
    echo '<td class="text-center">' . $totalQuantity . '</td>';
    echo '<td></td>';
    echo '</tr>';

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}