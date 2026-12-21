<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicine | Hospital System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-dark: #03495e;
            --bg-blue: #cfe2f3;
            --accent-blue: #3d85c6;
            --white: #ffffff;
            --border: #a6a6a6;
            --success: #27ae60;
            --danger: #e74c3c;
        }

         body { background-color: var(--bg-blue); font-family: 'Segoe UI', sans-serif; font-size: 11px; height: 100vh; margin: 0; overflow: hidden; }
       

        .top-nav { background-color: var(--nav-blue); border-bottom: 1px solid var(--border-gray); display: flex; padding: 2px 10px; gap: 10px; }
        .top-nav a { text-decoration: none; color: #333; padding: 5px 8px; border-right: 1px solid #ccc; font-size: 11px; }
        .top-nav a.active { background: #fff; font-weight: bold; }
        .welcome-bar {
            background: var(--accent-blue);
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .main-wrapper {
            display: grid;
            grid-template-columns: 300px 250px 1fr;
            height: calc(100vh - 85px);
            gap: 10px;
            padding: 10px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .card-header {
            background: #f8f9fa;
            padding: 8px 12px;
            font-weight: bold;
            color: var(--primary-dark);
            border-bottom: 1px solid var(--border);
            text-transform: uppercase;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
        }

        .card-body { padding: 12px; overflow-y: auto; flex: 1; }

        .form-group { margin-bottom: 10px; }
        label { display: block; font-weight: bold; margin-bottom: 3px; color: #555; }
        input, select, textarea {
            width: 100%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 11px;
            box-sizing: border-box;
        }
        input:focus { border-color: var(--accent-blue); outline: none; }

        .dose-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; }
        .dose-row input { text-align: center; font-weight: bold; }

        .disease-item {
            display: flex;
            align-items: center;
            padding: 4px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
        }
        .disease-item:hover { background: #f9f9f9; }
        .disease-item input { width: auto; margin-right: 8px; }

        #searchBox { 
            margin-bottom: 10px; 
            padding: 8px 12px; 
            border-radius: 20px; 
            border: 1px solid var(--accent-blue);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--primary-dark); color: white; position: sticky; top: 0; padding: 10px; text-align: left; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f1f7fd; }

        .btn {
            border: none;
            padding: 8px 15px;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .btn-save { background: var(--primary-dark); color: white; width: 100%; }
        .btn-edit { color: var(--accent-blue); padding: 0; background: none; margin-right: 10px; }
        .btn-delete { color: var(--danger); padding: 0; background: none; }

        .pagination {
            display: flex;
            justify-content: center;
            padding: 10px;
            gap: 5px;
            background: #f8f9fa;
        }
        .page-item {
            padding: 5px 10px;
            border: 1px solid #ccc;
            background: white;
            cursor: pointer;
            border-radius: 3px;
        }
        .page-item.active { background: var(--accent-blue); color: white; border-color: var(--accent-blue); }
    </style>
</head>
<body>

    <div class="top-nav"style="background:#03495e; color: white;">
        <a href="<?= base_url('Prescription_controll/generate_prescription') ?>"style="color: white;">Generate Prescription</a>
        <a href="<?= base_url('Prescription_controll/prescription_list') ?>"style="color: white;">Prescription List</a>
        <a href="<?= base_url('Prescription_controll/manage_medicine') ?>" style="color: white;">Manage Medicine</a>
        <a href="<?= base_url('Prescription_controll/manage_disease') ?>"style="color: white;">Manage Disease</a>
        <a href="<?= base_url('Prescription_controll/patient_report') ?>"style="color: white;">Patient Report</a>
    </div>

    <div class="welcome-bar">
        <div><i class="bi bi-capsule"></i> MEDICINE DATABASE MANAGEMENT</div>
        <div id="clock">Loading...</div>
    </div>

    <div class="main-wrapper">
        <!-- Section 1: Medicine Basic Info -->
        <div class="card">
            <div class="card-header">Add / Edit Medicine</div>
            <div class="card-body">
                <form id="medicineForm" action="<?= base_url('Prescription_controll/save_medicine_data') ?>" method="POST">
                    <input type="hidden" name="id" id="med_id">
                    
                    <div class="form-group">
                        <label>Brand Name</label>
                        <input type="text" name="medicine_name" id="med_name" placeholder="e.g. Napa" required>
                    </div>
                    <div class="form-group">
                        <label>Generic Name</label>
                        <input type="text" name="generic_name" id="med_generic" placeholder="e.g. Paracetamol">
                    </div>
                    <div class="form-group">
                        <label>Type & Strength</label>
                        <div class="dose-row">
                            <select name="medicine_type" id="med_type" style="grid-column: span 2;">
                                <option value="">-- Select Type --</option>
                                <option value="Tablet">Tablet</option>
                                <option value="Capsule">Capsule</option>
                                <option value="Powder">Powder</option>
                                <option value="Granules">Granules</option>
                                <option value="Syrup">Syrup</option>
                                <option value="Suspension">Suspension</option>
                                <option value="Solution">Solution</option>
                                <option value="Drops">Drops</option>
                                <option value="Injection">Injection</option>
                                <option value="Infusion">Infusion</option>
                                <option value="Saline">Saline</option>
                                <option value="Ointment">Ointment</option>
                                <option value="Cream">Cream</option>
                                <option value="Gel">Gel</option>
                                <option value="Lotion">Lotion</option>
                                <option value="Shampoo">Shampoo</option>
                                <option value="Soap">Soap</option>
                                <option value="Mouthwash">Mouthwash</option>
                                <option value="Inhaler">Inhaler</option>
                                <option value="Suppository">Suppository</option>
                                <option value="Patch">Patch</option>
                                <option value="Spray">Spray</option>
                                <option value="Drops (Eye/Ear/Nasal)">Eye/Ear/Nasal Drops</option>
                            </select>
                            <input type="text" name="medicine_strength" id="med_strength" placeholder="500mg" style="grid-column: span 2;">
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                    
                    <label>Default Dose (M-A-E-N)</label>
                    <div class="dose-row form-group">
                        <input type="text" name="morning" id="d_m" placeholder="0">
                        <input type="text" name="afternoon" id="d_a" placeholder="0">
                        <input type="text" name="evening" id="d_e" placeholder="0">
                        <input type="text" name="night" id="d_n" placeholder="0">
                    </div>

                    <div class="form-group">
                        <label>Duration</label>
                        <select id="duration_select" class="form-control mb-2">
                            <option value="">-- Select Duration --</option>
                            <option value="১ দিন">১ দিন</option>
                            <option value="৩ দিন">৩ দিন</option>
                            <option value="৫ দিন">৫ দিন</option>
                            <option value="৭ দিন">৭ দিন</option>
                            <option value="১০ দিন">১০ দিন</option>
                            <option value="১৪ দিন">১৪ দিন</option>
                            <option value="২১ দিন">২১ দিন</option>
                            <option value="১ মাস">১ মাস</option>
                            <option value="৩ মাস">৩ মাস</option>
                            <option value="চলবে">চলবে</option>
                            <option value="১ দিন পর পর">১ দিন পর পর</option>
                        </select>
                        <!-- Real input for form submission -->
                        <input type="hidden" name="duration" id="d_dur" placeholder="Or type custom duration" class="form-control mt-1">
                    </div>

                    <div class="form-group">
                        <label>Remarks / Instructions</label>
                        <select id="remarks_select" class="form-control mb-2">
                            <option value="">-- Select Instruction --</option>
                            <option value="ইন্ট্রামাসকুলার পেশির মধ্যে ইনজেকশন দিতে হবে">ইন্ট্রামাসকুলার পেশির মধ্যে ইনজেকশন দিতে হবে</option>
                            <option value="ইন্ট্রাভেনাস শিরার মধ্যে দিতে হবে">ইন্ট্রাভেনাস শিরার মধ্যে দিতে হবে</option>
                            <option value="মুখে ওষুধ খেতে হবে">মুখে ওষুধ খেতে হবে</option>
                            <option value="ত্বকে লাগাতে হবে">ত্বকে লাগাতে হবে</option>
                            <option value="খাবার আগে">খাবার আগে</option>
                            <option value="খাবার পরে">খাবার পরে</option>
                        </select>
                        <!-- Real input for form submission -->
                        <input type="hidden" name="remarks" id="d_rem" placeholder="Type custom instruction" class="form-control mt-1">
                    </div>

                    <button type="submit" class="btn btn-save" id="submitBtn">Save Medicine</button>
                    <button type="button" onclick="resetMedForm()" style="background:none; border:none; width:100%; color:#888; margin-top:10px; cursor:pointer;">Clear Form</button>
                </form>
            </div>
        </div>

        <!-- Section 2: Disease Association -->
        <div class="card">
            <div class="card-header">Associate Diseases</div>
            <div class="card-body">
                <p style="font-size: 9px; color: #666; margin-bottom: 10px;">Select diseases where this medicine is commonly used:</p>
                <div id="diseaseList">
                    <?php foreach($diseases as $dis): ?>
                    <label class="disease-item">
                        <input type="checkbox" name="diseases[]" form="medicineForm" value="<?= $dis['id'] ?>" class="dis-check">
                        <?= $dis['disease_name'] ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Section 3: Data Table -->
        <div class="card">
            <div class="card-header">
                Medicine List
                <span id="rowCount">Showing 0 records</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <div style="padding: 10px;">
                    <input type="text" id="searchBox" placeholder="Search by name, generic or type..." onkeyup="filterTable()">
                </div>
                <div style="overflow-x: auto;">
                    <table id="medTable">
                        <thead>
                            <tr>
                                <th>Medicine Details</th>
                                <th>Generic</th>
                                <th>Default Dose</th>
                                <th style="width: 80px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php foreach($medicines as $m): ?>
                            <tr class="med-row">
                                <td>
                                    <strong style="color: var(--primary-dark);"><span style="font-size: 9px; color: #777;"><?= $m['medicine_type'] ?> </span> <?= $m['medicine_name'] ?> <span style="font-size: 9px; color: #777;"><?= $m['medicine_strength'] ?></span></strong>
                                </td>
                                <td><?= $m['generic_name'] ?></td>
                                <td>
                                    <span style="background: #e1f5fe; padding: 2px 5px; border-radius: 3px; font-weight: bold;">
                                        <?= $m['morning'] ?>-<?= $m['afternoon'] ?>-<?= $m['evening'] ?>-<?= $m['night'] ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-edit" onclick='editMed(<?= json_encode($m) ?>)' title="Edit"><i class="bi bi-pencil-square"></i></button>
                                    <a href="<?= base_url('Prescription_controll/delete_medicine/'.$m['id']) ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="pagination" class="pagination"></div>
            </div>
        </div>
    </div>

    <script>
        // --- Sync Logic for Dropdowns to Inputs ---
        document.getElementById('duration_select').addEventListener('change', function() {
            document.getElementById('d_dur').value = this.value;
        });

        document.getElementById('remarks_select').addEventListener('change', function() {
            document.getElementById('d_rem').value = this.value;
        });

        // Pagination Logic
        const rowsPerPage = 35;
        let currentPage = 1;
        const tableBody = document.getElementById('tableBody');
        const rows = Array.from(tableBody.getElementsByClassName('med-row'));

        function displayTable(page) {
            currentPage = page;
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? '' : 'none';
            });

            renderPagination();
            document.getElementById('rowCount').innerText = `Total: ${rows.length} Medicines`;
        }

        function renderPagination() {
            const pageCount = Math.ceil(rows.length / rowsPerPage);
            const container = document.getElementById('pagination');
            container.innerHTML = '';
            for (let i = 1; i <= pageCount; i++) {
                const span = document.createElement('span');
                span.innerText = i;
                span.className = `page-item ${i === currentPage ? 'active' : ''}`;
                span.onclick = () => displayTable(i);
                container.appendChild(span);
            }
        }

        function filterTable() {
            const query = document.getElementById('searchBox').value.toLowerCase();
            const filteredRows = rows.filter(row => row.innerText.toLowerCase().includes(query));
            rows.forEach(row => row.style.display = 'none');
            filteredRows.forEach((row, index) => {
                if(index < rowsPerPage) row.style.display = '';
            });
        }

        function editMed(data) {
            document.getElementById('submitBtn').innerText = "Update Medicine";
            document.getElementById('submitBtn').style.background = "#f39c12";
            document.getElementById('med_id').value = data.id;
            document.getElementById('med_name').value = data.medicine_name;
            document.getElementById('med_generic').value = data.generic_name;
            document.getElementById('med_type').value = data.medicine_type;
            document.getElementById('med_strength').value = data.medicine_strength;
            document.getElementById('d_m').value = data.morning;
            document.getElementById('d_a').value = data.afternoon;
            document.getElementById('d_e').value = data.evening;
            document.getElementById('d_n').value = data.night;
            
            // Populate values for synced inputs
            document.getElementById('d_dur').value = data.duration;
            document.getElementById('d_rem').value = data.remarks;
            document.getElementById('duration_select').value = data.duration;
            document.getElementById('remarks_select').value = data.remarks;

            document.querySelectorAll('.dis-check').forEach(cb => cb.checked = false);
            if(data.disease_id) {
                const selectedDiseases = data.disease_id.split(',');
                selectedDiseases.forEach(id => {
                    const cb = document.querySelector(`.dis-check[value="${id.trim()}"]`);
                    if(cb) cb.checked = true;
                });
            }
        }

        function resetMedForm() {
            document.getElementById('medicineForm').reset();
            document.getElementById('med_id').value = "";
            document.getElementById('submitBtn').innerText = "Save Medicine";
            document.getElementById('submitBtn').style.background = "var(--primary-dark)";
            document.querySelectorAll('.dis-check').forEach(cb => cb.checked = false);
        }

        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString();
        }, 1000);

        displayTable(1);
    </script>
</body>
</html>

<style>
     .top-nav a:hover {
    background-color: #0d6efd;
    transform: translateY(-1px);
}
</style>

