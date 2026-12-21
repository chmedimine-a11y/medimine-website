<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SHIP Patient Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --primary:#3399ff; --bg:#f5f7fa; }
        body { background:var(--bg); padding:20px; font-family:system-ui; }
        .main-card { background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
        .card-header { background:var(--primary); color:#fff; }
        .table thead th { font-size:.75rem; text-transform:uppercase; background:#f8f9fa; }
        .bg-pink { background:#e83e8c !important; }
        .btn-action { padding:4px 8px; font-size:.8rem; }
        .pagination { margin:15px 0; }
    </style>
</head>

<body>

<div class="container-fluid">
<div class="main-card">

<!-- HEADER -->
<div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
    <h5 class="m-0">
        <i class="bi bi-people-fill me-2"></i> Total Students
        <span class="badge bg-white text-primary ms-2"><?= count($patients) ?></span>
    </h5>

    <form method="get">
        <select name="institute" class="form-select form-select-sm" style="width:220px" onchange="this.form.submit()">
            <option value="">All Institutes</option>
            <?php foreach($institutes as $s): ?>
                <option value="<?= $s['institute']; ?>"
                    <?= ($_GET['institute'] ?? '') == $s['institute'] ? 'selected' : '' ?>>
                    <?= $s['institute']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead>
        <tr>
            <th>#</th>
            <th>Medimine ID</th>
            <th>Name</th>
            <th>Age / Gender</th>
            <th>Institute</th>
            <th>Class / Roll</th>
            <th>Contact</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>

    <tbody id="tableBody">
    <?php foreach($patients as $p): ?>
        <tr>
            <td></td>
            <td class="fw-bold"><?= $p['medimine_id'] ?></td>
            <td class="fw-bold"><?= $p['patient_name'] ?></td>
            <td>
                <span class="badge <?= strtolower($p['gender'])=='male' ? 'bg-primary':'bg-pink' ?>">
                    <?= strtoupper($p['gender'][0]) ?> • <?= $p['age'] ?>y
                </span>
            </td>
            <td><?= $p['institute_name'] ?></td>
            <td><?= $p['class'] ?> / <?= $p['roll'] ?></td>
            <td><i class="bi bi-telephone text-success"></i> <?= $p['guardian_mobile'] ?></td>
            <td><span class="badge bg-success-subtle text-success border">Active</span></td>
            <td class="text-center">
                <div class="btn-group border rounded shadow-sm">
                    <a href="<?= site_url('ship/view_patient/'.$p['id']) ?>" class="btn btn-light btn-action border-end">
                        <i class="bi bi-eye text-info"></i>
                    </a>
                    <a href="<?= site_url('ship/generate_card/'.$p['id']) ?>" class="btn btn-light btn-action border-end">
                        <i class="bi bi-card-heading text-primary"></i>
                    </a>
                    <a href="<?= site_url('ship/edit_patient/'.$p['id']) ?>" class="btn btn-light btn-action">
                        <i class="bi bi-pencil text-warning"></i>
                    </a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<!-- PAGINATION -->
<nav>
    <ul class="pagination justify-content-center" id="pagination"></ul>
</nav>

</div>
</div>

<!-- JAVASCRIPT -->
<script>
const rowsPerPage = 40;
let currentPage = 1;

const rows = Array.from(document.querySelectorAll('#tableBody tr'));

function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    rows.forEach(r => r.style.display = 'none');

    rows.slice(start, end).forEach((row, index) => {
        row.style.display = '';
        row.children[0].innerText = start + index + 1;
    });

    renderPagination();
}

function renderPagination() {
    const pageCount = Math.ceil(rows.length / rowsPerPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';

    for (let i = 1; i <= pageCount; i++) {
        pagination.innerHTML += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="goPage(${i});return false;">${i}</a>
            </li>`;
    }
}

function goPage(page) {
    currentPage = page;
    renderTable();
}

// Initial render
renderTable();
</script>

</body>
</html>
