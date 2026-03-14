<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en"> 

<head>
    <?php include 'head.php' ?>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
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
                                <h5>Program name:</h5>

                            </div>
                            <div class="right-text">
                                <h5>standard</h5>
                            </div>
                        </div>
                        <div class="program-details">
                            <div class="left-text">
                                <h5>Program name:</h5>
                            </div>
                            <div class="right-text">
                                <h5>standard</h5>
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
                                <input type="text" placeholder="">
                            </div>
                            <div class="col-lg-6">
                                <p>Phone</p>
                                <input type="tel" placeholder="">
                            </div>
                        </div>
                        <div class="big-row row">
                            <div class="col-lg-12">
                                <p>Email</p>
                                <input type="text" placeholder="">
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
                                    <h5>3 Months</h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="fs-pay">Plan Cost:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 class="fs-pay"><span class="line-th">₹88</span>
                                        ₹55
                                    </h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="pay-amount">Payable Amount:</h5>
                                </div>
                                <div class="validity-right">
                                    <h5 class="pay-price">₹55</h5>
                                </div>
                            </div>
                            <div class="valid">
                                <div class="validity-left">
                                    <h5 class="pay-cupon">Have A Cupon?</h5>
                                </div>
                                <div class="validity-right">
                                    <h5></h5>
                                </div>
                            </div>
                            <div class="text">
                                <div class="validity-left">
                                    <input type="text" placeholder="Enter Cupon Code">
                                </div>
                                <a href="#" class="button">
                                    <button type="button" class="btn-cart aply-btn">Apply</button>
                                </a>
                            </div>
                        </div>
                        <div class="address">
                            <div class="proceedpay">
                                <a href="#" class="button">
                                    <button class="btn-cart">Proccess To Pay</button>
                                </a>
                            </div>
                            <div class="addpay">
                                <a href="#" class="button">
                                    <button class="btn-cart">Add Address To Pay</button>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=======cart-body=======-->
    <!--=======footer start=======-->
    <?php include 'footer.php' ?>
    <!--=======footer end=======-->

    <!--======= js =======-->
    <!--========bootstrap js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">

    </script>
    <!--========bootstrap js end=========-->
</body>

</html>