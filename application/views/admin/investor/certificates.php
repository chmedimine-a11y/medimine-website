<?php
 defined('BASEPATH') OR exit('No direct script access allowed');
 $certificate_page_path = $history_only ? 'admin/manage_investment/generated_certificates' : 'admin/manage_investment/certificates';
 $page_url = function ($changes = array(), $anchor = '') use ($search, $investor_id, $investor_page, $page, $certificate_page_path, $certificate_status, $branch_id) {
     return base_url($certificate_page_path . '?' . http_build_query(array_merge(array('branch_id'=>$branch_id,'certificate_status'=>$certificate_status, 'search'=>$search, 'investor_id'=>$investor_id, 'investor_page'=>$investor_page, 'page'=>$page), $changes))) . $anchor;
 };
 $pagination = function ($current, $total, $key, $anchor) use ($per_page, $page_url) {
     $pages = max(1, (int) ceil($total / $per_page));
     echo '<nav class="cert-pager" aria-label="' . html_escape($key === 'page' ? 'Certificate pages' : 'Investor pages') . '"><span class="cert-page-info">' . ($total ? (($current-1)*$per_page+1) : 0) . '–' . min($current*$per_page,$total) . ' of ' . (int) $total . '</span><div class="cert-page-links">';
     if ($current > 1) echo '<a href="'.html_escape($page_url(array($key=>$current-1),$anchor)).'">Previous</a>';
     $numbers = array_unique(array_merge(array(1), range(max(1,$current-2),min($pages,$current+2)), array($pages)));
     $last = 0;
     foreach ($numbers as $number) {
         if ($last && $number > $last+1) echo '<span class="cert-ellipsis">…</span>';
         if ($number === (int) $current) echo '<span class="cert-current" aria-current="page">'.$number.'</span>';
         else echo '<a href="'.html_escape($page_url(array($key=>$number),$anchor)).'">'.$number.'</a>';
         $last=$number;
     }
     if ($current < $pages) echo '<a href="'.html_escape($page_url(array($key=>$current+1),$anchor)).'">Next</a>';
     echo '</div></nav>';
 };
