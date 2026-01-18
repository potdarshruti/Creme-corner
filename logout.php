<?php   
session_start();
if(isset($_POST['name'])) {
    unset($_SESSION['name']);
    
    session_destroy();
    header("Location: index.php");
}

?>