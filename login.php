<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
<script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
<link rel="stylesheet" href="css/style.css">

<div class="register service-form container mt-4">
    <div class="service-header">
        <h2>Login</h2>
        <a href="index.php" class="add-new-btn">Home</a>
    </div>
    <form action="" method="post">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" class="send-btn">Login</button>
    </form>
</div>
<?php
    if(isset($_POST['name']) && isset($_POST['password'])){
        $name = $_POST['name'];
        $password = $_POST['password'];
        $con = mysqli_connect("localhost", "root", "", "userdemo");
        if(mysqli_connect_errno()){
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }
        $phpdbtable = "SELECT * FROM shop_register WHERE email='$email' AND password='$password'";
        $result = mysqli_query($con, $phpdbtable);
        if(mysqli_num_rows($result) === 1){
            echo '<script type="text/javascript">'; 
            echo 'alert("Login Successfully");'; 
            echo 'window.location.href = "index.php";';
            echo '</script>';
        } else{
            echo '<script type="text/javascript">'; 
            echo 'alert("Login Failed");'; 
            echo '</script>' . mysqli_error($con);
        }
        mysqli_close($con);
    }
?>

