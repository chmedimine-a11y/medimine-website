<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$CI =& get_instance();
$CI->load->library('session');

/**
 * SILENT BLOCK WITHOUT LOGIN
 * No JSON, no output, no echo
 */
if (
    !$CI->session->userdata('hospitaladmin') &&
    !$CI->session->userdata('patient')
) {
    // If someone hits via AJAX or URL
    if ($CI->input->is_ajax_request()) {
        // Just stop everything silently
        http_response_code(401);
        exit;
    }

    // Normal browser request
    redirect('site/login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'SHIP Dashboard | School Health Insurance'; ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --ship-blue: #2c80ff;
            --ship-blue-dark: #1a6de5;
            --ship-green: #28a745;
            --ship-orange: #fd7e14;
            --ship-red: #dc3545;
            --ship-purple: #6f42c1;
            --ship-gray: #6c757d;
            --ship-light: #f8f9fa;
            --ship-border: #e9ecef;
            --ship-sidebar-width: 260px;
            --ship-header-height: 57px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Header Styles */
        .ship-main-header {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--ship-sidebar-width);
            height: var(--ship-header-height);
            background: #39f;
            border-bottom: 1px solid var(--ship-border);
            padding: 0 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
            transition: left 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .ship-header-left {
            display: flex;
            align-items: center;
        }
        
        .ship-header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .ship-header-title {
            font-size: 20px;
            font-weight: 600;
            color: #212529;
            margin: 0;
        }
        
        .ship-header-subtitle {
            font-size: 14px;
            color: var(--ship-gray);
            margin-left: 10px;
        }
        
        .ship-user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .ship-user-menu:hover {
            background: #f8f9fa;
        }
        
        .ship-user-avatar {
            width: 40px;
            height: 40px;
            background: var(--ship-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
        }
        
        .ship-user-info {
            display: flex;
            flex-direction: column;
        }
        
        .ship-user-name {
            font-weight: 600;
            font-size: 14px;
            color: #212529;
        }
        
        .ship-user-role {
            font-size: 12px;
            color: var(--ship-gray);
        }
        
        .ship-notification {
            position: relative;
            cursor: pointer;
        }
        
        .ship-notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--ship-red);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
        }
        
        .ship-search-box {
            position: relative;
            width: 300px;
        }
        
        .ship-search-input {
            width: 100%;
            padding: 8px 15px 8px 40px;
            border: 1px solid var(--ship-border);
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .ship-search-input:focus {
            outline: none;
            border-color: var(--ship-blue);
            box-shadow: 0 0 0 3px rgba(44, 128, 255, 0.1);
        }
        
        .ship-search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ship-gray);
        }
        
        /* Search Results Dropdown */
        .search-results-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--ship-border);
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1050;
            display: none;
            margin-top: 5px;
        }
        
        .search-result-item {
            padding: 10px 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        
        .search-result-item:hover {
            background-color: #f8f9fa;
        }
        
        .search-result-item:last-child {
            border-bottom: none;
        }
        
        .search-result-name {
            font-weight: 600;
            color: #212529;
            margin-bottom: 3px;
        }
        
        .search-result-details {
            font-size: 12px;
            color: var(--ship-gray);
        }
        
        .search-result-badge {
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-right: 5px;
        }
        
        .badge-roll {
            background-color: #e3f2fd;
            color: #0d6efd;
        }
        
        .badge-medimine {
            background-color: #f3e5f5;
            color: #9c27b0;
        }
        
        .search-loading {
            padding: 20px;
            text-align: center;
            color: var(--ship-gray);
        }
        
        .no-results {
            padding: 20px;
            text-align: center;
            color: var(--ship-gray);
        }
        
        /* Sidebar Styles */
        .ship-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--ship-sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a3b7c 0%, #2c80ff 100%);
            color: white;
            padding: 25px 0;
            overflow-y: auto;
            z-index: 1001;
            transition: transform 0.3s ease;
        }
        
        .ship-sidebar-header {
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .ship-sidebar-logo {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
        }
        
        .ship-sidebar-logo i {
            margin-right: 10px;
            font-size: 28px;
        }
        
        .ship-sidebar-tagline {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 5px;
            margin-left: 40px;
        }
        
        .ship-sidebar-nav {
            padding: 0 15px;
        }
        
        .ship-nav-item {
            list-style: none;
            margin-bottom: 5px;
        }
        
        .ship-nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .ship-nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .ship-nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            font-weight: 600;
        }
        
        .ship-nav-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 18px;
        }
        
        .ship-nav-text {
            flex: 1;
        }
        
        .ship-nav-badge {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .ship-sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin: 20px 25px;
        }
        
        .ship-sidebar-footer {
            padding: 20px 25px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 20px;
        }
        
        .ship-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #212529;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
        }
        
        /* Main Content Styles */
        .ship-main-content {
            margin-left: var(--ship-sidebar-width);
            margin-top: var(--ship-header-height);
            padding: 30px;
            min-height: calc(100vh - var(--ship-header-height));
            transition: margin-left 0.3s ease;
        }
        
        /* Modal Styles */
        .search-result-modal .modal-dialog {
            max-width: 800px;
        }
        
        .student-info-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .student-info-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .student-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            margin: 0 auto 15px;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 15px;
            color: #212529;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .ship-sidebar {
                transform: translateX(-100%);
            }
            
            .ship-main-header {
                left: 0;
            }
            
            .ship-main-content {
                margin-left: 0;
            }
            
            .ship-menu-toggle {
                display: block;
            }
            
            .ship-sidebar.show {
                transform: translateX(0);
            }
            
            .ship-search-box {
                width: 200px;
            }
        }
        
        @media (max-width: 768px) {
            .ship-main-header {
                padding: 0 15px;
            }
            
            .ship-search-box {
                display: none;
            }
            
            .ship-header-subtitle {
                display: none;
            }
            
            .ship-main-content {
                padding: 20px 15px;
            }
            
            .ship-user-info {
                display: none;
            }
        }
        
        /* Backdrop for mobile sidebar */
        .ship-sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        
        .ship-sidebar-backdrop.show {
            display: block;
        }
        
        /* View Info Button */
        .btn-view-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-view-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <!-- Sidebar Backdrop (Mobile) -->
    <div class="ship-sidebar-backdrop" onclick="toggleSidebar()"></div>
    
    <!-- Sidebar will be loaded here -->
    
    <!-- Main Header -->
    <header class="ship-main-header">
        <div class="ship-header-left">
            <button class="ship-menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <!-- <h1 class="ship-header-title"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1> -->
            </div>
        </div>
        
        <div class="ship-header-right">
            <div class="ship-search-box">
                <i class="fas fa-search ship-search-icon"></i>
                <input type="text" 
                       class="ship-search-input" 
                       id="globalSearchInput"
                       placeholder="Search students, claims, schools..."
                       autocomplete="off">
                <div class="search-results-dropdown" id="searchResults">
                    <!-- Search results will be loaded here -->
                </div>
            </div>
            
            <div class="ship-notification">
                <i class="fas fa-bell" style="font-size: 20px; color: #6c757d;"></i>
                <span class="ship-notification-badge">3</span>
            </div>
            
          <div class="ship-user-menu tiny-menu">
    <div class="ship-user-avatar tiny-avatar">
        <?= isset($user['avatar']) ? substr($user['avatar'], 0, 1) : 'A'; ?>
    </div>

    <div class="ship-user-info tiny-info">
    <a href="<?= base_url('admin/admin/dashboard'); ?>" class="tiny-link" style="color:white;">
        <i class="fas fa-home me-1"></i> Home
    </a>
