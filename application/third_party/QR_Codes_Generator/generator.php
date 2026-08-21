<?php

// header("Content-Type: image/png");
// require "vendor/autoload.php";
require APPPATH . "third_party/QR_Codes_Generator/vendor/autoload.php";

use Endroid\QrCode\QrCode;


function qrCodeImageGenerator($type=null, $location=null, $description=null, $value=null)
{

    if ($type == null || $location == null || $description == null) {
        die('Parameter tidak lengkap');
    }
    
    $data = [
        'type' => $type,
        'location' => $location,
        'description' => $description,
    ];
    
    $query = http_build_query($data);
    $url_query = urlencode($query);

    if ($value != null) {
        $url_query = $value;
    }
    
    $qrCode = new QrCode($url_query);
    
    // $imageText = $qrcode->writeString();
    // return $imageText;

    /** */
    ob_start();

    // Customize QR code settings
    $qrCode->setSize(300); // Set the size of the QR code image
    $qrCodeDataUri = $qrCode->writeDataUri();
    
    require 'template.php';

    die();
}

function qrCodeImageGeneratorText($type=null, $location=null, $description=null, $value=null)
{

    if ($type == null || $location == null || $description == null) {
        die('Parameter tidak lengkap');
    }
    
    $data = [
        'type' => $type,
        'location' => $location,
        'description' => $description,
    ];

    if ($value != null) {
        $data = $value;
    }

    $query = http_build_query($data);
    $url_query = urlencode($query);
    
    $qrcode = new QrCode($url_query);

    $base64Image = $qrcode->writeDataUri();
    return $base64Image;
}
