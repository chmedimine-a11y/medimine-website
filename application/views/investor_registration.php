<style>
.partnership-page{--p-navy:#062550;--p-blue:#0b9ac4;--p-muted:#62758b;--p-line:#dfe8f0;background:#fff;color:var(--p-navy);padding:30px 48px 88px;font-family:Inter,sans-serif;line-height:1.6;border-top:1px solid #e5edf4}
.partnership-page *{box-sizing:border-box}
.partnership-inner{max-width:1320px;margin:auto;min-width:0}
.p-breadcrumb{display:flex;gap:10px;align-items:center;font-size:12px;color:var(--p-muted);margin-bottom:36px}
.p-breadcrumb a{color:var(--p-muted)}
.p-breadcrumb a:hover{color:var(--p-blue)}
.p-breadcrumb [aria-current]{color:var(--p-navy);font-weight:600}
.p-hero{display:grid;grid-template-columns:1.1fr 1fr;gap:64px;align-items:center;margin-bottom:42px;padding-bottom:40px;border-bottom:1px solid var(--p-line)}
.p-eyebrow{display:flex;align-items:center;gap:10px;margin-bottom:18px;color:#087a9d;font-size:11px;letter-spacing:1.8px;font-weight:700;text-transform:uppercase}
.p-eyebrow:before{content:'';width:26px;height:3px;background:#44c3e5;border-radius:3px}
.p-hero h1{font-size:clamp(36px,4vw,54px);font-weight:700;letter-spacing:-2px;line-height:1.12;color:var(--p-navy);margin:0;text-align:left}
.p-hero h1 span{color:#087fa9}
.p-hero-intro{padding-top:24px;max-width:490px}
.p-hero p{margin:0 0 22px;font-size:15px;line-height:1.85;color:var(--p-muted)}
.p-hero-actions{display:flex;align-items:center;flex-wrap:wrap;gap:24px}
.mm-site .partnership-page .p-cta,.mm-site .partnership-page .p-cta:hover,.mm-site .partnership-page .p-cta:visited{color:#fff}
.p-cta{display:inline-flex;align-items:center;justify-content:space-between;gap:24px;padding:12px 18px;border-radius:6px;background:var(--p-navy);color:#fff;font-size:12px;font-weight:600;transition:background .2s}
.p-cta:hover{background:#0b477e;color:#fff}
.p-cta span{color:#72d8ef;font-size:18px;line-height:1}
.p-secondary{color:var(--p-navy);font-size:12px;font-weight:600;text-decoration:underline;text-underline-offset:5px;text-decoration-color:#b1c4d6}
.p-secondary:hover{color:#087fa9}
.p-layout{display:grid;grid-template-columns:270px minmax(0,1fr);gap:80px;align-items:start}
.p-sidebar{position:sticky;top:145px;color:var(--p-navy);padding:26px 0;min-width:0;border-top:2px solid #44c3e5}
.p-sidebar:before{display:none}
.p-side-kicker{display:block;margin-bottom:22px;color:#087fa9;font-size:10px;letter-spacing:1.8px;font-weight:700}
.p-sidebar h2{color:var(--p-navy);font-size:29px;letter-spacing:-.9px;line-height:1.25;margin:0 0 16px}
.p-sidebar>p{font-size:13px;line-height:1.85;color:var(--p-muted);margin:0 0 30px}
.p-feature{display:flex;gap:14px;padding:23px 0;border-top:1px solid var(--p-line)}
.p-feature-icon{flex:0 0 24px;height:28px;display:grid;place-items:center;color:#087fa9;font-size:18px}
.p-feature h3{color:var(--p-navy);font-size:13px;font-weight:600;margin:0 0 5px;line-height:1.5}
.p-feature p{color:var(--p-muted);font-size:12px;line-height:1.8;margin:0}
.p-side-note{border-top:1px solid var(--p-line);padding-top:22px;margin-top:2px;color:var(--p-muted);font-size:11px;line-height:1.8}
.p-side-note a{display:flex;align-items:center;justify-content:space-between;margin-top:10px;color:#087fa9;font-size:12px;font-weight:600}
.p-form-card{min-width:0;border-top:2px solid var(--p-navy);padding:28px 0 0;scroll-margin-top:140px}
.p-form-top{display:flex;gap:16px;justify-content:space-between;align-items:center;margin-bottom:30px;padding-bottom:28px;border-bottom:1px solid var(--p-line)}
.p-form-kicker{display:block;color:#72849a;font-size:10px;letter-spacing:1.5px;font-weight:600;text-transform:uppercase;margin-bottom:8px}
.p-form-top h2{font-size:25px;letter-spacing:-.7px;font-weight:700;line-height:1.3;color:var(--p-navy);margin:0 0 8px}
.p-form-top p{font-size:12px;color:var(--p-muted);margin:0}
.p-form-badge{display:inline-flex;align-items:center;gap:6px;flex-shrink:0;white-space:nowrap;color:#087a9d;font-size:10px;font-weight:500}
.p-section-heading{display:flex;align-items:center;gap:12px;margin:34px 0 24px;padding-top:28px;border-top:1px solid var(--p-line);font-size:16px;font-weight:600;letter-spacing:-.2px;color:var(--p-navy)}
.p-section-heading:first-of-type{margin-top:0;padding-top:0;border-top:0}
.p-section-heading span{display:block;flex:0 0 24px;color:#087fa9;font-size:11px;font-weight:700;letter-spacing:1px}
.partnership-page .form-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 24px;margin:0 0 22px}
.partnership-page .form-group{display:flex;flex-direction:column;gap:8px;min-width:0;margin:0;padding:0}
.partnership-page .form-group.full-width{grid-column:1/-1}
.partnership-page .form-group>label{color:#173858;font-size:13px;font-weight:600;margin:0;line-height:1.5}
.partnership-page label span{color:#ba4550}
.partnership-page input:not([type=checkbox]),.partnership-page select,.partnership-page textarea{width:100%;min-width:0;max-width:100%;min-height:48px;border:1px solid #a8bbcc;border-radius:6px;background:#fcfdff;padding:12px 13px;font-size:14px;line-height:1.5;color:var(--p-navy);font-family:inherit;transition:border-color .2s,box-shadow .2s}
.partnership-page input::placeholder,.partnership-page textarea::placeholder{color:#667b90;opacity:1}
.partnership-page input:hover,.partnership-page select:hover,.partnership-page textarea:hover{border-color:#6e93b2}
.partnership-page input:focus,.partnership-page select:focus,.partnership-page textarea:focus{outline:0;border-color:var(--p-blue);box-shadow:0 0 0 3px #0b9ac424;background:#fff}
.partnership-page textarea{min-height:114px;resize:vertical}
.partnership-page input[type=checkbox]{width:16px;height:16px;min-height:16px;accent-color:var(--p-blue);flex-shrink:0;margin:2px 0 0}
.partnership-page .whatsapp-checkbox-group{display:flex;align-items:center;gap:8px;padding:0;border:0;background:transparent;margin:3px 0 0;border-radius:0}
.partnership-page .whatsapp-checkbox-group label{font-size:11px;color:var(--p-muted);font-weight:400;cursor:pointer}
.partnership-page .whatsapp-icon{display:none}
.partnership-page .checkbox-group{display:flex;align-items:start;gap:10px;padding:16px 18px;background:#f5f9fc;border:1px solid #e4ecf3;border-radius:6px;margin:26px 0 20px}
.partnership-page .checkbox-group label{font-size:12px;color:#52677c;line-height:1.75;cursor:pointer}
.partnership-page .submit-btn{width:100%;display:flex;justify-content:center;align-items:center;gap:18px;min-height:52px;padding:14px 20px;border:0;border-radius:6px;background:var(--p-navy);color:#fff;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer;transition:background .2s,box-shadow .2s}
.partnership-page .submit-btn span{color:#78d9ef;font-size:20px;line-height:1}
.partnership-page .submit-btn:hover{background:#0a477c;box-shadow:0 6px 16px #06255015}
.partnership-page a:focus-visible,.partnership-page button:focus-visible{outline:3px solid #44c3e5;outline-offset:4px}
.partnership-page .alert{padding:14px;border-radius:6px;margin:0 0 20px;font-size:13px;overflow-wrap:anywhere}
.partnership-page .alert-danger{background:#fff0f0;color:#923c43;border:1px solid #f1d1d4}
.partnership-page .alert-success{background:#eefaf3;color:#286347;border:1px solid #cce8d8}
.p-submit-note{font-size:11px;color:#7a8a9c;text-align:center;margin:14px 0 0;line-height:1.7}
@media(max-width:1100px){.p-layout{grid-template-columns:260px minmax(0,1fr);gap:24px}.p-form-card{padding:28px}.p-sidebar{padding:28px 22px}.p-form-top{align-items:flex-start;flex-wrap:wrap}.p-hero{gap:36px}.p-hero-actions{gap:18px}}
@media(max-width:900px){.partnership-page{padding:24px 24px 60px}.p-hero{gap:24px}.p-hero h1{font-size:40px}.p-layout{grid-template-columns:1fr;gap:24px}.p-form-card{order:1}.p-sidebar{order:2;position:static;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));column-gap:24px}.p-side-kicker,.p-sidebar h2,.p-sidebar>p,.p-side-note{grid-column:1/-1}.p-sidebar h2 br{display:none}.p-sidebar>p{margin-bottom:20px}.p-feature{padding:20px 0}.p-side-note{margin-top:8px}.p-side-note a{display:inline-flex;gap:24px;margin-left:16px}.p-form-top{flex-wrap:nowrap}}
@media(max-width:600px){.partnership-page{padding:20px 16px 40px}.p-breadcrumb{margin-bottom:26px;font-size:11px}.p-hero{grid-template-columns:1fr;gap:18px;padding-bottom:26px;margin-bottom:26px}.p-hero h1{font-size:39px;letter-spacing:-1.4px}.p-hero-intro{padding-top:0}.p-hero p{font-size:13px;margin-bottom:18px}.p-eyebrow{font-size:10px;margin-bottom:14px}.p-hero-actions{gap:18px}.p-cta{font-size:11px;padding:11px 13px;gap:14px}.p-secondary{font-size:11px}.p-form-card{padding:24px 20px;border-radius:10px;scroll-margin-top:100px}.p-form-top{flex-wrap:wrap;gap:14px;padding-bottom:22px;margin-bottom:24px}.p-form-top h2{font-size:23px}.partnership-page .form-row{grid-template-columns:1fr;gap:20px;margin-bottom:20px}.partnership-page input:not([type=checkbox]),.partnership-page select,.partnership-page textarea{font-size:16px}.partnership-page input::placeholder,.partnership-page textarea::placeholder{font-size:13px}.p-section-heading{font-size:15px;gap:10px;margin-top:28px;padding-top:24px}.p-sidebar{display:block;padding:28px 24px}.p-sidebar h2{font-size:25px}.p-side-note a{display:flex;margin-left:0}.partnership-page .submit-btn{font-size:12px;gap:12px;padding:14px}.partnership-page .checkbox-group{padding:14px}.p-submit-note{font-size:10px}}
@media(max-width:600px){body:has(.partnership-page) .main-header{gap:8px}body:has(.partnership-page) .main-header>nav{flex:0}body:has(.partnership-page) .main-header .logo-area{flex:0 1 110px}body:has(.partnership-page) .main-header .logo-area img{max-width:100%}body:has(.partnership-page) .home-account-mobile{margin-left:auto;margin-right:0}body:has(.partnership-page) .menu-toggle{flex-shrink:0;padding:8px}}
@media(max-width:1100px){.p-layout{gap:40px}.p-form-card{padding:26px 0 0}.p-sidebar{padding:26px 0}}
@media(max-width:900px){.p-layout{gap:35px}.p-sidebar{padding:26px 0}}
@media(max-width:600px){.p-form-card{padding:24px 0 0}.p-sidebar{padding:24px 0}.p-form-top h2{font-size:25px}.p-section-heading{margin-top:32px}}
.p-plan-choice{position:relative;min-width:0}
.p-investment-picker .p-investment-native{position:absolute!important;width:1px!important;height:1px!important;min-height:0!important;padding:0!important;opacity:0;overflow:hidden;clip-path:inset(50%);pointer-events:none}
.p-investment-trigger{display:flex;justify-content:space-between;align-items:center;gap:16px;width:100%;min-height:48px;padding:12px 14px;text-align:left;border:1px solid #a8bbcc;border-radius:6px;background:#fcfdff;color:#062550;font:inherit;font-size:14px;line-height:1.5;cursor:pointer}
.p-investment-trigger i{font-size:10px;color:#62758b;flex-shrink:0;transition:transform .15s}
.p-investment-trigger[aria-expanded=true]{border-color:#0b9ac4;box-shadow:0 0 0 3px #0b9ac414}
.p-investment-trigger[aria-expanded=true] i{transform:rotate(180deg)}
.p-investment-trigger[aria-invalid=true]{border-color:#ba4550}
.p-investment-menu{position:absolute;left:0;right:0;top:calc(100% + 8px);z-index:50}
.p-investment-options{width:55%;max-height:320px;overflow-y:auto;overscroll-behavior:contain;background:#fff;border:1px solid #d3e1eb;border-radius:8px;padding:6px;box-shadow:0 12px 35px #06255020;scrollbar-width:thin;scrollbar-color:#b8dbe8 #fff}
.p-investment-option{position:relative;cursor:pointer;padding:11px 34px 11px 12px;border-radius:4px;color:#062550;line-height:1.45}
.p-investment-option>span:first-child{display:block;font-size:13px;font-weight:600}
.p-investment-option small{display:block;font-size:10px;color:#6a8295;margin-top:2px}
.p-investment-option.is-active{background:#eaf8ff;color:#056584}
.p-investment-option[aria-selected=true]>span:first-child{font-weight:700}
.p-option-mark{position:absolute;right:12px;top:14px;color:#079bc1;opacity:0;font-size:15px}
.p-investment-option.is-active .p-option-mark{opacity:1}
.p-investment-preview{position:absolute;left:calc(55% + 12px);right:auto;top:var(--preview-top,0);width:210px;max-width:calc(45% - 12px);padding:11px 13px;background:#fbfdff;color:#173858;border:1px solid #d5e3ed;border-radius:6px;box-shadow:0 4px 14px #06255012}
.p-investment-preview:before{content:'';position:absolute;left:-8px;top:21px;border-top:8px solid transparent;border-bottom:8px solid transparent;border-right:8px solid #d5e3ed}
.p-preview-kicker{display:block;color:#6b8195;font-size:8px;letter-spacing:1px;font-weight:600;margin-bottom:4px}
.p-investment-preview strong{display:block;font-size:12px;font-weight:600;line-height:1.5}
.p-investment-preview p{display:none}
.p-investment-details-link{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:7px;color:#087fa9;font-size:11px;font-weight:600}
.p-investment-details-link:hover{color:#062550}
.p-investment-error{display:block;margin-top:7px;font-size:12px;color:#a73442}
#investment_type,#investment_type_trigger{scroll-margin-top:160px}
@media(max-width:600px){.p-investment-trigger{font-size:16px}.p-investment-menu{background:#fff;border:1px solid #d3e1eb;border-radius:8px;box-shadow:0 12px 35px #06255020}.p-investment-options{width:100%;max-height:220px;border:0;box-shadow:none}.p-investment-preview{position:static;width:auto;max-width:none;margin:6px;border-radius:5px;padding:10px 12px;box-shadow:none}.p-investment-preview:before{display:none}.p-investment-preview strong{font-size:12px}.p-investment-preview p{margin:8px 0 10px;font-size:11px}#investment_type,#investment_type_trigger{scroll-margin-top:105px}}
@media(prefers-reduced-motion:reduce){.partnership-page *{transition:none!important}}
</style>
<main class="partnership-page"><div class="partnership-inner">
<nav class="p-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo site_url(); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">Partnerships</span></nav>
<section class="p-hero" aria-labelledby="partnership-title"><div class="p-hero-heading">
<div class="p-eyebrow">Partner with Medimine</div><h1 id="partnership-title">Better healthcare.<br><span>Built together.</span></h1></div>
<div class="p-hero-intro"><p>Bring your vision, experience and investment to Medimine. Explore a partnership focused on healthcare and the communities we serve.</p>
<div class="p-hero-actions"><a class="p-cta" href="#partnership-application">Start your application <span aria-hidden="true">&rarr;</span></a><a class="p-secondary" href="<?php echo site_url('projects'); ?>">Explore our projects</a></div></div>
</section>
<div class="p-layout"><aside class="p-sidebar"><span class="p-side-kicker">PARTNERSHIP GUIDE</span><h2>A partnership<br>with purpose.</h2><p>Tell us where you would like to contribute and what you hope to build with us.</p>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-solid fa-hospital"></i></div><div><h3>Connect with a branch</h3><p>Choose the hospital branch that aligns with your interests.</p></div></div>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-solid fa-seedling"></i></div><div><h3>Find your fit</h3><p>Share your preferred investment model, amount and timeframe.</p></div></div>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-regular fa-comments"></i></div><div><h3>Start a conversation</h3><p>Introduce yourself and the experience you bring to a partnership.</p></div></div>
<div class="p-side-note">Get to know Medimine before you apply.<a href="<?php echo site_url('page/about-us'); ?>">Learn about us <span aria-hidden="true">&rarr;</span></a></div></aside>
<section class="p-form-card" id="partnership-application" aria-labelledby="application-title"><div class="p-form-top"><div><span class="p-form-kicker">Partner with Medimine</span><h2 id="application-title">Partnership application</h2><p>Fields marked <span style="color:#ba4550">*</span> are required.</p></div><span class="p-form-badge"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Expression of interest</span></div>


    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error')); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success')); ?></div>
    <?php endif; ?>

    <form id="investorForm" action="<?php echo site_url('investor-registration/submit'); ?>" method="POST">
      <input type="hidden" name="<?php echo html_escape($this->security->get_csrf_token_name()); ?>" value="<?php echo html_escape($this->security->get_csrf_hash()); ?>">
      <input type="hidden" name="role_id" value="27">

      <h3 class="p-section-heading"><span>01</span> Your details</h3>
      <!-- Row 1: Name, Email, Contact -->
      <div class="form-row">
        <div class="form-group">
          <label for="partner_name">Your Name <span>*</span></label>
          <input id="partner_name" type="text" name="name" autocomplete="name" required placeholder="Full name" value="<?php echo set_value('name'); ?>">
        </div>
        <div class="form-group">
          <label for="partner_email">Email Address <span>*</span></label>
          <input id="partner_email" type="email" name="email" autocomplete="email" required placeholder="Email address" value="<?php echo set_value('email'); ?>">
        </div>
        <div class="form-group phone-group">
          <label for="partner_contact_no">Phone Number <span>*</span></label>
          <input id="partner_contact_no" type="tel" name="contact_no" autocomplete="tel" required placeholder="Contact number" value="<?php echo set_value('contact_no'); ?>">
          
          <!-- WhatsApp Status Checkbox -->
          <div class="whatsapp-checkbox-group">
            <span class="whatsapp-icon">💬</span>
            <input type="checkbox" id="whatsapp_status" name="whatsapp_status" value="Yes" <?php echo set_checkbox('whatsapp_status', 'Yes'); ?>>
            <label for="whatsapp_status">
              Available on <strong>WhatsApp</strong>
            </label>
          </div>
        </div>
      </div>

      <!-- Row 2: Demographics -->
      <div class="form-row">
        <div class="form-group">
          <label for="partner_gender">Gender <span>*</span></label>
          <select id="partner_gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php echo set_select('gender', 'Male'); ?>>Male</option>
            <option value="Female" <?php echo set_select('gender', 'Female'); ?>>Female</option>
            <option value="Other" <?php echo set_select('gender', 'Other'); ?>>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="partner_dob">Date of Birth</label>
          <input id="partner_dob" type="date" name="dob" value="<?php echo set_value('dob'); ?>">
        </div>
      </div>

      <!-- Row 3: Addresses -->
      <div class="form-row">
        <div class="form-group">
          <label for="partner_local_address">Local Address <span>*</span></label>
          <input id="partner_local_address" type="text" name="local_address" required placeholder="City / Operating address" value="<?php echo set_value('local_address'); ?>">
        </div>
        <div class="form-group">
          <label for="partner_permanent_address">Permanent Address <span>*</span></label>
          <input id="partner_permanent_address" type="text" name="permanent_address" required placeholder="Permanent address" value="<?php echo set_value('permanent_address'); ?>">
        </div>
      </div>

      <h3 class="p-section-heading"><span>02</span> Investment preferences</h3>
      <div class="form-row">
        <div class="form-group">
          <label for="partner_hospital_branch_id"> Select HAO (Health Asset Ownership) <span>*</span></label>
          <select id="partner_hospital_branch_id" name="hospital_branch_id" required>
            <option value="">Select HAO</option>
            <?php if(!empty($branches)): ?>
              <?php foreach($branches as $branch): ?>
                <option value="<?php echo html_escape($branch['id']); ?>" <?php echo (string) $branch['id'] === $selected_branch ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($branch['branch_name']); ?> (<?php echo $branch['status']; ?>)
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="investment_type">Investment Type <span>*</span></label>
          <div class="p-plan-choice" id="plan_choice">
          <select name="investment_type" id="investment_type" required>
            <option value="">Select Type</option>
            <?php foreach ($investment_plans as $name => $plan): ?>
              <option value="<?php echo html_escape($name); ?>"><?php echo html_escape($plan['category'] . ' — ' . $name); ?></option>
            <?php endforeach; ?>
          </select>
          </div>
        </div>
        <div class="form-group" id="period_group">
          <label for="investment_period">Investment Period <span>*</span></label>
          <select name="investment_period" id="investment_period" required><option value="">Select Period</option></select>
          <input id="custom_period" name="investment_period" type="text" maxlength="255" placeholder="Enter the scheme period" hidden disabled>
        </div>
        <div class="form-group">
          <label for="partner_interested_amount" id="amount_label">Interested Amount (BDT) <span>*</span></label>
          <select id="partner_interested_amount" name="interested_amount" required><option value="">Select Amount</option></select>
          <input id="custom_amount" name="interested_amount" type="number" min="0.01" max="9999999999999.99" step="0.01" placeholder="Enter amount in BDT" hidden disabled>
        </div>
        <div class="form-group" id="frequency_group" hidden>
          <label for="deposit_frequency">Deposit / Payment Mode <span>*</span></label>
          <select id="deposit_frequency" name="deposit_frequency" disabled>
            <option value="">Select Mode</option><option value="Monthly">Monthly deposit</option><option value="Custom">Custom amount</option>
          </select>
        </div>
        <div class="form-group" id="risk_group" hidden>
          <label for="risk_percent">Risk Taken <span>*</span></label>
          <select id="risk_percent" name="risk_percent" disabled>
            <option value="">Select Risk</option><option value="25">25%</option><option value="50">50%</option><option value="100">100%</option>
          </select>
        </div>
        <div class="form-group" id="scheme_group" hidden>
          <label for="scheme_name">Scheme Name <span>*</span></label>
          <input id="scheme_name" name="scheme_name" type="text" maxlength="255" placeholder="Enter the selected scheme" disabled>
        </div>
        <p id="plan_description" class="full-width" aria-live="polite" style="grid-column:1/-1;font-size:12px;color:#607786;margin:0"></p>
      </div>
      <noscript>Please enable JavaScript to select the investment period and amount for your plan.</noscript>

      <!-- Row 5: Notes -->
      <div class="form-row">
        <div class="form-group full-width">
          <label for="partner_note">Brief Biography / Notes</label>
          <textarea id="partner_note" name="note" placeholder="Tell us about your background and partnership interests..."><?php echo set_value('note'); ?></textarea>
        </div>
      </div>

      <h3 class="p-section-heading"><span>03</span> Account &amp; confirmation</h3>
      <!-- Row 6: Password -->
      <div class="form-row">
        <div class="form-group full-width">
          <label for="partner_password">Account Password <span>*</span></label>
          <input id="partner_password" type="password" minlength="4" maxlength="30" name="password" autocomplete="new-password" required placeholder="Create account password">
        </div>
      </div>

      <!-- Terms Checkbox -->
      <div class="checkbox-group">
        <input type="checkbox" id="tmc_check" name="tmc_accepted" required <?php echo set_checkbox('tmc_accepted', '1'); ?>>
        <label for="tmc_check">
          I have read and agree to the Terms and Conditions carefully. <span>*</span>
        </label>
      </div>

      <button type="submit" class="submit-btn">Submit partnership application <span aria-hidden="true">&rarr;</span></button>
      <p class="p-submit-note">Share your interests so we can explore the right partnership together.</p>
    </form>
</section></div></div></main>

  <style>.partnership-page [hidden]{display:none!important}</style>
  <script src="<?php echo base_url('assets/medimine/investor-registration-picker.js'); ?>"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const plans = <?php echo json_encode($investment_plans, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      const planDetails = <?php echo json_encode($investment_details, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      const requestedType = <?php echo json_encode($selected_investment_type, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      const type = document.getElementById('investment_type');
      if (!type.value && requestedType && Object.prototype.hasOwnProperty.call(plans, requestedType)) type.value = requestedType;
      const picker = window.createInvestmentPicker ? window.createInvestmentPicker(type, plans, planDetails) : null;
      function syncDetails() { if (picker) picker.sync(); }
      const period = document.getElementById('investment_period');
      const customPeriod = document.getElementById('custom_period');
      const amount = document.getElementById('partner_interested_amount');
      const customAmount = document.getElementById('custom_amount');
      const frequency = document.getElementById('deposit_frequency');
      const risk = document.getElementById('risk_percent');
      const scheme = document.getElementById('scheme_name');
      function activate(control, active) {
        control.hidden = !active;
        control.disabled = !active;
        control.required = active;
        if (!active) control.value = '';
      }
      function fill(control, values, placeholder, label) {
        control.replaceChildren(new Option(placeholder, ''));
        values.forEach(value => control.add(new Option(label ? label(value) : value, value)));
        if (values.length === 1) control.value = values[0];
      }
      function update(reset) {
        const plan = plans[type.value];
        syncDetails();
        if (reset) {
          frequency.value = ''; risk.value = ''; scheme.value = ''; customAmount.value = ''; customPeriod.value = '';
        }
        const flexible = !!(plan && plan.flexible);
        document.getElementById('frequency_group').hidden = !flexible;
        activate(frequency, flexible);
        const isScheme = !!(plan && plan.scheme);
        activate(period, !isScheme);
        activate(customPeriod, isScheme);
        if (!isScheme) fill(period, plan ? plan.periods : [], 'Select Period');
        document.getElementById('scheme_group').hidden = !isScheme;
        activate(scheme, isScheme);
        const hasRisk = !!(plan && plan.risk);
        document.getElementById('risk_group').hidden = !hasRisk;
        activate(risk, hasRisk);
        const custom = !!(plan && (isScheme || !plan.amounts.length || (flexible && frequency.value === 'Custom')));
        activate(amount, !custom);
        activate(customAmount, custom);
        document.getElementById('amount_label').htmlFor = custom ? 'custom_amount' : 'partner_interested_amount';
        document.querySelector('#period_group label').htmlFor = isScheme ? 'custom_period' : 'investment_period';
        if (!custom) fill(amount, plan ? plan.amounts : [], 'Select Amount', value => value >= 100000 ? (value / 100000) + ' Lakh' : value.toLocaleString('en-US') + ' BDT');
        const monthly = plan && (plan.frequency === 'Monthly' || (flexible && frequency.value === 'Monthly'));
        document.getElementById('amount_label').innerHTML = (monthly ? 'Monthly Deposit (BDT)' : 'Interested Amount (BDT)') + ' <span>*</span>';
        const notes = {
          'Advanced health deposit': 'Monthly deposit or custom amount. Cash out anytime for a health need.',
          'Social responsibility payment': 'Treatment for a person selected by you, on request or with permission.',
          'As per scheme': 'Enter the selected scheme, its period and amount.'
        };
        document.getElementById('plan_description').textContent = notes[type.value] || (plan && plan.category === 'Permanent asset' ? 'Permanent asset participation at the stated plan amount.' : '');
      }
      type.addEventListener('change', () => update(true));
      frequency.addEventListener('change', () => update(false));
      window.addEventListener('pageshow', syncDetails);
      update(false);
    });
  </script>
