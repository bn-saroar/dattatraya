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
$fileSavePath = "/home/tradese/clientdemo-image/txn_inv_pdf/"; //clientdemo-image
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

$kycLink = isset($item['kyc_link']) && $item['kyc_link'] != '' ? $pubHtml . 'kra-kyc?scopeId=' . $item['kyc_link'] : null;
$contentLink = isset($item['content_link']) && $item['content_link'] != '' ? $pubHtml . 'premium-wcontent?scope=' . $item['content_link'] : null;

$gstType = (strtoupper($state) == $RA_state) ? 'SGST' : 'IGST';
$gstAmt = $gstAmount = isset($item['gstAmount']) ? $item['gstAmount'] : 0;
$cgstAmt = $gstAmount / 2;
$sgstAmt = $gstAmount / 2;

$panNo = isset($item['custPan']) ? $item['custPan'] : null;
$gstNo = isset($item['custGst']) ? $item['custGst'] : null;

$contentTitle = isset($item['content_title']) ? $item['content_title'] : null;
$contentId = isset($item['content_id']) ? $item['content_id'] : null;
$totalSections = isset($item['total_sections']) ? $item['total_sections'] : 0;
$totalPdfs = isset($item['total_pdfs']) ? $item['total_pdfs'] : 0;
$totalVideos = isset($item['total_videos']) ? $item['total_videos'] : 0;
$totalText = isset($item['total_text']) ? $item['total_text'] : 0;
$totalImages = isset($item['total_image']) ? $item['total_image'] : 0;

$invoiceNumber = $item['Invoice_No'];
$invoiceDate = date('d-m-Y');

$custFullAddress = $address . "<br>&nbsp;Pin Code- " . $pinCode . "<br>&nbsp;State-" . $state . "<br>&nbsp;Phone Number-" . $contactNo . "<br>&nbsp;Email-" . $emailId;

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
                            <font size="2" face="Arial">&nbsp; Subscription of <b>' . $contentTitle . '('. $contentId .')' . '</b></font></span><br>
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
                                        <font size="2" face="Arial">&nbsp; Subscription of <b>' . $contentTitle . '(' . $contentId . ')</b></font></span><br>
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
                                        <font size="2" face="Arial">&nbsp; Subscription of <b>' . $contentTitle . '(' . $contentId . ')</b></font>
                                    </td>
                                    <td class="center-align" valign="top">
                                        <font size="2" face="Arial"></font>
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

$fileName = 'INV_' . $txnId .'_'. microtime(true) . '.pdf';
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

$mail_body = '<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            margin: 0; 
            padding: 0;
            background-color: #f4f4f4;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background-color: #ffffff;
        }
        .header { 
            text-align: center; 
            padding: 20px 15px; 
            background-color: #f8f9fa; 
        }
        .header h2 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .content { 
            padding: 20px 15px; 
        }
        .content-details { 
            background-color: #f1f1f1; 
            padding: 15px; 
            margin: 15px 0; 
            border-radius: 5px; 
        }
        .stats { 
            display: flex; 
            flex-wrap: wrap;
            justify-content: space-between; 
            margin: 15px 0; 
        }
        .stat-item { 
            text-align: center; 
            min-width: 22%;
            margin-bottom: 10px;
            padding: 10px 5px;
            background-color: #fff;
            border-radius: 3px;
            border: 1px solid #ddd;
        }
        .stat-item strong {
            display: block;
            font-size: 18px;
            color: #28a745;
            margin-bottom: 5px;
        }
        .stat-item span {
            font-size: 12px;
            color: #666;
        }
        .button { 
            display: inline-block; 
            padding: 12px 20px; 
            background-color: #28a745; 
            color: white !important; 
            text-decoration: none; 
            border-radius: 5px; 
            margin: 10px 5px;
            font-weight: bold;
            text-align: center;
            min-width: 200px;
        }
        .button:hover {
            background-color: #218838;
        }
        .kyc-button { 
            background-color: #ffc107; 
            color: #000 !important; 
        }
        .kyc-button:hover {
            background-color: #e0a800;
        }
        .transaction-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .transaction-details p {
            margin: 8px 0;
        }
        
        /* Mobile-specific styles */
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                margin: 0;
            }
            .header h2 {
                font-size: 20px;
            }
            .content {
                padding: 15px 10px;
            }
            .stats {
                flex-direction: column;
            }
            .stat-item {
                min-width: 100%;
                margin-bottom: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: left;
                padding: 12px 15px;
            }
            .stat-item strong {
                font-size: 16px;
                margin-bottom: 0;
            }
            .button {
                width: 90%;
                margin: 10px auto;
                display: block;
                text-align: center;
                box-sizing: border-box;
            }
            .content-details {
                margin: 10px 0;
                padding: 12px;
            }
            .transaction-details {
                padding: 12px;
            }
            h3 {
                font-size: 18px;
            }
            h4 {
                font-size: 16px;
            }
        }
        
        /* Small mobile devices */
        @media only screen and (max-width: 480px) {
            .header {
                padding: 15px 10px;
            }
            .header h2 {
                font-size: 18px;
            }
            .content {
                padding: 12px 8px;
            }
            .stat-item {
                padding: 10px 12px;
            }
            .button {
                padding: 15px 20px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Premium Content Purchase Confirmation</h2>
        </div>
        
        <div class="content">
            <p>Dear ' . $subscriberName . ',</p>
            
            <p>Thank you for purchasing our content! Your payment has been successfully processed.</p>
            
            <h3>Content Details:</h3>
            <div class="content-details">
                <p><strong>Content Title:</strong> ' . $contentTitle . '</p>
                <p><strong>Content ID:</strong> ' . $contentId . '</p>
            </div>
            
            <h3>Transaction Details:</h3>
            <div class="transaction-details">
                <p><strong>Transaction ID:</strong> ' . $txnId . '</p>
                <p><strong>Invoice Number:</strong> ' . $invoiceNumber . '</p>
                <p><strong>Amount Paid:</strong> Rs-' . number_format($totalAmount, 2) . '</p>
            </div>

            ' . ($contentLink ? '<p>You can now access your content using the link below:</p>
            <a href="' . $contentLink . '" class="button">Access Premium Content</a>' : '') . '

            ' . ($kycLink ? '<p><strong>Important:</strong> Please complete your KYC verification to ensure uninterrupted access to our services.</p>
            <a href="' . $kycLink . '" class="button kyc-button">Complete KYC Verification</a>' : '') . '
            
            <p>We\'ve attached your invoice to this email for your records.</p>
            
            <p><strong>Note:</strong> Please save this email as it contains important information about your purchase. If you face any issues accessing your content, please contact our support team with your Transaction ID.</p>
                                    
            <p>If you have any questions or need assistance, please don\'t hesitate to contact us.</p>
            
            <p>Best regards,<br>' . $companyName . '</p>
        </div>
        
    </div>
</body>
</html>';

$attachment_pdf = '';
if (!empty($filePath)) {
    $attachment_pdf = $filePath;
}

$post_field = "origin=pg_fast_payment&to=" . $emailID . "&subject=Premium Content Purchase Confirmation&msg=" . urlencode($mail_body) . "&attachment=" . $attachment_pdf;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $mailUrl);
curl_setopt($ch, CURLOPT_VERBOSE, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field);
//$httpResponse = curl_exec($ch);
//curl_close($ch);


$httpResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);


