<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --border-color: #eef1f5;
            --text-dark: #2d3436;
            --text-light: #7f8c8d;
        }
        
        body {
            background: #f8f9fa;
            color: var(--text-dark);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
           
        }
        
        .profile-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .profile-header {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            padding: 20px;
        }
        
        .profile-content {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
        }
        
        /* Left Side - Compact Image Section */
        .left-panel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 20px;
            height: fit-content;
        }
        
        .avatar-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f8f9fa;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-color);
            border: 3px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .upload-btn:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .student-basic-info {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .student-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--primary-color);
        }
        
        .student-id {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        
        .quick-stats {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 8px;
            min-width: 70px;
        }
        
        .stat-value {
            font-weight: 600;
            font-size: 1rem;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: var(--text-light);
            margin-top: 2px;
        }
        
        .blood-group {
            background: #ffeaea;
            color: #c0392b;
        }
        
        .edit-btn {
            width: 100%;
            padding: 8px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .edit-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }
        
        /* Right Side - Information Tabs */
        .right-panel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        
        .nav-tabs {
            border-bottom: 2px solid #f1f1f1;
            margin-bottom: 20px;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: var(--text-light);
            font-weight: 500;
            padding: 10px 20px;
            margin-right: 5px;
            border-radius: 6px 6px 0 0;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--accent-color);
            background: #f8fafc;
            border-bottom: 2px solid var(--accent-color);
        }
        
        .tab-content {
            padding-top: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            padding: 12px;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .info-value {
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .info-value.empty {
            color: #bdc3c7;
            font-style: italic;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .loading-mask {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        
        @media (max-width: 992px) {
            .profile-content {
                grid-template-columns: 1fr;
            }
            
            .left-panel {
                max-width: 400px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-stats {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<div class="profile-container">
    
    <!-- Header -->
    <div class="profile-header">
        <h4 class="mb-0"><i class="fas fa-user-graduate me-2 text-primary"></i>Student Profile</h4>
    </div>
    
    <div class="profile-content">
        
        <!-- Left Panel - Compact Image Section -->
        <div class="left-panel">
            <div class="avatar-container">
                <?php 
                    $img = !empty($student['image']) 
                        ? base_url('uploads/profiles/'.$student['image']) 
                        : 'https://ui-avatars.com/api/?name='.urlencode($student['patient_name']).'&size=200&background=4a6fa5&color=ffffff&bold=true';
                ?>
                <img src="<?= $img ?>" class="avatar-img" id="mainAvatar" alt="Profile Picture">
                
                <div class="loading-mask" id="loader">
                    <div class="spinner-border spinner-border-sm text-primary"></div>
                </div>

                <label for="imgInput" class="upload-btn" title="Change Profile Picture">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="imgInput" hidden accept="image/*">
            </div>

            <div class="student-basic-info">
                <div class="student-name"><?= $student['patient_name'] ?></div>
                <div class="student-id">ID: <?= $student['student_id'] ?></div>
                
                <div class="quick-stats">
                    <div class="stat-item <?= $student['blood_group'] ? 'blood-group' : '' ?>">
                        <div class="stat-value"><?= $student['blood_group'] ?: 'N/A' ?></div>
                        <div class="stat-label">Blood</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?= $student['age'] ?: 'N/A' ?></div>
                        <div class="stat-label">Age</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?= $student['gender'][0] ?? 'N/A' ?></div>
                        <div class="stat-label">Gender</div>
                    </div>
                </div>
            </div>

            <button class="edit-btn" onclick="window.location.href='<?= base_url('students_profile/edit_profile') ?>'">
                <i class="fas fa-edit"></i> Edit Profile
            </button>
        </div>

        <!-- Right Panel - All Information in Tabs -->
        <div class="right-panel">
            <ul class="nav nav-tabs" id="profileTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button">
                        <i class="fas fa-user me-1"></i> Basic Info
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button">
                        <i class="fas fa-graduation-cap me-1"></i> Academic
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button">
                        <i class="fas fa-address-book me-1"></i> Contact
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button">
                        <i class="fas fa-heartbeat me-1"></i> Medical
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button">
                        <i class="fas fa-cog me-1"></i> System Info
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="profileTabContent">
                
                <!-- Basic Information Tab -->
                <div class="tab-pane fade show active" id="basic" role="tabpanel">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Full Name</div>
                            <div class="info-value"><?= $student['patient_name'] ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Patient Type</div>
                            <div class="info-value"><?= $student['patient_type'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date of Birth</div>
                            <div class="info-value"><?= $student['dob'] ? date('d M Y', strtotime($student['dob'])) : '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Gender</div>
                            <div class="info-value"><?= $student['gender'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Marital Status</div>
                            <div class="info-value"><?= $student['marital_status'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Age</div>
                            <div class="info-value"><?= $student['age'] ?> Years</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Blood Group</div>
                            <div class="info-value"><?= $student['blood_group'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <?php if($student['is_active'] == 1): ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">Inactive</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Information Tab -->
                <div class="tab-pane fade" id="academic" role="tabpanel">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Institute</div>
                            <div class="info-value"><?= $student['institute_name'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Class</div>
                            <div class="info-value"><?= $student['class'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Section</div>
                            <div class="info-value"><?= $student['section'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Group</div>
                            <div class="info-value"><?= $student['group_name'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Roll Number</div>
                            <div class="info-value"><?= $student['roll'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Student ID</div>
                            <div class="info-value"><?= $student['student_id'] ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date of Entry</div>
                            <div class="info-value"><?= $student['date_entry'] ? date('d M Y', strtotime($student['date_entry'])) : '<span class="empty">Not specified</span>' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information Tab -->
                <div class="tab-pane fade" id="contact" role="tabpanel">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Email Address</div>
                            <div class="info-value"><?= $student['email'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Mobile Number</div>
                            <div class="info-value"><?= $student['mobileno'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Father's Name</div>
                            <div class="info-value"><?= $student['father_name'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Father's Mobile</div>
                            <div class="info-value"><?= $student['father_mobile'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Mother's Name</div>
                            <div class="info-value"><?= $student['mother_name'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Mother's Mobile</div>
                            <div class="info-value"><?= $student['mother_mobile'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Guardian's Name</div>
                            <div class="info-value"><?= $student['guardian_name'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Guardian's Mobile</div>
                            <div class="info-value"><?= $student['guardian_mobile'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Present Address</div>
                            <div class="info-value"><?= nl2br($student['present_address']) ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Permanent Address</div>
                            <div class="info-value"><?= nl2br($student['permanent_address']) ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Medical Information Tab -->
                <div class="tab-pane fade" id="medical" role="tabpanel">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Blood Group</div>
                            <div class="info-value"><?= $student['blood_group'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Known Allergies</div>
                            <div class="info-value"><?= $student['known_allergies'] ?: '<span class="empty">None recorded</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Medical Notes</div>
                            <div class="info-value"><?= $student['note'] ?: '<span class="empty">No notes</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Insurance ID</div>
                            <div class="info-value"><?= $student['insurance_id'] ?: '<span class="empty">Not insured</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Insurance Validity</div>
                            <div class="info-value"><?= $student['insurance_validity'] ? date('d M Y', strtotime($student['insurance_validity'])) : '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Is Antenatal</div>
                            <div class="info-value"><?= $student['is_antenatal'] ? 'Yes' : 'No' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Is IPD</div>
                            <div class="info-value"><?= $student['is_ipd'] ? 'Yes' : 'No' ?></div>
                        </div>
                    </div>
                </div>

                <!-- System Information Tab -->
                <div class="tab-pane fade" id="system" role="tabpanel">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Patient Unique ID</div>
                            <div class="info-value"><?= $student['patient_unique_id'] ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Medimine ID</div>
                            <div class="info-value"><?= $student['medimine_id'] ?: '<span class="empty">N/A</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Identification Number</div>
                            <div class="info-value"><?= $student['identification_number'] ?: '<span class="empty">Not specified</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Created At</div>
                            <div class="info-value"><?= date('d M Y H:i', strtotime($student['created_at'])) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Updated At</div>
                            <div class="info-value"><?= date('d M Y H:i', strtotime($student['updated_at'])) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Generated By</div>
                            <div class="info-value"><?= $student['generated_by'] ?: '<span class="empty">System</span>' ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Organisation ID</div>
                            <div class="info-value"><?= $student['organisation_id'] ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Institute ID</div>
                            <div class="info-value"><?= $student['institute_id'] ?></div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('imgInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(!file) return;

    // Validate file type
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if(!validTypes.includes(file.type)) {
        alert('Please select a JPEG or PNG image.');
        return;
    }

    // Validate file size (max 2MB)
    if(file.size > 2 * 1024 * 1024) {
        alert('Image size should be less than 2MB.');
        return;
    }

    // Instant Preview
    const reader = new FileReader();
    reader.onload = function(event) {
        document.getElementById('mainAvatar').src = event.target.result;
    }
    reader.readAsDataURL(file);

    // Background Upload
    const loader = document.getElementById('loader');
    loader.style.display = 'flex';

    const formData = new FormData();
    formData.append('profile_pic', file);

    fetch('<?= base_url("students_profile/update_profile_image") ?>', {
        method: 'POST',
        body: formData,
        headers: { 
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        loader.style.display = 'none';
        if(data.status === 'success') {
            // Add timestamp to prevent caching
            const timestamp = new Date().getTime();
            document.getElementById('mainAvatar').src = data.new_path + '?t=' + timestamp;
            
            // Show success toast
            showToast('Profile picture updated successfully!', 'success');
        } else {
            showToast('Upload failed: ' + data.message, 'error');
        }
    })
    .catch(error => {
        loader.style.display = 'none';
        console.error('Upload error:', error);
        showToast('Failed to update profile picture', 'error');
    });
});

function showToast(message, type) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `position-fixed bottom-0 end-0 p-3`;
    toast.style.zIndex = '9999';
    
    toast.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header ${type === 'success' ? 'bg-success text-white' : 'bg-danger text-white'}">
                <strong class="me-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if(toast.parentNode) {
            toast.remove();
        }
    }, 3000);
}

// Initialize Bootstrap tabs
const triggerTabList = [].slice.call(document.querySelectorAll('#profileTab button'))
triggerTabList.forEach(function (triggerEl) {
    const tabTrigger = new bootstrap.Tab(triggerEl)
    triggerEl.addEventListener('click', function (event) {
        event.preventDefault()
        tabTrigger.show()
    })
});
</script>
</body>
</html>