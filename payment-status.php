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
    //exit();
}

//print_r($_SESSION);

if (isset($_SESSION['transaction_id'])) {
    $transactionId = $_SESSION['transaction_id'];
     unset($_SESSION['transaction_id']);

    $amount = $_SESSION['amount'];
     unset($_SESSION['amount']);

    $validity = $_SESSION['validity'];
     unset($_SESSION['validity']);

    $programName = $_SESSION['program_name'];
     unset($_SESSION['program_name']);

    $expiryDate = $_SESSION['expiry_date'];
     unset($_SESSION['expiry_date']);

    $subsCode = '';
    if (isset($_SESSION['subsCode'])) {
        $subsCode = $_SESSION['subsCode'];
         unset($_SESSION['subsCode']);
    }

    $codeExpireDate = '';
    if (isset($_SESSION['codeExpireDate'])) {
        $codeExpireDate = $_SESSION['codeExpireDate'];
        unset($_SESSION['codeExpireDate']);
    }
  
  	$subscriptionBotId = '';
    if (isset($_SESSION['bot'])) {
        $subscriptionBotId = $TG_url . $_SESSION['bot'];
        unset($_SESSION['bot']);
    }
  
  	$kycLink = '';
  	if (isset($_SESSION['link'])) {
        $kycLink = $_SESSION['link'];
        unset($_SESSION['link']);
    }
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
    <title>Payment Status</title>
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
            var validity = "<?php echo $validity; ?>";
            var programName = "<?php echo $programName; ?>";
            var expiryDate = "<?php echo $expiryDate; ?>";
            var subsCode = "<?php echo $subsCode; ?>";
            var codeExpireDate = "<?php echo $codeExpireDate; ?>";
          	var kycLink = "<?php echo $kycLink; ?>";

            document.getElementById("transaction-id").innerText = transactionId;
            document.getElementById("amount").innerText = amount;
            document.getElementById("validity").innerText = validity;
            document.getElementById("program-name").innerText = programName;

            const expiryDateElement = document.createElement('p');
            expiryDateElement.innerText = `Plan will be Expired on: ${expiryDate}`;
            document.getElementById("validity").parentNode.appendChild(expiryDateElement);

            if (subsCode && subsCode != '' && codeExpireDate && codeExpireDate != '') {
                document.getElementById("subscription-code").innerText = subsCode;
                document.getElementById("code-expiry-date").innerText = codeExpireDate;
                document.querySelector(".sub-code").style.display = 'block';
            } else {
                document.querySelector(".sub-code").style.display = 'none';
                document.querySelector(".msg").style.display = 'none';
            }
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
       <!-- Complete KYC Button added here -->
      <?php
        if(!empty($kycLink)) {
            ?>
            <div class="kyc-button mt-4">
              <a href="<?php echo $kycLink ?>" id="complete-kyc-btn"><button style="background: #26a57d;
                color: #fff; padding: 10px 15px; border-radius: 7px;" class="responsive-button">Complete Your KYC Now</button></a>
            </div>
      <?php } ?>
    </div>
    <div class="purchase-details">
        <div class="pur-container container">
            <div class="pack-data">
                <p>program: <span id="program-name"></span></p>
                <p>validity: <span id="validity"></span></p>
                <hr style="border-bottom: 1px solid #fff; opacity: 1;">
                <div class="customer-sub-code sub-code">
                    <p>Your Subscription Code</p>
                    <div class="cd-cp">
                        <p class="sub-code">
                            <span id="subscription-code"></span>
                        </p>
                    </div>
                    <p class="expire-code">Subscription Code Valid Till: <span id="code-expiry-date"></span>
                    </p>
                </div>
                <div class="msg sub-code">
                    <div class="container">
                        <a class="msg-span" href="<?php echo $subscriptionBotId ?>?start=<?php echo $subsCode; ?>"><i class="fa-brands fa-telegram"></i> Get Telegram Channel Link</a>
                        <p class="mt-3">Please click on the button above to open the subscription window on Telegram and get the channel joining link. If the joining link does not generate automatically then copy and paste the above subscription code into the Telegram subscription window to get the Channel joining link.</p>
                    </div>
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
        // var overlay = $('<div id="overlay"><img id="loader" src="ajax-loader.gif" alt="Loading..."><div>Processing Payment, Please Wait...</div></div>');
        function copyToClipboard() {
            const copyText = document.getElementById("subscription-code").textContent;
            navigator.clipboard.writeText(copyText).then(() => {
                Swal.fire({
                    title: "Copied!",
                    text: "Subscription code copied to clipboard!",
                    icon: "success"
                });

            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        }

        window.addEventListener('scroll', function() {
            let navbar = document.querySelector('.navbar');
            if (window.scrollY > 25) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
  <style>
    .kyc-button {
        text-align: center;
        margin-top: 20px;
    }

    .btn-primary {
        background-color: #299e21;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        display: inline-block;
    }

    .btn-primary:hover {
        background-color: #23801b;
        text-decoration: none;
        color: white;
    }
  </style>

</body>
<?php mysqli_close($con); ?>
</html>