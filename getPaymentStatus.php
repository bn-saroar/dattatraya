<?php
include __DIR__ . "/common/taskHandler.php";
include __DIR__ . "/common/path.php";

$reqdata = file_get_contents("php://input");
//file_put_contents('www.txt', date('Y-m-d H:i:s') . " - " . $reqdata . PHP_EOL, FILE_APPEND);

$taskSet = false;
if (isset($reqdata)) {
    if (!empty($reqdata)) {
        $item = json_decode($reqdata, true);
        if(isset($item['webinar_title']) && $item['webinar_title'] != '') {
            $task = intTask($pubHtml . "processPaymentWebinar.php", $reqdata);
            $taskSet = true;
        } elseif(isset($item['content_title']) && isset($item['content_id']) && $item['content_title'] != '' && $item['content_id'] != '') {
          	$task = intTask($pubHtml . "processPaymentPremiumContent.php", $reqdata);
            $taskSet = true;
        } elseif(isset($item['Program_Name']) && $item['Program_Name'] != '') {
            $task = intTask($pubHtml . "processPayment.php", $reqdata);
            $taskSet = true;
        }
        
    }
}

if ($taskSet) {
    $response['status'] = true;
} else {
    $response['status'] = false;
    $response['message'] = 'Unable to set task';
}

echo json_encode($response);
