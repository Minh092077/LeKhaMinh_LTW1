<?php
$pageTitle = "Kiểm tra dữ liệu đầu vào (Validation) - Lab 3";
require_once __DIR__ . "/includes/header.php";

$errors = [];
$fullname = '';
$age = '';
$email = '';
$gender = '';
$mclass = '';
$genderText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $mclass = trim($_POST['mclass'] ?? '');

    // 1. Họ và tên: Không được để trống, ít nhất 5 ký tự
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // 2. Tuổi: Số nguyên từ 18 đến 60
    $ageInt = filter_var($age, FILTER_VALIDATE_INT);
    if ($age === '' || $ageInt === false || $ageInt < 18 || $ageInt > 60) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    // 3. Email: Không được để trống, đúng định dạng Email
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // 4. Giới tính: Bắt buộc chọn giá trị hợp lệ (khớp "1" -> Nam, "2" -> Nữ)
    if (!in_array($gender, ['1', '2'], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    } else {
        $genderText = ($gender === '1') ? 'Nam' : 'Nữ';
    }

    // 5. Lớp: Bắt buộc chọn/nhập giá trị hợp lệ
    if (empty($mclass)) {
        $errors[] = "Lớp không được để trống.";
    }
}
?>

<main class="container my-5">
    <section class="mb-4 shadow p-4 bg-white rounded mx-auto" style="max-width: 540px;">
        <h2 class="h4 mb-4">Thông tin sinh viên (Server-side Validation)</h2>

        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                       value="<?= htmlspecialchars($fullname) ?>" required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age"
                       value="<?= htmlspecialchars($age) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="gender1" value="1"
                           <?= $gender === '1' ? 'checked' : '' ?> required>
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="gender2" value="2"
                           <?= $gender === '2' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <input type="text" class="form-control" id="mclass" name="mclass"
                       value="<?= htmlspecialchars($mclass) ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Gửi</button>
        </form>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <section class="mx-auto" style="max-width: 540px;">
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Thông tin sinh viên hợp lệ</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Họ và tên</th>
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
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
```[cite: 7, 8, 9, 10]

---

## 2. Chạy và kiểm tra kết quả (Mục 5 & 6)

Các bước kiểm tra validation phía server và đẩy code lên GitHub gồm:

* Nhập dữ liệu hợp lệ (ví dụ: tên dài từ 5 ký tự trở lên, tuổi từ `18` đến `60`, email đúng định dạng, chọn giới tính và nhập lớp) để kiểm tra bảng kết quả hiển thị[cite: 8, 9, 10, 11].
* Thử cố tình nhập sai nhiều trường cùng lúc (tên ngắn dưới 5 ký tự, tuổi `15` hoặc `70`, email sai định dạng) để xác nhận khung `alert alert-danger` liệt kê đầy đủ các lỗi[cite: 8, 9, 10, 11].
* Nhấn **F12** -> chọn **Elements**, xóa thuộc tính `required` trên các thẻ `<input>` rồi bấm **Gửi** khi để trống để xác nhận server vẫn bắt lỗi đúng[cite: 11].
* Chạy `git add .`, `git commit -m "add server-side validation for form-post.php"` và `git push` để cập nhật lên GitHub[cite: 11].

Nếu form của bạn đang dùng thẻ `<select>` cho trường **Lớp** thay vì `<input type="text">`, hãy báo danh sách các giá trị lớp hợp lệ để mình cập nhật kiểm tra `in_array()` chặt hơn.