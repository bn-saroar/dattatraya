<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['webinar_id']) && $_POST['webinar_id'] != '' && $_SESSION['user']) {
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

    $webinarId = decrypt(base64_decode($_POST['webinar_id']));

    $user_id = $_SESSION['user'];

    $encId = encrypt($webinarId);

    $data['userId'] = $user_id;
    $data['id'] = $webinarId;

    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("webinar_data_fetch_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);
    $returnData = json_decode($decryptHttp, true);

    if (!isset($returnData['webinarData']) || empty($returnData['webinarData']) || $returnData['status'] === false) {
        $errorMessage = isset($returnData['message']) ? $returnData['message'] : 'Webinar data not found.';
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <?php include 'head.php' ?>
            <title>Error</title>
            <link rel="stylesheet" href="css/style.css">
            <link rel="stylesheet" href="css/webinar-cart.css">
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
        exit();
    }

    $webinarData = $returnData['webinarData'];
    $userData = $returnData['userData'];
    $couponData = isset($returnData['couponData']) ? $returnData['couponData'] : null;

    $permanentAddress = isset($userData['Current_Address']) ? $userData['Current_Address'] : '';
    $permanentPincode = isset($userData['Current_Pincode']) ? $userData['Current_Pincode'] : '';
    $permanentState = isset($userData['Current_State']) ? $userData['Current_State'] : '';

    function addressAvailable($permanentAddress, $permanentPincode, $permanentState)
    {
        return !empty($permanentAddress) || !empty($permanentPincode) || !empty($permanentState);
    }

    $addressAvailable = addressAvailable($permanentAddress, $permanentPincode, $permanentState);

    $destinationPage = '';

    $gstVal = 0;

    if ($webinarData['GST_Applied'] == 1) {
        $gstPercent = $webinarData['GST_Percent'] / 100;
        $gstVal = $webinarData['Discounted_Price'] * $gstPercent;
    }
    $webinarId = encrypt($webinarData['Meeting_ID']);

    $meetingDate = date("d M Y", strtotime($webinarData['Meeting_Date']));
    $meetingTime = date("h:i A", strtotime($webinarData['Meeting_Time']));
    $free_seats = ($webinarData['Member_Limit'] - $webinarData['Reserved_Seat']);
    $free_seats = ($free_seats > 0 && $free_seats < 40) ? $free_seats : '';
    $icons = '';

    $pgConfig = getPaymentGateway($con);

    $pgPath = $pgConfig['pgPath'];
    $btnText = "Proceed to Pay";
    $destinationPage = 'controllers/webinarBuy';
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
    header("Location: index");
    // print_r($_SERVER);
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
                            <h2>webinar details</h2>
                        </div>
                        <div class="program-details">
                            <div class="right-text-title">
                                <h5><?php echo ($webinarData['Title']); ?></h5>
                            </div>
                        </div>
                        <div class="program-details">

                            <div class="right-text-description">
                                <p><?php echo ($webinarData['Description']); ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="program-bottom">
                                    <div class="left-text">
                                        <h5><i class="fas fa-calendar-alt"></i> Date</h5>
                                    </div>
                                    <div class="right-text">
                                        <p><?php echo $meetingDate; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="program-bottom">
                                    <div class="left-text">
                                        <h5><i class="fas fa-clock"></i> Time</h5>
                                    </div>
                                    <div class="right-text">
                                        <p><?php echo $meetingTime; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="program-bottom">
                                    <div class="left-text">
                                        <h5><i class="fas fa-hourglass-half"></i> Duration</h5>
                                    </div>
                                    <div class="right-text">
                                        <p><?php echo ($webinarData['Meeting_Duration']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="program-bottom">
                                    <div class="left-text">
                                        <h5><i class="fas fa-users"></i>Total Seats</h5>
                                    </div>
                                    <div class="right-text">
                                        <p><?php echo ($webinarData['Member_Limit']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php if ($free_seats > 0 && $free_seats < 40) { ?>
                                <div class="col-lg-12">
                                    <div class="program-bottom">
                                        <div class="left-text">
                                            <h5><i class="fa-solid fa-chair"></i> Available Seats</h5>
                                        </div>
                                        <div class="right-text">
                                            <p><?php echo $free_seats; ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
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
                                    <h5 class="fs-pay">Webinar Cost:</h5>
                                </div>
                                <div class="validity-right">

                                    <h5 class="fs-pay" id="plan-cost"><span style="text-decoration:line-through">&#8377;<?php echo ($webinarData['Actual_Price']); ?></span> &#8377;<?php echo ($webinarData['Discounted_Price']); ?></h5>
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
                                    <b id="final-amount">&#8377;<?php echo floor($webinarData['Discounted_Price'] + $gstVal); ?></b>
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
                        <input type="hidden" name="scope_webinar_id" id="scope_webinar_id" value="<?php echo $webinarId; ?>">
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
            <input type="hidden" name="scope_webinar_id" id="scope_webinar_id" value="<?php echo $webinarId; ?>">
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
    <script type="text/javascript" src="app_js/webinar-cart.js"></script>

</body>

</html>
<?php
mysqli_close($con);
?>