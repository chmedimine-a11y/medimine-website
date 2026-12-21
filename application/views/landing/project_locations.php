<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php foreach (array('arshinagar' => 'Arshinagar', 'khulna' => 'Khulna', 'rajshahi' => 'Rajshahi') as $region => $city): ?>
<details class="mm-dropdown mm-project-location">
  <summary><?php echo html_escape($city); ?><span aria-hidden="true">▾</span></summary>
  <div class="mm-dropdown-panel mm-project-submenu">
    <a href="<?php echo site_url('workflow') . '/' . $region . '-diagnostic-centre'; ?>">Medimine, <?php echo html_escape($city); ?> (GP Based Diagnostic Centre)</a>
    <a href="<?php echo site_url('workflow') . '/' . $region . '-gp-1'; ?>">Medimine GP Health Point (<?php echo html_escape($city); ?>-1)</a>
    <a href="<?php echo site_url('workflow') . '/' . $region . '-gp-2'; ?>">Medimine GP Health Point (<?php echo html_escape($city); ?>-2)</a>
  </div>
</details>
<?php endforeach; ?>
