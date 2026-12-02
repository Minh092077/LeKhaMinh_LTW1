<?php
$pageTitle = "Form sử dụng phương thức POST - Lab 3";
require_once __DIR__ . "/includes/header.php";

$hasSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST')
    && (isset($_POST['fullname'])
        || isset($_POST['age'])
        || isset($_POST['email'])
        || isset($_POST['gender'])
        || isset($_POST['mclass']));

$fullname = trim($_POST['fullname'] ?? '');
$age = trim($_POST['age'] ?? '');
$email = trim($_POST['email'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$mclass = trim($_POST['mclass'] ?? '');

// Xác định giới tính (khớp giá trị "1" -> "Nam", "2" -> "Nữ", còn lại -> "Khác" / chưa chọn)
if ($gender === "1") {
    $genderText = "Nam";
} elseif ($gender === "2") {
    $genderText = "Nữ";
} elseif ($gender !== "") {
    $genderText = "Khác";
} else {
    $genderText = "Chưa chọn";
}
?>

<main class="container my-5">
    <!-- 1. Thiết kế Form -->
    <section class="mb-5 shadow p-4 bg-white rounded mx-auto" style="max-width: 500px;">
        <h2 class="h4 mb-4">Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                       value="<?= htmlspecialchars($fullname) ?>" required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" min="1" max="120"
                       value="<?= htmlspecialchars($age) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <!-- Radio: Giới tính -->
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderNam" value="1"
                        <?= ($gender === "1") ? "checked" : "" ?> required>
                    <label class="form-check-label" for="genderNam">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderNu" value="2"
                        <?= ($gender === "2") ? "checked" : "" ?>>
                    <label class="form-check-label" for="genderNu">Nữ</label>
                </div>
            </div>

            <!-- Select: Lớp -->
            <div class="mb-4">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="" <?= ($mclass === "") ? "selected" : "" ?> disabled>-- Chọn lớp --</option>
                    <option value="CĐ Công nghệ thông tin 24A" <?= ($mclass === "CĐ Công nghệ thông tin 24A") ? "selected" : "" ?>>CĐ Công nghệ thông tin 24A</option>
                    <option value="CĐ Công nghệ thông tin 24B" <?= ($mclass === "CĐ Công nghệ thông tin 24B") ? "selected" : "" ?>>CĐ Công nghệ thông tin 24B</option>
                    <option value="CĐ Khoa học máy tính 24A" <?= ($mclass === "CĐ Khoa học máy tính 24A") ? "selected" : "" ?>>CĐ Khoa học máy tính 24A</option>
                </select>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <!-- 2. Nhận và hiển thị dữ liệu bằng Bootstrap 5 Card và Table -->
    <?php if ($hasSubmitted): ?>
        <section class="mx-auto" style="max-width: 700px;">
            <div class="card mt-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Thông tin đã nhập
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 200px;">Họ và tên</th>
                                <td><?= htmlspecialchars($fullname) ?></td>
                            </tr>
                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($age) ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email) ?></td>
                            </tr>
                            <tr>
                                <th>Giới tính</th>
                                <td><?= htmlspecialchars($genderText) ?></td>
                            </tr>
                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($mclass) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>