<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <title>All Plans</title>
    <!--=======main css=======-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/plan-details.css">

</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->

    <!-- HERO SECTION -->
    <section class="pd-hero">
        <h1>Explore our flexible plans</h1>
        <!-- <p>Master your trade with precision & smart strategies</p> -->
    </section>



    <!-- PLAN IMAGE + BENEFITS -->
    <div class="container py-5">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5">
                <div class="item text-white plan-item py-5 inner-plamitem">
                    <div class="card plan-card-box">
                        <div class="card-body text-center">
                            <div class="plan-card">

                                <h3 class="card-title ">Plan Name</h3>
                                <div class="plan-price flex-column d-flex align-items-center">
                                    <h4 class="card-price">$9.99/month</h4>
                                    <div class="cut-price">
                                        <p> ₹ 4000.00</p>
                                    </div>
                                </div>

                                <div class="plan-p-text py-5">
                                    <div class="ptext-top">
                                        <p class="card-text">Get started with our basic features.</p>
                                    </div>

                                    <p class="card-text">Get started with our basic features.</p>
                                    <div class="ptext-bottom">
                                        <p class="card-text">Get started with our basic features.</p>
                                    </div>

                                </div>
                                <div class="plan-btn">
                                    <a href="#" class="btn">View Plan</a>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="pd-section-title">
                    <h2>Plan Benefits</h2>
                </div>
                <div class="pd-benefit-box">
                    <ul>
                        <li>Index options buy/sell</li>
                        <li>Entry, stoploss & target included</li>
                        <li>Stock options with proper signals</li>
                        <li>Momentum & future buy/sell alerts</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- WHAT'S INCLUDED -->
    <div class="container py-4">

        <div class="text-center mt-5">

            <div class="pd-section-title">
                <h2>Plan</h2>

            </div>
            <p class="w-75 mx-auto">Choose Your Favorite Option</p>
        </div>


        <!--=======plan body start=======-->


        <div class="row justify-content-center mt-4 g-4">

            <div class="col-md-4">
                <div class="pd-plan-box text-center">
                    <div class="pd-plan-image">
                        <!-- <img src="plan1.jpg" alt="1 Month Plan"> -->
                    </div>

                    <div class="plan-details">
                        <div class="plan-box">
                            <h4>1 Month</h4>
                            <p>₹7,080</p>
                            <div class="pd-old-price">
                                <p>₹15,000</p>
                            </div>
                        </div>


                        <div class="pd-btn-buy mt-4">
                            <a href="#"><button class="">Login To Buy</button></a>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>

    <!--=======plan body end=======-->



    <!--=======footer start=======-->
    <?php include 'footer.php' ?>
    <!--=======footer end=======-->

    <!--======= js =======-->
    <!--========bootstrap js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">

    </script>
    <!--========bootstrap js end=========-->

    <!-- ---js link ---  -->
    <script src="js/script.js"></script>

</body>

</html>