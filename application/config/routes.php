<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* ----------------- AUTOLOADER ----------------- */
function my_autoloader($class)
{
    if (substr($class, 0, 9) == "MY_Addon_") {
        if (file_exists($file = APPPATH . 'core/' . $class . '.php')) {
            include $file;
        }
    }
}
spl_autoload_register('my_autoloader');

/* ----------------- DEFAULT CONTROLLER ----------------- */
// Online patient registration
$route['patient-register'] = 'patient_registration/index';
$route['patient-register/submit'] = 'patient_registration/submit';
$route['patient-register/success'] = 'patient_registration/success';

$route['account/(:any)'] = 'account_access/index/$1';
$route['mediminer-register'] = 'mediminer_registration/index';
$route['mediminer-register/submit'] = 'mediminer_registration/submit';
$route['mediminer-register/success'] = 'mediminer_registration/success';
$route['patient-forgot-password'] = 'patient_password_reset/index';
$route['patient-forgot-password/request'] = 'patient_password_reset/request_link';
$route['patient-reset-password'] = 'patient_password_reset/open_link';
$route['patient-reset-password/save'] = 'patient_password_reset/save_password';
// HAO theme pages; existing database content is preserved.
// Render the original About page at this additional URL without changing its content.
$route['page/about-us'] = 'welcome/page/about-medimine';
$route['career'] = 'landing/content/career';
$route['investor-registration'] = 'investor_registration/index';
$route['investor-registration/details/(:any)'] = 'investor_registration/details/$1';
$route['investor-registration/submit'] = 'investor_registration/submit';
$route['solutions/(:any)'] = 'landing/demo/$1';
$route['services/(:any)'] = 'landing/demo/$1';
$route['programs/(:any)'] = 'landing/demo/$1';
$route['default_controller'] = 'landing/page';

// Landing pages use PHP views and a model; existing application routes stay intact.
$route['solutions'] = 'landing/page/solutions';
$route['services'] = 'landing/page/services';
$route['programs'] = 'landing/page/programs';
$route['workflow/(:any)'] = 'landing/workflow_task/$1';
$route['workflow'] = 'landing/page/workflow';
$route['research'] = 'landing/page/research';
$route['landing/index'] = 'landing/page/index';
$route['landing/(:any)'] = 'landing/page/$1';
$route['404_override'] = 'welcome/show_404';
$route['translate_uri_dashes'] = false;

/* ----------------- AUTH ----------------- */
$route['user/resetpassword/([a-z]+)/(:any)'] = 'site/resetpassword/$1/$2';
$route['admin/resetpassword/(:any)']         = 'site/admin_resetpassword/$1';
$route['admin/unauthorized']                 = 'admin/admin/unauthorized';

/* ----------------- TASK MANAGEMENT MOBILE API ----------------- */
$route['api/task/login'] = 'api/task/login';
$route['api/task/dashboard'] = 'api/task/dashboard';
$route['api/task/tasks'] = 'api/task/tasks';
$route['api/task/my-tasks'] = 'api/task/my_tasks';
$route['api/task/staff'] = 'api/task/staff';
$route['api/task/tasks/create'] = 'api/task/create';
$route['api/task/tasks/(:num)'] = 'api/task/task/$1';
$route['api/task/tasks/(:num)/status'] = 'api/task/status/$1';
$route['api/task/tasks/(:num)/messages'] = 'api/task/message/$1';
$route['api/task/tasks/(:num)/rating'] = 'api/task/rating/$1';
$route['api/task/tasks/(:num)/transfer'] = 'api/task/transfer/$1';
$route['api/task/tasks/(:num)/complete'] = 'api/task/complete/$1';
$route['api/task/device-token'] = 'api/task/device_token';

