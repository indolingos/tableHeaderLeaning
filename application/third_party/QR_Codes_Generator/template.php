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
    <div class="wrapper" id="my-qr-code" data-filename='<?= "$type-$location-$description" ?>' data-value="<?= $value ?>">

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
    
    <script type="text/javascript">
        $(document).ready(function() {

            const wrapper = document.getElementById('my-qr-code');
            let filename = wrapper.getAttribute('data-value');
            filename = filename.toString().replaceAll(" ", "_");

            domtoimage
                    .toJpeg(wrapper, {
                            quality: 0.95
                    })
                    .then(function (dataUrl) {
                        let link = document.createElement('a')
                        link.download = filename + ".png";
                        link.href = dataUrl
                        link.click()
                    })
        })

        // $(document).ready(function() {

        //     function downloadQR(val, id, divdownload, namafile) {

        //         // var qrcode = new QRCode(id,  val);

        //         // Make the hidden div visible temporarily
        //         var hiddenDiv = document.getElementById(divdownload);
        //         // hiddenDiv.style.display = "block";

        //         html2canvas(hiddenDiv).then(function(canvas) {
        //             // Convert canvas to base64 image
        //             var imgData = canvas.toDataURL("image/png");
                    
        //             // Create a download link
        //             var link = document.createElement('a');
        //             link.download = namafile+'.png';
        //             link.href = imgData;
        //             link.click();
                    
        //             // Hide the div again
        //             hiddenDiv.style.display = "none";
        //         });
        //     }

        //     const wrapper = document.getElementById('my-qr-code');
        //     let filename = wrapper.getAttribute('data-filename');
        //     let value = wrapper.getAttribute('data-value');

        //     downloadQR(value, wrapper, wrapper, filename);

        // })


    </script>


</body>
</html>


