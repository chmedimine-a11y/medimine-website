<style>
.partnership-page{--p-navy:#123d52;--p-teal:#087f8c;--p-muted:#607786;background:#f3f8fa;color:var(--p-navy);padding:40px 24px 72px;font-family:Inter,sans-serif;line-height:1.6}
.partnership-page *{box-sizing:border-box}
.partnership-inner{max-width:1160px;margin:auto}
.p-breadcrumb{display:flex;gap:10px;align-items:center;font-size:12px;color:#526d7c;margin-bottom:24px}
.p-breadcrumb a:hover{text-decoration:underline}
.p-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:1.55fr 1fr;gap:40px;align-items:center;background:#123d52;border-radius:24px;padding:52px;color:white;margin-bottom:36px}
.p-eyebrow{font-size:11px;letter-spacing:2px;font-weight:700;text-transform:uppercase;color:#9ee2dc;margin-bottom:18px;display:flex;align-items:center;gap:10px}
.p-eyebrow:before{content:'';width:24px;height:2px;background:#60d0ca}
.p-hero h1{font-size:clamp(32px,4.4vw,52px);letter-spacing:-1.8px;line-height:1.1;font-weight:700;margin:0 0 22px;color:white;text-align:left}
.p-hero h1 span{color:#a7e7de}
.p-hero p{font-size:15px;line-height:1.8;color:#d3e5ec;max-width:520px;margin:0 0 26px}
.p-hero-actions{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
.p-cta{display:inline-flex;align-items:center;gap:22px;border-radius:9px;padding:13px 20px;background:#afe9df;color:#123d52;font-size:13px;font-weight:700;transition:background .2s}
.p-cta:hover{background:#d6f5ef}
.p-secondary{color:#d8e9ed;font-size:12px;text-decoration:underline;text-underline-offset:4px}
.p-art{position:relative;min-height:230px;display:grid;place-items:center}
.p-orbit{position:absolute;width:240px;height:240px;border:1px solid #ffffff24;border-radius:50%;box-shadow:0 0 0 32px #ffffff06,0 0 0 64px #ffffff04}
.p-symbol{position:relative;width:98px;height:98px;display:grid;place-items:center;border-radius:24px;background:#ffffff12;border:1px solid #ffffff30;color:#ace8df;font-size:40px;transform:rotate(-8deg)}
.p-symbol i{transform:rotate(8deg)}
.p-art-label{position:absolute;bottom:4px;left:50%;transform:translateX(-50%);white-space:nowrap;background:#204d60;border:1px solid #ffffff25;border-radius:25px;padding:9px 16px;font-size:11px;color:#e5f6f3;letter-spacing:.3px}
.p-layout{display:grid;grid-template-columns:280px minmax(0,1fr);gap:30px;align-items:start}
.p-sidebar{padding:12px 3px}
.p-sidebar h2{font-size:23px;letter-spacing:-.6px;line-height:1.3;margin:0 0 14px;color:var(--p-navy)}
.p-sidebar>p{font-size:13px;color:var(--p-muted);margin:0 0 24px}
.p-feature{display:flex;gap:12px;margin-bottom:22px}
.p-feature-icon{flex:0 0 36px;height:36px;display:grid;place-items:center;border:1px solid #cce3e5;border-radius:10px;background:#e6f3f2;color:var(--p-teal);font-size:14px}
.p-feature h3{font-size:13px;margin:0 0 3px;color:var(--p-navy);font-weight:700}
.p-feature p{font-size:12px;line-height:1.65;color:var(--p-muted);margin:0}
.p-side-note{margin-top:28px;border-top:1px solid #d6e5ea;padding-top:22px;font-size:12px;color:var(--p-muted)}
.p-side-note a{display:block;color:var(--p-teal);font-weight:600;margin-top:9px}
.p-form-card{background:white;border:1px solid #dce8ed;border-radius:18px;padding:32px;box-shadow:0 12px 40px #123d5206;min-width:0;scroll-margin-top:100px}
.p-form-top{display:flex;gap:12px;justify-content:space-between;align-items:start;padding-bottom:24px;border-bottom:1px solid #e4eef2;margin-bottom:26px}
.p-form-top h2{font-size:24px;letter-spacing:-.6px;margin:0 0 6px;line-height:1.3;color:var(--p-navy)}
.p-form-top p{font-size:12px;color:var(--p-muted);margin:0}
.p-form-badge{border:1px solid #cfe6e3;background:#f1faf7;border-radius:20px;color:#25786d;white-space:nowrap;font-size:10px;padding:5px 9px;display:flex;gap:5px;align-items:center}
.p-section-heading{display:flex;align-items:center;gap:10px;margin:26px 0 18px;font-size:15px;color:var(--p-navy);font-weight:700}
.p-section-heading span{display:grid;place-items:center;flex:0 0 25px;height:25px;background:#edf5f8;color:#457184;border-radius:7px;font-size:11px;font-weight:700}
.partnership-page .form-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin:0 0 18px}
.partnership-page .form-group{display:flex;flex-direction:column;min-width:0;gap:7px;margin:0;padding:0}
.partnership-page .form-group.full-width{grid-column:1/-1}
.partnership-page .form-group>label{font-size:12px;font-weight:600;color:#314f60;margin:0}
.partnership-page label span{color:#ba4550}
.partnership-page input:not([type=checkbox]),.partnership-page select,.partnership-page textarea{width:100%;max-width:100%;min-height:46px;border:1px solid #d3e1e7;border-radius:8px;background:#fcfdfe;padding:11px 12px;font-size:13px;line-height:1.5;color:#234758;font-family:inherit;transition:border-color .2s,box-shadow .2s}
.partnership-page input::placeholder,.partnership-page textarea::placeholder{color:#7e919d;font-size:12px}
.partnership-page input:focus,.partnership-page select:focus,.partnership-page textarea:focus{outline:0;border-color:#178b96;box-shadow:0 0 0 3px #178b961b;background:white}
.partnership-page textarea{min-height:105px;resize:vertical}
.partnership-page input[type=checkbox]{width:17px;height:17px;min-height:17px;accent-color:#087f8c;flex-shrink:0;margin:2px 0 0}
.partnership-page .whatsapp-checkbox-group{display:flex;align-items:center;gap:8px;padding:0;border:0;background:transparent;margin:3px 0 0;border-radius:0}
.partnership-page .whatsapp-checkbox-group label{font-size:11px;color:#567382;font-weight:400;cursor:pointer}
.partnership-page .whatsapp-icon{display:none}
.partnership-page .checkbox-group{display:flex;align-items:start;gap:10px;padding:17px;background:#f4f8fa;border:1px solid #e0ebef;border-radius:9px;margin:24px 0 18px}
.partnership-page .checkbox-group label{font-size:12px;color:#506c7b;line-height:1.7;cursor:pointer}
.partnership-page .submit-btn{width:100%;display:flex;justify-content:center;align-items:center;gap:14px;min-height:49px;padding:13px 20px;border:0;border-radius:9px;background:#087f8c;color:white;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:background .2s,box-shadow .2s}
.partnership-page .submit-btn:hover{background:#066b76;box-shadow:0 5px 15px #087f8c20}
.partnership-page a:focus-visible,.partnership-page button:focus-visible{outline:3px solid #54bec5;outline-offset:4px}
.partnership-page .alert{padding:14px;border-radius:8px;margin:0 0 18px;font-size:13px;overflow-wrap:anywhere}
.partnership-page .alert-danger{background:#fff0f0;color:#923c43;border:1px solid #f1d1d4}
.partnership-page .alert-success{background:#eefaf3;color:#286347;border:1px solid #cce8d8}
.p-submit-note{font-size:11px;color:#6a8290;text-align:center;margin:13px 0 0;line-height:1.7}
@media(max-width:1000px){.p-hero{padding:36px;gap:20px}.p-layout{grid-template-columns:220px minmax(0,1fr);gap:24px}.p-form-card{padding:25px}.p-orbit{width:180px;height:180px}.p-art{min-height:200px}}
@media(max-width:760px){.partnership-page{padding:26px 18px 45px}.p-hero{grid-template-columns:1fr;padding:32px 26px;border-radius:18px;margin-bottom:26px}.p-hero h1{font-size:40px}.p-hero p{font-size:14px}.p-art{display:none}.p-layout{grid-template-columns:1fr;gap:24px}.p-sidebar{padding:0}.p-sidebar>p{margin-bottom:18px}.p-feature{margin-bottom:14px}.p-side-note{display:none}.p-form-card{padding:25px}.p-form-top{flex-wrap:wrap}.p-form-top h2{font-size:22px}}
@media(max-width:520px){.partnership-page{padding:22px 14px 40px}.p-hero{padding:30px 23px}.p-hero h1{font-size:36px;letter-spacing:-1.1px}.p-hero-actions{gap:14px}.p-form-card{padding:23px 18px}.partnership-page .form-row{grid-template-columns:1fr;gap:16px;margin-bottom:16px}.p-form-badge{display:none}.p-form-top{padding-bottom:20px;margin-bottom:22px}.p-sidebar h2{font-size:21px}.p-section-heading{margin-top:24px}}
@media(prefers-reduced-motion:reduce){.partnership-page *{transition:none!important}}
</style>
<main class="partnership-page"><div class="partnership-inner">
<nav class="p-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo site_url('frontend'); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">Partnerships</span></nav>
<section class="p-hero" aria-labelledby="partnership-title"><div>
<div class="p-eyebrow">Partner with Medimine</div><h1 id="partnership-title">Better healthcare.<br><span>Built together.</span></h1>
<p>Bring your vision, experience and investment to Medimine. Explore a partnership focused on healthcare and the communities we serve.</p>
<div class="p-hero-actions"><a class="p-cta" href="#partnership-application">Start your application <span aria-hidden="true">&rarr;</span></a><a class="p-secondary" href="<?php echo site_url('projects'); ?>">Explore our projects</a></div></div>
<div class="p-art" aria-hidden="true"><div class="p-orbit"></div><div class="p-symbol"><i class="fa-solid fa-handshake"></i></div><div class="p-art-label">Shared vision. Meaningful impact.</div></div></section>
<div class="p-layout"><aside class="p-sidebar"><h2>A partnership<br>with purpose.</h2><p>Tell us where you would like to contribute and what you hope to build with us.</p>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-solid fa-hospital"></i></div><div><h3>Connect with a branch</h3><p>Choose the hospital branch that aligns with your interests.</p></div></div>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-solid fa-seedling"></i></div><div><h3>Find your fit</h3><p>Share your preferred investment model, amount and timeframe.</p></div></div>
<div class="p-feature"><div class="p-feature-icon" aria-hidden="true"><i class="fa-regular fa-comments"></i></div><div><h3>Start a conversation</h3><p>Introduce yourself and the experience you bring to a partnership.</p></div></div>
<div class="p-side-note">Get to know Medimine before you apply.<a href="<?php echo site_url('page/about-us'); ?>">Learn about us <span aria-hidden="true">&rarr;</span></a></div></aside>
<section class="p-form-card" id="partnership-application" aria-labelledby="application-title"><div class="p-form-top"><div><h2 id="application-title">Partnership application</h2><p>Fields marked <span style="color:#ba4550">*</span> are required.</p></div><span class="p-form-badge"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Expression of interest</span></div>


    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error')); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success')); ?></div>
    <?php endif; ?>

    <form id="investorForm" action="<?php echo site_url('Apply_for_investment/submit'); ?>" method="POST">
      <input type="hidden" name="role_id" value="27">

      <h3 class="p-section-heading"><span>01</span> Your details</h3>
      <!-- Row 1: Branch, Name, Email, Contact -->
      <div class="form-row">
        <div class="form-group">
          <label for="partner_hospital_branch_id">Hospital Branch <span>*</span></label>
          <select id="partner_hospital_branch_id" name="hospital_branch_id" required>
            <option value="">Select Branch</option>
            <?php if(!empty($branches)): ?>
              <?php foreach($branches as $branch): ?>
                <option value="<?php echo $branch['id']; ?>">
                  <?php echo htmlspecialchars($branch['branch_name']); ?> (<?php echo $branch['status']; ?>)
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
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
          <label for="investment_type">Investment Type <span>*</span></label>
          <select name="investment_type" id="investment_type" required>
            <option value="">Select Type</option>
            <?php foreach ($investment_plans as $name => $plan): ?>
              <option value="<?php echo html_escape($name); ?>"><?php echo html_escape($plan['category'] . ' — ' . $name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" id="period_group">
          <label for="investment_period">Investment Period <span>*</span></label>
          <select name="investment_period" id="investment_period" required><option value="">Select Period</option></select>
          <input id="custom_period" name="investment_period" type="text" maxlength="255" placeholder="Enter the scheme period" hidden disabled>
        </div>
        <div class="form-group" id="frequency_group" hidden>
          <label for="deposit_frequency">Deposit / Payment Mode <span>*</span></label>
          <select id="deposit_frequency" name="deposit_frequency" disabled>
            <option value="">Select Mode</option><option value="Monthly">Monthly deposit</option><option value="Custom">Custom amount</option>
          </select>
        </div>
        <div class="form-group">
          <label for="partner_interested_amount" id="amount_label">Interested Amount (BDT) <span>*</span></label>
          <select id="partner_interested_amount" name="interested_amount" required><option value="">Select Amount</option></select>
          <input id="custom_amount" name="interested_amount" type="number" min="0.01" max="9999999999999.99" step="0.01" placeholder="Enter amount in BDT" hidden disabled>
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
          <input id="partner_password" type="password" minlength="15" name="password" autocomplete="new-password" required placeholder="Create account password (minimum 15 characters)">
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
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const plans = <?php echo json_encode($investment_plans, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      const type = document.getElementById('investment_type');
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
      update(false);
    });
  </script>
