<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title; ?> - T-Store Admin</title>
    <?php if(!empty($site) && !empty($site->icon)): ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/upload/images/'.$site->icon); ?>">
    <?php else: ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('asset/images/icons/favicon.png'); ?>">
    <?php endif; ?>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <!-- Google Font: Inter -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS (modal konfirmasi hapus, tabel, utilitas view admin lama) -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>asset/vendor/bootstrap/css/bootstrap.min.css">
    <!-- Admin Modern CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/admin-modern.css?v=20261213f">
    <!-- HTML5 Shim and Respond.js IE8 support -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="hold-transition sidebar-mini">
<div class="admin-wrapper">
