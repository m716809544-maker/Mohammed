<?php
require "db.php";
if (isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $result = mysqli_query($con, "SELECT photo FROM registered_students WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
    if ($row && $row["photo"] != "" && file_exists("uploads/" . $row["photo"])) {
        unlink("uploads/" . $row["photo"]);
    }
    mysqli_query($con, "DELETE FROM registered_students WHERE id = $id");
}
header("Location: index.php?deleted=1");
exit;
