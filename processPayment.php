<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

$logFolder = __DIR__ . '/task_logs/';

if (!is_dir($logFolder)) {
    mkdir($logFolder, 0755, true);
}
ini_set('error_log', $logFolder . 'error.log');

include __DIR__ . '/controllers/dompdf/autoload.inc.php';
include __DIR__ . '/common_link.php';

$reqdata = file_get_contents("php://input");

if(empty($reqdata) || $reqdata == null || $reqdata == '') {
  mysqli_close($con);
  exit();
}

use Dompdf\Dompdf;
use Dompdf\Options;

function generateUniqueInvoiceName()
{
    return mt_rand(10000, 99999) . time() . mt_rand(10000, 99999);
}

function numberToWords($no)
{
    $words = array(
        '0' => 'Zero',
        '1' => 'One',
        '2' => 'Two',
        '3' => 'Three',
        '4' => 'Four',
        '5' => 'Five',
        '6' => 'Six',
        '7' => 'Seven',
        '8' => 'Eight',
        '9' => 'Nine',
        '10' => 'Ten',
        '11' => 'Eleven',
        '12' => 'Twelve',
        '13' => 'Thirteen',
        '14' => 'Fourteen',
        '15' => 'Fifteen',
        '16' => 'Sixteen',
        '17' => 'Seventeen',
        '18' => 'Eighteen',
        '19' => 'Nineteen',
        '20' => 'Twenty',
        '30' => 'Thirty',
        '40' => 'Forty',
        '50' => 'Fifty',
        '60' => 'Sixty',
        '70' => 'Seventy',
        '80' => 'Eighty',
        '90' => 'Ninety'
    );

    // Higher powers
    $dividers = array(
        '10000000' => 'Crore',
        '100000' => 'Lakh',
        '1000' => 'Thousand',
        '100' => 'Hundred'
    );

    $result = '';

    if ($no < 21) {
        return $words[$no];
    } elseif ($no < 100) {
        $tens = floor($no / 10) * 10;
        $units = $no % 10;
        $result = $words[$tens];
        if ($units > 0) {
            $result .= ' ' . $words[$units];
        }
        return $result;
    } else {
        foreach ($dividers as $divider => $divider_word) {
            if ($no >= $divider) {
                $quotient = floor($no / $divider);
                $remainder = $no % $divider;
                $result .= numberToWords($quotient) . ' ' . $divider_word;
                if ($remainder > 0) {
                    $result .= ' ' . numberToWords($remainder);
                }
                return $result;
            }
        }
    }
}

function convertToRupeesAndPaise($number)
{
    $integer_part = floor($number);
    $decimal_part = round(($number - $integer_part) * 100);
    $result = numberToWords($integer_part) . " Rupees";
    if ($decimal_part > 0) {
        $result .= " and " . numberToWords($decimal_part) . " Paise";
    }
    return $result;
}


$date = date('Y-m-d');
// $time = date('H:i:s');
//--------------- check already ordered processed------------------


$item = json_decode($reqdata, true);

$txnId = isset($item['Txn_ID']) ? $item['Txn_ID'] : null;
$cartAmount = isset($item['cartAmount']) ? $item['cartAmount'] : null;
$gst_per = isset($item['gstPercent']) ? $item['gstPercent'] : 0;
$gstAmt = $gstAmount = isset($item['gstAmount']) ? $item['gstAmount'] : 0;
$cgstAmt = $gstAmount / 2;
$sgstAmt = $gstAmount / 2;

$state = isset($item['State']) ? $item['State'] : null;
$state_code = isset($item['state_code']) ? $item['state_code'] : null;
$gstType = (strtoupper($state) == strtoupper($RA_state)) ? 'SGST' : 'IGST';

$panNo = isset($item['custPan']) ? $item['custPan'] : null;
$gstNo = isset($item['custGst']) ? $item['custGst'] : null;

$totalAmount = isset($item['totalAmount']) ? $item['totalAmount'] : null;
$amountInWords = convertToRupeesAndPaise($totalAmount);

$subscriberName = isset($item['Subscriber_Name']) ? $item['Subscriber_Name'] : null;
$contactNo = isset($item['Contact_No']) ? $item['Contact_No'] : null;
$emailID = $emailId = isset($item['Email_ID']) ? $item['Email_ID'] : null;

$address = isset($item['Address']) ? $item['Address'] : null;
$pinCode = isset($item['Pin_Code']) ? $item['Pin_Code'] : null;

$programName = isset($item['Program_Name']) ? $item['Program_Name'] : null;

$displayDuration = isset($item['Display_Duration']) ? $item['Display_Duration'] : null;
$invoiceNumber = $item['Invoice_No'];
$expiry_date = isset($item['expiry_date']) ? date('d-m-Y', strtotime($item['expiry_date'])) : null;

$subsCode = isset($item['subs_code']) ? $item['subs_code'] : null;
$codeExpireDate = isset($item['codeExpireDate']) ? date('d-m-Y', strtotime($item['codeExpireDate'])) : null;
$subscriptionBotId = isset($item['tg_bot']) ? $item['tg_bot'] : null;

$kycLink = isset($item['kyc_link']) && $item['kyc_link'] != '' ? $pubHtml . 'kra-kyc?scopeId=' . $item['kyc_link'] : null;

$custFullAddress = $address . "<br>&nbsp;Pin Code- " . $pinCode . "<br>&nbsp;State-" . $state . "<br>&nbsp;Phone Number-" . $contactNo . "<br>&nbsp;Email-" . $emailId;
$mailContent = isset($item['mailContent']) ? $item['mailContent'] : '';

//$mailContent = isset($item['mailContent']) ? htmlspecialchars_decode(stripslashes($item['mailContent']), ENT_QUOTES) : '';
//$mailContent = preg_replace('/', '', $mailContent);
$filePath = '';

// ------------------------------------ Send mail to Subscriber----------------------------------------------

$invoiceDate = date('d-m-Y');

//  ------------------------------- invoice body -------------------------------------------------

