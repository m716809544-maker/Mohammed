<?php
$con = mysqli_connect("localhost", "root", "", "mohammed_registration_db");
if (!$con) {
    die("تعذر الاتصال بقاعدة البيانات.");
}
mysqli_set_charset($con, "utf8mb4");
