<?php
    include "db.php";
    $id = $_GET['id'];
    mysqli_query($con, "DELETE FROM services WHERE id=$id");
    header("Location: service_list.php");
    exit;
?>
