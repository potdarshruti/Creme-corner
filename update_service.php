<?php
    include "db.php";
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $desc  = $_POST['desc'];
    $price = $_POST['price'];
    $old_image = $_POST['old_image'];
    if (!empty($_FILES['image']['name'])) {
        $new_image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($new_image, PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png"];
        if (in_array($ext, $allowed)) {
            move_uploaded_file($tmp, "uploads/".$new_image);
            if (file_exists("uploads/".$old_image)) {
                unlink("uploads/".$old_image);
            }
            $sql = "UPDATE services SET
                    serv_name='$name',
                    serv_desc='$desc',
                    serv_price='$price',
                    serv_image='$new_image'
                    WHERE id=$id";
        }
    } 
    else {
        $sql = "UPDATE services SET
                serv_name='$name',
                serv_desc='$desc',
                serv_price='$price'
                WHERE id=$id";
    }
    mysqli_query($con, $sql);
    header("Location: service_list.php");
    exit;
?>
