<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "mohammed_store_db");
if (!$con) {
    die("تعذر الاتصال بقاعدة البيانات.");
}
mysqli_set_charset($con, "utf8mb4");
function checkLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}
function checkAdmin() {
    checkLogin();
    if ($_SESSION["account_type"] != "admin") {
        header("Location: index.php");
        exit;
    }
}