$invoice_body = '';
if (empty($kycLink)) {
    if ($gstAmount > 0) {
        if ($gstType == 'SGST') {
            $cgst_per = "";
            $sgst_per = "";
            if ($gst_per > 0) {
                $cgst_per = ($gst_per / 2);
                $sgst_per = ($gst_per / 2);
            }
            $invoice_body = '<html>
        <head>
            <meta http-equiv="Content-Language" content="en-us">
            <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
            <title>Sales Invoice</title>
            <link rel="shortcut icon" href="title_image.png" />
            <style>
                .remove-underline {
                    text-decoration: none;
                    font-family: Arial, Helvetica, sans-serif;
                    font-weight: 600;
                    font-size: 16px;
                    color: #000;
                }
            </style>
        </head>

        <body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
            <div align="center">
                <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                    <tr>
                        <td align="center" style="border-bottom:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                            <a href="#" class="remove-underline">TAX INVOICE</a>
                        </td>
                    </tr>
                </table>

                <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" width="530" cellspacing="0" cellpadding="0" height="103">
                                <tr>
                                    <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:8px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="124" height="" align="justify">
                                        <address>
                                            <span style="font-style: normal">
                                                <font face="Arial" size="2">
                                                    <img border="0" src="' . $pubhtml_absolute_path . $companyLogo . '" width="70" height="">&nbsp;
                                                </font>
                                            </span>
                                        </address>
                                    </td>
                                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" valign="top" height="">
                                        <address>
                                            <font face="Arial">
                                                <span style="font-style: normal; font-weight: 700">
                                                    ' . $mailCompanyRAName . '</span>
                                            </font>
                                        </address>
                                        <address>
                                            <span style="font-style: normal; font-weight: 700">
                                                <font face="Arial" size="2">(SEBI Registered Research
                                                    Analyst- ' . $RASebiRegNo . ')</font>
                                            </span>
                                        </address>
                                        <address>
                                            <font face="Arial" size="2">
                                                <span style="font-style: normal">' . $companyAddress . '</span>
                                            </font>
                                        </address>
                                        <address>
                                            <span style="font-style: normal">
                                                <font face="Arial" size="2">GSTIN : ' . $companyGST . '</font>
                                            </span>
                                        </address>
                                        <address>
                                            <span style="font-style: normal">
                                                <font face="Arial" size="2">&nbsp;</font>
                                            </span>
                                        </address>
                                    </td>
                                </tr>

                            </table>

                            <table border="0" width="530" cellspacing="0" cellpadding="0" height="256">
                                <tr>
                                    <td style="border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                        <font face="Arial" size="2">Invoice No : <b>
                                                ' . $invoiceNumber . '</b></font>
                                    </td>
                                    <td style="border-right:1px solid #000000; border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                        <font face="Arial" size="2">Place Of Supply
                                            : <b>' . $state . ' (' . $state_code . ')</b></font>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border-left:1px solid #000000;border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                        <font face="Arial" size="2">Invoice Date : <b>' . $invoiceDate . '</b></font>
                                    </td>
                                    <td style="border-right:1px solid #000000; border-bottom: 1px solid #000000; border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                        &nbsp;</td>
                                </tr>
                                
                                <tr>
                                    <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                        <b>
                                            <font face="Arial" size="2">Bill To</font>
                                        </b>
                                    </td>
                                    <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                        <font face="Arial" size="2">
                                            <b>Ship To</b>
                                        </font>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="115" valign="top" align="justify">
                                        <address>
                                            <span style="font-style: normal">
                                                <font face="Arial" size="2">' . $subscriberName . '<br>
                                                    ' . $custFullAddress . '</font>
                                            </span>
                                        </address>
                                    </td>
                                    <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="115" valign="top" align="justify">
                                        <address>
                                            <span style="font-style: normal">
                                                <font face="Arial" size="2">' . $subscriberName . '<br>
                                                    ' . $custFullAddress . '</font>
                                            </span>
                                        </address>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify" colspan="2">
                                        <p align="center"><b><font face="Arial">Invoice Details</font></b>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <table border="0" width="530" cellspacing="0" cellpadding="0" height="93">
                    <tr>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                            <b>
                                <font face="Arial" size="2">ITEM DESCRIPTION</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                            <b>
                                <font face="Arial" size="2">HSN/<br>SAC</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                            <b>
                                <font face="Arial" size="2">QTY</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                            <b>
                                <font face="Arial" size="2">Amount</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" colspan="2">
                            <b>
                                <font face="Arial" size="2">CGST</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" colspan="2">

                            <b>
                                <font face="Arial" size="2">SGST</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                            <b>
                                <font face="Arial" size="2">TOTAL</font>
                            </b>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" height="" style="border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                            <b>
                                <font face="Arial" size="2">%</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                            <b>
                                <font face="Arial" size="2">Amt</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                            <b>
                                <font face="Arial" size="2">%</font>
                            </b>
                        </td>
                        <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                            <b>
                                <font face="Arial" size="2">Amt</font>
                            </b>
                        </td>
                    </tr>

                    <tr>
                        <td align="left" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font size="2" face="Arial">&nbsp; Subscription of <b>' . $programName . '</b></font></span><br>
                        </td>
                        <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font size="2" face="Arial">' . $productHSN . '</font>
                        </td>
                        <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">1</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; border-right:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">' . $cartAmount . '</font>
                        </td>
                        <td align="right" height="" style="padding:1px; " valign="top">
                            <font face="Arial" size="2">' . $cgst_per . '"%"</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font size="2" face="Arial">' . $cgstAmt . '</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">' . $sgst_per . '"%"</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; border-right:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">' . $sgstAmt . '</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-right:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">' . $totalAmount . '</font>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        <td align="left" valign="top" width="" style="border-right:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                    </tr>
                </table>

                <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                    <tr>
                        <td align="left" valign="top" height="33" style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38">
                            <font face="Arial" size="2">Qty</font>
                        </td>
                        <td align="right" valign="top" height="33" style="border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="92">
                            <font face="Arial" size="2">Total Amount </font>
                        </td>
                        <td align="right" valign="top" style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="93" height="33">
                            <font face="Arial" size="2">CGST</font>
                        </td>
                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="81" height="33">
                            <font face="Arial" size="2">SGST</font>
                        </td>
                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="72" height="33">
                            <font face="Arial" size="2">Total GST</font>
                        </td>
                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="99" height="33">
                            <b>
                                <font face="Arial" size="2">Invoice Amount</font>
                            </b>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38" height="33">
                            <p align="center">
                                <font face="Arial" size="2">1</font>
                        </td>
                        <td align="right" valign="top" height="33" style="border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="92">
                            <font face="Arial" size="2">' . $cartAmount . '</font>
                        </td>
                        <td align="right" valign="top" style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="93" height="33">
                            <font face="Arial" size="2">' . $cgstAmt . '</font>
                        </td>

                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="81" height="33">
                            <font face="Arial" size="2">' . $sgstAmt . '</font>
                        </td>

                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="72" height="33">
                            <font face="Arial" size="2">&nbsp;' . $gstAmount . '</font>
                        </td>
                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="99" height="33">
                            <b>
                                <font face="Arial" size="2">' . $totalAmount . '</font>
                            </b>
                        </td>
                    </tr>
                    <td align="left" valign="top" colspan="6">

                        <table border="0" width="529" cellspacing="0" cellpadding="0" height="351">
                            <tr>
                                <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="">
                                    <address>
                                        <span style="font-style: normal">
                                            <font face="Arial" size="2">&nbsp;Amount Chargeable (In words)</font>
                                        </span>
                                    </address>
                                    <address>
                                        <font face="Arial" size="2">
                                            <span style="font-style: normal">&nbsp;<b>' . $amountInWords . ' Only</b></span>
                                        </font>
                                    </address>
                                </td>
                            </tr>
                            <tr>
                                <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="">
                                    <table border="0" width="514" cellspacing="0" cellpadding="0" height="257">
                                        <tr>
                                            <td width="67%" align="left" valign="top">
                                                <address>
                                                    <span style="font-style: normal">
                                                        <font face="Arial" size="2">Notes</font>
                                                    </span>
                                                </address>
                                                <address>
                                                    <span style="font-style: normal">
                                                        <font face="Arial" size="1">Welcome aboard
                                                            towards a journey of Informed Decisions.</font>
                                                    </span>
                                                </address>
                                                <address>
                                                    <span style="font-style: normal">
                                                        <font face="Arial" size="1">Terms &amp; Conditions</font>
                                                    </span>
                                                </address>
                                                <address>
                                                    <span style="font-style: normal">
                                                        <font face="Arial" size="1">&nbsp;By accessing
                                                            the web service <a href="' . $mainWebsite . '">' . $mainWebsite . '</a>( ' . $companyName . ' being a brand name of ' . $mailCompanyRAName . ') or
                                                            subscribing to any of our plan, users agree to
                                                            abide by the terms outlined herein. Terms are
                                                            subject to change; continued use signifies
                                                            acceptance of any modifications. Registration:
                                                            Users must provide accurate information during
                                                            registration. Liability: Usage of the service is
                                                            at users risk. No warranties regarding
                                                            information accuracy or reliability. No
                                                            liability for damages incurred from service use.
                                                            No Refund Policy: Fees are non-refundable and
                                                            subscription transfers are not allowed.
                                                            “Investments in Securities market are subject to
                                                            Market Risks, Read all the related documents
                                                            carefully before Investing.” &quot;Registration
                                                            granted by SEBI &amp; Certification from NISM in no
                                                            way guarantee performance of the intermediary or
                                                            provide any assurance of returns to Investors.&quot;
                                                            Past Performance does not provide the guarantee
                                                            of Future Returns. Please refer to disclaimer on
                                                            website-<a href="' . $research_disclaimer_url . '">' . $research_disclaimer_url . '</a></font>
                                                    </span>
                                                </address>
                                            </td>
                                            <td align="right" valign="bottom">
                                                            
                                                <table border="0" width="149" height="">
                                                    <tr>
                                                        <td style="border:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" align="right" valign="bottom">
                                                            <p align="center">
                                                                <font face="Arial" size="2">' . $mailCompanyRAName . '</font>
                                                            <p align="center">
                                                                <img border="0" src="' . $pubhtml_absolute_path . $signatureImage . '" width="119" height="">
                                                            <p align="center">
                                                                <font face="Arial" size="2">Authorized
                                                                    Signature</font>
                                                        </td>
                                                            
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                    <font color="#FFFFFF">.</font>
                                </td>
                            </tr>
                        </table>
                    </td>
                    </tr>
                </table>
                                                            
            </div>
                                                            
        </body>
                                                            
        </html>';
        } else {

            $igst_per = "";
            if ($gst_per > 0) {
                $igst_per = ($gst_per);
            }

            $invoice_body = '<html>

                    <head>
                    <meta http-equiv="Content-Language" content="en-us">
                    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
                    <title>Sales Invoice</title>
                    <link rel="shortcut icon" href="title_image.png" />
                    <style>
                        .remove-underline {
                            text-decoration:none;
                            font-family:Arial, Helvetica, sans-serif;
                            font-weight:600;
                            font-size:16px;
                            color:#000;
                        }
                    </style>
                    </head>

                    <body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
                    <div align="center">
                            <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                                <tr>
                                    <td align="center" style="border-bottom:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                                    <a href="#" class="remove-underline">TAX INVOICE</a></td>
                                </tr>
                            </table>
                        <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                            <tr>
                                <td align="center" valign="top">
                                <table border="0" width="530" cellspacing="0" cellpadding="0" height="103">
                                    <tr>
                                        <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:8px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="124" height="" align="justify">
                                            <address>
                                                <span style="font-style: normal">
                                                <font face="Arial" size="2">
                                                <img border="0" src="' . $pubhtml_absolute_path . $companyLogo . '" width="70" height="">&nbsp;</font></span>
                                            </address>
                                        </td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" valign="top" height="">
                                            <address>
                                                <font face="Arial">
                                                <span style="font-style: normal; font-weight: 700">
                                                ' . $mailCompanyRAName . '</span></font>
                                            </address>
                                            <address>
                                                <span style="font-style: normal; font-weight: 700">
                                                <font face="Arial" size="2">(SEBI Registered Research 
                                                Analyst- ' . $RASebiRegNo . ')</font></span>
                                            </address>
                                            <address>
                                                <font face="Arial" size="2">
                                                <span style="font-style: normal">' . $companyAddress . '</span></font>
                                            </address>
                                                <span style="font-style: normal">
                                                <font face="Arial" size="2">GSTIN : ' . $companyGST . '</font></span>
                                            </address>
                                            <address>
                                                <span style="font-style: normal">
                                                <font face="Arial" size="2">&nbsp;</font></span>
                                            </address>
                                        </td>
                                    </tr>

                                    </table>

                                    <table border="0" width="530" cellspacing="0" cellpadding="0" height="256">
                                    <tr>
                                        <td style="border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                            <font face="Arial" size="2">Invoice No : <b>
                                            ' . $invoiceNumber . '</b></font>
                                        </td>
                                        <td style="border-right:1px solid #000000; border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                            <font face="Arial" size="2">Place Of Supply 
                                            : <b>' . $state . ' (' . $state_code . ')</b></font>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="border-left:1px solid #000000; padding-left:4px;border-bottom:1px solid #000000; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                            <font face="Arial" size="2">Invoice Date : <b>' . $invoiceDate . '</b></font>
                                        </td>
                                        <td style="border-right:1px solid #000000; border-left:1px solid #000000;border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                            &nbsp;
                                        </td>
                                    </tr>

                                    

                                    

                                    <tr>
                                        <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                            <b><font face="Arial" size="2">Bill To</font></b>
                                        </td>
                                        <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                            <font face="Arial" size="2">
                                            <b>Ship To</b></font>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="115" valign="top" align="justify">
                                            <address>
                                                <span style="font-style: normal">
                                                    <font face="Arial" size="2">' . $subscriberName . '<br>' . $custFullAddress . '</font>
                                                </span>
                                            </address>
                                        </td>
                                        <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="115" valign="top" align="justify">
                                            <address>
                                                <span style="font-style: normal">
                                                    <font face="Arial" size="2">' . $subscriberName . '<br>' . $custFullAddress . '</font>
                                                </span>
                                            </address>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify" colspan="2">
                                            <p align="center"><b><font face="Arial">Invoice Details</font></b>
                                        </td>
                                    </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>


                            <table border="0" width="530" cellspacing="0" cellpadding="0" height="93">
                                <tr>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                                    <b><font face="Arial" size="2">ITEM DESCRIPTION</font></b></td>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                                    <b>
                                    <font face="Arial" size="2">HSN/<br>SAC</font></b></td>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                                    <b>
                                    <font face="Arial" size="2">QTY</font></b></td>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                                        <b><font face="Arial" size="2">Amount</font></b></td>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" colspan="2">

                                        <b><font face="Arial" size="2">IGST</font></b></td>
                                    <td align="center" height="" style="border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" rowspan="2">
                                        <b><font face="Arial" size="2">TOTAL</font></b></td>
                                </tr>

                                <tr>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                                        <b>
                                        <font face="Arial" size="2">%</font></b></td>
                                    <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                                        <b>
                                        <font face="Arial" size="2">Amt</font></b></td>
                                </tr>


                                <tr>
                                    <td align="left" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                        <font size="2" face="Arial">&nbsp; Subscription of <b>' . $programName . '</b></font></span><br>
                                    </td>
                                    <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                    <font size="2" face="Arial">' . $productHSN . '</font></td>
                                    <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                    <font face="Arial" size="2">1</font></td>
                                    <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                        <font face="Arial" size="2">' . $cartAmount . '</font></td>
                                    <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">               
                                        <font face="Arial" size="2">' . $igst_per . '"%"</font></td>
                                    <td align="right" height="" style="padding:1px; border-left:1px solid #000000; border-right:1px solid #000000; " valign="top">

                                        <font face="Arial" size="2"> ' . $gstAmt . '</font></td>
                                    <td align="right" height="" style="padding:1px; border-right:1px solid #000000; " valign="top">

                                        <font face="Arial" size="2">' . $totalAmount . '</font></td>
                                </tr>		
                                <tr>
                                    <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="left" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="left" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="left" valign="top" width="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                    <td align="left" valign="top" width="" style="border-right:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                                </tr>
                            </table>

                                <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                                    <tr>
                                        <td align="left" valign="top" height="33"  style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38">
                                        <font face="Arial" size="2">Qty</font></td>

                                        <td align="right" valign="top" height="33" style="border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="92">
                                        <font face="Arial" size="2">Total Amount </font></td>

                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="81" height="33">
                                        <font face="Arial" size="2">IGST</font></td>

                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="72" height="33">
                                        <font face="Arial" size="2">Total GST</font></td>

                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="99" height="33">
                                        <b><font face="Arial" size="2">Invoice Amount</font></b></td>



                                    </tr>
                                    <tr>

                                        <td align="left" valign="top"  style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38" height="33">
                                        <p align="center">
                                        <font face="Arial" size="2">1</font></td>

                                        <td align="right" valign="top" height="33" style="border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="92">
                                        <font face="Arial" size="2">' . $cartAmount . '</font></td>

                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="81" height="33">
                                        <font face="Arial" size="2">' . $gstAmount . '</font></td>

                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="72" height="33">
                                        <font face="Arial" size="2">&nbsp;' . $gstAmount . '</font></td>
                                        <td align="right" valign="top" style="border-right: 1px solid #000000; border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="99" height="33">
                                        <b>
                                        <font face="Arial" size="2">' . $totalAmount . '</font></b></td>
                                    </tr>
                                <td align="left" valign="top" colspan="5">

                                            <table border="0" width="529" cellspacing="0" cellpadding="0" height="351">
                                                <tr>
                                                    <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="">
                                        <address>
                                            <span style="font-style: normal">
                                            <font face="Arial" size="2">&nbsp;Amount Chargeable (In words)</font></span></address>
                                        <address>
                                            <font face="Arial" size="2">
                                            <span style="font-style: normal">&nbsp;<b>' . $amountInWords . ' Only</b></span></font></address>
                                        </td>
                                    </tr>
                                    <tr>
                                    <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="">
                                        <table border="0" width="514" cellspacing="0" cellpadding="0" height="257">
                                            <tr>
                                                <td width="67%" align="left" valign="top">
                                                <address>
                                                    <span style="font-style: normal">
                                                    <font face="Arial" size="2">Notes</font></span></address>
                                                <address>
                                                    <span style="font-style: normal">
                                                    <font face="Arial" size="1">Welcome aboard 
                                                    towards a journey of Informed Decisions.</font></span></address>
                                                <address>
                                                    <span style="font-style: normal">
                                                    <font face="Arial" size="1">Terms &amp; Conditions</font></span></address>
                                                <address>
                                                    <span style="font-style: normal">
                                                    <font face="Arial" size="1">&nbsp;By accessing 
                                                    the web service <a href="' . $mainWebsite . '">' . $mainWebsite . '</a>( ' . $companyName . ' being a brand name of ' . $mailCompanyRAName . ') or 
                                                    subscribing to any of our plan, users agree to 
                                                    abide by the terms outlined herein. Terms are 
                                                    subject to change; continued use signifies 
                                                    acceptance of any modifications. Registration: 
                                                    Users must provide accurate information during 
                                                    registration. Liability: Usage of the service is 
                                                    at users risk. No warranties regarding 
                                                    information accuracy or reliability. No 
                                                    liability for damages incurred from service use. 
                                                    No Refund Policy: Fees are non-refundable and 
                                                    subscription transfers are not allowed. 
                                                    “Investments in Securities market are subject to 
                                                    Market Risks, Read all the related documents 
                                                    carefully before Investing.” &quot;Registration 
                                                    granted by SEBI &amp; Certification from NISM in no 
                                                    way guarantee performance of the intermediary or 
                                                    provide any assurance of returns to Investors.&quot; 
                                                    Past Performance does not provide the guarantee 
                                                    of Future Returns. Please refer to disclaimer on 
                                                    website-<a href="' . $research_disclaimer_url . '">' . $research_disclaimer_url . '</a></font></span></address>
                                                </td>
                                                <td align="right" valign="bottom">
                                                    
                                                <table border="0" width="149" height="">
                                                    <tr>
                                                        <td style="border:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" align="right" valign="bottom">
                                                        <p align="center">
                                                        <font face="Arial" size="2">' . $mailCompanyRAName . '</font><p align="center">
                                                        <img border="0" src="' . $pubhtml_absolute_path . $signatureImage . '" width="119" height=""><p align="center">
                                                        <font face="Arial" size="2">Authorized 
                                                        Signature</font></td>
                                                    
                                                    </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            </table><font color="#FFFFFF">.</font></td>							
                                        </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                    </div>
                                                    
                    </body>
                                                    
                    </html>';
        }
    } else {
        $invoice_body = '<html>            
            <head>
            <meta http-equiv="Content-Language" content="en-us">
            <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
            <title>Sales Invoice</title>
            <link rel="shortcut icon" href="title_image.png" />
            <style>
            .remove-underline
            {
                            
            text-decoration:none;
            font-family:Arial, Helvetica, sans-serif;
            font-weight:600;
            font-size:16px;
            color:#000;           
            }
                            
            </style>
            </head>       
            <body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
                            
            <div align="center">
                            
                    <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                        <tr>
                            <td align="center" style="border-bottom:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                            <a href="#" class="remove-underline">TAX INVOICE</a></td>
                        </tr>
                    </table>
                            
                <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                    <tr>
                        <td align="center" valign="top">
                            
                        <table border="0" width="530" cellspacing="0" cellpadding="0" height="103">
                            <tr>
                                <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:8px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="124" height="" align="justify">
                                    <address>
                                    <span style="font-style: normal">
                                    <font face="Arial" size="2">
                                    <img border="0" src="' . $pubhtml_absolute_path . $companyLogo . '" width="70" height="">&nbsp;</font></span></address>
                                </td>
                                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" valign="top" height="">
                                <address>
                                    <font face="Arial">
                                    <span style="font-style: normal; font-weight: 700">
                                    ' . $mailCompanyRAName . '</span></font></address>
                                <address>
                                    <span style="font-style: normal; font-weight: 700">
                                    <font face="Arial" size="2">(SEBI Registered Research
                                                        Analyst- ' . $RASebiRegNo . ')</font></span></address>
                                <address>
                                    <font face="Arial" size="2">
                                    <span style="font-style: normal">' . $companyAddress . '</span></font></address>

                                <address>
                                    <span style="font-style: normal">
                                    <font face="Arial" size="2">&nbsp;</font></span></address></td>
                            </tr>
                            
                            </table>
                            
                            <table border="0" width="530" cellspacing="0" cellpadding="0" height="256">
                            <tr>
                                <td style="border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                    <font face="Arial" size="2">Invoice No : <b>
                                    ' . $invoiceNumber . '</b></font></td>
                                <td style="border-right:1px solid #000000; border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                    &nbsp;</td>
                            </tr>
                            
                            <tr>
                                <td style="border-left:1px solid #000000;border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                    <font face="Arial" size="2">Invoice Date : <b>' . $invoiceDate . '</b></font></td>
                                <td style="border-right:1px solid #000000;border-bottom: 1px solid #000000; border-left:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                    &nbsp;</td>
                            </tr>
                            
                        
                            
                            
                            <tr>
                                <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="" valign="top" align="justify">
                                    <b><font face="Arial" size="2">Bill To</font></b></td>
                                <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify">
                                    <font face="Arial" size="2">
                                    <b>Ship To</b></font></td>
                            </tr>
                            
                            <tr>
                                <td style="border-left:1px solid #000000; border-bottom: 1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" width="263" height="115" valign="top" align="justify">
                                    <address>
                                                <span style="font-style: normal">
                                                    <font face="Arial" size="2">' . $subscriberName . '<br>
                                                        ' . $custFullAddress . '</font>
                                                </span>
                                            </address>
                                </td>
                                <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="115" valign="top" align="justify">
                                    <address>
                                                <span style="font-style: normal">
                                                    <font face="Arial" size="2">' . $subscriberName . '<br>
                                                        ' . $custFullAddress . '</font>
                                                </span>
                                            </address>
                                </td>
                            </tr>
                            
                            <tr>
                                <td style="border-right:1px solid #000000; border-left:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" height="" valign="top" align="justify" colspan="2">
                                    <p align="center"><b><font face="Arial">Invoice Details</font></b></td>
                            </tr>
                            
                            </table>
                            
                            
                        </td>
                    </tr>
                </table>
                            
                            
                    <table border="0" width="530" cellspacing="0" cellpadding="0" height="93">
                        <tr>
                            <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                            <p align="left">
                            <b><font face="Arial" size="2">ITEM DESCRIPTION</font></b></td>
                            <td align="center" height="" style="border-left: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                            <b>
                            <font face="Arial" size="2">QTY</font></b></td>
                            <td align="center" height="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                                <p align="right">
                                <b><font face="Arial" size="2">Amount</font></b></td>
                            <td align="center" height="" style="border-right: 1px solid #000000; border-bottom: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px">
                                <p align="right">
                                <b><font face="Arial" size="2">TOTAL</font></b></td>
                        </tr>
                            
                            
                        <tr>
                            <td align="left" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            
                            
                                <font size="2" face="Arial">&nbsp;Subscription of <b>' . $programName . '</b></font></span><br>
                            
                            
                            </td>
                            <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">1</font></td>
                            <td align="right" height="" style="padding:1px; border-left:1px solid #000000; border-right:1px solid #000000; " valign="top">

                                <font face="Arial" size="2">' . $totalAmount . '</font></td>
                            <td align="right" height="" style="padding:1px; border-right:1px solid #000000; " valign="top">
                            

                                <font face="Arial" size="2">' . $totalAmount . '</font></td>
                        </tr>

                        <tr>
                            <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                            <td align="center" valign="top" width="" style="border-left: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                            <td align="left" valign="top" width="" style="border-left: 1px solid #000000; border-right: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                            <td align="left" valign="top" width="" style="border-right:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" height="21">&nbsp;</td>
                        </tr>
                    </table>
                            
                        <table border="0" width="530" cellspacing="0" cellpadding="0" height="">
                            <tr>
                                <td align="left" valign="top" height="33"  style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38">
                                <font face="Arial" size="2">Qty</font></td>

                                <td align="right" valign="top" height="33" style="border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="">
                                <font face="Arial" size="2">Total Amount </font></td>

                                <td align="right" valign="top" style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="" height="33">
                                <b><font face="Arial" size="2">Invoice Amount</font></b></td>



                            </tr>
                            <tr>
                            
                                <td align="left" valign="top"  style="border-right:1px solid #000000; border-left:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="38" height="33">
                                <p align="center">
                                <font face="Arial" size="2">1</font></td>

                                <td align="right" valign="top" height="33" style="border-top: 1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="276">
                                <font face="Arial" size="2">' . $totalAmount . '</font></td>

                                <td align="right" valign="top" style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" width="174" height="33">
                                <b>
                                <font face="Arial" size="2">' . $totalAmount . '</font></b></td>
                            </tr>
                        <td align="left" valign="top" colspan="3">

                                    <table border="0" width="529" cellspacing="0" cellpadding="0" height="310">
                                        <tr>
                                            <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-top:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="">
                                <address>
                                    <span style="font-style: normal">
                                    <font face="Arial" size="2">&nbsp;Amount Chargeable (In words)</font></span></address>
                                <address>
                                    <font face="Arial" size="2">
                                    <span style="font-style: normal">&nbsp;<b>' . $amountInWords . ' Only</b></span></font></address>
                                </td>
                            </tr>
                            <tr>
                            <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000; padding-left:4px; padding-right:4px; padding-top:1px; padding-bottom:1px" colspan="7" valign="top" height="259">
                                <table border="0" width="514" cellspacing="0" cellpadding="0" height="201">
                                    <tr>
                                        <td width="67%" align="left" valign="top">
                                        <address>
                                            <span style="font-style: normal">
                                            <font face="Arial" size="2">Notes</font></span></address>
                                        <address>
                                            <span style="font-style: normal">
                                            <font face="Arial" size="1">Welcome aboard 
                                            towards a journey of Informed Decisions.</font></span></address>
                                        <address>
                                            <span style="font-style: normal">
                                            <font face="Arial" size="1">Terms &amp; Conditions</font></span></address>
                                        <address>
                                            <span style="font-style: normal">
                                            <font face="Arial" size="1">&nbsp;By accessing 
                                            the web service <a href="' . $mainWebsite . '">' . $mainWebsite . '</a>( ' . $companyName . ' being a brand name of ' . $mailCompanyRAName . ') or 
                                            subscribing to any of our plan, users agree to 
                                            abide by the terms outlined herein. Terms are 
                                            subject to change; continued use signifies 
                                            acceptance of any modifications. Registration: 
                                            Users must provide accurate information during 
                                            registration. Liability: Usage of the service is 
                                            at user\'s risk. No warranties regarding 
                                            information accuracy or reliability. No 
                                            liability for damages incurred from service use. 
                                            No Refund Policy: Fees are non-refundable and 
                                            subscription transfers are not allowed. 
                                            “Investments in Securities market are subject to 
                                            Market Risks, Read all the related documents 
                                            carefully before Investing.” &quot;Registration 
                                            granted by SEBI &amp; Certification from NISM in no 
                                            way guarantee performance of the intermediary or 
                                            provide any assurance of returns to Investors.&quot; 
                                            Past Performance does not provide the guarantee 
                                            of Future Returns. Please refer to disclaimer on 
                                            website-<a href="' . $research_disclaimer_url . '">' . $research_disclaimer_url . '</a></font></span></address>
                                        </td>
                                        <td align="right" valign="bottom">
                                            
                                        <table border="0" width="149" height="">
                                            <tr>
                                                <td style="border:1px solid #000000; padding-left: 4px; padding-right: 4px; padding-top: 1px; padding-bottom: 1px" align="right" valign="bottom">
                                                <p align="center">
                                                <font face="Arial" size="2">' . $mailCompanyRAName . '</font>
                                                <p align="center">
                                                <img border="0" src="' . $pubhtml_absolute_path . $signatureImage . '" width="119" height="">

                                                <font face="Arial" size="2">Authorized 
                                                Signature</font></td>
                                            
                                            </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    </table><font color="#FFFFFF">.</font></td>							
                                </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>                     
            </div>
                                            
            </body>
                                            
            </html>';
    }


    //  ---------------------------------- end invoice body -------------------------------------------

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', true);
    $dompdf = new Dompdf($options);

    $dompdf->loadHtml($invoice_body);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $pdfOutput = $dompdf->output();

    $fileName = 'INV_' . generateUniqueInvoiceName() . '.pdf';
    $filePath = $fileSavePath . $fileName;

    file_put_contents($filePath, $pdfOutput);
    $pdfPath = $fileName;

    $inv_data = array(
        'invoice_path' => $pdfPath,
        'txn_id' => trim($txnId)
    );
    $inv_jsonData = json_encode($inv_data);

    $inv_calhttp = new httpCall("saveInvoicePath_api.php", $inv_jsonData);
    $inv_httpReturn = $inv_calhttp->httpPost();
}

