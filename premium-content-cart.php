<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['page_id']) && $_POST['page_id'] != '' && $_SESSION['user']) {
    include "common_link.php";
    include(__DIR__ . "/common/getSelf.php");

    $getlocal = new getLocal();
    $states = $getlocal->getVal($con, "state_list");
    usort($states, function ($a, $b) {
        $specialStates = ["OTHER TERRITORY", "OTHER COUNTRY"];
        if (in_array($a['State_Name'], $specialStates) && in_array($b['State_Name'], $specialStates)) {
            return 0;
        }
        if (in_array($a['State_Name'], $specialStates)) {
            return 1;
        }
        if (in_array($b['State_Name'], $specialStates)) {
            return -1;
        }
        return strcasecmp($a['State_Name'], $b['State_Name']);
    });

    $_SESSION['buy_plan'] = '1';

    $premiumId = decrypt($_POST['page_id']);

    $user_id = $_SESSION['user'];

    //$encId = encrypt($premiumId);

    $data['userId'] = $user_id;
    $data['id'] = $premiumId;

    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("premiumContent_data_fetch_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);

    $returnData = json_decode($decryptHttp, true);
    //exit();

    $hasPurchased = isset($returnData['premiumData']['has_purchased']) ? $returnData['premiumData']['has_purchased'] : false;
    if (!isset($returnData['premiumData']) || empty($returnData['premiumData']) || $returnData['status'] === false || $hasPurchased) {
        $errorMessage = (!$hasPurchased) ? (isset($returnData['message']) ? $returnData['message'] : 'premium data not found.') : 'You have already purchased this content.';
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <?php include 'head.php' ?>
            <title>Error</title>
            <link rel="stylesheet" href="css/style.css">
            <link rel="stylesheet" href="css/premium-cart.css">
            <style>
                .error-container {
                    text-align: center;
                    padding: 50px 20px;
                    margin: 50px auto;
                    max-width: 600px;
                }

                .error-container h2 {
                    color: #dc3545;
                    margin-bottom: 20px;
                }

                .error-container p {
                    color: #6c757d;
                    margin-bottom: 30px;
                }

                .back-btn {
                    display: inline-block;
                    padding: 10px 20px;
                    background-color: #1bc190;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    transition: background-color 0.3s;
                }

                .back-btn:hover {
                    background-color: #169c76;
                    color: white;
                }
            </style>
        </head>

        <body>
            <?php include 'header.php' ?>
            <div class="error-container">
                <h2>Error</h2>

                <p><?php echo htmlspecialchars($errorMessage); ?></p>
                <a href="index" class="back-btn">Back to Home</a>
            </div>
            <?php include 'footer.php' ?>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        </body>

        </html>
<?php
        mysqli_close($con);
        exit();
    }

    $premiumData = $returnData['premiumData'];
    $userData = $returnData['userData'];
    $couponData = isset($returnData['couponData']) ? $returnData['couponData'] : null;
  
 // echo json_encode($couponData);

    $permanentAddress = isset($userData['Current_Address']) ? $userData['Current_Address'] : '';
    $permanentPincode = isset($userData['Current_Pincode']) ? $userData['Current_Pincode'] : '';
    $permanentState = isset($userData['Current_State']) ? $userData['Current_State'] : '';

    function addressAvailable($permanentAddress, $permanentPincode, $permanentState)
    {
        return !empty($permanentAddress) || !empty($permanentPincode) || !empty($permanentState);
    }

    $addressAvailable = addressAvailable($permanentAddress, $permanentPincode, $permanentState);

    $gstVal = 0;

    if ($premiumData['info']['is_GST'] == 1) {
        $gstPercent = $premiumData['info']['GST'] / 100;
        $gstVal = $premiumData['info']['Discounted_Price'] * $gstPercent;
    }
    $premiumId = $_POST['page_id'];
    $icons = '';

    $pgConfig = getPaymentGateway($con);

    $pgPath = $pgConfig['pgPath'];
    $btnText = "Proceed to Pay";
    $destinationPage = 'controllers/premiumBuy';
    $icons = '<div class="payment-icons" style="margin-top: 10px; display: flex; gap: 10px; justify-content: center; align-items: center;">
                	<img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/upi-payment-icon.svg" alt="UPI" style="width: 30px;">
                	<img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/paytm-icon.svg" alt="Paytm" style="width: 30px;">
                	<img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/phonepe-icon.svg" alt="PhonePe" style="width: 20px;">
                	<img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/google-pay-acceptance-mark-icon.svg" alt="GPay" style="width: 30px;">
                    <img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/master-card-icon.svg" alt="Mastercard" style="width: 30px;">
                    <img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/visa-icon.svg" alt="Visa" style="width: 30px;">
                    <img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/rupay-logo-icon.svg" alt="RuPay" style="width: 30px;">
                 </div>';

    //<img src="https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/amazon-pay-icon.svg" alt="Amazon Pay" style="width: 40px;">

} else {
    //header("Location: index");
    mysqli_close($con);
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <title>My Cart</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/webinar-cart.css">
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

        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        #overlay.show {
            opacity: 1;
            visibility: visible;
        }


        #overlay .spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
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

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #overlay .loading-text {
            animation: fadeIn 1s ease-in-out infinite;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0;
            }
        }


        #loader {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
        }

        .maincart-body {
            background-color: #ebebeb;
            padding: 100px 0 50px 0;
        }

        .validity-right h5 {
            font-size: 16px;
            white-space: nowrap;
        }

        .maincart-body h2 {
            text-align: center;
            color: #000;
            font-size: 36px;
            text-transform: capitalize;
            padding: 10px 0 30px 0;
        }

        .maincart-body .program-details {
            display: flex;
            justify-content: space-between;
            padding: 5px 15px;
        }

        .program-details .left-text h5 {
            margin: 8px 0;
            font-size: 20px;
            font-weight: bold;
        }

        .maincart-body .program-details .left-text .text-icon {
            display: flex;
            justify-content: space-between;
        }

        .maincart-body .program-details .left-text .text-icon li {
            margin: 5px 8px 8px 0px;
            background-color: #fff;
            border-radius: 5px;
            padding: 8px;
            box-shadow: rgba(29, 43, 34, 0.35) 0px 5px 15px;
            border-top: 1px solid #bdecbd;
            border-bottom: 2px solid #bdecbd;
        }

        .maincart-body .program-details .bellow-text .section-text {
            display: flex;
            justify-content: space-between;
        }

        .maincart-body .program-details .bellow-text .section-text li {
            margin: 5px 30px 15px 0px;
        }

        .maincart-body .details-one {
            background-color: #fff;
            box-shadow: 0px 2px 15px #00000047;
            margin-bottom: 30px;
            border-radius: 10px;
        }

        .maincart-body .details-one .subs-head h2 {
            color: #ffffff;
            background-color: #43c199;
            font-size: 20px;
            text-align: left;
            padding: 10px 10px;
            text-transform: capitalize;
            font-weight: bold;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom: 1px solid rgb(223, 191, 223);
        }

        .maincart-body .details-two {
            background-color: #fff;
            box-shadow: 0px 2px 15px #00000047;
            margin: 0px 0px;
            border-radius: 10px;
        }

        .maincart-body .details-two .subs-head h2 {
            font-size: 20px;
            text-align: left;
            padding: 10px 15px;
            text-transform: capitalize;
            font-weight: bold;
            color: #ffffff;
            background-color: #43c199;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom: 1px solid rgb(223, 191, 223);
        }
    </style>

