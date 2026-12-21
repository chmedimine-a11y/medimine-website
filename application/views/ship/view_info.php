<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile</title>
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: #f4f6f9;
    }

    /* Top bar */
    .topbar {
        background: #1e5f2b;
        color: #fff;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .topbar .stats span {
        margin-left: 15px;
        background: #14451f;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 14px;
    }

    /* Container */
    .container {
        max-width: 1100px;
        margin: 20px auto;
        padding: 0 15px;
    }

    .profile-header {
        background: white;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        position: relative;
    }

    .profile-pic {
        width: 120px;
        height: 120px;
        background: #bbb;
        border-radius: 50%;
        font-size: 48px;
        color: #1e5f2b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .profile-info {
        margin-left: 25px;
        flex: 1;
    }

    .profile-info h2 {
        margin: 0;
        font-size: 28px;
        color: #1e5f2b;
    }

    .profile-info p {
        margin: 5px 0;
        font-size: 16px;
        color: #555;
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: bold;
        color: white;
        background: green;
        font-size: 14px;
        position: absolute;
        top: 20px;
        right: 20px;
    }

    /* Multi-step cards */
    .card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .card h3 {
        margin-top: 0;
        color: #1e5f2b;
        border-bottom: 2px solid #1e5f2b;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
        gap: 15px;
    }

    .info-grid div {
        font-size: 14px;
    }

    .info-grid span {
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    table th, table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    table th {
        background: #1e5f2b;
        color: #fff;
    }

    /* Buttons */
    .action-buttons {
        margin-top: 10px;
        text-align: right;
    }

    .action-buttons button,
    .action-buttons a {
        margin-left: 5px;
    }

    /* Responsive */
    @media(max-width: 768px) {
        .profile-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .profile-info {
            margin-left: 0;
            margin-top: 15px;
        }
        .badge-status {
            position: static;
            margin-top: 10px;
        }
    }
</style>
</head>
<body>

<!-- Top bar -->


<div class="container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-pic" id="studentAvatar">NA</div>
        <div class="profile-info">
            <h2 id="studentName">Loading...</h2>
            <p>Medimine ID: <span id="medimineId">Loading...</span></p>
            <p>Student ID: <span id="studentId">Loading...</span></p>
            <p>Status: <span class="badge-status" id="statusBadge">Active</span></p>
        </div>
        <div class="action-buttons">
            <button class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
            <a href="<?php echo base_url('ship/student_edit/') . $student_id; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
        </div>
    </div>-->

    <!-- Bio Information -->
    <div class="card">
        <h3>Bio Information</h3>
        <div class="info-grid" id="basicInfo">
            <!-- Basic info will be loaded here -->
        </div>
    </div>

    <!-- Academic Info -->
    <div class="card">
        <h3>Curriculum, Hours & GPA</h3>
        <div class="info-grid" id="educationInfo">
            <!-- Education info will be loaded here -->
        </div>
    </div>

    <!-- Registered Courses -->
    <div class="card">
        <h3>Registered Courses</h3>
        <table id="registeredCourses">
            <thead>
                <tr>
                    <th>Course Title</th>
                    <th>Details</th>
                    <th>CRN</th>
                    <th>Hours</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- Course info will be loaded here -->
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const studentId = <?php echo $student_id; ?>;

    $.ajax({
        url: '<?php echo base_url("ship/get_student_details/"); ?>' + studentId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                displayStudentInfo(response.data);
            } else {
                alert('Unable to load student information.');
            }
        },
        error: function() {
            alert('Error fetching student info.');
        }
    });

    function displayStudentInfo(student) {
        const initials = student.patient_name ? student.patient_name.split(' ').map(n=>n[0]).join('').toUpperCase().substring(0,2) : 'NA';
        $('#studentAvatar').text(initials);
        $('#studentName').text(student.patient_name || 'Unknown');
        $('#studentNameTop').text(student.patient_name || 'Unknown');
        $('#medimineId').text(student.medimine_id || 'N/A');
        $('#studentId').text(student.student_id || 'N/A');
        $('#studentIdTop').text(student.student_id || 'N/A');

        // Status
        const statusBadge = $('#statusBadge');
        if(student.is_active === 'yes') {
            statusBadge.text('Active').css('background', 'green');
        } else {
            statusBadge.text('Inactive').css('background', 'red');
        }

        // Bio Info
        $('#basicInfo').html(`
            <div><span>Date of Birth:</span> ${formatDate(student.dob)}</div>
            <div><span>Age:</span> ${student.age || 'N/A'} years</div>
            <div><span>Gender:</span> ${student.gender || 'N/A'}</div>
            <div><span>Phone:</span> ${student.guardian_mobile || 'N/A'}</div>
            <div><span>Email:</span> ${student.email || 'N/A'}</div>
            <div><span>Address:</span> ${student.address || 'N/A'}</div>
        `);

        // Education Info
        $('#educationInfo').html(`
            <div><span>Institute:</span> ${student.institute_name || 'N/A'}</div>
            <div><span>Class:</span> ${student.class || 'N/A'}</div>
            <div><span>Section:</span> ${student.section || 'N/A'}</div>
            <div><span>Group/Stream:</span> ${student.group_name || 'N/A'}</div>
            <div><span>Degree:</span> ${student.degree || 'N/A'}</div>
            <div><span>GPA:</span> ${student.gpa || 'N/A'}</div>
        `);

        // Courses Table
        if(student.courses && student.courses.length) {
            const rows = student.courses.map(c => `
                <tr>
                    <td>${c.title}</td>
                    <td>${c.details}</td>
                    <td>${c.crn}</td>
                    <td>${c.hours}</td>
                    <td>${c.status}</td>
                </tr>
            `).join('');
            $('#registeredCourses tbody').html(rows);
        }
    }

    function formatDate(dateStr) {
        if(!dateStr) return 'N/A';
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });
    }
});
</script>
</body>
</html>
