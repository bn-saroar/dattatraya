<?php
ini_set('max_execution_time', 7200);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$logFolder = __DIR__ . '/Log_subsExpiry_Error/';

if (!is_dir($logFolder)) {
    mkdir($logFolder, 0755, true);
}
ini_set('error_log', $logFolder . 'error.log');

include "common_link.php";

//------------------------------ Sending Whtsapp -----------------------
function sendWhtsapp($templateName, $mobileNo, $name, $expDate, $link, $programName, $wa_key)
{

  $url = "https://public.doubletick.io/whatsapp/message/template";
  $headers = [
    "accept: application/json",
    "content-type: application/json",
    "Authorization: " . $wa_key
  ];

  $recipient = "+91" . $mobileNo;

  $data = [
    "messages" => [
      [
        "to" => $recipient,
        "content" => [
          "templateName" => $templateName,
          "language" => "en",
          "templateData" => [
            "body" => [
              "placeholders" => [
                (string)$name,
                (string)$programName,
                (string)$expDate,
                (string)$link
              ]
            ]
          ]
        ]
      ]
    ]
  ];

  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

  $response = curl_exec($ch);

  if (curl_errno($ch)) {
    $wpresponse = 'Curl error: ' . curl_error($ch);
  } else {
    $wpresponse = 'Response: ' . $response;
  }
  curl_close($ch);
  return $wpresponse;
}

//----------------------------------------------------------------------

$yesterdayDate = date('Y-m-d', strtotime('-1 day'));
$todayDate = date('Y-m-d');
$afterTomorrowDate = date('Y-m-d', strtotime('+2 day'));
$expiredForThreeDaysDate = date('Y-m-d', strtotime('-3 day'));

$checkSubscription = mysqli_query($con, "SELECT sd.Subscriber_ID, sm.Subscriber_Name, sm.Contact_No, sm.Email_ID, sd.Program_ID, sd.Program_Name, sd.Expiry_Date FROM subscription_details sd JOIN subscriber_master sm ON sd.Subscriber_ID = sm.Subscriber_ID WHERE sd.Expiry_Date = '$todayDate' OR sd.Expiry_Date = '$afterTomorrowDate'");

