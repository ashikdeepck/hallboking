<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
	integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ775/rfEZC4xlfp4x0xIM+B07jRMp8y+JvX" crossorigin="anonymous">
<?php
session_start();
if (empty($_SESSION['vendorname'])) {
	session_write_close();
	include "Header.php";
	return;
}
session_write_close();

$page_title = "Dashboard | Online hall Booking System";
include './Dashboard-nav.php';

?>

<!-- Page content holder -->
<div class="page-content p-5" id="content">
	<!-- Toggle button -->
	<button id="sidebarCollapse" type="button" class="btn btn-dark bg-dark rounded-pill shadow-sm px-4 mb-4"><i
			class="fa fa-bars mr-2"></i><small class="text-uppercase font-weight-bold">Toggle</small></button>

	<!-- Demo content -->
	<h1 class="display-4 text-white">Dashboard</h1>
	<div id="carbon-block"></div>

	<p class="lead text-white mb-0">Everything at a glanace. <i class="fa fa-smile-o" aria-hidden="true"></i></p>
	<div class="separator"></div>
	<div class="container-fluid">
	</div>
	<div class="row text-white">
		<div class="col-3  card bg-danger">
			<p>Order Requests</p>
			<p><i class="fa fa-cart-plus fa-2x" aria-hidden="true"></i><span class="float-right">11</span></p>
		</div>
		<div class=" col-4 p-2 px-2 card bg-info">
			<p>Orders Confirms</p>
			<p><i class="fa fa-cart-plus fa-2x" aria-hidden="true"></i><span class="float-right">30</span></p>
		</div>
		<div class=" col-4 p-2 px-2 card bg-success">
			<p>Total halls</p>
			<p><i class="fa fa-cart-plus fa-2x" aria-hidden="true"></i><span class="float-right">5</span></p>
		</div>


	</div>
</div>


<!-- End content -->