<?php
$pageTitle = "Tìm kiếm sinh viên - Lab 3";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/student.php";

// 1. Khởi tạo danh sách ít nhất 10 sinh viên bằng Class Student
$students = [
    new Student("SV01", "Lê Khả Minh", "Nam", 2005, 8.5, 9.0, 8.5, "CNTT01"),
    new Student("SV02", "Nguyễn Văn An", "Nam", 2005, 8.5, 9.0, 7.5, "CNTT01"),
    new Student("SV03", "Trần Thị Bình", "Nữ", 2004, 9.0, 8.0, 9.5, "CNTT01"),
    new Student("SV04", "Lê Hoàng Cường", "Nam", 2005, 7.5, 8.0, 8.5, "CNTT02"),
    new Student("SV05", "Phạm Minh Dung", "Nữ", 2006, 6.5, 7.5, 8.0, "CNTT02"),
    new Student("SV06", "Hoàng Đức Em", "Nam", 2005, 8.0, 8.5, 9.0, "KTPM01"),
    new Student("SV07", "Vũ Thị Phương", "Nữ", 2004, 7.0, 7.5, 8.0, "KTPM01"),
    new Student("SV08", "Đặng Quốc Gia", "Nam", 2006, 9.5, 9.0, 9.0, "KTPM02"),
    new Student("SV09", "Bùi Thu Hà", "Nữ", 2005, 8.0, 7.0, 7.5, "HTTT01"),
    new Student("SV10", "Đỗ Minh Khôi", "Nam", 2004, 6.0, 5.5, 6.5, "HTTT01"),
    new Student("SV11", "Ngô Ngọc Linh", "Nữ", 2006, 8.5, 8.5, 9.0, "HTTT02"),
    new Student("SV12", "Trịnh Khánh Vy", "Nữ", 2006, 8.0, 8.5, 8.5, "KTPM01"),
];

// 2. Xử lý riêng theo phương thức GET hoặc POST
$method = 'GET';
$keyword = '';
$genderFilter = '';
$classFilter = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = 'POST';
    $keyword = trim($_POST['keyword'] ?? '');
    $genderFilter = trim($_POST['gender'] ?? '');
    $classFilter = trim($_POST['mclass'] ?? '');
    if (!empty($_POST['method']) && in_array(strtolower($_POST['method']), ['get', 'post'], true)) {
        $method = strtoupper($_POST['method']);
    }
} else {
    $method = 'GET';
    $keyword = trim($_GET['keyword'] ?? '');
    $genderFilter = trim($_GET['gender'] ?? '');
    $classFilter = trim($_GET['mclass'] ?? '');
    if (!empty($_GET['method']) && in_array(strtolower($_GET['method']), ['get', 'post'], true)) {
        $method = strtoupper($_GET['method']);
    }
}

// 3. Kiểm tra tính hợp lệ dữ liệu đầu vào
$errors = [];
$allowedGenders = ['', 'Nam', 'Nữ'];
$allowedClasses = ['', 'CNTT01', 'CNTT02', 'KTPM01', 'KTPM02', 'HTTT01', 'HTTT02'];

if ($keyword !== '' && mb_strlen($keyword) > 100) {
    $errors[] = "Từ khóa họ tên không được vượt quá 100 ký tự.";
}
if (!in_array($genderFilter, $allowedGenders, true)) {
    $errors[] = "Giá trị giới tính không hợp lệ.";
}
if (!in_array($classFilter, $allowedClasses, true)) {
    $errors[] = "Giá trị lớp không hợp lệ.";
}

// 4. Lọc theo một hoặc nhiều điều kiện (họ tên, giới tính, lớp)
$results = [];
if (empty($errors)) {
    foreach ($students as $st) {
        $matchName = ($keyword === '') || (mb_stripos($st->fullname, $keyword) !== false);
        $matchGender = ($genderFilter === '') || ($st->gender === $genderFilter);
        $matchClass = ($classFilter === '') || ($st->mclass === $classFilter);

        if ($matchName && $matchGender && $matchClass) {
            $results[] = $st;
        }
    }
}
?>

<main class="container my-5">
    <section class="shadow p-4 bg-white rounded mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Tìm kiếm sinh viên</h2>
            <span class="badge bg-primary fs-6">Đang dùng: <?= htmlspecialchars($method) ?></span>
        </div>

        <form id="searchForm" action="student-search.php" method="<?= strtolower($method) ?>" class="row g-3">
            <div class="col-md-4">
                <label for="keyword" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="keyword" name="keyword"
                       placeholder="Nhập tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
            </div>

            <div class="col-md-3">
                <label for="gender" class="form-label">Giới tính</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="" <?= $genderFilter === '' ? 'selected' : '' ?>>-- Tất cả --</option>
                    <option value="Nam" <?= $genderFilter === 'Nam' ? 'selected' : '' ?>>Nam</option>
                    <option value="Nữ" <?= $genderFilter === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass">
                    <option value="" <?= $classFilter === '' ? 'selected' : '' ?>>-- Tất cả lớp --</option>
                    <?php foreach (array_slice($allowedClasses, 1) as $cls): ?>
                        <option value="<?= htmlspecialchars($cls) ?>" <?= $classFilter === $cls ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cls) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="method" class="form-label">Phương thức</label>
                <select class="form-select" id="method" name="method"
                        onchange="document.getElementById('searchForm').method = this.value;">
                    <option value="get" <?= $method === 'GET' ? 'selected' : '' ?>>GET</option>
                    <option value="post" <?= $method === 'POST' ? 'selected' : '' ?>>POST</option>
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-outline-secondary">Đặt lại</a>
            </div>
        </form>
    </section>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <section class="shadow p-4 bg-white rounded">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 mb-0">Kết quả tìm kiếm</h3>
                <span class="badge bg-success fs-6">Số lượng tìm được: <?= count($results) ?></span>
            </div>

            <?php if (count($results) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 10%;">STT</th>
                                <th style="width: 15%;">Mã SV</th>
                                <th>Họ và tên</th>
                                <th style="width: 15%;">Giới tính</th>
                                <th style="width: 15%;">Lớp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $index => $st): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($st->id) ?></td>
                                    <td><?= htmlspecialchars($st->fullname) ?></td>
                                    <td><?= htmlspecialchars($st->gender) ?></td>
                                    <td><?= htmlspecialchars($st->mclass) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0" role="alert">
                    Không tìm thấy sinh viên phù hợp với điều kiện đã chọn.
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>