//=================================================================================

//------------------------------Sending Email to Admin ---------------------------------


$admin_mail_body = "
        <html>
        <head>
        <style>
            body {
                font-family: DejaVu Sans, sans-serif;
                color: #333;
                line-height: 1.6;
            }
            h2 {
                color: #007bff;
            }
            .details {
                margin-top: 10px;
            }
            .details b {
                color: #000;
            }
        </style>
        </head>
        <body>
            <h2>New Subscription Purchase Notification</h2>

            <p>A new subscription purchase has been successfully processed. Below are the transaction details:</p>

            <div class='details'>
                <p><u><b>Transaction Summary:</b></u></p>
                <p>
                    <b>Transaction ID:</b> {$txnId}<br>
                    <b>Customer Name:</b> {$subscriberName}<br>
                    <b>Customer Email:</b> {$emailId}<br>
                    <b>Program Name:</b> {$programName}<br>
                    <b>Amount Paid:</b> ₹{$totalAmount}<br>
                    <b>Plan Expiry Date:</b> " . date('d-m-Y', strtotime($expiry_date)) . "
                </p>
            </div>

            <p>For more details, please visit the <b>Transaction</b> page in the Admin Panel.</p>

        </body>
        </html>";


$post_field_admin = "origin=pg_fast_payment&to=" . $CC_selfEmalId . " &subject=New Subscription Purchase&msg=" . urlencode($admin_mail_body) . "&attachment=";

