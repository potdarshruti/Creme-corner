<?php
    include "db.php";
    $id = $_GET['id'];
    $result = mysqli_query($con, "SELECT * FROM services WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Cake</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
    <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="service-form container mt-4 register">
        <h4>Edit Cake Details</h4>
        <form method="POST" action="update_service.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="form-group">
                <label>Cake Name</label>
                <input type="text" name="name" class="form-control" value="<?= $row['serv_name'] ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="desc" class="form-control" required><?= $row['serv_desc'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="text" name="price" class="form-control" value="<?= $row['serv_price'] ?>" required>
            </div>
            <div class="form-group" style="display:flex; gap:30px; align-items:center;">
                <div>
                    <label>Current Image</label><br>
                    <img src="uploads/<?php echo $row['serv_image']; ?>" width="80" class="img-thumbnail">
                    <input type="hidden" name="old_image" value="<?php echo $row['serv_image']; ?>">

                </div>
                <div>
                    <label>Change Image</label>
                    <input type="file" name="image" class="form-control">
                    <input type="hidden" name="old_image" value="<?php echo $row['serv_image']; ?>">
                </div>
            </div>
            <button class="btn btn-primary send-btn">Update Cake</button>
            <a href="service_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
