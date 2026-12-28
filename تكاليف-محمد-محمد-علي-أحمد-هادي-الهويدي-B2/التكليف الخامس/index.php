<?php
require "config/database.php";
checkLogin();
$result = mysqli_query($con, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>منتجات المحل</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <h1>منتجات متجر الإلكترونيات</h1>
  <div>
    <span>أهلًا <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    <?php if ($_SESSION["account_type"] == "admin") { ?><a class="btn dark" href="admin.php">لوحة التحكم</a><?php } ?>
    <a class="btn" href="logout.php">تسجيل خروج</a>
  </div>
</header>
<div class="wrap">
  <div class="grid">
    <?php while ($product = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
      <div class="thumb">
        <?php if ($product["image"] != "") { ?>
          <img src="uploads/<?php echo htmlspecialchars($product["image"]); ?>" alt="">
        <?php } else { ?>📱<?php } ?>
      </div>
      <h3><?php echo htmlspecialchars($product["product_name"]); ?></h3>
      <p><span class="old"><?php echo $product["price"]; ?></span>
      <span class="price"><?php echo $product["remaining_amount"]; ?> ريال</span></p>
      <p class="small">كوبون الخصم: <?php echo $product["coupon_discount"]; ?> ريال</p>
    </div>
    <?php } ?>
  </div>
</div>
</body>
</html>
