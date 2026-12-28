<?php
require "db.php";
$message = "";
$error = "";
if (isset($_POST["add_student"])) {
    $name = mysqli_real_escape_string($con, trim($_POST["student_name"]));
    $grade = mysqli_real_escape_string($con, trim($_POST["grade_level"]));
    $section = mysqli_real_escape_string($con, trim($_POST["section"]));
    $average = floatval($_POST["average"]);
    if ($name == "" || $grade == "" || $section == "") {
        $error = "املأ جميع الحقول.";
    } elseif ($average < 0 || $average > 100) {
        $error = "المعدل بين 0 و 100.";
    } else {
        $sql = "INSERT INTO students (student_name, grade_level, section, average) VALUES ('$name', '$grade', '$section', $average)";
        mysqli_query($con, $sql);
        $message = "تمت إضافة الطالب.";
    }
}
if (isset($_POST["delete_id"])) {
    $id = intval($_POST["delete_id"]);
    mysqli_query($con, "DELETE FROM students WHERE id = $id");
    $message = "تم حذف الطالب.";
}
$result = mysqli_query($con, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>سجل الطلاب</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
  <aside>
    <h1>سجل الطلاب</h1>
    <p class="sub">محمد محمد علي أحمد هادي الهويدي<br>المجموعة B2 — المدرس: أيمن قمحان</p>
    <nav><a href="index.php">قائمة الطلاب</a></nav>
  </aside>
  <main>
    <?php if ($message != "") { ?><div class="msg"><?php echo $message; ?></div><?php } ?>
    <?php if ($error != "") { ?><div class="err"><?php echo $error; ?></div><?php } ?>
    <section class="panel">
      <h2>إضافة طالب</h2>
      <form method="post">
        <label>اسم الطالب</label>
        <input type="text" name="student_name" required>
        <label>الصف</label>
        <input type="text" name="grade_level" required>
        <label>الشعبة</label>
        <input type="text" name="section" required>
        <label>المعدل</label>
        <input type="number" name="average" step="0.01" min="0" max="100" required>
        <button type="submit" name="add_student">إضافة الطالب</button>
      </form>
    </section>
    <section class="panel">
      <h2>الطلاب المسجلون (<?php echo mysqli_num_rows($result); ?>)</h2>
      <table>
        <tr><th>#</th><th>الاسم</th><th>الصف</th><th>الشعبة</th><th>المعدل</th><th>إجراء</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row["id"]; ?></td>
          <td><?php echo htmlspecialchars($row["student_name"]); ?></td>
          <td><?php echo htmlspecialchars($row["grade_level"]); ?></td>
          <td><?php echo htmlspecialchars($row["section"]); ?></td>
          <td><?php echo $row["average"]; ?></td>
          <td>
            <form method="post" onsubmit="return confirm('هل تريد حذف هذا الطالب؟')" style="margin:0">
              <input type="hidden" name="delete_id" value="<?php echo $row["id"]; ?>">
              <button type="submit" class="btn red" style="margin:0;padding:7px 14px">حذف</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>
    </section>
  </main>
</div>
</body>
</html>
