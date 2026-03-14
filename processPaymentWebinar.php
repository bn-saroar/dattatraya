<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

$logFolder = __DIR__ . '/task_logs/';

if (!is_dir($logFolder)) {
    mkdir($logFolder, 0755, true);
}
ini_set('error_log', $logFolder . 'error.log');

$pubHtml = '/home/tradese/public_html/';
$public_html_path = "/home/tradese/public_html/clientmultiplepg/";
$fileSavePath = "/home/tradese/clientdemo-image/txn_inv_pdf/";
$save_invoice_path = "https://development.technotroninfosys.com/tradeset-live-master-api/demomultipg-api/";
$mailUrl = "https://tradeset.co.in/clientmultiplepg/automailr/pgmail.php";

include($public_html_path . 'controllers/dompdf/autoload.inc.php');
include($public_html_path . 'common/companyDetails.php');
include $public_html_path . "common/path.php";


function generateUniqueInvoiceName()
{
    $char_set = "0123456789";
    $max = strlen($char_set) - 1;
    $ord_id = "";
    for ($i = 1; $i <= 8; $i++) {
        $ord_id .= $char_set[mt_rand(0, $max)];
    }
    $timestamp = date('YmdHis');
    return $ord_id . '_' . $timestamp;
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

use Dompdf\Dompdf;
use Dompdf\Options;

$reqdata = file_get_contents("php://input");
$item = json_decode($reqdata, true);

// Common data extraction
$txnId = isset($item['Txn_ID']) ? $item['Txn_ID'] : null;
$cartAmount = isset($item['cartAmount']) ? $item['cartAmount'] : null;
$gst_per = isset($item['gstPercent']) ? $item['gstPercent'] : 0;
$gstAmount = isset($item['gstAmount']) ? $item['gstAmount'] : 0;
$totalAmount = isset($item['totalAmount']) ? $item['totalAmount'] : null;

$subscriberName = isset($item['Subscriber_Name']) ? $item['Subscriber_Name'] : null;
$contactNo = isset($item['Contact_No']) ? $item['Contact_No'] : null;
$emailID = $emailId = isset($item['Email_ID']) ? $item['Email_ID'] : null;

$address = isset($item['Address']) ? $item['Address'] : null;
$pinCode = isset($item['Pin_Code']) ? $item['Pin_Code'] : null;
$state = isset($item['State']) ? $item['State'] : null;
$state_code = isset($item['state_code']) ? $item['state_code'] : null;

$gstType = (strtoupper($state) == $RA_state) ? 'SGST' : 'IGST';
$gstAmt = $gstAmount = isset($item['gstAmount']) ? $item['gstAmount'] : 0;
$cgstAmt = $gstAmount / 2;
$sgstAmt = $gstAmount / 2;

$panNo = isset($item['custPan']) ? $item['custPan'] : null;
$gstNo = isset($item['custGst']) ? $item['custGst'] : null;

$webinarTitle = isset($item['webinar_title']) ? $item['webinar_title'] : null;
$webinarDate = isset($item['webinar_date']) ? $item['webinar_date'] : null;
$webinarTime = isset($item['webinar_time']) ? $item['webinar_time'] : null;
$webinarDuration = isset($item['webinar_duration']) ? $item['webinar_duration'] : null;
$webinarLink = isset($item['webinar_link']) ? $item['webinar_link'] : null;

$invoiceNumber = $item['Invoice_No'];
$invoiceDate = date('d-m-Y');

$custFullAddress = $address . "<br>&nbsp;Pin Code- " . $pinCode . "<br>&nbsp;State-" . $state . "<br>&nbsp;Phone Number-" . $contactNo . "<br>&nbsp;Email-" . $emailId;
//$custFullAddress = $address . "&lt;br&gt;&nbsp;Pin Code- " . $pinCode . "&lt;br&gt;&nbsp;State-" . $state . "&lt;br&gt;&nbsp;Phone Number-" . $contactNo . "&lt;br&gt;&nbsp;Email-" . $emailID;

$amountInWords = convertToRupeesAndPaise($totalAmount);

if ($gstAmount > 0) {
    if ($gstType == 'SGST') {
        $cgst_per = "";
        $sgst_per = "";
        if ($gst_per > 0) {
            $cgstAmt = $sgstAmt = ($gstAmount / 2);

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
                                                    <img border="0" src="' . $public_html_path . $companyLogo . '" width="70" height="">&nbsp;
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
                                                <font face="Arial" size="2">(SEBIRegistered Research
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
                            <font size="2" face="Arial">&nbsp; Subscription of <b>' . $webinarTitle . '</b></font></span><br>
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
                            <font face="Arial" size="2">' . $cgst_per . '%</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font size="2" face="Arial">' . $cgstAmt . '</font>
                        </td>
                        <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                            <font face="Arial" size="2">' . $sgst_per . '%</font>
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
                                                                <img border="0" src="' . $public_html_path . $signatureImage . '" width="119" height="">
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
                                                <img border="0" src="' . $public_html_path . $companyLogo . '" width="70" height="">&nbsp;</font></span>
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
                                                <font face="Arial" size="2">(SEBIRegistered Research 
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
                                        <font size="2" face="Arial">&nbsp; Subscription of <b>' . $webinarTitle . '</b></font></span><br>
                                    </td>
                                    <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                    <font size="2" face="Arial">' . $productHSN . '</font></td>
                                    <td align="center" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                    <font face="Arial" size="2">1</font></td>
                                    <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">
                                        <font face="Arial" size="2">' . $cartAmount . '</font></td>
                                    <td align="right" height="" style="padding:1px; border-left:1px solid #000000; " valign="top">               
                                        <font face="Arial" size="2">' . $igst_per . '%</font></td>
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
                                                        <img border="0" src="' . $public_html_path . $signatureImage . '" width="119" height=""><p align="center">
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
        <title>Invoice</title> <link rel="shortcut icon" href="title_image.png" />
        <style>
            .remove-underline {
                text-decoration: none;
                font-family: Arial, Helvetica, sans-serif;
                font-weight: 600;
                font-size: 16px;
                color: #000;
            }
            body {
                font-family: Arial, Helvetica, sans-serif;
                font-size:12px;
            }
            table {
                width: 100%; 
                border-collapse: collapse; /* Cleaner table borders */
            }
            td, th {
                padding: 4px;
                border: 1px solid #000000; /* Border for all cells for clarity, adjust as needed */
            }
            .no-border td, .no-border th, .no-border{
                border: none !important;
            }
            .header-table td {
                 border-bottom: 1px solid #000000;
            }
            .company-details td {
                border-left:1px solid #000000;
                border-right:1px solid #000000;
                padding-left:8px;
                padding-right:4px;
            }
            .company-details .logo-cell {
                 border-bottom: 1px solid #000000;
            }
             .company-details .address-cell {
                 border-bottom: 1px solid #000000;
             }
            .invoice-info td {
                border-left:1px solid #000000;
                border-right:1px solid #000000;
                padding-left:4px;
                padding-right:4px;
            }
            .item-table th {
                background-color: #f2f2f2;
                text-align: center;
            }
            .item-table td {
                text-align: right;
            }
            .item-table td.description {
                text-align: left;
            }
             .item-table td.center-align {
                text-align: center;
            }
            .totals-table td {
                text-align: right;
            }
            .totals-table td.label {
                text-align: left;
            }
    
        </style>
    </head>
    
    <body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
        <div align="center">
            <table border="0" width="530" cellspacing="0" cellpadding="0" style="border:1px solid #000;">
                <tr>
                    <td align="center" style="border-bottom:1px solid #000000; padding: 5px;">
                        <a href="#" class="remove-underline">INVOICE</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table border="0" width="100%" cellspacing="0" cellpadding="0" class="company-details">
                            <tr>
                                <td width="124" align="justify" class="logo-cell" style="padding:8px;">
                                    <img border="0" src="' . $public_html_path . $companyLogo . '" width="70" alt="Company Logo">&nbsp;
                                </td>
                                <td valign="top" class="address-cell" style="padding:8px;">
                                    <address>
                                        <font face="Arial">
                                            <span style="font-style: normal; font-weight: 700">' . $mailCompanyRAName . '</span><br>
                                            <span style="font-style: normal; font-weight: 700; font-size:10px;">(SEBIRegistered Research Analyst- ' . $RASebiRegNo . ')</span><br>
                                            <span style="font-style: normal; font-size:11px;">' . $companyAddress . '</span><br>
                                            <span style="font-style: normal; font-size:11px;">GSTIN : ' . $companyGST . '</span>
                                        </font>
                                    </address>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table border="0" width="100%" cellspacing="0" cellpadding="0" class="invoice-info">
                            <tr>
                                <td width="50%" valign="top" align="justify" style="border-bottom: 1px solid #000000;">
                                    <font face="Arial" size="2">Invoice No : <b>' . $invoiceNumber . '</b></font>
                                </td>
                                <td width="50%" valign="top" align="justify" style="border-left:1px solid #000000; border-bottom: 1px solid #000000;">
                                    <font face="Arial" size="2">Place Of Supply: <b>' . $state . ' (' . $state_code . ')</b></font>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" align="justify" style="border-bottom: 1px solid #000000;">
                                    <font face="Arial" size="2">Invoice Date : <b>' . $invoiceDate . '</b></font>
                                </td>
                                <td valign="top" align="justify" style="border-left:1px solid #000000; border-bottom: 1px solid #000000;">&nbsp;</td>
                            </tr>
                            <tr>
                                <td valign="top" align="justify" style="border-bottom: 1px solid #000000;">
                                    <b><font face="Arial" size="2">Bill To</font></b>
                                </td>
                                <td valign="top" align="justify" style="border-left:1px solid #000000; border-bottom: 1px solid #000000;">
                                    <font face="Arial" size="2"><b>Ship To</b></font>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" align="justify" style="border-bottom: 1px solid #000000; height:90px;">
                                    <address><span style="font-style: normal"><font face="Arial" size="2">' . $subscriberName . '<br>' . $custFullAddress . '</font></span></address>
                                </td>
                                <td valign="top" align="justify" style="border-left:1px solid #000000; border-bottom: 1px solid #000000; height:90px;">
                                    <address><span style="font-style: normal"><font face="Arial" size="2">' . $subscriberName . '<br>' . $custFullAddress . '</font></span></address>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding: 5px; border-bottom:1px solid #000000;"><b><font face="Arial">Invoice Details</font></b></td>
                </tr>
                <tr>
                    <td>
                        <table border="0" width="100%" cellspacing="0" cellpadding="0" class="item-table">
                            <thead>
                                <tr>
                                    <th align="center" style="width:40%;"><b><font face="Arial" size="2">ITEM DESCRIPTION</font></b></th>
                                    <th align="center" style="width:20%;"><b><font face="Arial" size="2">Duation</font></b></th>
                                    <th align="center" style="width:15%;"><b><font face="Arial" size="2">QTY</font></b></th>
                                    <th align="center" style="width:25%;"><b><font face="Arial" size="2">Amount</font></b></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="description" valign="top">
                                        <font size="2" face="Arial">&nbsp; Subscription of <b>' . $webinarTitle . '</b></font>
                                    </td>
                                    <td class="center-align" valign="top">
                                        <font size="2" face="Arial">' . $webinarDuration . '</font>
                                    </td>
                                    <td class="center-align" valign="top">
                                        <font face="Arial" size="2">1</font>
                                    </td>
                                    <td valign="top">
                                        <font face="Arial" size="2">' . number_format($cartAmount, 2) . '</font>
                                    </td>
                                </tr>
                                <tr> <td style="height:50px;">&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table border="0" width="100%" cellspacing="0" cellpadding="0" class="totals-table">
                            <tr>
                                <td class="label" style="width:75%; border-top:1px solid #000; border-bottom:1px solid #000;">
                                    <b><font face="Arial" size="2">TOTAL</font></b>
                                </td>
                                <td style="width:25%; border-top:1px solid #000; border-bottom:1px solid #000;">
                                    <b><font face="Arial" size="2">' . number_format($totalAmount, 2) . '</font></b>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:5px; border-bottom:1px solid #000;">
                        <address>
                            <span style="font-style: normal"><font face="Arial" size="2">&nbsp;Amount Chargeable (In words)</font></span><br>
                            <font face="Arial" size="2"><span style="font-style: normal">&nbsp;<b>' . $amountInWords . ' Only</b></span></font>
                        </address>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table border="0" width="100%" cellspacing="0" cellpadding="0" class="no-border" style="margin-top:10px;">
                            <tr>
                                <td width="67%" align="left" valign="top" style="padding:5px; border-right:1px solid #000;">
                                    <address>
                                        <span style="font-style: normal"><font face="Arial" size="2">Notes</font></span><br>
                                        <span style="font-style: normal"><font face="Arial" size="1">Welcome aboard towards a journey of Informed Decisions.</font></span><br><br>
                                        <span style="font-style: normal"><font face="Arial" size="1">Terms &amp; Conditions</font></span><br>
                                        <span style="font-style: normal"><font face="Arial" size="1">&nbsp;By accessing the web service <a href="' . $mainWebsite . '">' . $mainWebsite . '</a>( ' . $companyName . ' being a brand name of ' . $mailCompanyRAName . ') or subscribing to any of our plan, users agree to abide by the terms outlined herein. Terms are subject to change; continued use signifies acceptance of any modifications. Registration: Users must provide accurate information during registration. Liability: Usage of the service is at users risk. No warranties regarding information accuracy or reliability. No liability for damages incurred from service use. No Refund Policy: Fees are non-refundable and subscription transfers are not allowed. “Investments in Securities market are subject to Market Risks, Read all the related documents carefully before Investing.” "Registration granted by SEBI &amp; Certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to Investors." Past Performance does not provide the guarantee of Future Returns. Please refer to disclaimer on website-<a href="' . $research_disclaimer_url . '">' . $research_disclaimer_url . '</a></font></span>
                                    </address>
                                </td>
                                <td align="right" valign="bottom" style="padding:5px;">
                                    <table border="0" width="149" height="100" class="no-border">
                                        <tr>
                                            <td style="border:1px solid #000000 !important; padding: 4px;" align="center" valign="bottom">
                                                <font face="Arial" size="2">' . $mailCompanyRAName . '</font><br><br>
                                                <img border="0" src="' . $public_html_path . $signatureImage . '" width="119" alt="Signature"><br><br>
                                                <font face="Arial" size="2">Authorized Signature</font>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                 <tr>
                    <td style="text-align:center; padding:10px; font-size:10px; color: #555;">
                        This is a computer-generated invoice and does not require a physical signature if sent digitally.
                    </td>
                </tr>
            </table>
        </div>
    </body>
    </html>';
}


$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($invoice_body);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$pdfOutput = $dompdf->output();

$fileName = 'WEBINAR_INV_' . $invoiceNumber . '.pdf';
$filePath = $fileSavePath . $fileName;

file_put_contents($filePath, $pdfOutput);

// Save invoice path in database
$inv_data = array(
    'invoice_path' => $fileName,
    'txn_id' => trim($txnId)
);
$inv_jsonData = json_encode($inv_data);

$baseUrl = $save_invoice_path . 'trading_api/saveInvoicePath_api.php';
$ch1 = curl_init();
curl_setopt($ch1, CURLOPT_URL, $baseUrl);
curl_setopt($ch1, CURLOPT_VERBOSE, 1);
curl_setopt($ch1, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch1, CURLOPT_SSL_VERIFYHOST, FALSE);
curl_setopt($ch1, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch1, CURLOPT_POST, TRUE);
curl_setopt($ch1, CURLOPT_POSTFIELDS, $inv_jsonData);
$httpResponse1 = curl_exec($ch1);
curl_close($ch1);

// Send confirmation email to customer
$mail_body = '<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; }
        .header { text-align: center; padding: 20px; }
        .content { padding: 20px; }
        .button { display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Webinar Registration Confirmation</h2>
        </div>
        
        <div class="content">
            <p>Dear ' . $subscriberName . ',</p>
            
            <p>Thank you for registering for our webinar!</p>
            
            <h3>Webinar Details:</h3>
            <p>Title: ' . $webinarTitle . '</p>
            <p>Date: ' . $webinarDate . '</p>
            <p>Time: ' . $webinarTime . '</p>
            <p>Duration: ' . $webinarDuration . ' minutes</p>
            
            <p>Please click the link below to join the webinar:</p>
            <a href="' . $webinarLink . '" class="button">Join Webinar</a>
            
            <p>We\'ve attached your invoice to this email for your records.</p>
            
            <p>If you have any questions, please don\'t hesitate to contact us.</p>
            
            <p>Best regards,<br>' . $companyName . '</p>
        </div>
    </div>
</body>
</html>';

$attachment_pdf = '';
if (!empty($filePath)) {
    $attachment_pdf = $filePath;
}

$post_field = "origin=pg_fast_payment&to=" . $emailID . "&subject=Webinar Registration Confirmation&msg=" . urlencode($mail_body) . "&attachment=" . $attachment_pdf;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $mailUrl);
curl_setopt($ch, CURLOPT_VERBOSE, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field);
$httpResponse = curl_exec($ch);
curl_close($ch);
