<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentCode = trim($_POST["studentcode"] ?? "");
    $fullName = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "Nam");

    if ($studentCode === "" || $fullName === "") {
        $error = "Vui lòng nhập đầy đủ Mã sinh viên và Họ và tên.";
    } else {
        $student = new Student(
            $studentCode,
            $fullName,
            $phone !== "" ? $phone : null,
            $gender
        );
        if ($studentDAO->insert($student)) {
            header("Location: student_index1.php");
            exit;
        }
        $error = "Thêm sinh viên thất bại.";
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <h2 class="mb-4">Thêm sinh viên</h2>
    <?php if ($error !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentcode" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <select name="gender" class="form-select">
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index1.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>