</div>

</div>

        </div>
    </header>
    
    <!-- Main Content -->
    <main class="ship-main-content">


        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let searchTimeout = null;
    let isSearching = false;
    
    // Global search functionality
    $('#globalSearchInput').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val().trim();
        
        if (searchTerm.length === 0) {
            hideSearchResults();
            return;
        }
        
        if (searchTerm.length >= 2) {
            searchTimeout = setTimeout(function() {
                performGlobalSearch(searchTerm);
            }, 300);
        }
    });
    
    // Show search results dropdown
    $('#globalSearchInput').on('focus', function() {
        const searchTerm = $(this).val().trim();
        if (searchTerm.length >= 2 && !isSearching) {
            performGlobalSearch(searchTerm);
        }
    });
    
    // Hide search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.ship-search-box').length) {
            hideSearchResults();
        }
    });
    
    // Function to perform global search
    function performGlobalSearch(searchTerm) {
        if (isSearching) return;
        
        isSearching = true;
        showSearchLoading();
        
        $.ajax({
            url: '<?php echo base_url("ship/search_global"); ?>',
            type: 'POST',
            data: {
                search_term: searchTerm,
                search_type: 'all',
                patient_type: 'SHIP'
            },
            dataType: 'json',
            success: function(response) {
                isSearching = false;
                
                if (response.success && response.data.length > 0) {
                    displaySearchResults(response.data);
                } else {
                    showNoResults();
                }
            },
            error: function() {
                isSearching = false;
                showNoResults();
            }
        });
    }
    
    // Function to display search results
    function displaySearchResults(data) {
        const resultsDiv = $('#searchResults');
        let html = '';
        
        data.forEach(function(student, index) {
            if (index >= 10) return; // Limit to 10 results
            
            const initials = student.patient_name ? 
                student.patient_name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2) : 'NA';
            
            html += `
                <div class="search-result-item" data-student-id="${student.id}">
                    <div class="search-result-name">
                        ${student.patient_name || 'Unknown'}
                        <span class="search-result-badge badge-medimine">${student.medimine_id || 'N/A'}</span>
                        <span class="search-result-badge badge-roll">Roll: ${student.roll || 'N/A'}</span>
                    </div>
                    <div class="search-result-details">
                        <i class="fas fa-user-graduate"></i> ${student.institute_name || 'N/A'} | 
                        <i class="fas fa-graduation-cap"></i> Class ${student.class || 'N/A'} ${student.section || ''} | 
                        <i class="fas fa-mobile-alt"></i> ${student.guardian_mobile || student.father_mobile || 'N/A'}
                    </div>
                </div>
            `;
        });
        
        resultsDiv.html(html).show();
        
        // Add click event to search results
        $('.search-result-item').click(function() {
            const studentId = $(this).data('student-id');
            viewStudentInfo(studentId);
        });
    }
    
    // Function to show loading in search results
    function showSearchLoading() {
        const resultsDiv = $('#searchResults');
        resultsDiv.html(`
            <div class="search-loading">
                <div class="spinner-border spinner-border-sm" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="ms-2">Searching...</span>
            </div>
        `).show();
    }
    
    // Function to show no results message
    function showNoResults() {
        const resultsDiv = $('#searchResults');
        resultsDiv.html(`
            <div class="no-results">
                <i class="fas fa-search fa-lg mb-2"></i>
                <p class="mb-0">No results found</p>
            </div>
        `).show();
    }
    
    // Function to hide search results
    function hideSearchResults() {
        $('#searchResults').hide();
    }
    
    // Function to view student info (redirect to view_info page)
    function viewStudentInfo(studentId) {
        if (studentId) {
            // Redirect to view info page
            window.location.href = '<?php echo base_url("ship/view_patient/"); ?>' + studentId;
        }
    }
    
    // Optional: View student info in modal (alternative approach)
    function viewStudentInModal(studentId) {
        $.ajax({
            url: '<?php echo base_url("ship/get_student_details/"); ?>' + studentId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showStudentModal(response.data);
                } else {
                    alert('Student not found');
                }
            }
        });
    }
    
    // Function to show student info in modal
    function showStudentModal(studentData) {
        // Create modal dynamically
        const modalHtml = `
            <div class="modal fade search-result-modal" id="studentInfoModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Student Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="student-info-card">
                                <div class="student-info-header text-center">
                                    <div class="student-avatar">
                                        ${studentData.patient_name ? 
                                            studentData.patient_name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2) : 
                                            'NA'}
                                    </div>
                                    <h4 class="mb-1">${studentData.patient_name || 'Unknown'}</h4>
                                    <p class="text-muted mb-0">
                                        Medimine ID: <strong>${studentData.medimine_id || 'N/A'}</strong> | 
                                        Roll: <strong>${studentData.roll || 'N/A'}</strong>
                                    </p>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Father's Name</div>
                                            <div class="info-value">${studentData.father_name || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Mother's Name</div>
                                            <div class="info-value">${studentData.mother_name || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Institute</div>
                                            <div class="info-value">${studentData.institute_name || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Class & Section</div>
                                            <div class="info-value">${studentData.class || 'N/A'} ${studentData.section || ''}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <div class="info-label">Date of Birth</div>
                                            <div class="info-value">${studentData.dob || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Gender</div>
                                            <div class="info-value">${studentData.gender || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Blood Group</div>
                                            <div class="info-value">${studentData.blood_group || 'N/A'}</div>
                                        </div>
                                        <div class="info-group">
                                            <div class="info-label">Mobile</div>
                                            <div class="info-value">${studentData.guardian_mobile || studentData.father_mobile || 'N/A'}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="info-group">
                                    <div class="info-label">Address</div>
                                    <div class="info-value">${studentData.present_address || studentData.permanent_address || 'N/A'}</div>
                                </div>
                                
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                                    <a href="<?php echo base_url("ship/view_info/"); ?>${studentData.id}" 
                                       class="btn btn-view-info">
                                        <i class="fas fa-external-link-alt me-2"></i>View Complete Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal
        $('#studentInfoModal').remove();
        
        // Add new modal to body
        $('body').append(modalHtml);
        
        // Initialize and show modal
        const studentModal = new bootstrap.Modal(document.getElementById('studentInfoModal'));
        studentModal.show();
    }
    
    // Sidebar toggle function
    function toggleSidebar() {
        const sidebar = $('.ship-sidebar');
        const backdrop = $('.ship-sidebar-backdrop');
        
        if (sidebar.hasClass('show')) {
            sidebar.removeClass('show');
            backdrop.removeClass('show');
        } else {
            sidebar.addClass('show');
            backdrop.addClass('show');
        }
    }
    
    // Initialize Bootstrap tooltips if needed
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
 <style>
            /* TINY USER MENU */
.tiny-menu{
    display:flex;
    align-items:center;
    gap:6px;
    padding:4px 8px;
}

.tiny-avatar{
    width:22px;
    height:22px;
    border-radius:50%;
    background:#dee2e6;
    color:#495057;
    font-size:11px;
    font-weight:600;
    display:flex;
    align-items:center;
    justify-content:center;
    line-height:1;
}

.tiny-info{
    line-height:1;
}

.tiny-link{
    font-size:12px;
    font-weight:600;
    color:#495057;
    text-decoration:none;
}

.tiny-link:hover{
    text-decoration:underline;
}

        </style>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>