/* ----------------- FRONTEND ----------------- */
$route['staff-login'] = 'site/staff_login';
$route['partner-login'] = 'site/partner_login';
$route['page/patient-portal'] = 'patient_portal/index';
$route['page/online-report'] = 'online_report/index';
$route['page/online-report/download'] = 'online_report/download';
$route['patient-portal/login'] = 'patient_portal/login';
$route['patient-portal/logout'] = 'patient_portal/logout';
$route['patient-portal/dashboard'] = 'patient_portal/dashboard';
$route['patient-portal/profile'] = 'patient_portal/profile';
$route['patient-portal/visits'] = 'patient_portal/visits';
$route['patient-portal/prescriptions'] = 'patient_portal/prescriptions';
$route['patient-portal/reports'] = 'patient_portal/reports';
$route['patient-portal/invoices'] = 'patient_portal/invoices';
$route['patient-portal/appointments'] = 'patient_portal/appointments';
$route['patient-portal/appointments/create'] = 'patient_portal/create_appointment';
$route['patient-portal/reports/(:any)/(:num)'] = 'patient_portal/report/$1/$2';

$route['form/appointment'] = 'welcome/appointment';
$route['doctors/appointment/submit'] = 'Doctors/submit_appointment';
$route['page/annual_calendar'] = 'welcome/annual_calendar';
$route['project-portfolio'] = 'Projects/index';
$route['projects'] = 'landing/page/projects';
$route['projects/(:any)'] = 'Projects/detail/$1';
$route['Apply_for_investment'] = 'Apply_for_partnership/index';
$route['Apply_for_investment/submit'] = 'Apply_for_partnership/submit';

/* Public patient journeys: explicit destinations before the generic CMS lookup. */
$route['page/emergency'] = 'public_care/emergency';
$route['page/services'] = 'public_care/services';
$route['page/locations'] = 'public_care/locations';
$route['page/health-checkup-packages'] = 'public_care/packages';
$route['doctors/request'] = 'Doctors/request';

/* ----------------- CMS PAGES ----------------- */

$route['page/(:any)'] = 'welcome/page/$1';
$route['read/(:any)'] = 'welcome/read/$1';
$route['frontend']    = 'welcome';

/* ----------------- PUBLIC PATHOLOGY ----------------- */
$route['pathology/due-bills'] = 'public_pathology/due_bills';
$route['pathology/public/get-due-bills'] = 'public_pathology/get_due_bills_dt';
$route['pathology/public/pay-bill'] = 'public_pathology/pay_bill';
$route['pathology/public/print-bill/(:num)'] = 'public_pathology/print_bill/$1';

/* ----------------- SHIP ROUTES ----------------- */
$route['ship'] = 'ship/dashboard';
$route['ship/dashboard'] = 'ship/dashboard';

/* ----------------- SHIP REGISTRATION ----------------- */
// Add these routes for registration
$route['ship/registration'] = 'registration/index';
$route['registration/get_latest_medimine_id'] = 'registration/get_latest_medimine_id';
$route['registration/save_student'] = 'registration/save_student';

// Alternative: Try direct controller mapping
$route['ship/registration/get_latest_medimine_id'] = 'registration/get_latest_medimine_id';
$route['ship/registration/save_student'] = 'registration/save_student';

// SHIP Routes
$route['ship'] = 'ship/dashboard';
$route['ship/dashboard'] = 'ship/dashboard';
$route['ship/registration'] = 'ship/registration';
$route['ship/students'] = 'ship/students';
$route['ship/schools'] = 'ship/schools';
$route['ship/reports'] = 'ship/reports';
$route['ship/settings'] = 'ship/settings';
$route['ship/student/view/(:num)'] = 'ship/student_view/$1';
$route['ship/student/edit/(:num)'] = 'ship/student_edit/$1';

// AJAX Routes for SHIP
$route['ship/search_students'] = 'ship/search_students';
$route['ship/get_stats'] = 'ship/get_stats';
$route['ship/get_student/(:num)'] = 'ship/get_student/$1';
$route['ship/save_student'] = 'ship/save_student';
$route['ship/delete_student'] = 'ship/delete_student';
$route['ship/get_schools'] = 'ship/get_schools';
$route['ship/save_school'] = 'ship/save_school';
$route['ship/get_reports'] = 'ship/get_reports';
$route['ship/profile'] = 'ship/profile';


// SHIP Insert Data
/* ----------------- SHIP INSERT DATA ----------------- */
$route['ship/insert_data'] = 'Insert_data/index';   // Load the Insert Data form
$route['ship/insert_data/save'] = 'Insert_data/save'; // Handle form submission

