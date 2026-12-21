<div class="content-wrapper">
    <section class="content-header"><h1><?= html_escape($title) ?></h1></section>
    <section class="content">
        <?php if ($message = $this->session->flashdata('msg')): ?><div class="alert alert-success"><?= html_escape($message) ?></div><?php endif; ?>
        <?php if ($error_message): ?><div class="alert alert-danger"><?= html_escape($error_message) ?></div><?php endif; ?>
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Report details</h3></div>
            <form method="post" enctype="multipart/form-data" action="<?= $editing ? site_url('admin/Lab_controller/edit_report/' . (int) $report['id']) : site_url('admin/Lab_controller/upload_report') ?>">
                <?= $this->customlib->getCSRF() ?>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="case_id">Case ID <span class="text-danger">*</span></label>
                            <input class="form-control" id="case_id" name="case_id" type="number" min="1" required value="<?= html_escape(set_value('case_id', isset($report['case_id']) ? $report['case_id'] : '')) ?>">
                        </div>
                        <div class="col-md-6 form-group" style="position:relative">
                            <label for="charge-search">Report name <span class="text-danger">*</span></label>
                            <input class="form-control" id="charge-search" name="charge_name" type="search" autocomplete="off" required placeholder="Search charges by name" value="<?= html_escape(set_value('charge_name', isset($report['report_name']) ? $report['report_name'] : '')) ?>">
                            <input id="charge-id" name="charge_id" type="hidden" value="<?= html_escape(set_value('charge_id', $charge_id)) ?>">
                            <div id="charge-results" class="list-group" style="position:absolute;z-index:10;left:15px;right:15px;display:none;max-height:240px;overflow:auto"></div>
                            <p class="help-block">Choose a result from the charges list.</p>
                        </div>
                        <?php if ($editing): ?>
                            <div class="col-md-6 form-group">
                                <label for="status">Delivery status</label>
                                <select class="form-control" id="status" name="status">
                                    <?php foreach (array('pending', 'ready for delivery', 'delivered') as $status_option): ?>
                                        <option value="<?= html_escape($status_option) ?>" <?= set_select('status', $status_option, isset($report['status']) && $report['status'] === $status_option) ?>><?= html_escape(ucfirst($status_option)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-12 form-group">
                            <label for="document">Report document <?= $editing ? '(optional, leave empty to keep the current file)' : '<span class="text-danger">*</span>' ?></label>
                            <input class="form-control" id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" <?= $editing ? '' : 'required' ?>>
                            <p class="help-block">PDF, JPG, PNG, DOC, or DOCX; maximum 20 MB.</p>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> <?= $editing ? 'Save changes' : 'Upload report' ?></button>
                    <a class="btn btn-default" href="<?= site_url('admin/Lab_controller/manage_reports') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</div>
<script>
(function () {
    var search = document.getElementById('charge-search');
    var chargeId = document.getElementById('charge-id');
    var results = document.getElementById('charge-results');
    var endpoint = <?= json_encode($charge_search_url) ?>;
    var timer;
    if (!search || !results) return;

    function clearResults() {
        results.innerHTML = '';
        results.style.display = 'none';
    }

    search.addEventListener('input', function () {
        chargeId.value = '';
        window.clearTimeout(timer);
        var query = search.value.trim();
        if (query.length < 2) {
            clearResults();
            return;
        }
        timer = window.setTimeout(function () {
            fetch(endpoint + '?q=' + encodeURIComponent(query), {headers: {'Accept': 'application/json'}})
                .then(function (response) { return response.ok ? response.json() : []; })
                .then(function (items) {
                    results.innerHTML = '';
                    items.forEach(function (item) {
                        var option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'list-group-item';
                        option.textContent = item.name;
                        option.addEventListener('click', function () {
                            search.value = item.name;
                            search.setCustomValidity('');
                            chargeId.value = item.id;
                            clearResults();
                        });
                        results.appendChild(option);
                    });
                    results.style.display = items.length ? 'block' : 'none';
                })
                .catch(clearResults);
        }, 180);
    });

    search.form.addEventListener('submit', function (event) {
        if (!chargeId.value) {
            event.preventDefault();
            search.setCustomValidity('Select a report name from the charge suggestions.');
            search.reportValidity();
        }
    });
    search.addEventListener('change', function () { search.setCustomValidity(''); });
}());
</script>