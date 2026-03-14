<?php
session_start();
include "common_link.php";

function getFileUrl($type, $imgName)
{
    $scope = $type === 'image' ? 'premium_content/images' : 'premium_content/pdfs';
    return "controllers/get_file?src=" . base64_encode(encrypt($imgName)) . "&scope=" . base64_encode(encrypt($scope));
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['scope']) && $_GET['scope'] != '') {
    $pId = base64_decode($_GET['scope']);

    if (decrypt($pId) == null || decrypt($pId) == '') {
        header("Location: index");
        mysqli_close($con);
        exit();
    }

    if (isset($_SESSION['attr'])) {
        unset($_SESSION['attr']);
    }

    if (!isset($_SESSION['user'])) {
        $_SESSION['attr'] = isset($_GET['scope']) ? 'scope=' . rawurlencode($_GET['scope']) : '';
    }

    $data['page_id'] = decrypt($pId);
    $data['user_id'] = isset($_SESSION['user']) ? $_SESSION['user'] : '';
    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("fetch_premiumContentDetails_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);
    $responseData = json_decode($decryptHttp, true);

    if (!$responseData || !$responseData['status']) {
        header("Location: index");
        mysqli_close($con);
        exit();
    }
} else {
    header("Location: index");
    mysqli_close($con);
    exit();
}

// Extract data from API response
$pageData = $responseData['page_data'];
$sections = $responseData['sections'];
$hasPurchased = $responseData['has_purchased'];
// $totalSections = $responseData['total_sections'];
$subscriberCount = isset($responseData['subscriber_count']) ? $responseData['subscriber_count'] : 0;
$page_stats = isset($responseData['page_stats']) ? $responseData['page_stats'] : [];

//echo json_encode($sections);

// Count content types for stats
$totalVideos = isset($page_stats['total_videos_available']) ? $page_stats['total_videos_available'] : 0;
$totalPdfs = isset($page_stats['total_pdfs_available']) ? $page_stats['total_pdfs_available'] : 0;
$totalImages = isset($page_stats['total_image_available']) ? $page_stats['total_image_available'] : 0;
$totalSections = isset($page_stats['total_sections_available']) ? $page_stats['total_sections_available'] : 0;

$user_id = isset($_SESSION['user']) ? encrypt($_SESSION['user']) : '';

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageData['Title']); ?> - Premium Forex Trading Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/premium-white.css">
    <style>
        /* Essential Button Styles */
        .register-btn {
            width: 100%;
            background: #587a56;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            background: #446347;
            transform: translateY(-2px);
        }

        .register-btn i {
            margin-right: 0.5rem;
        }

        /* No Content Message */
        .no-contents {
            padding: 3rem;
            text-align: center;
            background-color: white;
            border-radius: 12px;
            margin: 2rem 0;
        }

        .no-contents i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 1.5rem;
        }

        /* Discount Badge Animation */
        .discount-badge {
            position: relative;
            top: 10px;
            background: linear-gradient(135deg, #ff006e 0%, #8338ec 100%);
            color: #fff;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 1;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #8338ec;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 999;
        }

        .back-to-top.show {
            opacity: 1;
        }

        /* Email/OTP Verification Section */
        .verification-section {
            background: linear-gradient(118deg, rgb(212 201 255) 0%, rgb(45 0 82) 100%);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
            margin-top: 2rem;
            display: none;
        }

        .verification-title {
            color: #fff;
            font-weight: 600;
            margin-bottom: 1rem;
            text-align: center;
        }

        .verification-subtitle {
            color: #fff;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .otp-input-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 1.5rem 0;
        }

        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .new-customer-fields {
            display: none;
        }

        /* Content Summary */
        .selected-content-summary {
            background-color: #ebebeb;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #dee2e6;
        }

        .content-summary-details {
            display: flex;
            flex-direction: column;
        }

        .content-summary-title {
            font-weight: 600;
            color: var(--dark-bg);
        }

        .content-summary-price {
            font-weight: 700;
            color: #43c199;
            font-size: 20px;
            margin-top: 15px;
        }

        .back-button {
            display: flex;
            align-items: center;
            color: #000;
            font-weight: 600;
            cursor: pointer;
        }

        .back-button i {
            margin-right: 5px;
        }

        .timer-text {
            white-space: nowrap;
            margin-left: 5px;
            color: #000000;
            background-color: #dddddd;
            font-weight: 600;
            width: 100%;
        }
      
        .timer-text:hover {
            white-space: nowrap;
            color: #000000;
            background-color: #dddddd;
            width: 100%;
        }

        .premuim-label {
            color: #000;
        }

        .resnd-btn {
            border: 1px solid #fff;
            color: #fff;
        }

        .resnd-btn:hover {
            background: #fff;
            color: #000;
        }



        /* Responsive Styles */
        @media (max-width: 992px) {
            .premium-cnt-orbtn {
                flex-direction: column;
                gap: 10px !important;
            }
        }

        @media (max-width: 768px) {
            .otp-input {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .selected-content-summary {
                flex-direction: column;
                gap: 15px;
            }

            .content-summary-details {
                text-align: center;
                width: 100%;
            }

            .back-button {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .otp-input {
                width: 35px;
                height: 35px;
                font-size: 18px;
            }

            .content-container {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container fade-to-container">
        <div class="hero-header">
            <h1><?php echo htmlspecialchars($pageData['Title']); ?></h1>
            <h2>Mr. <?= $mailCompanyRAName ?>'s contents</h2>
        </div>

        <!-- Hero Banner -->
        <div class="hero-banner glass-container animate-fade-in mb-3">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <?php if ($pageData['Is_Banner'] == 1 && !empty($pageData['Banner_Img'])): ?>
                        <img src="<?php echo "controllers/get_file?src=" . base64_encode(encrypt($pageData['Banner_Img'])) . "&scope=" . base64_encode(encrypt('premium_content/banner_image')); ?>"
                            class="img-fluid hero-image" alt="<?php echo htmlspecialchars($pageData['Title']); ?>">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600&h=400&fit=crop"
                            class="img-fluid hero-image" alt="Default Banner">
                    <?php endif; ?>
                </div>
                <div class="col-lg-6">
                    <div class="p-3">
                        <p class="lead mb-4 animate-slide-in"
                            style="color: #000; font-size: 1.2rem; line-height: 1.7; animation-delay: 0.2s;">
                            <?php echo stripslashes($pageData['Description']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php foreach ($sections as $index => $section) { ?>
            <section class="premium-section mt-5">
                <div class="content-card animate-fade-in">
                    <div class="text-center mb-5">
                        <h2 class="premium-title"><?php echo htmlspecialchars($section['Section_Title']); ?></h2>
                        <?php if (!$hasPurchased): ?>
                            <div class="alert alert-warning mt-3">
                                <i class="fas fa-lock me-2"></i>
                                You are viewing free content only. Purchase to access all premium content.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="section-container mb-5">
                        <div class="row">
                            <?php foreach ($section['contents'] as $content) { ?>
                                <div class="col-md-12 mb-4">
                                    <?php
                                    switch (strtolower($content['Content_Type'])) {
                                        case 'video':
                                    ?>
                                            <div class="video-container">
                                                <iframe src="<?php echo $content['Content']; ?>"
                                                    frameborder="0" width="100%" height="500"
                                                    allow="autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen style="border-radius: 20px; display: block; margin: 0 auto;">
                                                </iframe>
                                            </div>
                                        <?php
                                            break;

                                        case 'image':
                                        ?>
                                            <div class="text-center">
                                                <img class="premium-image"
                                                    src="<?php echo getFileUrl('image', $content['Content']); ?>"
                                                    style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 15px;"
                                                    alt="Premium Content Image">
                                            </div>
                                        <?php
                                            break;

                                        case 'pdf':
                                        ?>
                                            <div class="premium-alert d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h5 class="mb-2" style="color: black;">
                                                        <i class="fas fa-file-pdf me-2" style="color: var(--accent-gold);"></i>
                                                        Premium PDF Content
                                                    </h5>
                                                    <p class="mb-0" style="color: black;">
                                                        Comprehensive trading knowledge document
                                                    </p>
                                                </div>
                                                <a href="<?php echo getFileUrl('pdf', $content['Content']); ?>"
                                                    class="btn-outline-modern" target="_blank">
                                                    <i class="fa-solid fa-file-pdf"></i> Open PDF
                                                </a>
                                            </div>
                                        <?php
                                            break;

                                        case 'text':
                                        ?>
                                            <div class="col-md-12 mb-4 text-black">
                                                <p class="lead" style="font-size: 1.1rem; line-height: 1.8; color: rgba(0, 0, 0, 0.9);">
                                                    <?php echo $content['Content']; ?>
                                                </p>
                                            </div>
                                        <?php
                                            break;

                                        default:
                                        ?>
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Content type: <?php echo htmlspecialchars($content['Content_Type']); ?>
                                            </div>
                                    <?php
                                            break;
                                    }
                                    ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php } ?>
    </div>


    <!-- Call to Action Section -->
    <div class="cta-section">
        <div class="container">
            <div class="text-center">
                <h3 class="cta-title mb-4">
                    <i class="fas fa-rocket me-3"></i>Ready to Transform Your Trading?
                </h3>
                <p class="lead mb-5"
                    style="color: white; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">
                    <?php echo $hasPurchased ? 'Enjoy your premium content access!' : 'Subscribe now to access all premium content and take your Forex trading skills to the next level!'; ?>
                </p>

                <!-- Dynamic Content Stats -->
                <div class="row justify-content-center mb-5">
                    <?php if ($totalSections > 0) { ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="stats-card">
                                <i class="fas fa-chart-line"></i>
                                <h5 class="mb-1 text-white"><?php echo $totalSections; ?>+ Sections</h5>
                                <!-- <small class="text-muted">Trading Content</small> -->
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($totalPdfs > 0) { ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="stats-card">
                                <i class="fas fa-file-pdf"></i>
                                <h5 class="mb-1 text-white"><?php echo $totalPdfs; ?>+ PDFs</h5>
                                <!-- <small class="text-muted">Guides & Strategies</small> -->
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($totalVideos > 0) { ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="stats-card">
                                <i class="fas fa-video"></i>
                                <h5 class="mb-1 text-white"><?php echo $totalVideos; ?>+ Videos</h5>
                                <!-- <small class="text-muted">Tutorials & Analysis</small> -->
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($totalImages > 0) { ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="stats-card">
                                <i class="fas fa-users"></i>
                                <h5 class="mb-1 text-white"><?php echo $totalImages; ?>+ Images</h5>
                                <!-- <small class="text-muted"></small> -->
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <?php if (!$hasPurchased && isset($responseData['purchase_required'])) { ?>
                    <form id="cart-redirect-form" action="premium-content-cart" method="POST" style="display:none;">
                        <input type="hidden" name="user_id" value="<?= $user_id ?>">
                        <input type="hidden" name="page_id" value="<?= $pId ?>">
                    </form>
                    <!-- Purchase Required Section -->
                    <div class="purchase-section mt-5 p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; color: white;">
                        <div class="text-center">
                            <h4><i class="fas fa-crown me-2"></i>Unlock All Premium Content</h4>
                            <p>Get access to all sections and premium materials</p>
                            <div class="pricing-info mb-3">
                                <?php if ($responseData['discounted_price'] && $responseData['discounted_price'] < $responseData['price']) { ?>
                                    <span class="original-price text-decoration-line-through me-2">₹<?php echo $responseData['price']; ?></span>
                                    <span class="discounted-price fs-3 fw-bold">₹<?php echo $responseData['discounted_price']; ?></span>
                                <?php } else { ?>
                                    <span class="price fs-3 fw-bold">₹<?php echo $responseData['price']; ?></span>
                                <?php } ?>
                            </div>
                            <button class="btn btn-modern pulse-animation" id="purchase-btn">
                                <i class="fas fa-crown me-2"></i>Get Premium Access
                            </button>
                        </div>
                    </div>
                <?php } ?>
                <!-- Dynamic CTA Button -->
                <div class="premium-cnt-orbtn d-flex gap-5 justify-content-center flex-wrap align-items-center">
                    <?php
                    if (!isset($_SESSION['user'])) {
                        if (isset($_SESSION['ppth'])) {
                            unset($_SESSION['ppth']);
                        }
                        $_SESSION['ppth'] = basename($_SERVER['PHP_SELF'], ".php");
                    ?>
                        <button class="btn btn-modern pulse-animation" id="book-btn">
                            <i class="fas fa-lock me-2"></i>Login To View Full Content
                        </button>
                        <!-- OR -->
                        <!-- <button class="btn btn-modern pulse-animation">
                            <i class="fas fa-crown me-2"></i>Buy premium access
                        </button> -->
                    <?php } else if ($hasPurchased) { ?>
                        <button class="btn btn-modern pulse-animation">
                            <i class="fas fa-check me-2"></i>Premium Access Activated
                        </button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (!isset($_SESSION['user'])) { ?>
        <!-- Email Verification Section -->
        <div class="container" style="padding-bottom: 2rem; position: relative;">
            <div class="verification-section" id="email-verification">
                <div class="back-button" id="back-from-email-btn">
                    <i class="fas fa-arrow-left"></i> Back to Content
                </div>
                <h3 class="verification-title">Verify Your Email</h3>
                <p class="verification-subtitle">Please enter your email address to continue</p>

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="email-input" class="form-label premuim-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email-input" placeholder="Enter your email address">
                            </div>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary" id="verify-email-btn">Verify Email</button>
                        </div>
                    </div>
                </div>

                <!-- Selected content Summary -->

            </div>
            <div class="verification-section" id="otp-verification">
                <div class="back-button" id="back-from-otp-btn">
                    <i class="fas fa-arrow-left"></i> Back to Email
                </div>
                <h3 class="verification-title">Enter Verification Code</h3>
                <p class="verification-subtitle">We've sent a verification code to your email</p>

                <div class="new-customer-fields" id="new-customer-fields">
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name-input" class="premuim-label form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="name-input" placeholder="Enter your name as per Aadhaar">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="phone-input" class="premuim-label form-label">Contact Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control" id="phone-input" placeholder="Enter your contact number">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OTP Input -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <label class="form-label text-center d-block">Enter the 6-digit code</label>
                        <div class="otp-input-group">
                            <input type="text" class="otp-input" maxlength="1" data-index="1" inputmode="numeric" pattern="[0-9]*">
                            <input type="text" class="otp-input" maxlength="1" data-index="2" inputmode="numeric" pattern="[0-9]*">
                            <input type="text" class="otp-input" maxlength="1" data-index="3" inputmode="numeric" pattern="[0-9]*">
                            <input type="text" class="otp-input" maxlength="1" data-index="4" inputmode="numeric" pattern="[0-9]*">
                            <input type="text" class="otp-input" maxlength="1" data-index="5" inputmode="numeric" pattern="[0-9]*">
                            <input type="text" class="otp-input" maxlength="1" data-index="6" inputmode="numeric" pattern="[0-9]*">
                        </div>

                        <div class="row mt-3">
                            <div class="col-6 text-end m-auto">
                                <button class="btn resnd-btn w-100 mb-2" id="resend-otp-btn">Resend</button>
                                <button id="resend-timer" class="btn timer-text d-none">Resend in <span id="seconds-counter">60</span> </button>
                            </div>
                            <div class="col-6 text-end">
                                <button class="btn btn-primary w-100" id="submit-otp-btn">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Selected content Summary -->

            </div>
        </div>
    <?php } ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {

            $("#purchase-btn").click(function() {
                $("#cart-redirect-form").submit();
            });

            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 70
                    }, 800);
                }
            });

            // Back to top functionality
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('.back-to-top').addClass('show');
                } else {
                    $('.back-to-top').removeClass('show');
                }
            });

            $('.back-to-top').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 800);
                return false;
            });

            // Phone number validation
            $('#phone-input').on('input', function() {
                let val = $(this).val();
                val = val.replace(/\D/g, '');
                if (val.length === 1 && !/^[6-9]$/.test(val)) {
                    val = '';
                }
                if (val.length > 10) {
                    val = val.slice(0, 10);
                }
                $(this).val(val);
            });

            // Login/Book button click handler
            $('#book-btn').click(function() {
                sessionStorage.setItem('returnToPage', window.location.href);
                sessionStorage.setItem('attemptedAction', 'view_premium_content');

                $('.main-sections, .cta-section, .fade-to-container').fadeOut(300, function() {
                    $('#email-verification').fadeIn(300);
                });
            });

            $('#back-from-email-btn').click(function() {
                $('#email-verification').fadeOut(300, function() {
                    $('.main-sections, .cta-section, .fade-to-container').fadeIn(300);
                });
            });

            $('#back-from-otp-btn').click(function() {
                $('#otp-verification').fadeOut(300, function() {
                    $('#email-verification').fadeIn(300);
                });
            });

            function handleEmailVerification() {
                const email = $('#email-input').val().trim();

                if (!email) {
                    showError('Email Required', 'Please enter your email address');
                    return;
                }

                if (!isValidEmail(email)) {
                    showError('Invalid Email', 'Please enter a valid email address');
                    return;
                }
                sessionStorage.setItem('userEmail', email);
                const $btn = $('#verify-email-btn');
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending OTP...');

                $.ajax({
                    url: "controllers/emailVerify",
                    type: "POST",
                    data: {
                        email: email
                    },
                    timeout: 10000,
                    success: function(response) {
                        try {
                            let res = JSON.parse(response);

                            if (res.status === "existing_user") {
                                $('#new-customer-fields').slideUp();
                                transitionToOTP();
                            } else if (res.status === "new_user") {
                                $('#new-customer-fields').slideDown();
                                transitionToOTP();
                            } else {
                                showError('Verification Failed', res.message || 'Unable to send verification code');
                            }
                        } catch (e) {
                            showError('Server Error', 'Invalid response from server');
                        }
                    },
                    error: function(xhr, status, error) {
                        if (status === 'timeout') {
                            showError('Request Timeout', 'Please check your connection and try again');
                        } else {
                            showError('Connection Error', 'Unable to connect to server. Please try again.');
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html('Verify Email');
                    }
                });

                startResendTimer();
            }

            function transitionToOTP() {
                $('#email-verification').fadeOut(300, function() {
                    $('#otp-verification').fadeIn(300);
                    $('.otp-input[data-index="1"]').focus();
                });
            }

            function startResendTimer() {
                $('#resend-otp-btn').hide();
                $('#resend-timer').removeClass('d-none');

                let seconds = 60;
                $('#seconds-counter').text(seconds);

                const countdownInterval = setInterval(function() {
                    seconds--;
                    $('#seconds-counter').text(seconds);

                    if (seconds <= 0) {
                        clearInterval(countdownInterval);
                        $('#resend-timer').addClass('d-none');
                        $('#resend-otp-btn').show().prop('disabled', false).html('Resend OTP');
                    }
                }, 1000);

                sessionStorage.setItem('resendInterval', countdownInterval);
            }

            // Event handlers
            $('#verify-email-btn').click(handleEmailVerification);

            $('#email-input').keypress(function(e) {
                if (e.which === 13) { // Enter key
                    handleEmailVerification();
                }
            });

            $('#resend-otp-btn').click(function() {
                const email = sessionStorage.getItem('userEmail');
                if (!email) {
                    showError('Session Expired', 'Please start over');
                    return;
                }

                $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...');

                $.ajax({
                    url: "controllers/emailVerify",
                    type: "POST",
                    data: {
                        email: email
                    },
                    success: function(response) {
                        try {
                            let res = JSON.parse(response);
                            if (res.status === "existing_user" || res.status === "new_user") {
                                showSuccess('OTP Sent', 'Verification code sent successfully');
                                startResendTimer();
                            } else {
                                showError('Resend Failed', res.message || 'Unable to resend verification code');
                                $('#resend-otp-btn').prop('disabled', false).html('Resend OTP');
                            }
                        } catch (e) {
                            showError('Server Error', 'Invalid response from server');
                            $('#resend-otp-btn').prop('disabled', false).html('Resend OTP');
                        }
                    },
                    error: function() {
                        showError('Connection Error', 'Unable to resend OTP. Please try again.');
                        $('#resend-otp-btn').prop('disabled', false).html('Resend OTP');
                    }
                });
            });

            // OTP submission with validation
            $('#submit-otp-btn').click(function() {
                let otp = '';
                $('.otp-input').each(function() {
                    otp += $(this).val();
                });

                if (otp.length !== 6) {
                    showError('Incomplete OTP', 'Please enter the complete 6-digit verification code');
                    $('.otp-input[data-index="1"]').focus();
                    return;
                }

                // Validate new customer fields if visible
                const isNewCustomer = $('#new-customer-fields').is(':visible');
                let name = '';
                let phone = '';

                if (isNewCustomer) {
                    name = $('#name-input').val().trim();
                    phone = $('#phone-input').val().trim();

                    if (!name || name.length < 2) {
                        showError('Name Required', 'Please enter your full name (minimum 2 characters)');
                        $('#name-input').focus();
                        return;
                    }

                    // Validate phone number
                    const phoneRegex = /^[6-9]\d{9}$/;
                    if (!phone || !phoneRegex.test(phone)) {
                        showError('Invalid Contact Number', 'Please enter a valid 10-digit mobile number starting with 6-9');
                        $('#phone-input').focus();
                        return;
                    }
                }

                // Show loading state
                $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Verifying...');
                const urlParams = new URLSearchParams(window.location.search);
                const scope = urlParams.get('scope');
              
                const requestData = {
                    email: sessionStorage.getItem('userEmail'),
                    otp: otp,
                    name: name,
                    mobile: phone,
                    link: scope
                };

                $.ajax({
                    url: "controllers/webinar-emailOtpVerify",
                    type: "POST",
                    data: requestData,
                    timeout: 15000,
                    success: function(response) {
                        try {
                            let res = JSON.parse(response);

                            if (res.status) {
                                showSuccess('Login Successful', 'Welcome Back.');
                                clearSessionData();
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);

                            } else {
                                showError('Verification Failed', res.error || 'Invalid verification code');
                                clearOTPInputs();
                                $('.otp-input[data-index="1"]').focus();
                            }
                        } catch (e) {
                            showError('Server Error', 'Invalid response from server');
                            clearOTPInputs();
                        }
                    },
                    error: function(xhr, status, error) {
                        if (status === 'timeout') {
                            showError('Request Timeout', 'Verification is taking too long. Please try again.');
                        } else {
                            showError('Connection Error', 'Unable to verify code. Please check your connection and try again.');
                        }
                        clearOTPInputs();
                    },
                    complete: function() {
                        $('#submit-otp-btn').prop('disabled', false).html('Submit');
                    }
                });
            });

            $('.otp-input').on('input', function() {
                let $this = $(this);
                let value = $this.val();
                let index = parseInt($this.data('index'));
                value = value.replace(/\D/g, '');
                if (value.length > 1) {
                    value = value.charAt(0);
                }

                $this.val(value);
                if (value !== "" && index < 6) {
                    $(`.otp-input[data-index="${index + 1}"]`).focus();
                }

                if (index === 6 && value !== "") {
                    let allFilled = true;
                    $('.otp-input').each(function() {
                        if ($(this).val() === "") {
                            allFilled = false;
                            return false;
                        }
                    });

                    if (allFilled) {
                        setTimeout(() => $('#submit-otp-btn').click(), 100);
                    }
                }
            });

            $('.otp-input').on('keydown', function(e) {
                let $this = $(this);
                let index = parseInt($this.data('index'));

                if (e.key === "Backspace") {
                    if (!$this.val() && index > 1) {
                        $(`.otp-input[data-index="${index - 1}"]`).focus();
                    }
                }

                if (e.key === "Enter") {
                    $('#submit-otp-btn').click();
                }

                if (!e.ctrlKey && !e.metaKey && e.key.length === 1 && !/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });

            $('.otp-input').on('paste', function(e) {
                e.preventDefault();
                let pastedData = (e.originalEvent || e).clipboardData.getData('text');
                let digits = pastedData.replace(/\D/g, '').split('');

                $('.otp-input').each(function(index) {
                    if (digits[index]) {
                        $(this).val(digits[index]);
                    }
                });

                let nextEmptyIndex = Math.min(digits.length, 6);
                if (nextEmptyIndex < 6) {
                    $(`.otp-input[data-index="${nextEmptyIndex + 1}"]`).focus();
                } else {
                    $('.otp-input').last().focus();
                }
            });

            function isValidEmail(email) {
                const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                return regex.test(email);
            }

            function showError(title, message) {
                Swal.fire({
                    icon: 'error',
                    title: title,
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }

            function showSuccess(title, message) {
                Swal.fire({
                    icon: 'success',
                    title: title,
                    text: message,
                    confirmButtonColor: '#28a745'
                });
            }

            function clearOTPInputs() {
                $('.otp-input').val('');
            }

            function clearSessionData() {
                sessionStorage.removeItem('userEmail');
                sessionStorage.removeItem('userName');
                sessionStorage.removeItem('userPhone');
                sessionStorage.removeItem('returnToPage');
                sessionStorage.removeItem('attemptedAction');
                const intervalId = sessionStorage.getItem('resendInterval');
                if (intervalId) {
                    clearInterval(parseInt(intervalId));
                    sessionStorage.removeItem('resendInterval');
                }
            }
            function initializePage() {
                $('#email-verification, #otp-verification').hide();

                const attemptedAction = sessionStorage.getItem('attemptedAction');
                if (attemptedAction === 'view_premium_content') {
                    clearSessionData();
                }
            }

            initializePage();
            $(window).on('beforeunload', function() {
                if (performance.navigation.type !== 1) {
                    clearSessionData();
                }
            });
        });
    </script>
</body>

</html>
<?php mysqli_close($con); ?>