function logEmailActivity($directoryPath, $logData)
{
    try {
        $logDate = date("d-m-Y");
        $logFile = $directoryPath . "email_log_" . $logDate . ".txt";
        
        // Create log entry
        $logEntry = "\n" . str_repeat("=", 80) . "\n";
        $logEntry .= "EMAIL LOG ENTRY - " . $logData['timestamp'] . "\n";
        $logEntry .= str_repeat("-", 80) . "\n";
        
        foreach ($logData as $key => $value) {
            $logEntry .= strtoupper(str_replace('_', ' ', $key)) . ": " . $value . "\n";
        }
        
        $logEntry .= str_repeat("=", 80) . "\n";
        
        // Append to log file
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
        
        return true;
    } catch (Exception $e) {
        // Fallback logging if main log fails
        error_log("Email logging failed: " . $e->getMessage());
        return false;
    }
}


function debugEmailIssue($directoryPath, $emailData)
{
    $debugFile = $directoryPath . "email_debug_" . date("d-m-Y") . ".txt";
    
    $debug = "\n" . date('Y-m-d H:i:s') . " - EMAIL DEBUG SESSION\n";
    $debug .= "==========================================\n";
    
    // Check common issues
    $debug .= "1. EMAIL VALIDATION:\n";
    $debug .= "   Email: " . $emailData['email_to'] . "\n";
    $debug .= "   Valid format: " . (filter_var($emailData['email_to'], FILTER_VALIDATE_EMAIL) ? 'YES' : 'NO') . "\n";
    $debug .= "\n";
    
    $debug .= "2. ATTACHMENT CHECK:\n";
    $debug .= "   Attachment path: " . ($emailData['attachment_path'] ?: 'None') . "\n";
    if ($emailData['attachment_path']) {
        $debug .= "   File exists: " . (file_exists($emailData['attachment_path']) ? 'YES' : 'NO') . "\n";
        $debug .= "   File size: " . (file_exists($emailData['attachment_path']) ? filesize($emailData['attachment_path']) . ' bytes' : 'N/A') . "\n";
    }
    $debug .= "\n";
    
    $debug .= "3. CURL RESPONSE:\n";
    $debug .= "   HTTP Code: " . $emailData['http_code'] . "\n";
    $debug .= "   CURL Error: " . ($emailData['curl_error'] ?: 'None') . "\n";
    $debug .= "   Response preview: " . substr($emailData['http_response'], 0, 200) . "...\n";
    $debug .= "\n";
    
    $debug .= "4. POST DATA SIZE:\n";
    $debug .= "   Total length: " . strlen($emailData['post_fields']) . " bytes\n";
    $debug .= "\n";
    
    file_put_contents($debugFile, $debug, FILE_APPEND | LOCK_EX);
}

// Log email attempt and complete response

/*

logEmailActivity($logFolder, [
    'timestamp' => date('Y-m-d H:i:s'),
    'email_to' => $emailID,
    'subscriber_name' => $subscriberName,
    'txn_id' => $txnId,
    'invoice_number' => $invoiceNumber,
    'mail_url' => $mailUrl,
    //'post_fields' => $post_field,
    'http_response' => $httpResponse,
    'http_code' => $httpCode,
    'curl_error' => $curlError,
    'attachment_path' => $attachment_pdf,
    'email_status' => ($httpCode == 200 && empty($curlError)) ? 'SUCCESS' : 'FAILED'
]);

debugEmailIssue($logFolder, [
    'email_to' => $emailID,
    'attachment_path' => $attachment_pdf,
    'http_code' => $httpCode,
    'curl_error' => $curlError,
    'http_response' => $httpResponse,
    'post_fields' => $post_field
]);

*/
