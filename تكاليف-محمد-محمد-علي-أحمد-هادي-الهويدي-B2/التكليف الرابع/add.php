<?php
require "db.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = mysqli_real_escape_string($con, trim($_POST["full_name"]));
    $academic = mysqli_real_escape_string($con, trim($_POST["academic_number"]));
    $specialty = mysqli_real_escape_string($con, trim($_POST["specialty"]));
    $phone = mysqli_real_escape_string($con, trim($_POST["phone"]));
    $photoName = "";
    if ($fullName == "" || $academic == "" || $specialty == "" || $phone == "") {
        $error = "املأ جميع الحقول.";
    } elseif (!ctype_digit($phone)) {
        $error = "رقم الهاتف أرقام فقط.";
    } else {
        $check = mysqli_query($con, "SELECT id FROM registered_students WHERE academic_number = '$academic'");
        if (mysqli_num_rows($check) > 0) {
            $error = "الرقم الأكاديمي مسجل من قبل.";
        }
    }
    if ($error == "" && $_FILES["photo"]["name"] != "") {
        $ext = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        if ($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
            $error = "الصورة يجب أن تكون JPG أو PNG أو GIF.";
        } else {
            $photoName = time() . "." . $ext;
            move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $photoName);
        }
    }
    if ($error == "") {
        $sql = "INSERT INTO registered_students (full_name, academic_number, specialty, phone, photo) VALUES ('$fullName', '$academic', '$specialty', '$phone', '$photoName')";
        mysqli_query($con, $sql);
        header("Location: index.php?added=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل طالب جديد</title>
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
    <section class="panel">
      <h2>تسجيل طالب جديد</h2>
      <?php if ($error != "") { ?><div class="err"><?php echo $error; ?></div><?php } ?>
      <form method="post" enctype="multipart/form-data">
        <label>الاسم الكامل</label>
        <input type="text" name="full_name" required>
        <label>الرقم الأكاديمي</label>
        <input type="text" name="academic_number" required>
        <label>التخصص</label>
        <select name="specialty" required>
          <option value="">اختر التخصص</option>
          <option>تقنية معلومات</option>
          <option>علوم حاسوب</option>
          <option>نظم معلومات</option>
          <option>هندسة برمجيات</option>
          <option>أمن سيبراني</option>
        </select>
        <label>رقم الهاتف</label>
        <input type="text" name="phone" required>
        <label>الصورة الشخصية</label>
        <input type="file" name="photo" accept="image/*">
        <button type="submit">حفظ</button>
        <a class="btn dark" href="index.php">عودة</a>
      </form>
    </section>
  </main>
</div>
</body>
</html>
