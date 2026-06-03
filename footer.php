<?php
// footer.php
?>
<footer class="pt-5 text-dark" style="background:#f9fafb;">
    <div class="container">
        <div class="row g-4">

            <!-- Brand / About -->
            <div class="col-md-4">
                <h5 class="fw-semibold mb-3">Nurture Nest</h5>
                <p class="text-muted small mb-3">
                    A child development & therapy centre providing early intervention, speech therapy,
                    occupational therapy, behaviour therapy (ABA), and parent guidance under the supervision
                    of qualified professionals.
                </p>

                <div class="d-flex gap-3 fs-5">
                    <a href="#" class="text-decoration-none text-primary"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="text-decoration-none text-danger"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://wa.me/8809677604604" class="text-decoration-none text-success"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-6 col-md-2">
                <h6 class="fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="about.php" class="text-decoration-none text-muted d-block mb-2">About Us</a></li>
                    <li><a href="team.php" class="text-decoration-none text-muted d-block mb-2">Our Team</a></li>
                    <li><a href="resources.php" class="text-decoration-none text-muted d-block mb-2">For Parents</a></li>
                    <li><a href="contact.php" class="text-decoration-none text-muted d-block mb-2">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-6 col-md-3">
                <h6 class="fw-semibold mb-3">Clinical Services</h6>
                <ul class="list-unstyled small">
                    <li><a href="assessment.php" class="text-decoration-none text-muted d-block mb-2">Developmental Assessment</a></li>
                    <li><a href="speech-therapy.php" class="text-decoration-none text-muted d-block mb-2">Speech & Language Therapy</a></li>
                    <li><a href="occupational-therapy.php" class="text-decoration-none text-muted d-block mb-2">Occupational Therapy</a></li>
                    <li><a href="aba.php" class="text-decoration-none text-muted d-block mb-2">ABA / Behaviour Therapy</a></li>
                    <li><a href="parent-training.php" class="text-decoration-none text-muted d-block mb-2">Parent Training</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-3">
                <h6 class="fw-semibold mb-3">Reach Us</h6>
                <div class="small text-muted mb-2">
                    <i class="fa-solid fa-location-dot text-primary me-2"></i>
                    House 53, Road 4, Block C, Aftab Nagar, Dhaka
                </div>
                <div class="small text-muted mb-2">
                    <i class="fa-solid fa-phone text-primary me-2"></i>
                    <a href="tel:09677604604" class="text-decoration-none text-muted">09677604604</a>
                </div>
                <div class="small text-muted mb-3">
                    <i class="fa-solid fa-envelope text-primary me-2"></i>
                    <a href="mailto:info@nurturenestbd.com" class="text-decoration-none text-muted">
                        info@nurturenestbd.com
                    </a>
                </div>

                <a href="#" data-bs-toggle="modal" data-bs-target="#screeningModal"
                   class="btn btn-primary w-100 rounded-3 fw-semibold">
                    <i class="fa-regular fa-calendar-check me-1"></i> Request a Call Back
                </a>
            </div>
        </div>

        <hr class="my-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small pb-4">
            <div>© <?php echo date('Y'); ?> Nurture Nest. All rights reserved.</div>
            <div class="mt-2 mt-md-0">Powered by Bangladesh Psychiatric Care Ltd.</div>
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/8809677604604" target="_blank"
       class="position-fixed d-flex align-items-center justify-content-center rounded-circle shadow"
       style="right:18px;bottom:18px;width:56px;height:56px;background:#25D366;color:#fff;font-size:1.4rem;z-index:999;">
        <i class="fa-brands fa-whatsapp"></i>

    </a>
</footer>