?>
<?php if (empty($results_only)): ?>
<style>
.investment-certificates{color:#333}
.investment-certificates .cert-toolbar{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:15px;margin-bottom:20px;background:#fff;border-top:3px solid #3c8dbc;box-shadow:0 1px 1px rgba(0,0,0,.1)}
.investment-certificates .cert-search{display:flex;flex:1;flex-wrap:wrap;align-items:center;gap:10px}
.investment-certificates .cert-search input{flex:1;min-width:200px;max-width:350px}
.investment-certificates .cert-status-filter{width:170px}
.investment-certificates .form-control{height:34px;border:1px solid #aab7c4;border-radius:0;box-shadow:none}
.investment-certificates .form-control:focus{border-color:#3c8dbc}
.investment-certificates .btn{border-radius:3px;font-size:12px;white-space:nowrap}
.investment-certificates .cert-box{background:#fff;border-top:3px solid #3c8dbc;border-radius:3px;margin-bottom:20px;box-shadow:0 1px 1px rgba(0,0,0,.1);scroll-margin-top:70px}
.investment-certificates .cert-table-heading{display:flex;justify-content:space-between;align-items:center;padding:15px;border-bottom:1px solid #f4f4f4;gap:12px}
.investment-certificates h2{font-size:18px;margin:0 0 6px}
.investment-certificates .cert-note{font-size:12px;line-height:1.6;color:#666;margin:0}
.investment-certificates .cert-count{background:#3c8dbc;padding:5px 9px;border-radius:3px;color:#fff;font-size:12px;white-space:nowrap}
.investment-certificates .table{margin-bottom:0}
.investment-certificates .table>thead>tr>th{background:#f5f5f5;color:#444;border-bottom:2px solid #ddd;font-size:12px;padding:12px 15px;white-space:nowrap}
.investment-certificates .table>tbody>tr>td{padding:12px 15px;vertical-align:middle;font-size:13px;border-color:#eee;line-height:1.6}
.investment-certificates .table small{display:block;color:#777;font-size:11px;margin-top:3px}
.investment-certificates .cert-name{font-weight:600;color:#3c8dbc}
.investment-certificates .cert-amount{font-weight:600;white-space:nowrap}
.investment-certificates .cert-empty{text-align:center;padding:30px!important;color:#777}
.investment-certificates .cert-pager{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:12px 15px;border-top:1px solid #eee;font-size:12px}
.investment-certificates .cert-page-links{display:flex;flex-wrap:wrap;gap:4px;align-items:center}
.investment-certificates .cert-page-links a,.investment-certificates .cert-current{padding:6px 12px;border:1px solid #ddd;background:#fafafa;color:#444}
.investment-certificates .cert-current{background:#3c8dbc;color:#fff;border-color:#3c8dbc}
.investment-certificates .cert-row-form{margin:6px 0 0}
.investment-certificates .cert-generated{display:inline-block;color:#008d4c;font-size:11px}
.investment-certificates .cert-pending{color:#777;font-size:12px}
.investment-certificates .cert-filter{display:flex;justify-content:space-between;gap:12px;background:#f7f7f7;padding:12px 15px;border-bottom:1px solid #eee}
.investment-certificates button[disabled]{opacity:.65;cursor:wait}
@media(max-width:800px){.investment-certificates .cert-toolbar{align-items:stretch;flex-direction:column}.investment-certificates .cert-toolbar>a{align-self:flex-start}.investment-certificates .cert-search input{max-width:none}.investment-certificates .cert-pager{align-items:flex-start;flex-direction:column}.investment-certificates .cert-status-filter{flex:1;min-width:150px}.investment-certificates .table{min-width:800px}}
</style>
<div class="content-wrapper investment-certificates"><section class="content">
    <?php if ($message=$this->session->flashdata('success')): ?><div class="alert alert-success" role="status"><?php echo html_escape($message); ?></div><?php endif; ?>
    <?php if ($message=$this->session->flashdata('error')): ?><div class="alert alert-danger" role="alert"><?php echo html_escape($message); ?></div><?php endif; ?>
    <div class="cert-toolbar">
        <form id="certificate-search-form" class="cert-search" method="get" action="<?php echo base_url($certificate_page_path); ?>">
            <label class="sr-only" for="certificate-search">Search investors by name, phone or email</label><input id="certificate-search" class="form-control" type="search" name="search" maxlength="150" placeholder="Search investor name, phone or email" value="<?php echo html_escape($search); ?>"><?php if (!$history_only): ?><label class="sr-only" for="certificate-status">Certificate status</label><select id="certificate-status" class="form-control cert-status-filter" name="certificate_status"><option value="all" <?php echo $certificate_status === 'all' ? 'selected' : ''; ?>>All investors</option><option value="generated" <?php echo $certificate_status === 'generated' ? 'selected' : ''; ?>>Generated</option><option value="not_generated" <?php echo $certificate_status === 'not_generated' ? 'selected' : ''; ?>>Not generated</option></select><?php endif; ?><label class="sr-only" for="certificate-branch">Branch</label><select class="form-control cert-status-filter" id="certificate-branch" name="branch_id"><option value="0">All branches</option><?php foreach($branches as$branch): ?><option value="<?php echo (int)$branch['id']; ?>" <?php echo (int)$branch_id===(int)$branch['id']?'selected':''; ?>><?php echo html_escape($branch['branch_name']); ?></option><?php endforeach; ?></select><button class="btn btn-success" type="submit"><i class="fa fa-search"></i> Search</button><a class="btn btn-default" href="<?php echo base_url($certificate_page_path); ?>">Reset</a>
        </form><a class="btn btn-default" href="<?php echo base_url('admin/manage_investment'); ?>"><i class="fa fa-arrow-left"></i> Dashboard</a>
    </div>
    <p id="certificate-search-state" role="status" aria-live="polite"></p>
    <?php endif; ?>
    <div id="certificate-search-results" aria-busy="false">
    <?php if (!$history_only): ?>
    <div class="box box-primary cert-box" id="investor-list"><div class="cert-table-heading"><div><h2>Investors</h2><p class="cert-note">Generate a certificate for the total approved investment across all branches, or generate again for an existing investor.</p></div><span class="cert-count"><?php echo (int) $investor_count; ?> investors</span></div>
        <div class="table-responsive"><table class="table table-striped table-hover" id="certificate-investor-table"><thead><tr><th>SL</th><th>Investor</th><th>Phone / Email</th><th>Approved investment</th><th>Certificate</th></tr></thead><tbody>
            <?php foreach ($investors as $index=>$person): ?><tr><td><?php echo ($investor_page-1)*$per_page+$index+1; ?></td><td><a class="cert-name" href="<?php echo html_escape(base_url('admin/manage_investment/generated_certificates?' . http_build_query(array('investor_id'=>(int)$person['id'])))); ?>"><?php echo html_escape(trim($person['name'].' '.$person['surname'])); ?></a><small>Investor #<?php echo (int)$person['id']; ?></small></td><td><?php echo html_escape($person['contact_no'] ?: '—'); ?><small><?php echo html_escape($person['email'] ?: '—'); ?></small></td><td><span class="cert-amount">BDT <?php echo number_format((float)$person['total_amount'],2); ?></span><small><?php echo (int)$person['investment_count']; ?> approved investments</small></td><td>
                <?php if (!empty($person['certificate_generated'])): ?><span class="cert-generated"><i class="fa fa-check-circle"></i> Certificate generated already</span>
                <?php endif; ?>
                <?php if ($can_generate && (float)$person['total_amount']>0): ?>
                    <?php echo form_open('admin/manage_investment/generate_certificate',array('class'=>'cert-row-form','target'=>'_blank','rel'=>'noopener')); ?><input type="hidden" name="investor_id" value="<?php echo (int)$person['id']; ?>"><input type="hidden" name="certificate_token" value="<?php echo html_escape($certificate_token); ?>"><input type="hidden" name="investor_page" value="<?php echo (int)$investor_page; ?>"><input type="hidden" name="return_search" value="<?php echo html_escape($search); ?>"><button class="btn btn-success" type="submit"><i class="fa fa-file-pdf-o"></i> <?php echo !empty($person['certificate_generated'])?'Generate Again':'Generate Certificate'; ?></button></form>
                <?php elseif ((float)$person['total_amount']<=0): ?><span class="cert-pending">Awaiting approved investment</span><?php else: ?><span class="cert-pending">View access only</span><?php endif; ?>
            </td></tr><?php endforeach; ?>
            <?php if (!$investors): ?><tr><td colspan="5" class="cert-empty">No investors match your search.</td></tr><?php endif; ?>
        </tbody></table></div><?php $pagination($investor_page,$investor_count,'investor_page','#investor-list'); ?>
    </div>
    <?php endif; ?>
    <?php if ($history_only): ?>
    <div class="box box-primary cert-box" id="certificate-list"><div class="cert-table-heading"><div><h2>Generated certificates</h2><p class="cert-note">Saved PDFs from admin and investor accounts. Download opens the PDF in a new tab.</p></div><span class="cert-count"><?php echo (int)$certificate_count; ?> certificates</span></div>
        <?php if ($selected_investor): ?><div class="cert-filter"><span>Certificates for <strong><?php echo html_escape(trim($selected_investor['name'].' '.$selected_investor['surname'])); ?></strong></span><a href="<?php echo html_escape($page_url(array('investor_id'=>0,'page'=>1),'#certificate-list')); ?>">Show all investors</a></div><?php endif; ?>
        <div class="table-responsive"><table class="table table-striped table-hover" id="generated-certificate-table"><thead><tr><th>SL</th><th>Investor</th><th>Phone / Email</th><th>Reference / Version</th><th>Total acknowledged</th><th>Generated on</th><th>PDF</th></tr></thead><tbody>
            <?php foreach ($certificate_versions as $index=>$certificate): ?><tr><td><?php echo ($page-1)*$per_page+$index+1; ?></td><td><a class="cert-name" href="<?php echo html_escape($page_url(array('investor_id'=>(int)$certificate['staff_id'],'page'=>1),'#certificate-list')); ?>"><?php echo html_escape($certificate['investor_name']); ?></a><small>Investor #<?php echo (int)$certificate['staff_id']; ?></small></td><td><?php echo html_escape($certificate['contact_no'] ?: '—'); ?><small><?php echo html_escape($certificate['email'] ?: '—'); ?></small></td><td><?php echo html_escape($certificate['reference']); ?><small>Version <?php echo (int)$certificate['version']; ?></small></td><td class="cert-amount">BDT <?php echo number_format((float)$certificate['total_amount'],2); ?></td><td><?php echo html_escape($certificate['generated_at']); ?><small>Bangladesh time</small></td><td><a class="btn btn-default" target="_blank" rel="noopener" href="<?php echo base_url('admin/manage_investment/certificate_pdf/'.(int)$certificate['id']); ?>"><i class="fa fa-download"></i> Download</a></td></tr><?php endforeach; ?>
            <?php if (!$certificate_versions): ?><tr><td colspan="7" class="cert-empty">No generated certificates match these filters.</td></tr><?php endif; ?>
        </tbody></table></div><?php $pagination($page,$certificate_count,'page','#certificate-list'); ?>
    </div>
<?php endif; ?>
</div>
<?php if (empty($results_only)): ?>
</section></div>
<script src="<?php echo base_url('backend/dist/js/investor-certificate-search.js'); ?>?v=20261017-1" defer></script>
<script>
(function(){
    var submitted = false;
    document.addEventListener('submit',function(event){
        var form=event.target;
        if(!form.matches('.cert-row-form'))return;
        submitted = true;
        var button=form.querySelector('button[type="submit"]');
        var originalLabel=button.innerHTML;
        button.disabled=true;button.setAttribute('aria-busy','true');button.textContent='Generating…';
        window.setTimeout(function(){button.disabled=false;button.removeAttribute('aria-busy');button.innerHTML=originalLabel;},3000);
    });
    window.addEventListener('focus',function(){if(submitted){submitted=false;window.location.reload();}});
})();
</script>

<?php endif; ?>
