<style>
.online-report{--report-blue:#075477;--report-cyan:#0b9ac4;--report-ink:#183b50;--report-muted:#647b88;--report-line:#d9e7eb;--report-paper:#f2f8fa;color:var(--report-ink);background:var(--report-paper);font-family:'DM Sans','Inter',sans-serif;padding:0 0 64px}
.online-report *{box-sizing:border-box}
.online-report-hero{background:linear-gradient(112deg,#e1f3f6 0%,#f5fafb 72%,#eaf5ee 100%);border-bottom:1px solid #d6e8eb;padding:48px 24px 42px}
.online-report-inner{width:min(100%,1120px);margin:0 auto}
.online-report-breadcrumb{display:flex;align-items:center;gap:9px;margin:0 0 21px;color:var(--report-muted);font-size:12px}
.online-report-breadcrumb a{color:var(--report-blue);font-weight:700;text-decoration:none}
.online-report-breadcrumb span{color:#8ba1aa}
.online-report-eyebrow{margin:0 0 9px;color:var(--report-cyan);font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
.online-report h1{margin:0;color:var(--report-blue);font:800 36px/1.2 'Manrope','Inter',sans-serif;letter-spacing:0}
.online-report-lead{max-width:650px;margin:12px 0 0;color:var(--report-muted);font-size:15px;line-height:1.7}
.online-report-content{padding:34px 24px 0}
.online-report-panel{max-width:850px;margin:0 auto;padding:clamp(22px,4vw,36px);border:1px solid var(--report-line);border-radius:8px;background:#fff;box-shadow:0 12px 34px rgba(7,84,119,.08)}
.online-report-panel h2{margin:0 0 7px;color:var(--report-blue);font:700 20px 'Manrope','Inter',sans-serif;letter-spacing:0}
.online-report-hint{margin:0 0 23px;color:var(--report-muted);font-size:13px;line-height:1.6}
.online-report-fields{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.online-report-field label{display:block;margin-bottom:8px;color:var(--report-ink);font-size:13px;font-weight:700}
.online-report-field input{width:100%;height:48px;padding:0 14px;border:1px solid #c9dbe1;border-radius:5px;background:#fff;color:var(--report-ink);font:inherit}
.online-report-field input:focus{outline:3px solid #bce8f1;border-color:var(--report-cyan)}
.online-report-actions{margin-top:21px}
.online-report-button{display:inline-flex;min-height:46px;align-items:center;justify-content:center;gap:9px;padding:0 19px;border:0;border-radius:5px;background:var(--report-blue);color:#fff;font:700 14px 'DM Sans','Inter',sans-serif;cursor:pointer;transition:background .18s ease}
.online-report-button:hover{background:#0b6c8e;color:#fff}
.online-report-message{margin:18px 0 0;padding:12px 14px;border-radius:5px;background:#fff0ee;color:#953a34;font-size:13px;line-height:1.5}
.online-report-results{margin-top:28px}
.online-report-results h2{margin-bottom:12px}
.online-report-row{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:17px 0;border-top:1px solid var(--report-line)}
.online-report-name{display:block;max-width:500px;overflow-wrap:anywhere;color:var(--report-ink);font-weight:700}
.online-report-date{display:block;margin-top:5px;color:var(--report-muted);font-size:12px}
.online-report-status{display:inline-block;margin-top:8px;padding:4px 8px;border-radius:4px;background:#fff2d9;color:#805b15;font-size:11px;font-weight:700;text-transform:capitalize}
.online-report-status-ready-for-delivery,.online-report-status-delivered{background:#e6f5ee;color:#17684f}
.online-report-download{flex:0 0 auto;margin:0}
.online-report-foot{max-width:850px;margin:18px auto 0;color:var(--report-muted);font-size:12px;line-height:1.6}
.online-report-foot a{color:var(--report-blue);font-weight:700}
@media(max-width:640px){.online-report-hero{padding:34px 20px 30px}.online-report-content{padding:22px 16px 0}.online-report h1{font-size:30px}.online-report-fields{grid-template-columns:1fr;gap:14px}.online-report-row{align-items:stretch;flex-direction:column}.online-report-download,.online-report-download .online-report-button{width:100%}}
</style>
<main class="online-report">
    <section class="online-report-hero">
        <div class="online-report-inner">
            <nav class="online-report-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= base_url('frontend') ?>">Home</a><span aria-hidden="true">/</span><span>Online Report</span>
            </nav>
            <p class="online-report-eyebrow">Patient services</p>
            <h1>Online Report</h1>
            <p class="online-report-lead">Access your available diagnostic reports using the case ID and registered phone number on your patient record.</p>
        </div>
    </section>
    <section class="online-report-content" aria-labelledby="lookup-title">
        <div class="online-report-panel">
            <h2 id="lookup-title">Find your report</h2>
            <p class="online-report-hint">Your case ID and phone number are checked against the patient record before reports are shown.</p>
            <?= form_open('page/online-report', array('method' => 'post')) ?>
                <div class="online-report-fields">
                    <div class="online-report-field">
                        <label for="case_id">Case ID</label>
                        <input id="case_id" name="case_id" type="text" inputmode="numeric" pattern="[0-9]+" autocomplete="off" required value="<?= isset($_POST['case_id']) ? html_escape($_POST['case_id']) : '' ?>">
                    </div>
                    <div class="online-report-field">
                        <label for="phone">Registered phone number</label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel" required value="<?= isset($_POST['phone']) ? html_escape($_POST['phone']) : '' ?>">
                    </div>
                </div>
                <div class="online-report-actions"><button class="online-report-button" type="submit">Search reports</button></div>
            <?= form_close() ?>
            <?php if (!empty($error)): ?><p class="online-report-message" role="status"><?= html_escape($error) ?></p><?php endif; ?>
            <?php if (!empty($reports)): ?>
                <div class="online-report-results">
                    <h2>Matching reports</h2>
                    <?php foreach ($reports as $report): ?>
                        <div class="online-report-row">
                            <div>
                                <span class="online-report-name"><?= html_escape($report['report_name']) ?></span>
                                <span class="online-report-date">Added <?= html_escape($report['created_at']) ?></span>
                                <span class="online-report-status online-report-status-<?= html_escape(str_replace(' ', '-', $report['status'])) ?>"><?= html_escape($report['status']) ?></span>
                            </div>
                            <?php if (in_array($report['status'], array('ready for delivery', 'delivered'), true)): ?>
                                <?= form_open('page/online-report/download', array('method' => 'post', 'class' => 'online-report-download')) ?>
                                    <input type="hidden" name="case_id" value="<?= html_escape($_POST['case_id']) ?>">
                                    <input type="hidden" name="phone" value="<?= html_escape($_POST['phone']) ?>">
                                    <input type="hidden" name="report_id" value="<?= (int) $report['id'] ?>">
                                    <button class="online-report-button" type="submit">Download report</button>
                                <?= form_close() ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <p class="online-report-foot">Need help locating a report? <a href="<?= base_url('page/contact-us') ?>">Contact Medimine</a>.</p>
    </section>
</main>