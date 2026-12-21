<?php
$pageTitle = 'Home';
$home_doctors = isset($home_doctors) ? $home_doctors : array();
$home_departments = isset($home_departments) ? $home_departments : array();
$home_department_id = isset($home_department_id) ? (int) $home_department_id : 0;
?>

<main>
    <section class="hero-section" aria-label="Medimine healthcare services">
        <div class="hero-slide active">
            <div class="hero-bg" style="background-image: url('<?php echo base_url('application/views/themes/sky_blue/unico%202.JPG'); ?>');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Where care begins with <span>trusted answers</span></h1>
                <p>Discover our smart digital lab with 1,500+ lab tests, advanced radiology, accurate reports, and compassionate care from experienced medical teams.</p>
                <a href="<?php echo site_url('doctors'); ?>" class="btn-book">Find a doctor <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="hero-slide">
            <div class="hero-bg" style="background-image: url('https://images.pexels.com/photos/7659568/pexels-photo-7659568.jpeg?auto=compress&cs=tinysrgb&w=1600');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Reliable answers, <span>when they matter</span></h1>
                <p>From emergency services to dependable diagnostic results, our experienced teams help you get timely care, clear answers, and support you can trust.</p>
                <a href="<?php echo site_url('form/appointment'); ?>" class="btn-book">Book your appointment</a>
            </div>
        </div>
        <button class="slider-btn prev-btn" id="prevBtn" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider-btn next-btn" id="nextBtn" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
    </section>

    <div class="search-container-wrapper">
        <div class="floating-search-bar"><input type="text" placeholder="Search care, doctors, or services" aria-label="Search care, doctors, or services"><i class="fa-solid fa-magnifying-glass"></i></div>
    </div>

    <section class="home-action-band" aria-label="Patient services">
        <a class="home-action" href="<?php echo site_url('doctors'); ?>"><i class="fa-solid fa-user-doctor"></i><span><strong style="font-size: 14px;">Find a doctor</strong><span style="font-size: 12px;">Meet our specialists</span></span></a>


        <a class="home-action" href="<?php echo site_url('form/appointment'); ?>"><i class="fa-solid fa-calendar-check"></i><span style="font-size: 14px;"><strong style="font-size: 14px;">Book an appointment</strong><span  style="font-size: 12px;">Schedule your visit</span></span></a>

        <a class="home-action" href="<?php echo site_url('page/emergency'); ?>"><i class="fa-solid fa-truck-medical"></i><span><strong style="font-size: 14px;">Emergency care</strong><span style="font-size: 12px;">Help when you need it</span></span></a>

        <a class="home-action" href="<?php echo site_url('page/online-report'); ?>"><i class="fa-solid fa-file-medical"></i><span><strong style="font-size: 14px;">Online reports</strong><span style="font-size: 12px;">Access your results</span></span></a>
        <div class="home-action home-emergency-action"><i class="fa-solid fa-phone-volume"></i><span><strong style="font-size: 14px;">Emergency hotline</strong><span style="font-size: 12px;">+880 1984-600-800</span></span></div>
    </section>

    <section class="info-cards-section">
        <h2>Care with a wider purpose</h2>
        <p>From everyday clinical needs to ambitious healthcare projects, our work is designed around trust, access, and outcomes that last.</p>
        <div class="cards-grid">
            <div class="info-card"><i class="fa-solid fa-location-dot"></i><div class="number">12</div><div class="label">Care locations</div></div>
            <div class="info-card"><i class="fa-solid fa-hospital"></i><div class="number">35+</div><div class="label">Active initiatives</div></div>
            <div class="info-card"><i class="fa-solid fa-bed-pulse"></i><div class="number">480+</div><div class="label">Care beds</div></div>
            <div class="info-card"><i class="fa-solid fa-user-doctor"></i><div class="number">120+</div><div class="label">Medical experts</div></div>
            <div class="info-card"><i class="fa-solid fa-heart-pulse"></i><div class="number">50k+</div><div class="label">People supported</div></div>
        </div>
    </section>

    <section class="dynamic-section" id="services">
        <div class="section-head"><span class="eyebrow">What we do</span><h2 style="font-size: 12px;">Healthcare made more human</h2><p>Focused services and capable teams, connected by one clear promise: better care for more people.</p></div>
        <div class="grid-3" >
            <article class="card"><div class="card-icon"><i class="fa-solid fa-stethoscope"></i></div><h3>Clinical Care</h3><p style="font-size: 12px;">Thoughtful consultations and coordinated treatment plans that put each patient’s needs first.</p></article>
            <article class="card"><div class="card-icon"><i class="fa-solid fa-microscope"></i></div><h3>Diagnostics</h3><p style="font-size: 12px;">Reliable testing and modern diagnostic support to help teams make clearer decisions sooner.</p></article>
            <article class="card"><div class="card-icon"><i class="fa-solid fa-lightbulb"></i></div><h3>Research &amp; Innovation</h3><p style="font-size: 12px;">Practical ideas, partnerships, and technology that make healthcare more accessible and effective.</p></article>
        </div>
    </section>

    <section class="dynamic-section">
        <div class="section-head"><span class="eyebrow">Our projects</span><h2>Turning ambition into impact</h2><p>Meet the projects expanding access, strengthening services, and preparing healthcare for what comes next.</p></div>
        <div class="grid-3">
            <article class="project-card"><a href="<?php echo site_url('projects/dhaka'); ?>"><div class="pc-img" style="background-image:url('https://images.pexels.com/photos/263402/pexels-photo-263402.jpeg?auto=compress&cs=tinysrgb&w=800');"></div><div class="pc-body"><span class="status-badge">Upcoming</span><h3>Medimine Healthcare Dhaka</h3><p style="font-size: 12px;">A flagship hospital planned for advanced clinical care, diagnostics, and specialist services.</p><div class="progress-wrap"><div class="progress-label"><span>Planning</span><span>35%</span></div><div class="progress-bar"><div class="progress-fill" style="width:35%"></div></div></div><span class="btn-custom">View Dhaka project</span></div></a></article>
            <article class="project-card"><a href="<?php echo site_url('projects/khulna'); ?>"><div class="pc-img" style="background-image:url('https://images.pexels.com/photos/3845625/pexels-photo-3845625.jpeg?auto=compress&cs=tinysrgb&w=800');"></div><div class="pc-body"><span class="status-badge">Upcoming</span><h3>Medimine Healthcare Khulna</h3><p style="font-size: 12px;">Expanding quality hospital access and coordinated care for communities across the southwest.</p><div class="progress-wrap"><div class="progress-label"><span>Planning</span><span>25%</span></div><div class="progress-bar"><div class="progress-fill" style="width:25%"></div></div></div><span class="btn-custom">View Khulna project</span></div></a></article>
            <article class="project-card"><a href="<?php echo site_url('projects/rajshahi'); ?>"><div class="pc-img" style="background-image:url('https://images.pexels.com/photos/7089401/pexels-photo-7089401.jpeg?auto=compress&cs=tinysrgb&w=800');"></div><div class="pc-body"><span class="status-badge">Upcoming</span><h3>Medimine Healthcare Rajshahi</h3><p style="font-size: 12px;">A modern regional hospital planned to bring dependable specialist care closer to northern Bangladesh.</p><div class="progress-wrap"><div class="progress-label"><span>Planning</span><span>20%</span></div><div class="progress-bar"><div class="progress-fill" style="width:20%"></div></div></div><span class="btn-custom">View Rajshahi project</span></div></a></article>
        </div>
        <div style="text-align:center; margin-top:30px;"><a href="<?php echo site_url('projects'); ?>" class="btn-custom" style="display:inline-block; width:auto; padding:10px 25px;">View all projects</a></div>
    </section>

    <section class="dynamic-section home-doctors" id="doctors">
        <div class="section-head"><span class="eyebrow">Our doctors</span><h2>Meet the experts who care for you</h2><p>Find the right specialist and request an appointment with our active medical team.</p></div>
        <form class="home-doctor-filter" method="get" action="<?php echo site_url('frontend'); ?>">
            <label for="home-doctor-department">Filter by department</label>
            <select id="home-doctor-department" name="department_id" onchange="this.form.submit()">
                <option value="0">All departments</option>
                <?php foreach ($home_departments as $department): ?><option value="<?php echo (int) $department['id']; ?>" <?php echo $home_department_id === (int) $department['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($department['department_name']); ?></option><?php endforeach; ?>
            </select>
            <?php if ($home_department_id > 0): ?><a href="<?php echo site_url('frontend#doctorResults'); ?>">Clear filter</a><?php endif; ?>
        </form>
        <div class="grid-3 home-doctor-grid" id="doctorResults">
            <?php if (!empty($home_doctors)): ?>
                <?php foreach ($home_doctors as $doctor): ?>
                    <?php $doctor_name = trim($doctor['name'] . ' ' . $doctor['surname']); ?>
                    <article class="card doctor-card home-doctor-card">
                        <div class="doctor-avatar"><?php if (!empty($doctor['image'])): ?><img src="<?php echo base_url('uploads/staff_images/' . rawurlencode($doctor['image'])); ?>" alt="<?php echo htmlspecialchars($doctor_name); ?> profile photo"><?php else: ?><i class="fa-solid fa-user-doctor"></i><?php endif; ?></div>
                        <h3><?php echo htmlspecialchars($doctor_name); ?></h3>
                        <p><?php echo htmlspecialchars($doctor['designation'] ?: 'Medical Specialist'); ?></p>
                        <?php if (!empty($doctor['department'])): ?><span class="doctor-department"><?php echo htmlspecialchars($doctor['department']); ?></span><?php endif; ?>
                        <div class="doctor-actions"><a href="<?php echo site_url('doctors/view/' . (int) $doctor['id']); ?>" class="btn-custom">View profile</a><a href="<?php echo site_url('doctors/appointment/' . (int) $doctor['id']); ?>" class="btn-custom doctor-book">Make appointment</a></div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card"><h3>No doctors found</h3><p>Try another department or view the full doctor directory.</p><a href="<?php echo site_url('doctors'); ?>" class="btn-custom">View all doctors</a></div>
            <?php endif; ?>
        </div>
        <div style="text-align:center; margin-top:30px;"><a href="<?php echo site_url('doctors'); ?>" class="btn-custom" style="display:inline-block; width:auto; padding:10px 25px;">View all doctors</a></div>
    </section>

    <section class="dynamic-section investor-band"><div class="section-head"><span class="eyebrow">Partner with Medimine</span><h2>Let’s build healthier communities together</h2></div><a href="<?php echo site_url('Apply_for_investment'); ?>" class="btn-book">Explore investment opportunities</a></section>
</main>

<script>
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;
    let slideTimer;
    const showSlide = (index) => { slides[currentSlide].classList.remove('active'); currentSlide = (index + slides.length) % slides.length; slides[currentSlide].classList.add('active'); };
    const resetSlideTimer = () => { window.clearInterval(slideTimer); slideTimer = window.setInterval(() => showSlide(currentSlide + 1), 6000); };
    document.getElementById('nextBtn').addEventListener('click', () => { showSlide(currentSlide + 1); resetSlideTimer(); });
    document.getElementById('prevBtn').addEventListener('click', () => { showSlide(currentSlide - 1); resetSlideTimer(); });
    resetSlideTimer();
</script>
