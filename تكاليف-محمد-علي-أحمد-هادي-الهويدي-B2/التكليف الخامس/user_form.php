<?php
require "config/database.php";
checkAdmin();
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, trim($_POST["username"]));
    $password = mysqli_real_escape_string($con, $_POST["password"]);
    $accountType = $_POST["account_type"];
    if ($username == "" || $password == "") {
        $error = "أدخل اسم المستخدم وكلمة السر.";
    } elseif ($accountType != "admin" && $accountType != "enduser") {
        $error = "نوع الحساب غير صحيح.";
    } else {
        $check = mysqli_query($con, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "اسم المستخدم موجود من قبل.";
        } else {
            $sql = "INSERT INTO users (username, password, account_type) VALUES ('$username', '$password', '$accountType')";
            mysqli_query($con, $sql);
            header("Location: users.php?saved=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة مستخدم</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="layout">
  <aside>
    <h1>لوحة التحكم</h1>
    <p class="sub">متجر الإلكترونيات<br>أهلًا <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
    <nav>
      <a href="admin.php">الرئيسية</a>
      <a href="product_form.php">إضافة منتج</a>
      <a href="products.php">إدارة المنتجات</a>
      <a href="users.php">إدارة المستخدمين</a>
      <a href="index.php">عرض منتجات المحل</a>
      <a href="logout.php">تسجيل خروج</a>
    </nav>
  </aside>
  <main>
    <section class="panel">
      <h2>إضافة مستخدم</h2>
      <?php if ($error != "") { ?><div class="err"><?php echo $error; ?></div><?php } ?>
      <form method="post">
        <label>اسم المستخدم</label>
        <input type="text" name="username" required>
        <label>كلمة السر</label>
        <input type="password" name="password" required>
        <label>نوع الحساب</label>
        <select name="account_type" size="2">
          <option value="admin">admin</option>
          <option value="enduser" selected>enduser</option>
        </select>
        <button type="submit">حفظ</button>
        <a class="btn dark" href="users.php">عودة</a>
      </form>
    </section>
  </main>
</div>
</body>
</html>
