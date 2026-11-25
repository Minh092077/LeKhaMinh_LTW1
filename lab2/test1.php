<?php
$menus = ["Trang chủ", "Tin tức", "Liên hệ", "Giới thiệu"];
$subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
$students = [
    [
        "id" => "SV001",
        "name" => "Nguyễn Văn An",
        "gender" => "Nam",
        "class" => "CNTT1"
    ],
    [
        "id" => "SV002",
        "name" => "Trần Thị Bình",
        "gender" => "Nữ",
        "class" => "CNTT2"
    ],
    [
        "id" => "SV001",
        "name" => "Nguyễn Văn An",
        "gender" => "Nam",
        "class" => "CNTT1"
    ],
    [
        "id" => "SV002",
        "name" => "Trần Thị Bình",
        "gender" => "Nữ",
        "class" => "CNTT2"
    ],
];
    $faculties = [
    "Công nghệ thông tin",
    "Quản trị kinh doanh",
    "Kế toán",
    "Ngôn ngữ Anh"
    ];
    $classes = [
    "A1" => "CNTT1",
    "A2" => "CNTT2",
    "A3" => "CNTT3",
    "A4" => "CNTT4"
    ];
    $genders = ["Nam", "Nữ", "Khác"];
    $hobbies = [
    "LT" => "Lập trình",
    "DS" => "Đọc sách",
    "AN" => "Âm nhạc",
    "DL" => "Du lịch",
    "TT" => "Thể thao"
    ];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        nav {
            background: rgb(4, 40, 94);
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li{
            flex: 1;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            display: block;
            padding: 15px;
            text-align: center;
        }

        nav ul li:hover {
            background: #084298;
        }

        body {
            padding: 20px;
        }

        .s1 {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s1 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .s1 ul {
            list-style: none;
        }

        .s1 li {
            padding: 12px;
            margin-bottom: 10px;
            background: #e7f1ff;
            border-left: 5px solid #0d6efd;
            border-radius: 5px;
            transition: .3s;
        }

        .s1 li:hover {
            background: #cfe2ff;
            transform: translateX(5px);
        }

        .s2 table {
            width: 100%;
            border-collapse: collapse;
        }

        .s2 th,
        .s2 td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .s2 th {
            background-color: #0d6efd;
            color: white;
        }

        .s2 tbody tr:nth-child(odd) {
            background-color: #f5f6f7;
        }

        .s2 tbody tr:hover {
            background-color: #d9e7fa;
        }
    </style>
    <title></title>
</head>

<body>
    <nav>
        <ul>
            <?php foreach ($menus as $menus) { ?>
                <li>
                    <a href="#"><?= $menus ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>

    <section class="s1">
        <h3>danh sach ngon ngu su dung mon hoc </h3>
        <ul>
            <?php
            foreach ($subjects as $subject) {
                echo "<li>$subject</li>";
            }
            ?>
        </ul>
    </section>
    <section class="s2">
        <h3>danh sach sinh vien</h3>
        <table>
            <tr>
                <th>STT</th>
                <th>Ma sinh vien</th>
                <th>ho va ten</th>
                <th>gioi tinh</th>
                <th>lop</th>
            </tr>
            <?php foreach ($students as $index => $student) { ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $student["id"] ?></td>
                    <td><?= $student["name"] ?></td>
                    <td><?= $student["gender"] ?></td>
                    <td><?= $student["class"] ?></td>
                </tr>

            <?php } ?>
        </table>
    </section>
        <section class="s3">
    <h3>ĐĂNG KÝ THÔNG TIN SINH
    VIÊN</h3>
    <form action="#" method="post">
    <div>
    <label>Họ và tên</label>
    <input type="text" name ="name "placeholder="nhap ho va ten">
    </div>
    <div>
    <label>Khoa</label>
    <select name="faculty">
    <?php foreach ($faculties as $faculty) { ?>
    <option><?= $faculty ?></option>
    <?php } ?>
</select>
    </div>
    <div>
    <label>Lớp</label>
   <?php foreach ($genders as $gender) { ?>
<label>
<input type="radio" name="gender"
value="<?= $gender ?>">
<?= $gender ?>
</label>
<?php } ?>
</select>
    </div>
    <div>
    <label>Giới tính</label>
    <?php foreach ($genders as $gender) { ?>
<label>
<input type="radio" name="gender"
value="<?= $gender ?>">
<?= $gender ?>
</label>
<?php } ?>
    </div>
    <div>
    <label>Sở thích</label>
    <?php foreach ($hobbies as $key => $hobby) { ?>
<label>
<input type="checkbox" name="hobbies[]"
value="<?= $key ?>">
<?= $hobby ?>
</label>
<?php } ?>
    </div>
    <div>
<button type="submit"name="submit"></button>
<button type="reset">lam moi</button>
    </div>
    </form>
    </section>
</body>

</html>