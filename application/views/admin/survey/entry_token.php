<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Token Number Management</title>
  <!-- Font Awesome Icons -->
  
  <style>
    /* Scoped Container to avoid global styling collisions */
    .token-mgmt-scope * {
      box-sizing: border-box;
    }
    
    .token-mgmt-scope .content-wrapper {
      max-width: 1440px;
      margin: 0 auto;
    }
    
    /* cards */
    .token-mgmt-scope .card {
      background: #ffffff;
      border: 1px solid #d8e0ea;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(0, 20, 40, 0.04);
      margin-bottom: 2rem;
      transition: box-shadow 0.2s;
    }
    .token-mgmt-scope .card-header {
      background: #f7faff;
      border-bottom: 1px solid #e4ebf3;
      padding: 1rem 1.5rem;
      border-radius: 1rem 1rem 0 0;
    }
    .token-mgmt-scope .card-header h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin: 0;
      color: #0a2942;
      letter-spacing: -0.01em;
    }
    .token-mgmt-scope .card-header h3 i {
      margin-right: 0.6rem;
      color: #1a5a8c;
    }
    .token-mgmt-scope .card-body {
      padding: 1.8rem 1.8rem 2rem;
    }
    .token-mgmt-scope .card-footer {
      background: #f9fcff;
      border-top: 1px solid #e4ebf3;
      padding: 0.9rem 1.5rem;
      border-radius: 0 0 1rem 1rem;
    }

    /* FORM - LARGER, VISIBILITY BOOST */
    .token-mgmt-scope .form-group {
      margin-bottom: 1.6rem;
    }
    .token-mgmt-scope .form-group label {
      display: block;
      font-weight: 600;
      font-size: 1.2rem;
      color: #1a3a5e;
      margin-bottom: 0.4rem;
      letter-spacing: 0.01em;
    }
    .token-mgmt-scope .form-control {
      display: block;
      width: 100%;
      padding: 0.85rem 1rem;
      font-size: 1.25rem;
      font-weight: 500;
      line-height: 1.5;
      color: #0b2b44;
      background: #ffffff;
      border: 2px solid #cfdae8;
      border-radius: 0.65rem;
      transition: border 0.15s, box-shadow 0.15s;
      height: auto;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.01);
    }
    .token-mgmt-scope .form-control:focus {
      border-color: #1f6ea8;
      outline: 0;
      box-shadow: 0 0 0 4px rgba(28, 110, 180, 0.15);
    }
    .token-mgmt-scope .form-control[readonly] {
      background: #eef3f9;
      color: #1b3a5a;
      font-weight: 500;
      border-color: #d3deec;
    }

    /* Buttons - large & clear */
    .token-mgmt-scope .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 1.2rem;
      padding: 0.8rem 1.5rem;
      border-radius: 0.7rem;
      border: 1px solid transparent;
      transition: all 0.15s;
      gap: 0.4rem;
      letter-spacing: 0.02em;
    }
    .token-mgmt-scope .btn-block {
      width: 100%;
      display: flex;
    }
    .token-mgmt-scope .btn-success {
      background: #1a754a;
      border-color: #13663d;
      color: #fff;
    }
    .token-mgmt-scope .btn-success:hover {
      background: #14633f;
      border-color: #0f5534;
      transform: translateY(-1px);
      box-shadow: 0 6px 14px rgba(22, 120, 70, 0.25);
    }
    .token-mgmt-scope .btn-warning {
      background: #c96d0b;
      border-color: #b05d08;
      color: #fff;
    }
    .token-mgmt-scope .btn-warning:hover {
      background: #b45f0a;
      border-color: #9b5007;
      box-shadow: 0 6px 14px rgba(201, 109, 11, 0.25);
    }
    .token-mgmt-scope .btn-danger {
      background: #c92a2a;
      border-color: #b11f1f;
      color: #fff;
    }
    .token-mgmt-scope .btn-danger:hover {
      background: #b11f1f;
      border-color: #9a1a1a;
    }
    .token-mgmt-scope .btn-secondary {
      background: #5b6f87;
      border-color: #4f637b;
      color: #fff;
    }
    .token-mgmt-scope .btn-secondary:hover {
      background: #4f637b;
      border-color: #43566d;
    }
    .token-mgmt-scope .btn i {
      font-size: 1.2rem;
    }

    /* badge */
    .token-mgmt-scope .badge-info {
      background: #1f5680;
      color: white;
      font-weight: 500;
      padding: 0.4rem 0.9rem;
      font-size: 0.8rem;
      border-radius: 30px;
    }

    /* ----- SCROLLABLE TABLE WRAPPER (mouse wheel) ----- */
    .token-mgmt-scope .table-scroll-wrapper {
      max-height: 680px;           /* fixed height -> scroll on overflow */
      overflow-y: auto;
      overflow-x: auto;
      display: block;
      width: 100%;
      border-radius: 0.5rem;
      scroll-behavior: smooth;
    }
    .token-mgmt-scope .table-scroll-wrapper::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    .token-mgmt-scope .table-scroll-wrapper::-webkit-scrollbar-track {
      background: #e8eef6;
      border-radius: 10px;
    }
    .token-mgmt-scope .table-scroll-wrapper::-webkit-scrollbar-thumb {
      background: #b0c6dd;
      border-radius: 10px;
    }
    .token-mgmt-scope .table-scroll-wrapper::-webkit-scrollbar-thumb:hover {
      background: #8fa8c5;
    }

    /* TABLE - LARGER, CLEAR, VISIBLE */
    .token-mgmt-scope .table {
      width: 100%;
      border-collapse: collapse;
      font-size: 1.25rem;
      margin-bottom: 0;
      background: white;
    }
    .token-mgmt-scope .table thead th {
      background: #1d324b !important;
      color: #ffffff !important;
      font-weight: 600;
      padding: 1rem 0.9rem;
      font-size: 1.1rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      border-bottom: 2px solid #2b405b;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .token-mgmt-scope .table td {
      padding: 1rem 0.9rem;
      vertical-align: middle;
      font-size: 1.15rem;
      border-bottom: 1px solid #e2ebf5;
      background-color: #ffffff;
    }
    .token-mgmt-scope .table-hover tbody tr:hover td {
      background-color: #f2f9ff;
    }
    .token-mgmt-scope .table .badge {
      font-size: 1rem;
      padding: 0.4rem 1rem;
    }
    .token-mgmt-scope .table strong {
      font-weight: 700;
      color: #0b2a45;
    }
    .token-mgmt-scope .table .btn-sm {
      padding: 0.5rem 1rem;
      font-size: 1.1rem;
      border-radius: 0.5rem;
      min-width: 3rem;
    }
    .token-mgmt-scope .table .btn-sm i {
      font-size: 1.1rem;
    }

    /* pagination */
    .token-mgmt-scope .pagination {
      margin: 0;
      flex-wrap: wrap;
    }
    .token-mgmt-scope .pagination > li > a, 
    .token-mgmt-scope .pagination > li > span {
      font-size: 1rem;
      padding: 0.5rem 1rem;
      border-radius: 0.4rem;
      margin: 0 0.15rem;
      color: #1f4a72;
      background: #fff;
      border: 1px solid #d3deec;
    }
    .token-mgmt-scope .pagination > .active > a {
      background: #1f5680;
      border-color: #1a476a;
      color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .token-mgmt-scope .form-group label { font-size: 1.1rem; }
      .token-mgmt-scope .form-control { font-size: 1.1rem; }
      .token-mgmt-scope .table { font-size: 1rem; }
      .token-mgmt-scope .table td { font-size: 0.95rem; padding: 0.6rem; }
      .token-mgmt-scope .table thead th { font-size: 0.9rem; }
    }

    /* cancel button */
    .token-mgmt-scope #cancel_btn {
      font-size: 1.1rem;
    }
    /* remove extra padding from card-body when using scroll wrapper */
    .token-mgmt-scope .card-body.table-responsive {
      padding: 0 !important;
      background: transparent;
    }

    /* Apple-Style Toast Popup CSS */
    .apple-toast-container {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%) translateY(-120%);
      z-index: 99999;
      opacity: 0;
      transition: all 0.45s cubic-bezier(0.16, 1, 0.3, 1);
      pointer-events: none;
    }

    .apple-toast-container.show {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
      pointer-events: auto;
    }

    .apple-toast {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 300px;
      max-width: 90vw;
      padding: 12px 20px;
      background: /* Light green */
rgba(220, 255, 220, 0.85);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 99px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.6);
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, sans-serif;
    }

    .apple-toast-icon {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 14px;
      flex-shrink: 0;
    }

    .apple-toast-success .apple-toast-icon {
      background: #34c759;
      box-shadow: 0 2px 8px rgba(52, 199, 89, 0.35);
    }

    .apple-toast-error .apple-toast-icon {
      background: #ff3b30;
      box-shadow: 0 2px 8px rgba(255, 59, 48, 0.35);
    }

    .apple-toast-content {
      font-size: 0.95rem;
      font-weight: 600;
      color: #1c1c1e;
      letter-spacing: -0.01em;
    }
  </style>
