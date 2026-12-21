<!DOCTYPE html>
<html dir="<?php echo ($front_setting->is_active_rtl) ? "rtl" : "ltr"; ?>" lang="<?php echo ($front_setting->is_active_rtl) ? "ar" : "en"; ?>">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <?php
        $meta_title=!empty($page['meta_title'])?$page['meta_title']:(!empty($page['title'])?$page['title']:'Medimine Healthcare Ltd');
        if(stripos($meta_title,'Medimine')===false) $meta_title.=' | Medimine Healthcare Ltd';
        $meta_description=!empty($page['meta_description'])?$page['meta_description']:'Explore Medimine doctors, health packages, appointments and patient services in Arshinagar, Bangladesh.';
        $public_uri=trim($this->uri->uri_string(),'/');
        $canonical=in_array($public_uri,array('','frontend','frontend/index'),true)?base_url():site_url($public_uri);
        $private_entry=preg_match('#^(account/|patient-|patient_portal|page/(patient-portal|online-report)|form/appointment|doctors/(appointment|request)|site/)#',$public_uri);
        ?>
        <title><?=html_escape($meta_title)?></title>
        <meta name="description" content="<?=html_escape($meta_description)?>">
        <link rel="canonical" href="<?=html_escape($canonical)?>">
        <meta property="og:type" content="website"><meta property="og:site_name" content="Medimine Healthcare Ltd">
        <meta property="og:title" content="<?=html_escape($meta_title)?>"><meta property="og:description" content="<?=html_escape($meta_description)?>"><meta property="og:url" content="<?=html_escape($canonical)?>">
        <meta property="og:image" content="<?=base_url('uploads/hospital_content/medimine-20261015/family-1200.webp')?>">
        <meta name="twitter:card" content="summary_large_image">
        <script type="application/ld+json"><?=json_encode(array('@context'=>'https://schema.org','@type'=>'Organization','name'=>'Medimine Healthcare Ltd','url'=>base_url(),'telephone'=>'+8801984600800','address'=>array('@type'=>'PostalAddress','addressLocality'=>'Arshinagar','addressCountry'=>'BD')),JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?></script>
        <?php if($private_entry): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
        <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="<?php echo base_url($front_setting->fav_icon); ?>" type="image/x-icon">
        <link href="<?php echo $base_assets_url; ?>css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo $base_assets_url; ?>css/style.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo $base_assets_url; ?>front/bootstrap-datetimepicker.min.css" />
        <script src="<?php echo $base_assets_url; ?>front/moment.min.js"></script>
        <script src="<?php echo $base_assets_url; ?>front/jquery.min.js"></script>
        <script src="<?php echo $base_assets_url; ?>front/bootstrap-datetimepicker.min.js"></script>

        <?php
        $this->load->view('layout/theme');

        if ($front_setting->is_active_rtl) {
            ?>
            <link href="<?php echo $base_assets_url; ?>rtl/bootstrap-rtl.min.css" rel="stylesheet">
            <link href="<?php echo $base_assets_url; ?>rtl/style-rtl.css" rel="stylesheet">
            <?php
        }
        ?>
        <?php echo $front_setting->google_analytics; ?>
        <?php if (trim($this->uri->uri_string(), '/') === 'page/about-us'): ?>
        <link rel="stylesheet" href="/landing/assets/styles.css?v=20261221deep">
        <link rel="stylesheet" href="/landing/assets/about-theme.css?v=20261022">
        <script src="/landing/assets/app.js?v=20261021-project-locations" defer></script>
        <?php endif; ?>
    <link rel="stylesheet" href="/page-studio/assets/landing-refresh/buttons-3d.css?v=2"><script src="/page-studio/assets/landing-refresh/buttons-3d.js?v=1" defer></script>
</head>
    <body>
        <?php if (trim($this->uri->uri_string(), '/') === 'page/about-us') {
            echo $header;
        } else {
            echo $header;
        } ?>
        <div id="main-content-start" tabindex="-1"></div>
        <?php if (trim($this->uri->uri_string(), '/') === 'page/about-us'): ?>
        <div id="medimine-about-theme"><?php echo $content; ?></div>
        <?php else: ?>
        <?php echo $content; ?>
        <?php endif; ?>
        <?php echo $footer; ?>
        <script src="<?php echo $base_assets_url; ?>js/bootstrap.min.js"></script>
        <script src="<?php echo $base_assets_url; ?>js/ss-lightbox.js"></script>
        <script src="<?php echo $base_assets_url; ?>js/custom.js"></script>
    </body>
</html>