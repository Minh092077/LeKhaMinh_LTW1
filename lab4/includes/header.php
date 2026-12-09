<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="student_index1.php">Navbar scroll</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">
                <li class="nav-item">
                    <a class="nav-link active" href="student_index1.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="student_add.php">Liên kết 1</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Liên kết 2
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="student_index1.php">Danh sách sinh viên</a></li>
                        <li><a class="dropdown-item" href="student_add.php">Thêm sinh viên</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled">Liên kết 3</a>
                </li>
            </ul>
        </div>
    </div>
</nav>