<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->config->load('landing');
$landing_links = $this->config->item('landing_links');
?>
<div class="mm-site">
  <div class="mm-preview"><div class="mm-wrap"><span><i></i> Health Asset Ownership (HAO)</span><span><span class="mm-top-contacts"><a href="mailto:info@medimine.com"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg><span>info@medimine.com</span></a><a href="tel:+8801984600800"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3.1 5.2 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L9 11a16 16 0 0 0 4 4l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/></svg><span>+01984-600-800</span></a></span></span></div></div>
  <header class="mm-header"><div class="mm-wrap mm-nav-wrap">
  <a class="mm-brand" href="<?php echo html_escape($landing_links['index.html'] . (strpos($landing_links['index.html'], '#') === false ? '' : '')); ?>" aria-label="Medimine HAO home"><img src="/landing/assets/medimine-logo.png" width="112" height="84" alt="Medimine"></a>
  <button class="mm-menu-toggle" type="button" aria-controls="mm-navigation" aria-expanded="false"><span>Menu</span><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="1.5"/></svg></button>
  <nav id="mm-navigation" class="mm-nav" aria-label="Main navigation"><?php $this->load->view('landing/navigation'); ?></nav>
  <a class="mm-nav-cta" style="visibility:hidden;pointer-events:none" aria-hidden="true" tabindex="-1" href="<?php echo html_escape($landing_links['https://medimine.com.bd/'] . (strpos($landing_links['https://medimine.com.bd/'], '#') === false ? '' : '')); ?>" aria-label="Main website">Main website <span aria-hidden="true">↗</span></a></div></header>
</div>
