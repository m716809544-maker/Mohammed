<?php
require "db.php";
$result = mysqli_query($con, "SELECT * FROM registered_students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الطلاب المسجلون</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
  <aside>
    <h1>تسجيل الطلاب</h1>
    <p class="sub">محمد محمد علي أحمد هادي الهويدي<br>المجموعة B2 — المدرس: أيمن قمحان</p>
    <nav>
      <a href="index.php">الطلاب المسجلون</a>
      <a href="add.php">تسجيل طالب جديد</a>
    </nav>
  </aside>
  <main>
    <?php if (isset($_GET["added"])) { ?><div class="msg">تم تسجيل الطالب.</div><?php } ?>
    <?php if (isset($_GET["deleted"])) { ?><div class="msg">تم حذف الطالب.</div><?php } ?>
    <section class="panel">
      <h2>الطلاب المسجلون (<?php echo mysqli_num_rows($result); ?>)</h2>
      <table>
        <tr><th>الصورة</th><th>الاسم</th><th>الرقم الأكاديمي</th><th>التخصص</th><th>الهاتف</th><th>إجراء</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td>
            <?php if ($row["photo"] != "") { ?>
              <img class="mini" src="uploads/<?php echo htmlspecialchars($row["photo"]); ?>" alt="صورة الطالب">
            <?php } else { ?>🎓<?php } ?>
          </td>
          <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
          <td><?php echo htmlspecialchars($row["academic_number"]); ?></td>
          <td><?php echo htmlspecialchars($row["specialty"]); ?></td>
          <td><?php echo htmlspecialchars($row["phone"]); ?></td>
          <td>
            <form method="post" action="delete.php" onsubmit="return confirm('هل تريد حذف هذا الطالب؟')" style="margin:0">
              <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
              <button type="submit" class="btn red" style="margin:0;padding:7px 14px">حذف</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>
      <a class="btn" href="add.php">تسجيل طالب جديد</a>
    </section>
  </main>
</div>
</body>
</html>
