<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Terms & Conditions</title>
    <style>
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

        /* Spin animation */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Optional Text Animation */
        #overlay .loading-text {
            animation: fadeIn 1s ease-in-out infinite;
        }

        /* Text fadeIn animation */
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
            /* Set the loader size */
            height: 80px;
            margin-bottom: 20px;
            /* Space between the loader and the text */
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }

        .payment-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }

        .amount-section {
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 15px;
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .btn-pay,
        .btn-cancel {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .btn-pay {
            background-color: #042557;
            color: #fff;
            font-style: italic;
            height: 100%;
            width: 100%;
            padding: 5px 5px !important;
        }

        .btn-pay img {
            width: 13%;
        }

        .btn-pay:hover {
            background-color: #218838;
            color: #fff;
        }

        .btn-cancel {
            background-color: #dc3545;
            color: #fff;
            width: 100%;
            height: 100%;
        }

        .btn-cancel:hover {
            background-color: #c82333;
            color: #fff;
        }

        .company-logo img {
            width: 22%;
            margin-bottom: 20px;
        }

        .detail-column {
            background-color: #fff;
            padding: 15px;
            box-shadow: 0px 0px 7px 0px #000;
            border-radius: 5px;
            min-height: 130px;
            margin: 10px 0;
            text-align: left !important;
        }

        .detail-column h5 {
            font-size: 14px;
        }

        .pay-res {
            color: #ca9f1c;
        }

        .pay-detail {
            margin: 10px 0;
        }

        .pay-rd {
            width: 70% !important;
        }

        .card-footer button {
            width: 20%;
        }

        .card-footer {
            display: flex;
            justify-content: flex-end;
        }

        .short {
            display: none;
            margin-top: 10px;
        }

        .card-header {
            background-color: #0fc8e3;
            color: #fff;
        }

        .card-header h4 {
            font-weight: 900;
        }


        @media (max-width: 991px) {
            .btn-pay {
                margin-top: 10px;
            }

            .btn-pay img {
                width: 8%;
            }

            .card-footer button {
                width: 30%;
            }
        }

        @media (max-width: 575px) {
            .pay-rd {
                width: 100% !important;
            }

            .trm-cnd a img {
                width: 30% !important;
            }

            .form-check-input {
                width: 4em;
            }

            .card-header h4 {
                font-size: 20px;
            }
        }

        @media (max-width: 768px) {

            .card-footer {
                display: flex;
                justify-content: flex-end;
                flex-direction: column;
            }

            .card-footer button {
                width: 100%;
            }

            .large {
                display: none;
            }

            .short {
                display: block;
            }
        }
    </style>
</head>

<body>
    <?php
    // print_r($_SESSION);
    include "common_link.php";

    $scope = '';
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $scope = isset($_GET['scopeId']) ? htmlspecialchars(trim($_GET['scopeId']), ENT_QUOTES, 'UTF-8') : '';
        if ($scope == '' || $scope == null) {
            echo "<script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Link',
                        text: 'Link is not valid!',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'index';
                    });
                });
            </script>";
            exit;
        } else {
            //$toPayment = false;
            //if (isset($_SESSION['link'])) {
            //    $toPayment = $_SESSION['link'] != '' ?  true : false;
            //}

            $toPayment = (isset($_SESSION['link']) && $_SESSION['link'] != '') ? true : false;

            $userId = decrypt(base64_decode($scope));
            $data1['link'] = $userId;
            $jsonData = json_encode($data1);
            $jsonData = encrypt($jsonData);

            $calhttp = new httpCall("fetch_kycUploadLink_Api.php", $jsonData);
            $httpReturn = $calhttp->httpPost();

            $decryptHttp = decrypt($httpReturn);
            $retData = json_decode($decryptHttp, true);
            if (!$retData['success']) {
                echo "<script>
                  $(document).ready(function() {
                      Swal.fire({
                          icon: 'error',
                          title: 'Invalid Link',
                          text: 'Link is not valid!',
                          allowOutsideClick: false
                      }).then(() => {
                          window.location.href = 'index';
                      });
                  });
              </script>";
                exit;
            }


            $data = $retData['data'];
            $configData = $retData['config'];
            $kraStatus = $data['KRA_Verified'];
            $kraAttempt = $data['KRA_Attemped'];
            $kycStatus = $data['Kyc_Uploaded'];
            $TnCStatus = $data['TnC_Agreed'];

            $TnCBefore = $configData['TnC_Before'];
            $kycBefore = $configData['KYC_Before'];

            if ($toPayment) {
                if ($TnCBefore == 1) {
                    if ($TnCStatus == 1) {
                        if ($kycBefore == 1 && ($kraStatus == 0 || $kycStatus == 0)) {
                            $destination = "kra-kyc?scopeId=" . $scope;
                        } else {
                            $destination = "payment-redirect?link=" . $_SESSION['link'];
                        }

                        echo "<script>window.location.href = '" . $pubHtml . $destination . "';</script>";
                        exit;
                    }
                } else {
                    if ($kycBefore == 1 && ($kraStatus == 0 || $kycStatus == 0)) {
                        $destination = "kra-kyc?scopeId=" . $scope;
                    } else {
                        $destination = "payment-redirect?link=" . $_SESSION['link'];
                    }
                    echo "<script>window.location.href = '" . $pubHtml . $destination . "';</script>";
                    exit;
                }
            } else {
                if ($kraStatus == 0 || $kycStatus == 0) {
                    $destination = "kra-kyc?scopeId=" . $scope;
                    echo "<script>window.location.href = '" . $pubHtml . $destination . "'</script>";
                    exit;
                } elseif ($TnCStatus == 1) {
                    $destination = "complete-verification";
                    echo "<script>window.location.href = '" . $pubHtml . $destination . "'</script>";
                    mysqli_close($con);
                    exit;
                }
            }


            $custName = $data['Subscriber_Name'];
            $address = $data['Permanent_Address'];
            $custEmail = $data['Email_ID'];
            $custMobile = $data['Contact_No'];
    ?>
            <form id="reload-form" action="accept-terms-and-conditions" method="get">
                <input type="hidden" name="secret" id="secret">
                <input type="hidden" name="scopeId" value="<?php echo $scope ?>">
            </form>
        <?php
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $btnText = "Proceed to Pay";
        $userId = isset($_POST['user_id']) ? htmlspecialchars(trim($_POST['user_id']), ENT_QUOTES, 'UTF-8') : '';
        $planId = isset($_POST['plan_id']) ? htmlspecialchars(trim($_POST['plan_id']), ENT_QUOTES, 'UTF-8') : '';
        $couponCode = isset($_POST['coupon_code']) ? htmlspecialchars(trim($_POST['coupon_code']), ENT_QUOTES, 'UTF-8') : '';

        if (empty($userId) || empty($planId) || !isset($_SESSION['user']) || $userId != $_SESSION['user']) {
            echo "<script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong, Please Try Again!',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'logout';
                    });
                });
            </script>";
            exit;
        }

        $data2['userId'] = $userId;
        $data2['planId'] = $planId;

        $jsonData = json_encode($data2);
        $jsonData = encrypt($jsonData);

        $calhttp = new httpCall("fetch_plan_purchase_Api.php", $jsonData);
        $httpReturn = $calhttp->httpPost();

        $decryptHttp = decrypt($httpReturn);
        $retData = json_decode($decryptHttp, true);



        $configData = $retData['configData'];
        $kycBefore = $configData['KYC_Before'];
        $TnCBefore = $configData['TnC_Before'];

        $data = $retData['userData'];

        $kraStatus = $data['KRA_Verified'];
        $kraAttempt = $data['KRA_Attemped'];
        $kycStatus = $data['Kyc_Uploaded'];
        $TnCStatus = $data['TnC_Agreed'];

        if ($TnCStatus == 1) {
            echo "<script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Link',
                        text: 'Link is not valid!',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'index';
                    });
                });
            </script>";
            exit;
        }

        if ($kycBefore == 1 && ($kraStatus != 1 || $kycStatus != 1)) {
            $destination = "kra-kyc";
        } else {
            $destination = "controllers/buyPlan";
        }

        $custName = $data['Subscriber_Name'];
        $address = $data['Permanent_Address'];
        $custEmail = $data['Email_ID'];
        $custMobile = $data['Contact_No'];

        $scope = 'postMethod';
        ?>
        <form id="next-form" action="<?php echo $destination ?>" method="post">
            <input type="hidden" name="secret" id="secret">
            <input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo $userId ?>">
            <input type="hidden" name="plan_id" value="<?php echo $planId ?>">
            <input type="hidden" name="coupon_code" value="<?php echo $couponCode ?>">
        </form>

        <form id="reload-form" action="accept-terms-and-conditions" method="post">
            <input type="hidden" name="secret" id="secret">
            <input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo $userId ?>">
            <input type="hidden" name="plan_id" value="<?php echo $planId ?>">
            <input type="hidden" name="coupon_code" value="<?php echo $couponCode ?>">
        </form>
    <?php
    } else {
        echo "<script>
            $(document).ready(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong, Please Try Again!',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = 'logout';
                });
            });
        </script>";
        exit;
    }
    // $destinationPage = '';

    if ($scope != '') {
    ?>
        <div class="container mt-5">
            <!-- Card Container -->
            <div class="trm-cnd text-center mb-3">
                <a href="#"><img style="width: 10%" src="./images/logo.png" alt=""></a>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Terms & Conditions Agreement</h4>
                </div>
                <input type="hidden" name="accept_it" id="accept_it" value="<?php echo $userId; ?>">
                <div class="card-body">
                    <!-- Terms & Conditions Scrollable Section -->
                    <div class="terms-container">
                        <div style="font-family: Arial, sans-serif; line-height: 1.6; font-size: 15px; color: #333;">
                            <h4><b>Client Consent for Acceptance of Terms & Conditions and Aadhaar-based eSign Authorization</b></h4>

                            <p>
                                As per the guidelines issued by the Securities and Exchange Board of India (SEBI), it is mandatory for every client to accept the Terms and Conditions set forth by the Research Analyst before availing any research or investment advisory services. This regulatory measure ensures transparency, legal compliance, and the protection of client interests.
                            </p>

                            <p>
                                To comply with these norms, each client is required to formally accept the Terms and Conditions either by signing a physical document or through a valid Aadhaar-based electronic signature (eSign). This consent establishes a clear understanding between the client and the Research Analyst regarding the nature and scope of the services being offered.
                            </p>

                            <p>
                                In the next step, you will be presented with a detailed Terms and Conditions document. This document outlines important information, including but not limited to:
                            </p>

                            <ul>
                                <li>The scope of services provided by the Research Analyst</li>
                                <li>Risk disclosures related to market investments</li>
                                <li>Client responsibilities and disclaimers</li>
                                <li>The Research Analyst’s obligations</li>
                                <li>Regulatory compliance as per SEBI norms</li>
                                <li>Dispute resolution mechanisms</li>
                                <li>Termination clauses and liability limitations</li>
                            </ul>

                            <p>
                                We strongly advise you to carefully read and understand the full content of the Terms and Conditions document before proceeding. Your acceptance is essential to move forward with any research-based service offering.
                            </p>

                            <p>
                                You are required to check the confirmation box on the following screen, which signifies that:
                            </p>

                            <ol>
                                <li>You have read and understood the Terms and Conditions document.</li>
                                <li>You voluntarily agree to abide by all the terms mentioned therein.</li>
                                <li>You give your full and informed consent for Aadhaar-based eSign on the Terms and Conditions document.</li>
                            </ol>

                            <p>
                                Furthermore, by providing this consent, you explicitly authorize us to initiate and facilitate your Aadhaar-based eSign process. This digital signature will be carried out through <strong>DIGIO</strong>, a government-authorized Aadhaar-based eSign service provider compliant with the Information Technology Act and UIDAI guidelines. By consenting, you allow us to proceed with the secure eSign process, which will serve as your legally binding digital signature under the Information Technology Act, 2000.
                            </p>

                            <p>
                                Your cooperation in this process is essential for regulatory compliance and enables us to deliver our services in a secure and legally valid manner.
                            </p>

                            <p>
                                We appreciate your understanding and trust.
                            </p>
                        </div>

                        <!-- Add the rest of the content here similarly -->
                        <!-- Terms & Conditions Acceptance Checkbox -->
                        <div class="form-check mt-3 alert alert-danger d-flex">
                            <input class="form-check-input" style="margin-left:20px" type="checkbox" id="acceptTerms">
                            <label class="form-check-label" style="margin-left:10px" for="acceptTerms">
                                <b>I agree to perform my Aadhaar-based eSign on the Terms and Conditions after carefully reviewing the document that will be presented on the next screen.</b>
                            </label>
                        </div>


                        <div class="card-footer">
                            <!-- Submit Button Disabled until the checkbox is checked -->
                            <button style="padding:15px 0px; margin-right: 10px;" type="button" class="large btn btn-danger" id="cancelButton1"><i style="margin-right:5px" class="fa-solid fa-ban"></i>Cancel</button>
                            <?php
                            if ($scope == 'postMethod') {
                            ?>
                                <button style="padding:15px 0px; display:none;" type="button" class="btn btn-success" id="payButton" disabled><i style="margin-right:5px" class="fa-solid fa-forward"></i>Proceed to Pay</button>
                            <?php } else { ?>
                                <button style="padding:15px 0px; display:none;" type="button" class="btn btn-success" id="payButton" disabled><i style="margin-right:5px" class="fa-solid fa-file-signature"></i>Submit</button>
                            <?php } ?>
                            <button style="padding:15px 0px; margin-right: 10px;" type="button" class="short btn btn-danger" id="cancelButton"><i style="margin-right:5px" class="fa-solid fa-ban"></i>Cancel</button>
                        </div>
                    </div>
                </div>
                <div style="background-color: #6d2932; padding: 10px; text-align: center;">
                    <p style="color: #fff; margin: auto 0;">
                        <a style="color: #fff; font-weight: 600; text-decoration: none;" href="#">© <?php echo $CompanyDetails_Website_BaseUrl ?></a>, All Right Reserved.
                    </p>
                </div>
            </div>

            <div id="overlay">
                <div class="spinner"></div>
                <div class="loading-text">Please Wait...</div>
            </div>
        </div>

        <?php
        if ($digo_env == 'uat') {
            $env = 'sandbox';
            echo '<script type="text/javascript" src="https://ext.digio.in/sdk/v11/digio.js"></script>';
        } else {
            if ($digo_env == 'prod') {
                $env = 'production';

                echo '<script type="text/javascript" src="https://app.digio.in/sdk/v11/digio.js"></script>';
            } else {
                echo '';
                $env = "";
            }
        }
        ?>


        <script>
            $('#cancelButton').on('click', function() {
                window.location.href = 'index';
            });
            $('#cancelButton1').on('click', function() {
                window.location.href = 'index';
            });

            var userId = $('#accept_it').val().trim();

            const acceptCheckbox = $('#acceptTerms');

            acceptCheckbox.change(function() {
                if (acceptCheckbox.is(':checked')) {
                    document.getElementById('overlay').classList.add('show');
                    $.post('TnC_checked', {
                        'subs_id': userId
                    }, function(response) {
                        document.getElementById('overlay').classList.remove('show');
                        returnResponse = JSON.parse(response);
                        if (returnResponse.status) { 

                        } else if (returnResponse.sts) {
                            did = returnResponse.did;
                            email = returnResponse.email;
                            gwt = returnResponse.gwt;

                            var options = {
                                environment: "<?php echo $env; ?>", // sandbox production
                                callback: function(response) {
                                    //console.log(response);
                                    if (response.hasOwnProperty('error_code')) {
                                        acceptCheckbox.prop('checked', false);
                                        Swal.fire({
                                            title: "Error",
                                            text: response['message'],
                                            icon: "error",
                                            confirmButtonText: "OK"
                                        });
                                    } else {
                                        if (response.hasOwnProperty('txn_id') && response['message'] == "Signed Successfully") {
                                            document.getElementById('overlay').classList.add('show');
                                            var i = 1;
                                            var intervalId = setInterval(function() {
                                                if (i == 20) {
                                                    clearInterval(intervalId);
                                                    document.getElementById('overlay').classList.remove('show');
                                                    Swal.fire({
                                                        title: "Try Later!",
                                                        text: "Taking longer time to get response from signing authority. Please try again after sometime.",
                                                        icon: "warning",
                                                        confirmButtonText: "OK",
                                                    });
                                                } else {
                                                    $.post("getSignedFile", {
                                                        reqId: did,
                                                        usrId: userId
                                                    }, function(result) {
                                                        var data = JSON.parse(result);
                                                        if (data.status) {
                                                            clearInterval(intervalId);
                                                            
                                                            document.getElementById('overlay').classList.remove('show');
                                                            Swal.fire({
                                                                title: "Success",
                                                                text: "Signing completed successfully.",
                                                                icon: "success",
                                                                timer: 3000,
                                                                showConfirmButton: false,
                                                                allowOutsideClick: false,
                                                                allowEscapeKey: false,
                                                                allowEnterKey: false,
                                                                didClose: () => {
                                                                    <?php if ($scope == 'postMethod') { ?>
                                                                        document.getElementById('next-form').submit();
                                                                    <?php } else { ?>
                                                                        document.getElementById('reload-form').submit();
                                                                    <?php } ?>
                                                                }
                                                            });

                                                        }
                                                    });
                                                    i++;
                                                }
                                            }, 3000);
                                        }
                                    }
                                },
                                logo: "<?php echo $pubHtml ?>images/logo.png",
                                "is_iframe": true,
                                theme: {
                                    primaryColor: "#AB3498",
                                    secondaryColor: "#000000"
                                },
                                event_listener: function(event) {

                                },
                            };

                            var digio = new Digio(options);
                            digio.init();
                            digio.submit(did, email, gwt);

                        } else {
                            acceptCheckbox.prop('checked', false);
                        }
                    });
                } else {
                    acceptCheckbox.prop('checked', false);
                }
            });
        </script>
    <?php

    } else { ?>
        <script>
            Swal.fire({
                title: "Error!",
                text: "Invalid Link!",
                icon: "warning",
                showCancelButton: false,
                confirmButtonColor: "#3085d6",
                confirmButtonText: "Return",
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "index";
                }
            });
        </script>
    <?php
    }
    ?>

</body>

</html>