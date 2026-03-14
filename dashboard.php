 <?php session_start(); ?>
 <!DOCTYPE html>
 <html lang="en">
 <?php
    unset($_SESSION['link']);
    if (isset($_SESSION['user'])) {
        include "common_link.php";
        $user_id = $_SESSION['user'];

        $encUserId = base64_encode(encrypt($user_id));

        $kycLink = "kra-kyc?scopeId=" . $encUserId;

        $data['userId'] = $user_id;
        $data['id'] = $user_id;
        $jsonData = json_encode($data);
        $jsonData = encrypt($jsonData);

        $calUserDatahttp = new httpCall("fetchUserDataApi.php", $jsonData);
        $httpReturnUserData = $calUserDatahttp->httpPost();

        $decryptHttp = decrypt($httpReturnUserData);
        $data2 = json_decode($decryptHttp, true);

        $usrDataProfile = $data2['profile'];
        // print_r($usrDataProfile);
        // exit;
        $kycAvl = $usrDataProfile['Kyc_Uploaded'] == 1 ? true : false;
        $kraAvl = $usrDataProfile['KRA_Verified'] == 1 ? true : false;
        $TnCAvl = $usrDataProfile['TnC_Agreed'] == 1 ? true : false;

        $TnC_File = '';
        if ($TnCAvl) {
            $encFileLink = encrypt($usrDataProfile['TnC_File_Path']);
            $TnC_File = "Agreement_File?src=" . base64_encode($encFileLink);
        }

        if ($TnCAvl && $kycAvl && $kraAvl) {
            $icon = '<i class="fa-solid fa-file-circle-check"></i>';
        } else {
            $icon = '<i class="fa-solid fa-file-circle-exclamation"></i>';
        }

        mysqli_close($con);
    } else {
        header("Location: index");
    }
    ?>
 <!DOCTYPE html>
 <html lang="en">

 <head>
     <?php include 'head.php' ?>
     <title>Dashboard Details</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="css/style.css">
     <link rel="stylesheet" href="css/dashboard.css">
 </head>

 <body>
     <?php include 'header.php' ?>
     <section class="dashboard-section">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <ul class="nav nav-tabs dashboard-nav" id="dashboardTab" role="tablist">
                         <li class="nav-item" role="presentation">
                             <button class="nav-link active" id="profile-tab-button" data-bs-toggle="tab" data-bs-target="#profile-tab-content" type="button" role="tab" aria-controls="profile-tab-content" aria-selected="true">
                                 <i class="fa fa-user" aria-hidden="true"></i> Profile
                             </button>
                         </li>
                         <li class="nav-item" role="presentation">
                             <button class="nav-link" id="kyc-tab-button" data-bs-toggle="tab" data-bs-target="#kyc-status-content" type="button" role="tab" aria-controls="kyc-status-content" aria-selected="false">
                                 <?php echo $icon ?> KYC & TNC
                             </button>
                         </li>
                         <li class="nav-item" role="presentation">
                             <button class="nav-link" id="subscription-tab-button" data-bs-toggle="tab" data-bs-target="#subscription-tab-content" type="button" role="tab" aria-controls="subscription-tab-content" aria-selected="false">
                                 <i class="fa fa-bell" aria-hidden="true"></i> Subscriptions
                             </button>
                         </li>
                         <li class="nav-item" role="presentation">
                             <button class="nav-link" id="transactions-tab-button" data-bs-toggle="tab" data-bs-target="#transactions-tab-content" type="button" role="tab" aria-controls="transactions-tab-content" aria-selected="false">
                                 <i class="fa fa-exchange" aria-hidden="true"></i> Transactions
                             </button>
                         </li>
                         <!-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="webinar-tab-button" data-bs-toggle="tab" data-bs-target="#webinar-tab-content" type="button" role="tab" aria-controls="webinar-tab-content" aria-selected="false">
                                <i class="fa-solid fa-chalkboard-user"></i> Webinar History
                            </button>
                        </li> -->
                         <li class="nav-item" role="presentation">
                             <button class="nav-link" id="password-tab-button" data-bs-toggle="tab" data-bs-target="#password-tab-content" type="button" role="tab" aria-controls="password-tab-content" aria-selected="false">
                                 <i class="fa-solid fa-unlock"></i> Password
                             </button>
                         </li>
                     </ul>
                 </div>
             </div>

             <div class="row mb-5">
                 <div class="col-12">
                     <div class="tab-content" id="dashboard-tabContent">
                         <div class="tab-pane fade show active" id="profile-tab-content" role="tabpanel" aria-labelledby="profile-tab-button">
                             <h3>Welcome, <?php echo htmlspecialchars($usrDataProfile['Subscriber_Name']); ?>!</h3>
                             <p class="lead mb-4">Your profile details are listed below.</p>

                             <div class="dash-input">
                                 <div class="row">
                                     <div class="col-md-6 mb-3">
                                         <label for="userName" class="form-label">Name</label>
                                         <input type="hidden" name="user_id" id="user_id" value="<?php echo $_SESSION['user']; ?>">
                                         <input type="text" id="userName" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Subscriber_Name']); ?>" placeholder="Name" disabled readonly>
                                     </div>
                                     <div class="col-md-6 mb-3">
                                         <label for="userEmail" class="form-label">Email</label>
                                         <input type="text" id="userEmail" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Email_ID']); ?>" placeholder="Email" disabled readonly>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-md-6 mb-3">
                                         <label for="userPhone" class="form-label">Phone No:</label>
                                         <input type="text" id="userPhone" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Contact_No']); ?>" placeholder="Phone Number" disabled readonly>
                                     </div>
                                     <div class="col-md-6 mb-3">
                                         <label for="userDOB" class="form-label">Date Of Birth (DOB)</label>
                                         <input type="text" id="userDOB" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['DOB']); ?>" placeholder="DD-MM-YYYY" disabled readonly>
                                     </div>
                                 </div>
                             </div>

                             <hr class="my-4">

                             <div class="parmanent-address">
                                 <h4>Permanent Address</h4>
                                 <div class="row">
                                     <div class="col-12 mb-3">
                                         <label for="permanentAddress" class="form-label">Address</label>
                                         <textarea id="permanentAddress" class="form-control dynamicTextarea" rows="2" disabled readonly><?php echo str_replace("\\r\\n", "\n", htmlspecialchars($usrDataProfile['Permanent_Address'])); ?></textarea>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-md-6 mb-3">
                                         <label for="permanentPincode" class="form-label">PIN Code</label>
                                         <input type="text" id="permanentPincode" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Permanent_Pincode']); ?>" placeholder="PIN Code" disabled readonly>
                                     </div>
                                     <div class="col-md-6 mb-3">
                                         <label for="permanentState" class="form-label">State</label>
                                         <input type="text" id="permanentState" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Permanent_State']); ?>" placeholder="State" disabled readonly>
                                     </div>
                                 </div>
                             </div>

                             <hr class="my-4">

                             <div class="current-address">
                                 <h4>Current Address</h4>
                                 <div class="row">
                                     <div class="col-12 mb-3">
                                         <label for="currentAddress" class="form-label">Address</label>
                                         <textarea id="currentAddress" class="form-control dynamicTextarea" rows="2" disabled readonly><?php echo str_replace("\\r\\n", "\n", htmlspecialchars($usrDataProfile['Current_Address'])); ?></textarea>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-md-6 mb-3">
                                         <label for="currentPincode" class="form-label">PIN Code</label>
                                         <input type="text" id="currentPincode" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Current_Pincode']); ?>" placeholder="PIN Code" disabled readonly>
                                     </div>
                                     <div class="col-md-6 mb-3">
                                         <label for="currentState" class="form-label">State</label>
                                         <input type="text" id="currentState" class="form-control" value="<?php echo htmlspecialchars($usrDataProfile['Current_State']); ?>" placeholder="State" disabled readonly>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <div class="tab-pane fade" id="kyc-status-content" role="tabpanel" aria-labelledby="kyc-tab-button">
                             <h3>KYC & Terms and Conditions Status</h3>
                             <div class="row">
                                 <div class="col-md-6 mb-4">
                                     <div class="sts-box" style="height: 205px;">
                                         <h5>KYC Status</h5>
                                         <div class="sts-update my-3">
                                             <?php if ($kycAvl) { ?>
                                                 <img src="images/checked.png" alt="Completed">
                                                 <p class="text-success">Completed</p>
                                             <?php } else { ?>
                                                 <img src="images/expired.png" alt="Pending">
                                                 <p class="text-warning">Pending</p>
                                             <?php } ?>
                                         </div>
                                         <?php if (!$kycAvl) { ?>
                                             <a class="btn btn-primary" href="<?php echo $kycLink ?>">Verify Now</a>
                                         <?php } ?>
                                     </div>
                                 </div>
                                 <div class="col-md-6 mb-4">
                                     <div class="sts-box" style="height: 205px;">
                                         <h5>Terms & Conditions Status</h5>
                                         <div class="sts-update my-3">
                                             <?php if ($TnCAvl) { ?>
                                                 <img src="images/checked.png" alt="Accepted">
                                                 <p class="text-success">Accepted & eSign completed</p>
                                             <?php } else { ?>
                                                 <img src="images/expired.png" alt="Pending">
                                                 <p class="text-warning">Not accepted & eSign pending</p>
                                             <?php } ?>
                                         </div>
                                         <?php if ($TnCAvl && !empty($TnC_File)) { ?>
                                             <a class="btn-download" style="padding: 7px 15px; border-radius: 5px;" href="<?php echo $TnC_File ?>">
                                                 <i class="fa-solid fa-download"></i>&nbsp; Download Agreement
                                             </a>
                                         <?php } else if (!$TnCAvl) { ?>
                                             <a class="btn btn-primary" href="<?php echo $kycLink ?>">Accept & eSign Now</a>
                                         <?php } ?>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <div class="tab-pane fade" id="password-tab-content" role="tabpanel" aria-labelledby="password-tab-button">
                             <h3>Change Password</h3>
                             <form class="password-change">
                                 <div class="row">
                                     <div class="col-lg-12 mb-3">
                                         <label for="oldPwd" class="form-label">Enter Old Password</label>
                                         <input type="password" id="oldPwd" class="form-control" placeholder="Enter your current password">
                                         <small class="error text-danger" id="oldPwdError" style="display:none;">(Please enter your current password)</small>
                                     </div>
                                     <div class="col-lg-12 mb-3">
                                         <label for="newPwd" class="form-label">Enter New Password</label>
                                         <input type="password" id="newPwd" name="newPwd" class="form-control" placeholder="Enter a new password">
                                         <small class="error text-danger" id="newPwdError" style="display:none;">(Please enter a new password)</small>
                                     </div>
                                     <div class="col-lg-12 mb-3">
                                         <label for="confPwd" class="form-label">Re-Enter New Password</label>
                                         <input type="password" id="confPwd" name="confPwd" class="form-control" placeholder="Re-enter new password">
                                         <small class="error text-danger" id="confPwdError" style="display:none;">(Passwords do not match)</small>
                                     </div>
                                     <div class="col-lg-12">
                                         <button type="button" class="btn btn-primary" id="pwdChangeSubmit" style="width:180px">Change Password</button>
                                     </div>
                                 </div>
                             </form>
                         </div>
                         <div class="tab-pane fade" id="subscription-tab-content" role="tabpanel" aria-labelledby="subscription-tab-button">
                             <h3>My Subscriptions</h3>
                             <?php if (!empty($data2['subscriptions'])) { ?>
                                 <div class="row">
                                     <?php foreach ($data2['subscriptions'] as $index => $subscription) {
                                            $planStatus = ($subscription['Program_Plan_Active']) == "1" ? "Active" : "Expired";

                                            $imageLink = $pubHtml . "get_program_image?src=" . base64_encode(encrypt($subscription['Image_Link']));
                                        ?>
                                         <div class="col-md-6 col-lg-4 mb-4 d-flex align-items-stretch">
                                             <div class="card subscription-card w-100">
                                                 <img src="<?php echo htmlspecialchars($imageLink); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($subscription['Program_Name']); ?>">
                                                 <div class="card-body d-flex flex-column">
                                                     <h5 class="card-title"><?php echo htmlspecialchars($subscription['Program_Name']); ?></h5>
                                                     <div class="d-flex justify-content-between align-items-center mb-2">
                                                         <span class="plan-status <?php echo $planStatus == 'Active' ? 'text-success' : 'text-danger'; ?>">
                                                             <i class="fa <?php echo $planStatus == 'Active' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>" aria-hidden="true"></i>
                                                             <?php echo $planStatus; ?>
                                                         </span>
                                                     </div>
                                                     <div class="mt-auto">
                                                         <p class="card-text mb-1"><small class="text-muted">Purchased On: <?php echo date('d M Y', strtotime($subscription['Purchase_Date'])); ?></small></p>
                                                         <p class="card-text"><small class="text-muted">Valid Till: <?php echo date('d M Y', strtotime($subscription['Expiry_Date'])); ?></small></p>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     <?php } ?>
                                 </div>
                             <?php } else { ?>
                                 <div class="alert alert-info" role="alert">
                                     No subscriptions found.
                                 </div>
                             <?php } ?>
                         </div>
                         <div class="tab-pane fade" id="transactions-tab-content" role="tabpanel" aria-labelledby="transactions-tab-button">
                             <h3>Transactions</h3>
                             <div class="table-responsive">
                                 <table class="table table-hover table-striped" style="white-space:nowrap">
                                     <thead class="text-center">
                                         <tr>
                                             <th>Sl.</th>
                                             <th>Program Name</th>
                                             <th>Date</th>
                                             <th>Transaction ID</th>
                                             <th>Price</th>
                                             <th>Discount(%)</th>
                                             <th>GST</th>
                                             <th>Total</th>
                                             <th>Invoice</th>
                                             <th>Status</th>
                                         </tr>
                                     </thead>
                                     <tbody id="transaction_body">
                                         <?php if (!empty($data2['transactions'])) { ?>
                                             <?php foreach ($data2['transactions'] as $index => $transaction) { ?>
                                                 <tr>
                                                     <td class="text-center"><?php echo $index + 1; ?></td>
                                                     <td class="text-center"><?php echo htmlspecialchars($transaction['Program_Name']); ?></td>
                                                     <td class="text-center"><?php echo date('d M Y', strtotime($transaction['Date'])); ?></td>
                                                     <td class="text-center"><?php echo htmlspecialchars($transaction['Txn_ID']); ?></td>
                                                     <td>₹<?php echo htmlspecialchars(number_format((float)($transaction['Cart_Price']), 2)); ?></td>
                                                     <td class="text-center"><?php echo ((float)($transaction['Discount_Percent']) > 0) ? htmlspecialchars(number_format((float)$transaction['Discount_Percent'], 2)) . "%" : "-" ?></td>
                                                     <td>₹<?php echo htmlspecialchars(number_format((float)($transaction['Gst_Amount']), 2)); ?></td>
                                                     <td>₹<?php echo htmlspecialchars(number_format((float)($transaction['Amount']), 2)); ?></td>
                                                     <td class="text-center">
                                                         <?php if (!empty($transaction['Invoice_Path'])) { ?>
                                                             <a href="Invoice_pdf?src=<?= base64_encode(encrypt(htmlspecialchars($transaction['Invoice_Path']))) ?>" class="download-link" title="Download Invoice">
                                                                 <i class="fa-solid fa-download"></i>
                                                             </a>
                                                         <?php } else { ?>
                                                             <i class="pending-invoice fa-solid fa-circle-exclamation" title="Invoice Pending"></i>
                                                         <?php } ?>
                                                     </td>
                                                     <td class="text-center">
                                                         <?php
                                                            $status = $transaction['Payment_Status'];
                                                            $statusClass = 'bg-danger'; // Default
                                                            if ($status === 'SUCCESS') {
                                                                $statusClass = 'bg-success';
                                                            } elseif ($status === 'PENDING') {
                                                                $statusClass = 'bg-warning text-dark';
                                                            }
                                                            ?>
                                                         <span class="badge <?= $statusClass ?>"><?= htmlspecialchars(ucfirst(strtolower($status))) ?></span>
                                                     </td>
                                                 </tr>
                                             <?php } ?>
                                         <?php } else { ?>
                                             <tr>
                                                 <td colspan="10" class="text-center">
                                                     <div class="alert alert-info mb-0" role="alert">
                                                         No transactions found.
                                                     </div>
                                                 </td>
                                             </tr>
                                         <?php } ?>
                                     </tbody>
                                 </table>
                             </div>
                         </div>
                         <!-- <div class="tab-pane fade" id="webinar-tab-content" role="tabpanel" aria-labelledby="webinar-tab-button">
                            <h3>Webinar Purchase History</h3>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped" style="white-space:nowrap">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Sl.</th>
                                            <th>Webinar Title</th>
                                            <th>Meeting Date & Time</th>
                                            <th>Duration</th>
                                            <th>Transaction ID</th>
                                            <th>Transaction Date & Time</th>
                                            <th>Price</th>
                                            <th>Discount</th>
                                            <th>GST</th>
                                            <th>Total</th>
                                            <th>Invoice</th>
                                            <th>Action</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($webinars)) {
                                            foreach ($webinars as $index => $webinar) { ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars($webinar['Title']); ?></td>
                                                    <td class="text-center"><?php echo date('d M Y', strtotime($webinar['Meeting_Date'])) . ', ' . date('h:i A', strtotime($webinar['Meeting_Time'])); ?></td>
                                                    <td class="text-center"><?php echo htmlspecialchars($webinar['Meeting_Duration']); ?></td>
                                                    <td class="text-center"><?php echo htmlspecialchars($webinar['Txn_ID']); ?></td>
                                                    <td class="text-center"><?php echo date('d M Y', strtotime($webinar['Date'])) . ', ' . date('h:i A', strtotime($webinar['Time'])); ?></td>
                                                    <td class="text-center">₹<?php echo htmlspecialchars(number_format((float)$webinar['Cart_Price'], 2)); ?></td>
                                                    <td class="text-center">
                                                        <?php if (!empty($webinar['Coupon_Applied']) && $webinar['Coupon_Applied'] == '1') {
                                                            echo htmlspecialchars($webinar['Coupon_Code']) . ' (';
                                                            echo htmlspecialchars(number_format((float)$webinar['Discount_Percent'], 2)) . '%)';
                                                        } else {
                                                            echo '-';
                                                        } ?>
                                                    </td>
                                                    <td class="text-center">₹<?php echo htmlspecialchars(number_format((float)$webinar['Gst_Amount'], 2)); ?></td>
                                                    <td class="text-center">₹<?php echo htmlspecialchars(number_format((float)$webinar['Amount'], 2)); ?></td>
                                                    <td class="text-center">
                                                        <?php if (!empty($webinar['Invoice_Path'])) { ?>
                                                            <a href="Invoice_pdf?src=<?= base64_encode(encrypt(htmlspecialchars($webinar['Invoice_Path']))) ?>" class="download-link" title="Download Invoice">
                                                                <i class="fa-solid fa-download"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <i class="pending-invoice fa-solid fa-circle-exclamation" title="Invoice Pending"></i>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($webinar['Payment_Status'] === 'SUCCESS' && !empty($webinar['Meeting_Registrant_Link'])) { ?>
                                                            <a href="<?php echo htmlspecialchars($webinar['Meeting_Registrant_Link']); ?>" target="_blank" class="btn btn-primary btn-sm" style="line-height: 20px;height: 30px;width: 100px;">Join Meeting</a>
                                                        <?php } else { ?>
                                                            <button class="btn btn-secondary btn-sm" style="line-height: 20px;height: 30px;width: 100px;" disabled>Join Meeting</button>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php
                                                        $statusClass = 'bg-danger';
                                                        if ($webinar['Payment_Status'] === 'SUCCESS') {
                                                            $statusClass = 'bg-success';
                                                        } elseif ($webinar['Payment_Status'] === 'PENDING') {
                                                            $statusClass = 'bg-warning text-dark';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($webinar['Payment_Status']); ?></span>
                                                    </td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <td colspan="13" class="text-center">
                                                    <div class="alert alert-info mb-0" role="alert">
                                                        No webinar history found.
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div> -->
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <?php include 'footer.php' ?>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script>
         $(".dynamicTextarea").each(function() {
             this.style.height = "auto";
             this.style.height = (this.scrollHeight) + "px";
         }).on("input", function() {
             this.style.height = "auto";
             this.style.height = (this.scrollHeight) + "px";
         });

         $(document).ready(function() {
             let hash = window.location.hash;
             if (hash) {
                 let targetId = hash + "-tab-content";
                 let tabTriggerEl = document.querySelector('.dashboard-nav button[data-bs-target="' + targetId + '"]');
                 if (tabTriggerEl) {
                     let tab = new bootstrap.Tab(tabTriggerEl);
                     tab.show();
                 } else {
                     let firstTabTrigger = new bootstrap.Tab(document.querySelector('.dashboard-nav button:first-child'));
                     firstTabTrigger.show();
                 }
             } else {
                 let firstTabTrigger = new bootstrap.Tab(document.querySelector('.dashboard-nav button:first-child'));
                 if (firstTabTrigger._element) firstTabTrigger.show();
             }

             $('.dashboard-nav button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                 let newHash = $(e.target).data("bs-target").replace("-tab-content", "");
                 if (history.pushState) {
                     history.pushState(null, null, newHash);
                 } else {
                     window.location.hash = newHash;
                 }
             });
         });

         function copyToClipboard(elementId) {
             var copyText = document.getElementById(elementId).innerText;
             navigator.clipboard.writeText(copyText).then(function() {
                 Swal.fire({
                     icon: 'success',
                     title: 'Copied!',
                     text: 'Join link copied to clipboard.',
                     timer: 1500,
                     showConfirmButton: false
                 });
             }, function(err) {
                 Swal.fire({
                     icon: 'error',
                     title: 'Oops...',
                     text: 'Failed to copy link. Please try again or copy manually.',
                 });
                 console.error('Could not copy text: ', err);
             });
         }
     </script>
     <!------- header scroll strat ------->
     <script>
         window.addEventListener('scroll', function() {
             const elements = [
                 '.navbar',
                 '.btn-header',
                 '.btn-contact',
                 '.responsive-button'
             ];

             elements.forEach(selector => {
                 const el = document.querySelector(selector);
                 if (!el) return; // skip if not found

                 if (window.scrollY > 25) {
                     el.classList.add('scrolled');
                 } else {
                     el.classList.remove('scrolled');
                 }
             });
         });
     </script>
     <!------- header scroll end ------->
     <script src="app_js/dashboard.js"></script>
 </body>

 </html>