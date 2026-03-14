<?php
session_start();
include "common_link.php";

$data = array();
$jsonData = json_encode($data);
$jsonData = encrypt($jsonData);

$calhttp = new httpCall("webinar_list_fetch_Api.php", $jsonData);
$httpReturn = $calhttp->httpPost();

$decryptHttp = decrypt($httpReturn);
$data = json_decode($decryptHttp, true);
//echo "<pre>";
//print_r($data);
//exit;
$webinars = $data['webinars'] ? $data['webinars'] : array();

if (isset($_SESSION['attr'])) {
    unset($_SESSION['attr']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paid Webinars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!--<link rel="stylesheet" href="css/style.css">-->
    <link rel="stylesheet" href="css/webinar-listing.css">
</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 only-logo">
                    <a href="index"><img src="images/subscribe-program-logo.png" alt="logo"></a>
                </div>
                <div class="col-lg-10 text-center hero-text-container">
                    <h1 class="prgm-head display-5 fw-bold">Webinar Registration</h1>
                    <p class="lead" style="color: #fff;">Expand your knowledge with our exclusive webinar sessions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main sections container -->
    <div class="main-sections">

        <!-- Webinars Section -->
        <section id="webinars" class="webinars-section">
            <div class="container">
                <h2 class="section-title">Upcoming Webinars</h2>
                <p class="section-subtitle">Register for our upcoming live sessions</p>

                <div class="webinar-container">
                    <div class="row">
                        <?php if (count($webinars) > 0) {
                            if (!empty($webinars) && isset($webinars['Meeting_ID'])) {
                                $webinars = [$webinars];
                            }
                            foreach ($webinars as $webinar) {
                                $actualPrice = htmlspecialchars($webinar['Actual_Price'], ENT_QUOTES, 'UTF-8');
                                $discountedPrice = htmlspecialchars($webinar['Discounted_Price'], ENT_QUOTES, 'UTF-8');
                                $gstApplied = $webinar['GST_Applied'];
                                $gstPercent = $webinar['GST_Percent'];
                              	$imgPath = $pubHtml . "get-image?src=" . base64_encode(encrypt($webinar['Image_Path'])) . "&scope=" . base64_encode(encrypt('webinar_image'));

                                //if ($gstApplied == 1) {
                                //    $gstAmount = ($discountedPrice * $gstPercent) / 100;
                                //    $finalPrice = $discountedPrice + $gstAmount;
                                //} else {
                                $finalPrice = $discountedPrice;
                                //}

                                $displayPrice = floor($finalPrice);

                                $free_seats = ($webinar['Member_Limit'] - $webinar['Reserved_Seat']);

                                // Calculate discount percentage
                                $discountPercentage = 0;
                                if ($actualPrice > 0) {
                                    $discountPercentage = round((($actualPrice - $discountedPrice) / $actualPrice) * 100);
                                }

                                // Format date and time
                                $meetingDate = date("d M Y", strtotime($webinar['Meeting_Date']));
                                $meetingTime = date("h:i A", strtotime($webinar['Meeting_Time']));
                                $webinarId = base64_encode(encrypt($webinar['Meeting_ID']));
                        ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="webinar-card" data-webinar-id="<?php echo $webinarId; ?>" data-webinar-title="<?php echo htmlspecialchars($webinar['Title'], ENT_QUOTES, 'UTF-8'); ?>" data-webinar-price="<?php echo $displayPrice; ?>">

                                        <div class="webinar-header" style="background-image: url(<?php echo $imgPath ?>);">
                                            <h3 class="webinar-title"><?php echo htmlspecialchars($webinar['Title'], ENT_QUOTES, 'UTF-8'); ?></h3>

                                        </div>
                                        <div class="webinar-body">
                                           <div class="webinar-meta">
                                                <div class="row">
                                                    <div class="col-lg-6 col-6">
                                                        <div><i class="fas fa-calendar-alt"></i> <?php echo $meetingDate; ?></div>
                                                    </div>
                                                    <div class="col-lg-6 col-6">
                                                        <div><i class="fas fa-clock"></i> <?php echo $meetingTime; ?></div>
                                                    </div>
                                                    <div class="col-lg-6 col-6">
                                                        <div><i class="fas fa-hourglass-half"></i> <?php echo $webinar['Meeting_Duration']; ?></div>
                                                    </div>
                                                    <div class="col-lg-6 col-6">
                                                        <div><i class="fas fa-users"></i> Seats: <?php echo $webinar['Member_Limit']; ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="webinar-description"><?php echo substr(htmlspecialchars($webinar['Description'], ENT_QUOTES, 'UTF-8'), 0, 120) . '...'; ?></p>
                                            <div class="webinar-pricing">
                                                <div class="price-box">
                                                    <?php if ($actualPrice > $displayPrice) { ?>
                                                        <span class="original-price">₹<?php echo number_format($actualPrice, 0); ?></span>
                                                    <?php } ?>
                                                    <span class="actual-price">₹<?php echo number_format($displayPrice, 0); ?></span>

                                                    <?php if ($actualPrice > $displayPrice && $discountPercentage > 0) { ?>
                                                        <span class="discount-badge"><?php echo $discountPercentage; ?>% OFF</span>
                                                    <?php } ?>
                                                </div>
                                                <?php if ($free_seats > 0 && $free_seats < 40) { ?>
                                                    <div class="seats-left">
                                                        <i class="fas fa-users"></i> Available seats: <?php echo $free_seats; ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <?php if (isset($_SESSION['user']) && $_SESSION['user'] != '') { ?>
                                            <form action="webinar-cart" method="POST">
                                                <input type="hidden" name="webinar_id" value="<?php echo $webinarId; ?>">
                                                <div class="webinar-footer">
                                                    <button type="submit" class="register-btn"><i class="fas fa-check-circle"></i> Book Now</button>
                                                </div>
                                            </form>
                                        <?php } else { ?>
                                            <div class="webinar-footer">
                                                <button id="book-btn" class="register-btn"><i class="fas fa-check-circle"></i> Book Now</button>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="col-12 text-center">
                                <div class="no-webinars">
                                    <i class="fas fa-calendar-times"></i>
                                    <h3>No Upcoming Webinars</h3>
                                    <p>Check back later for new webinars or contact us for more information.</p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to top button -->
        <div class="back-to-top">
            <i class="fas fa-chevron-up"></i>
        </div>
    </div>
    <?php if (!isset($_SESSION['user'])) { ?>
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

                <!-- Selected Webinar Summary -->
                <div class="selected-webinar-summary">
                    <div class="webinar-summary-details">
                        <span class="webinar-summary-title" id="verification-webinar-title"></span>
                        <span class="webinar-summary-price" id="verification-webinar-price"></span>
                    </div>
                    <div class="back-button" id="back-from-email-btn">
                        <i class="fas fa-arrow-left"></i> Back to Webinars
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

                <!-- Selected Webinar Summary -->
                <div class="selected-webinar-summary">
                    <div class="webinar-summary-details">
                        <span class="webinar-summary-title" id="otp-webinar-title"></span>
                        <span class="webinar-summary-price" id="otp-webinar-price"></span>
                    </div>
                    <div class="back-button" id="back-from-otp-btn">
                        <i class="fas fa-arrow-left"></i> Back to Email
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <footer class="webinar-footer">
        <div class="webinar-container">
            <div class="webinar-logo">
                <img src="images/logo.png" alt="Logo" />
            </div>

            <div class="webinar-contact">
                <p>Email: contact@example.com</p>
                <p>Phone: +91 98765 43210</p>
            </div>

            <div class="webinar-copy">
                <p>&copy; 2025 TradeSet. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="app_js/webinar-listing.js"></script>
</body>

</html>