</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->
    <div id="overlay">
        <div class="spinner"></div>
        <div class="loading-text">Please Wait...</div>
    </div>
    <!--=======cart-body=======-->
    <section class="maincart-body" id="cart">
        <div class="container">
            <h2>my cart</h2>
            <div class="row">
                <div class="col-lg-8">
                    <div class="details-one">
                        <div class="subs-head">
                            <h2>Premium Content Details</h2>
                        </div>
                        <div class="program-details">
                            <div class="left-text">
                                <h5><?php echo htmlspecialchars($premiumData['info']['Title']); ?></h5>
                            </div>
                        </div>
                        <div class="program-details">
                            <div class="left-text">
                                <ul class="text-icon">
                                    <?php if ((int)$premiumData['counts']['total_image'] > 0): ?>
                                        <li><i class="fa-solid fa-images" style="color:#4e73df;"></i> <b><?php echo (int)$premiumData['counts']['total_image']; ?></b></li>
                                    <?php endif; ?>
                                    <?php if ((int)$premiumData['counts']['total_pdfs'] > 0): ?>
                                        <li><i class="fa-solid fa-file-pdf" style="color:#e74c3c;"></i> <b><?php echo (int)$premiumData['counts']['total_pdfs']; ?></b></li>
                                    <?php endif; ?>
                                    <?php if ((int)$premiumData['counts']['total_videos'] > 0): ?>
                                        <li><i class="fa-solid fa-video" style="color:#1cc88a;"></i> <b><?php echo (int)$premiumData['counts']['total_videos']; ?></b></li>
                                    <?php endif; ?>
                                    <?php if ((int)$premiumData['counts']['total_text'] > 0): ?>
                                        <li><i class="fa-solid fa-file" style="color:#f6c23e;"></i> <b><?php echo (int)$premiumData['counts']['total_text']; ?></b></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="program-details">
                            <div class="bellow-text">
                                <ul class="section-text">
                                    <li><i class="fa-solid fa-layer-group"></i> <small><?php echo (int)$premiumData['counts']['total_sections']; ?> Section(s)</small> </li>
                                </ul>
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
                                    <h5 class="fs-pay">Plan Cost:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 class="fs-pay" id="plan-cost"><span style="text-decoration:line-through">&#8377;<?php echo ($premiumData['info']['Price']); ?></span> &#8377;<?php echo ($premiumData['info']['Discounted_Price']); ?></h5>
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
                                    <b id="final-amount">&#8377;<?php echo floor($premiumData['info']['Discounted_Price'] + $gstVal); ?></b>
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
                                    <button class="btn-cart" type="button" id="<?php echo $addressAvailable ? 'payButton' : 'addAddressBtn'; ?>">
                                        <?php echo $btnText ?>
                                    </button>
                                </a>
                            </div>
                            <?php echo $icons ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (!$addressAvailable) { ?>
        <!-- Address Modal -->
        <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="purchase-form" autocomplete="off" action="<?php echo $destinationPage ?>" method="post">
                        <input type="hidden" name="secret" id="secret">
                        <input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo encrypt($user_id); ?>">
                        <input type="hidden" name="scope_premium_id" id="scope_premium_id" value="<?php echo $premiumId; ?>">
                        <input type="hidden" name="coupon_code" id="hidden-coupon-code" value="">
                        <div class="modal-header" style="background-color: #1bc190; color: white;">
                            <h5 class="modal-title" id="addressModalLabel">Add Address</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 20px; cursor: pointer;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="full_address" class="form-label">Full Address</label>
                                <textarea class="form-control" id="full_address" name="full_address" rows="3" placeholder="Enter your full address" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="pincode" class="form-label">Pincode</label>
                                <input type="text" class="form-control" id="pincode" name="pincode" maxlength="6" pattern="\d{6}" placeholder="Enter your pincode" required>
                                <div id="pincodeHelp" class="form-text text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="state" class="form-label">State</label>
                                <select name="state" id="state" name="state" class="require form-select" required>
                                    <option value="" class="dropdown-menu">Select State</option>
                                    <?php
                                    foreach ($states as $state) {
                                        echo '<option value="' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '"' . '>' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="payButton2" class="btn btn-success">Pay Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <form id="purchase-form" action="<?php echo $destinationPage ?>" method="post">
            <input type="hidden" name="secret" id="secret">
            <input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo encrypt($user_id); ?>">
            <input type="hidden" name="scope_premium_id" id="scope_premium_id" value="<?php echo $premiumId; ?>">
            <input type="hidden" name="coupon_code" id="hidden-coupon-code" value="">
        </form>
    <?php } ?>

    <!-- Coupon List Modal -->
    <div class="modal fade" id="couponListModal" tabindex="-1" aria-labelledby="couponListLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header" style="background-color: #1bc190; color: white; position: relative;">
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
    <script type="text/javascript" src="app_js/premium-cart.js"></script>

</body>

</html>
<?php
mysqli_close($con);
?>