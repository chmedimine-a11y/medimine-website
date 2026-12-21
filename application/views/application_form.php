<style>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    body {
      background-color: #ffffff;
      color: #333333;
      padding-bottom: 60px;
    }
    .container {
      max-width: 900px;
      margin: 40px auto 0 auto;
      padding: 0 20px;
    }
    .title {
      font-size: 36px;
      font-weight: 700;
      color: #4a5568;
      margin-bottom: 15px;
    }
    .subtitle {
      color: #718096;
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 40px;
    }
    .form-row {
      display: flex;
      gap: 20px;
      margin-bottom: 25px;
    }
    .form-group {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }
    .form-group.full-width {
      flex: none;
      width: 100%;
    }
    .form-group.phone-group {
      position: relative;
    }
    label {
      font-size: 14px;
      font-weight: 700;
      color: #4a5568;
      margin-bottom: 8px;
    }
    label span {
      color: #e53e3e;
    }
    input[type="text"], 
    input[type="email"], 
    input[type="password"], 
    input[type="number"], 
    input[type="date"], 
    select, 
    textarea {
      width: 100%;
      height: 44px;
      padding: 10px 14px;
      background-color: #f7fafc;
      border: 1px solid #cbd5e0;
      border-radius: 4px;
      font-size: 14px;
      color: #2d3748;
      outline: none;
      transition: border-color 0.2s;
    }
    input:focus, select:focus, textarea:focus {
      border-color: #1eb9c9;
      background-color: #ffffff;
    }
    textarea {
      height: auto;
      resize: vertical;
      min-height: 100px;
    }
    .whatsapp-checkbox-group {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 8px;
      padding: 8px 12px;
      background-color: #f0fdf4;
      border: 1px solid #86efac;
      border-radius: 4px;
    }
    .whatsapp-checkbox-group input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #25D366;
      flex-shrink: 0;
    }
    .whatsapp-checkbox-group label {
      margin-bottom: 0;
      font-weight: 500;
      color: #065f46;
      font-size: 14px;
      cursor: pointer;
    }
    .whatsapp-checkbox-group .whatsapp-icon {
      color: #25D366;
      font-weight: 700;
      font-size: 16px;
    }
    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 25px;
    }
    .checkbox-group input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #1eb9c9;
      flex-shrink: 0;
    }
    .checkbox-group label {
      margin-bottom: 0;
      font-weight: 400;
      color: #4a5568;
      font-size: 14px;
      cursor: pointer;
    }
    .submit-btn {
      background-color: #1eb9c9;
      color: #ffffff;
      border: none;
      padding: 14px 40px;
      font-size: 16px;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
    }
    .submit-btn:hover {
      background-color: #179ca9;
    }
    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 4px;
      border-left: 4px solid transparent;
    }
    .alert-danger {
      background-color: #fed7d7;
      color: #9b2c2c;
      border-left-color: #e53e3e;
    }
    .alert-success {
      background-color: #c6f6d5;
      color: #22543d;
      border-left-color: #38a169;
    }

    @media (max-width: 768px) {
      .container { margin-top: 20px; }
      .title { font-size: 26px; }
      .form-row {
        flex-direction: column;
        gap: 15px;
        margin-bottom: 15px;
      }
      .submit-btn { width: 100%; }
    }



