<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="referrer" content="no-referrer"><title>Patient Password Recovery | Medimine</title>
<style>*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.6;background:#eff8fb;color:#163a4b}a{color:#075477}header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px max(20px,calc((100% - 900px)/2));background:#fff;border-bottom:1px solid #d6e8ee}.brand{font-size:24px;font-weight:750;text-decoration:none}.back{font-size:14px;text-decoration:none;font-weight:600}main{max-width:640px;padding:0 20px;margin:48px auto}.card{padding:32px;background:#fff;border:1px solid #d6e8ee;border-radius:18px;box-shadow:0 16px 45px #0754770d}.eyebrow{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#0041a2}h1{font-size:30px;line-height:1.2;color:#075477;margin:12px 0 20px}p{color:#526b77;font-size:14px}label{display:block;font-size:14px;font-weight:650;margin:18px 0 7px}input{width:100%;min-width:0;min-height:46px;border:1px solid #c6d9e1;border-radius:8px;padding:11px 12px;font:inherit;font-size:15px;background:#fff;color:#163a4b}input:focus{outline:3px solid #0b9ac433;border-color:#0b9ac4}.submit{display:flex;width:100%;min-height:48px;align-items:center;justify-content:center;padding:12px 16px;margin-top:24px;border:0;border-radius:8px;background:#089bc1;color:#fff;text-decoration:none;font:inherit;font-weight:700;cursor:pointer}.submit:hover{background:#087f9f}.submit:disabled{background:#8aadb7;cursor:not-allowed}.note{border-top:1px solid #d6e8ee;margin-top:24px;padding-top:18px;font-size:12px}.error,.message{padding:14px 16px;border-radius:8px;font-size:14px;margin-bottom:18px}.error{background:#fff1f1;border:1px solid #efc6c6;color:#922e2e}.message{background:#eef9f8;border:1px solid #b1c9ee;color:#002f76}.error ul{padding-left:18px;margin:0}.honeypot{position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden}small{font-size:12px;color:#607782}footer{text-align:center;color:#607782;font-size:12px;padding:20px}a:focus-visible,button:focus-visible{outline:3px solid #0b9ac4;outline-offset:3px}@media(max-width:480px){main{margin:28px auto}.card{padding:24px}header{padding:16px 20px}.brand{font-size:21px}}</style><link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"><link rel="stylesheet" href="/page-studio/assets/landing-refresh/site-header-legacy.css?v=20261221deep"><script defer src="/page-studio/assets/landing-refresh/site-header.js?v=1"></script>
<link rel="stylesheet" href="/page-studio/assets/landing-refresh/buttons-3d.css?v=2"><script src="/page-studio/assets/landing-refresh/buttons-3d.js?v=1" defer></script>
</head><body>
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
<main><section class="card"><span class="eyebrow">Patient account recovery</span>
<?php if($mode==='reset'): ?><h1>Choose a new password</h1><p>Use 15–128 characters. Your other patient portal sessions will be signed out after this change.</p>
<?php elseif($mode==='success'): ?><h1>Password updated</h1><p>Your password has been changed. Sign in with your Medimine ID, registered mobile number, and new password.</p><a class="submit" href="<?=site_url('page/patient-portal')?>">Sign in</a>
<?php elseif($mode==='open'): ?><h1>Open your reset link</h1><p id="open-status">Open the full link from your Medimine recovery email. JavaScript must be enabled to continue.</p><a href="<?=site_url('patient-forgot-password')?>">Request a new link</a>
<?php else: ?><h1>Forgot your password?</h1><p>Enter your Medimine ID and the email saved in your online patient account. Reset links expire after 30 minutes and work once.</p><?php endif; ?>
<?php if($errors): ?><div class="error" role="alert"><ul><?php foreach($errors as $error): ?><li><?=html_escape($error)?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if($message): ?><div class="message" role="status"><?=html_escape($message)?></div><?php endif; ?>
<?php if($mode==='request'): ?>
<?php if(!$delivery_ready): ?><div class="error" role="alert">Email recovery is temporarily unavailable. Please contact Medimine.</div><?php endif; ?>
<form method="post" action="<?=site_url('patient-forgot-password/request')?>"><input type="hidden" name="recovery_csrf" value="<?=html_escape($csrf)?>">
<?php if($this->config->item('csrf_protection')): ?><input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>"><?php endif; ?>
<div class="honeypot" aria-hidden="true"><label for="company_website">Company website</label><input id="company_website" name="company_website" tabindex="-1" autocomplete="off"></div>
<label for="medimine_id">Medimine ID</label><input id="medimine_id" name="medimine_id" maxlength="40" required autocomplete="off" placeholder="Your Medimine ID">
<label for="email">Registered email address</label><input id="email" name="email" type="email" maxlength="100" required autocomplete="email" placeholder="Email used for your patient account">
<button class="submit" type="submit" <?=$delivery_ready?'':'disabled'?>>Email reset link</button></form><p class="note">No email saved in your account, or unable to access that inbox? <a href="tel:+8801984600800">Contact Medimine</a> for identity verification. Clinic patients without an online password can use their existing ID and mobile number to sign in.</p>
<?php elseif($mode==='reset'): ?><form method="post" action="<?=site_url('patient-reset-password/save')?>"><input type="hidden" name="recovery_csrf" value="<?=html_escape($csrf)?>">
<?php if($this->config->item('csrf_protection')): ?><input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>"><?php endif; ?>
<label for="password">New password</label><input id="password" name="password" type="password" required minlength="15" maxlength="128" autocomplete="new-password">
<label for="password_confirm">Confirm new password</label><input id="password_confirm" name="password_confirm" type="password" required minlength="15" maxlength="128" autocomplete="new-password"><button class="submit" type="submit">Update password</button></form>
<?php elseif($mode==='open'): ?><form id="open-reset" method="post" action="<?=site_url('patient-reset-password')?>"><input type="hidden" name="recovery_csrf" value="<?=html_escape($csrf)?>"><input type="hidden" name="reset_token" id="reset_token">
<?php if($this->config->item('csrf_protection')): ?><input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>"><?php endif; ?></form>
<script>(function(){var token=new URLSearchParams(window.location.hash.slice(1)).get('token');history.replaceState(null,'',window.location.pathname);if(token&&/^[a-f0-9]{64}$/.test(token)){document.getElementById('reset_token').value=token;document.getElementById('open-status').textContent='Checking your reset link…';document.getElementById('open-reset').submit();}})();</script>
<?php endif; ?></section></main><footer class="medimine-footer">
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
</footer></body></html>
