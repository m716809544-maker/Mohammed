<?php
require "config/database.php";
checkAdmin();
$result = mysqli_query($con, "SELECT * FROM users ORDER BY id");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة المستخدمين</title>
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
    <?php if (isset($_GET["saved"])) { ?><div class="msg">تم حفظ المستخدم.</div><?php } ?>
    <?php if (isset($_GET["deleted"])) { ?><div class="msg">تم حذف المستخدم.</div><?php } ?>
    <section class="panel">
      <h2>المستخدمون (<?php echo mysqli_num_rows($result); ?>)</h2>
      <table>
        <tr><th>#</th><th>اسم المستخدم</th><th>نوع الحساب</th><th>إجراء</th></tr>
        <?php while ($user = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $user["id"]; ?></td>
          <td><?php echo htmlspecialchars($user["username"]); ?></td>
          <td><?php echo $user["account_type"]; ?></td>
          <td>
            <?php if ($user["id"] != $_SESSION["user_id"]) { ?>
            <form method="post" action="user_delete.php" onsubmit="return confirm('هل تريد حذف هذا المستخدم؟')" style="margin:0">
              <input type="hidden" name="id" value="<?php echo $user["id"]; ?>">
              <button type="submit" class="btn red" style="margin:0;padding:7px 14px">حذف</button>
            </form>
            <?php } ?>
          </td>
        </tr>
        <?php } ?>
      </table>
      <a class="btn" href="user_form.php">إضافة مستخدم جديد</a>
    </section>
  </main>
</div>
</body>
</html>
