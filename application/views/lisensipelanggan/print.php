<!DOCTYPE html>
<html>
<head>
    <title>Surat Peringatan</title>

    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/icons/phosphor/styles.min.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url(); ?>assets/icons/fontawesome/styles.min.css" rel="stylesheet" type="text/css">

    <style>
        .container {
            width: 60%;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background-color: #fff;
            padding: 5px 20px 0px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .logo {
            text-align: center;
        }

        .logo img {
            width: 350px;
        }

        .header-title {
            text-align: center;
            font-size: 35px;
            margin-top: 25px;
        }

        .document-info {
            font-weight: bold;
            margin-top: 10px;
            margin-left: 30px;
        }

        .document-info p {
            margin-bottom: 2px;
        }

        .footer-info {
            margin-top: 5px;
            margin-left: 30px;
        }

        .details {
            margin-top: 5px;
            margin-left: 30px;
        }

        /* Use a table layout for aligning the colons */
        .details ul {
            display: table;
            width: 100%;
            list-style-type: none;
            padding: 0;
        }

        .details ul li {
            display: table-row;
            margin-bottom: 10px;
        }

        .details ul li strong {
            display: table-cell;
            padding-left: 30px;
            white-space: nowrap;
        }

        .details ul li .isi {
            display: table-cell;
            padding-bottom: 3px;
            padding-left: 10px;
        }

        .kontak {
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            font-size: 12px;
            margin: 0;
            padding-left: 15px;
            padding-top: 20px;
            padding-bottom: 2px;
        }

        .kontak p {
            margin: 0 7px; /* Adjust margin to space out icons */
        }

        .kontak i {
            margin-right: 5px; /* Space between icon and text */
        }


        hr {
            margin-top: 0;
            margin-bottom: 0;
            border: 0; 
            border-top: 1px solid #000;
        }


        /* Ensure consistent printing */
        @media print {
            .container {
                width: 100%;
                padding: 0;
            }

            .card {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Header Section -->
            <div class="header">
                <div class="logo">
                    <img src="<?= base_url(); ?><?= $kop_stempel->e_path_kop_surat ?>" alt="Company Logo" style="width:80%" height="140px">
                </div>
            </div>
            
            <hr style="display:block; width:100%; border-top:1px solid #dee2e6; margin-top:5px 0; margin-bottom:5px 0;">

            <!-- Document Information -->
            <div class="document-info">
                <p>No &nbsp;&nbsp;&nbsp; : <?= $sp->no_sp ?></p>
                <p>Hal &nbsp;&nbsp;&nbsp;: Surat Peringatan Pelanggan HET</p>
            </div>

            <div class="details">
                <p>Diberikan kepada,</p>
                <ul>
                    <li><strong>Nama Toko</strong> <span class="isi">: &nbsp; <?= $sp->e_customer_sps_name ?></span></li>
                    <li><strong>Jenis SP</strong> <span class="isi">: &nbsp; <?= $sp->jenis_sp ?></span></li>
                    <li><strong>Catatan SP</strong> <span class="isi">: &nbsp; <?= $sp->catatan_sp ?></span></li>
                    <li><strong>Status Order</strong> <span class="isi">: &nbsp; <?= $sp->status_order ?></span></li>
                    <li><strong>Platform</strong> <span class="isi">: &nbsp; <?= $sp->platform ?></span></li>
                    <li><strong>Link Toko</strong> <span class="isi">: &nbsp; <?= $sp->link_toko ?></span></li>
                    <li><strong>Link Etalase</strong> <span class="isi">: &nbsp; <?= $sp->link_etalase ?></span></li>
                    <li><strong>Pelanggaran HET</strong> <span class="isi">: &nbsp; <?= $sp->e_customer_sps_sp_remark ?></span></li>
                    <li><strong>Tanggal Pelanggaran</strong> <span class="isi">: &nbsp; <?php echo date('j F Y', strtotime($sp->tanggal_sp)); ?></span></li>
                    <li><strong>Screenshoot Bukti : </strong>
                        <?php if (!empty($file)) { ?>
                            <a href="#" class="isi">
                                <img class="card-img-top img-fluid" 
                                src="<?= $file ?>" 
                                alt="" 
                                style="width: 90%; height:auto; border: 1px solid #000; border-radius: 5px; padding:15px;">
                            </a>
                        <?php } else { ?>
                            <span class="isi">: &nbsp; Tidak Ada Bukti</span>
                        <?php } ?>
                    </li>
                </ul>
            </div>

            <div class="footer-info">
                <p>Surat peringatan ini merupakan pembinaan dan pengarahan kepada pelanggar agar mau memperbaiki harga jual serta menaati peraturan sesuai Harga Eceran Terendah (HET) yang berlaku.</p>
            </div>

            <div class="footer-info">
                <p>Cimahi, <?php echo date('j F Y'); ?> <br>
                Hormat Kami <br>
                <img src="<?= base_url(); ?><?= $kop_stempel->e_path_stempel ?>" alt="Company Logo" style="max-width: 180px; max-height: 100px; margin-top: 0px;">
            </div>

            <div class="text-center">
                <button class="print-button no-print" onclick="window.print();"><span class="print-icon"></span>
            </div>
        </div>
    </div>
</body>
</html>
