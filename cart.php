<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id']) && $_POST['plan_id'] != '' && $_SESSION['user']) {
    include "common_link.php";

    $_SESSION['buy_plan'] = '1';

    $planId = $_POST['plan_id'];

    $user_id = $_SESSION['user'];

    $encPlanId = encrypt($planId);

    $data['userId'] = $user_id;
    $data['planId'] = $planId;

    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("fetch_plan_purchase_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);
    $returnData = json_decode($decryptHttp, true);
    //echo $decryptHttp;
    if (!isset($returnData['planData']) || !isset($returnData['userData']) || !isset($returnData['configData'])) {
        header("Location: index");

        exit();
    }

    $planData = $returnData['planData'];
    $userData = $returnData['userData'];
    $configData = $returnData['configData'];
    $couponData = isset($returnData['couponData']) ? $returnData['couponData'] : null;



    $kycBefore = $configData['KYC_Before'];
    $TnCBefore = $configData['TnC_Before'];

    $destinationPage = '';

    $gstVal = 0;

    if ($planData['GST_Applied'] == 1) {
        $gstPercent = $planData['GST_Percent'] / 100;
        $gstVal = $planData['Discounted_Price'] * $gstPercent;
    }

    // $extraText = '';
    // $extraClass = '';

    $TnC_Status = $userData['TnC_Agreed'];

    $kyc_uploaded = $userData['Kyc_Uploaded'];
    $kra_verified = $userData['KRA_Verified'];
    $kra_attempt = $userData['KRA_Attemped'];

    // if ($TnC_Status == 0) {
    //  $extraText = " and agree to perform Adhaar Based E-Sign on the respective document.";
    //  $extraClass = "d-flex";
    // }

    if ($kycBefore == 1 && ($kyc_uploaded == 0 || $kra_verified == 0)) {
        $destinationPage = 'kra-kyc';
        $btnText = "Proceed to KYC";
    } elseif ($TnCBefore == 1 && $TnC_Status == 0) {
        $destinationPage = 'accept-terms-and-conditions';
        $btnText = "Proceed to Terms and Conditions";
    } else {
        $btnText = "Proceed to Pay";
        $destinationPage = 'buyPlan';
    }
} else {
    header("Location: index");
    // print_r($_SERVER);
    exit();
}
?>
<!-- background-color: #dbdeb8;
    color: #000000; -->
<!DOCTYPE html>
<html lang="en"> 

<head>
    <?php include 'head.php' ?>
  <title>My Cart</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
 <style>
.coupon-btn {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #f8f9fa;
    border: 1px solid #ccc;
    margin-bottom: 8px;
    cursor: pointer;
    text-align: left;
    font-size: 14px;
    transition: background 0.3s;
}

.coupon-btn:hover {
    background-color: #e2e6ea;
}

.coupon-input-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.coupon-input-wrapper input {
    flex: 1;
    padding: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    min-width: 0;
}

.coupon-input-wrapper button {
    white-space: nowrap;
}

@media (max-width: 480px) {
    .coupon-input-wrapper {
        flex-direction: column;
        gap: 5px;
    }
    .coupon-input-wrapper button {
        width: 100% !important;
    }
}
</style>

