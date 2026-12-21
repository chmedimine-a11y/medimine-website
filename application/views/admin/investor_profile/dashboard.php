<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$portal_projects = require dirname(__DIR__, 3) . '/config/investor_projects.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <?php
    $logoresult = $this->customlib->getLogoImage();
    if (!empty($logoresult['mini_logo'])) {
        $mini_logo = base_url() . 'uploads/hospital_content/logo/' . $logoresult['mini_logo'];
    } else {
        $mini_logo = base_url() . 'backend/images/s-favican.png';
    }
    ?>
     <link href="<?php echo $mini_logo; ?>" rel="shortcut icon" type="image/x-icon">
    <title>Medimine Healthcare Ltd.</title>


    <link rel="stylesheet"
          href="<?php echo base_url('backend/dist/css/all.css'); ?>">

    <style>
        :root {
            --primary: #2454d6;
            --primary-dark: #1d43ad;
            --navy: #17243b;
            --navy-light: #223453;
            --text: #172033;
            --muted: #6d7789;
            --border: #e4e8ef;
            --background: #f5f7fa;
            --white: #ffffff;
            --green: #15845a;
            --green-bg: #e7f6ee;
            --red: #c94545;
            --red-bg: #ffeded;
            --orange: #a96c08;
            --orange-bg: #fff4dc;
            --purple: #7650aa;
            --purple-bg: #f1eafa;
            --shadow: 0 4px 18px rgba(23, 32, 51, .06);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: auto;
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--background);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        body.menu-open {
            overflow: hidden;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-width: 250px;
            display: flex;
            flex-direction: column;
            padding: 24px 14px;
            color: #b6c0d1;
            background: var(--navy);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 80;
            overflow-y: auto;
            transition: left .25s ease;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 12px 32px;
        }

        .logo-mark {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: #fff;
            background: white;
            font-size: 17px;
        }

        .logo h1 {
            margin: 0;
            color: #fff;
            font-family: inherit;
            font-size: 18px;
        }

        .logo span {
            color: #8c99ae;
            font-size: 10px;
        }

        .menu-label {
            margin: 18px 12px 9px;
            color: #7f8da7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-link {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 44px;
            padding: 0 13px;
            border: 0;
            border-radius: 7px;
            color: #b7c0d0;
            background: transparent;
            text-align: left;
            font-size: 13px;
            transition: .2s ease;
            position: relative;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: var(--navy-light);
        }

        .nav-link.active {
            box-shadow: inset 3px 0 var(--primary);
        }

        .nav-link .badge {
            margin-left: auto;
            padding: 2px 8px;
            border-radius: 12px;
            background: var(--primary);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .help-box {
            margin: 22px 4px;
            padding: 15px;
            border: 1px solid #31435f;
            border-radius: 9px;
            background: #1d2d49;
        }

        .help-box > i {
            color: #91adff;
        }

        .help-box strong {
            display: block;
            margin-top: 11px;
            color: #fff;
            font-size: 12px;
        }

        .help-box p {
            margin: 6px 0 13px;
            color: #95a2b8;
            font-size: 11px;
            line-height: 1.5;
        }

        .help-box button {
            width: 100%;
            padding: 8px;
            border: 0;
            border-radius: 5px;
            color: #d6e0ff;
            background: #304a7b;
            font-size: 11px;
        }

        /* Main layout */
        .main {
            flex: 1;
            min-width: 0;
            margin-left: 250px;
        }

        .topbar {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px;
            border-bottom: 1px solid var(--border);
            background: var(--white);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .mobile-menu {
            display: none;
            border: 0;
            color: var(--text);
            background: transparent;
            font-size: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .branch-filter {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .branch-filter label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .branch-filter select {
            height: 36px;
            min-width: 150px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            background: #fff;
            font-size: 11px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .icon-button {
            position: relative;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 7px;
            color: #667085;
            background: transparent;
        }

        .icon-button:hover {
            background: #f0f2f5;
        }

        .notification-dot {
            position: absolute;
            top: 6px;
            right: 7px;
            width: 6px;
            height: 6px;
            border: 1px solid #fff;
            border-radius: 50%;
            background: var(--red);
        }

        .user-menu {
            position: relative;
        }

        .user-button {
            display: flex;
            align-items: center;
            gap: 9px;
            border: 0;
            background: transparent;
            text-align: left;
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: var(--primary);
            font-size: 11px;
            font-weight: 700;
        }

        .user-info strong,
        .user-info span {
            display: block;
        }

        .user-info strong {
            font-size: 12px;
        }

        .user-info span {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .user-dropdown {
            position: absolute;
            z-index: 20;
            top: 48px;
            right: 0;
            display: none;
            width: 175px;
            padding: 7px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .user-dropdown.show {
            display: block;
        }

        .user-dropdown button {
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 5px;
            color: var(--text);
            background: transparent;
            text-align: left;
            font-size: 12px;
        }

        .user-dropdown button:hover {
            background: #f2f4f7;
        }

        /* Content */
        .content {
            max-width: 1500px;
            margin: auto;
            padding: 31px 34px 55px;
        }

        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            margin: 0 0 6px;
            font-family: inherit;
            font-size: 25px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .date-box {
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--muted);
            background: #fff;
            font-size: 12px;
            white-space: nowrap;
        }

        /* Cards */
        .balance-card {
            min-height: 224px;
            margin-bottom: 23px;
            padding: 27px;
            border-radius: 12px;
            color: #fff;
            background: var(--primary);
            box-shadow: 0 10px 25px rgba(36, 84, 214, .18);
        }

        .balance-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .balance-top span {
            color: #dfe7ff;
            font-size: 12px;
        }

        .balance-top i {
            margin-right: 6px;
        }

        .balance-amount {
            margin: 25px 0;
        }

        .balance-amount small {
            display: block;
            margin-bottom: 7px;
            color: #dfe7ff;
            font-size: 12px;
        }

        .balance-amount strong {
            font-family: inherit;
            font-size: 33px;
        }

        .balance-bottom {
            display: flex;
            gap: 42px;
        }

        .balance-stat span,
        .balance-stat strong {
            display: block;
        }

        .balance-stat span {
            margin-bottom: 5px;
            color: #cfdbff;
            font-size: 11px;
        }

        .balance-stat strong {
            font-size: 14px;
        }

        .balance-stat .up {
            color: #b4f0d0;
        }

        .grid-four {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 26px;
        }

        .metric-card {
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .metric-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            margin-bottom: 17px;
            border-radius: 8px;
        }

        .blue-icon { color: var(--primary); background: #eaf0ff; }
        .green-icon { color: var(--green); background: var(--green-bg); }
        .orange-icon { color: var(--orange); background: var(--orange-bg); }
        .purple-icon { color: var(--purple); background: var(--purple-bg); }

        .metric-card span,
        .metric-card strong,
        .metric-card small {
            display: block;
        }

        .metric-card span {
            color: var(--muted);
            font-size: 11px;
        }

        .metric-card strong {
            margin: 7px 0;
            font-size: 20px;
        }

        .metric-card small {
            color: var(--green);
            font-size: 10px;
        }

        .two-columns {
            display: grid;
            grid-template-columns: 1.25fr .75fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .panel {
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
        }

        .panel-header h3 {
            margin: 0 0 5px;
            font-size: 15px;
        }

        .panel-header p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .panel-header button,
        .panel-header a {
            border: 0;
            color: var(--primary);
            background: transparent;
            font-size: 11px;
            font-weight: 700;
        }

        .chart-area {
            position: relative;
            height: 270px;
            padding: 25px 20px 20px;
        }

        .chart-grid {
            position: absolute;
            inset: 25px 20px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chart-grid span {
            border-top: 1px dashed #e4e8ef;
        }

        .chart-bars {
            position: absolute;
            inset: 30px 28px 41px;
            display: flex;
            align-items: end;
            justify-content: space-around;
            gap: 10px;
        }

        .chart-column {
            width: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: end;
            gap: 9px;
        }

        .chart-bar {
            width: 100%;
            min-height: 5px;
            border-radius: 4px 4px 1px 1px;
            background: var(--primary);
        }

        .chart-column small {
            color: var(--muted);
            font-size: 10px;
        }

        .allocation {
            padding: 22px;
        }

        .donut {
            width: 165px;
            height: 165px;
            position: relative;
            display: grid;
            place-items: center;
            margin: 4px auto 24px;
            border-radius: 50%;
            background: var(--primary);
        }

        .donut::after {
            content: "";
            position: absolute;
            width: 108px;
            height: 108px;
            border-radius: 50%;
            background: #fff;
        }

        .donut-center {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .donut-center strong,
        .donut-center span {
            display: block;
        }

        .donut-center strong {
            font-size: 20px;
        }

        .donut-center span {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 13px;
            font-size: 11px;
        }

        .legend-name {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .transaction-list {
            padding: 3px 20px;
        }

        .transaction {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .transaction:last-child {
            border-bottom: 0;
        }

        .transaction-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            font-size: 13px;
        }

        .deposit {
            color: var(--green);
            background: var(--green-bg);
        }

        .withdraw {
            color: var(--red);
            background: var(--red-bg);
        }

        .transaction-info {
            flex: 1;
        }

        .transaction-info strong,
        .transaction-info span,
        .transaction-amount strong,
        .transaction-amount span {
            display: block;
        }

        .transaction-info strong,
        .transaction-amount strong {
            font-size: 12px;
        }

        .transaction-info span,
        .transaction-amount span {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .transaction-amount {
            text-align: right;
        }

        .transaction-amount span {
            color: var(--green);
        }

        /* Internal pages */
        .summary-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 17px;
            margin-bottom: 22px;
        }

        .summary-box {
            flex: 1 1 210px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        button.summary-box {
            color: inherit;
            font: inherit;
            text-align: left;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button.summary-box:hover,
        button.summary-box.active {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(23, 36, 59, 0.12);
        }

        .summary-box.total-card {
            background: #eaf1ff;
            border-color: #b8ccf6;
        }

        .summary-box.approved-card {
            background: #e8f7ef;
            border-color: #b8e2ca;
        }

        .summary-box.pending-card {
            background: #fff5df;
            border-color: #f0d28d;
        }

        .summary-box.denied-card {
            background: #ffeded;
            border-color: #efbcbc;
        }

        .summary-box span {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-box strong {
            display: block;
            margin-top: 9px;
            font-size: 22px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            padding: 16px 20px;
            border-bottom: 1px solid #edf0f4;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border: 1px solid #e1e6ee;
        }

        tbody tr:hover {
            background: #f8faff;
        }

        th {
            color: #fff;
            background: var(--navy);
            font-size: 11px;
            font-weight: 700;
        }

        td {
            color: #3a4353;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.approved {
            color: var(--green);
            background: var(--green-bg);
        }

        .status.pending {
            color: var(--orange);
            background: var(--orange-bg);
        }

        .status.completed {
            color: var(--primary);
            background: #eaf0ff;
        }

        .status.denied {
            color: var(--red);
            background: var(--red-bg);
        }

        .status.paid {
            color: var(--green);
            background: var(--green-bg);
        }

        .status.hold {
            color: var(--orange);
            background: var(--orange-bg);
        }

        .status.cancelled {
            color: var(--red);
            background: var(--red-bg);
        }

        .document-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            padding: 20px;
        }

        .document-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .document-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--primary);
            background: #eaf0ff;
        }

        .document-card strong,
        .document-card span {
            display: block;
        }

        .document-card strong {
            font-size: 12px;
        }

        .document-card span {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .profile-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
        }

        .profile-summary {
            padding: 27px 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            text-align: center;
        }

        .large-avatar {
            width: 76px;
            height: 76px;
            display: grid;
            place-items: center;
            margin: 0 auto 13px;
            border-radius: 50%;
            color: #fff;
            background: var(--primary);
            font-size: 22px;
            font-weight: 700;
        }

        .profile-summary h3 {
            margin: 0;
            font-size: 16px;
        }

        .profile-summary p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .form-panel {
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
        }

        .form-panel h3 {
            margin: 0 0 20px;
            font-size: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .profile-steps {
            display: flex;
            gap: 8px;
            margin: 0 0 22px;
        }

        .profile-step-indicator {
            flex: 1;
            padding: 10px 12px;
            border-bottom: 2px solid var(--border);
            color: var(--muted);
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }

        .profile-step-indicator.active {
            border-color: var(--primary);
            color: var(--primary);
        }

        .profile-step {
            display: none;
        }

        .profile-step.active {
            display: contents;
        }

        .profile-step-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
        }

        .profile-step-actions .secondary-button[hidden],
        .profile-step-actions .primary-button[hidden] {
            display: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #596477;
            font-size: 11px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0 11px 0 38px;
            border: 1px solid #b9c5d6;
            border-radius: 6px;
            outline: none;
            color: var(--text);
            background: #fff;
            font-size: 12px;
        }

        .form-group input,
        .form-group select {
            height: 40px;
        }

        .form-group textarea {
            padding: 10px 11px 10px 38px;
            min-height: 80px;
            resize: vertical;
        }

        .field-control {
            position: relative;
        }

        .field-control > i {
            position: absolute;
            top: 50%;
            left: 13px;
            z-index: 1;
            color: var(--primary);
            font-size: 13px;
            pointer-events: none;
            transform: translateY(-50%);
        }

        .field-control > i.textarea-icon {
            top: 13px;
            transform: none;
        }

        .form-group input[type="file"] {
            padding-top: 10px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
        }

        .primary-button,
        .secondary-button {
            min-height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 15px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .primary-button {
            border: 0;
            color: #fff;
            background: var(--primary);
        }

        .primary-button:hover {
            background: var(--primary-dark);
        }

        .secondary-button {
            border: 1px solid var(--border);
            color: var(--text);
            background: #fff;
        }

        .settings-list {
            padding: 5px 20px;
        }

        .projects-layout {
            display: grid;
            grid-template-columns: 275px 1fr;
            gap: 20px;
            align-items: start;
        }

        .project-sidebar {
            padding: 18px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .project-sidebar > span {
            display: block;
            margin: 0 10px 12px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .project-tab {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 10px;
            border: 0;
            border-radius: 7px;
            color: var(--muted);
            background: transparent;
            text-align: left;
            transition: .2s ease;
        }

        .project-tab:hover,
        .project-tab.active {
            color: var(--text);
            background: #eef3ff;
        }

        .project-tab.active {
            box-shadow: inset 3px 0 var(--primary);
        }

        .project-tab-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 7px;
            color: var(--primary);
            background: #eaf0ff;
        }

        .project-tab strong,
        .project-tab small {
            display: block;
        }

        .project-tab strong {
            font-size: 12px;
        }

        .project-tab small {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .project-stage {
            position: relative;
            min-height: 438px;
            overflow: hidden;
            border-radius: 12px;
            color: #fff;
            background: var(--navy);
            box-shadow: 0 14px 28px rgba(23, 36, 59, .16);
        }

        .project-slide {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            opacity: 0;
            pointer-events: none;
            transform: translateX(18px);
            transition: opacity .45s ease, transform .55s ease;
        }

        .project-slide.active {
            position: relative;
            min-height: 438px;
            opacity: 1;
            pointer-events: auto;
            transform: translateX(0);
        }

        .project-slide-copy {
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 38px;
            background: linear-gradient(135deg, #17243b 0%, #2454d6 135%);
        }

        .project-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 16px;
            color: #c8d5ff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .project-slide h3 {
            max-width: 360px;
            margin: 0;
            font-family: inherit;
            font-size: 25px;
            line-height: 1.2;
        }

        .project-slide p {
            max-width: 350px;
            margin: 15px 0 24px;
            color: #d9e2ff;
            font-size: 12px;
            line-height: 1.7;
        }

        .project-facts {
            display: flex;
            gap: 22px;
            margin-bottom: 27px;
        }

        .project-facts span,
        .project-facts strong {
            display: block;
        }

        .project-facts span {
            color: #b7c8fa;
            font-size: 10px;
        }

        .project-facts strong {
            margin-top: 4px;
            font-size: 13px;
        }

        .project-view-button {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 6px;
            color: #fff;
            background: rgba(255, 255, 255, .12);
            font-size: 11px;
            font-weight: 700;
        }

        .project-slide-image {
            width: 100%;
            min-width: 0;
            height: 100%;
            object-fit: cover;
            min-height: 438px;
            background-position: center;
            background-size: cover;
        }

        .project-controls {
            position: absolute;
            right: 24px;
            bottom: 20px;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .project-dot {
            width: 7px;
            height: 7px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .45);
        }

        .project-dot.active {
            width: 22px;
            border-radius: 5px;
            background: #fff;
        }

        .project-arrow {
            width: 30px;
            height: 30px;
            margin-left: 5px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 6px;
            color: #fff;
            background: rgba(23, 36, 59, .45);
        }

        .projects-note {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            color: var(--muted);
            font-size: 11px;
        }

        .projects-note i {
            color: var(--green);
        }

        .setting-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .setting-row:last-child {
            border-bottom: 0;
        }

        .setting-row strong,
        .setting-row span {
            display: block;
        }

        .setting-row strong {
            font-size: 13px;
        }

        .setting-row span {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .switch {
            position: relative;
            width: 42px;
            height: 23px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: #c9d0dc;
            cursor: pointer;
        }

        .slider::before {
            position: absolute;
            content: "";
            width: 17px;
            height: 17px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: #fff;
            transition: .2s;
        }

        .switch input:checked + .slider {
            background: var(--primary);
        }

        .switch input:checked + .slider::before {
            transform: translateX(19px);
        }

        /* Toast */
        .toast {
            position: fixed;
            z-index: 200;
            right: 22px;
            bottom: 22px;
            padding: 13px 17px;
            border-radius: 7px;
            color: #fff;
            background: var(--navy);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .18);
            font-size: 12px;
        }

        /* Alert */
        .alert-success {
            background: var(--green-bg);
            color: var(--green);
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .alert-error {
            background: var(--red-bg);
            color: var(--red);
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 1050px) {
            .grid-four {
                grid-template-columns: repeat(2, 1fr);
            }

            .two-columns,
            .profile-layout,
            .projects-layout {
                grid-template-columns: 1fr;
            }

            .profile-summary {
                text-align: left;
            }

            .large-avatar {
                margin-left: 0;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                position: fixed;
                z-index: 80;
                top: 0;
                bottom: 0;
                left: -265px;
                transition: left .25s ease;
            }

            .sidebar.open {
                left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .breadcrumb {
                display: none;
            }

            .branch-filter label {
                display: none;
            }

            .content {
                padding: 24px 17px 40px;
            }

            .summary-grid {
                flex-direction: column;
            }
            
            .document-list {
                grid-template-columns: 1fr;
            }

            .project-stage,
            .project-slide-image {
                min-height: 500px;
            }
        }

        @media (max-width: 560px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .grid-four,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .balance-card {
                padding: 21px;
            }

            .balance-amount strong {
                font-size: 27px;
            }

            .balance-bottom {
                gap: 20px;
                flex-wrap: wrap;
            }

            .user-info,
            .user-button > .fa-chevron-down {
                display: none;
            }

            .transaction-info span {
                white-space: normal;
            }

            .transaction-amount strong {
                font-size: 11px;
            }
            
            .form-grid .full {
                grid-column: 1;
            }

            .project-slide {
                grid-template-columns: 1fr;
            }

            .project-slide-copy {
                min-height: 310px;
                padding: 27px 27px 75px;
            }

            .project-slide-image {
                display: none;
            }

            .project-stage {
                min-height: 410px;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo base_url('backend/dist/css/investor-portal.css'); ?>?v=20261017-2">
</head>

<body>

<?php $portal_now = new DateTimeImmutable('now', new DateTimeZone('Asia/Dhaka')); $active_section = $active_section ?? 'dashboard'; ?>
<?php $branch_filter_id = (int) ($branch_filter_id ?? 0); ?>
<?php $branch_query = $branch_filter_id > 0 ? '&branch_id=' . $branch_filter_id : ''; ?>

<div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <div class="logo-mark">
                <img src="<?php echo base_url('uploads/hospital_content/logo/1758360761-134516714068ce74b918302!Medimine-color-final-outline.png'); ?>" alt="Medimine Logo" style="width: 70px; margin-left: -16px;">
            </div>
            <div>
                <h1>MEDIMINE</h1>
                <span>Healthcare Ltd.</span>
            </div>
        </div>

        <div class="menu-label">PORTFOLIO</div>
        <nav class="nav">
            <a class="nav-link <?php echo $active_section === 'dashboard' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=dashboard' . $branch_query); ?>" data-section="dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a>
            <a class="nav-link <?php echo $active_section === 'projects' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=projects' . $branch_query); ?>" data-section="projects"><i class="fas fa-lightbulb"></i><span>Project List</span><span class="badge"><?php echo count($portal_projects); ?></span></a>
            <a class="nav-link <?php echo $active_section === 'investment' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=investment' . $branch_query); ?>" data-section="investment"><i class="fas fa-plus-circle"></i><span>Submit Investment</span></a>
            <a class="nav-link <?php echo $active_section === 'portfolio' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=portfolio' . $branch_query); ?>" data-section="portfolio"><i class="fas fa-wallet"></i><span>My Portfolio</span><?php if (!empty($pending_count)): ?><span class="badge"><?php echo $pending_count; ?></span><?php endif; ?></a>
            <a class="nav-link <?php echo $active_section === 'transactions' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=transactions' . $branch_query); ?>" data-section="transactions"><i class="fas fa-receipt"></i><span>Transactions</span></a>
            <!--<a class="nav-link <?php echo $active_section === 'certificates' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=certificates' . $branch_query); ?>" data-section="certificates"><i class="fas fa-award"></i><span>Certificates</span></a>-->
            <!--<a class="nav-link <?php echo !empty($statement_view) ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=transactions&statement=1' . $branch_query); ?>"><i class="fas fa-file-invoice"></i><span>Statement</span></a>-->
            <a class="nav-link <?php echo $active_section === 'documents' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=documents' . $branch_query); ?>" data-section="documents"><i class="fas fa-file-alt"></i><span>Documents</span></a>
        </nav>

        <div class="menu-label">ACCOUNT</div>
        <nav class="nav">
            <a class="nav-link <?php echo $active_section === 'profile' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=profile' . $branch_query); ?>" data-section="profile"><i class="far fa-user"></i><span>Profile</span></a>
            <a class="nav-link <?php echo $active_section === 'settings' ? 'active' : ''; ?>" href="<?php echo base_url('admin/investor?section=settings' . $branch_query); ?>" data-section="settings"><i class="fas fa-sliders-h"></i><span>Settings</span></a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-box">
                <i class="fas fa-headset"></i>
                <strong>Need assistance?</strong>
                <p>Our investment support team is available to help you.</p>
                <a class="support-link" href="<?php echo base_url('contact-us'); ?>">Contact Support <i class="fas fa-external-link-alt"></i></a>
            </div>
            <nav class="nav"><a class="nav-link" href="<?php echo base_url('site/logout'); ?>"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></nav>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Open navigation" aria-controls="sidebar" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <div class="breadcrumb">
                Investor Portal <strong>/ <span id="breadcrumbTitle"><?php echo !empty($statement_view) ? 'Statement' : ucwords(str_replace('_', ' ', $active_section)); ?></span></strong>
            </div>

            <div class="top-actions">
                <form class="branch-filter" method="get" action="<?php echo base_url('admin/investor'); ?>">
                    <input type="hidden" name="section" value="<?php echo html_escape($active_section); ?>">
                    <label for="branch_filter">Branch</label>
                    <select id="branch_filter" name="branch_id" onchange="this.form.submit()">
                        <option value="0">All My Branches</option>
                        <?php foreach (($branches ?? []) as $branch): ?>
                            <option value="<?php echo (int) $branch['id']; ?>" <?php echo $branch_filter_id === (int) $branch['id'] ? 'selected' : ''; ?>><?php echo html_escape($branch['branch_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <a class="icon-button" aria-label="Investment certificates" href="<?php echo base_url('admin/investor?section=certificates'); ?>"><i class="fas fa-award"></i></a>

                <div class="user-menu">
                    <button class="user-button" id="userButton" type="button">
                        <div class="user-avatar"><?php if (!empty($investor['profile_image_id'])): ?><img src="<?php echo base_url('admin/investor/account_document/'.(int)$investor['profile_image_id']); ?>" alt="Profile photo" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;"><?php else: ?>
                            <?php 
                                $name = $investor['display_name'] ?? ($investor['name'] ?? 'Investor');
                                $name_parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY);
                                $initials = implode('', array_map(function($word) {
                                    return strtoupper($word[0]);
                                }, $name_parts));
                                echo substr($initials, 0, 2);
                            ?>
                        <?php endif; ?></div>

                        <div class="user-info">
                            <strong><?php echo html_escape($investor['display_name'] ?? ($investor['name'] ?? 'Investor')); ?></strong>
                            <span><?php echo $investor['role_name'] ?? 'Investor'; ?></span>
                        </div>

                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="user-dropdown" id="userDropdown">
                        <a class="nav-link" href="#" data-section="profile" style="background:transparent; color:var(--text);">
                            <i class="far fa-user"></i>
                            My Profile
                        </a>

                        <a class="nav-link" href="#" data-section="settings" style="background:transparent; color:var(--text);">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>

                        <a class="nav-link" href="<?php echo base_url('site/logout'); ?>" style="background:transparent; color:var(--text);">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="content">
            <?php if ($message = $this->session->flashdata('success')): ?><div class="alert-success" role="status"><?php echo html_escape($message); ?></div><?php endif; ?>
            <?php if ($message = $this->session->flashdata('error')): ?><div class="alert-error" role="alert"><?php echo html_escape($message); ?></div><?php endif; ?>

            <!-- ==================== DASHBOARD ==================== -->
            <?php if ($active_section === 'dashboard'): ?>
            <section class="page-section <?php echo $active_section === 'dashboard' ? 'active' : ''; ?>" id="dashboard">
                <div class="page-heading">
                    <div>
                        <h2>Good <?php 
                            $hour = (int) $portal_now->format('H');
                            if ($hour < 12) echo 'Morning';
                            elseif ($hour < 17) echo 'Afternoon';
                            else echo 'Evening';
                        ?>, <?php echo html_escape($investor['display_name'] ?? ($investor['name'] ?? 'Investor')); ?></h2>
                        <p>Here is an overview of your investment portfolio.</p>
                    </div>

                    <div class="date-box">
                        <i class="far fa-calendar"></i>
                        &nbsp; <?php echo $portal_now->format('d F Y'); ?>
                    </div>
                </div>

                <!-- Balance Card -->
                <section class="balance-card">
                    <div class="balance-top">
                        <span>
                            <i class="fas fa-wallet"></i>
                            Approved investment total
                        </span>

                        <button class="icon-button" type="button"
                                style="color:#fff"
                                onclick="toggleBalance()" aria-label="Toggle investment amount visibility">
                            <i class="far fa-eye" id="balanceEye"></i>
                        </button>
                    </div>

                    <div class="balance-amount">
                        <small>Recorded principal</small>
                        <strong id="balanceValue">BDT <?php echo number_format($investment_summary->total_invested ?? 0, 2); ?></strong>
                    </div>

                    <div class="balance-bottom">
                        <div class="balance-stat">
                            <span>Total invested</span>
                            <strong>BDT <?php echo number_format($investment_summary->total_invested ?? 0, 2); ?></strong>
                        </div>

                        <div class="balance-stat">
                            <span>Profit earned</span>
                            <strong class="up">
                                <i class="fas fa-arrow-up"></i>
                                BDT <?php echo number_format($total_profits ?? 0, 2); ?>
                            </strong>
                        </div>

                        <div class="balance-stat">
                            <span>Return rate</span>
                            <strong class="up">
                                <?php 
                                    $total_invested = $investment_summary->total_invested ?? 0;
                                    $return_rate = $total_invested > 0 ? (($total_profits ?? 0) / $total_invested) * 100 : 0;
                                    echo number_format($return_rate, 2);
                                ?>%
                            </strong>
                        </div>
                    </div>
                </section>

                <!-- Metric Cards -->
                <div class="grid-four">
                    <div class="metric-card">
                        <div class="metric-icon blue-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <span>Total Investments</span>
                        <strong><?php echo $total_investments ?? 0; ?></strong>
                        <small><?php echo $approved_count ?? 0; ?> approved</small>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon green-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span>Recorded return</span>
                        <strong>
                            <?php 
                                $total_invested = $investment_summary->total_invested ?? 0;
                                $return_rate = $total_invested > 0 ? (($total_profits ?? 0) / $total_invested) * 100 : 0;
                                echo number_format($return_rate, 2);
                            ?>%
                        </strong>
                        <small>Total recorded profit / approved investment</small>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon orange-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <span>Pending approval</span><strong>BDT <?php echo number_format((float) ($investment_summary->pending_amount ?? 0), 2); ?></strong><small><?php echo (int) ($pending_count ?? 0); ?> investments awaiting review</small>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon purple-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span>Approved investments</span><strong><?php echo (int) ($approved_count ?? 0); ?></strong><small>Included in your investment certificate</small>
                    </div>
                </div>

                <!-- Two Column Layout -->
                <div class="two-columns">
                    <!-- Portfolio Performance -->
                    <div class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Portfolio Performance</h3>
                                <p>Approved investment deposits by month</p>
                            </div>
                            <select onchange="updateChart(this.value)">
                                <option value="7" <?php echo $this->input->get('months') !== '12' ? 'selected' : ''; ?>>Last 7 months</option>
                                <option value="12" <?php echo $this->input->get('months') === '12' ? 'selected' : ''; ?>>Last 12 months</option>
                            </select>
                        </div>

                        <div class="chart-area">
                            <div class="chart-grid">
                                <span></span><span></span><span></span><span></span><span></span>
                            </div>
                            <div class="chart-bars" id="chartBars">
                                <?php 
                                    $chart_months = $this->input->get('months') === '12' ? 12 : 7;
                                    $chart_start = date('Y-m-01', strtotime('-' . ($chart_months - 1) . ' months'));
                                    $this->db->select("DATE_FORMAT(payment_date, '%Y-%m') AS month_key, SUM(investment_amount) AS amount", false)
                                        ->where('staff_id', $current_staff_id)->where('status', 'Approved')->where('payment_date >=', $chart_start)->group_by('month_key');
                                    if ($branch_filter_id > 0) $this->db->where('hospital_branch_id', $branch_filter_id);
                                    $monthly_totals = array_column($this->db->get('entry_investment')->result_array(), 'amount', 'month_key');
                                    $chart_data = []; $max_value = 0;
                                    for ($i = $chart_months - 1; $i >= 0; $i--) {
                                        $month_time = strtotime('-' . $i . ' months', strtotime(date('Y-m-01')));
                                        $total = (float) ($monthly_totals[date('Y-m', $month_time)] ?? 0);
                                        $chart_data[] = ['month' => date('M', $month_time), 'amount' => $total];
                                        $max_value = max($max_value, $total);
                                    }
                                    $max_value = max($max_value, 10000);
                                    foreach ($chart_data as $data):
                                        $height = $max_value > 0 ? ($data['amount'] / $max_value) * 90 : 5;
                                        $height = max($height, 5);
                                ?>
                                    <div class="chart-column">
                                        <div class="chart-bar" style="height:<?php echo $height; ?>%"></div>
                                        <small><?php echo $data['month']; ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Asset Allocation -->
                    <div class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Asset Allocation</h3>
                                <p>Distribution of your portfolio</p>
                            </div>
                        </div>
                        <div class="allocation">
                            <?php
                                $this->db->select('investment_information.investment_type, SUM(entry_investment.investment_amount) as total')
                                    ->from('entry_investment')->join('investment_information', 'investment_information.id = entry_investment.investment_information_id', 'left')
                                    ->where('entry_investment.staff_id', $current_staff_id)->where('entry_investment.status', 'Approved')
                                    ->group_by('investment_information.investment_type')->order_by('total', 'DESC');
                                if ($branch_filter_id > 0) $this->db->where('entry_investment.hospital_branch_id', $branch_filter_id);
                                $allocation_data = $this->db->get()->result_array();
                                $allocation_total = array_sum(array_column($allocation_data, 'total'));
                                $colors = array('#087f75', '#82b59c', '#d4af62', '#7f91ad', '#b7c9bb');
                                $stops = array(); $position = 0;
                                foreach ($allocation_data as $index => $item) {
                                    $next = $position + ($allocation_total > 0 ? $item['total'] / $allocation_total * 100 : 0);
                                    $stops[] = $colors[$index % count($colors)] . ' ' . round($position, 3) . '% ' . round($next, 3) . '%';
                                    $position = $next;
                                }
                            ?>
                            <div class="donut" style="background:<?php echo $allocation_total > 0 ? 'conic-gradient(' . implode(',', $stops) . ')' : '#e5eeea'; ?>;">
                                <div class="donut-center"><strong><?php echo $allocation_total > 0 ? '100%' : '0%'; ?></strong><span>Approved portfolio</span></div>
                            </div>
                            <?php foreach ($allocation_data as $index => $item): ?>
                                <div class="legend-item"><div class="legend-name"><span class="legend-dot" style="background:<?php echo $colors[$index % count($colors)]; ?>"></span><?php echo html_escape($item['investment_type'] ?: 'General Investment'); ?></div><strong><?php echo number_format($allocation_total > 0 ? $item['total'] / $allocation_total * 100 : 0, 1); ?>%</strong></div>
                            <?php endforeach; ?>
                            <?php if (!$allocation_data): ?><p class="empty-state">No approved investments to display.</p><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Recent Transactions</h3>
                            <p>Your latest account activity</p>
                        </div>
                        <a href="<?php echo base_url('admin/investor?section=transactions' . $branch_query); ?>">
                            View all <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="transaction-list">
                        <?php 
                            $transactions = [];
                            $investments_query = $this->db
                                ->select('"investment" as type, id, investment_amount as amount, status, payment_date as created_at, payment_method')
                                ->where('staff_id', $current_staff_id)
                                ->order_by('created_at', 'DESC')
                                ->limit(3)
                                ;
                            if ($branch_filter_id > 0) $this->db->where('hospital_branch_id', $branch_filter_id);
                            $investments_query = $this->db->get('entry_investment');
                            $investments = $investments_query ? $investments_query->result_array() : [];
                            $profits_query = $this->db
                                ->select('"profit" as type, id, amount, status, created_at')
                                ->where('staff_id', $current_staff_id)
                                ->order_by('created_at', 'DESC')
                                ->limit(2)
                                ;
                            if ($branch_filter_id > 0) $this->db->where('hospital_branch_id', $branch_filter_id);
                            $profits_query = $this->db->get('investor_profit');
                            $profits = $profits_query ? $profits_query->result_array() : [];
                            $transactions = array_merge($investments, $profits);
                            usort($transactions, function($a, $b) {
                                return strtotime($b['created_at']) - strtotime($a['created_at']);
                            });
                            $transactions = array_slice($transactions, 0, 5);
                        ?>
                        <?php if (!empty($transactions)): ?>
                            <?php foreach ($transactions as $trans): ?>
                                <?php if ($trans['type'] == 'investment'): ?>
                                    <div class="transaction">
                                        <div class="transaction-icon deposit">
                                            <i class="fas fa-arrow-down"></i>
                                        </div>
                                        <div class="transaction-info">
                                            <strong>Investment <?php echo $trans['payment_method'] ?? 'Deposit'; ?></strong>
                                            <span><?php echo date('d M Y', strtotime($trans['created_at'])); ?></span>
                                        </div>
                                        <div class="transaction-amount">
                                            <strong>+ BDT <?php echo number_format($trans['amount'], 2); ?></strong>
                                            <span class="status <?php echo strtolower($trans['status']); ?>">
                                                <?php echo $trans['status']; ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="transaction">
                                        <div class="transaction-icon <?php echo $trans['status'] == 'Paid' ? 'deposit' : 'withdraw'; ?>">
                                            <i class="fas fa-arrow-<?php echo $trans['status'] == 'Paid' ? 'down' : 'up'; ?>"></i>
                                        </div>
                                        <div class="transaction-info">
                                            <strong>Profit Distribution</strong>
                                            <span><?php echo date('d M Y', strtotime($trans['created_at'])); ?></span>
                                        </div>
                                        <div class="transaction-amount">
                                            <strong><?php echo $trans['status'] == 'Paid' ? '+' : ''; ?> BDT <?php echo number_format($trans['amount'], 2); ?></strong>
                                            <span class="status <?php echo strtolower($trans['status']); ?>">
                                                <?php echo $trans['status']; ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-receipt"></i>
                                <p>No transactions found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== PROJECT LIST ==================== -->
            <?php if ($active_section === 'projects'): ?>
            <section class="page-section active" id="projects">
                <div class="page-heading">
                    <div><h2>Healthcare Project List</h2><p>Explore diagnostic centres and neighbourhood GP health points across Arshinagar, Rajshahi and Khulna.</p></div>
                    <div class="date-box"><i class="fas fa-hospital"></i> <?php echo count($portal_projects); ?> branch profiles · 3 locations</div>
                </div>
                <div class="projects-layout">
                    <aside class="project-sidebar" aria-label="Select a project">
                        <span>All branch projects</span>
                        <?php foreach ($portal_projects as $index=>$project): ?>
                        <button class="project-tab <?php echo $index===0?'active':''; ?>" type="button" data-project-index="<?php echo $index; ?>">
                            <span class="project-tab-icon"><i class="fas <?php echo strpos($project['model'],'Diagnostic')!==FALSE?'fa-microscope':'fa-clinic-medical'; ?>"></i></span>
                            <span><strong><?php echo html_escape($project['city']); ?></strong><small><?php echo html_escape($project['model']); ?></small></span>
                        </button>
                        <?php endforeach; ?>
                    </aside>
                    <div>
                        <div class="project-stage" id="projectStage" aria-live="polite">
                            <?php foreach ($portal_projects as $index=>$project): ?>
                            <article class="project-slide <?php echo $index===0?'active':''; ?>">
                                <div class="project-slide-copy">
                                    <span class="project-kicker"><i class="fas fa-map-marker-alt"></i> <?php echo html_escape($project['city'].' · '.$project['model']); ?></span>
                                    <h3><?php echo html_escape($project['title']); ?></h3>
                                    <p><?php echo html_escape($project['summary']); ?></p>
                                    <div class="project-facts"><div><span>Location</span><strong><?php echo html_escape($project['city']); ?></strong></div><div><span>Care model</span><strong><?php echo strpos($project['model'],'Diagnostic')!==FALSE?'GP Based Diagnostic Centre':'GP Health Point'; ?></strong></div></div>
                                    <a class="project-view-button" href="<?php echo html_escape($project['url']); ?>" target="_blank" rel="noopener">View project brief <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <img class="project-slide-image" src="<?php echo html_escape($project['image']); ?>" alt="<?php echo html_escape($project['title']); ?>" loading="lazy">
                            </article>
                            <?php endforeach; ?>
                            <div class="project-controls">
                                <?php foreach ($portal_projects as $index=>$project): ?>
                                <button class="project-dot <?php echo $index===0?'active':''; ?>" type="button" data-project-dot="<?php echo $index; ?>" aria-label="<?php echo html_escape('Show '.$project['title']); ?>"></button>
                                <?php endforeach; ?>
                                <button class="project-arrow" type="button" id="projectNext" aria-label="Next project"><i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>
                        <div class="projects-note"><i class="fas fa-info-circle"></i> Branch profiles describe the care and development model. Site details, staffing, operating status and financial projections are provided through verified branch proposals.</div>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== SUBMIT INVESTMENT ==================== -->
            <?php if ($active_section === 'investment'): ?>
            <section class="page-section <?php echo $active_section === 'investment' ? 'active' : ''; ?>" id="investment">
                <div class="page-heading">
                    <div>
                        <h2>Submit Investment</h2>
                        <p>Enter the investment details for your account.</p>
                    </div>
                </div>



                <div class="panel" id="investmentFormPanel">
                    <div class="panel-header">
                        <div>
                            <h3>Submit Investment</h3>
                            <p>Enter the investment details for your account.</p>
                        </div>
                        <button type="button" onclick="window.showSection('portfolio')">Close</button>
                    </div>
                    <?php echo form_open_multipart('admin/investor/add_investment', array('class' => 'form-panel')); ?>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="investment_type">Investment Type <span>*</span></label>
                                <div class="field-control">
                                    <i class="fas fa-chart-line"></i>
                                    <select id="investment_type" name="investment_type" required>
                                        <option value="">Select Type</option>
                                        <?php foreach (array('Branch investment', 'Branch adviser', 'Company shareholder', 'Company adviser', 'Monthly DPS module', 'Fixed term', 'As per scheme', 'Advanced health deposit', 'Social responsibility payment') as $plan_name): ?>
                                            <option value="<?php echo html_escape($plan_name); ?>" <?php echo set_select('investment_type', $plan_name); ?>><?php echo html_escape($plan_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="hospital_branch_id">Branch</label>
                                <div class="field-control">
                                    <i class="fas fa-code-branch"></i>
                                    <select id="hospital_branch_id" name="hospital_branch_id" required>
                                        <option value="">Select branch</option>
                                        <?php foreach (($investment_branches ?? $branches ?? []) as $branch): ?>
                                            <option value="<?php echo (int)$branch['id']; ?>" <?php echo set_select('hospital_branch_id', (string)$branch['id']); ?>><?php echo html_escape($branch['branch_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="investment_amount">Amount (BDT)</label>
                                <div class="field-control">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <input id="investment_amount" type="number" name="investment_amount" min="0.01" step="0.01" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="payment_method">Payment Method</label>
                                <div class="field-control">
                                    <i class="fas fa-wallet"></i>
                                    <select id="payment_method" name="payment_method" required>
                                    <option value="">Select method</option>
                                    <optgroup label="Mobile Banking (MFS)">
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket (DBBL)</option>
                                        <option value="Upay">Upay</option>
                                        <option value="CellFin">CellFin</option>
                                    </optgroup>
                                    <optgroup label="Banking and Traditional">
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Cheque">Cheque / Pay Order</option>
                                        <option value="Cash">Cash Deposit</option>
                                    </optgroup>
                                    <optgroup label="Cards and Online">
                                        <option value="Debit / Credit Card">Debit / Credit Card</option>
                                        <option value="Online Gateway">Online Payment Gateway</option>
                                    </optgroup>
                                    <optgroup label="Others">
                                        <option value="Other">Other</option>
                                    </optgroup>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="payment_date">Payment Date</label>
                                <div class="field-control">
                                    <i class="fas fa-calendar-alt"></i>
                                    <input id="payment_date" type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="document">Payment Document</label>
                                <div class="field-control">
                                    <i class="fas fa-paperclip"></i>
                                    <input id="document" type="file" name="document[]" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" multiple>
                                </div>
                            </div>
                            <div class="form-group full">
                                <label for="investment_note">Note</label>
                                <div class="field-control">
                                    <i class="fas fa-sticky-note textarea-icon"></i>
                                    <textarea id="investment_note" name="note" rows="3" placeholder="Any additional notes about this investment..."></textarea>
                                </div>
                            </div>
                        </div>
                        <button class="primary-button" type="submit"><i class="fas fa-paper-plane"></i> Submit Investment</button>
                    </form>
                </div>

            </section>
            <?php endif; ?>

            <!-- ==================== PORTFOLIO ==================== -->
            <?php if ($active_section === 'portfolio'): ?>
            <section class="page-section <?php echo $active_section === 'portfolio' ? 'active' : ''; ?>" id="portfolio">
                <div class="page-heading">
                    <div>
                        <h2>My Portfolio</h2>
                        <p>Review your current investment holdings and performance.</p>
                    </div>
                    <a class="primary-button" href="<?php echo base_url('admin/investor?section=investment' . $branch_query); ?>">
                        <i class="fas fa-plus"></i> New Investment
                    </a>
                </div>

                <div class="summary-grid">
                    <button type="button" class="summary-box total-card status-filter active" data-filter="all" aria-pressed="true">
                        <span>Total Investments</span>
                        <strong><?php echo $total_investments ?? 0; ?></strong>
                    </button>
                    <button type="button" class="summary-box approved-card status-filter" data-filter="approved" aria-pressed="false">
                        <span>Approved Investments</span>
                        <strong><?php echo $approved_count ?? 0; ?></strong>
                    </button>
                    <button type="button" class="summary-box pending-card status-filter" data-filter="pending" aria-pressed="false">
                        <span>Pending Investments</span>
                        <strong><?php echo $pending_count ?? 0; ?></strong>
                    </button>
                    <button type="button" class="summary-box denied-card status-filter" data-filter="denied" aria-pressed="false">
                        <span>Denied Investments</span>
                        <strong><?php echo $denied_count ?? 0; ?></strong>
                    </button>
                    <div class="summary-box">
                        <span>Approved Amount</span>
                        <strong>BDT <?php echo number_format($investment_summary->total_invested ?? 0, 2); ?></strong>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3 id="investmentTableTitle">Investment Details</h3>
                            <p>Details of all your investments</p>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>SL No.</th>
                                    <th>Investment</th>
                                    <th>Invested Amount</th>
                                    <th>Payment date</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $holdings_query = $this->db
                                        ->select('entry_investment.*, investment_information.investment_type')
                                        ->from('entry_investment')
                                        ->join('investment_information', 'investment_information.id = entry_investment.investment_information_id', 'left')
                                        ->where('entry_investment.staff_id', $current_staff_id)
                                        ;
                                    if ($branch_filter_id > 0) $this->db->where('entry_investment.hospital_branch_id', $branch_filter_id);
                                    $holdings_query = $this->db->get();
                                    $holdings = $holdings_query ? $holdings_query->result_array() : [];
                                    if (!empty($holdings)):
                                        foreach ($holdings as $serial_number => $holding):

                                ?>
                                    <tr data-investment-status="<?php echo strtolower($holding['status'] ?? ''); ?>">
                                        <td><?php echo $serial_number + 1; ?></td>
                                        <td><?php echo $holding['investment_type'] ?? 'General Investment'; ?></td>
                                        <td>BDT <?php echo number_format($holding['investment_amount'], 2); ?></td>
                                        <td><?php echo html_escape($holding['payment_date'] ?? 'Not recorded'); ?></td>
                                        <td>#<?php echo (int) $holding['id']; ?></td>
                                        <td><span class="status <?php echo strtolower($holding['status'] ?? ''); ?>"><?php echo $holding['status'] ?? 'Unknown'; ?></span></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">
                                            <i class="far fa-folder-open" style="font-size:24px;display:block;margin-bottom:10px;"></i>
                                            No investments found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr id="investmentFilterEmpty" hidden>
                                    <td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">
                                        <i class="far fa-folder-open" style="font-size:24px;display:block;margin-bottom:10px;"></i>
                                        No investments found for this status.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== TRANSACTIONS ==================== -->
            <?php if ($active_section === 'transactions'): ?>
            <section class="page-section <?php echo $active_section === 'transactions' ? 'active' : ''; ?>" id="transactions">
                <div class="page-heading">
                    <div>
                            <h2><?php echo !empty($statement_view) ? 'Investor Statement' : 'Transactions'; ?></h2>
                            <p><?php echo !empty($statement_view) ? 'Complete investment and profit history for the selected branch.' : 'View your deposits, withdrawals and account activity.'; ?></p>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Transaction History</h3>
                            <p>All recent financial activity</p>
                        </div>
                        <a class="primary-button" href="<?php echo base_url('admin/investor/export_transactions?branch_id=' . $branch_filter_id); ?>">
                            <i class="fas fa-download"></i> Export
                        </a>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>SL No.</th>
                                    <th>Transaction</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $all_transactions_query = $this->db
                                        ->select('"investment" as type, investment_amount as amount, status, payment_date as created_at, payment_method as reference')
                                        ->where('staff_id', $current_staff_id)
                                        ;
                                    if ($branch_filter_id > 0) $this->db->where('hospital_branch_id', $branch_filter_id);
                                    $all_transactions_query = $this->db->get('entry_investment');
                                    $all_transactions = $all_transactions_query ? $all_transactions_query->result_array() : [];
                                    $profit_trans_query = $this->db
                                        ->select('"profit" as type, amount, status, created_at, "Profit Distribution" as reference')
                                        ->where('staff_id', $current_staff_id)
                                        ;
                                    if ($branch_filter_id > 0) $this->db->where('hospital_branch_id', $branch_filter_id);
                                    $profit_trans_query = $this->db->get('investor_profit');
                                    $profit_trans = $profit_trans_query ? $profit_trans_query->result_array() : [];
                                    $all = array_merge($all_transactions, $profit_trans);
                                    usort($all, function($a, $b) {
                                        return strtotime($b['created_at']) - strtotime($a['created_at']);
                                    });
                                    $all = array_slice($all, 0, 20);
                                ?>
                                <?php if (!empty($all)): ?>
                                    <?php foreach ($all as $serial_number => $t): ?>
                                        <tr>
                                            <td><?php echo $serial_number + 1; ?></td>
                                            <td><?php echo ucfirst($t['type']); ?></td>
                                            <td><?php echo $t['reference'] ?? 'N/A'; ?></td>
                                            <td><?php echo date('d M Y', strtotime($t['created_at'])); ?></td>
                                            <td><?php echo $t['type'] == 'profit' ? '' : ($t['status'] == 'Approved' ? '+' : ''); ?> BDT <?php echo number_format($t['amount'], 2); ?></td>
                                            <td><span class="status <?php echo strtolower($t['status']); ?>"><?php echo $t['status']; ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">
                                            <i class="fas fa-receipt" style="font-size:24px;display:block;margin-bottom:10px;"></i>
                                            No transactions found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <?php if ($active_section === 'certificates'): ?>
            <section class="page-section <?php echo $active_section === 'certificates' ? 'active' : ''; ?>" id="certificates">
                <div class="page-heading"><div><span class="eyebrow">YOUR INVESTMENT RECORD</span><h2>Investment certificate</h2><p>One consolidated acknowledgement. Every saved version, always available.</p></div></div>
                <div class="certificate-grid">
                    <div class="panel certificate-actions"><span class="eyebrow">CONSOLIDATED PORTFOLIO</span><h3>Your investment, acknowledged.</h3>
                        <p>All your approved investments are combined into one certificate, across every branch. Payment methods and individual transactions are excluded.</p>
                        <div class="certificate-total"><small>Total approved investment</small><strong>BDT <?php echo number_format((float) ($certificate_summary['total_amount'] ?? 0), 2); ?></strong><span><?php echo (int) ($certificate_summary['investment_count'] ?? 0); ?> approved investments · All branches</span></div>
                        <?php if ((float) ($certificate_summary['total_amount'] ?? 0) > 0): ?>
                            <?php echo form_open('admin/investor/generate_certificate', array('class' => 'certificate-form')); ?>
                                <input type="hidden" name="certificate_token" value="<?php echo html_escape($certificate_token ?? ''); ?>">
                                <button class="primary-button" type="submit"><i class="fas fa-award"></i> Generate current certificate</button>
                            </form><small class="muted">Unchanged details reuse your latest version. Updated details create a new saved version.</small>
                        <?php else: ?><div class="empty-state">Your certificate will be available once an investment is approved.</div><?php endif; ?>
                    </div>
                </div>
                <div class="panel"><div class="panel-header"><div><h3>Certificate history</h3><p>Saved PDFs keep the name and approved total recorded when generated.</p></div><span class="status-badge"><?php echo (int) ($certificate_count ?? 0); ?> versions</span></div>
                    <div class="table-wrapper"><table><thead><tr><th>Version / Reference</th><th>Generated on</th><th>Total acknowledged</th><th>Download</th></tr></thead><tbody>
                    <?php foreach (($certificate_versions ?? array()) as $certificate): ?>
                        <tr><td><strong>Version <?php echo (int) $certificate['version']; ?></strong><br><small><?php echo html_escape($certificate['reference']); ?></small></td><td><?php echo html_escape($certificate['generated_at']); ?> <small>BD time</small></td><td>BDT <?php echo number_format((float) $certificate['total_amount'], 2); ?></td><td><a class="secondary-button" target="_blank" rel="noopener" href="<?php echo base_url('admin/investor/acknowledgement/' . (int) $certificate['id']); ?>"><i class="fas fa-download"></i> Download PDF</a></td></tr>
                    <?php endforeach; ?>
                    <?php if (empty($certificate_versions)): ?><tr><td colspan="4" class="empty-state">No saved certificates yet. Generate your first acknowledgement above.</td></tr><?php endif; ?>
                    </tbody></table></div>
                    <div class="history-pagination">
                        <?php if (($certificate_page ?? 1) > 1): ?><a class="secondary-button" href="<?php echo base_url('admin/investor?section=certificates&certificate_page=' . ($certificate_page - 1)); ?>">Previous</a><?php endif; ?>
                        <?php if (($certificate_count ?? 0) > ($certificate_page ?? 1) * 20): ?><a class="secondary-button" href="<?php echo base_url('admin/investor?section=certificates&certificate_page=' . ($certificate_page + 1)); ?>">Next</a><?php endif; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== DOCUMENTS ==================== -->
            <?php if ($active_section === 'documents'): ?>
            <section class="page-section <?php echo $active_section === 'documents' ? 'active' : ''; ?>" id="documents">
                <div class="page-heading">
                    <div>
                        <h2>Documents</h2>
                        <p>Access your investment statements and account documents.</p>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Available Documents</h3>
                            <p>Download your latest statements and certificates</p>
                        </div>
                    </div>
                    <div class="document-list">
                        <?php 
                            $documents_query = $this->db
                                ->select('investment_document.*, entry_investment.investment_amount')
                                ->from('investment_document')
                                ->join('entry_investment', 'entry_investment.id = investment_document.entry_investment_id')
                                ->where('entry_investment.staff_id', $current_staff_id)
                                ->order_by('investment_document.uploaded_at', 'DESC')
                                ;
                            if ($branch_filter_id > 0) $this->db->where('entry_investment.hospital_branch_id', $branch_filter_id);
                            $documents_query = $this->db->get();
                            $docs = $documents_query ? $documents_query->result_array() : [];
                        ?>
                        <?php if (!empty($docs)): ?>
                            <?php foreach ($docs as $doc): ?>
                                <div class="document-card">
                                    <div class="document-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo $doc['document']; ?></strong>
                                        <span>Uploaded: <?php echo date('d M Y', strtotime($doc['uploaded_at'])); ?></span>
                                    </div>
                                    <a href="<?php echo base_url('uploads/investor_documents/' . $doc['document']); ?>" target="_blank" style="margin-left:auto; color:var(--primary);">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="grid-column: 1 / -1; text-align:center; padding:30px; color:var(--muted);">
                                <i class="far fa-file" style="font-size:40px;display:block;margin-bottom:15px;opacity:0.5;"></i>
                                No documents found.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== PROFILE ==================== -->
            <?php if ($active_section === 'profile'): ?>
            <section class="page-section <?php echo $active_section === 'profile' ? 'active' : ''; ?>" id="profile">
                <div class="page-heading">
                    <div>
                        <h2>My Profile</h2>
                        <p>Manage your personal information and contact details.</p>
                    </div>
                </div>



                <div class="profile-layout">
                    <div class="profile-summary">
                        <div class="large-avatar"><?php if (!empty($investor['profile_image_id'])): ?><img src="<?php echo base_url('admin/investor/account_document/'.(int)$investor['profile_image_id']); ?>" alt="Profile photo" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;"><?php else: ?>
                            <?php 
                                $name = $investor['display_name'] ?? ($investor['name'] ?? 'Investor');
                                $name_parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY);
                                $initials = implode('', array_map(function($word) {
                                    return strtoupper($word[0]);
                                }, $name_parts));
                                echo substr($initials, 0, 2);
                            ?>
                        <?php endif; ?></div>
                        <h3><?php echo html_escape($investor['display_name'] ?? ($investor['name'] ?? 'Investor')); ?></h3>
                        <p><?php echo $investor['role_name'] ?? 'Investor'; ?></p>
                        <p>Member since <?php echo date('F Y', strtotime($investor['created_at'] ?? 'now')); ?></p>
                        <hr style="border:1px solid var(--border); margin:16px 0;">
                        <div style="text-align:left;">
                            <p><strong>Branch:</strong> <?php echo $investor['branch_name'] ?? 'N/A'; ?></p>
                            <p><strong>Status:</strong> <span class="status <?php echo strtolower($investor['status'] ?? 'pending'); ?>"><?php echo $investor['status'] ?? 'Pending'; ?></span></p>
                            <p><strong>Email:</strong> <?php echo $investor['email'] ?? 'N/A'; ?></p>
                            <p><strong>Phone:</strong> <?php echo $investor['contact_no'] ?? 'N/A'; ?></p>
                        </div>
                    </div>

                    <div class="form-panel">
                        <h3>Investor information</h3>
                        <?php echo form_open('admin/investor/profile'); ?>
                            <div class="profile-steps" aria-label="Profile form steps">
                                <div class="profile-step-indicator active" data-profile-step="1" onclick="return window.goToProfileStep(1);">1. Personal</div>
                                <div class="profile-step-indicator" data-profile-step="2" onclick="return window.goToProfileStep(2);">2. Contact</div>
                                <div class="profile-step-indicator" data-profile-step="3" onclick="return window.goToProfileStep(3);">3. Finance</div>
                                <div class="profile-step-indicator" data-profile-step="4" onclick="return window.goToProfileStep(4);">4. Social Media</div>
                            </div>
                            <div class="form-grid">
                                <div class="profile-step active" data-profile-panel="1">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" name="name" value="<?php echo html_escape(set_value('name', $investor['name'] ?? '')); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Surname</label>
                                    <input type="text" name="surname" value="<?php echo html_escape(set_value('surname', $investor['surname'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Father Name</label>
                                    <input type="text" name="father_name" value="<?php echo html_escape(set_value('father_name', $investor['father_name'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Mother Name</label>
                                    <input type="text" name="mother_name" value="<?php echo html_escape(set_value('mother_name', $investor['mother_name'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" value="<?php echo html_escape(set_value('email', $investor['email'] ?? '')); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" name="contact_no" value="<?php echo html_escape(set_value('contact_no', $investor['contact_no'] ?? '')); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Emergency Contact</label>
                                    <input type="text" name="emergency_contact_no" value="<?php echo html_escape(set_value('emergency_contact_no', $investor['emergency_contact_no'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Date of Birth (locked)</label>
                                    <input type="date" value="<?php echo html_escape($investor['dob'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Gender (locked)</label>
                                    <input type="text" value="<?php echo html_escape($investor['gender'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Marital Status</label>
                                    <input type="text" name="marital_status" value="<?php echo html_escape(set_value('marital_status', $investor['marital_status'] ?? '')); ?>">
                                </div>
                                </div>
                                <div class="profile-step" data-profile-panel="2">
                                <div class="form-group">
                                    <label>Branch (locked)</label>
                                    <input type="text" value="<?php echo html_escape($investor['branch_name'] ?? 'N/A'); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Account Status (locked)</label>
                                    <input type="text" value="<?php echo html_escape($investor['status'] ?? 'Pending'); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>WhatsApp Status</label>
                                    <select name="whatsapp_status">
                                        <option value="Yes" <?php echo ($investor['whatsapp_status'] ?? '') === 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                        <option value="No" <?php echo ($investor['whatsapp_status'] ?? '') === 'No' ? 'selected' : ''; ?>>No</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Role (locked)</label>
                                    <input type="text" value="<?php echo html_escape($investor['role_name'] ?? 'Investor'); ?>" readonly>
                                </div>
                                <div class="form-group full">
                                    <label>Local Address</label>
                                    <textarea name="local_address" rows="2"><?php echo html_escape(set_value('local_address', $investor['local_address'] ?? '')); ?></textarea>
                                </div>
                                <div class="form-group full">
                                    <label>Permanent Address</label>
                                    <textarea name="permanent_address" rows="2"><?php echo html_escape(set_value('permanent_address', $investor['permanent_address'] ?? '')); ?></textarea>
                                </div>
                                <div class="form-group full">
                                    <label>Note</label>
                                    <textarea name="note" rows="2"><?php echo html_escape(set_value('note', $investor['note'] ?? '')); ?></textarea>
                                </div>
                                </div>
                                <div class="profile-step" data-profile-panel="3">
                                <div class="form-group">
                                    <label>Bank Account Number</label>
                                    <input type="text" name="bank_account_no" value="<?php echo html_escape(set_value('bank_account_no', $investor['bank_account_no'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Bank Name</label>
                                    <input type="text" name="bank_name" value="<?php echo html_escape(set_value('bank_name', $investor['bank_name'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Routing number</label>
                                    <input type="text" name="ifsc_code" value="<?php echo html_escape(set_value('ifsc_code', $investor['ifsc_code'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Bank Branch</label>
                                    <input type="text" name="bank_branch" value="<?php echo html_escape(set_value('bank_branch', $investor['bank_branch'] ?? '')); ?>">
                                </div>
                                </div>
                                <div class="profile-step" data-profile-panel="4">
                                <div class="form-group">
                                    <label>Facebook</label>
                                    <input type="text" name="facebook" value="<?php echo html_escape(set_value('facebook', $investor['facebook'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Twitter</label>
                                    <input type="text" name="twitter" value="<?php echo html_escape(set_value('twitter', $investor['twitter'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>LinkedIn</label>
                                    <input type="text" name="linkedin" value="<?php echo html_escape(set_value('linkedin', $investor['linkedin'] ?? '')); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Instagram</label>
                                    <input type="text" name="instagram" value="<?php echo html_escape(set_value('instagram', $investor['instagram'] ?? '')); ?>">
                                </div>
                                <?php if (!empty($investor['resume'])): ?>
                                    <div class="form-group full">
                                        <label>Resume</label>
                                        <span><?php echo html_escape($investor['resume']); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label>Created At</label>
                                    <input type="text" value="<?php echo html_escape($investor['created_at'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Last Updated</label>
                                    <input type="text" value="<?php echo html_escape($investor['updated_at'] ?? ''); ?>" readonly>
                                </div>
                                </div>
                            </div>
                            <div class="profile-step-actions">
                                <button class="secondary-button" type="button" id="profileStepBack" hidden onclick="return window.moveProfileStep(-1);"><i class="fas fa-arrow-left"></i> Back</button>
                                <button class="primary-button" type="button" id="profileStepNext" onclick="return window.moveProfileStep(1);">Next <i class="fas fa-arrow-right"></i></button>
                                <button class="primary-button" type="submit" id="profileStepSubmit" hidden><i class="fas fa-save"></i> Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- ==================== SETTINGS ==================== -->
            <?php if ($active_section === 'settings'): ?>
            <section class="page-section <?php echo $active_section === 'settings' ? 'active' : ''; ?>" id="settings">
                <div class="page-heading">
                    <div>
                        <h2>Settings</h2>
                        <p>Manage your account password. Update your personal details from Profile.</p>
                    </div>
                </div>

                <div class="panel" style="margin-top:20px;">
                    <div class="panel-header">
                        <div>
                            <h3>Change Password</h3>
                            <p>Update the password used to sign in to your account.</p>
                        </div>
                    </div>
                    <?php echo form_open('admin/investor/profile', array('class' => 'form-panel')); ?>
                        <input type="hidden" name="form_action" value="change_password">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                            </div>
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input id="new_password" type="password" name="new_password" required autocomplete="new-password">
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input id="confirm_password" type="password" name="confirm_password" required autocomplete="new-password">
                            </div>
                        </div>
                        <button class="primary-button" type="submit"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </div>
            </section>
            <?php endif; ?>

        </div>
    </main>
</div>

<!-- Toast Container -->
<div id="toastContainer"></div>

<script>
    (function() {
    // DOM Elements
    const sidebar = document.getElementById("sidebar");
    const mobileMenu = document.getElementById("mobileMenu");
    const userButton = document.getElementById("userButton");
    const userDropdown = document.getElementById("userDropdown");
    const breadcrumbTitle = document.getElementById("breadcrumbTitle");
    const balanceValue = document.getElementById("balanceValue");
    const balanceEye = document.getElementById("balanceEye");

    let balanceVisible = true;

    const sectionTitles = {
        dashboard: "Dashboard",
        investment: "Submit Investment",
        portfolio: "My Portfolio",
        transactions: "Transactions",
        documents: "Documents",
        certificates: "Generate Certificate",
        projects: "Project List",
        profile: "Profile",
        settings: "Settings"
    };

    // Navigation function
    window.showSection = function(sectionName) {
        if (!document.getElementById(sectionName)) {
            const url = new URL(window.location.href);
            url.searchParams.set('section', sectionName);
            url.hash = '';
            url.searchParams.delete('certificate_page');
            window.location.assign(url.toString());
            return;
        }
        // Hide all sections
        document.querySelectorAll(".page-section").forEach(section => {
            section.classList.remove("active");
        });

        // Show target section
        const targetSection = document.getElementById(sectionName);
        if (targetSection) {
            targetSection.classList.add("active");
        }

        // Update nav links
        document.querySelectorAll(".nav-link").forEach(link => {
            link.classList.remove("active");
            if (link.dataset.section === sectionName) {
                link.classList.add("active");
            }
        });

        // Update breadcrumb
        if (breadcrumbTitle) {
            breadcrumbTitle.textContent = sectionTitles[sectionName] || sectionName.charAt(0).toUpperCase() + sectionName.slice(1);
        }

        // Close mobile sidebar
        if (sidebar) {
            sidebar.classList.remove("open");
        }
        document.body.classList.remove("menu-open");

        // Close user dropdown
        if (userDropdown) {
            userDropdown.classList.remove("show");
        }

        // Scroll to top
        window.scrollTo({ top: 0, behavior: "smooth" });
    };

    window.moveProfileStep = function(direction) {
        const panels = document.querySelectorAll('[data-profile-panel]');
        const currentPanel = document.querySelector('[data-profile-panel].active');
        if (!currentPanel || !panels.length) return false;

        const currentIndex = Array.prototype.indexOf.call(panels, currentPanel);
        const nextIndex = Math.max(0, Math.min(currentIndex + direction, panels.length - 1));
        const nextPanel = panels[nextIndex];
        if (direction > 0) {
            const requiredFields = currentPanel.querySelectorAll('[required]');
            for (const field of requiredFields) {
                if (!field.reportValidity()) return false;
            }
        }

        currentPanel.classList.remove('active');
        nextPanel.classList.add('active');
        document.querySelectorAll('[data-profile-step]').forEach(function(indicator, index) {
            indicator.classList.toggle('active', index === nextIndex);
        });
        const backButton = document.getElementById('profileStepBack');
        const nextButton = document.getElementById('profileStepNext');
        const submitButton = document.getElementById('profileStepSubmit');
        if (backButton) backButton.hidden = nextIndex === 0;
        if (nextButton) nextButton.hidden = nextIndex === panels.length - 1;
        if (submitButton) submitButton.hidden = nextIndex !== panels.length - 1;
        return false;
    };

    window.goToProfileStep = function(stepNumber) {
        const panels = document.querySelectorAll('[data-profile-panel]');
        const targetStep = Math.max(1, Math.min(Number(stepNumber), panels.length));
        const currentPanel = document.querySelector('[data-profile-panel].active');
        if (!currentPanel || !panels.length) return false;

        currentPanel.classList.remove('active');
        panels[targetStep - 1].classList.add('active');
        document.querySelectorAll('[data-profile-step]').forEach(function(indicator, index) {
            indicator.classList.toggle('active', index === targetStep - 1);
        });
        const backButton = document.getElementById('profileStepBack');
        const nextButton = document.getElementById('profileStepNext');
        const submitButton = document.getElementById('profileStepSubmit');
        if (backButton) backButton.hidden = targetStep === 1;
        if (nextButton) nextButton.hidden = targetStep === panels.length;
        if (submitButton) submitButton.hidden = targetStep !== panels.length;
        return false;
    };

    // Toggle investment form
    window.toggleInvestmentForm = function() {
        const formPanel = document.getElementById("investmentFormPanel");
        if (formPanel) {
            if (formPanel.style.display === "none" || formPanel.style.display === "") {
                formPanel.style.display = "block";
                // Switch to portfolio section
                window.showSection("portfolio");
                // Scroll to form
                setTimeout(() => {
                    formPanel.scrollIntoView({ behavior: "smooth", block: "start" });
                }, 300);
            } else {
                formPanel.style.display = "none";
            }
        }
    };

    // Toggle balance visibility
    window.toggleBalance = function() {
        balanceVisible = !balanceVisible;
        const originalBalance = "BDT <?php echo number_format($investment_summary->total_invested ?? 0, 2); ?>";
        if (balanceValue) {
            balanceValue.textContent = balanceVisible ? originalBalance : "••••••••••••";
        }
        if (balanceEye) {
            balanceEye.className = balanceVisible ? "far fa-eye" : "far fa-eye-slash";
        }
    };

    // Show toast notification
    window.showToast = function(message) {
        const container = document.getElementById("toastContainer");
        if (!container) return;

        const toast = document.createElement("div");
        toast.className = "toast";
        toast.textContent = message;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = "0";
            toast.style.transition = "opacity 0.5s";
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    };

    // Update chart
    window.updateChart = function(months) {
        const url = new URL(window.location.href);
        url.searchParams.set('months', months === '12' ? '12' : '7');
        window.location.assign(url.toString());
    };

    const projectSlides = document.querySelectorAll('.project-slide');
    const projectTabs = document.querySelectorAll('.project-tab');
    const projectDots = document.querySelectorAll('.project-dot');
    let projectIndex = 0;
    let projectTimer;

    function showProject(index) {
        if (!projectSlides.length) return;
        projectIndex = (index + projectSlides.length) % projectSlides.length;
        projectSlides.forEach(function(slide, slideIndex) {
            slide.classList.toggle('active', slideIndex === projectIndex);
        });
        projectTabs.forEach(function(tab, tabIndex) {
            tab.classList.toggle('active', tabIndex === projectIndex);
        });
        projectDots.forEach(function(dot, dotIndex) {
            dot.classList.toggle('active', dotIndex === projectIndex);
        });
    }

    function startProjectRotation() {
        clearInterval(projectTimer);
        projectTimer = setInterval(function() { showProject(projectIndex + 1); }, 6000);
    }

    projectTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            showProject(Number(this.dataset.projectIndex));
            startProjectRotation();
        });
    });
    projectDots.forEach(function(dot) {
        dot.addEventListener('click', function() {
            showProject(Number(this.dataset.projectDot));
            startProjectRotation();
        });
    });
    const projectNext = document.getElementById('projectNext');
    if (projectNext) {
        projectNext.addEventListener('click', function() {
            showProject(projectIndex + 1);
            startProjectRotation();
        });
    }
    const projectStage = document.getElementById('projectStage');
    if (projectStage) {
        projectStage.addEventListener('mouseenter', function() { clearInterval(projectTimer); });
        projectStage.addEventListener('mouseleave', startProjectRotation);
        startProjectRotation();
    }

    // Filter portfolio investments by status card.
    document.querySelectorAll('.status-filter').forEach(function(card) {
        card.addEventListener('click', function() {
            const selectedStatus = this.dataset.filter;
            const rows = Array.from(document.querySelectorAll('#portfolio tbody tr[data-investment-status]'));
            const emptyState = document.getElementById('investmentFilterEmpty');
            const title = document.getElementById('investmentTableTitle');
            const visibleRows = [];

            document.querySelectorAll('.status-filter').forEach(function(item) {
                const isActive = item === card;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            rows.forEach(function(row) {
                const isVisible = selectedStatus === 'all' || row.dataset.investmentStatus === selectedStatus;
                row.hidden = !isVisible;
                if (isVisible) visibleRows.push(row);
            });

            visibleRows.forEach(function(row, index) {
                row.cells[0].textContent = index + 1;
            });

            if (emptyState) emptyState.hidden = visibleRows.length !== 0;
            if (title) {
                title.textContent = selectedStatus === 'all'
                    ? 'Investment Details'
                    : card.querySelector('span').textContent;
            }
        });
    });

    // ========== EVENT LISTENERS ==========

    // Sidebar navigation links
    document.querySelectorAll(".nav-link[data-section]").forEach(function(link) {
        link.addEventListener("click", function(event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const section = this.dataset.section;
            if (section) {
                window.showSection(section);
            }
        });
    });

    // Mobile menu toggle
    if (mobileMenu && sidebar) {
        mobileMenu.addEventListener("click", function(event) {
            event.stopPropagation();
            sidebar.classList.toggle("open");
            mobileMenu.setAttribute('aria-expanded', sidebar.classList.contains('open') ? 'true' : 'false');
            document.body.classList.toggle("menu-open", sidebar.classList.contains("open"));
        });
    }

    // Close sidebar on outside click (mobile)
    document.addEventListener("click", function(event) {
        if (window.innerWidth <= 800 && sidebar && sidebar.classList.contains("open")) {
            if (!sidebar.contains(event.target) && mobileMenu && !mobileMenu.contains(event.target)) {
                sidebar.classList.remove("open");
                document.body.classList.remove("menu-open");
            }
        }
    });

    // User dropdown toggle
    if (userButton && userDropdown) {
        userButton.addEventListener("click", function(event) {
            event.stopPropagation();
            userDropdown.classList.toggle("show");
        });
    }

    // Close dropdown on outside click
    document.addEventListener("click", function(event) {
        if (userDropdown && !event.target.closest(".user-menu")) {
            userDropdown.classList.remove("show");
        }
    });

    // Auto-hide alerts
    setTimeout(function() {
        document.querySelectorAll('.alert-success, .alert-error').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        });
    }, 5000);

    // Handle hash-based navigation
    if (window.location.hash && !new URL(window.location.href).searchParams.has('section')) {
        const section = window.location.hash.replace('#', '');
        if (sectionTitles[section]) {
            window.showSection(section);
        }
    }

    // Update URL hash when section changes (without scrolling)
    const originalShowSection = window.showSection;
    window.showSection = function(sectionName) {
        if (!document.getElementById(sectionName)) {
            const url = new URL(window.location.href);
            url.searchParams.set('section', sectionName);
            url.hash = '';
            url.searchParams.delete('certificate_page');
            window.location.assign(url.toString());
            return;
        }
        originalShowSection(sectionName);
        if (sectionName && sectionTitles[sectionName]) {
            const url = new URL(window.location.href);
            url.searchParams.set('section', sectionName);
            url.hash = '';
            history.replaceState(null, '', url.toString());
        }
    };

    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() {
            const button = form.querySelector('button[type="submit"]');
            if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); }
        });
    });
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) clearInterval(projectTimer);
        else if (projectStage) startProjectRotation();
    });
    })();
</script>

</body>
</html>