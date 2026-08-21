<?php 

require APPPATH . "third_party/QR_Codes_Generator/vendor/autoload.php";
use Endroid\QrCode\QrCode;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    
    <!-- <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script> -->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dom-to-image/2.5.2/dom-to-image.min.js"></script>
    <style>
        .qrcode-container {
            display: inline-block;
            padding: 20px;
            border: 5px solid #ffffff; /* White border */
            background-color: #ffffff; /* White background */
        }
        .qrcode {
            display: block;
            border: none;
        }
        .qrcode-text {
            display: block;
            padding-top: 20px;            
            padding-bottom: 20px;            
        }
        .qrcode-text > h1 {
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .wrapper {
            display: block;
            padding: 5px;
            width: max-content;
            border: 1px solid #333;
            background-color: white;
        }
        hr {
            color: white;
            box-shadow: unset;
            border: 1px solid white;
        }
    </style>
    <title>QR Code with Border</title>
</head>
<body>

    <?php foreach ($datas as $data) { ?>

        <?php 
            
        $id = $data['id'];
        $type = ($data['f_checkin_security'] == 'true') ? 'checkin' : 'checkpoint';
        $location = $data['e_lokasi'];
        $description = $data['e_deskripsi'];
        $value = $data['value'];
        $options['download'] = 1;

        
        $qrCode = new QrCode($value);
    
        // Customize QR code settings
        $qrCode->setSize(300); // Set the size of the QR code image
        $qrCodeDataUri = $qrCode->writeDataUri();    
            
        ?>

        <div class="wrapper" data-key="<?= $id ?>" id="my-qr-code-<?= $id ?>" data-filename='<?= "$type-$location-$description" ?>' data-value="<?= $value ?>">
    
            <?php 
            $color = 'green';
            if ($type == 'checkpoint') {
                $color = 'red';
            }
            ?>
            
            <div style="padding: 2rem; background: <?= $color ?>; width: max-content; max-width: 420px; text-align: center">
                <div class="qrcode-container">
                    <img class="qrcode" src="<?php echo $qrCodeDataUri; ?>" alt="QR Code">
                </div>
                <div class="qrcode-text">
                    <h1><?= ucwords($type) ?></h1>
                    <hr>
                    <h1><?= strtoupper($location) ?></h1>
                    <h1><?= ucwords($description) ?></h1>
                </div>
            </div>
        </div>

    <?php } ?>

    
    <script type="text/javascript">
        $(document).ready(function() {

            $('.wrapper').each(function() {

                const _key = $(this).attr('data-key');

                let elemId = 'my-qr-code-'+_key;
                
                const wrapper = document.getElementById(elemId);
                let filename = wrapper.getAttribute('data-filename');
                filename = filename.toString().replaceAll(" ", "_");

                domtoimage
                        .toJpeg(wrapper, {
                                quality: 0.95
                        })
                        .then(function (dataUrl) {
                            let link = document.createElement('a')
                            link.setAttribute('target', '_blank');
                            link.download = filename + ".png";
                            link.href = dataUrl
                            link.click()
                        })
    
            });

        });

    </script>


</body>
</html>


