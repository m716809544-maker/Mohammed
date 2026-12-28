<?php
require "config/database.php";
checkAdmin();
$productsResult = mysqli_query($con, "SELECT COUNT(*) AS total FROM products");
$productsRow = mysqli_fetch_assoc($productsResult);
$usersResult = mysqli_query($con, "SELECT COUNT(*) AS total FROM users");
$usersRow = mysqli_fetch_assoc($usersResult);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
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
      <h2>لوحة تحكم المتجر</h2>
      <p>عدد المنتجات: <?php echo $productsRow["total"]; ?> — عدد المستخدمين: <?php echo $usersRow["total"]; ?></p>
      <a class="btn" href="product_form.php">إضافة منتج</a>
      <a class="btn dark" href="users.php">إدارة المستخدمين</a>
      <a class="btn dark" href="index.php">عرض المنتجات</a>
    </section>
  </main>
</div>
</body>
</html>
