<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
<script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
<link rel="stylesheet" href="css/style.css">

<div class="service-form container mt-4">
    <div class="service-header">
        <h2>Add Delicious Service</h2>
        <a href="service_list.php" class="add-new-btn">View Services</a>
    </div>
    <form method="POST" enctype="multipart/form-data" id="serviceform">
        <div class="form-group">
            <label for="name">Service Name:</label>			  
            <input type="text" class="form-control" id="name" name="name" placeholder="Name *" required>
            <label class="text-danger" id="nameErr"></label>
        </div>
        <div class="form-group">
            <label for="desc">Description:</label>			  
            <textarea id="desc" name="desc" class="form-control" rows="3" placeholder="Description *" required></textarea>	   
            <label class="text-danger" id="descErr"></label>
        </div>
        <div class="form-group">
            <label for="price">Price:</label>	
            <input type="text" class="form-control" id="price" name="price" placeholder="Price *" required>
            <label class="text-danger" id="priceErr"></label>		
        </div>	 
        <div class="form-group">
            <label for="imageUpload">Upload Cake Image:</label>
            <input type="file" name="imageUpload" id="imageUpload" accept="image/*" required>
            <label class="text-danger" id="imageErr"></label>
        </div> 		
        <div class="btnform">
            <button type="submit" id="btnSubmit" class="send-btn">Add Service</button>
        </div>
        <div id="service-status" class="mt-3"></div>
    </form>
</div>

<script>
    $(document).ready(function () {
        $("#serviceform").on("submit", function (event) {
            event.preventDefault();
            var data = new FormData($('#serviceform')[0]);
            if($('#name').val().trim()==''){
                document.getElementById("nameErr").innerHTML = "Please provide Name";
                document.getElementById("name").focus();
                return;
            }

            if($('#desc').val().trim()==''){
                document.getElementById("descErr").innerHTML = "Please provide Description";
                document.getElementById("desc").focus();
                return;
            }

            if($('#price').val().trim()==''){
                document.getElementById("priceErr").innerHTML = "Please provide Price";
                document.getElementById("price").focus();
                return;
            }

            if($('#imageUpload').val().trim()==''){
                document.getElementById("imageErr").innerHTML = "Please provide Image";
                document.getElementById("imageUpload").focus();
                return;
            }
            $("#btnSubmit").prop("disabled", true);

            $.ajax({
                type: "POST",
                url: "add.php",
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                success: function(data) {
                    console.log(data);
                    let res;
                    try {
                        res = JSON.parse(data);
                    } catch (e) {
                        alert("Invalid server response");
                        $("#btnSubmit").prop("disabled", false);
                        return;
                    }
                    if (res.status === "success") {
                        alert("Service added successfully");
                        window.location.href = "service_list.php";
                    } else {
                        $("#service-status").removeClass('text-success');
                        $("#service-status").addClass('text-danger');
                        $("#service-status").html(res.msg || "Failed to add service");
                        $("#btnSubmit").prop("disabled", false);
                    }
                },
                error: function() {
                    $("#service-status").removeClass('text-success');
                    $("#service-status").addClass('text-danger');
                    $("#service-status").html("Something went wrong.. Please try again!");
                    $("#btnSubmit").prop("disabled", false);
                }
            });
	    });
    });
</script>

   
