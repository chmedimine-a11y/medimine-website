<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Home') ?> - HCG Cancer Center - The Specialist in Cancer Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-red: #0b9ac4;
            --brand-blue: #075477;
            --text-dark: #333333;
            --text-light: #666666;
            --bg-light: #eaf7fb;
            --sky-blue-light: #d8f1f8;
            --white: #ffffff;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            color: var(--text-dark);
            background-color: var(--white);
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        /* ================= TOP UTILITY BAR ================= */
        .top-bar {
            background-color: var(--bg-light);
            background: black;
            border-bottom: 1px solid #eaeaea;
            font-size: 13px;
            padding: 8px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-left, .top-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .top-right {
            flex: 1;
            flex-wrap: nowrap;
            justify-content: flex-end;
        }

        .lang-selector {
            display: flex;
            align-items: center;
            gap: 5px;
            border: 1px solid #ccc;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--white);
        }

        .search-trigger {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--white);
            border: 1px solid #dcdcdc;
            padding: 4px 12px;
            border-radius: 20px;
            width: 250px;
            justify-content: space-between;
            color: var(--text-light);
        }

        .appointment-phone {
            font-weight: 600;
            color: var(--text-dark);
        }

        .appointment-phone-link,
        .appointment-email-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 25px;
            color: var(--white);
            transition: var(--transition);
            overflow: hidden;
        }

        .appointment-phone-link i,
        .appointment-phone-link span,
        .appointment-email-link i,
        .appointment-email-link span {
            transform: translateY(0);
        }

        .appointment-phone-link:hover i,
        .appointment-phone-link:hover span,
        .appointment-email-link:hover i,
        .appointment-email-link:hover span {
            animation: contactHoverRise 0.45s ease both;
        }

        @keyframes contactHoverRise {
            from { transform: translateY(130%); }
            to { transform: translateY(0); }
        }

        .appointment-phone-link:hover,
        .appointment-email-link:hover {
            background: rgba(255,255,255,0.12);
            border-color: var(--white);
            color: var(--white);
        }

        .appointment-phone-link i,
        .appointment-email-link i { color: #8de3f1; }
        .appointment-phone-link span { color: var(--white); }

        .notice-ticker {
            display: flex;
            align-items: center;
            flex: 1 1 auto;
            min-width: 0;
            height: 30px;
            border: 0;
            border-radius: 0;
            overflow: hidden;
            color: var(--white);
        }

        .notice-ticker-label {
            flex: 0 0 auto;
            padding: 0 16px 0 0;
            background: transparent;
            font-weight: 700;
            font-size: 1rem;
            line-height: 30px;
        }

        .notice-ticker-window {
            position: relative;
            height: 30px;
            overflow: hidden;
            white-space: nowrap;
            flex: 1;
        }

        .notice-ticker-text {
            position: absolute;
            top: 50%;
            left: 0;
            white-space: nowrap;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1;
            animation: noticeScroll 22s linear infinite;
        }

        .notice-ticker:hover .notice-ticker-text { animation-play-state: paused; }

        @keyframes noticeScroll {
            from { transform: translate(100%, -50%); }
            to { transform: translate(-100%, -50%); }
        }

        .appointment-phone span {
            color: var(--primary-red);
        }

        .download-app {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-book {
            background-color: var(--primary-red);
            color: var(--white);
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-book:hover {
            opacity: 0.9;
        }

        /* ================= MAIN NAVIGATION & SUBMENU ================= */
        .main-header {
            background: var(--sky-blue-light);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
            min-width: 0;
        }

        .logo-area img {
            height: 45px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
            padding: 28px 0;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: var(--transition);
        }

        .nav-link:hover, .nav-item:hover .nav-link {
            color: var(--primary-red);
        }

        .submenu {
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--white);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 6px;
            width: 280px;
            padding: 10px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
        }

        .nav-item:hover .submenu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .submenu li a {
            display: block;
            padding: 10px 20px;
            font-size: 13px;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .submenu li a:hover {
            background-color: var(--bg-light);
            color: var(--primary-red);
            padding-left: 24px;
        }

        .submenu.submenu-wide {
            width: 540px;
            max-height: 430px;
            overflow-y: auto;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 2px 10px;
            padding: 14px;
        }

        .submenu.submenu-wide li a {
            padding: 9px 10px;
            border-radius: 4px;
        }

        .doctor-avatar {
            width: 72px;
            height: 72px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 50%;
            color: var(--white);
            background: var(--brand-blue);
            font-size: 1.8rem;
            overflow: hidden;
        }

        .doctor-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .doctor-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .doctor-actions .btn-custom { flex: 1; min-width: 120px; }
        .doctor-book { background: var(--primary-red); }
        .doctor-filters { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(200px, 0.8fr) auto auto; gap: 14px; align-items: end; margin: 0 auto 35px; padding: 22px; background: #f8f9fa; border: 1px solid #e2e8f0; border-radius: 8px; }
        .doctor-filters label, .appointment-form label { display: grid; gap: 7px; color: var(--brand-blue); font-size: 0.85rem; font-weight: 700; }
        .doctor-filters input, .doctor-filters select, .appointment-form input, .appointment-form select, .appointment-form textarea { width: 100%; border: 1px solid #cbd5e0; border-radius: 5px; padding: 11px 12px; color: var(--text-dark); background: var(--white); }
        .doctor-filters .btn-custom { border: 0; cursor: pointer; }
        .filter-reset { padding: 10px 0; color: var(--primary-red); font-weight: 600; }
        .doctor-profile-grid, .appointment-layout { display: grid; grid-template-columns: minmax(220px, 0.7fr) minmax(0, 1.3fr); gap: 55px; align-items: start; }
        .doctor-profile-image { min-height: 320px; display: grid; place-items: center; overflow: hidden; border-radius: 10px; background: #e8f0f5; color: var(--brand-blue); font-size: 6rem; }
        .doctor-profile-image img { width: 100%; height: 100%; min-height: 320px; object-fit: cover; }
        .doctor-profile-body h2, .appointment-section h2 { margin: 10px 0 18px; color: var(--brand-blue); font-size: 2.2rem; }
        .doctor-profile-body p, .appointment-section p { color: var(--text-light); line-height: 1.8; }
        .doctor-detail-list { display: grid; gap: 12px; margin: 25px 0; }
        .doctor-detail-list div { display: flex; justify-content: space-between; gap: 15px; padding: 13px 0; border-bottom: 1px solid #e2e8f0; }
        .doctor-detail-list span { color: var(--text-light); text-align: right; }
        .appointment-layout { grid-template-columns: minmax(0, 0.7fr) minmax(320px, 1.3fr); }
        .appointment-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; padding: 28px; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        .appointment-form label:nth-last-of-type(2), .appointment-form label:last-of-type, .appointment-form button { grid-column: 1 / -1; }
        .appointment-doctor-card { padding: 28px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8f9fa; }
        .appointment-doctor-image { width: 100%; height: 260px; display: grid; place-items: center; overflow: hidden; margin-bottom: 24px; border-radius: 8px; color: var(--brand-blue); background: #e3edf3; font-size: 5rem; }
        .appointment-doctor-image img { width: 100%; height: 100%; object-fit: cover; }
        .appointment-doctor-card h2 { margin: 10px 0 5px; font-size: 1.7rem; }
        .appointment-doctor-role { color: var(--primary-red) !important; font-weight: 700; }
        .appointment-doctor-details { display: grid; gap: 14px; margin: 22px 0; }
        .appointment-doctor-details > div { display: flex; gap: 12px; align-items: flex-start; color: var(--text-light); line-height: 1.45; }
        .appointment-doctor-details i { width: 18px; padding-top: 3px; color: var(--primary-red); }
        .appointment-doctor-details span { display: grid; gap: 3px; }
        .appointment-doctor-details strong { color: var(--brand-blue); font-size: 0.8rem; }
        .appointment-doctor-note { padding-top: 18px; border-top: 1px solid #dbe3e8; font-size: 0.9rem; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-danger { color: #9b2c2c; background: #fed7d7; }
        .alert-success { color: #22543d; background: #c6f6d5; }

        .doctor-card .doctor-department {
            display: block;
            margin: 12px 0 20px;
            color: var(--primary-red);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* ================= HERO SLIDER ================= */
        .hero-section {
            position: relative;
            width: 100vw;
            height: min(620px, 72vh);
            min-height: 500px;
            margin-left: calc(50% - 50vw);
            overflow: hidden;
            background-color: #f0f4f8;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 1s ease-in-out, visibility 1s ease-in-out;
            display: flex;
            align-items: center;
            padding: 0 8%;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            z-index: 1;
            transform: scale(1);
        }

        .hero-slide.active .hero-bg {
            animation: sliderZoom 8s infinite alternate;
        }

        @keyframes sliderZoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.06); }
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(234,247,251,0.97) 0%, rgba(234,247,251,0.78) 50%, rgba(234,247,251,0.22) 100%);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 650px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease 0.3s;
        }

        .hero-slide.active .hero-content {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-content h1 {
            font-size: clamp(2rem, 3.5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        .hero-content h1 span {
            color: var(--primary-red);
        }

        .hero-content p {
            margin-top: 15px;
            font-size: 1.1rem;
            color: var(--text-light);
            line-height: 1.5;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background: rgba(0, 0, 0, 0.3);
            color: var(--white);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: var(--transition);
        }

        .slider-btn:hover {
            background: var(--primary-red);
        }

        .prev-btn { left: 30px; }
        .next-btn { right: 30px; }

        /* ================= FLOATING SEARCH OVERLAY ================= */
        .search-container-wrapper {
            position: relative;
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: -35px;
            z-index: 20;
            padding: 0 20px;
        }

        .floating-search-bar {
            background: var(--white);
            width: 100%;
            max-width: 750px;
            padding: 12px 25px;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #eaeaea;
        }

        .floating-search-bar input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 15px;
            color: var(--text-dark);
        }

        .floating-search-bar i {
            color: var(--text-light);
            font-size: 18px;
            cursor: pointer;
        }

        /* ================= INFO CARDS SECTION ================= */
        .info-cards-section {
            max-width: 1200px;
            margin: 60px auto 40px;
            padding: 0 20px;
            text-align: center;
        }

        .info-cards-section h2 {
            font-size: 2.2rem;
            color: var(--brand-blue);
            margin-bottom: 15px;
        }

        .info-cards-section > p {
            color: var(--text-light);
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: linear-gradient(135deg, #39b8d4 0%, #087fa9 100%);
            color: var(--white);
            padding: 25px 15px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: var(--transition);
        }

        .info-card:nth-child(even) {
            background: linear-gradient(135deg, #56c9df 0%, #0b9ac4 100%);
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-card i {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .info-card .number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .info-card .label {
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* ================= DYNAMIC SECTIONS (SERVICES & PROJECTS) ================= */
        .dynamic-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .section-head {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 40px;
        }

        .section-head .eyebrow {
            color: var(--primary-red);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .section-head h2 {
            font-size: 2.2rem;
            color: var(--brand-blue);
            margin-top: 5px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 1.25rem;
            margin-bottom: 10px;
            color: var(--brand-blue);
        }

        .card p {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .project-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        .project-card:hover {
            transform: translateY(-5px);
        }

        .pc-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .pc-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 50px;
            margin-bottom: 12px;
            width: fit-content;
            background: #e0f2fe;
            color: #0369a1;
        }

        .pc-body h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--brand-blue);
        }

        .pc-body p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 20px;
            flex-grow: 1;
            line-height: 1.5;
        }

        .progress-wrap {
            margin-bottom: 20px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-dark);
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-red);
            border-radius: 4px;
        }

        .btn-custom {
            display: block;
            text-align: center;
            padding: 10px 20px;
            font-size: 14px;
            background: var(--brand-blue);
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-custom:hover {
            background: var(--primary-red);
        }

        /* ================= FOOTER ================= */
        .site-footer {
            background: var(--brand-blue);
            color: rgba(255,255,255,0.78);
            margin-top: 80px;
        }

        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px 45px;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
            gap: 35px;
        }

        .footer-brand h2, .footer-column h3 {
            color: var(--white);
            margin-bottom: 18px;
        }

        .footer-brand h2 { font-size: 1.5rem; }
        .footer-column h3 { font-size: 1rem; }
        .footer-brand p, .footer-column li { line-height: 1.7; font-size: 1rem; }
        .footer-column ul { display: grid; gap: 9px; }
        .footer-column a:hover { color: var(--white); }
        .footer-contact li { display: flex; gap: 10px; align-items: flex-start; }
        .footer-contact i { color: #56c9df; width: 16px; margin-top: 5px; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.14);
            text-align: center;
            padding: 18px 20px;
            font-size: 0.82rem;
        }

        .investor-band {
            max-width: none;
            margin: 0;
            padding: 70px 20px;
            text-align: center;
            background: #f8f9fa;
        }

        .project-hero, .project-detail-hero {
            min-height: 390px;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #002b49, #1e88e5);
            color: var(--white);
        }

        .project-hero-content, .project-detail-content {
            width: min(900px, 100%);
            margin: 0 auto;
            padding: 70px 20px;
        }

        .project-hero h1, .project-detail-content h1 {
            max-width: 760px;
            margin: 10px 0 16px;
            font-size: clamp(2.2rem, 5vw, 4rem);
            line-height: 1.08;
        }

        .project-hero p, .project-detail-content p {
            max-width: 680px;
            font-size: 1.1rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.86);
        }

        .project-hero .eyebrow, .project-detail-content .eyebrow { color: #56c9df; }
        .project-detail-hero { min-height: 520px; background-position: center; background-size: cover; }
        .project-back { display: inline-flex; gap: 8px; align-items: center; margin-bottom: 35px; color: var(--white); font-weight: 600; }
        .project-back:hover { color: #56c9df; }
        .project-detail-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr); gap: 60px; align-items: start; }
        .project-detail-body h2 { color: var(--brand-blue); font-size: 2.2rem; margin: 10px 0 18px; }
        .project-detail-body p { color: var(--text-light); line-height: 1.8; margin-bottom: 18px; }
        .project-fact-panel { padding: 28px; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        .project-fact-panel h3 { color: var(--brand-blue); margin: 18px 0 25px; }
        .project-fact-panel ul { display: grid; gap: 15px; margin-top: 25px; color: var(--text-light); }
        .project-fact-panel li { display: flex; gap: 10px; align-items: center; }
        .project-fact-panel li i { color: var(--primary-red); width: 18px; }

        /* ================= HOSPITAL HOMEPAGE STYLE ================= */
        .top-bar {
            background: var(--brand-blue);
            color: rgba(255,255,255,0.86);
            border-bottom: 0;
            padding-top: 9px;
            padding-bottom: 9px;
        }

        .main-header {
            background: var(--white);
            height: 88px;
            box-shadow: 0 8px 24px rgba(7,84,119,0.08);
            border-bottom: 1px solid #d9e3e7;
        }

        .logo-area img { height: 50px; }
        .nav-menu { gap: 22px; }
        .nav-link { color: var(--brand-blue); font-weight: 600; }
        .nav-link:hover, .nav-item:hover .nav-link { color: var(--primary-red); }
        .btn-book {
            background: var(--primary-red);
            border-radius: 5px;
            padding: 12px 20px;
            box-shadow: 0 8px 18px rgba(11,154,196,0.2);
        }
        .btn-book:hover { background: var(--brand-blue); opacity: 1; }

        .top-bar {
            background: var(--white);
            color: var(--text-dark);
            border-bottom: 1px solid #d9e3e7;
        }

        .appointment-phone-link,
        .appointment-email-link {
            border-color: #b8c9d0;
            color: var(--text-dark);
        }

        .appointment-phone-link span,
        .appointment-email-link span { color: var(--text-dark) !important; }
        .appointment-phone-link i,
        .appointment-email-link i { color: var(--primary-red) !important; }
        .appointment-phone-link:hover,
        .appointment-email-link:hover { background: var(--bg-light); border-color: var(--primary-red); color: var(--brand-blue); }
        .notice-ticker { color: var(--brand-blue); }
        .notice-ticker-text { color: var(--brand-blue); }
        .notice-ticker-label { color: var(--primary-red); }

        .hero-section {
            height: min(650px, 75vh);
            min-height: 540px;
            background: var(--brand-blue);
        }

        .hero-slide { padding: 0 9%; }
        .hero-overlay {
            background: linear-gradient(90deg, rgba(3,42,61,0.9) 0%, rgba(3,42,61,0.62) 48%, rgba(3,42,61,0.08) 100%);
        }
        .hero-content { max-width: 690px; }
        .hero-content h1 { color: var(--white); text-transform: none; font-size: clamp(2.3rem, 4.5vw, 4.5rem); line-height: 1.08; letter-spacing: 0; }
        .hero-content h1 span { color: #8de3f1; }
        .hero-content p { max-width: 610px; color: rgba(255,255,255,0.88); font-size: 1.05rem; line-height: 1.75; }
        .slider-btn { background: rgba(255,255,255,0.18); }
        .slider-btn:hover { background: var(--primary-red); }

        .search-container-wrapper { margin-top: -42px; }
        .floating-search-bar { max-width: 900px; border: 0; border-radius: 6px; box-shadow: 0 16px 40px rgba(7,84,119,0.16); padding: 17px 25px; }
        .info-cards-section { margin-top: 42px; }
        .info-cards-section h2, .section-head h2 { color: var(--brand-blue); }
        .info-card { border-radius: 5px; box-shadow: 0 10px 26px rgba(7,84,119,0.1); }
        .dynamic-section { margin-top: 78px; margin-bottom: 78px; }
        .section-head .eyebrow { color: var(--primary-red); letter-spacing: 3px; }
        .card, .project-card { border-radius: 5px; border-color: #d9edf3; box-shadow: 0 10px 28px rgba(7,84,119,0.08); }
        .card-icon { color: var(--primary-red); }
        .investor-band { background: var(--brand-blue); color: var(--white); }
        .investor-band .section-head h2, .investor-band .section-head p { color: var(--white); }

        .home-action-band {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            background: var(--white);
            box-shadow: 0 14px 35px rgba(7,84,119,0.12);
            border-radius: 5px;
            overflow: hidden;
        }

        .home-action {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 104px;
            padding: 20px 22px;
            border-right: 1px solid #e2f0f4;
            color: var(--brand-blue);
            transition: var(--transition);
        }

        .home-action:last-child { border-right: 0; }
        .home-action:hover { background: var(--bg-light); color: var(--primary-red); }
        .home-action i { color: var(--primary-red); font-size: 1.6rem; }
        .home-action strong { display: block; font-size: 0.98rem; }
        .home-action span { display: block; margin-top: 4px; color: var(--text-light); font-size: 0.78rem; }

        .home-doctor-filter {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 0 auto 32px;
        }

        .home-doctor-filter label { color: var(--brand-blue); font-weight: 700; }
        .home-doctor-filter select { min-width: 250px; padding: 11px 14px; border: 1px solid #c8e5ed; border-radius: 5px; color: var(--brand-blue); background: var(--white); }
        .home-doctor-filter a { color: var(--primary-red); font-weight: 700; }
        .home-doctor-card { display: flex; flex-direction: column; align-items: flex-start; }
        .home-doctor-card .doctor-actions { width: 100%; margin-top: auto; padding-top: 18px; }
        .home-emergency-action { background: var(--primary-red); color: var(--white); }
        .home-emergency-action i, .home-emergency-action span span { color: rgba(255,255,255,0.9); }
        .home-emergency-action:hover { background: var(--brand-blue); color: var(--white); }

        .doctor-profile-hero {
            min-height: 520px;
            background: var(--white);
            color: var(--brand-blue);
            display: flex;
            align-items: stretch;
            border-bottom: 1px solid #d9edf3;
        }

        .doctor-hero-inner {
            width: min(1200px, calc(100% - 40px));
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(360px, 0.8fr) minmax(0, 1.2fr);
            align-items: center;
            gap: 70px;
        }

        .doctor-hero-copy { padding: 60px 0; }
        .doctor-hero-copy .project-back { color: var(--brand-blue); margin-bottom: 28px; }
        .doctor-hero-copy .project-back:hover { color: var(--primary-red); }
        .doctor-hero-copy h1 { max-width: 620px; margin: 14px 0; color: var(--brand-blue); font-size: clamp(2.4rem, 5vw, 4.8rem); line-height: 1.04; }
        .doctor-hero-copy p { margin-bottom: 28px; color: var(--text-light); font-size: 1.15rem; }
        .doctor-hero-biodata { margin: 26px 0 28px; max-width: 620px; }
        .doctor-hero-biodata .doctor-detail-list { margin: 10px 0 0; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 24px; }
        .doctor-hero-biodata .doctor-detail-list div { padding: 9px 0; }
        .doctor-hero-biodata .doctor-detail-list span { text-align: right; }
        .doctor-profile-body .doctor-profile-grid { grid-template-columns: 1fr; }

        .doctor-hero-image {
            width: min(390px, 100%);
            aspect-ratio: 1;
            justify-self: center;
            overflow: hidden;
            background: var(--sky-blue-light);
            display: grid;
            place-items: center;
            color: var(--brand-blue);
            font-size: 7rem;
            border: 12px solid var(--white);
            border-radius: 50%;
            box-shadow: 0 0 0 1px #bfe2eb, 0 18px 42px rgba(7,84,119,0.16);
        }

        .doctor-hero-image img { width: 100%; height: 100%; object-fit: cover; object-position: center; border-radius: 50%; }

        .doctor-biography-section {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.65fr);
            gap: 70px;
            margin-top: 80px;
            padding-top: 65px;
            border-top: 1px solid #d9edf3;
        }

        .doctor-biography-copy h2 { max-width: 650px; margin: 10px 0 20px; color: var(--brand-blue); font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.12; }
        .doctor-biography-copy p { max-width: 680px; margin-bottom: 18px; color: var(--text-light); line-height: 1.85; }
        .doctor-contact-panel { padding: 28px; border: 1px solid #d9edf3; border-radius: 8px; background: var(--bg-light); }
        .doctor-contact-panel h3 { margin: 8px 0 22px; color: var(--brand-blue); font-size: 1.35rem; }
        .doctor-contact-panel p { margin: 0 0 16px; color: var(--text-light); line-height: 1.6; }
        .doctor-contact-panel strong { color: var(--brand-blue); }
        .doctor-contact-panel a:not(.btn-custom) { color: var(--primary-red); font-weight: 700; }

        .doctor-profile-hero + .doctor-profile-body {
            padding-top: 75px;
        }

        .doctor-profile-grid {
            grid-template-columns: minmax(0, 1fr) minmax(320px, 0.85fr);
            gap: 70px;
            align-items: start;
        }

        .doctor-overview-copy { padding-top: 18px; }
        .doctor-overview-copy h2 { max-width: 560px; font-size: clamp(2rem, 4vw, 3.4rem); line-height: 1.12; }
        .doctor-overview-copy p { max-width: 600px; margin-bottom: 28px; }
        .doctor-biodata-panel {
            padding: 30px;
            border: 1px solid #d9edf3;
            border-radius: 8px;
            background: var(--bg-light);
            box-shadow: 0 12px 30px rgba(7,84,119,0.08);
        }

        .doctor-biodata-panel h2 { margin-top: 8px; }
        .doctor-biodata-panel .doctor-detail-list { margin-bottom: 0; }

        .appointment-section,
        .appointment-section label,
        .appointment-section input,
        .appointment-section select,
        .appointment-section textarea,
        .appointment-section button,
        .appointment-section p,
        .appointment-section .appointment-doctor-details,
        .appointment-section .appointment-doctor-note,
        .appointment-section .alert { font-size: 14px; }
        .appointment-section input,
        .appointment-section select,
        .appointment-section textarea { line-height: 1.45; }
        .appointment-section .appointment-doctor-details strong { font-size: 14px; }
        .appointment-section .appointment-doctor-role { font-size: 16px; }
        .appointment-section .btn-book { font-size: 14px; }

        .appointment-profile-hero {
            background: linear-gradient(135deg, #eaf7fb 0%, #d8f1f8 100%);
            min-height: 510px;
            border-bottom: 1px solid #c8e5ed;
        }

        .appointment-profile-inner {
            width: min(1200px, calc(100% - 40px));
            min-height: 510px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(360px, 0.9fr) minmax(0, 1fr);
            align-items: stretch;
            gap: 70px;
        }

        .appointment-profile-image {
            width: min(390px, 100%);
            aspect-ratio: 1;
            align-self: center;
            justify-self: center;
            overflow: hidden;
            display: grid;
            place-items: center;
            background: #c8e8ef;
            color: var(--brand-blue);
            font-size: 7rem;
            border: 12px solid var(--white);
            border-radius: 50%;
            box-shadow: 0 0 0 1px #bfe2eb, 0 18px 42px rgba(7,84,119,0.16);
        }

        .appointment-profile-image img { width: 100%; height: 100%; object-fit: cover; object-position: center; border-radius: 50%; }
        .appointment-profile-copy { align-self: center; padding: 50px 0; }
        .appointment-profile-copy h1 { margin: 12px 0 8px; color: var(--brand-blue); font-size: clamp(2.2rem, 4vw, 4rem); line-height: 1.08; }
        .appointment-profile-copy > p { color: var(--text-light); }
        .appointment-profile-copy .appointment-doctor-details { max-width: 600px; margin: 28px 0 20px; }
        .appointment-profile-copy .appointment-doctor-details strong { font-size: 14px; }
        .appointment-profile-copy .appointment-doctor-note { color: var(--text-light); }
        .appointment-form-full { max-width: 100%; }

        /* ================= RESPONSIVE DESIGN ================= */
        @media (max-width: 1024px) {
            .top-bar { display: none; }
            .main-header { height: 80px; padding: 0 20px; }
            .logo-area { min-width: 0; }
            .logo-area img { max-width: 180px; height: auto; }
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 80px;
                left: 0;
                right: 0;
                width: 100%;
                max-height: calc(100vh - 80px);
                overflow-y: auto;
                background: var(--white);
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
                padding: 20px;
                align-items: flex-start;
                scrollbar-width: none;
            }
            .nav-menu::-webkit-scrollbar,
            .submenu-wide::-webkit-scrollbar { display: none; }
            .nav-menu.active { display: flex; }
            .menu-toggle { display: block; }
            .submenu {
                position: static;
                box-shadow: none;
                width: 100%;
                padding-left: 15px;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
            }
            .nav-item.mobile-open .submenu { display: block; }
            .nav-link { padding: 10px 0; }
            .hero-section { height: 520px; min-height: 0; }
            .home-action-band { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .home-action:nth-child(2) { border-right: 0; }
            .home-action:nth-child(-n+2) { border-bottom: 1px solid #e2f0f4; }
            .home-doctor-filter { align-items: stretch; flex-direction: column; max-width: 360px; }
            .home-doctor-filter select { min-width: 0; width: 100%; }
            .footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .main-header { padding: 0 16px; }
            .logo-area img { max-width: 145px; }
            .menu-toggle { font-size: 22px; padding: 10px; }
            .hero-section { height: 560px; }
            .hero-slide { padding: 0 7%; }
            .hero-overlay { background: linear-gradient(90deg, rgba(255,255,255,0.96), rgba(255,255,255,0.55)); }
            .hero-overlay { background: linear-gradient(90deg, rgba(3,42,61,0.86), rgba(3,42,61,0.45)); }
            .hero-content h1 { font-size: clamp(2.1rem, 10vw, 3.1rem); }
            .home-action-band { width: calc(100% - 28px); grid-template-columns: 1fr; }
            .home-action { min-height: 78px; border-right: 0; border-bottom: 1px solid #e2f0f4; }
            .home-action:last-child { border-bottom: 0; }
            .doctor-hero-inner { width: 100%; grid-template-columns: 1fr; gap: 0; }
            .doctor-hero-copy { padding: 45px 20px; }
            .doctor-hero-image { min-height: 360px; max-height: 440px; }
            .doctor-hero-biodata .doctor-detail-list { grid-template-columns: 1fr; }
            .doctor-hero-biodata .doctor-detail-list span { text-align: left; }
            .doctor-biography-section { grid-template-columns: 1fr; gap: 35px; margin-top: 55px; padding-top: 45px; }
            .appointment-profile-inner { width: 100%; grid-template-columns: 1fr; gap: 0; }
            .appointment-profile-image { width: min(320px, 100%); min-height: 0; max-height: none; }
            .appointment-profile-copy { padding: 42px 20px; }
            .footer-grid { grid-template-columns: 1fr; padding-top: 45px; }
            .project-detail-grid { grid-template-columns: 1fr; gap: 30px; }
            .project-hero, .project-detail-hero { min-height: 460px; }
            .doctor-filters, .doctor-profile-grid, .appointment-layout, .appointment-form { grid-template-columns: 1fr; }
            .appointment-form label:nth-last-of-type(2), .appointment-form label:last-of-type, .appointment-form button { grid-column: auto; }
            .doctor-detail-list div { display: grid; }
            .doctor-detail-list span { text-align: left; }
            .submenu.submenu-wide { display: none; width: 100%; max-height: 320px; grid-template-columns: 1fr; padding: 8px 0 8px 15px; scrollbar-width: none; }
            .nav-item.mobile-open .submenu.submenu-wide { display: grid; }
        }

        .nav-item:focus-within > .submenu { opacity: 1; visibility: visible; transform: translateY(0); }
        .project-location { position: relative; }
        .project-location-toggle { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 20px; border: 0; background: transparent; color: var(--text-dark); font: inherit; font-size: 13px; text-align: left; cursor: pointer; }
        .project-location-toggle:hover, .project-location-toggle:focus-visible { background: var(--bg-light); color: var(--primary-red); }
        .project-count { margin-left: auto; min-width: 24px; padding: 2px 7px; border-radius: 12px; background: #e5f3ee; color: var(--brand-blue); text-align: center; font-weight: 700; }
        .project-branches { display: none; position: absolute; left: 100%; top: 0; width: 310px; padding: 10px 0; list-style: none; background: var(--white); border-radius: 6px; box-shadow: 0 10px 30px rgba(0,0,0,.1); }
        .project-location.is-open > .project-branches { display: block; }
        @media (min-width: 1025px) { .project-location:hover > .project-branches { display: block; } }
        @media (max-width: 1024px) {
            .project-branches { position: static; width: 100%; padding: 0 0 0 15px; box-shadow: none; }
            .project-location-toggle { padding-left: 20px; }
            .project-location.is-open > .project-location-toggle i { transform: rotate(90deg); }
        }
    </style>
</head>
<body>

    <!-- Top Utility Bar -->
    <div class="top-bar">
        <div class="top-left">
           <!-- <div class="lang-selector">
                <i class="fa-solid fa-globe"></i>
                <span>EN English</span>
            </div>
            <div class="search-trigger">
               <span>Search</span>
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>-->
        </div>
        <div class="top-right">
            <?php if (!empty($active_notices)): ?>
                <?php foreach ($active_notices as $active_notice): ?>
                    <?php
                    $notice_message = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', (string) $active_notice['message']);
                    $notice_message = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $notice_message);
                    $notice_message = trim(preg_replace('/\s+/', ' ', strip_tags($notice_message)));
                    if ($notice_message === '') {
                        continue;
                    }
                    ?>
                    <div class="notice-ticker" aria-label="Active notice">
                        <span class="notice-ticker-label" style="font-size: 20px;">Notice</span>
                        <div class="notice-ticker-window"><span class="notice-ticker-text" style="font-size: 20px;"><?php echo htmlspecialchars($notice_message, ENT_QUOTES, 'UTF-8'); ?></span></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div class="appointment-phone">
                
    
    <div class="appointment-email-link">
    <i class="fa-solid fa-envelope"  style="color: white;"></i>
    <span  style="color: white;">info@medimine.com</span>
</div>
<div class="appointment-phone-link">
    <i class="fa-solid fa-phone"></i>
    <span  style="color: white;">+01984-600-800</span>
</div>

            </div>
           <!-- <div class="download-app">
                <span>Download App:</span>
                <i class="fa-brands fa-google-play"></i>
                <i class="fa-brands fa-apple"></i>
            </div>-->
            <a href="<?php echo site_url('form/appointment'); ?>" class="btn-book">Book Appointment</a>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="main-header">
        <div class="logo-area">
            <a href="<?php echo site_url('frontend'); ?>"><img src="<?php echo base_url('uploads/hospital_content/logo/1758361065-208096868168ce75e903991!Medimine-logo-369-76.png'); ?>" alt="Medimine home"></a>
        </div>
        <nav>
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="#" class="nav-link">Centers of Excellence <i class="fa-solid fa-chevron-down fa-2xs"></i></a>
                    <ul class="submenu">
                        <li><a href="<?php echo site_url('page/medical-oncology'); ?>">Medical Oncology</a></li>
                        <li><a href="<?php echo site_url('page/surgical-oncology'); ?>">Surgical Oncology</a></li>
                        <li><a href="<?php echo site_url('page/radiation-oncology'); ?>">Radiation Oncology</a></li>
                        <li><a href="<?php echo site_url('page/bone-marrow-transplant'); ?>">Bone Marrow Transplant</a></li>
                    </ul>
                </li>
            <li class="nav-item">
                    <a href="#" class="nav-link">Services <i class="fa-solid fa-chevron-down fa-2xs"></i></a>
                    <ul class="submenu submenu-wide">
                        <li><a href="<?php echo site_url('page/emergency'); ?>">Emergency</a></li>
                        <li><a href="<?php echo site_url('form/appointment'); ?>">Book Appointment</a></li>
                        <li><a href="<?php echo site_url('page/online-consultation'); ?>">Online Consultation</a></li>
                        <li><a href="<?php echo site_url('page/online-report'); ?>">Online Report</a></li>
                        <li><a href="<?php echo site_url('page/online-payment'); ?>">Online Payment</a></li>
                        <li><a href="<?php echo site_url('page/ambulance-service'); ?>">Ambulance Service</a></li>
                        <li><a href="<?php echo site_url('page/home-sample-collection'); ?>">Home Sample Collection</a></li>
                        <li><a href="<?php echo site_url('page/home-nursing'); ?>">Home Nursing</a></li>
                        <li><a href="<?php echo site_url('page/diagnostic-tests'); ?>">Diagnostic Tests</a></li>
                        <li><a href="<?php echo site_url('page/health-checkup-packages'); ?>">Health Checkup Packages</a></li>
                        <li><a href="<?php echo site_url('page/pharmacy-medicine'); ?>">Pharmacy / Medicine</a></li>
                        <li><a href="<?php echo site_url('page/blood-bank'); ?>">Blood Bank</a></li>
                        <li><a href="<?php echo site_url('page/prescription'); ?>">Prescription</a></li>
                        <li><a href="<?php echo site_url('page/patient-portal'); ?>">Patient Portal</a></li>
                    </ul>
                </li>

     <li class="nav-item">
                    <a href="#" class="nav-link">Programmes <i class="fa-solid fa-chevron-down fa-2xs"></i></a>
                    <ul class="submenu submenu-wide">
                        <li><a href="<?php echo site_url('page/social-program'); ?>">Social Program</a></li>
                        <li><a href="<?php echo site_url('page/free-medical-camp'); ?>">Free Medical Camp</a></li>
                        <li><a href="<?php echo site_url('page/health-awareness-program'); ?>">Health Awareness Program</a></li>
                        <li><a href="<?php echo site_url('page/free-health-screening'); ?>">Free Health Screening</a></li>
                        <li><a href="<?php echo site_url('page/free-medicine-distribution'); ?>">Free Medicine Distribution</a></li>
                        <li><a href="<?php echo site_url('page/free-blood-test-camp'); ?>">Free Blood Test Camp</a></li>
                        <li><a href="<?php echo site_url('page/blood-donation-program'); ?>">Blood Donation Program</a></li>
                        <li><a href="<?php echo site_url('page/blood-donor-registration'); ?>">Blood Donor Registration</a></li>
                        <li><a href="<?php echo site_url('page/cancer-awareness-program'); ?>">Cancer Awareness Program</a></li>
                        <li><a href="<?php echo site_url('page/cancer-screening-camp'); ?>">Cancer Screening Camp</a></li>
                        <li><a href="<?php echo site_url('page/diabetes-screening-program'); ?>">Diabetes Screening Program</a></li>
                        <li><a href="<?php echo site_url('page/womens-health-program'); ?>">Women’s Health Program</a></li>
                        <li><a href="<?php echo site_url('page/child-health-program'); ?>">Child Health Program</a></li>
                        <li><a href="<?php echo site_url('page/maternal-newborn-care'); ?>">Maternal &amp; Newborn Care Program</a></li>
                        <li><a href="<?php echo site_url('page/school-health-program'); ?>">School Health Program</a></li>
                        <li><a href="<?php echo site_url('page/rural-health-program'); ?>">Rural Health Program</a></li>
                        <li><a href="<?php echo site_url('page/free-ambulance-service'); ?>">Free Ambulance Service</a></li>
                        <li><a href="<?php echo site_url('page/patient-financial-assistance'); ?>">Patient Financial Assistance</a></li>
                        <li><a href="<?php echo site_url('page/poor-needy-patient-support'); ?>">Poor &amp; Needy Patient Support</a></li>
                        <li><a href="<?php echo site_url('page/medical-equipment-donation'); ?>">Medical Equipment Donation</a></li>
                        <li><a href="<?php echo site_url('page/emergency-relief-program'); ?>">Emergency Relief Program</a></li>
                        <li><a href="<?php echo site_url('page/community-health-outreach'); ?>">Community Health Outreach</a></li>
                    </ul>
                </li>


               
                <?php $this->load->view('themes/project_navigation'); ?>
                <li class="nav-item"><a href="<?php echo site_url('doctors'); ?>" class="nav-link">Find Your Doctor</a></li>
                <li class="nav-item">
                    <a href="#" class="nav-link">Research <i class="fa-solid fa-chevron-down fa-2xs"></i></a>
                    <ul class="submenu">
                        <li><a href="<?php echo site_url('page/clinical-trials'); ?>">Clinical Trials</a></li>
                        <li><a href="<?php echo site_url('page/publications'); ?>">Publications</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="<?php echo site_url('page/health-checkup-packages'); ?>" class="nav-link">Health Packages</a></li>
                <li class="nav-item"><a href="<?php echo site_url('page/patient-reviews'); ?>" class="nav-link">Patient Reviews</a></li>
                
               
                <li class="nav-item"><a href="<?php echo site_url('page/achievements'); ?>" class="nav-link">Achievements</a></li>
                <li class="nav-item"><a href="<?php echo site_url('career'); ?>" class="nav-link"<?php echo isset($active_menu) && $active_menu === 'career' ? ' aria-current="page"' : ''; ?>>Career</a></li>
                 <li class="nav-item"><a href="<?php echo site_url('page/about-us'); ?>" class="nav-link">About Us</a></li>

            </ul>
        </nav>
        <div class="menu-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <script>
        (function () {
            var menuToggle = document.getElementById('menuToggle');
            var navMenu = document.getElementById('navMenu');
            if (!menuToggle || !navMenu) return;
            menuToggle.addEventListener('click', function () {
                navMenu.classList.toggle('active');
                if (!navMenu.classList.contains('active')) {
                    navMenu.querySelectorAll('.nav-item.mobile-open').forEach(function (item) {
                        item.classList.remove('mobile-open');
                    });
                }
            });

            navMenu.querySelectorAll('.nav-item > .nav-link').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    var submenu = this.nextElementSibling;
                    if (window.innerWidth <= 1024 && submenu && submenu.classList.contains('submenu')) {
                        event.preventDefault();
                        this.parentElement.classList.toggle('mobile-open');
                    }
                });
            });

            navMenu.querySelectorAll('.project-location-toggle').forEach(function (button) {
                function setOpen(open) {
                    button.parentElement.classList.toggle('is-open', open);
                    button.setAttribute('aria-expanded', String(open));
                }
                button.addEventListener('click', function () {
                    setOpen(button.getAttribute('aria-expanded') !== 'true');
                });
                button.parentElement.addEventListener('mouseenter', function () {
                    if (window.innerWidth > 1024) setOpen(true);
                });
                button.parentElement.addEventListener('mouseleave', function () {
                    if (window.innerWidth > 1024) setOpen(false);
                });
                button.parentElement.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') { setOpen(false); button.focus(); }
                });
            });
        }());
    </script>