if (mysqli_num_rows($checkSubscription) > 0) {
  $activeSubscriptions = array();
  while ($subscriptionData = mysqli_fetch_assoc($checkSubscription)) {
    $activeSubscriptions[] = $subscriptionData;
  }

  if (!empty($activeSubscriptions)) {
    foreach ($activeSubscriptions as $subscription) {
      $email = $subscription['Email_ID'];
      $name = $subscription['Subscriber_Name'];
      $expiryDate = $subscription['Expiry_Date'];
      $programName = $subscription['Program_Name'];
      $contactNo = $subscription['Contact_No'];

      $headerText = "";
      $messageText = "";
      $headerColor = "#007bff";

      /*if ($expiryDate == $yesterdayDate) {
        $headerText = "Your Subscription Has Expired";
        $messageText = "We regret to inform you that your subscription for <strong>" . htmlspecialchars($programName) . "</strong> expired yesterday on <strong>" . date('d-m-Y', strtotime($expiryDate)) . "</strong>. To regain access to our services, please renew your subscription at your earliest convenience.";
        $headerColor = "#dc3545";
      } else*/
      if ($expiryDate == $todayDate) {
        $headerText = "Your Subscription Expiring Today";
        $messageText = "We would like to inform you that your subscription for <strong>" . htmlspecialchars($programName) . "</strong> expiring <strong>today</strong> on <strong>" . date('d-m-Y', strtotime($expiryDate)) . "</strong>. To avoid any interruption in services, please renew your subscription immediately.";
        $headerColor = "#ffc107";
      } elseif ($expiryDate == $afterTomorrowDate) {
        $headerText = "Your Subscription Expires Soon";
        $messageText = "This is a friendly reminder that your subscription for <strong>" . htmlspecialchars($programName) . "</strong> will expire in <strong>2 days</strong>, on <strong>" . date('d-m-Y', strtotime($expiryDate)) . "</strong>. We encourage you to renew your subscription to continue enjoying our services without interruption.";
        // $headerColor = "#28a745";
      }
      /*elseif ($expiryDate == $expiredForThreeDaysDate) {
        $headerText = "Your Subscription Expired 3 Days Ago";
        $messageText = "We regret to inform you that your subscription for <strong>" . htmlspecialchars($programName) . "</strong> expired <strong>3 days ago</strong>, on <strong>" . date('d-m-Y', strtotime($expiryDate)) . "</strong>. To regain access to our services, please renew your subscription at your earliest convenience.";
        $headerColor = "#dc3545";
      }*/

      $renewLink = $mainWebsite . "plan-details?scope=" . base64_encode(encrypt($subscription['Program_ID']));

      $templateName = "upcoming_renewal_v2";

      //$wpresponse = sendWhtsapp($templateName, $contactNo, $name, date('d-m-Y', strtotime($expiryDate)), $renewLink, $programName, $wa_key);

      $mail_body = '<!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Subscription Notification</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            margin: 0;
                            padding: 0;
                            background-color: #f4f4f4;
                        }
                        .container {
                            max-width: 600px;
                            margin: 20px auto;
                            background: #ffffff;
                            border-radius: 8px;
                            overflow: hidden;
                        }
                        .header {
                            background: ' . $headerColor . ';
                            color: #ffffff;
                            padding: 20px;
                            font-size: 22px;
                            font-weight: bold;
                            text-align: center;
                        }
                        .content {
                            padding: 25px;
                            font-size: 16px;
                            color: #333333;
                            line-height: 1.6;
                        }
                        .cta-container {
                            text-align: center;
                            margin: 30px 0;
                        }
                        .cta-button {
                            display: inline-block;
                            background: ' . $headerColor . ';
                            color: #ffffff !important;
                            padding: 14px 24px;
                            text-decoration: none;
                            font-size: 16px;
                            font-weight: bold;
                            border-radius: 5px;
                        }
                        .signature {
                            margin-top: 30px;
                        }
                        .signature p {
                            margin: 3px 0;
                        }
                        .footer {
                            background-color: #f8f9fa;
                            padding: 15px;
                            text-align: center;
                            border-top: 1px solid #e9ecef;
                            font-size: 11px;
                            color: #999999;
                        }
                        .footer p {
                            margin: 5px 0;
                            font-size: 11px;
                            color: #999999;
                        }

                        .footer .copyright {
                            font-size: 12px;
                            color: #666666;
                        }

                        @media screen and (max-width: 480px) {
                            .container {
                                margin: 10px;
                                width: auto;
                            }
                            .header {
                                font-size: 18px;
                                padding: 15px;
                            }
                            .content {
                                padding: 15px;
                                font-size: 14px;
                            }
                            .cta-button {
                                font-size: 14px;
                                padding: 10px 16px;
                                width: 80%;
                            }
                            .footer {
                                padding: 12px;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            ' . $headerText . ' - DEMO TESTING
                        </div>
                        <div class="content">
                            <p>Dear <strong>' . htmlspecialchars($name) . '</strong>,</p>
                            <p>' . $messageText . '</p>

                            <div class="cta-container">
                                <a href="' . $renewLink . '" class="cta-button">Renew Now</a>
                            </div>
							<p>Alternatively, if you prefer a direct payment link, please contact us.</p>
                            <p>We appreciate your support and look forward to serving you.</p>
                            <p>If you have any questions or require assistance with the renewal process, please do not hesitate to contact us.</p>
                            <p>For assistance, you can reach us by phone at <a href="tel:' . htmlspecialchars($companyPhone) . '"><strong>' . htmlspecialchars($companyPhone) . '</strong></a> or by email at <a href="mailto:' . htmlspecialchars($email_from) . '"><strong>' . htmlspecialchars($email_from) . '</strong></a>.</p>

                            <div class="signature">
                                <p>Sincerely,</p>
                                <p><strong>' . $brand_name . '</strong></p>
                                Research Analyst<br>
                                <p><em>Your trusted research partner for smart trading decisions</em></p> IGNORE THIS TESTING EMAIL
                            </div>
                        </div>
                        <div class="footer">
                            <p class="copyright">© ' . date('Y') . ' ' . $brand_name . '. All rights reserved.</p>
                            <p><strong>Disclaimer:</strong> Trading and investing in financial markets involve risk. Past performance is not indicative of future results. We do not guarantee any profit or loss arising from trading activities based on our recommendations.</p>
                        </div>
                    </div>
                </body>
                </html>';

      $post_field_user = "origin=pg_fast_payment&to=" . $email . "&subject=" . urlencode($headerText) . "&msg=" . $mail_body . "&attachment=";

      $url = $emailFilePath;
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_VERBOSE, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_POST, TRUE);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field_user);
      $httpResponse = curl_exec($ch);
      curl_close($ch);

      try {
        $LogcurDate = date("d-m-Y");
        $LogNumDate = date("dmy");
        $rndNo = $LogNumDate * substr($LogNumDate, 0, 3);
        $dynaFileName = __DIR__ . "/Log_subsExpiry_Error/" . $LogcurDate . "_" . $rndNo . ".txt";
        if (!file_exists($dynaFileName)) {
          $myTxnLogfile = fopen($dynaFileName, "w");
          $LogTxnTxt = " ====================================== Log of " . $LogcurDate . " ================================ ";
          fwrite($myTxnLogfile, $LogTxnTxt);
          fclose($myTxnLogfile);
        }

        $fileLogTXN = $dynaFileName;
        $currentLogTxn = file_get_contents($fileLogTXN);

        $currentLogTxn .= "\n  _____________________________________________________________________________________________________________ \n";
        
        if(isset($wpresponse)) {

          $currentLogTxn .= "\n[ " . $LogNumDate . " ] WP Log>>" . $wpresponse;
          $currentLogTxn .= "\n[ --------------------------------------------------------------------------";
        
        }
        
        $currentLogTxn .= "\n[ " . $LogNumDate . " ] Email Log>>" . $httpResponse;
        $currentLogTxn .= "\n[ --------------------------------------------------------------------------";

        $currentLogTxn .= "\n[ " . $LogNumDate . " ] result found Log>>" . mysqli_num_rows($checkSubscription);
        $currentLogTxn .= "\n[ --------------------------------------------------------------------------";

        // $currentLogTxn .= "\n[ " . $LogNumDate . " ] Query Log>>" . $a;
        // $currentLogTxn .= "\n[ --------------------------------------------------------------------------";

         file_put_contents($dynaFileName, $currentLogTxn);
      } catch (Exception $e) {
        $excepFile = "tryexcpt.txt";
        $excepContent = file_get_contents($excepFile);
        $excepContent .= "\n[ " . date('d-m-Y H:i:s') . " ]" . "--------------------------------------------------------------------------";
        $excepContent .= "\n[ " . date('d-m-Y H:i:s') . " ]" . $e->getMessage();
         file_put_contents($excepFile, $excepContent);
      }

      sleep(1);
    }

    $response = array(
      'status' => true,
      'message' => 'Reminder emails sent',
    );
  } else {
    $response = array(
      'status' => false,
      'message' => 'No active or expiring subscriptions found'
    );
  }
} else {
  $response = array(
    'status' => false,
    'message' => 'No subscriptions found for the specified dates'
  );
}

// echo json_encode($response);
mysqli_close($con);
