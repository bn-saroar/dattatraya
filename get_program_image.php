<?php
include "common_link.php";
$_GET   = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRING);

if (isset($_GET['src']) && $_GET['src'] != "") {
  $src = decrypt(base64_decode($_GET['src']));
  $ext = explode('.', $src);
  $file_extension = end($ext);
  //$ext = explode('.', $_GET['src']);
  //$file_extension = end($ext);
  if ($file_extension == 'jpeg' || $file_extension == 'jpg' || $file_extension == 'png') {
    $mime_type = mime_content_type("../".$imageFolderName."/program_image/{$src}");
    header('Content-Type: ' . $mime_type);

    readfile("../".$imageFolderName."/program_image/{$src}");
  }
}
?>