<?php
$page_title = "Manage Requests | Online hall Booking System";
include './Dashboard-nav.php';

// Fetch current vendor info
$logedin_vendor = $_SESSION["vendorid"];
$find = "SELECT * FROM vendors WHERE id = '" . $logedin_vendor . "' LIMIT 1 ";
$res = mysqli_query($connection, $find);
$vendor = mysqli_fetch_assoc($res);

// Handle Delete (Reject Booking)
if (isset($_GET['delete_id'])) {
    $booking_id = $_GET['delete_id'];
    $sql = "DELETE FROM hall_bookings WHERE id = '$booking_id'";
    $result = mysqli_query($connection, $sql);
    echo $result ? "<script>alert('Booking Rejected');</script>" : "<script>alert('Error rejecting booking');</script>";
}

// Handle Approve Booking
if (isset($_GET['approve_id'])) {
    $booking_id = $_GET['approve_id'];
    $sql = "UPDATE hall_bookings SET status = 2 WHERE id = '$booking_id'";
    $result = mysqli_query($connection, $sql);
    echo $result ? "<script>alert('Booking Approved');</script>" : "<script>alert('Error approving booking');</script>";
}
if (isset($_GET['reject_id'])) {
    $booking_id = $_GET['reject_id'];
    $sql = "UPDATE hall_bookings SET status = 3 WHERE id = '$booking_id'";
    $result = mysqli_query($connection, $sql);
    echo $result ? "<script>alert('Booking Approved');</script>" : "<script>alert('Error approving booking');</script>";
}
?>

<!-- Page Content -->
<div class="page-content p-5" id="content">
    <!-- Toggle Button -->
    <button id="sidebarCollapse" type="button" class="btn btn-dark bg-dark rounded-pill shadow-sm px-4 mb-4">
        <i class="fa fa-bars mr-2"></i>
        <small class="text-uppercase font-weight-bold">Toggle</small>
    </button>

    <!-- Page Heading -->
    <h1 class="display-4 text-white">Manage Requests</h1>
    <div class="separator"></div>

    <div class="row text-white">
        <div class="col-lg-12">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header bg-dark text-white">New Booking Requests</div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sr#</th>
                                <th>Details</th>
                                <th>Date</th>
                                <th>hall</th>
                                <th>Client</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $vendor_id = $vendor['id'];
                            $sql = "SELECT * FROM hall_bookings WHERE vendor_id = '$vendor_id' ORDER BY id DESC";
                            $result = mysqli_query($connection, $sql);

                            while ($booking = mysqli_fetch_assoc($result)) {
                                // Get status name
                                $statusQ = mysqli_query($connection, "SELECT name FROM status WHERE id = '{$booking['status']}'");
                                $status = mysqli_fetch_assoc($statusQ)['name'] ?? 'Pending';

                                // Get hall name
                                $hallQ = mysqli_query($connection, "SELECT name FROM halls WHERE id = '{$booking['hall_id']}'");
                                $hall = mysqli_fetch_assoc($hallQ)['name'] ?? 'Unknown';

                                // Get client name
                                $clientQ = mysqli_query($connection, "SELECT name FROM users WHERE id = '{$booking['client_id']}'");
                                $client = mysqli_fetch_assoc($clientQ)['name'] ?? 'Unknown';
                                ?>
                                <tr>
                                    <td><?= $booking['id']; ?></td>
                                    <td><?= $booking['details']; ?></td>
                                    <td><?= $booking['date']; ?></td>
                                    <td><?= $hall; ?></td>
                                    <td><?= $client; ?></td>
                                    <td><?= $status; ?></td>
                                    <td class="d-flex  ">
                                        <?php if ($status !== 'Approved' && $status !== 'Rejected') { ?>
                                            <a class="btn mx-1 btn-success fw-bold btn-sm"
                                                href="?approve_id=<?= $booking['id']; ?>"
                                                onclick="return confirm('Approve this booking?');">Approve</a>
                                            <a class="btn mx-1 btn-warning fw-bold btn-sm"
                                                href="?reject_id=<?= $booking['id']; ?>"
                                                onclick="return confirm('Reject this booking?');">Reject</a>
                                            <a class="btn mx-1 btn-danger fw-bold btn-sm"
                                                href="?delete_id=<?= $booking['id']; ?>"
                                                onclick="return confirm('Reject and delete this booking?');"> <i
                                                    class="fa fa-trash-o" aria-hidden="true"></i>
                                            </a>
                                        <?php } elseif ($status === 'Approved') { ?>
                                            <span class="text-success">Approved</span>
                                        <?php } else { ?>
                                            <span class="text-danger">Rejected</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                            if (mysqli_num_rows($result) === 0) {
                                echo '<tr><td colspan="7" class="text-center">No booking requests found</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>