.
  </style>

  <div class="container">
    <h1 class="title" style="text-align: center;">Sign Up as an Institutional Investor</h1>
    <p class="subtitle">
      Become part of a dynamic community of investors supporting high-potential startups. Submit your details through this listing form and explore opportunities to invest in innovative ventures.
    </p>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error')); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success')); ?></div>
    <?php endif; ?>

    <form id="investorForm" action="<?php echo site_url('Apply_for_investment/submit'); ?>" method="POST">
      <input type="hidden" name="role_id" value="27">

      <!-- Row 1: Branch, Name, Email, Contact -->
      <div class="form-row">
        <div class="form-group">
          <label>Hospital Branch <span>*</span></label>
          <select name="hospital_branch_id" required>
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
          <label>Your Name <span>*</span></label>
          <input type="text" name="name" required placeholder="Full name" value="<?php echo set_value('name'); ?>">
        </div>
        <div class="form-group">
          <label>Email Address <span>*</span></label>
          <input type="email" name="email" required placeholder="Email address" value="<?php echo set_value('email'); ?>">
        </div>
        <div class="form-group phone-group">
          <label>Phone Number <span>*</span></label>
          <input type="text" name="contact_no" required placeholder="Contact number" value="<?php echo set_value('contact_no'); ?>">
          
          <!-- WhatsApp Status Checkbox -->
          <div class="whatsapp-checkbox-group">
            <span class="whatsapp-icon">💬</span>
            <input type="checkbox" id="whatsapp_status" name="whatsapp_status" value="Yes" <?php echo set_checkbox('whatsapp_status', 'Yes'); ?>>
            <label for="whatsapp_status">
              This number has <strong>WhatsApp</strong> ✓
            </label>
          </div>
        </div>
      </div>

      <!-- Row 2: Demographics -->
      <div class="form-row">
        <div class="form-group">
          <label>Gender <span>*</span></label>
          <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php echo set_select('gender', 'Male'); ?>>Male</option>
            <option value="Female" <?php echo set_select('gender', 'Female'); ?>>Female</option>
            <option value="Other" <?php echo set_select('gender', 'Other'); ?>>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>Date of Birth</label>
          <input type="date" name="dob" value="<?php echo set_value('dob'); ?>">
        </div>
      </div>

      <!-- Row 3: Addresses -->
      <div class="form-row">
        <div class="form-group">
          <label>Local Address <span>*</span></label>
          <input type="text" name="local_address" required placeholder="City / Operating address" value="<?php echo set_value('local_address'); ?>">
        </div>
        <div class="form-group">
          <label>Permanent Address <span>*</span></label>
          <input type="text" name="permanent_address" required placeholder="Permanent address" value="<?php echo set_value('permanent_address'); ?>">
        </div>
      </div>

      <!-- Row 4: Investment Profile -->
      <div class="form-row">
        <div class="form-group">
          <label>Investment Type <span>*</span></label>
          <select name="investment_type" id="investment_type" required>
            <option value="">Select Type</option>
            <option value="Angel Investment" <?php echo set_select('investment_type', 'Angel Investment'); ?>>Angel Investment</option>
            <option value="Venture Capital" <?php echo set_select('investment_type', 'Venture Capital'); ?>>Venture Capital</option>
            <option value="Private Equity" <?php echo set_select('investment_type', 'Private Equity'); ?>>Private Equity</option>
            <option value="Profit Sharing" <?php echo set_select('investment_type', 'Profit Sharing'); ?>>Profit Sharing</option>
            <option value="Equity Ownership" <?php echo set_select('investment_type', 'Equity Ownership'); ?>>Equity / Ownership</option>
            <option value="Partnership Investment" <?php echo set_select('investment_type', 'Partnership Investment'); ?>>Partnership Investment</option>
            <option value="Joint Venture" <?php echo set_select('investment_type', 'Joint Venture'); ?>>Joint Venture</option>
            <option value="Debt Investment" <?php echo set_select('investment_type', 'Debt Investment'); ?>>Debt Investment</option>
            <option value="Convertible Investment" <?php echo set_select('investment_type', 'Convertible Investment'); ?>>Convertible Investment</option>
            <option value="Revenue Sharing" <?php echo set_select('investment_type', 'Revenue Sharing'); ?>>Revenue Sharing</option>
            <option value="Silent Partnership" <?php echo set_select('investment_type', 'Silent Partnership'); ?>>Silent Partnership</option>
            <option value="Strategic Investment" <?php echo set_select('investment_type', 'Strategic Investment'); ?>>Strategic Investment</option>
            <option value="Project Based Investment" <?php echo set_select('investment_type', 'Project Based Investment'); ?>>Project Based Investment</option>
            <option value="Other" <?php echo set_select('investment_type', 'Other'); ?>>Other</option>
          </select>
        </div>

        <div class="form-group" id="period_group">
          <label>Investment Period <span>*</span></label>
          <select name="investment_period" id="investment_period" required>
            <option value="">Select Period</option>
            <option value="1 Year" <?php echo set_select('investment_period', '1 Year'); ?>>1 Year</option>
            <option value="2 Years" <?php echo set_select('investment_period', '2 Years'); ?>>2 Years</option>
            <option value="3 Years" <?php echo set_select('investment_period', '3 Years'); ?>>3 Years</option>
            <option value="4 Years" <?php echo set_select('investment_period', '4 Years'); ?>>4 Years</option>
            <option value="5 Years" <?php echo set_select('investment_period', '5 Years'); ?>>5 Years</option>
            <option value="6 Years" <?php echo set_select('investment_period', '6 Years'); ?>>6 Years</option>
            <option value="7 Years" <?php echo set_select('investment_period', '7 Years'); ?>>7 Years</option>
            <option value="8 Years" <?php echo set_select('investment_period', '8 Years'); ?>>8 Years</option>
            <option value="9 Years" <?php echo set_select('investment_period', '9 Years'); ?>>9 Years</option>
            <option value="10 Years" <?php echo set_select('investment_period', '10 Years'); ?>>10 Years</option>
          </select>
        </div>

        <div class="form-group">
          <label>Interested Amount <span>*</span></label>
          <select name="interested_amount" required>
            <option value="">Select Amount</option>
            <option value="1-5 Lakh" <?php echo set_select('interested_amount', '1-5 Lakh'); ?>>1 - 5 Lakh</option>
            <option value="5-10 Lakh" <?php echo set_select('interested_amount', '5-10 Lakh'); ?>>5 - 10 Lakh</option>
            <option value="10-20 Lakh" <?php echo set_select('interested_amount', '10-20 Lakh'); ?>>10 - 20 Lakh</option>
            <option value="20-30 Lakh" <?php echo set_select('interested_amount', '20-30 Lakh'); ?>>20 - 30 Lakh</option>
            <option value="30-50 Lakh" <?php echo set_select('interested_amount', '30-50 Lakh'); ?>>30 - 50 Lakh</option>
            <option value="50-95 Lakh" <?php echo set_select('interested_amount', '50-95 Lakh'); ?>>50 - 95 Lakh</option>
          </select>
        </div>
      </div>

      <!-- Row 5: Notes -->
      <div class="form-row">
        <div class="form-group full-width">
          <label>Brief Biography / Notes</label>
          <textarea name="note" placeholder="Share background details or notes..."><?php echo set_value('note'); ?></textarea>
        </div>
      </div>

      <!-- Row 6: Password -->
      <div class="form-row">
        <div class="form-group full-width">
          <label>Account Password <span>*</span></label>
          <input type="password" name="password" required placeholder="Create account password (minimum 6 characters)">
        </div>
      </div>

      <!-- Terms Checkbox -->
      <div class="checkbox-group">
        <input type="checkbox" id="tmc_check" name="tmc_accepted" required <?php echo set_checkbox('tmc_accepted', '1'); ?>>
        <label for="tmc_check">
          I have read and agree to the Terms and Conditions carefully. <span>*</span>
        </label>
      </div>

      <button type="submit" class="submit-btn">Submit Application</button>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const investmentTypeSelect = document.getElementById('investment_type');
      const periodGroup = document.getElementById('period_group');
      const periodSelect = document.getElementById('investment_period');

      // Initial check
      if (investmentTypeSelect.value === 'Equity Ownership') {
        periodGroup.style.display = 'none';
        periodSelect.removeAttribute('required');
      }

      investmentTypeSelect.addEventListener('change', function() {
        if (this.value === 'Equity Ownership') {
          periodGroup.style.display = 'none';
          periodSelect.removeAttribute('required');
          periodSelect.value = '';
        } else {
          periodGroup.style.display = 'flex';
          periodSelect.setAttribute('required', 'required');
        }
      });
    });
  </script>
