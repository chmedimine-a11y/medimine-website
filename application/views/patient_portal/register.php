<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Patient Registration | Medimine</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;color:#163a4b;background:#eff8fb;line-height:1.55}
a{color:#075477}header{background:white;border-bottom:1px solid #d6e8ee;padding:18px max(20px,calc((100% - 1050px)/2));display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{text-decoration:none;font-size:24px;font-weight:750;color:#075477}.header-login{text-decoration:none;font-weight:600;font-size:14px}
main{max-width:1050px;margin:48px auto;padding:0 20px;display:grid;grid-template-columns:0.85fr 1.15fr;gap:48px;align-items:start}
.eyebrow{text-transform:uppercase;font-size:12px;letter-spacing:.12em;font-weight:700;color:#0041a2}h1{font-size:clamp(30px,4vw,42px);line-height:1.18;margin:14px 0 20px;color:#075477}h2{font-size:24px;margin:0 0 8px}
.intro p{color:#526b77}.intro ul{padding-left:20px;color:#526b77}.intro li{margin:15px 0}.help{margin-top:28px;padding-top:20px;border-top:1px solid #cce0e7;font-size:14px}
.card{padding:32px;background:white;border:1px solid #d6e8ee;border-radius:18px;box-shadow:0 16px 45px #0754770d}
.subtitle{margin:0 0 24px;color:#526b77;font-size:14px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.field{min-width:0}.full{grid-column:1/-1}
label{display:block;font-size:14px;font-weight:650;margin-bottom:7px}input,select{width:100%;min-width:0;min-height:46px;border:1px solid #c6d9e1;border-radius:8px;padding:11px 12px;font:inherit;font-size:15px;color:#163a4b;background:white}
input:focus,select:focus{outline:3px solid #0b9ac433;border-color:#0b9ac4}small{display:block;font-size:12px;color:#607782;margin-top:6px}
.submit,.primary-link{display:inline-flex;align-items:center;justify-content:center;width:100%;min-height:48px;margin-top:24px;padding:12px 20px;background:#089bc1;border:0;border-radius:8px;color:white;font:inherit;font-weight:700;text-decoration:none;cursor:pointer}.submit:hover,.primary-link:hover{background:#087f9f}
.privacy{font-size:12px;color:#607782;margin:16px 0 0}.error{padding:14px 16px;border-radius:8px;background:#fff1f1;border:1px solid #efc6c6;color:#922e2e;margin:20px 0}.error ul{margin:0;padding-left:18px}
.honeypot{position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden}.success-icon{font-size:30px;color:#003c96}.id-box{padding:20px;background:#eef9f8;border:1px solid #b1c9ee;border-radius:10px;margin:22px 0;text-align:center}.id-box small{margin:0 0 8px}.id-box strong{display:block;font-size:20px;letter-spacing:.035em;overflow-wrap:anywhere}.success-note{font-size:14px;color:#526b77}.secondary{text-align:center;margin-top:20px;font-size:14px}
footer{text-align:center;padding:20px;color:#607782;font-size:12px}a:focus-visible,button:focus-visible{outline:3px solid #0b9ac4;outline-offset:3px}
@media(max-width:760px){main{display:block;margin:28px auto}.intro{margin-bottom:26px}.intro ul{display:none}h1{margin-bottom:12px}.help{margin-top:16px;padding-top:12px}.card{padding:24px}.grid{gap:16px}}
@media(max-width:420px){.grid{grid-template-columns:1fr}.full{grid-column:auto}.card{padding:20px}header{padding:16px 20px}.brand{font-size:21px}}
</style>
<link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"><link rel="stylesheet" href="/page-studio/assets/landing-refresh/site-header-legacy.css?v=20261221deep"><script defer src="/page-studio/assets/landing-refresh/site-header.js?v=1"></script>
<link rel="stylesheet" href="/page-studio/assets/landing-refresh/buttons-3d.css?v=2"><script src="/page-studio/assets/landing-refresh/buttons-3d.js?v=1" defer></script>
</head>
<body>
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
<main>
<section class="intro"><span class="eyebrow">Your patient portal</span><h1>Your care journey starts here.</h1><p>Create your Medimine patient account to manage appointments and access your care records in one place.</p><ul><li>Receive a six-digit Medimine ID, usually matching the last six digits of your mobile number.</li><li>Use a password to sign in to your online account.</li><li>Access records added by your Medimine care team.</li></ul><div class="help">Already have a Medimine ID? <a href="<?=site_url('page/patient-portal')?>">Sign in instead</a>.<br>Need help? <a href="tel:+8801984600800">Call +880 1984-600-800</a>.</div></section>
<section class="card">
<?php if ($registration_success): ?>
<div class="success-icon" aria-hidden="true">✓</div><h2>Registration complete</h2><p class="subtitle">Your new Medimine patient account is ready.</p>
<div class="id-box"><small>Your Medimine ID</small><strong id="registration-id"><?=html_escape($registration_success['medimine_id'])?></strong></div>
<p class="success-note">Save this ID. Sign in using your Medimine ID, registered mobile number, and the password you chose.</p>
<a class="primary-link" href="<?=site_url('page/patient-portal')?>">Sign in to your portal</a>
<?php else: ?>
<h2>Create your patient account</h2><p class="subtitle">Fields marked * are required.</p>
<?php if ($errors): ?><div class="error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?=html_escape($error)?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?=site_url('patient-register/submit')?>">
<input type="hidden" name="registration_token" value="<?=html_escape($registration_token)?>">
<?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>"><?php endif; ?>
<div class="honeypot" aria-hidden="true"><label for="company_website">Company website</label><input id="company_website" name="company_website" autocomplete="off" tabindex="-1"></div>
<div class="grid">
<div class="field full"><label for="patient_name">Full name *</label><input id="patient_name" name="patient_name" required minlength="2" maxlength="100" autocomplete="name" value="<?=html_escape($values['patient_name']??'')?>"></div>
<div class="field"><label for="mobileno">Mobile number *</label><input id="mobileno" name="mobileno" type="tel" required maxlength="20" autocomplete="tel" placeholder="01XXXXXXXXX" value="<?=html_escape($values['mobileno']??'')?>"><small>Use your Bangladesh mobile number. Your six-digit ID usually matches its last six digits; if already used, you will receive another ID.</small></div>
<div class="field"><label for="email">Email <span>(optional)</span></label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" value="<?=html_escape($values['email']??'')?>"></div>
<div class="field"><label for="dob">Date of birth *</label><input id="dob" name="dob" type="date" required max="<?=(new DateTimeImmutable('today',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d')?>" autocomplete="bday" value="<?=html_escape($values['dob']??'')?>"></div>
<div class="field"><label for="gender">Gender *</label><select id="gender" name="gender" required><option value="">Select gender</option><?php foreach (array('Male','Female','Other') as $gender): ?><option value="<?=$gender?>" <?=($values['gender']??'')===$gender?'selected':''?>><?=$gender?></option><?php endforeach; ?></select></div>
<div class="field full"><label for="password">Password *</label><input id="password" name="password" type="password" required minlength="15" maxlength="128" autocomplete="new-password"><small>Use 15–128 characters. Your password will not be shown again.</small></div>
<div class="field full"><label for="password_confirm">Confirm password *</label><input id="password_confirm" name="password_confirm" type="password" required minlength="15" maxlength="128" autocomplete="new-password"></div>
</div>
<button class="submit" type="submit">Create patient account</button><p class="privacy">The details you provide will be stored in your Medimine patient record. Registration does not book an appointment.</p>
</form>
<div class="secondary">Already registered? <a href="<?=site_url('page/patient-portal')?>">Sign in</a></div>
<?php endif; ?>
</section>
</main><footer class="medimine-footer">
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
</body></html>
