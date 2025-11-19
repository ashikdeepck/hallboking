<?php
$page_title = "Manage halls | Online hall Booking System";
include './Dashboard-nav.php';
//Find Current user
$logedin_vendor = $_SESSION["vendorid"];

//Insert New hall
if (isset($_POST['add_hall_btn'])) {
    $vname = mysqli_real_escape_string($connection, $_POST['hall_name']);
    $vaddress = mysqli_real_escape_string($connection, $_POST['hall_address']);
    $vprice = mysqli_real_escape_string($connection, $_POST['hall_price']);
    $vDescription = mysqli_real_escape_string($connection, $_POST['hall_description']);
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
        // $UpdatehallImageId = "UPDATE halls SET image = '".$hallImageResults['id']."' WHERE name = $vname";
        // $UpdatehallImage = mysqli_query($connection, $UpdatehallImageId);

        // echo '<script> alert("no error"); </script>';
    } else {
        echo '<script> alert("erroe occured in image upload"); </script>';
    }
    $sql = "INSERT INTO halls (name, address, price, vendor_id, description, image) VALUES
    ('$vname', '$vaddress', '$vprice', ' $logedin_vendor', '$vDescription', '" . $hallImageResults["id"] . "')";
    $result = mysqli_query($connection, $sql);
    if ($result) {

        // echo '<script> alert("Data Uploaded"); </script>';
        echo '<div class="alert alert-success alert-dismissible fade show mt-2 p-1" role="alert">
        <p class="p-2"><b>Success!</b><i> hall.</i> is added</p>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
            </div>';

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

// Delete hall
if (isset($_GET['delete_id'])) {
    $hall_id = $_GET['delete_id'];
    $sql = "DELETE FROM halls WHERE id= '" . $hall_id . "'";
    $result = mysqli_query($connection, $sql);
    if ($result) {
        echo '<script> alert("Record Deleted"); </script>';
    } else {
        echo '<script> alert("Error Occured"); </script>';
    }
}

?>
<!-- Page content holder -->
<div class="page-content p-5" id="content">
    <!-- Toggle button -->
    <button id="sidebarCollapse" type="button" class="btn btn-dark bg-dark rounded-pill shadow-sm px-4 mb-4"><i
            class="fa fa-bars mr-2"></i><small class="text-uppercase font-weight-bold">Toggle</small></button>

    <!-- content -->
    <h1 class="display-4 text-white">Manage halls</h1>
    <div id="carbon-block"></div>

    <div class="separator"></div>
    <div class="row text-white">
        <div class="col-lg-12">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-10 offset-1">
                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <a class="text-white" href="" data-toggle="modal" data-target="#AddhallMondal">[Add New
                                    hall]</a>
                            </div>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Actions</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //Show halls
                                    $sql = "SELECT * FROM halls WHERE vendor_id = '" . $logedin_vendor . "'";
                                    $result = mysqli_query($connection, $sql);

                                    $sr = 1;
                                    while ($num = mysqli_fetch_assoc($result)) {
                                        //test 2    
                                        $sql2 = "SELECT status.id, status.name FROM status RIGHT JOIN halls ON halls.hall_status= status.id WHERE halls.id = '" . $num["id"] . "' ";
                                        $res = mysqli_query($connection, $sql2);
                                        $status = mysqli_fetch_assoc($res);
                                        ?>
                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td><?php echo $num['name']; ?></td>
                                            <td><?php echo $num['address']; ?></td>
                                            <td><?php echo $num['description']; ?></td>
                                            <td><?php echo $num['price']; ?></td>
                                            <td>
                                                <a href="./hall-update.php?edit_id=<?php echo $num['id']; ?>">Edit</a>
                                                <a name="deletehall" id="deletehall" type="submit"
                                                    href="./halls.php?delete_id=<?php echo $num['id']; ?>"
                                                    onclick="return confirm('Do you really want to Delete ?');">Delete</a>
                                            </td>
                                            <td><?php echo $status['name']; ?></td>
                                        </tr>
                                        <?php
                                        $sr++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End content -->

    <!-- Add hall Modal -->
    <div class="modal fade" id="AddhallMondal" tabindex="-1" role="dialog" aria-labelledby="AddhallMondal"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="ChangePasswordModalLabel">Add New hall</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="text-white" aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="halls.php" method="post" id="AddhallMondal" enctype="multipart/form-data">
                        <!-- <input class="form-control" type="hidden" name="user_id" id="user_id"> -->
                        <label for="hall_name">Enter hall Name</label>
                        <input class="form-control" type="text" name="hall_name" id="hall_name">
                        <label for="hall_address">Enter hall Address</label>
                        <input class="form-control" type="text" name="hall_address" id="hall_address">
                        <label for="hall_price">Enter hall Price</label>
                        <input class="form-control" type="text" name="hall_price" id="hall_price">
                        <label for="hall_description">Enter hall Description</label>
                        <input class="form-control" type="text" name="hall_description" id="hall_description">
                        <input type="hidden" name="size" value="1000000">
                        <input type="file" class="form-control" name="imageupload" class="form-group" required>
                        <button id="add_hall_btn" name="add_hall_btn" type="submit"
                            class="btn btn-outline-dark form-control mt-2">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- END Add hall Modal -->