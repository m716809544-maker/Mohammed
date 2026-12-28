<?php
require "config/database.php";
checkAdmin();
if (isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $result = mysqli_query($con, "SELECT image FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
    if ($product && $product["image"] != "" && file_exists("uploads/" . $product["image"])) {
        unlink("uploads/" . $product["image"]);
    }
    mysqli_query($con, "DELETE FROM products WHERE id = $id");
}
header("Location: products.php?deleted=1");
exit;
