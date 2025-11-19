<?php
$page_title = "Update halls | Online hall Booking System";
include './Dashboard-nav.php';
if (isset($_POST['update_hall_btn'])) {
    $id = $_POST['hall_id'];
    $name = $_POST['hall_name'];
    $address = $_POST['hall_address'];
    $price = $_POST['hall_price'];
    $description = $_POST['hall_description'];
    $hallImage = $_POST['hall_image_id'];

    //Image 
    $image = $_FILES['imageupload']['name'];
    $temp = explode(".", $_FILES["imageupload"]["name"]);
    $newfilename = round(microtime(true)) . '.' . end($temp);

    $imageInsert = "INSERT INTO images (name)
    VALUES ('$newfilename')";
    $resImage = mysqli_query($connection, $imageInsert);

    if (copy($_FILES['imageupload']['tmp_name'], "../Includes/uploads/" . $newfilename)) {

        $findNewhallImage = "SELECT * FROM images WHERE name = '" . $newfilename . "' LIMIT 1";
        $hallImage = mysqli_query($connection, $findNewhallImage);
        $hallImageResults = mysqli_fetch_assoc($hallImage);

    } else {
        echo '<script> alert("erroe occured in image upload"); </script>';
    }



    $sql = "UPDATE halls SET name = '" . $name . "', address = '" . $address . "', description = '" . $description . "' , price = '" . $price . "', image = '" . $hallImageResults["id"] . "'
    WHERE id='" . $id . "'";
    $result = mysqli_query($connection, $sql);
    if ($result) {
        // echo '<script> alert("Data Updated"); </script>';

        echo '<div class="alert alert-success alert-dismissible fade show mt-2 p-1" role="alert">
        <p class="p-2"><b>Success!</b><i> hall.</i> is Updated</p>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
            </div>';
        // header("Location: ./halls.php");
        echo '<script>
            setTimeout(function(){
                var url = "./halls.php";
                $(location).attr("href",url);
            }, 3000);
 
 
            </script>';

    } else {
        // echo '<script> alert("Error Occured"); </script>';
        echo '<div class="alert alert-danger alert-dismissible fade show mt-2 p-1" role="alert">
        <p class="p-2"><b>ERROR!</b> Somehow an <i>Error </i> occured.</p>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
        
        </div>';
    }
}
?>
<!-- Page content holder -->
<div class="page-content p-5" id="content">
    <!-- Toggle button -->
    <button id="sidebarCollapse" type="button" class="btn btn-dark bg-dark rounded-pill shadow-sm px-4 mb-4"><i
            class="fa fa-bars mr-2"></i><small class="text-uppercase font-weight-bold">Toggle</small></button>

    <!-- content -->
    <h1 class="display-4 text-white">Update halls</h1>
    <div id="carbon-block"></div>

    <div class="separator"></div>
    <div class="row text-white">
        <div class="col-lg-12">
            <div class="container-fluid">
                <div class="row">
                    <div class="card p-0 m-0 col ">
                        <div class="card-header bg-dark text-white">
                            Update hall
                        </div>
                        <div class="card-body text-dark">
                            <?php
                            //Update
                            if (isset($_GET['edit_id'])) {
                                $editId = $_GET['edit_id'];
                                $sql = "SELECT * FROM halls WHERE  id = '" . $editId . "'";
                                $result = mysqli_query($connection, $sql);
                                while ($num = mysqli_fetch_assoc($result)) {

                                    ?>
                                    <form action="hall-update.php" method="post" id="EdithallMondal"
                                        enctype="multipart/form-data">
                                        <input class="form-control" type="hidden" name="hall_id" id="hall_id"
                                            value="<?php echo $num['id']; ?>">
                                        <label for="hall_name">Enter hall Name</label>
                                        <input class="form-control" type="text" name="hall_name" id="hall_name"
                                            value="<?php echo $num['name']; ?>">
                                        <label for="hall_address">Enter hall Address</label>
                                        <input class="form-control" type="text" name="hall_address" id="hall_address"
                                            value="<?php echo $num['address']; ?>">
                                        <label for="hall_description">Enter hall Description</label>
                                        <input class="form-control" type="text" name="hall_description" id="hall_description"
                                            value="<?php echo $num['description']; ?>">
                                        <label for="hall_price">Enter hall Price</label>
                                        <input class="form-control" type="number" name="hall_price" id="hall_price"
                                            value="<?php echo $num['price']; ?>">
                                        <input type="hidden" name="hall_image_id" value="<?php echo $num['image']; ?>">
                                        <input type="hidden" name="size" value="1000000">
                                        <input type="file" class="form-control" name="imageupload" class="form-group" required>
                                        <button id="update_hall_btn" name="update_hall_btn" type="submit"
                                            class="btn btn-outline-dark form-control mt-2">Update</button>
                                    </form>

                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- End content -->