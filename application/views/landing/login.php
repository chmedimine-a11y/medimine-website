<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$logoresult=$this->customlib->getLogoImage();
$login_logo=!empty($logoresult['image'])?'uploads/hospital_content/logo/'.$logoresult['image']:'uploads/hospital_content/logo/s_logo.png';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><title>Medimine Healthcare Ltd</title><meta name="theme-color" content="#075477">
<link rel="icon" href="/landing/assets/favicon.svg" type="image/svg+xml"><link rel="stylesheet" href="/landing/assets/styles.css?v=20261221deep"><link rel="stylesheet" href="/landing/assets/navigation.css?v=20261024T074546Z"><script src="/landing/assets/app.js?v=20261024T074546Z" defer></script><style>
*{box-sizing:border-box}body{margin:0;color:#173e51;background:#edf6fa;font:16px/1.6 system-ui,-apple-system,"Segoe UI",sans-serif}a{color:#075477}a:hover{text-decoration:none}a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid #003c97;outline-offset:4px}.login-header{max-width:1140px;margin:auto;padding:24px;display:flex;justify-content:space-between;gap:20px;align-items:center}.login-brand img{max-width:175px;max-height:68px;display:block;object-fit:contain}.login-header>a:last-child{font-size:14px;font-weight:700;min-height:44px;display:flex;align-items:center}.login-main{max-width:1100px;margin:35px auto 65px;padding:0 24px;display:grid;grid-template-columns:1fr minmax(320px,450px);gap:65px;align-items:start}.login-intro{padding-top:30px}.login-eyebrow{font-size:12px;font-weight:700;color:#003c97;text-transform:uppercase;letter-spacing:.12em}.login-intro h1{font-size:clamp(34px,4vw,48px);line-height:1.13;margin:18px 0 20px;max-width:550px;letter-spacing:-1px}.login-intro p{max-width:480px;color:#3e5e6c}.login-help{border-top:1px solid #cbdde5;margin-top:28px;padding-top:22px}.login-help a{display:inline-flex;min-height:44px;align-items:center;font-weight:700}.login-card{padding:32px;border:1px solid #cfdee6;border-radius:18px;background:#fff;box-shadow:0 18px 50px #123d5212}.login-card h2{font-size:26px;line-height:1.25;margin:0 0 10px}.login-card>p{font-size:14px;color:#456270;margin:0 0 24px}.login-field{margin:20px 0}.login-field label{display:block;font-size:14px;font-weight:700;margin:0 0 8px}.login-field input{width:100%;min-height:48px;border:1px solid #8ca9b8;border-radius:7px;padding:11px 13px;font:inherit;color:#173e51;background:#fff}.login-field input:focus{border-color:#075477}.login-password{position:relative}.login-password input{padding-right:75px}.login-reveal{position:absolute;right:3px;top:3px;min-width:62px;min-height:42px;background:#eaf4f8;color:#075477;border:0;border-radius:5px;font:600 13px system-ui;cursor:pointer}.login-submit{width:100%;min-height:48px;border:0;border-radius:7px;padding:13px 18px;background:#075477;color:#fff;font:700 16px system-ui;cursor:pointer}.login-submit:hover{background:#123d52}.login-links{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:14px}.login-links a{display:inline-flex;min-height:44px;align-items:center;font-size:14px;font-weight:600}.login-error{border-left:4px solid #a52323;background:#fff0f0;color:#7b1c1c;padding:12px 15px;border-radius:5px;margin:20px 0}.login-status{border-left:4px solid #003c97;background:#ebf2fc;padding:12px 15px;margin:20px 0}.login-error p{margin:3px 0}.login-error:empty{display:none}.captcha-row{padding:12px;border:1px solid #cfdee6;border-radius:6px}.captcha-row button{min-height:44px;margin-top:8px;border:1px solid #075477;border-radius:5px;background:#fff;color:#075477;padding:8px 12px;cursor:pointer}.login-notices{max-width:1052px;margin:0 auto 48px;padding:0 24px}.login-notices h2{font-size:22px}.login-notices article{margin:12px 0;padding:16px 22px;border:1px solid #cfdee6;background:#fff;border-radius:10px}.login-footer{text-align:center;font-size:13px;padding:20px;color:#456270}@media(max-width:760px){.login-header{padding:18px 20px}.login-brand img{max-width:140px;max-height:54px}.login-main{grid-template-columns:1fr;gap:22px;margin:4px auto 32px;padding:0 20px}.login-intro{padding-top:8px}.login-intro h1{font-size:32px;margin:10px 0}.login-intro>p{font-size:14px;margin:10px 0}.login-help{display:none}.login-card{padding:25px 22px}.login-notices{padding:0 20px}.login-header>a:last-child{font-size:12px}}
/* Match the current HAO website palette and type. */
.mm-site .login-main{margin-top:60px;margin-bottom:70px}
.mm-site .login-eyebrow{color:var(--mm-teal)}
.mm-site .login-intro h1{color:var(--mm-deep)}
.mm-site .login-card{border-color:var(--mm-line);border-radius:8px;box-shadow:0 18px 50px #123e3310}
.mm-site .login-card h2{font-family:var(--mm-sans);font-weight:600;letter-spacing:-.025em}
.mm-site .login-field input{color:var(--mm-ink);border-color:var(--mm-line)}
.mm-site .login-submit{background:var(--mm-teal)}
.mm-site .login-submit:hover{background:var(--mm-deep)}
.mm-site .login-reveal{color:var(--mm-teal);background:var(--mm-light)}
.mm-site .login-links a,.mm-site .login-help a{color:var(--mm-teal)}
.mm-site .login-error{color:#7b1c1c}
.mm-site .login-footer{border-top:1px solid var(--mm-line);color:var(--mm-muted)}
@media(max-width:760px){.mm-site .login-main{margin-top:25px;margin-bottom:35px}}
</style><link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"><link rel="stylesheet" href="/page-studio/assets/landing-refresh/site-header-legacy.css?v=20261221deep"><link rel="stylesheet" href="/page-studio/assets/landing-refresh/buttons-3d.css?v=2"><script src="/page-studio/assets/landing-refresh/buttons-3d.js?v=1" defer></script>
</head><body class="mm-site"><a class="mm-skip" href="#main">Skip to content</a>
<header class="medimine-header">
  <div class="medimine-header-inner">
    <a class="medimine-header-brand" href="/" aria-label="Medimine home">
      <img src="/page-studio/assets/medimine-logo.png" width="294" height="220" alt="Medimine">
    </a>
    <button class="medimine-header-toggle" type="button" aria-expanded="false" aria-controls="medimine-primary-nav" hidden>
      <span class="medimine-header-icon" aria-hidden="true"></span>Menu
    </button>
    <nav class="medimine-header-nav" id="medimine-primary-nav" aria-label="Main navigation">
      <a href="/#our-idea">Our idea</a>
      <a href="/services">Services</a>
      <a href="/solutions">Solutions</a>
      <a href="/programs">Programs</a>
      <a href="/projects">Centers</a>
      <a href="/solutions/health-asset-ownership-hao">HAO</a>
      <a href="/page-studio/membership.html">Membership</a>
      <a class="medimine-header-contact" href="/#get-involved">Get involved</a>
    </nav>
  </div>
</header>

<main id="main" class="login-main"><section class="login-intro"><span class="login-eyebrow">Medimine account access</span><h1><?=html_escape($title)?></h1><p>Sign in to your approved Medimine staff or partner account. Patients can use the separate patient portal.</p><div class="login-help"><strong>Need help with account access?</strong><p>Contact the Medimine team in Arshinagar.</p><a href="tel:+8801984600800">+880 1984 600 800</a></div></section><section class="login-card" aria-labelledby="login-title"><h2 id="login-title"><?=html_escape($title)?></h2><p>Use the username or email assigned to your account.</p>
<?php if(!empty($error_message)): ?><div class="login-error" role="alert"><?=html_escape(strip_tags((string)$error_message))?></div><?php endif; ?>
<?php if($this->session->flashdata('message')): ?><div class="login-status" role="status"><?=html_escape(strip_tags((string)$this->session->flashdata('message')))?></div><?php endif; ?>
<form method="post" action="<?=site_url($login_url)?>"><?php echo $this->customlib->getCSRF(); ?><input type="hidden" name="login_csrf" value="<?=html_escape($login_csrf)?>">
<div class="login-field"><label for="email">Username or email</label><input id="email" name="username" type="text" autocomplete="username" required autofocus aria-describedby="username-error"><div id="username-error" class="login-error"><?php echo form_error('username'); ?></div></div>
<div class="login-field"><label for="password">Password</label><div class="login-password"><input id="password" name="password" type="password" autocomplete="current-password" required aria-describedby="password-error"><button id="password-toggle" class="login-reveal" type="button" aria-label="Show password" aria-pressed="false">Show</button></div><div id="password-error" class="login-error"><?php echo form_error('password'); ?></div></div>
<?php if(!empty($is_captcha)): ?><div class="captcha-row"><span id="captcha_image"><?php echo $captcha_image; ?></span><button type="button" id="refresh-captcha">Refresh image</button><div class="login-field"><label for="captcha">Enter the characters in the image</label><input id="captcha" name="captcha" type="text" autocomplete="off" required><div class="login-error"><?php echo form_error('captcha'); ?></div></div><span id="captcha-status" role="status"></span></div><?php endif; ?>
<button class="login-submit" type="submit">Sign in</button></form><nav class="login-links" aria-label="Account help"><a href="<?=site_url('hao-portal/login')?>">HAO / Partner sign in</a><a href="<?=site_url('hao-portal/admin')?>">HAO administration</a><a href="<?=site_url('site/forgotpassword')?>">Forgot password?</a><a href="<?=site_url()?>">Back to home</a><a href="tel:+8801984600800">Contact support</a></nav></section></main>
<?php if(!empty($notice)): ?><section class="login-notices" aria-label="Medimine notices"><h2>Team notices</h2><?php foreach($notice as $item): ?><article><h3><?=html_escape($item['title'])?></h3><p><?=html_escape(mb_strimwidth(strip_tags($item['description']),0,180,'…'))?></p><a href="<?=site_url('read/'.rawurlencode($item['slug']))?>">Read notice</a></article><?php endforeach; ?></section><?php endif; ?>
<footer class="medimine-footer">
  <div class="medimine-footer-inner">
    <div class="medimine-footer-row">
      <a class="medimine-footer-brand" href="/" aria-label="Medimine home">
        <img src="/page-studio/assets/medimine-logo.png" width="294" height="220" alt="Medimine" loading="lazy">
      </a>
      <a class="medimine-footer-domain" href="/">Medimine.com.bd</a>
      <nav class="medimine-footer-nav" aria-label="Footer navigation">
        <a href="/#our-idea">Our idea</a>
        <a href="/services">Services</a>
        <a href="/solutions">Solutions</a>
        <a href="/programs">Programs</a>
        <a href="/projects">Centers</a>
        <a href="/solutions/health-asset-ownership-hao">HAO</a>
      <a href="/page-studio/membership.html">Membership</a>
      </nav>
    </div>
    <div class="medimine-footer-row medimine-footer-meta">
      <nav class="medimine-footer-nav" aria-label="Contact and sign-in">
        <a href="tel:+8801984600800">+880 1984 600 800</a>
        <a href="/page/patient-portal">Patient login</a>
        <a href="/partner-login">Partner login</a>
        <a href="/staff-login">Staff login</a>
      </nav>
    </div>
  </div>
</footer>

<script>
(function(){var password=document.getElementById('password'),toggle=document.getElementById('password-toggle');toggle.addEventListener('click',function(){var show=password.type==='password';password.type=show?'text':'password';toggle.textContent=show?'Hide':'Show';toggle.setAttribute('aria-label',show?'Hide password':'Show password');toggle.setAttribute('aria-pressed',String(show));});var refresh=document.getElementById('refresh-captcha');if(refresh)refresh.addEventListener('click',function(){refresh.disabled=true;var body=new FormData();document.querySelectorAll('form input[type="hidden"]').forEach(function(input){body.append(input.name,input.value);});fetch(<?=json_encode(site_url('site/refreshCaptcha'))?>,{method:'POST',credentials:'same-origin',body:body}).then(function(response){if(!response.ok)throw new Error('captcha');return response.text();}).then(function(html){document.getElementById('captcha_image').innerHTML=html;document.getElementById('captcha-status').textContent='Image refreshed.';}).catch(function(){document.getElementById('captcha-status').textContent='Unable to refresh. Reload this page and try again.';}).finally(function(){refresh.disabled=false;});});})();
</script><script defer src="/page-studio/assets/landing-refresh/site-header.js?v=1"></script></body></html>
