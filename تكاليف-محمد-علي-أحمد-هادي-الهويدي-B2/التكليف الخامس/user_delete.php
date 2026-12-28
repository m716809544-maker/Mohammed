<?php
require "config/database.php";
checkAdmin();
if (isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    if ($id != $_SESSION["user_id"]) {
        mysqli_query($con, "DELETE FROM users WHERE id = $id");
    }
}
header("Location: users.php?deleted=1");
exit;