/* ----------------- PUBLIC HEALTH AWARENESS TEST ----------------- */
$route['Test'] = 'Join_Survey/index';
$route['test'] = 'Join_Survey/index';
$route['Health_Awareness_Test'] = 'Join_Survey/index';
$route['health_awareness_test'] = 'Join_Survey/index';
$route['ship/Ship_documents'] = 'Ship_documents';

$route['ship-login']        = 'auth/index';
$route['ship-login/check']  = 'auth/login_check';
$route['ship-logout']       = 'auth/logout';

// STUDENT
$route['ship-login']        = 'Ship_project_controler/index';
$route['ship-login/check']  = 'Ship_project_controler/login_check';
$route['ship-logout']       = 'Ship_project_controler/logout';

// STUDENT
$route['students/dashboard']  = 'Students_profile/dashboard';
$route['ship/generate_idcard'] = 'ship/generate_idcard';
$route['ship/download_idcard/(:num)'] = 'ship/download_idcard/$1';


// PRINCIPAL
$route['principal/dashboard'] = 'Principal/dashboard';

// HAO application portal - scoped addition 2026-10-30
$haoPortalRoutes = array(
'hao-portal/google'=>'Hao_portal/google',
'hao-portal/account'=>'Hao_portal/account',
'hao-portal/account-document/(photo|tax_certificate)'=>'Hao_portal/accountDocument/$1',
'hao-portal/profile'=>'Hao_portal/profile',
'hao-portal'=>'Hao_portal/index',
'hao-portal/register'=>'Hao_portal/register',
'hao-portal/login'=>'Hao_portal/login',
'hao-portal/mhs'=>'Hao_portal/mhs',
'hao-portal/mhs-link'=>'Hao_portal/mhsLink',
'hao-portal/logout'=>'Hao_portal/logout',
'hao-portal/dashboard'=>'Hao_portal/dashboard',
'hao-portal/settings'=>'Hao_portal/settings',
'hao-portal/admin'=>'Hao_portal/admin',
'hao-portal/start/(:any)'=>'Hao_portal/start/$1',
'hao-portal/apply/(:any)'=>'Hao_portal/apply/$1',
'hao-portal/detail/(:any)'=>'Hao_portal/detail/$1',
'hao-portal/terms/(:any)/([12])'=>'Hao_portal/terms/$1/$2',
'hao-portal/terms/(:any)'=>'Hao_portal/terms/$1',
'hao-portal/accept/(:any)'=>'Hao_portal/accept/$1',
'hao-portal/payment/(:any)'=>'Hao_portal/payment/$1',
'hao-portal/admin/(:any)'=>'Hao_portal/admin/$1',
'hao-portal/decision/(:any)'=>'Hao_portal/decision/$1',
'hao-portal/sign/(:any)'=>'Hao_portal/sign/$1',
'hao-portal/receipt/(:any)'=>'Hao_portal/receipt/$1',
'hao-portal/certificate/(:any)'=>'Hao_portal/certificate/$1',
'hao-portal/verify/(:any)'=>'Hao_portal/verify/$1',
'hao-portal/proof/(:any)'=>'Hao_portal/proof/$1',
);
$route = array_merge($haoPortalRoutes, $route);
unset($haoPortalRoutes);

// Partner and HAO use the same account flow.
$partnerHaoRoutes = array(
'partner-login'=>'Partner_access/index',
'site/partner_login'=>'Partner_access/index',
'account/partner'=>'Partner_access/index',
'account_access/index/partner'=>'Partner_access/index',
'apply_for_partnership'=>'Partner_access/index/register',
'apply_for_partnership/index'=>'Partner_access/index/register',
'apply_for_partnership/submit'=>'Partner_access/index/register',
'Apply_for_investment'=>'Partner_access/index/register',
'Apply_for_investment/submit'=>'Partner_access/index/register',
'Apply_for_partnership'=>'Partner_access/index/register',
'Apply_for_partnership/submit'=>'Partner_access/index/register',
);
$route = $partnerHaoRoutes + $route;
unset($partnerHaoRoutes);
