<?php
session_start();
include "common_link.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['scope']) && $_GET['scope'] != '') {
    $pId = base64_decode($_GET['scope']);
    if (decrypt($pId) == null || decrypt($pId) == '') {
        header("Location: index");
    }

    $data['id'] = decrypt($pId);
    $jsonData = json_encode($data);
    $jsonData = encrypt($jsonData);

    $calhttp = new httpCall("fetch_plan_list_Api.php", $jsonData);
    $httpReturn = $calhttp->httpPost();

    $decryptHttp = decrypt($httpReturn);
    $data = json_decode($decryptHttp, true);

    $programData = $data['programData'];
    $plans = $data['plans'];
    //print_r($plans);
    $programId = $programData['Program_ID'];
    $programName = htmlspecialchars($programData['Program_Name'], ENT_QUOTES, 'UTF-8');
    $programShortDetails = $programData['Program_Short_Details'];
    $programDescription = $programData['Program_Description'];
    $programOtherDescription = $programData['Other_Details'];
    $videoLink = htmlspecialchars($programData['Video_Link'], ENT_QUOTES, 'UTF-8');
    $imageLink = $img_url . "get_program_image?src=" . base64_encode(encrypt($programData['Image_Link']));

    if (isset($_SESSION['attr'])) {
        unset($_SESSION['attr']);
    }

    if (!isset($_SESSION['user'])) {
        $_SESSION['attr'] = isset($_GET['scope']) ? 'scope=' . rawurlencode($_GET['scope']) : '';
    }
} else {
    header("Location: index");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe to <?php echo $programName; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/subscribe-program.css">

</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
          
            <div class="row">
              	<div class="col-lg-2 only-logo"> <!-- do not use this class without consultingf because i gave this class name to a col -->
                    <a href="index"><img src="images/logo.png" alt="logo"></a>
                </div>
                <div class="col-lg-10 text-center hero-text-container">
                    <h1 class="prgm-head display-5 fw-bold"><?php echo $programName; ?></h1>
                    <p class="lead" style="color: #fff;">Choose a plan that suits your needs and goals</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main sections container -->
    <div class="main-sections">

        <!-- Plans Section -->
        <section id="plans" class="plans-section">
            <div class="container">
                <h2 class="section-title">Available Plans</h2>
                <p class="section-subtitle">Select the duration that works best for you</p>

                <div class="plan-container">
                    <table class="plan-table">
                        <div class="row justify-content-center">
                            <?php
							$popular_view="";
                            foreach ($plans as $index => $plan) {
                                $planId = $plan['Plan_ID'];
                              	 $trial_pack_status="";
                              	 
                                $displayDuration = htmlspecialchars($plan['Display_Duration'], ENT_QUOTES, 'UTF-8');
                                $actualPrice = htmlspecialchars($plan['Actual_Price'], ENT_QUOTES, 'UTF-8');
                                $discountedPrice = htmlspecialchars($plan['Discounted_Price'], ENT_QUOTES, 'UTF-8');
                                $gstApplied = $plan['GST_Applied'];
                                $gstPercent = $plan['GST_Percent'];
                              
                              	if( $plan['Trial_Pack']==1)
                                {
                                  $trial_pack_status=1;
                                  $trial_pack_text="Trial Plan";
                                  
                                  $popular_view=1;
                                }
                                else
                                {
                                  $trial_pack_text="";
                                  //$popular_view=1;
                                }

                                if ($gstApplied == 1) {
                                    $gstAmount = ($discountedPrice * $gstPercent) / 100;
                                    $finalPrice = $discountedPrice + $gstAmount;
                                } else {
                                    $finalPrice = $discountedPrice;
                                }

                                $displayPrice = floor($finalPrice);

                                $discountPercentage = 0;
                                if ($actualPrice > 0) {
                                    $discountPercentage = round((($actualPrice - $discountedPrice) / $actualPrice) * 100);
                                }
                            ?>
                                <div class="col-lg-4">

                                    <div class="plan-row" data-plan-id="<?php echo $planId; ?>" data-plan-duration="<?php echo $displayDuration; ?>" data-plan-price="<?php echo $displayPrice; ?>">					
                                        <?php
                             
                              
                                            if ($index == $popular_view) { ?>
                                            <span class="badge">Popular Choice</span>
                                        <?php } ?>
                                        <div class="main-prgm">
                                            <div class="plan-duration"><?php 
                    if ($trial_pack_status == 1) {
                      echo $trial_pack_text . ' ';
                    }
                    echo $displayDuration;
                  ?> Subscription</div>
                                            <div>
                                                <div class="plan-price">
                                                    <span class="price-currency">₹</span><?php echo number_format($displayPrice, 0); ?>
                                                </div>
                                                <?php if ($actualPrice > $displayPrice) { ?>
                                                    <div class="d-flex justify-content-center mt-3">
                                                        <span class="original-price">₹<?php echo number_format($actualPrice, 0); ?></span>
                                                        <span class="discount-badge"><?php echo $discountPercentage; ?>% OFF</span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <div class="text-center button-catch mt-3">
                                                <button class="select-plan-btn">
                                                    <i class="fas fa-check-circle"></i> Select
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </table>
                </div>
            </div>
        </section>
        <!-- Program Details Section -->
        <section class="">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <img src="<?php echo $imageLink; ?>" alt="<?php echo $programName; ?>" class="program-image">
                    </div>
                    <div class="col-lg-7">
                        <h2 class="program-title">About This Program</h2>
                        <p class="lead mb-4"><?php echo $programShortDetails; ?></p>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-lg-8">
                        <div class="program-description">
                            <h3 class="mb-4">Program Description</h3>
                            <div class="mb-4">
                                <?php echo $programDescription; ?>
                            </div>
                            <?php if (!empty($programOtherDescription)) : ?>
                                <h3 class="mb-3">Additional Information</h3>
                                <div>
                                    <?php echo $programOtherDescription; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="program-description">
                            <h3 class="benefits-title">Plan Benefits</h3>
                            <ul class="benefits-list">
                                <?php
                                $benefitsHTML = $programDescription;
                                echo $benefitsHTML;
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to top button -->
        <div class="back-to-top">
            <i class="fas fa-chevron-up"></i>
        </div>
    </div>

    <!-- Email Verification Section -->
    <div class="container" style="padding-bottom: 2rem;">
        <div class="verification-section" id="email-verification">
            <h3 class="verification-title">Verify Your Email</h3>
            <p class="verification-subtitle">Please enter your email address to continue</p>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="email-input" class="form-label">Email Address</label>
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

            <!-- Selected Plan Summary -->
            <div class="selected-plan-summary">
                <div class="plan-summary-details">
                    <span class="plan-summary-duration" id="verification-plan-duration"></span>
                    <span class="plan-summary-price" id="verification-plan-price"></span>
                </div>
                <div class="back-button" id="back-from-email-btn">
                    <i class="fas fa-arrow-left"></i> Back to Plans
                </div>
            </div>
        </div>

        <div class="verification-section" id="otp-verification">
            <h3 class="verification-title">Enter Verification Code</h3>
            <p class="verification-subtitle">We've sent a verification code to your email</p>

            <div class="new-customer-fields" id="new-customer-fields">
                <div class="row justify-content-center mb-4">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name-input" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="name-input" placeholder="Enter your name as per Aadhaar">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="phone-input" class="form-label">Contact Number</label>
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
                            <button class="btn btn-outline-secondary w-100 mb-2" id="resend-otp-btn">Resend</button>
                            <small id="resend-timer" class="timer-text d-none">Send again in <span id="seconds-counter">60</span> second</small>
                        </div>
                        <div class="col-6 text-end">
                            <button class="btn btn-primary w-100 mb-2" id="submit-otp-btn">Submit</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Selected Plan Summary -->
            <div class="selected-plan-summary">
                <div class="plan-summary-details">
                    <span class="plan-summary-duration" id="otp-plan-duration"></span>
                    <span class="plan-summary-price" id="otp-plan-price"></span>
                </div>
                <div class="back-button" id="back-from-otp-btn">
                    <i class="fas fa-arrow-left"></i> Back to Email
                </div>
            </div>
        </div>
    </div>
  
  
   <footer class="subscribe-program-footer">
  <div class="subscribe-program-container">
    
    <div class="subscribe-program-logo">
      <img src="images/logo.png" alt="Logo" />
    </div>

    <div class="subscribe-program-contact">
      <p>Email:<?php echo $companyEmail; ?> </p>
      <p>Phone: <?php echo $companyPhone;?> </p>
    </div>

    <div class="subscribe-program-copy">
      <p>&copy; 2025 <?php echo $mailCompanyBrand; ?>. All Rights Reserved.</p>
    </div>

  </div>
</footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="app_js/subscribe-program.js"></script>
</body>

</html>