</head>
<body class="token-mgmt-scope">

<!-- iOS-Style Apple Notification Popup (Displays for 2 seconds) -->
<?php if($this->session->flashdata('success') || $this->session->flashdata('error')): 
  $is_success = (bool)$this->session->flashdata('success');
  $message = $is_success ? $this->session->flashdata('success') : $this->session->flashdata('error');
?>
  <div id="appleToast" class="apple-toast-container">
    <div class="apple-toast <?= $is_success ? 'apple-toast-success' : 'apple-toast-error'; ?>">
      <div class="apple-toast-icon">
        <i class="fas <?= $is_success ? 'fa-check' : 'fa-exclamation-triangle'; ?>"></i>
      </div>
      <div class="apple-toast-content">
        <?= $message; ?>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var toast = document.getElementById('appleToast');
      if (toast) {
        setTimeout(function() {
          toast.classList.add('show');
        }, 100);

        setTimeout(function() {
          toast.classList.remove('show');
        }, 2100); 
      }
    });
  </script>
<?php endif; ?>

<div class="content-wrapper">
  <section class="content">
    <div class="row">
      <!-- Left Form Box -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h6 id="form_title"><i class="fas fa-plus-circle"></i> Entry Token Code</h6>
          </div>
          <div class="card-body">
            <?= form_open('admin/Token_Number/save', ['id' => 'token_form']); ?>
            <input type="hidden" name="id" id="token_id" value="">

            <div class="form-group">
              <input type="hidden" class="form-control" value="<?= $current_staff['full_name']; ?> (ID: <?= $current_staff['id']; ?>)" readonly style="background:#eef3f9; font-weight:500;">
            </div>

            <div class="form-group">
              <label><i class="fas fa-hashtag mr-2" style="color:#1f6ea8;"></i> Token Number</label>
              <input type="text" name="token_number" id="token_number" class="form-control" placeholder="e.g. TKN-1001" required>
            </div>

            <div class="form-group">
              <!-- less amount hidden -->
              <input type="hidden" name="less_amount" id="less_amount" class="form-control" value="100">
            </div>

            <div class="form-group">
              <label><i class="fas fa-calendar-day mr-2" style="color:#1f6ea8;"></i> Date Issued</label>
              <input type="date" name="date_issued" id="date_issued" class="form-control" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <button type="submit" class="btn btn-success btn-block" id="submit_btn">
              <i class="fas fa-check-circle"></i> Save Token
            </button>
            <button type="button" class="btn btn-secondary btn-block mt-3" id="cancel_btn" style="display:none;" onclick="resetForm()">
              <i class="fas fa-undo-alt"></i> Cancel Edit
            </button>
            <?= form_close(); ?>
          </div>
        </div>
      </div>

      <!-- Right History Table - SCROLLABLE with mouse wheel -->
      <div class="col-md-8">
        <div class="card">
         
          <div class="card-body table-responsive">
            <div class="table-scroll-wrapper" id="scrollTableWrapper">
              <table class="table table-hover table-bordered">
                <thead>
                  <tr>
                    <th style="background-color:black;color: white;">#</th>
                    <th style="background-color:black;color: white;">Token Number</th>
                    <th style="background-color:black;color: white;">Less Amount</th>
                    <th style="background-color:black;color: white;">Date Issued</th>
                    <th style="background-color:black;color: white;">Entered By</th>
                    <th style="background-color:black;color: white;">Created At</th>
                    <th class="text-center" style="background-color:black;color: white;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(!empty($tokens)): foreach($tokens as $idx => $row): ?>
                    <tr>
                      <td><strong><?= $offset + $idx + 1; ?></strong></td>
                      <td><strong><?= $row['token_number']; ?></strong></td>
                      <td><?= $row['less_amount']; ?></td>
                      <td><?= $row['date_issued']; ?></td>
                      <td>
                        <span class="">
                          <?= $row['staff_name']; ?> (ID: <?= $row['created_by']; ?>)
                        </span>
                      </td>
                      <td><?= $row['created_at']; ?></td>
                      <td class="text-center" style="white-space: nowrap;">
                        <button class="btn btn-sm btn-warning" onclick="editToken('<?= $row['id']; ?>', '<?= addslashes($row['token_number']); ?>', '<?= addslashes($row['less_amount']); ?>', '<?= $row['date_issued']; ?>')">
                          <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= site_url('admin/Token_Number/delete/'.$row['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this token?');">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center text-muted" style="font-size:1.1rem; padding:2rem;">No token records found.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
          <!-- Pagination -->
          <?php if(!empty($pagination)): ?>
            <div class="card-footer clearfix">
              <?= $pagination; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- jQuery & Bootstrap (required for JS) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editToken(id, token, lessAmount, date) {
    $('#token_id').val(id);
    $('#token_number').val(token);
    $('#less_amount').val(lessAmount);
    $('#date_issued').val(date);

    $('#form_title').html('<i class="fas fa-edit mr-2"></i>Update Token Code');
    $('#submit_btn').removeClass('btn-success').addClass('btn-warning').html('<i class="fas fa-sync mr-1"></i> Update Token');
    $('#cancel_btn').show();
}

function resetForm() {
    $('#token_id').val('');
    $('#token_form')[0].reset();
    // reset date to today
    $('#date_issued').val('<?= date('Y-m-d'); ?>');
    $('#form_title').html('<i class="fas fa-plus-circle mr-2"></i>Entry Token Code');
    $('#submit_btn').removeClass('btn-warning').addClass('btn-success').html('<i class="fas fa-check-circle mr-1"></i> Save Token');
    $('#cancel_btn').hide();
}

// ensure scroll wrapper gets mouse wheel events natively
$(document).ready(function() {
    console.log('✅ Scrollable table ready. Use mouse wheel over the table.');
});
</script>
</body>
</html>