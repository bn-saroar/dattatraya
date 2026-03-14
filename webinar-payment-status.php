<?php
session_start();
include "common_link.php";
if (isset($_SESSION['toPaymentStatus']) && $_SESSION['toPaymentStatus'] == 1) {
    unset($_SESSION['toPaymentStatus']);
    //   include "head.php";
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

    $meeting_title = $_SESSION['meeting_title'];
    unset($_SESSION['meeting_title']);

    $meeting_link = $_SESSION['meeting_link'];
    unset($_SESSION['meeting_link']);

    $meeting_date = $_SESSION['meeting_date'];
    unset($_SESSION['meeting_date']);

    $meeting_time = $_SESSION['meeting_time'];
    unset($_SESSION['meeting_time']);

    $duration = $_SESSION['duration'];
    unset($_SESSION['duration']);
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
    <link rel="stylesheet" href="css/payment-status.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Webinar Payment Status</title>
    <style>
        /*.join-webinar-btn {
            background-color: #299e21;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .join-webinar-btn:hover {
            background-color: #23801b;
            color: white;
            transform: translateY(-2px);
        }*/

        .webinar-instructions {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #071c8b !important;
            margin-top: 10px;
        }

        .reminder-block {
            background-color: #ffffff;
            padding: 15px;
            border-radius: 20px;
            margin: 20px 20px 0;
        }

        .reminder-block p {
            color: #000000 !important;
        }

        .reminder-text {
            font-size: 16px !important;
            font-weight: 600 !important;
        }

        .calendar-options {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .calendar-btn {
            background-color: #24A1DE;
            color: white;
            padding: 7px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .calendar-btn:hover {
            background-color: #1d85b8;
            color: white;
            transform: translateY(-2px);
        }
    </style>
    <script>
        function formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        window.onload = function() {
            var transactionId = "<?php echo $transactionId; ?>";
            var amount = "<?php echo $amount; ?>";
            var meeting_title = "<?php echo $meeting_title; ?>";
            var meeting_link = "<?php echo $meeting_link; ?>";
            var meeting_date = "<?php echo $meeting_date; ?>";
            var meeting_time = "<?php echo $meeting_time; ?>";
            var duration = "<?php echo $duration; ?>";

            document.getElementById("transaction-id").innerText = transactionId;
            document.getElementById("amount").innerText = amount;
            document.getElementById("meeting-title").innerText = meeting_title;
            document.getElementById("meeting-date").innerText = meeting_date;
            document.getElementById("meeting-time").innerText = meeting_time;
            document.getElementById("duration").innerText = duration;

            // Set the meeting link href
            document.getElementById("meeting-link-btn").href = meeting_link;
        };
    </script>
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
                    <p>₹<span id="amount"></span></p>
                    <div class="id-check">
                        <p class="mb-3"><i class="fas fa-receipt" aria-hidden="true"></i>Transaction Id: <span
                                id="transaction-id"></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="purchase-details">
            <div class="pur-container container">
                <div class="pack-data">
                    <p>Webinar: <span id="meeting-title"></span></p>
                    <p>Date: <span id="meeting-date"></span></p>
                    <p>Time: <span id="meeting-time"></span></p>
                    <p>Duration: <span id="duration"></span></p>
                    <hr style="border-bottom: 1px solid #fff; opacity: 1;">
                    <div class="meeting-link-container" style="margin-top: 20px;">
                        <!--<p>Join Webinar</p>
                        <div class="mt-3 mb-4">
                            <a id="meeting-link-btn" href="#" target="_blank" class="join-webinar-btn">
                                <i class="fa fa-video-camera" aria-hidden="true"></i> Join Webinar
                            </a>
                        </div>-->
                        <p class="webinar-instructions">Your Registration for the above Meeting / Webinar has been successfully Completed. The Joining link has been sent to your registered Email Id. Please click the link in order to join the Meeting / Webinar at the scheduled Date & Time.</p>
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