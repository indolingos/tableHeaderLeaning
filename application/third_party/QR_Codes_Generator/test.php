<?php


header("Content-Type: image/png");
// die('1234');
require APPPATH . "third_party/QR_Codes_Generator/vendor/autoload.php";

use Endroid\QrCode\QrCode;

$qrcode = new QrCode('123456');

echo $qrcode->writeString();
die();