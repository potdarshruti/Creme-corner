<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Cake Shop Services</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
    <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container mt-4">
        <div class="service-header">
            <h2>Our Cake Collection</h2>
            <div class="service-header-buttons">
                <a href="add_service.php" class="add-new-btn">+ Add New Cake</a>
                <a href="index.php" class="add-new-btn">Home</a>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cake Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $result = mysqli_query($con, "SELECT * FROM services");
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['serv_name'] ?></td>
                    <td><?= $row['serv_desc'] ?></td>
                    <td>₹<?= $row['serv_price'] ?></td>
                    <td>
                        <img src="uploads/<?php echo $row['serv_image']; ?>" width="60" height="60" class="service-img">
                    </td>
                    <td>
                        <div class="action-buttons " style="display: flex; gap: 5px;">
                            <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm send-btn">Edit</a>
                            <a href="delete_service.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm send-btn" onclick="return confirm('Are you sure?')" style="background-color: white; ">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
