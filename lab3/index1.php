<?php
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

// Mảng 1: Laptop (tối thiểu 10 sản phẩm)
$laptops = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15 OLED", "quantity" => 12, "price" => 15900000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad Slim 5", "quantity" => 7, "price" => 18400000],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 13500000],
    ["id" => "LT006", "proname" => "MacBook Air M2 13", "quantity" => 6, "price" => 24500000],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 11, "price" => 14200000],
    ["id" => "LT008", "proname" => "Dell Latitude 3440", "quantity" => 5, "price" => 19800000],
    ["id" => "LT009", "proname" => "HP Victus 15", "quantity" => 4, "price" => 21500000],
    ["id" => "LT010", "proname" => "Lenovo Legion 5", "quantity" => 3, "price" => 28900000],
];

// Mảng 2: Phụ kiện máy tính (tối thiểu 10 sản phẩm)
$accessories = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud Stinger", "quantity" => 15, "price" => 1150000],
    ["id" => "PK004", "proname" => "Lót chuột cỡ lớn 80x30cm", "quantity" => 40, "price" => 120000],
    ["id" => "PK005", "proname" => "USB 64GB Kingston", "quantity" => 25, "price" => 180000],
    ["id" => "PK006", "proname" => "Hub chuyển đổi Type-C 6 trong 1", "quantity" => 14, "price" => 550000],
    ["id" => "PK007", "proname" => "Webcam Logitech C270 HD", "quantity" => 10, "price" => 780000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt laptop 2 quạt", "quantity" => 18, "price" => 260000],
    ["id" => "PK009", "proname" => "Ổ cứng SSD di động 500GB", "quantity" => 8, "price" => 1650000],
    ["id" => "PK010", "proname" => "Balo chống sốc laptop 15.6 inch", "quantity" => 16, "price" => 450000],
];
?>

<main class="container my-5">
    <!-- Section 1: Laptop -->
    <section class="mb-5">
        <?php showProductTable("Danh sách Laptop", $laptops); ?>
    </section>

    <!-- Section 2: Phụ kiện máy tính -->
    <section class="mb-5">
        <?php showProductTable("Danh sách Phụ kiện máy tính", $accessories, "VNĐ", 2); ?>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>