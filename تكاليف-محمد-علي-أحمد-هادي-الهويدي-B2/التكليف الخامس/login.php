<?php
require "config/database.php";
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["account_type"] == "admin") {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, trim($_POST["username"]));
    $password = mysqli_real_escape_string($con, $_POST["password"]);
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($con, $sql);
    $user = mysqli_fetch_assoc($result);
    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["account_type"] = $user["account_type"];
        if ($user["account_type"] == "admin") {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    }
    $error = "اسم المستخدم أو كلمة السر غير صحيحة.";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-box">
  <h1>متجر الإلكترونيات</h1>
  <p class="sub">محمد محمد علي أحمد هادي الهويدي — B2<br>المدرس: أيمن قمحان</p>
  <?php if ($error != "") { ?><div class="err"><?php echo $error; ?></div><?php } ?>
  <form method="post">
    <label>اسم المستخدم</label>
    <input type="text" name="username" required>
    <label>كلمة السر</label>
    <input type="password" name="password" required>
    <button type="submit" style="width:100%">تسجيل الدخول</button>
  </form>
</div>
</body>
</html>
