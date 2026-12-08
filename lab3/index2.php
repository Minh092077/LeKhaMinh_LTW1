<?php
$pageTitle = "Danh sách sinh viên - Lab 3";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Lê Khả Minh", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Lê Khả Minh B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Khả Minh C", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Lê Khả Minh D", "Nữ", 2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Lê Khả Minh E", "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Lê Khả Minh F", "Nữ", 2004, 7.0, 7.5, 8.0),
    new Student("SV007", "Lê Khả Minh G", "Nam", 2006, 9.5, 9.0, 9.0),
    new Student("SV008", "Lê Khả Minh H", "Nữ", 2005, 8.0, 7.0, 7.5),
    new Student("SV009", "Lê Khả Minh K", "Nam", 2004, 6.0, 5.5, 6.5),
    new Student("SV010", "Lê Khả Minh L", "Nữ", 2006, 8.5, 8.5, 9.0),
];
?>


<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng điểm</th>
                        <th>Điểm TB</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>