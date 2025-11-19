<?php session_start();
include '../Includes/db_connect.php';


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ775/rfEZC4xlfp4x0xIM+B07jRMp8y+JvX" crossorigin="anonymous"> -->

  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../Includes/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../Includes/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../Includes/css/style.css">

  <title>Home</title>
</head>

<body id="Top">

  <!-- Login Modal -->
  <!-- always open the modal -->
  <div class="modal fade" id="LoginModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="LoginModalLabel" aria-hidden="false">
    <div class="modal-dialog" role="document">
      <div class="modal-content shadow-lg">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="LoginModalLabel">Log-in</h5>
          <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"> -->
          <!-- <span aria-hidden="true">&times;</span> -->
          </button>
        </div>
        <div class="modal-body">
          <form action="./Login.php" method="post">
            <label for="vendor_email">Email: </label>
            <input class="form-control" type="email" name="vendor_email" id="vendor_email" required>
            <label for="vendor_pwd">Password</label>
            <input class="form-control" type="password" name="vendor_pwd" id="vendor_pwd" required>
            <button type="submit" class="btn btn-outline-success form-control mt-2">Log-in</button>
            <p>New vendor <b><a id="register-btn" href="./Register.html" data-toggle="modal"
                  data-target="#RegisterModal">Register</a></b> Here.</p>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Register Modal -->
  <div class="modal  fade" id="RegisterModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="RegisterModalLabel" aria-hidden="false">
    <div class="modal-dialog" role="document">
      <div class="modal-content shadow-lg">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="RegisterModalLabel">Register</h5>
          <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"> -->
          <!-- <span aria-hidden="true">&times;</span> -->
          </button>
        </div>
        <div class="modal-body">
          <form action="./Register.php" method="post">
            <label for="vendor_name">Name: </label>
            <input class="form-control" type="text" name="vendor_name" id="vendor_name" required>
            <label for="vendor_email">Email: </label>
            <input class="form-control" type="email" name="vendor_email" id="vendor_email" required>
            <label for="vendor_pwd">Password</label>
            <input class="form-control" type="password" name="vendor_pwd" id="vendor_pwd" required>
            <label for="vendor_dob">Date of Birth</label>
            <input class="form-control" type="date" name="vendor_dob" id="vendor_dob" required>

            <button type="submit" class="btn btn-outline-success form-control mt-2">Register</button>
            <p>Already Have An Account <b><a id="login-btn" data-toggle="modal" data-target="#LoginModal"
                  href="./Login.html">Log-In</a></b> Here.</p>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- navbar -->
  <!-- <nav class="navbar navbar-expand-sm navbar-light bg-light">
    <a class="navbar-brand" href="#">ohbs</a>
    <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId"
      aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavId">
      <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
        <li class="nav-item active">
          <a class="nav-link" href="./Index.php">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./Bookings.php">Bookings</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./Halls.php">Halls</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./About.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./Contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./Vendors.php">Vendors</a>
        </li>
      </ul>
      <?php
      if (!empty($_SESSION['vendorname'])) {
        ?>
        <ul class="navbar-nav mt-2 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link dropdown-toggle" href="#" id="dropdownId" data-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false" style="list-style: none;">
              <?php
              echo $_SESSION["vendorname"];
              ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownId">
              <a class="dropdown-item" href="./Dashboard.php">Dashboard</a>
              <a class="dropdown-item" href="./Settings.php">Settings</a>
              <a class="dropdown-item text-danger" href="./Logout.php">Logout</a>
            </div>
          </li>
        </ul>
        <?php
      } else {
        echo '<button type="button" class="btn btn-outline-success" data-toggle="modal" data-target="#LoginModal">Log-in</button>';
      }
      ?>
    </div>
  </nav> -->

  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
      // Show login modal on load
      $('#LoginModal').modal('show');

      // Optional: if you want to show register modal instead:
      // $('#RegisterModal').modal('show');
    });

  </script>