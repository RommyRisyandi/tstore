<?php 
// Loading konfigurasi website
$site = $this->konfigurasi_model->listing();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?php echo $title; ?> - T-Store</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Icon dari konfigurasi website -->
    <?php if(!empty($site) && !empty($site->icon)): ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/upload/images/'.$site->icon); ?>"/>
    <?php else: ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('asset/images/icons/favicon.png'); ?>"/>
    <?php endif; ?>
    <!-- SEO Google -->
    <meta name="keywords" content="<?php echo $site->keywords; ?>">
    <meta name="description" content="<?php echo $title; ?>, <?php echo $site->deskripsi; ?>">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/fonts/themify/themify-icons.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/fonts/elegant-font/html-css/style.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/slick/slick.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/vendor/lightbox2/css/lightbox.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/css/util.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/css/main.css">
    <!--===============================================================================================-->
    <!-- Font Awesome 6 (untuk ikon baru) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font: Inter -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Frontend Modern CSS (override modern setelah main.css) -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>asset/css/frontend-modern.css?v=20261213f">
    <!--===============================================================================================-->
    <style type="text/css" media="screen">
        ul.pagination {
            padding: 0 10px;
            background-color: red;
            border-radius: 10px;
            text-align: center !important;
        }
        .pagination a, .pagination b{
            padding: 10px 20px;
            text-decoration: none;
            float: left;
        }
        .pagination a {
            background-color: red;
            color: white;
        }
        .pagination b {
            background-color: black;
            color: white;
        }
        .pagination a:hover {
            background-color: black;
        }
    </style>

    <!-- jQuery -->
    <script src="<?php echo base_url(); ?>asset/vendor/jquery/jquery-3.2.1.min.js"></script>
    <!-- SweetAlert -->
    <script src="<?php echo base_url(); ?>asset/vendor/sweetalert/sweetalert.min.js"></script>
    <script type="text/javascript">
        var base_url = "<?php echo base_url(); ?>";
    </script>
</head>
<body class="animsition">
