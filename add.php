<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    $con = mysqli_connect("localhost","root","","userdemo");
    if(!$con){
        die("DB Error");
    }
    $name  = $_POST['name'];
    $desc  = $_POST['desc'];
    $price = $_POST['price'];
    if(!is_numeric($price)){
        echo json_encode(['status'=>'error','msg'=>'Price must be number']);
        exit;
    }
    $file = $_FILES['imageUpload'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];
    if(!in_array($ext,$allowed)){
        echo json_encode(['status'=>'error','msg'=>'Invalid image']);
        exit;
    }
    if(!is_dir('uploads')){
        mkdir('uploads',0777,true);
    }
    $newName = time().'_'.$file['name'];
    move_uploaded_file($file['tmp_name'],'uploads/'.$newName);
    $sql = "INSERT INTO services (serv_name, serv_desc, serv_price, serv_image)
            VALUES ('$name','$desc','$price','$newName')";
    if(mysqli_query($con,$sql)){
        echo json_encode(['status'=>'success']);
    }
    else{
        echo json_encode(['status'=>'error','msg'=>mysqli_error($con)]);
    }
    mysqli_close($con);
?>
