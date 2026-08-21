<?php
$PASSWORD = '12345';          // 🔴 change this
$COOKIE_NAME = 'page_auth';
$VALID_SECONDS = 300;         // 5 minutes

// check cookie
if (isset($_COOKIE[$COOKIE_NAME]) && $_COOKIE[$COOKIE_NAME] === '1') {
    $authorized = true;
} else {
    $authorized = false;
}

// handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] === $PASSWORD) {
        setcookie($COOKIE_NAME, '1', time() + $VALID_SECONDS, '/');
        header('Location: ' . $_SERVER['PHP_SELF']. '/Administrator');
        exit;
    } else {
        $error = 'Wrong password';
    }
}

// block page if not authorized
if (!$authorized):
?>
<!DOCTYPE html>
<html>
<head>
    <title>Protected Page</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dialogue Group">
    <meta name="author" content="Management Information System">
    <!--<link rel="icon" href="optimum/images/logo.png" type="image/x-icon" />-->
    <title>Administrator Utility Page</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css" rel="stylesheet">
    <!-- animation CSS -->
    <link href="<?= base_url(); ?>assets/css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/global.css" rel="stylesheet">
    <!-- color CSS -->
    <link href="<?= base_url(); ?>assets/css/colors/megna.css" id="theme" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <h3>Enter Password</h3>

    <?php if (!empty($error)): ?>
        <p style="color:red"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="password" name="password" autofocus required>
        <br><br>
        <button type="submit">OK</button>
        <a href="/">Cancel</a>
    </form>
</body>
</html>
<?php
exit; // ⛔ STOP PAGE LOAD HERE
endif;
?>
