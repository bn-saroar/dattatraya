<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .overlay {
            display: none;
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            text-align: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
            padding-top: 20%;
        }
    </style>
</head>
<body>
<?php
session_start();
include "common_link.php";

$link = '';
if (isset($_GET['link']) && $_GET['link'] != '') {
    $input_link = filter_var($_GET['link'], FILTER_SANITIZE_STRING);
    $safe_link = htmlspecialchars($input_link, ENT_QUOTES, 'UTF-8');

    $data['link'] = $safe_link;

    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("fetch_VerificationLink_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);
    $data = json_decode($decryptHttp, true);

    // print_r($data);
    if (isset($data['success']) && $data['success']) {
        
?>

       
            <div class="overlay" id="loadingOverlay">
                <div class="spinner-border text-light" role="status"></div>
                <p>Processing...</p>
            </div>
			<input type="hidden" id="safeLink" value="<?php echo $safe_link ?>">
            <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
                <div class="col-md-5">
                    <div class="text-center">
                        <img src="<?php echo $brand_logo ?>" alt="Company Logo" height="150px" class="mb-3">
                        <!-- Change logo path -->
                    </div>

                    <div id="alertBox" class="alert d-none"></div>

                    <div class="card">
                        <div id="step1">
                            <h5 class="text-center">Email Verification</h5>
                            <input type="email" id="email" class="form-control my-3" placeholder="Enter your email" required>
                            <button class="btn btn-primary w-100" id="sendOtp">Send OTP</button>
                        </div>

                        <div id="step2" style="display: none;">
                            <h5 class="text-center" id="step2Title">Enter OTP</h5>
                            <p id="registeredEmail" class="fw-bold text-center"></p>
                            <input type="text" id="otp" class="form-control mb-2" placeholder="Enter OTP" maxlength="6"
                                required>

                            <div id="newUserFields" style="display: none;">
                                <input type="text" id="name" class="form-control mb-2" placeholder="Enter Name">
                                <input type="text" id="mobile" class="form-control mb-2" placeholder="Enter Mobile Number"
                                    maxlength="10">
                            </div>

                            <button class="btn btn-success w-100" id="verifyOtp">Verify & Proceed</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    function showAlert(message, type) {
                        $("#alertBox").removeClass("d-none alert-success alert-danger").addClass(`alert-${type}`).text(message).fadeIn();
                        setTimeout(() => {
                            $("#alertBox").fadeOut();
                        }, 5000);
                    }

                    function showLoading() {
                        $("#loadingOverlay").fadeIn();
                    }

                    function hideLoading() {
                        $("#loadingOverlay").fadeOut();
                    }

                    function validateEmail(email) {
                        let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}(?:\.[a-zA-Z]{2,})?$/;
                        return regex.test(email);
                    }

                    function validateMobile(mobile) {
                        let regex = /^[6789]\d{9}$/;
                        return regex.test(mobile);
                    }

                    $("#otp, #mobile").on("input", function() {
                        $(this).val($(this).val().replace(/\D/g, ''));
                    });

                    $("#sendOtp").click(function() {
                        let email = $("#email").val().trim();
                        if (!validateEmail(email)) {
                            showAlert("Please enter valid Email Id!", "danger");
                            return;
                        }

                        showLoading();
                        $.ajax({
                            url: "controllers/emailVerify",
                            type: "POST",
                            data: {
                                email: email
                            },
                            success: function(response) {
                                hideLoading();
                                let res = JSON.parse(response);
                                if (res.status === "existing_user") {
                                    $("#step1").hide();
                                    $("#step2").show();
                                    $("#registeredEmail").text(email);
                                    showAlert("OTP sent successfully!", "success");
                                } else if (res.status === "new_user") {
                                    $("#step1").hide();
                                    $("#step2").show();
                                    $("#newUserFields").show();
                                    $("#step2Title").text("Enter OTP & Details");
                                    showAlert("OTP sent successfully!", "success");
                                } else {
                                    showAlert(res.message, "danger");
                                }
                            },
                            error: function() {
                                hideLoading();
                                showAlert("Something went wrong!", "danger");
                            }
                        });
                    });

                    $("#verifyOtp").click(function() {
                        let otp = $("#otp").val().trim();
                        let email = $("#email").val().trim();
                        let name = $("#name").val().trim();
                        let mobile = $("#mobile").val().trim();
                        let isNewUser = $("#newUserFields").is(":visible");
                      	let safeLink = $("#safeLink").val().trim();
                      

                        if (otp.length !== 6) {
                            showAlert("OTP must be 6 digits!", "danger");
                            return;
                        }

                        if (isNewUser && (name === "" || mobile === "")) {
                            showAlert("All fields are required!", "danger");
                            return;
                        }

                        if (isNewUser && !validateMobile(mobile)) {
                            showAlert("Invalid mobile number!", "danger");
                            return;
                        }

                        showLoading();
                        $.ajax({
                            url: "controllers/emailOtpVerify",
                            type: "POST",
                            data: {
                                email: email,
                                otp: otp,
                                name: name,
                                mobile: mobile,
                              	link: safeLink
                            },
                            success: function(response) {
                                hideLoading();
                                let res = JSON.parse(response);

                                if (res.status) {
                                  	$("#otp").val("");
                                    window.location.href = res.link;
                                } else {
                                    showAlert(res.error, "danger");
                                    $("#otp").val("");
                                }
                            },
                            error: function() {
                                hideLoading();
                                showAlert("Something went wrong!", "danger");
                            }
                        });
                    });
                });
            </script>
       
<?php
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Link',
                    text: 'The verification link is invalid or expired.',
                    showConfirmButton: false,
                    timer: 3000
                }).then(() => {
                   // window.location.href = 'index';
                });
              </script>";
    }
} else {
    echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'No Link Provided',
                text: 'No verification link was provided.',
                showConfirmButton: false,
                timer: 3000
            }).then(() => {
               // window.location.href = 'index';
            });
          </script>";
}
?>
 </body>
</html>