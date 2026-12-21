<?php
$pageTitle = 'Home';
$home_doctors = isset($home_doctors) ? $home_doctors : array();
$home_page = isset($home_page) ? (int) $home_page : 1;
$home_doctor_total = isset($home_doctor_total) ? (int) $home_doctor_total : count($home_doctors);
$home_doctor_pages = isset($home_doctor_pages) ? (int) $home_doctor_pages : 1;
?>

<style>
/* --------------------------------------------------
   MODERN & PROFESSIONAL HOMEPAGE STYLES
-------------------------------------------------- */
:root {
    --primary-color: #0284c7;
    --primary-dark: #0369a1;
    --secondary-color: #0f172a;
    --text-muted: #64748b;
    --bg-light: #f8fafc;
    --white: #ffffff;
    --shadow-sm: 0 4px 6px -1px rgba(0,0,0,0.05);
    --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.1);
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Base Styles */
body { font-family: 'Inter', system-ui, -apple-system, sans-serif; color: var(--secondary-color); background-color: var(--bg-light); margin: 0; }
.container { max-width: 1280px; margin: 0 auto; padding: 0 20px; }
.section-head { text-align: center; max-width: 700px; margin: 0 auto 50px; }
.section-head .eyebrow { color: var(--primary-color); font-weight: 700; text-transform: uppercase; font-size: 13px; tracking: 1px; display: block; margin-bottom: 8px; }
.section-head h2 { font-size: 32px; font-weight: 800; color: var(--secondary-color); margin-bottom: 12px; }
.section-head p { color: var(--text-muted); font-size: 16px; margin: 0; }

/* Mosaic Image Animation (Unclear to Clear) */
.mosaic-img-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background: #e2e8f0;
}
.mosaic-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: blur(15px) scale(1.1) brightness(0.8);
    opacity: 0.3;
    transition: filter 1.2s cubic-bezier(0.16, 1, 0.3, 1), transform 1.2s cubic-bezier(0.16, 1, 0.3, 1), opacity 1.2s ease-in-out;
    will-change: filter, transform, opacity;
}
.mosaic-img.is-visible {
    filter: blur(0) scale(1) brightness(1);
    opacity: 1;
}

