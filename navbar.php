<?php
// navbar.php
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top"
     style="--bs-navbar-padding-y: .6rem;">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:40px;height:40px;background:radial-gradient(circle at 30% 30%, #4f46e5 0%, #6d28d9 60%, #000 100%); color:#fff; font-weight:600;">
                NN
            </div>
            <div class="lh-sm">
                <div class="fw-semibold" style="font-size: .9rem;">Nurture Nest</div>
                <div class="text-muted" style="font-size: .7rem;">Child Development Centre</div>
            </div>
        </a>

        <!-- Mobile Action -->
        <div class="d-lg-none ms-auto me-2">
            <a href="tel:09677604604" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold">
                <i class="fa-solid fa-phone"></i> Call
            </a>
        </div>

        <!-- Hamburger -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-lg-4 me-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="about.php">About Us</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="servicesDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Services
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-3 p-2" aria-labelledby="servicesDropdown">
                        <li><a class="dropdown-item rounded-2" href="assessment.php">
                            Child Developmental Assessment
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="speech-therapy.php">
                            Speech & Language Therapy
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="occupational-therapy.php">
                            Occupational Therapy (OT)
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="aba.php">
                            ABA / Behaviour Therapy
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="parent-training.php">
                            Parent Training & Guidance
                        </a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="programsDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Programs
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-3 p-2" aria-labelledby="programsDropdown">
                        <li><a class="dropdown-item rounded-2" href="early-intervention.php">
                            Early Intervention Program (EIP)
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="school-readiness.php">
                            School Readiness
                        </a></li>
                        <li><a class="dropdown-item rounded-2" href="social-skills-group.php">
                            Social Skills Group
                        </a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="team.php">Our Team</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="resources.php">For Parents</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="contact.php">Contact</a>
                </li>
            </ul>

            <!-- Right CTA -->
            <div class="d-flex flex-column flex-lg-row gap-2">
                <a href="#" class="btn btn-primary rounded-pill fw-semibold px-3"
                   data-bs-toggle="modal" data-bs-target="#screeningModal">
                    <i class="fa-regular fa-calendar-check me-1"></i>
                    Book Screening
                </a>
                <a href="https://wa.me/8809677604604" target="_blank"
                   class="btn btn-outline-success rounded-pill fw-semibold px-3">
                    <i class="fa-brands fa-whatsapp me-1"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</nav>
