<?php
// 1. Sử dụng trim() để loại bỏ khoảng trắng ở đầu và cuối chuỗi
$strTrim = "   Lap trinh web PHP va MySQL   ";
echo "<h3>1. trim()</h3>";
echo "Goc: [" . $strTrim . "]<br>";
echo "Sau trim(): [" . trim($strTrim) . "]<br>";

// 2. Loại bỏ khoảng trắng bên trái (ltrim) và bên phải (rtrim)
$strLR = "   Lap trinh web PHP va MySQL   ";
echo "<h3>2. ltrim() va rtrim()</h3>";
echo "Goc: [" . $strLR . "]<br>";
echo "Sau ltrim(): [" . ltrim($strLR) . "]<br>";
echo "Sau rtrim(): [" . rtrim($strLR) . "]<br>";

// 3. Cắt chuỗi với substr() (chuỗi > 30 ký tự)
$strSub = "Lap trinh web 1 voi PHP va MySQL thuc hanh Lab 1";
echo "<h3>3. substr()</h3>";
echo "Chuoi goc: " . $strSub . "<br>";
echo "10 ky tu dau: " . substr($strSub, 0, 10) . "<br>";
echo "Tu ky tu thu 5 den het chuoi: " . substr($strSub, 4) . "<br>";

// 4. Thay thế chuỗi với str_replace() (chuỗi > 30 ký tự)
$strRep = "Hoc lap trinh PHP co ban cung voi giao vien tren lop";
echo "<h3>4. str_replace()</h3>";
echo "Chuoi goc: " . $strRep . "<br>";
echo "Sau thay the: " . str_replace("PHP co ban", "MySQL nang cao", $strRep) . "<br>";
?>