$url = $emailFilePath;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_VERBOSE, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field_admin);
$httpResponse = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
}

curl_close($ch);

//------------------------------Sending Email ---------------------------------
$linkHtml = '';
if (!empty($kycLink)) {
    $linkHtml = "
        <div style='background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>
            <p style='color:#721c24; font-size: 14px; margin: 0 0 10px;'>
                <b>Important: KYC Verification Pending!</b><br>To join our Telegram channel and unlock exclusive content, you need to complete your KYC verification.
            </p>
            <a href='{$kycLink}' target='_blank' style='display: inline-flex; align-items: center; background-color: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'><img src='{$pubHtml}images/kyc.png' alt='Telegram' style='width: 20px; height: 20px; margin-right: 10px;'>Start KYC Verification</a>
        </div>";
}



$subscriptionDetails = '';
if (!empty($subsCode)) {
    $subscriptionDetails = "
    <div style='background-color:#79b3f7; padding: 15px; border-radius: 5px; margin: 20px 0; color:#000;'>
    <h2><u>Subscription Details</u></h2>
        <p style='font-size: 14px; margin: 5px 0;'>
            Subscription Code:<br><b style='border:1px solid #000; padding:5px; background-color:#fff; border-radius:5px; color:#000;'>{$subsCode}</b><br>
            Code Expiry Date:<b> {$codeExpireDate}</b>
        </p>
        
        <a href='{$subscriptionBotId}?start={$subsCode}' target='_blank' style='display: inline-flex; align-items: center; background-color: #0d6efd; color: white; padding: 10px 10px; text-decoration: none; border-radius: 5px;'>
            <img src='{$pubHtml}images/telegram-icon.png' alt='Telegram' style='width: 20px; height: 20px; margin-right: 5px; margin-top:3px;'> 
            Verify Subscription Code
        </a>
    </div>";
}


