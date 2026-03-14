<?php
session_start();
include "common_link.php";

function showAlert($icon, $title, $text, $redirectUrl = "index")
{
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<body>';
    echo '<script>';
    echo 'Swal.fire({';
    echo '    icon: "' . $icon . '",';
    echo '    title: "' . $title . '",';
    echo '    text: "' . $text . '",';
    echo '    timer: 3000,';
    echo '    showConfirmButton: false';
    echo '}).then(() => {';
    echo '    window.location.href = "' . $redirectUrl . '";';
    echo '});';
    echo '</script>';
    echo '</body>';
    exit();
}

$link = '';
if (isset($_GET['link']) && $_GET['link'] != '') {

    $input_link = filter_var($_GET['link'], FILTER_SANITIZE_STRING);
    $safe_link = htmlspecialchars($input_link, ENT_QUOTES, 'UTF-8');

    if (isset($_SESSION['link'])) {
        unset($_SESSION['link']);
    }

    $_SESSION['toPayment'] = 1;
    $pgConfig = getPaymentGateway($con);
    $pgPath = $pgConfig['pgPath'];
    $paymentPath = $pubHtml . $pgPath . "/payment-process";
?>
            <form id="hiddenForm" method="POST" action="<?php echo $paymentPath; ?>">
                <input type="hidden" name="link" value="<?php echo $safe_link; ?>">
            </form>
            <script>
                document.getElementById('hiddenForm').submit();
            </script>
<?php
       
} else {
    showAlert("warning", "Warning", "No link provided. Redirecting to the Home...");
}
?>