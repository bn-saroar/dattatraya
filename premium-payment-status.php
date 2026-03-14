<?php
session_start();
include "common_link.php";
if (isset($_SESSION['toPaymentStatus']) && $_SESSION['toPaymentStatus'] == 1) {
	unset($_SESSION['toPaymentStatus']);
	$user_id = $_SESSION['user'];
} else {
	mysqli_close($con);
	header("Location: dashboard");
	exit();
}

if (isset($_SESSION['transaction_id'])) {
	$transactionId = $_SESSION['transaction_id'];
	unset($_SESSION['transaction_id']);

	$amount = $_SESSION['amount'];
	unset($_SESSION['amount']);

	$content_title = $_SESSION['content_title'];
	unset($_SESSION['content_title']);

	$access_link = $_SESSION['access_link'];
	unset($_SESSION['access_link']);

	$total_pdfs = $_SESSION['total_pdfs'];
	unset($_SESSION['total_pdfs']);

	$total_videos = $_SESSION['total_videos'];
	unset($_SESSION['total_videos']);

	$total_text = $_SESSION['total_text'];
	unset($_SESSION['total_text']);

	$total_images = $_SESSION['total_images'];
	unset($_SESSION['total_images']);
} else {
	mysqli_close($con);
	echo ' <script>
              window.location.href = "dashboard";
    	</script>
    ';
	exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<?php include 'head.php' ?>
	<link rel="stylesheet" href="css/premium-payment-status.css">
	<link rel="stylesheet" href="css/style.css">
	<title>Premium Content Payment Status</title>
</head>

<body>
	<!-- ---------header----------- -->
	<?php include 'header.php' ?>
	<!-- ---------header----------- -->
	<!-- ----------------------successful payment page starts--------------- -->

	<section class="payment-section success-section">
		<div class="container">
			<div class="successful-pay">
				<div class="check">
					<i class="icon-check fa fa-check-circle" aria-hidden="true"></i>
					<h2 class="mb-3" style="color: #299e21;">Payment Successful</h2>
					<p class="mb-2">₹<span id="amount"><?= $amount ?></span></p>
					<div class="id-check">
						<p class="mb-3"><i class="fas fa-receipt" aria-hidden="true"></i>Transaction Id: <span
								id="transaction-id"><?= $transactionId ?></span></p>
					</div>
				</div>
			</div>
		</div>
		<div class="purchase-details">
			<div class="pur-container container">
				<div class="premium-data">
					<h4>Day Trading vs Swing Trading vs Long-Term Investing</h4>
					<p class="mt-3">Currently you have access to:</p>
					<div class="access-content">
						<?php
						if ($total_images > 0) {
							echo '<div class="accs">
								<i style="color: #4e73df" class="fa-solid fa-image"></i>
								<p>' . $total_images . '</p>
							</div>';
						}
						if ($total_pdfs > 0) {
							echo '<div class="accs">
								<i style="color: #e74c3c" class="fa-solid fa-file-pdf"></i>
								<p>' . $total_pdfs . '</p>
							</div>';
						}
						if ($total_text > 0) {
							echo '<div class="accs">
								<i style="color: #36b9cc" class="fa-solid fa-file-lines"></i>
								<p>' . $total_text . '</p>
							</div>';
						}
						if ($total_videos > 0) {
							echo '<div class="accs">
								<i style="color: #1cc88a" class="fa-solid fa-video"></i>
								<p>' . $total_videos . '</p>
							</div>';
						}
						?>
					</div>
					<div class="go-to">
						<p>Click here to access the content</p>
						<a href="<?= $access_link ?>" target="_blank" id="access-link">
							<button class="btn go-to">Click Here</button>
						</a>
					</div>
					<hr style="border-bottom: 1px solid #fff; opacity: 1;">
					<div class="meeting-link-container" style="margin-top: 20px;">
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ----------------------------footer starts------------------ -->
	<?php include 'footer.php' ?>
	<!-- ------------------------footer ends---------------------------- -->

	<!-- ----------------------------bootstrap js cdn--------------------- -->

	<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
	<script>
		window.addEventListener('scroll', function() {
			let navbar = document.querySelector('.navbar');
			if (window.scrollY > 25) {
				navbar.classList.add('scrolled');
			} else {
				navbar.classList.remove('scrolled');
			}
		});
	</script>

</body>
<?php mysqli_close($con); ?>

</html>