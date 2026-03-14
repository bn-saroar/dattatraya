<?php

use Razorpay\Api\Api;

function getRazorPayOrderId($TxnId, $amount, $keyId, $keySecret)
{
    $orderData = json_encode([
        'receipt' => $TxnId,
        'amount'  => $amount * 100,
        'currency' => 'INR'
    ]);

    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/orders");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $orderData);
    curl_setopt($ch, CURLOPT_USERPWD, $keyId . ":" . $keySecret);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json'
    ));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $razorOrderStatus_obj["sts"] = false;
        $razorOrderStatus_obj["msg"] = 'cURL error: ' . curl_error($ch);
    } else {
        $result = json_decode($response, true);
        if (isset($result['id'])) {
            $razorOrderStatus_obj["sts"] = true;
            $razorOrderStatus_obj["orderId"] = $result['id'];
        } else {
            $razorOrderStatus_obj["sts"] = false;
            $razorOrderStatus_obj["msg"] = isset($result['error']) ? $result['error']['description'] : 'Unknown error occurred';
        }
    }

    curl_close($ch);

    $razorOrderStatus = json_encode($razorOrderStatus_obj);
    return $razorOrderStatus;
}

//$txnId='1234';
//$totalAmount=100;

$getRazorOrderId = getRazorPayOrderId($txnId, $totalAmount, $keyId, $keySecret);

$razorOrderId = json_decode($getRazorOrderId, true);


if ($razorOrderId['sts'] == true) {

    $razorPayOrderId = $razorOrderId['orderId'];
} else {
    ///echo "failed to genarate";
    $razorPayOrderId = "";
}