</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->

    <!--=======cart-body=======-->
    <section class="maincart-body" id="cart">
        <div class="container">
            <h2>my cart</h2>
            <div class="row">
                <div class="col-lg-8">
                    <div class="details-one">
                        <div class="subs-head">
                            <h2>subscription details</h2>
                        </div>
                        <div class="program-details">
                            <div class="left-text">
                                <h5>Program name: </h5>

                            </div>
                            <div class="right-text">
                                <h5><?php echo ($planData['Program_Name']); ?></h5>
                            </div>
                        </div>
                        <div class="program-details">
                            <div class="left-text">
                                <h5>Duration:</h5>
                            </div>
                            <div class="right-text">
                                <h5><?php echo ($planData['Display_Duration']); ?></h5>
                            </div>
                        </div>
                    </div>
                    <div class="details-two">
                        <div class="subs-head">
                            <h2>personal details</h2>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <p>Name</p>
                                <input type="text" class="form-control" disabled value="<?php echo ($userData['Subscriber_Name']); ?>" id="z-name" readonly>
                            </div>
                            <div class="col-lg-6">
                                <p>Phone</p>
                                <input type="text" class="form-control" disabled id="z-number" value="<?php echo ($userData['Contact_No']); ?>" readonly>
                            </div>
                        </div>
                        <div class="big-row row">
                            <div class="col-lg-12">
                                <p>Email</p>
                                <input type="text" class="form-control" disabled value="<?php echo ($userData['Email_ID']); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="details">
                        <div class="details-body">
                            <div class="de-head">
                                <h3>payment details</h3>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="fs-pay">Plan Validity:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 id="plan-duration"><?php echo ($planData['Display_Duration']); ?></h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="fs-pay">Plan Cost:</h5>
                                </div>
                                <div class="validity-right">
                                    
                                    <h5 class="fs-pay" id="plan-cost"><span style="text-decoration:line-through">&#8377;<?php echo ($planData['Actual_Price']); ?></span> &#8377;<?php echo ($planData['Discounted_Price']); ?></h5>
                                </div>
                            </div>
                            <div class="valid" id='discount-amount-section' style="display: none;">
                                <div class="validity-left">
                                    <h5 class="pay-amount">Coupon Discount:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 id="plan-discount" style="color: green; font-weight: 600;"></h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="pay-amount">GST:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 id="gst-amount">&#8377;<?php echo number_format($gstVal, 2); ?></h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="pay-amount"><b>Payable Amount:</b></h5>
                                </div>
                                <div class="validity-right">
                                    <b id="final-amount">&#8377;<?php echo floor($planData['Discounted_Price'] + $gstVal); ?></b>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 id="coupon-label" class="pay-cupon" style="cursor: pointer;">Have A Coupon?</h5>
                                </div>
                                <div class="validity-right">
                                    <h5></h5>
                                </div>
                            </div>
                        	<small style="margin-left:10px" id="coupon_message"></small>
                        </div>
                        <div class="address">
                            <div class="proceedpay">
                                <a href="#" class="button">
                                    <button class="btn-cart" type="button" data-bs-toggle="modal" data-bs-target="#termsModal" id="payButton"><?php echo $btnText ?></button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  
<!-- Coupon List Modal -->
<div class="modal fade" id="couponListModal" tabindex="-1" aria-labelledby="couponListLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header" style="background-color: #033190; color: white; position: relative;">
                <h5 class="modal-title" id="couponListLabel">Apply Coupon</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 20px; cursor: pointer;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <div class="mb-3">
                  <?php if (!empty($couponData)) { ?>
                      <?php foreach ($couponData as $coupon) { ?>
                          <div class="coupon-btn" data-code="<?php echo $coupon['Coupon_Code']; ?>">
                              <?php echo $coupon['Coupon_Code']; ?> - 
                              <span class="text-success"><?php echo $coupon['Discount_Percent']; ?>% Off</span>
                          </div>
                  	<?php } ?>
                  <?php } else { ?>
                      <p class="text-danger">No available coupons.</p>
                  <?php } ?>
              </div>

                <!-- Coupon Code Input -->
                <div class="coupon-input-wrapper">
                    <input type="text" class="" id="coupon_code" placeholder="Enter coupon code">
                    <button type="button" class="btn-cart aply-btn" id="coupon-apply">Apply</button>
                </div>
            </div>
        </div>
    </div>
</div>


    <!--=======cart-body=======-->
  	<!-- Hidden Inputs for Plan ID and Program ID -->
    <input type="hidden" id="hidden-plan-id" value="<?php echo encrypt($planData['Plan_ID']); ?>">
    <input type="hidden" id="hidden-program-id" value="<?php echo encrypt($planData['Program_ID']); ?>">

    <form id="purchase-form" action="<?php echo $destinationPage ?>" method="post">
        <input type="hidden" name="secret" id="secret">
        <input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo ($user_id); ?>">
        <input type="hidden" name="plan_id" value="<?php echo ($planData['Plan_ID']); ?>">
        <input type="hidden" name="coupon_code" id="hidden-coupon-code" value="">
    </form>
    <!--=======footer start=======-->
    <?php include 'footer.php' ?>
    <!--=======footer end=======-->

    <!--======= js =======-->
    
    <!-- ------------------------------jquery cdn---------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- ----------------------------bootstrap js cdn--------------------- -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  	<!-- ------------------------------custom JS---------------- -->
    <script type="text/javascript" src="app_js/cart.js"></script>
     <!------- header scroll strat ------->
<script>
window.addEventListener('scroll', function () {
  const elements = [
    '.navbar',
    '.btn-header',
    '.btn-contact',
    '.responsive-button'
  ];

  elements.forEach(selector => {
    const el = document.querySelector(selector);
    if (!el) return; // skip if not found

    if (window.scrollY > 25) {
      el.classList.add('scrolled');
    } else {
      el.classList.remove('scrolled');
    }
  });
});
</script>


<!------- header scroll end ------->
</body>

</html>
<?php
mysqli_close($con);  
?>