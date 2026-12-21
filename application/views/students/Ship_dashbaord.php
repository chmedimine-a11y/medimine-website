<div class="container-fluid">
    <h2>Welcome, <?= $this->session->userdata('name'); ?></h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3">
                <h5>My Reports</h5>
                <p>Check your latest pathology results.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white p-3">
                <h5>Health Status</h5>
                <p>Overview of your medical records.</p>
            </div>
        </div>
    </div>
</div>