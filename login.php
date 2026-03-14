<?php
session_start();

include "common_link.php";

if (isset($_SESSION['user'])) {
    header("location:index");
}

$newMail = "";
$newName = "";
$newMobile = "";
if (isset($_SESSION["email"])) {
    $newMail = $_SESSION["email"];
}
if (isset($_SESSION["name"])) {
    $newName = $_SESSION["name"];
}
if (isset($_SESSION["mobile"])) {
    $newMobile = $_SESSION["mobile"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "head.php" ?>
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/login.css">
    <title>Login</title>
    <style>
        /* Additional styles for smooth transitions */
        .form-panel {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 50%;
            transition: all 0.6s ease-in-out;
            opacity: 0;
            z-index: -1;
        }

        .form-panel.active {
            opacity: 1;
            z-index: 2;
        }


        .forget-panel,
        .forget-otp-panel {
            /* width: 100%; */
            transform: translateX(100%);
        }


        .forget-panel.active,
        .forget-otp-panel.active {
            transform: translateX(0);
        }

        .otp-panel.active {
            transform: translateX(100%);
            z-index: 5;
        }

        /* Fix for mobile view */
        @media (max-width: 575px) {
            .form-panel {
                width: 100%;
            }

            .otp-panel.active {
                transform: translateX(0%);
                z-index: 5;
            }
        }
    </style>
</head>

<body>

    <!-- Error/Success Message Containers -->
    <div id="errorDiv" class="error-message">
        <span id="showErrorText"></span>
        <button id="closeErrorBtn" class="close-button">&times;</button>
    </div>

    <div id="successDiv" class="success-message">
        <span id="showSuccessText"></span>
        <button id="closeSuccessBtn" class="close-button">&times;</button>
    </div>

    <!-- Unified Login/Register Section -->
    <section class="login-register">
        <div class="container form-container" id="login">
            <!-- Sign Up Panel -->
            <div class="sign-up form-panel">
                <form class="sign-form" id="signupForm" action="#" method="POST">
                    <a href="index"><img src="images/logo.png" alt="Logo"></a>
                    <h1>Create Account</h1>
                    <input class="frm-inpt" type="text" id="user_name" name="user_name" placeholder="Name" value="<?php echo $newName; ?>">
                    <input class="frm-inpt" type="email" id="user_email" name="user_email" placeholder="Email" value="<?php echo $newMail; ?>">
                    <input class="frm-inpt" type="text" id="user_mobile" name="user_mobile" placeholder="Phone Number" value="<?php echo $newMobile; ?>">
                    <div class="log-back">
                        <div class="back-home">
                            <a href="index">Back To Home</a>
                        </div>
                        <button type="button" id="sendOtpBtn" class="btn sign-btn signup-btn">Sign Up</button>
                    </div>
                </form>
            </div>

            <!-- Login Panel -->
            <div class="log-in form-panel active">
                <form class="sign-form" id="signinForm" action="userlogin" method="POST">
                    <a href="index"><img src="images/logo.png" alt="Logo"></a>
                    <h1>Log In</h1>
                    <input class="frm-inpt" type="email" id="email" name="email" placeholder="Email" value="<?php if (isset($_SESSION['emailLogin'])) {
                                                                                                                echo $_SESSION['emailLogin'];
                                                                                                                unset($_SESSION['emailLogin']);
                                                                                                            } ?>">
                    <input class="frm-inpt" type="password" id="password" name="password" placeholder="Password">
                    <button type="button" id="show-forget" class="btn">Forgot Password?</button>
                    <div class="log-back">
                        <div class="back-home">
                            <a href="index">Back To Home</a>
                        </div>
                        <button type="button" id="loginSubmitBtn" class="btn sign-btn">Sign In</button>
                    </div>
                </form>
            </div>

            <!-- OTP Panel for Registration -->
            <div class="otp-panel form-panel">
                <form class="sign-form" id="otpForm" action="userSignup" method="POST">
                    <a href="index"><img src="images/logo.png" alt="Logo"></a>
                    <h1>Submit OTP</h1>
                    <div id="dyna-form" style="display: none;"></div>
                    <input class="frm-inpt" type="text" id="otp" name="otp" placeholder="Enter the OTP Received" maxlength="6">

                    <div class="password-container">
                        <input class="frm-inpt" type="password" id="password1" name="password1" placeholder="Enter Password">
                        <button type="button" class="btn password-toggle" data-target="#password1">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    <div class="password-container">
                        <input class="frm-inpt" type="password" id="password2" name="password2" placeholder="Re-enter Password">
                        <button type="button" class="btn password-toggle" data-target="#password2">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    <button type="button" id="verifyOtp" class="btn sign-btn">Verify</button>
                    <button type="button" class="back-to-login btn">Back to Login</button>
                </form>
            </div>

            <!-- Forgot Password Panel -->
            <div class="forget-panel form-panel">
                <form class="sign-form" action="#" method="">
                    <a href="index"><img src="images/logo.png" alt="Logo"></a>
                    <h1>Reset Password</h1>
                    <input class="frm-inpt" type="email" id="forgetEmail" name="forgetEmail" placeholder="Enter your registered Email">
                    <button type="button" id="sendForgetOtp" class="btn sign-btn">Send OTP</button>
                    <button type="button" class="back-to-login btn">Back to Login</button>
                </form>
            </div>

            <!-- Forgot Password OTP Panel -->
            <div class="forget-otp-panel form-panel">
                <form class="sign-form" action="#" method="">
                    <a href="index"><img src="images/logo.png" alt="Logo"></a>
                    <h1>Submit OTP</h1>
                    <div class="grp-forget-detail" id="dyna-otp-form" style="display: none;"></div>
                    <input class="frm-inpt" type="text" id="forget_otp" name="forget_otp" placeholder="Enter the OTP Received" maxlength="6">
                    <button type="button" id="verifyForgetOtp" class="btn sign-btn">Verify</button>
                    <button type="button" class="back-to-login btn">Back to Login</button>
                </form>
            </div>

            <!-- Overlay Container (remains the same) -->
            <div class="overlay-container">
                <div class="form-overlay">
                    <div class="overlay-left">
                        <h2>already have an account?</h2>
                        <button class="btn sign-btn" id="signin">log in</button>
                    </div>
                    <div class="overlay-right">
                        <h2>don't have any account?</h2>
                        <button class="btn sign-btn" id="signup">create account</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- --------------jquery cdn----------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- AOS animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();

        $(document).ready(function() {
            // Variables to store signup information
            var signupEmail;
            var signupName;
            var signupNumber;
            var forget_Email;

            // Helper functions for panel transitions
            function showPanel(panelClass) {
                // Hide all panels first
                $('.form-panel').removeClass('active');

                // Show the requested panel
                $(panelClass).addClass('active');

                // Handle the right-panel-active class for login/signup toggle
                if (panelClass === '.sign-up') {
                    $('#login').addClass('right-panel-active');
                } else if (panelClass === '.log-in') {
                    $('#login').removeClass('right-panel-active');
                }
            }

            // Check if we need to show OTP section based on session data
            <?php
            if (isset($_SESSION['signup_success']) && $_SESSION['signup_success'] == false) {
            ?>
                showPanel('.otp-panel');

                signupEmail = "<?php echo $newMail; ?>";
                signupName = "<?php echo $newName; ?>";
                signupNumber = "<?php echo $newMobile; ?>";
            <?php
                unset($_SESSION['signup_success']);
            }
            ?>

            // Helper functions for notifications
            function showErrorDiv($errorText) {
                $("#showErrorText").html($errorText);
                $("#errorDiv").fadeIn();
                setTimeout(function() {
                    $("#errorDiv").fadeOut();
                }, 5000);

                $("#closeErrorBtn").click(function() {
                    $("#errorDiv").fadeOut();
                });
            }

            function showSuccessDiv($successText) {
                $("#showSuccessText").html($successText);
                $("#successDiv").fadeIn();
                setTimeout(function() {
                    $("#successDiv").fadeOut();
                }, 5000);

                $("#closeSuccessBtn").click(function() {
                    $("#successDiv").fadeOut();
                });
            }

            // Show error message if exists in session
            <?php
            if (isset($_SESSION['error'])) {
            ?>
                showErrorDiv("<?php echo $_SESSION['error']; ?>");
            <?php
                unset($_SESSION['error']);
            }
            ?>

            // Show success message if registration was successful
            <?php
            if (isset($_SESSION['signup_success']) && $_SESSION['signup_success'] == true) {
            ?>
                showSuccessDiv("Registration Successful. Password sent to registered Email Id.");
            <?php
                unset($_SESSION['signup_success']);
            }
            ?>

            // Panel toggle for sign-in/sign-up
            $('#signup').click(function() {
                showPanel('.sign-up');
            });

            $('#signin').click(function() {
                showPanel('.log-in');
            });

            // Back to login button functionality
            $('.back-to-login').click(function() {
                showPanel('.log-in');
                $('#signinForm')[0].reset();
            });

            // Show forgot password section
            $('#show-forget').click(function() {
                showPanel('.forget-panel');
            });

            // Input validation for mobile number
            $('#user_mobile').on('input', function() {
                var value = $(this).val();
                value = value.replace(/[^0-9]/g, '');
                if (value.length > 10) {
                    value = value.substring(0, 10);
                }
                $(this).val(value);
            });

            // Input validation for OTP
            $('#otp, #forget_otp').on('input', function() {
                var value = $(this).val();
                value = value.replace(/[^0-9]/g, '');
                if (value.length > 6) {
                    value = value.substring(0, 6);
                }
                $(this).val(value);
            });

            // Regular expressions for validation
            const mobileRegex = /^\d{10}$/;
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            // Login form submission
            $("#loginSubmitBtn").click(function(e) {
                e.preventDefault();

                var email = $('#email').val();
                var password = $('#password').val();
                var loginSubmitOk = 1;

                if (password == "") {
                    loginSubmitOk = 0;
                    $('#password').addClass("textbox-background-error");
                } else {
                    $('#password').removeClass("textbox-background-error");
                }

                if ($.trim(email) == "" || !emailRegex.test(email)) {
                    loginSubmitOk = 0;
                    $('#email').addClass("textbox-background-error");
                } else {
                    $('#email').removeClass("textbox-background-error");
                }

                if (loginSubmitOk == 1) {
                    $('#signinForm').submit();
                } else {
                    showErrorDiv("Please enter a valid Email ID and Password to Login");
                }
            });

            // Sign up form submission
            $('#sendOtpBtn').click(function(e) {
                e.preventDefault();
                var click_sendOtpBtn = 1;
                signupEmail = $.trim($('#user_email').val());

                if ($.trim($('#user_name').val()) == "") {
                    $('#user_name').addClass("textbox-background-error");
                    click_sendOtpBtn = 0;
                } else {
                    $('#user_name').removeClass("textbox-background-error");
                }

                if ($.trim(signupEmail) == "") {
                    $('#user_email').addClass("textbox-background-error");
                    click_sendOtpBtn = 0;
                } else if (!emailRegex.test(signupEmail)) {
                    showErrorDiv("Please enter a valid email id!");
                    click_sendOtpBtn = 0;
                } else {
                    $('#user_email').removeClass("textbox-background-error");
                }

                if ($.trim($('#user_mobile').val()) == "") {
                    $('#user_mobile').addClass("textbox-background-error");
                    click_sendOtpBtn = 0;
                } else if (!mobileRegex.test($.trim($('#user_mobile').val()))) {
                    showErrorDiv("Invalid mobile number!");
                    click_sendOtpBtn = 0;
                } else {
                    $('#user_mobile').removeClass("textbox-background-error");
                }

                if (click_sendOtpBtn == 1) {
                    $('#sendOtpBtn').text('Please Wait...');
                    $('#sendOtpBtn').prop('disabled', true);

                    $.ajax({
                        type: 'POST',
                        url: 'checkEmail',
                        data: {
                            email: signupEmail
                        },
                        success: function(response) {
                            $('#sendOtpBtn').text('Sign Up');
                            $('#sendOtpBtn').prop('disabled', false);
                            var data = JSON.parse(response);
                            if (data.status) {
                                showSuccessDiv(data.data.message);
                                signupEmail = $.trim($('#user_email').val());
                                signupName = $.trim($('#user_name').val());
                                signupNumber = $.trim($('#user_mobile').val());

                                showPanel('.otp-panel');
                            } else {
                                showErrorDiv(data.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#sendOtpBtn').text('Sign Up');
                            $('#sendOtpBtn').prop('disabled', false);
                            showErrorDiv("Error occurred: " + error);
                        }
                    });
                } else {
                    showErrorDiv("All fields are required!");
                }
            });

            // OTP verification and password setup
            $('#verifyOtp').click(function() {
                if ($("#otp").val() != '') {
                    const allowedSpecials = /^[A-Za-z0-9@#$]+$/;

                    password1 = $("#password1").val().trim();
                    password2 = $("#password2").val().trim();

                    if (password1.length < 8 || password2.length < 8) {
                        showErrorDiv("Password must be at least 8 characters long.");
                    } else if (!allowedSpecials.test(password1)) {
                        showErrorDiv("Password can only contain letters, numbers, and @ # $ symbols.");
                    } else if (password1 !== password2) {
                        showErrorDiv("Passwords do not match!");
                    } else {
                        $('#verifyOtp').prop('disabled', true).text("Please Wait...");
                        $('#dyna-form').html(`
                            <input type="hidden" id="signup_name" name="signup_name">
                            <input type="hidden" id="signup_email" name="signup_email">
                            <input type="hidden" id="signup_mobile" name="signup_mobile">
                        `);

                        $("#signup_name").val(signupName);
                        $("#signup_email").val(signupEmail);
                        $("#signup_mobile").val(signupNumber);

                        $('#otpForm').submit();
                    }
                } else {
                    showErrorDiv("Please Enter OTP");
                }
            });

            // Forgot password process
            $('#sendForgetOtp').click(function(e) {
                e.preventDefault();
                var click_sendForgetOtp = 1;
                forget_Email = $.trim($('#forgetEmail').val());

                if ($.trim(forget_Email) == "") {
                    $('#forgetEmail').addClass("textbox-background-error");
                    click_sendForgetOtp = 0;
                } else if (!emailRegex.test(forget_Email)) {
                    showErrorDiv("Please enter a valid email id!");
                    click_sendForgetOtp = 0;
                } else {
                    $('#forgetEmail').removeClass("textbox-background-error");
                }

                if (click_sendForgetOtp == 1) {
                    $('#sendForgetOtp').text('Please Wait...');
                    $('#sendForgetOtp').prop('disabled', true);

                    $.ajax({
                        type: 'POST',
                        url: 'resetPwd',
                        data: {
                            email: forget_Email
                        },
                        success: function(response) {
                            $('#sendForgetOtp').text('Send OTP');
                            $('#sendForgetOtp').prop('disabled', false);
                            var data = JSON.parse(response);
                            if (data.status) {
                                showSuccessDiv(data.data.message);
                                showPanel('.forget-otp-panel');
                            } else {
                                showErrorDiv(data.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#sendForgetOtp').text('Send OTP');
                            $('#sendForgetOtp').prop('disabled', false);
                            showErrorDiv("Error occurred: " + error);
                        }
                    });
                } else {
                    showErrorDiv("Please enter your email!");
                }
            });

            // Verify forgot password OTP
            $('#verifyForgetOtp').click(function(event) {
                event.preventDefault();
                if ($("#forget_otp").val() != '') {
                    if ($("#forget_otp").val().length != 6) {
                        showErrorDiv("OTP must be 6 characters long");
                        return;
                    }

                    $('#verifyForgetOtp').text('Please Wait...');
                    $('#verifyForgetOtp').prop('disabled', true);

                    $.ajax({
                        type: 'POST',
                        url: 'resetPwd',
                        data: {
                            email: forget_Email,
                            otp: $("#forget_otp").val()
                        },
                        success: function(response) {
                            $('#verifyForgetOtp').text('Verify OTP');
                            $('#verifyForgetOtp').prop('disabled', false);
                            var data = JSON.parse(response);

                            if (data.sts) {
                                showPanel('.log-in');
                                showSuccessDiv(data.reason);
                            } else {
                                showErrorDiv(data.error);
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#verifyForgetOtp').text('Verify OTP');
                            $('#verifyForgetOtp').prop('disabled', false);
                            showErrorDiv("Error occurred: " + error);
                        }
                    });
                } else {
                    showErrorDiv("Please Enter OTP!");
                }
            });

            // Password visibility toggle
            $('.password-toggle').on('click', function() {
                const input = $($(this).data('target'));
                const icon = $(this).find('i');
                const isPassword = input.attr('type') === 'password';

                input.attr('type', isPassword ? 'text' : 'password');
                icon.toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>
</body>

</html>
<?php
mysqli_close($con);
?>