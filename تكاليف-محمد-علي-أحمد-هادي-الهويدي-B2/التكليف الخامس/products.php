<?php
require "config/database.php";
checkAdmin();
$result = mysqli_query($con, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة المنتجات</title>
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
    <?php if (isset($_GET["saved"])) { ?><div class="msg">تم حفظ المنتج.</div><?php } ?>
    <?php if (isset($_GET["deleted"])) { ?><div class="msg">تم حذف المنتج.</div><?php } ?>
    <section class="panel">
      <h2>منتجات المتجر (<?php echo mysqli_num_rows($result); ?>)</h2>
      <table>
        <tr><th>الصورة</th><th>اسم المنتج</th><th>السعر</th><th>كوبون الخصم</th><th>المبلغ المتبقي</th><th>إجراءات</th></tr>
        <?php while ($product = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php if ($product["image"] != "") { ?><img class="mini" src="uploads/<?php echo htmlspecialchars($product["image"]); ?>" alt=""><?php } else { ?>📱<?php } ?></td>
          <td><?php echo htmlspecialchars($product["product_name"]); ?></td>
          <td><?php echo $product["price"]; ?></td>
          <td><?php echo $product["coupon_discount"]; ?></td>
          <td><?php echo $product["remaining_amount"]; ?></td>
          <td>
            <a class="btn dark" style="margin:0;padding:7px 14px" href="product_form.php?id=<?php echo $product["id"]; ?>">تعديل</a>
            <form method="post" action="product_delete.php" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')" style="display:inline">
              <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
              <button type="submit" class="btn red" style="margin:0;padding:7px 14px">حذف</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>
      <a class="btn" href="product_form.php">إضافة منتج جديد</a>
    </section>
  </main>
</div>
</body>
</html>
