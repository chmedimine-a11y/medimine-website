<?php
$portal_login_token = $this->session->userdata('patient_portal_login_token');
if (!$portal_login_token) {
    $portal_login_token = bin2hex(random_bytes(32));
    $this->session->set_userdata('patient_portal_login_token', $portal_login_token);
}
$this->output->set_header('Cache-Control: no-store, private');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Patient Portal | Medimine</title>
<meta name="robots" content="noindex">
<style>@media (max-width:700px){.patient-login-card{box-sizing:border-box!important;width:auto!important;max-width:none!important;margin:16px 12px!important}.patient-login-card *{box-sizing:border-box}.patient-login-card input{max-width:100%}}</style>
</head>
<?php $this->load->view('themes/sky_blue/header', array(
    'pageTitle' => 'Patient Portal',
    'active_notices' => isset($active_notices) ? $active_notices : array()
)); ?>
<style>
    body{display:block;min-width:0;padding:0;overflow-x:hidden;background:#edf4f5}body .top-bar,body .main-header,body .site-footer{display:none}
    body .top-bar{width:100%;max-width:none;margin:0;padding-left:5%;padding-right:5%;background:#fff!important;color:#075477;border-bottom:1px solid #e6edf0}
    body .top-left{flex:0 0 auto}body .top-right{flex:0 0 auto;margin-left:auto;min-width:0;color:#075477}
    body .appointment-phone{color:#075477}body .appointment-email-link,body .appointment-phone-link{border-color:#cbdde3;color:#075477;background:#fff}
    body .appointment-email-link span,body .appointment-phone-link span{color:#075477!important}body .appointment-email-link i,body .appointment-phone-link i{color:#0b9ac4!important}
    body .top-bar .btn-book{background:#0b9ac4;color:#fff}body .main-header{width:100%;max-width:none;min-width:0;background:#fff!important;border-bottom:1px solid #edf2f4}
    body .logo-area{flex:0 0 auto}body .nav-link{color:#075477}body .nav-link:hover,body .nav-item:hover .nav-link{color:#0b9ac4}body .logo-area img{height:50px}
    body .site-footer{width:100%;max-width:none;margin-top:0}body .footer-grid{width:min(1200px,100%);max-width:1200px;margin:0 auto}
    .patient-login-page{min-height:100vh;display:grid;place-items:center;padding:30px 20px;background:linear-gradient(90deg,#ffffffc7 0%,#ffffff70 42%,#ffffff25 100%),url('https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=2200&q=85') center/cover no-repeat}.patient-login-layout{width:min(380px,100%);display:block}.patient-login-intro{display:none}.patient-login-card{padding:30px;background:#fff;border-top:4px solid #0b9ac4;border-radius:2px;box-shadow:0 16px 42px #07547738}.patient-login-card h2{margin:0 0 9px;color:#075477;font-size:25px}.patient-login-card>p{margin:0 0 25px;color:#667085;line-height:1.6}.patient-login-error{padding:12px 14px;margin-bottom:18px;border-left:3px solid #c84c4c;background:#fff2f2;color:#9b3838;font-size:12px;line-height:1.5}.patient-login-card label{display:block;margin:17px 0 8px;color:#075477;font-size:12px;font-weight:700}.patient-login-card input{width:100%;padding:13px 14px;border:1px solid #dce5e9;border-radius:2px;color:#333;font:inherit}.patient-login-card input:focus{outline:2px solid #9cdeec;border-color:#0b9ac4}.patient-login-card button{width:100%;margin-top:24px;padding:14px;border:0;border-radius:2px;background:#0b9ac4;color:#fff;font:700 14px Inter,sans-serif;cursor:pointer}.patient-login-card button:hover{background:#075477}.patient-login-hint{display:block;margin-top:17px;color:#667085;font-size:11px;line-height:1.6}
    .patient-login-card{position:relative;isolation:isolate;width:min(60vw,460px);margin:0 auto;padding:30px 34px 28px;border:0;border-radius:10px;background:#fff;box-shadow:0 14px 36px #07547730}.patient-login-card>*{position:relative;z-index:1}.neon-border{position:absolute!important;inset:-3px;width:calc(100% + 6px);height:calc(100% + 6px);z-index:2!important;overflow:visible;pointer-events:none}.neon-border rect{fill:none;stroke:url(#login-neon-gradient);stroke-width:3;stroke-linecap:round;stroke-dasharray:100;stroke-dashoffset:100;animation:login-border-draw 3.5s ease-in-out infinite}.patient-login-logo{display:block;width:auto;max-width:210px;height:auto;max-height:48px;margin:0 0 16px 150px}.patient-login-card h2{margin:0;color:#075477;font-size:30px;text-align:center}.patient-login-card>p{margin:6px 0 22px;color:#667085;font-size:14px;text-align:center}.patient-login-card label{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap}.login-input{position:relative;margin:12px 0}.login-input i{position:absolute;top:50%;left:14px;z-index:1;color:#8aa1aa;font-size:15px;transform:translateY(-50%)}.patient-login-card input{width:100%;height:48px;margin:0;padding:12px 14px 12px 42px;font-size:13px}.patient-login-card button{margin-top:14px;padding:13px;font-size:14px}.patient-login-hint{margin-top:16px;text-align:center;font-size:11px}.patient-login-card .patient-login-error{font-size:12px;margin-bottom:12px;padding:9px 11px}
    @keyframes login-border-draw{0%{stroke-dashoffset:100}70%,100%{stroke-dashoffset:0}}
    @media(max-width:760px){.patient-login-page{min-height:100vh;padding:20px 14px;background-position:center}.patient-login-layout{width:100%}.patient-login-card{width:100%;max-width:420px;padding:26px 20px 22px}.patient-login-logo{max-width:180px;max-height:42px;margin:0 auto 14px}.patient-login-card h2{font-size:26px}.patient-login-card input{height:46px;font-size:12px}.patient-login-card button{padding:12px}}

.patient-registration-help { margin-top:22px; padding-top:20px; border-top:1px solid #d9e3e7; text-align:center; }
.patient-registration-help strong { color:#075477; font-size:15px; }
.patient-registration-help p { color:#526674; font-size:13px; line-height:1.6; margin:8px 0 12px; }
.patient-registration-help a { display:inline-flex; gap:8px; align-items:center; justify-content:center; padding:10px 16px; min-height:44px; border:1px solid #075477; border-radius:8px; color:#075477; font-size:14px; font-weight:600; text-decoration:none; }
.patient-registration-help a:hover { background:#eaf7fb; }
.patient-registration-help a:focus-visible { outline:3px solid #0b9ac4; outline-offset:3px; }
.patient-login-card small{line-height:1.45}.patient-login-main{height:auto;overflow:visible}.patient-login-card{margin-top:20px;margin-bottom:20px}</style>
<main class="patient-login-page">
    <div class="patient-login-layout">
        <section class="patient-login-intro"><div class="patient-login-line"></div><h1>Your care,<br><strong>in one place.</strong></h1><p>Securely access your Medimine profile, prescriptions, medical reports, invoices, visits, and appointments.</p><div class="patient-login-benefits"><span class="patient-login-benefit"><i class="fa-solid fa-shield-heart"></i> Private and secure</span><span class="patient-login-benefit"><i class="fa-solid fa-clock"></i> Available anytime</span></div></section>
        <section class="patient-login-card"><svg class="neon-border" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="login-neon-gradient" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00ffd5"></stop><stop offset="50%" stop-color="#14bfff"></stop><stop offset="100%" stop-color="#7dff72"></stop></linearGradient></defs><rect x="1.5" y="1.5" width="97" height="97" rx="5" pathLength="100"></rect></svg><img class="patient-login-logo" src="<?= base_url('uploads/hospital_content/logo/1758361065-208096868168ce75e903991!Medimine-logo-369-76.png') ?>" alt="Medimine Healthcare Ltd"><h2>Patient Portal</h2><?php if ($this->session->flashdata('error')): ?><div class="patient-login-error"><?= html_escape($this->session->flashdata('error')) ?></div><?php endif; ?><form method="post" action="<?= base_url('patient-portal/login') ?>"><input type="hidden" name="portal_login_token" value="<?= html_escape($portal_login_token) ?>"><?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>"><?php endif; ?><label for="medimine_id">Medimine ID</label><div class="login-input"><i class="fa-solid fa-id-card" aria-hidden="true"></i><input id="medimine_id" name="medimine_id" required autocomplete="username" placeholder="Enter your UHID / Registration No."></div><label for="phone">Registered phone number</label><div class="login-input"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i><input id="phone" name="phone" required inputmode="tel" autocomplete="tel" placeholder="Enter your registered mobile number"></div><label for="portal_password">Password <small>(for online registrations)</small></label><div class="login-input"><i class="fa-solid fa-lock" aria-hidden="true"></i><input id="portal_password" name="password" type="password" maxlength="128" autocomplete="current-password" placeholder="Enter your online account password"></div><button type="submit">Sign In</button></form><div style="text-align:right;margin:8px 0 14px"><a style="font-size:12px;text-decoration:underline" href="<?=site_url('patient-forgot-password')?>">Forgot password?</a></div><small class="patient-login-hint">Online registrations require your password. Clinic-registered patients can leave the password blank.</small><div class="patient-registration-help"><strong>New to Medimine?</strong><p>Create your patient account online and receive your Medimine ID.</p><a href="<?= site_url('patient-register') ?>"><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Request registration</a></div></section>
    </div>
</main>
<?php $this->load->view('themes/sky_blue/footer'); ?>
</body>
</html>
