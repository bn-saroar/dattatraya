<header>

    <!--------main header start------>

    <nav class="navbar navbar-expand-lg fixed-top scroll-active-holder">
        <div class="container">

            <div class="logo p-2">
                <a class="navbar-brand" href="#">Logo</a>

            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse nav-head" id="navbarSupportedContent">


                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 nav-menu">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php"><i class="fa-solid fa-house"></i>
                            Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about"><i class="fa-solid fa-user-tie"></i> About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#plan"><i class="fa-solid fa-chart-line"></i> Service</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fa-solid fa-shield-halved"></i> Legals
                        </a>
                        <!-- --dropdown-menu-- -->

                        <ul class="dropdown-menu nav-dropdown">
                            <li><a class="dropdown-item" href="#">Disclaimer</a></li>
                            <li><a class="dropdown-item" href="#">Cancellation & Refund Policy</a></li>
                            <li><a class="dropdown-item" href="financial_fraud_awareness">Financial Fraud
                                    Awareness</a></li>
                            <li><a class="dropdown-item" href="grievances">Grievances</a></li>
                            <li><a class="dropdown-item" href="investor-charter">Investor Charter</a></li>
                            <li><a class="dropdown-item" href="complaint-data">Complaint Data</a></li>
                            <li><a class="dropdown-item" href="mitc">MITC</a></li>
                            <li><a class="dropdown-item" href="privacy-policy">Privacy Policy</a></li>
                            <li><a class="dropdown-item" href="social_media_grievance">Social Media Grievancey</a>
                            </li>
                            <li><a class="dropdown-item" href="terms-conditions">Terms & Conditions</a></li>
                        </ul>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq" aria-disabled="true"><i class="fa-regular fa-circle-question"></i>
                            FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact" aria-disabled="true"><i class="fa-solid fa-phone"></i> Contact</a>
                    </li>
                    <!-- <li class="nav-item">
                            <a class="nav-link" href="#blogs"><i class="fa-regular fa-newspaper"></i> Blog</a>
                        </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials"><i
                                class="fa-solid fa-quote-left"></i>Testimonials</a>
                    </li>

                </ul>
                <!-- <form class="d-flex"> -->
                <?php if (isset($_SESSION['user'])) {
                ?>
                    <div class="dropdown">
                        <button class="btn headerForindx-log dropdown-toggle bg-white text-black" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                            aria-expanded="false" style="width: 100%; border: 1px solid;">
                            <?php echo "Welcome " . $_SESSION['name']; ?>
                            <!--<i class="fa fa-caret-down" aria-hidden="true"></i>-->
                        </button>
                        <ul class="dropdown-menu customFix-DrpDwn_mnu" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item custmFx-Drp_mnu text-black" href="dashboard"><i class="fa fa-th-list" aria-hidden="true"></i> Dashboard</a></li>
                            <li><a class="dropdown-item custmFx-Drp_mnu text-black" href="logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Log out</a></li>
                        </ul>
                    </div>
                <?php }
                if (!isset($_SESSION['user'])) {
                    if (isset($_SESSION['ppth'])) {
                        unset($_SESSION['ppth']);
                    }
                    $_SESSION['ppth'] = basename($_SERVER['PHP_SELF'], ".php");
                    // echo $_SESSION['ppth'];

                ?>
                    <div class="nav-btn">
                        <a href="login">
                            <button class="btn" type="submit">Login</button>
                        </a>
                    </div>
                <?php
                }
                ?>
                <!-- </form> -->
            </div>
        </div>
    </nav>

    <!--------main header end------>
</header>