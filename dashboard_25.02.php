<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <!--=======main css=======-->
    <title>Dashboard details</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->

    <!--=======dashboard start=======-->
    <section class="dashboard-tab py-5">
        <div class="container ">
            <div class="row">
                <!--=======left button start=======-->
                <div class="col-lg-3" data-aos="fade-right" data-aos-offset="300" data-aos-easing="ease-in-sine">
                    <div class="tab-tab-button">
                        <div class="tab-dashitem">
                            <button class="tablinks" onclick="openCity(event, 'Profie-tab')"><i class="fa fa-user" aria-hidden="true"></i>profiles</button>
                        </div>
                        <div class="tab-dashitem">
                            <button class="tablinks" onclick="openCity(event, 'subscription-tab')"><i class="fa fa-bell"
                                    aria-hidden="true"></i>my subscription</button>
                        </div>
                        <div class="tab-dashitem">
                            <button class="tablinks" onclick="openCity(event, 'transactions-tab')"><i class="fa fa-exchange"
                                    aria-hidden="true"></i>transection</button>
                        </div>
                        <div class="tab-dashitem">
                            <button class="tablinks" onclick="openCity(event, 'password-tab')"><i
                                    class="fa-solid fa-unlock"></i>Change Password</button>
                        </div>
                    </div>
                </div>

                <!--=======left button end=======-->
                <!--=======right side start=======-->
                <div class="col-lg-9" data-aos="fade-up" data-aos-duration="700">
                    <div class="tab-dashboard">
                        <!--=======profile start=======-->
                        <div id="Profie-tab" class="tabcontent">
                            <div class="tabcontent-body">
                                <!-- welcome address start -->
                                <div class="welcome-address">
                                    <h3>Welcome,Admin</h3>
                                    <p>Your profile details are listed below</p>
                                    <div class="dash-input">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <p>Name</p>
                                                <input type="text" placeholder="">
                                            </div>
                                            <div class="col-lg-6">
                                                <p>Email</p>
                                                <input type="tel" placeholder="">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <p>Phone No:</p>
                                                <input type="text" placeholder="">
                                            </div>
                                            <div class="col-lg-6">
                                                <p>Date Of Birth(DOB)</p>
                                                <input type="text" placeholder="">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <p>PAN Card:</p>
                                                <input type="text" placeholder="">
                                            </div>
                                            <div class="col-lg-6">
                                                <p>Pan Card Image:</p>
                                                <input type="file" placeholder="Upload PAN image">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- welcome address end -->
                                    <!-- parmanent address start -->
                                    <div class="parmanent-address">
                                        <h3>Parmanent Address</h3>
                                        <div class="dash-input">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <p>Address</p>
                                                    <textarea id="Address" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <p>PIN Code</p>
                                                    <input type="text" placeholder="">
                                                </div>
                                                <div class="col-lg-6">
                                                    <p>State:</p>
                                                    <input type="text" placeholder="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- parmanent address end -->
                                    <!-- current address start -->
                                    <div class="current-address">
                                        <h3>Current Address</h3>
                                        <div class="dash-input">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <p>Address</p>
                                                    <textarea id="Address" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <p>PIN Code</p>
                                                    <input type="text" placeholder="">
                                                </div>
                                                <div class="col-lg-6">
                                                    <p>State:</p>
                                                    <input type="text" placeholder="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- current address end -->
                                </div>
                            </div>
                        </div>
                        <!--=======profile end=======-->
                        <!--======change password start======-->
                        <div id="password-tab" class="tabcontent">

                            <form class="password-change">
                                <h3>Change Password</h3>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <p>Enter Old Password</p>
                                        <input type="password" placeholder="Old password">
                                    </div>
                                    <div class="col-lg-12">
                                        <p>Enter New Password</p>
                                        <input type="password" placeholder="Enter New Password">
                                    </div>
                                    <div class="col-lg-12">
                                        <p>Re-Enter Password</p>
                                        <input type="password" placeholder="Re-Enter Password">
                                    </div>
                                    <a href="#" class="button">
                                        <button class="btn" id="change-password-btn">Change Password</button>
                                      </a>
                                </div>
                                
                            </form>
                        </div>
                        <!--======change password end========-->
                        <!--=======my subscription start=======-->
                         <div id="subscription-tab" class="tabcontent">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="paris-left">
                                        <div class="paris-img">
                                            <img src="images/my-subscription.jpg" alt="">
                                        </div>
                                        <div class="paris-body">
                                            <div class="paris-active">
                                                <p></p>
                                                <p class="active"><i class="fa-solid fa-circle-check"></i>active</p>
                                            </div>
                                            <h4>commodity ideas</h4>
                                            <div class="paris-purchased">
                                                <p>Purchased On:</p>
                                                <p>Valid Till:</p>
                                            </div>
                                            <div class="paris-date">
                                                <p>12/12/2024</p>
                                                <p>12/12/2027</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="paris-left">
                                        <div class="paris-img">
                                            <img src="images/my-subscription.jpg" alt="">
                                        </div>
                                        <div class="paris-body">
                                            <div class="paris-active">
                                                <p></p>
                                                <p class="inactive"><i class="fa fa-exclamation-circle"
                                                        aria-hidden="true"></i>inactive</p>
                                            </div>
                                            <h4>commodity ideas</h4>
                                            <div class="paris-purchased">
                                                <p>Purchased On:</p>
                                                <p>Valid Till:</p>
                                            </div>
                                            <div class="paris-date">
                                                <p>12/12/2024</p>
                                                <p>12/12/2027</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--=======my subscription end=======-->
                        <!--=======transection start=======-->
                        <div id="transactions-tab" class="tabcontent trans-table">
                            <div class="tokyo-heading">
                                <h3>Transactions</h3>
                                <p>Here is your transaction history.</p>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="table-dark">
                                           <tr>
                                            <th>#</th>
                                            <th>Program Name</th>
                                            <th>Date</th>
                                            <th>Txn ID</th>
                                            <th>Card Price</th>
                                            <th>Discount Percent</th>
                                            <th>Paid Amount</th>
                                            <th>GST Amount</th>
                                            <th>Amount</th>
                                            <th>Invoice</th>
                                            <th>Payment Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Program A</td>
                                            <td>12/09/2024</td>
                                            <td>TXN12345</td>
                                            <td>$200.00</td>
                                            <td>10%</td>
                                            <td>$180.00 </td>
                                            <td>89.82</td>
                                            <td>588.80</td>
                                            <td><i class="fa-solid fa-cloud-arrow-down"></i></td>
                                            <td>
                                                <a href="#" class="button">
                                                    <small>
                                                        <button type="button" class="btn-suc btn-danger"><i
                                                                class="fa-regular fa-thumbs-up"></i>Success</button>
                                                    </small>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Program B</td>
                                            <td>15/10/2024</td>
                                            <td>TXN67890</td>
                                            <td>$250.00</td>
                                            <td>5%</td>
                                            <td>$237.50</td>
                                            <td>800.00</td>
                                            <td>5880.00</td>
                                            <td><i class="fa-solid fa-triangle-exclamation"></i></td>
                                            <td>
                                                <a href="#" class="button">
                                                    <small>
                                                        <button type="button"
                                                            class="btn-pen btn-warning"><i class="fa-solid fa-hourglass-half"></i>Pending</button>
                                                    </small>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Program C</td>
                                            <td>20/12/2024</td>
                                            <td>TXN54321</td>
                                            <td>$100.00</td>
                                            <td>20%</td>
                                            <td>$80.00</td>
                                            <td>89.82</td>
                                            <td>588.82</td>
                                            <td><i class="fa-solid fa-triangle-exclamation"></i></td>
                                            <td>
                                                <a href="#" class="button">
                                                    <small>
                                                        <button type="button"
                                                            class="btn-faild btn-danger"><i class="fa-solid fa-ban"></i>Faild</button>
                                                    </small>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!--=======transection end=======-->
                    </div>
                </div>
                <!--=======right side end=======-->
            </div>
        </div>
        <div class="clear"></div>
    </section>
    <!--======= dashboard end ========-->
    <!--=======footer start=======-->
    <?php include 'footer.php' ?>
    <!--=======footer end=======-->

    <!--======= js =======-->
    <!--========bootstrap js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!--========bootstrap js end=========-->
    <script>
        function openCity(evt, cityName) {
            // Declare all variables
            var i, tabcontent, tablinks;

            // Get all elements with class="tabcontent" and hide them
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }

            // Get all elements with class="tablinks" and remove the class "active"
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            // Show the current tab, and add an "active" class to the link that opened the tab
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
</body>

</html>