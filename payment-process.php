<?php
session_start();
//print_r($_SESSION);
if (isset($_SESSION['permision_for_status']) && $_SESSION['permision_for_status'] == 1) {
    unset($_SESSION['permision_for_status']);
    $_SESSION['permision_for_status_ctrl'] = 1;

    if (isset($_SESSION['link_user'])) {
        $user_id = $_SESSION['link_user'];
        unset($_SESSION['link_user']);
    } elseif (isset($_SESSION['user'])) {
        $user_id = $_SESSION['user'];
    } else {
        header("Location: index");
        exit();
    }

    $txn_id = $_SESSION['txnId'];
} else {
    header("Location: index");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .payment-container {
            max-width: 500px;
            padding: 30px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .loading-spinner {
            width: 4rem;
            height: 4rem;
            border: 0.5rem solid #e9ecef;
            border-top: 0.5rem solid #007bff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .processing-header {
            font-size: 1.75rem;
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .processing-text {
            font-size: 1rem;
            color: #6c757d;
            margin-top: 10px;
        }

        .info-text {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 20px;
        }

        .brand-logo img {
            width: 150px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="payment-container text-center">
            <div class="brand-logo">
                <img src="images/logo.png" alt="Brand Logo">
            </div>
            <div class="loading-spinner mx-auto"></div>
            <div class="processing-header">Processing Your Payment</div>
            <div class="processing-text">Please do not refresh or leave this page. Your payment is being confirmed.</div>
            <div class="info-text">This may take a few moments. Thank you for your patience!</div>
        </div>
    </div>

    <!-- 1. jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- 2. Bootstrap 5 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 3. SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
    <script>
        $(document).ready(function() {
            let ajaxCallCount = 0;
			const maxAjaxCalls = 20;

			const paymentCheckInterval = setInterval(checkPaymentStatus, 3000);

			function checkPaymentStatus() {
				if (ajaxCallCount >= maxAjaxCalls) {
					clearInterval(paymentCheckInterval);
					Swal.fire({
						title: 'Payment Status Timeout',
						text: 'We could not confirm your payment status at this time. You will be redirected to the Home Page.',
						icon: 'warning',
						confirmButtonText: 'OK',
						allowOutsideClick: false
					}).then(() => {
						window.location.href = 'index';
					});
					return;
				}

				ajaxCallCount++;

				$.ajax({
					url: 'payment-status-check',
					type: 'POST',
					data: {
						user_id: '<?php echo $user_id ?>',
						txn_id: '<?php echo $txn_id ?>'
					},
					success: function(response) {
						try {
							const result = JSON.parse(response);
							if (result.status) {
								if (result.paymentStatus) {
									clearInterval(paymentCheckInterval);
									window.location.href = result.path;
								} else {
									clearInterval(paymentCheckInterval);
									Swal.fire({
										title: 'Payment Failed',
										text: 'Your payment could not be processed. Please try again later.',
										icon: 'error',
										confirmButtonText: 'OK',
										allowOutsideClick: false
									}).then(() => {
										window.location.href = 'index';
									});
								}
							}
						} catch (e) {
							console.error("Error parsing JSON response:", response);
						}
					},
					error: function() {
						console.error("Error checking payment status.");
					}
				});
			}
        });
    </script>
</body>

</html>