$mail_body = "
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f9f9f9;
            }
            .email-container {
                width: 90%;
                max-width: 600px;
                margin: 20px auto;
                background-color: #ffffff;
                border: 1px solid #e0e0e0;
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .email-header {
                text-align: center;
                border-bottom: 2px solid #0d6efd;
                padding-bottom: 10px;
            }
            .email-header h1 {
                font-size: 24px;
                color: #333333;
            }
            .email-body {
                color: #555555;
                font-size: 14px;
                line-height: 1.6;
                margin: 20px 0;
            }
            .email-body h2 {
                font-size: 18px;
                color: #333333;
                margin-bottom: 10px;
            }
            .email-footer {
                text-align: center;
                margin-top: 20px;
                font-size: 12px;
                color: #777777;
            }
            .btn-primary {
                display: inline-block;
                background-color: #0d6efd;
                color: #ffffff !important;
                padding: 7px 5px;
                text-decoration: none;
                border-radius: 5px;
                font-size: 12px;
                font-weight: bold;
                margin: 10px 0;
            }
            .btn-primary img {
                vertical-align: middle;
                margin-right: 8px;
            }
            .dnd-section {
                background-color: #f8f9fa;
                border: 1px solid #e9ecef;
                border-radius: 5px;
                padding: 15px;
                margin: 20px 0;
            }
            .disclaimer {
                font-size: 11px;
                color: #6c757d;
                border-top: 1px solid #dee2e6;
                padding-top: 15px;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='email-header'>
                <h1>Invoice & Payment Details</h1>
            </div>
            <div class='email-body'>
                <p>Dear <b>{$subscriberName}</b>,</p>
                <p>Greetings from {$mailCompanyBrand}!</p>
                <p>We hope this email finds you well. Please find attached your <b>Invoice</b> and payment details for your reference:</p>

                <h2>Payment Summary</h2>
                <p>
                    <b>Transaction ID:</b> {$txnId}<br>
                    <b>Program Name:</b> {$programName}<br>
                    <b>Amount Paid:</b> ₹{$totalAmount}<br>
                    <b>Plan Validity:</b> {$displayDuration}<br>
                    <b>Plan Expiry Date:</b> {$expiry_date}<br>
                </p>

                {$linkHtml}
                {$subscriptionDetails}

                
				<p>{$mailContent}</p>
                <p>Thank you for your cooperation. If you have any questions or need further assistance, please feel free to reach out.</p>
            </div>

            <div class='email-footer'>
                <p><b>Warm Regards,</b><br>
                {$mailCompanyBrand}<br>
                <a href='mailto:{$companyEmail}'>{$companyEmail}</a><br>
                {$companyPhone}</p>

                <div class='disclaimer'>
                    <p><b>DISCLAIMER</b></p>
                    <p>Registration granted by SEBI, enlistment with RAASB and certification from NISM in no way guarantee the performance of the intermediary or provide any assurance of returns to investors. The securities quoted, if any, are for illustration only and are not recommendatory. Investments in the securities market are subject to market risks. Read all the related documents carefully before investing.</p>
                </div>
            </div>
        </div>
    </body>
    </html>";


$mail_body = urlencode($mail_body);

$attachment_pdf = '';
if (!empty($filePath)) {
    $attachment_pdf = $filePath;
}
$post_field = "origin=pg_fast_payment&to=" . $emailID . "&subject=Payment Successful&msg=" . $mail_body . "&attachment=";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_VERBOSE, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field);
$httpResponse1 = curl_exec($ch);
// echo $httpResponse1 . "<<1>>";
curl_close($ch);

if (empty($kycLink)) {
    //------------------------------Sending welcome Email ---------------------------------
    $welcome_mail_body = "<html>
        <head>
        <style>
            body {
              font-family: Arial, sans-serif;
              line-height: 1.6;
              color: #333;
              background-color: #f9f9f9;
              margin: 0;
              padding: 20px;
            }
            .card {
              max-width: 600px;
              margin: 0 auto;
              background-color: #fff;
              border: 1px solid #ddd;
              border-radius: 8px;
              box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
              overflow: hidden;
            }
            .card-header {
              background-color: #007bff;
              color: #fff;
              padding: 15px;
              text-align: center;
              font-size: 18px;
              font-weight: bold;
            }
            .card-logo {
              text-align: center;
              margin: 15px 0;
            }
            .card-logo img {
              max-height: 50px;
            }
            .card-body {
              padding: 20px;
            }
            .card-footer {
              background-color: #f1f1f1;
              padding: 15px;
              font-size: 12px;
              color: #666;
              text-align: center;
              border-top: 1px solid #ddd;
            }
            p {
              margin: 10px 0;
            }
            ul {
              margin: 10px 0 10px 20px;
            }
           
            .btn-primary {
              font-size: 12px;
              display: inline-block;
              background-color: #007bff;
              color: #fff;
              padding: 7px 5px;
              border-radius: 5px;
              text-decoration: none;
              margin: 10px 0;
            }
            .btn-primary:hover {
              background-color: #0056b3;
              text-decoration: none;
            }
            .dnd-section {
              background-color: #f8f9fa;
              border: 1px solid #e9ecef;
              border-radius: 5px;
              padding: 15px;
              margin: 20px 0;
            }
        </style>
        </head>
        <body>
        <div class='card'>
            <div class='card-header'>Invoice Notification</div>

            <div class='card-body'>
            <p>Dear {$subscriberName},</p>
            <p>
                Greetings for the day!
            </p>
            <p>We hope this email finds you well. Please find the attachment of your <strong>Invoice</strong>.</p>
            <p>If you have any questions or concerns regarding this invoice, please do not hesitate to reach out. Your prompt attention to this matter is greatly appreciated.</p>

            

            <p>Thank you, We look forward to continuing to work with you in the future.</p>

            <p><strong>Best Regards,</strong><br>
            <strong>{$mailCompanyRAName}</strong><br>
            <strong>Email Address: <a href='mailto:{$companyEmail}'>{$companyEmail}</a></strong><br>
            <strong>Contact Number: {$companyPhone}</strong></p>
            </div>

            <div class='card-footer'>
            <p>
                DISCLAIMER
            </p>
            <p>
                Registration granted by SEBI, enlistment with RAASB and certification from NISM in no way guarantee the performance of the intermediary or provide any assurance of returns to investors. The securities quoted, if any, are for illustration only and are not recommendatory. Investments in the securities market are subject to market risks. Read all the related documents carefully before investing.
            </p>
            <p>
                <strong>{$mailCompanyRAName}</strong><br>
                SEBI Registered Research Analyst - Registration No. {$RASebiRegNo}<br>
                <a href='{$privacy_policy_url}'>Privacy Policy</a> | 
                <a href='{$terms_conditions_url}'>Terms and Conditions</a> |
                <a href='{$research_disclaimer_url}'>Research Disclaimer</a>
            </p>
            </div>
        </div>
        </body>
        </html>";

    $mail_subject = "Welcome Aboard! Let's Navigate the markets with Informed decisions!";

    $bcc = array();

    $bcc[] = array(
        'email' => $CC_selfEmalId
    );

    $bcc_j = json_encode($bcc);
    $post_field2 = "origin=pg_fast_payment&to=" . $emailID . "&subject=" . $mail_subject . "&msg=" . $welcome_mail_body . "&attachment=" . $attachment_pdf . "&bcc=" . $bcc_j;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_VERBOSE, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field2);

    // curl_close($ch);
    $httpResponse3 = curl_exec($ch);
    curl_close($ch);
}
