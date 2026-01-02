<?php 
require_once __DIR__ . '/../includes/functions.php';
$data = getContent(); 
?>
<section id="hero">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="container hero-content">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <span class="text-success fw-bold text-uppercase">Consulting Excellence</span>
                <h1 class="display-4 fw-bold mt-2 mb-3"><?php echo htmlspecialchars($data['hero']['title']); ?></h1>
                <p class="lead text-secondary mb-4"><?php echo htmlspecialchars($data['hero']['subtitle']); ?></p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#services" class="btn btn-custom btn-lg">Explore Services</a>
                    <a href="#contact" class="btn btn-outline-custom btn-lg">Consultation</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="core-services-card">
                    <h4 class="fw-bold mb-4">Our Core Services</h4>
                    <?php if(isset($data['services'])): ?>
                        <?php foreach($data['services'] as $service): ?>
                        <div class="core-service-item">
                            <span><?php echo htmlspecialchars($service['title']); ?></span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="services">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-success fw-bold">WHAT WE DO</h6>
            <h2 class="fw-bold">Specialized Solutions</h2>
        </div>
        <div class="row g-4">
            <?php if(isset($data['services'])): ?>
                <?php foreach($data['services'] as $service): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card p-4 text-center d-flex flex-column h-100" onclick="openServiceModal('<?php echo $service['id']; ?>')">
                        <h5 class="fw-bold"><?php echo htmlspecialchars($service['title']); ?></h5>
                        <p class="text-muted small"><?php echo htmlspecialchars($service['short_desc'] ?? $service['desc']); ?></p>
                        <span class="text-success fw-bold small mt-auto">Learn More <i class="fas fa-chevron-right ms-1"></i></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section id="about">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h6 class="text-success fw-bold">WHO WE ARE</h6>
                <h2 class="fw-bold mb-4"><?php echo htmlspecialchars($data['about']['title']); ?></h2>
                <p class="text-muted"><?php echo nl2br(htmlspecialchars($data['about']['text'])); ?></p>
            </div>
        </div>
        <div class="team-slider-container">
            <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-touch="true">
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="4000">
                        <div class="team-card">
                            <img src="https://ui-avatars.com/api/?name=Sarah+J&background=2E8B57&color=fff" alt="Team Member" class="team-img">
                            <h5 class="fw-bold">Sarah Jenkins</h5>
                            <p class="text-success mb-2">Senior EHS Consultant</p>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="4000">
                        <div class="team-card">
                            <img src="https://ui-avatars.com/api/?name=Mike+R&background=20B2AA&color=fff" alt="Team Member" class="team-img">
                            <h5 class="fw-bold">Mike Ross</h5>
                            <p class="text-success mb-2">Industrial Hygienist</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="contact">
    <div class="container">
        <div class="text-center mb-5"><h2 class="fw-bold">Get In Touch</h2><p class="text-muted">Ready to improve your environmental compliance?</p></div>
        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="contact-card">
                    <div class="mb-3 text-success h2"><i class="fas fa-phone-alt"></i></div>
                    <h4>Call Us</h4>
                    <a href="tel:+15551234567" class="h5 text-dark text-decoration-none fw-bold">+1 (555) 123-4567</a>
                </div>
            </div>
            <div class="col-md-5">
                <div class="contact-card">
                    <div class="mb-3 text-success h2"><i class="fas fa-envelope"></i></div>
                    <h4>Email Us</h4>
                    <a href="mailto:info@enviroply.com" class="h5 text-dark text-decoration-none fw-bold">info@enviroply.com</a>
                </div>
            </div>
        </div>
    </div>
</section>
