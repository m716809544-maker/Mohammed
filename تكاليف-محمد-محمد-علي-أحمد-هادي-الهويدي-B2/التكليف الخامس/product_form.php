<?php
require "config/database.php";
checkAdmin();
$id = 0;
$name = "";
$price = "";
$discount = 0;
$imageName = "";
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $result = mysqli_query($con, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
    if ($product) {
        $name = $product["product_name"];
        $price = $product["price"];
        $discount = $product["coupon_discount"];
        $imageName = $product["image"];
    }
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, trim($_POST["product_name"]));
    $price = floatval($_POST["price"]);
    $discount = floatval($_POST["coupon_discount"]);
    $remaining = $price - $discount;
    if ($name == "" || $price < 0 || $discount < 0 || $discount > $price) {
        $error = "أدخل اسم المنتج والسعر وكوبون الخصم بشكل صحيح.";
    }
    if ($error == "" && $_FILES["image"]["name"] != "") {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        if ($ext != "jpg" && $ext != "jpeg" && $ext != "png" && $ext != "gif") {
            $error = "الصورة يجب أن تكون JPG أو PNG أو GIF.";
        } else {
            $imageName = time() . "." . $ext;
            move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $imageName);
        }
    }
    if ($error == "") {
        $imageName = mysqli_real_escape_string($con, $imageName);
        if ($id > 0) {
            $sql = "UPDATE products SET product_name = '$name', price = $price, coupon_discount = $discount, remaining_amount = $remaining, image = '$imageName' WHERE id = $id";
        } else {
            $sql = "INSERT INTO products (product_name, price, coupon_discount, remaining_amount, image) VALUES ('$name', $price, $discount, $remaining, '$imageName')";
        }
        mysqli_query($con, $sql);
        header("Location: products.php?saved=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title><?php echo $id > 0 ? "تعديل منتج" : "إضافة منتج"; ?></title>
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
      <h2><?php echo $id > 0 ? "تعديل منتج" : "إضافة منتج"; ?></h2>
      <?php if ($error != "") { ?><div class="err"><?php echo $error; ?></div><?php } ?>
      <form method="post" enctype="multipart/form-data">
        <label>اسم المنتج</label>
        <input type="text" name="product_name" required value="<?php echo htmlspecialchars($name); ?>">
        <label>سعر المنتج</label>
        <input type="number" name="price" id="price" step="0.01" min="0" required value="<?php echo $price; ?>" oninput="updateRemaining()">
        <label>كوبون الخصم</label>
        <input type="number" name="coupon_discount" id="discount" step="0.01" min="0" required value="<?php echo $discount; ?>" oninput="updateRemaining()">
        <label>المبلغ المتبقي</label>
        <input type="number" id="remaining" readonly>
        <label>صورة المنتج</label>
        <?php if ($imageName != "") { ?><p><img class="mini" src="uploads/<?php echo htmlspecialchars($imageName); ?>" alt=""></p><?php } ?>
        <input type="file" name="image" accept="image/*">
        <button type="submit"><?php echo $id > 0 ? "تحديث" : "حفظ"; ?></button>
        <a class="btn dark" href="products.php">عودة</a>
      </form>
    </section>
  </main>
</div>
<script>
function updateRemaining() {
  var price = parseFloat(document.getElementById("price").value) || 0;
  var discount = parseFloat(document.getElementById("discount").value) || 0;
  document.getElementById("remaining").value = (price - discount).toFixed(2);
}
updateRemaining();
</script>
</body>
</html>