/* Action Band Cards */
.home-action-band { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: -40px; position: relative; z-index: 10; padding: 0 20px; }
.home-action { background: var(--white); padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; text-decoration: none; color: var(--secondary-color); box-shadow: var(--shadow-lg); transition: var(--transition); border: 1px solid #e2e8f0; }
.home-action:hover { transform: translateY(-5px); border-color: var(--primary-color); }
.home-action i { font-size: 28px; color: var(--primary-color); }

/* Mosaic Showcase Section */
.gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 200px; gap: 15px; }
.gallery-item { position: relative; border-radius: 12px; overflow: hidden; }
.gallery-item.large { grid-column: span 2; grid-row: span 2; }
.gallery-item.tall { grid-row: span 2; }
.gallery-item .overlay { position: absolute; inset: 0; background: rgba(7,84,119,0.9); color: #fff; padding: 20px; display: flex; flex-direction: column; justify-content: flex-end; opacity: 0; transition: var(--transition); }
.gallery-item:hover .overlay { opacity: 1; }

/* Grid Cards (Services, Doctors, Packages) */
.grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; }
.card-custom { background: var(--white); border-radius: 16px; padding: 30px; border: 1px solid #f1f5f9; box-shadow: var(--shadow-sm); transition: var(--transition); position: relative; }
.card-custom:hover { box-shadow: var(--shadow-lg); transform: translateY(-5px); }
.home-action-band { grid-template-columns: repeat(5, minmax(0, 1fr)); }
.home-emergency-action { background: var(--primary-red, #0b9ac4) !important; color: #fff !important; }
.home-emergency-action i, .home-emergency-action span span { color: rgba(255,255,255,0.9) !important; }
.home-emergency-action:hover { background: var(--brand-blue, #075477) !important; color: #fff !important; }
.home-impact-section {}
.home-impact-section .section-head h2, .home-impact-section .section-head p, .home-impact-section .section-label { color: #fff !important; }
.home-impact-section .info-card { background: var(--primary-red, #0b9ac4); border-color: var(--primary-red, #0b9ac4); color: #fff; }
.home-impact-section .info-card i, .home-impact-section .info-card .number, .home-impact-section .info-card .label { color: #fff; }
.home-doctor-card { filter: blur(10px); opacity: 0; transform: translateY(18px) scale(.97); transition: filter 1s ease, opacity 1s ease, transform 1s ease, box-shadow .4s ease; }
.home-doctor-grid.is-visible .home-doctor-card { filter: blur(0); opacity: 1; transform: translateY(0) scale(1); }
.home-doctor-pagination { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 30px auto 0; max-width: 700px; color: var(--text-muted); }
.home-doctor-pagination a { color: var(--primary-dark); font-weight: 700; text-decoration: none; }
.home-doctor-pagination a[aria-disabled="true"] { color: #94a3b8; pointer-events: none; }
.home-doctor-pagination .page-number { color: var(--secondary-color); font-weight: 700; }

/* Buttons */
.btn-primary-custom { background: var(--primary-color); color: #fff; padding: 12px 28px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block; transition: var(--transition); border: none; }
.btn-primary-custom:hover { background: var(--primary-dark); color: #fff; }

/* Responsive */
@media (max-width: 768px) {
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
    .gallery-item.large, .gallery-item.tall { grid-column: span 1; grid-row: span 1; }
    .home-action-band { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .home-doctor-pagination { font-size: 13px; gap: 8px; }
    .home-doctor-pagination a { white-space: nowrap; }
}

@media (max-width: 480px) {
    .home-action-band { grid-template-columns: 1fr; }
}
</style>

<main>
    <!-- HERO SECTION -->
    <style>
/* Family hero: homepage only. Keep the image clear of the text. */
.family-hero-section{background:#f1f9fc}
.family-hero{background:#f1f9fc}
.family-hero .family-hero-image{display:block;left:24%;width:76%;height:100%;object-fit:cover;object-position:center;animation:none!important;transform:none!important}
.family-hero .hero-overlay{background:linear-gradient(90deg,#f1f9fc 0%,#f1f9fc 25%,rgba(241,249,252,.91) 34%,rgba(241,249,252,.35) 46%,rgba(241,249,252,0) 60%)}
.family-hero .hero-content{max-width:420px}
.family-hero .hero-kicker{display:inline-flex;padding:6px 12px;margin-bottom:20px;border-radius:30px;font-size:12px;font-weight:600;letter-spacing:.3px;color:#003e9b;background:#dce7f7;border:1px solid #bdd1ee}
.family-hero h1{color:#123d52;font-size:clamp(34px,3.4vw,48px);line-height:1.14;letter-spacing:-1.3px}
.family-hero h1 span{color:#003e9b}
.family-hero .hero-content p{color:#385c70;font-size:15px;line-height:1.75;max-width:390px}
.family-hero .hero-actions{display:flex;align-items:center;gap:20px;flex-wrap:wrap}.family-hero .hero-text-link{color:#123d52;border-color:#123d52}.family-hero .hero-content p{margin-bottom:24px}
@media(max-width:1100px) and (min-width:761px){.family-hero .hero-content{max-width:350px}.family-hero h1{font-size:38px}.family-hero .hero-content p{font-size:14px}.family-hero .family-hero-image{left:20%;width:80%}}
@media(max-width:760px){
.family-hero-section{height:calc(100vw * .56314 + 380px);min-height:620px;max-height:810px}
.family-hero{padding:0;display:flex;flex-direction:column;justify-content:flex-start;align-items:stretch}
.family-hero .family-hero-image{left:0;right:0;bottom:auto;width:100%;height:auto;aspect-ratio:1671/941;object-fit:contain;object-position:center}
.family-hero .hero-overlay{background:none}
.family-hero .hero-content{width:100%;max-width:none;margin-top:calc(100vw * .56314);padding:28px 26px 32px}
.family-hero h1{font-size:32px;letter-spacing:-.9px;line-height:1.15;margin-bottom:16px}
.family-hero .hero-content p{font-size:14px;line-height:1.7;max-width:570px;margin-bottom:20px}
.family-hero .hero-actions{flex-wrap:wrap;gap:15px}
.family-hero-section .slider-btn{top:calc(100vw * .28157);transform:translateY(-50%)}
}
@media(max-width:380px){.family-hero .hero-content{padding:24px 22px}.family-hero h1{font-size:29px}}
</style>
<style>
/* Second hero artwork: preserve the complete image and its lettering. */
.clinic-hero{background:#f1f9fc}
.clinic-hero .clinic-hero-image{display:block;left:34%;right:0;width:66%;height:100%;object-fit:contain;object-position:right center;animation:none!important;transform:none!important}
.clinic-hero .hero-overlay{background:none}
.clinic-hero .hero-content{max-width:390px}
.clinic-hero .hero-kicker{display:inline-flex;padding:6px 12px;margin-bottom:20px;border-radius:30px;font-size:12px;font-weight:600;letter-spacing:.3px;color:#003e9b;background:#dce7f7;border:1px solid #bdd1ee}
.clinic-hero h1{color:#123d52;font-size:clamp(34px,3.4vw,48px);line-height:1.14;letter-spacing:-1.3px}
.clinic-hero h1 span{color:#003e9b}
.clinic-hero .hero-content p{color:#385c70;font-size:15px;line-height:1.75;max-width:390px;margin-bottom:24px}
.clinic-hero .hero-actions{display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.clinic-hero .hero-text-link{color:#123d52;border-color:#123d52}
@media(max-width:1100px) and (min-width:761px){.clinic-hero .hero-content{max-width:285px}.clinic-hero h1{font-size:34px}.clinic-hero .hero-content p{font-size:13px}.clinic-hero .clinic-hero-image{left:42%;width:58%}}
@media(max-width:760px){
.family-hero-section{height:calc(100vw * .66667 + 410px);min-height:690px;max-height:940px}
.clinic-hero{padding:0;display:flex;flex-direction:column;justify-content:flex-start;align-items:stretch}
.clinic-hero .clinic-hero-image{left:0;right:0;bottom:auto;width:100%;height:auto;aspect-ratio:1536/1024;object-fit:contain;object-position:center}
.clinic-hero .hero-content{width:100%;max-width:none;margin-top:calc(100vw * .66667);padding:28px 26px 32px}
.clinic-hero h1{font-size:32px;letter-spacing:-.9px;line-height:1.15;margin-bottom:16px}
.clinic-hero .hero-content p{font-size:14px;line-height:1.7;max-width:570px;margin-bottom:20px}
.clinic-hero .hero-actions{gap:15px}
}
@media(max-width:380px){.clinic-hero .hero-content{padding:24px 22px}.clinic-hero h1{font-size:29px}}
</style>
<section class="hero-section family-hero-section" aria-label="Medimine healthcare services">
        <div class="hero-slide family-hero active">
            <img class="hero-bg family-hero-image" src="<?=base_url('uploads/hospital_content/medimine-20261015/family-1200.webp')?>" srcset="<?=base_url('uploads/hospital_content/medimine-20261015/family-480.webp')?> 480w, <?=base_url('uploads/hospital_content/medimine-20261015/family-800.webp')?> 800w, <?=base_url('uploads/hospital_content/medimine-20261015/family-1200.webp')?> 1200w" sizes="(max-width:760px) 100vw, 80vw" alt="Illustrative concept of a family outside a Medimine clinic" width="1671" height="941" fetchpriority="high" decoding="async">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span class="hero-kicker">Medimine Healthcare</span>
                <h1>Where care begins with <span>trusted answers</span></h1>
                <p>Find a doctor, explore health packages and connect with our Arshinagar team. Service hours: 7:00 AM–11:00 PM.</p>
                <div class="hero-actions">
                    <a href="<?php echo site_url('doctors'); ?>" class="btn-book">Find a doctor <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#services" class="hero-text-link">Explore our care <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="hero-slide clinic-hero" aria-hidden="true" inert>
            <img class="hero-bg clinic-hero-image" src="<?=base_url('uploads/hospital_content/medimine-20261015/clinic-1200.webp')?>" srcset="<?=base_url('uploads/hospital_content/medimine-20261015/clinic-480.webp')?> 480w, <?=base_url('uploads/hospital_content/medimine-20261015/clinic-800.webp')?> 800w, <?=base_url('uploads/hospital_content/medimine-20261015/clinic-1200.webp')?> 1200w" sizes="(max-width:760px) 100vw, 80vw" alt="Medimine: Your Health, Our Commitment. Healthcare artwork showing a doctor speaking with a patient." width="1536" height="1024" decoding="async">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span class="hero-kicker">Care, connected</span>
                <h1>Reliable answers, <span>when they matter</span></h1>
                <p>Request a consultation, access available reports and get help planning your visit to Medimine in Arshinagar.</p>
                <div class="hero-actions">
                    <a href="<?php echo site_url('form/appointment'); ?>" class="btn-book">Book your appointment</a>
                    <a href="#doctors" class="hero-text-link">Meet the team <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <button class="slider-btn prev-btn" id="prevBtn" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider-btn next-btn" id="nextBtn" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
    </section>

    <!-- ACTION BAND -->
   <section class="home-action-band" aria-label="Patient services">
        <a class="home-action" href="<?php echo site_url('doctors'); ?>"><i class="fa-solid fa-user-doctor"></i><span><strong style="font-size: 14px;">Find a doctor</strong><span style="font-size: 12px;">Meet our specialists</span></span></a>


        <a class="home-action" href="<?php echo site_url('form/appointment'); ?>"><i class="fa-solid fa-calendar-check"></i><span style="font-size: 14px;"><strong style="font-size: 14px;">Book an appointment</strong><span  style="font-size: 12px;">Schedule your visit</span></span></a>

        <a class="home-action" href="<?php echo site_url('page/emergency'); ?>"><i class="fa-solid fa-truck-medical"></i><span><strong style="font-size: 14px;">Emergency care</strong><span style="font-size: 12px;">Hours &amp; service information</span></span></a>

        <a class="home-action" href="<?php echo site_url('page/online-report'); ?>"><i class="fa-solid fa-file-medical"></i><span><strong style="font-size: 14px;">Online reports</strong><span style="font-size: 12px;">Access your results</span></span></a>
        <a class="home-action home-emergency-action" href="tel:+8801984600800"><i class="fa-solid fa-phone-volume"></i><span><strong style="font-size: 14px;">Call Medimine</strong><span style="font-size: 12px;">+880 1984-600-800</span></span></a>
    </section>

<section class="dynamic-section" style="padding:55px 20px"><div class="container"><div class="section-head"><span class="eyebrow">Here to help you</span><h2>Your next step, made clearer</h2><p>Connect with the active medical team, access available reports and learn about Medimine’s future projects.</p></div><div class="grid-3"><article class="card-custom"><h3>Arshinagar</h3><p>Service hours: 7:00 AM–11:00 PM.</p><a href="<?=site_url('page/locations')?>">Location &amp; contact →</a></article><article class="card-custom"><h3>Our medical team</h3><p>Explore doctor qualifications and request a consultation.</p><a href="<?=site_url('doctors')?>">Meet the doctors →</a></article><article class="card-custom"><h3>Our next chapter</h3><p>Explore planned projects and our regional healthcare vision.</p><a href="<?=site_url('projects')?>">View our projects →</a></article></div></div></section>
    <!-- NEW SECTION: MOSAIC GALLERY (Unclear to Clear Animation) -->
    <section style="padding: 80px 0; background: #fff;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Our healthcare vision</span>
                <h2>Thoughtful spaces. Better care.</h2>
                <p>Illustrative healthcare imagery represents our vision. Contact our team to confirm which services and facilities are available at your visit location.</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item large mosaic-img-wrap">
                    <img data-src="https://images.pexels.com/photos/668300/pexels-photo-668300.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Advanced Lab" class="mosaic-img">
                    <div class="overlay"><h3>Laboratory concept</h3><p>Illustrative healthcare environment</p></div>
                </div>
                <div class="gallery-item mosaic-img-wrap">
                    <img data-src="https://images.pexels.com/photos/3845126/pexels-photo-3845126.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Radiology" class="mosaic-img">
                    <div class="overlay"><h3>Diagnostic care concept</h3></div>
                </div>
                <div class="gallery-item mosaic-img-wrap">
                    <img data-src="https://images.pexels.com/photos/236380/pexels-photo-236380.jpeg?auto=compress&cs=tinysrgb&w=800" alt="ICU" class="mosaic-img">
                    <div class="overlay"><h3>Patient care concept</h3></div>
                </div>
                <div class="gallery-item tall mosaic-img-wrap">
                    <img data-src="https://images.pexels.com/photos/40568/medical-appointment-doctor-healthcare-40568.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Specialist Consultation" class="mosaic-img">
                    <div class="overlay"><h3>Consultation concept</h3></div>
                </div>
                <div class="gallery-item mosaic-img-wrap">
                    <img data-src="https://images.pexels.com/photos/7088530/pexels-photo-7088530.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Emergency Ward" class="mosaic-img">
                    <div class="overlay"><h3>Emergency care concept</h3></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE SERVICES -->
    <section class="dynamic-section services-section" id="services" style="padding: 80px 0;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">What we do</span>
                <h2>Healthcare made more human</h2>
                <p>Focused services and capable teams, connected by one clear promise: better care for more people.</p>
            </div>
            <div class="grid-3">
                <article class="card-custom">
                    <div class="card-icon" style="font-size:32px; color:var(--primary-color); margin-bottom:15px;"><i class="fa-solid fa-stethoscope"></i></div>
                    <h3>Clinical Care</h3>
                    <p style="color:var(--text-muted); line-height: 1.6;">Explore doctor profiles and request a preferred consultation time. Our team will confirm the arrangements.</p>
                </article>
                <article class="card-custom">
                    <div class="card-icon" style="font-size:32px; color:var(--primary-color); margin-bottom:15px;"><i class="fa-solid fa-microscope"></i></div>
                    <h3>Advanced Diagnostics</h3>
                    <p style="color:var(--text-muted); line-height: 1.6;">Review published health packages and contact the team for current test availability, preparation and timing.</p>
                </article>
                <article class="card-custom">
                    <div class="card-icon" style="font-size:32px; color:var(--primary-color); margin-bottom:15px;"><i class="fa-solid fa-vial-virus"></i></div>
                    <h3>Report support</h3>
                    <p style="color:var(--text-muted); line-height: 1.6;">Access available diagnostic reports with your case ID and registered phone number, or contact the team for help.</p>
                </article>
            </div>
        </div>
    </section>

<section id="health-packages" style="padding:60px 0;background:var(--bg-light)"><div class="container"><div class="section-head"><span class="eyebrow">Health packages</span><h2>Choose your next step in care</h2><p>Explore our published package options and speak with the team about visit arrangements.</p></div><div class="grid-3"><?php foreach($care_packages as $key=>$package): ?><article class="card-custom"><h3><?=html_escape($package['name'])?></h3><p style="font-size:28px;font-weight:800;margin:14px 0;color:#173e51">৳ <?=number_format($package['price'])?></p><ul style="padding-left:20px;line-height:1.9;margin-bottom:24px"><?php foreach($package['items'] as $item): ?><li><?=html_escape($item)?></li><?php endforeach; ?></ul><a class="btn-primary-custom" href="<?=site_url('form/appointment').'?package='.rawurlencode($key)?>">Request this package</a></article><?php endforeach; ?></div><p style="text-align:center;margin-top:24px"><a href="<?=site_url('page/health-checkup-packages')?>">View all package details →</a></p></div></section>
    <!-- EXPANSION PROJECTS -->
    <section class="dynamic-section" style="padding: 80px 0; background:#fff;">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Our projects</span>
                <h2>Turning ambition into impact</h2>
                <p>Meet the projects expanding access, strengthening services, and preparing healthcare for what comes next.</p>
            </div>
            <div class="grid-3">
                <article class="project-card">
                    <a href="<?php echo site_url('projects/dhaka'); ?>">
                        <div class="pc-img mosaic-img-wrap" style="height:200px;">
                            <img data-src="https://images.pexels.com/photos/263402/pexels-photo-263402.jpeg?auto=compress&cs=tinysrgb&w=800" class="mosaic-img" alt="Illustrative concept for the Dhaka project">
                        </div>
                        <div class="pc-body">
                            <span class="status-badge">Upcoming</span>
                            <h3>Medimine Healthcare Dhaka</h3>
                            <p style="font-size: 15px; color:var(--text-muted);">A flagship hospital planned for advanced clinical care, diagnostics, and specialist services.</p>
                            <p class="project-status">Planned project · Contact the team for updates.</p>
                            <span class="btn-custom">View Dhaka project</span>
                        </div>
                    </a>
                </article>
                <article class="project-card">
                    <a href="<?php echo site_url('projects/khulna'); ?>">
                        <div class="pc-img mosaic-img-wrap" style="height:200px;">
                            <img data-src="https://images.pexels.com/photos/3845625/pexels-photo-3845625.jpeg?auto=compress&cs=tinysrgb&w=800" class="mosaic-img" alt="Illustrative concept for the Khulna project">
                        </div>
                        <div class="pc-body">
                            <span class="status-badge">Upcoming</span>
                            <h3>Medimine Healthcare Khulna</h3>
                            <p style="font-size: 15px; color:var(--text-muted);">Expanding quality hospital access and coordinated care for communities across the southwest.</p>
                            <p class="project-status">Planned project · Contact the team for updates.</p>
                            <span class="btn-custom">View Khulna project</span>
                        </div>
                    </a>
                </article>
                <article class="project-card">
                    <a href="<?php echo site_url('projects/rajshahi'); ?>">
                        <div class="pc-img mosaic-img-wrap" style="height:200px;">
                            <img data-src="https://images.pexels.com/photos/7089401/pexels-photo-7089401.jpeg?auto=compress&cs=tinysrgb&w=800" class="mosaic-img" alt="Illustrative concept for the Rajshahi project">
                        </div>
                        <div class="pc-body">
                            <span class="status-badge">Upcoming</span>
                            <h3>Medimine Healthcare Rajshahi</h3>
                            <p style="font-size: 15px; color:var(--text-muted);">A modern regional hospital planned to bring dependable specialist care closer to northern Bangladesh.</p>
                            <p class="project-status">Planned project · Contact the team for updates.</p>
                            <span class="btn-custom">View Rajshahi project</span>
                        </div>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- DOCTORS DIRECTORY -->
    <section class="dynamic-section home-doctors" id="doctors" style="padding: 80px 0; background:var(--bg-light);">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Our doctors</span>
                <h2>Meet the experts who care for you</h2>
                <p>Find the right specialist and request an appointment with our active medical team.</p>
            </div>
            
            <div class="grid-3 home-doctor-grid" id="doctorResults">
                <?php if (!empty($home_doctors)): ?>
                    <?php foreach ($home_doctors as $doctor): ?>
                        <?php $doctor_name = trim($doctor['name'] . ' ' . $doctor['surname']); ?>
                        <article class="card-custom doctor-card home-doctor-card">
                            <div class="doctor-avatar" style="width:100px; height:100px; margin:0 auto 15px; border-radius:50%; overflow:hidden;">
                                <?php if (!empty($doctor['image'])): ?>
                                    <img src="<?php echo base_url('uploads/staff_images/' . rawurlencode($doctor['image'])); ?>" alt="<?php echo htmlspecialchars($doctor_name); ?> profile photo" width="280" height="280" loading="lazy" decoding="async" style="width:100%; height:100%; object-fit:cover;">
                                <?php else: ?>
                                    <i class="fa-solid fa-user-doctor" style="font-size:60px; color:#cbd5e1;"></i>
                                <?php endif; ?>
                            </div>
                            <h3 style="text-align:center; margin-bottom:5px;"><?php echo htmlspecialchars($doctor_name); ?></h3>
                            <p style="text-align:center; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($doctor['designation'] ?: 'Medical Specialist'); ?></p>
                            <?php if (!empty($doctor['department'])): ?>
                                <span class="doctor-department" style="display:block; text-align:center; background:#e0f2fe; color:var(--primary-dark); font-size:12px; font-weight:600; padding:4px 8px; border-radius:4px; margin-bottom:15px;"><?php echo htmlspecialchars($doctor['department']); ?></span>
                            <?php endif; ?>
                            <?php if(!empty($doctor['qualification'])): ?><p style="text-align:center;font-size:14px;margin-bottom:14px;color:#3e5e6c"><?=html_escape($doctor['qualification'])?></p><?php endif; ?>
                            <div class="doctor-actions" style="display:flex; gap:10px; justify-content:center;">
                                <a href="<?php echo site_url('doctors/view/' . (int) $doctor['id']); ?>" class="btn-primary-custom" style="background:#e2e8f0; color:var(--secondary-color); font-size:13px; padding:8px 12px;">Profile</a>
                                <a href="<?php echo site_url('doctors/appointment/' . (int) $doctor['id']); ?>" class="btn-primary-custom" style="font-size:13px; padding:8px 12px;">Book Appointment</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card-custom home-doctor-empty" style="grid-column: 1 / -1; text-align:center;">
                        <h3>No doctors found</h3>
                        <p>Our active doctor directory is currently empty. Check the full directory for more information.</p>
                        <a href="<?php echo site_url('doctors'); ?>" class="btn-primary-custom">View all doctors</a>
                    </div>
                <?php endif; ?>
            </div>

            <?php $home_previous_url = $home_page > 1 ? site_url('frontend?page=' . ($home_page - 1) . '#doctorResults') : '#doctorResults'; ?>
            <?php $home_next_url = $home_page < $home_doctor_pages ? site_url('frontend?page=' . ($home_page + 1) . '#doctorResults') : '#doctorResults'; ?>
            <nav class="home-doctor-pagination" aria-label="Doctors pagination">
                <a href="<?php echo $home_previous_url; ?>" aria-label="Previous doctors page" aria-disabled="<?php echo $home_page <= 1 ? 'true' : 'false'; ?>"><i class="fa-solid fa-arrow-left"></i> Previous</a>
                <span><?php echo $home_doctor_total; ?> doctors <span class="page-number">| Page <?php echo $home_page; ?> of <?php echo $home_doctor_pages; ?></span></span>
                <a href="<?php echo $home_next_url; ?>" aria-label="Next doctors page" aria-disabled="<?php echo $home_page >= $home_doctor_pages ? 'true' : 'false'; ?>">Next <i class="fa-solid fa-arrow-right"></i></a>
            </nav>
        </div>
    </section>

    <!-- INVESTOR BAND -->
    <section class="dynamic-section investor-band" style="background:var(--secondary-color); color:#fff; padding:60px 0; text-align:center;">
        <div class="container">
            <span class="eyebrow" style="color:var(--primary-color);">Partner with Medimine</span>
            <h2 style="color:#fff; font-size:32px; margin-bottom:20px;">Let’s build healthier communities together</h2>
            <a href="<?php echo site_url('Apply_for_investment'); ?>" class="btn-primary-custom">Explore investment opportunities</a>
        </div>
    </section>
</main>

<style>.home-doctor-card{filter:none;opacity:1;transform:none}.gallery-item .overlay{opacity:1;background:linear-gradient(transparent,#123d52e6);padding:14px}.gallery-item .overlay h3{font-size:16px}.home-emergency-action strong{color:#fff!important}.home-emergency-action{background:#075477!important}.project-status{font-size:13px;color:#3e5e6c;margin-top:14px}.home-action-band strong,.home-action-band span span{display:block}.home-action-band .home-action{min-width:0}.home-action-band .home-action strong{line-height:1.4}.gallery-item .mosaic-img{opacity:1;filter:none}.family-hero .hero-content{max-width:475px}@media(max-width:760px){.family-hero-section{height:510px;min-height:510px;max-height:510px}.family-hero .family-hero-image{height:180px;object-fit:cover;object-position:center 44%}.family-hero .hero-content{margin-top:180px;padding:22px 20px 26px;max-width:none}.family-hero h1{font-size:29px;line-height:1.15;margin-bottom:12px}.family-hero .hero-kicker{margin-bottom:12px}.family-hero .hero-content p{font-size:14px;line-height:1.55;margin-bottom:18px}.family-hero .hero-actions{gap:14px}.family-hero-section .slider-btn{top:90px}.clinic-hero .clinic-hero-image{height:180px;object-fit:contain}.clinic-hero .hero-content{margin-top:180px;padding:22px 20px}.clinic-hero h1{font-size:29px}.clinic-hero .hero-content p{font-size:14px;line-height:1.55}.home-action-band{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:10px;padding:0 16px}.home-action-band .home-action{padding:14px 12px;gap:9px;min-height:86px}.home-action-band .home-action i{font-size:21px}.home-action-band .home-action strong{font-size:13px!important}.home-action-band .home-action span span{font-size:11px!important}.home-action-band .home-action:last-child{grid-column:1/-1;min-height:64px}.grid-3{grid-template-columns:minmax(0,1fr)}.gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:170px}.gallery-item.large{grid-column:span 2;grid-row:span 1}.gallery-item.tall{grid-row:span 1}}@media(max-width:360px){.family-hero-section{height:540px;min-height:540px;max-height:540px}.family-hero h1,.clinic-hero h1{font-size:27px}}</style>
<!-- JAVASCRIPT & INTERACTION LOGIC -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. HERO SLIDER LOGIC
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;
    let slideTimer;

    const showSlide = (index) => { 
        slides[currentSlide].classList.remove('active'); slides[currentSlide].setAttribute('aria-hidden','true'); slides[currentSlide].inert=true; 
        currentSlide = (index + slides.length) % slides.length; 
        slides[currentSlide].classList.add('active'); slides[currentSlide].removeAttribute('aria-hidden'); slides[currentSlide].inert=false; 
    };

    const resetSlideTimer = () => window.clearInterval(slideTimer);

    document.getElementById('nextBtn')?.addEventListener('click', () => { showSlide(currentSlide + 1); resetSlideTimer(); });
    document.getElementById('prevBtn')?.addEventListener('click', () => { showSlide(currentSlide - 1); resetSlideTimer(); });
    resetSlideTimer();

    // 2. MOSAIC IMAGE ANIMATION (UNCLEAR TO CLEAR ON SCROLL)
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2
    };

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                }
                img.classList.add('is-visible');
                observer.unobserve(img); // Execute animation once
            }
        });
    }, observerOptions);

    document.querySelectorAll('.mosaic-img').forEach(img => {
        imageObserver.observe(img);
    });

    const doctorObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    const doctorGrid = document.querySelector('.home-doctor-grid');
    if (doctorGrid) {
        doctorObserver.observe(doctorGrid);
    }
});
</script>