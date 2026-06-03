
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Assessment &amp; Psychometric Evaluation | Bangladesh Psychiatric Care Ltd.</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&family=Open+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Page-specific styles -->
    <style>
        .assmnt-hero {
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 0 0, rgba(0, 140, 115, 0.12), transparent 55%),
                radial-gradient(circle at 100% 0, rgba(246, 141, 60, 0.1), transparent 55%),
                linear-gradient(135deg, #f5fbff 0%, #ffffff 45%, #f3f7ff 100%);
        }

        .assmnt-hero::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.5), transparent 70%);
            opacity: .6;
            top: -120px;
            right: -80px;
        }

        .assmnt-pill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .35rem .9rem;
            border-radius: 999px;
            background: rgba(0, 140, 115, 0.08);
            color: #008c73;
            font-size: .85rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .assmnt-pill i {
            font-size: .9rem;
        }

        .assmnt-hero-title {
            font-family: "Jost", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .assmnt-hero-title span.highlight {
            background: linear-gradient(90deg, #f17252, #3c8f49);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .assmnt-meta-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem 1.5rem;
            font-size: .9rem;
        }

        .assmnt-meta-list li {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: #495057;
        }

        .assmnt-meta-list li i {
            color: #f17252;
        }

        .assmnt-hero-graphic {
            position: relative;
            border-radius: 24px;
            background: radial-gradient(circle at 10% 0, rgba(0, 140, 115, 0.18), transparent 60%),
                radial-gradient(circle at 90% 100%, rgba(241, 114, 82, 0.16), transparent 60%),
                #0b1530;
            box-shadow: 0 18px 60px rgba(15, 23, 42, 0.35);
            overflow: hidden;
        }

        .assmnt-hero-graphic img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .92;
        }

        .assmnt-hero-tag {
            position: absolute;
            inset: auto 1.2rem 1.2rem 1.2rem;
            padding: .75rem .9rem;
            border-radius: 16px;
            background: rgba(6, 11, 25, 0.86);
            color: #f8f9fa;
            font-size: .85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }

        .assmnt-hero-tag span.label {
            font-weight: 600;
        }

        .assmnt-hero-tag span.sub {
            opacity: .85;
        }

        .assmnt-hero-tag i {
            color: #ffc857;
        }

        /* Cards */
        .assmnt-card {
            position: relative;
            height: 100%;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(0, 0, 0, .03);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            padding: 1.5rem 1.5rem 1.4rem;
        }

        .assmnt-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(241, 114, 82, 0.12), rgba(60, 143, 73, 0.08));
            opacity: 0;
            z-index: -1;
            transition: opacity .25s ease;
        }

        .assmnt-card:hover::before {
            opacity: 1;
        }

        .assmnt-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f17252, #fcb276);
            color: #fff;
            font-size: 1.3rem;
            box-shadow: 0 12px 30px rgba(241, 114, 82, .4);
        }

        .assmnt-card h4 {
            font-family: "Jost", system-ui;
            font-weight: 700;
            margin-top: 1rem;
            margin-bottom: .35rem;
        }

        /* Timeline */
        .assmnt-timeline {
            position: relative;
            padding-left: 1.4rem;
            margin: 0;
            list-style: none;
        }

        .assmnt-timeline::before {
            content: "";
            position: absolute;
            top: 0.4rem;
            bottom: 0;
            left: .35rem;
            width: 2px;
            background: linear-gradient(to bottom, #f17252, #3c8f49);
            opacity: .3;
        }

        .assmnt-timeline li {
            position: relative;
            margin-bottom: 1.2rem;
            padding-left: .9rem;
        }

        .assmnt-timeline li:last-child {
            margin-bottom: 0;
        }

        .assmnt-timeline li::before {
            content: "";
            position: absolute;
            left: -0.05rem;
            top: .35rem;
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #f17252;
            box-shadow: 0 0 0 4px rgba(241, 114, 82, .25);
        }

        .assmnt-timeline-title {
            font-weight: 600;
            font-size: .95rem;
        }

        .assmnt-timeline-desc {
            font-size: .87rem;
            color: #6c757d;
        }

        /* Process steps */
        .assmnt-step {
            position: relative;
            padding: 1.1rem 1.2rem;
            border-radius: 16px;
            background: #ffffff;
            border: 1px dashed rgba(0, 0, 0, .08);
        }

        .assmnt-step-number {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 700;
            color: #fff;
            margin-right: .4rem;
            background: linear-gradient(135deg, #3c8f49, #00a87a);
            box-shadow: 0 8px 20px rgba(60, 143, 73, .4);
        }

        /* CTA */
        .assmnt-cta {
            border-radius: 20px;
            background: radial-gradient(circle at 0 0, rgba(0, 168, 122, .14), transparent 60%),
                radial-gradient(circle at 100% 100%, rgba(241, 114, 82, .16), transparent 60%),
                #0b1530;
            color: #f8f9fa;
            box-shadow: 0 18px 60px rgba(0, 0, 0, .5);
        }

        .assmnt-cta h4 {
            font-family: "Jost", system-ui;
            font-weight: 700;
        }

        .assmnt-cta .btn-light {
            border-radius: 999px;
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .assmnt-hero {
                text-align: left;
            }

            .assmnt-hero-graphic {
                margin-top: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Topbar & Navbar -->
    <?php include 'topbar.php'; ?>
    <?php include 'navbar.php'; ?>

    <!-- Page Header Start -->
    <div class="container-fluid assmnt-hero py-5 mb-5">
        <div class="container py-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <span class="assmnt-pill">
                            <i class="fa-solid fa-brain"></i>
                            Assessment &amp; Psychometrics
                        </span>
                    </div>
                    <h1 class="assmnt-hero-title display-5 mb-3">
                        Holistic <span class="highlight">Assessment &amp; Psychometric Evaluation</span> for Your Child
                    </h1>
                    <p class="mb-4 text-muted">
                        Before beginning any intervention, we take time to truly understand your child — their strengths,
                        challenges, learning style and emotional needs. Our multidisciplinary team uses internationally
                        recognized tools to design a treatment plan that is tailored just for them.
                    </p>
                    <ul class="assmnt-meta-list mb-4">
                        <li><i class="fa-regular fa-circle-check"></i>Multidisciplinary evaluation team</li>
                        <li><i class="fa-regular fa-circle-check"></i>Standardized, evidence-based tests</li>
                        <li><i class="fa-regular fa-circle-check"></i>Detailed feedback &amp; report for families</li>
                    </ul>
                    <a href="contact.php" class="btn btn-primary rounded-pill px-4 me-2">
                        <i class="fa-solid fa-calendar-check me-2"></i>Book an Assessment
                    </a>
                    <a href="#tools" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fa-solid fa-list-check me-2"></i>View Our Tools
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="assmnt-hero-graphic">
                        <!-- Replace with a relevant illustration / photo -->
                        <img src="img/services/assessment-hero.svg" alt="Child assessment illustration">
                        <div class="assmnt-hero-tag">
                            <div>
                                <span class="label d-block">From concern to clarity</span>
                                <span class="sub">We walk with you from the first question to a clear plan for your
                                    child.</span>
                            </div>
                            <i class="fa-solid fa-children fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Main Content Start -->
    <div class="container-xxl py-5">
        <div class="container">

            <!-- Intro + Who is involved -->
            <div class="row g-4 align-items-start mb-5">
                <div class="col-lg-7">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <h4>Why Assessment Matters</h4>
                        <p class="mb-3">
                            To plan an individual treatment programme for a child, a comprehensive assessment is
                            essential. At Nurture Nest, we look beyond labels and test scores. We focus on how your
                            child thinks, plays, communicates and manages daily tasks at home and school.
                        </p>
                        <p class="mb-0">
                            Our team brings together medical, psychological, language, sensory and behavioural
                            perspectives so that you receive one integrated understanding of your child — instead of
                            fragmented opinions from multiple centres.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <h4>Our Multidisciplinary Team</h4>
                        <p class="mb-3 small text-muted">
                            Child assessments at Nurture Nest are conducted and interpreted by:
                        </p>
                        <ul class="list-unstyled mb-2 small">
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Child &
                                Adolescent Psychiatrist</li>
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Clinical Child
                                Psychologist</li>
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Speech &amp;
                                Language Therapist</li>
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Occupational
                                Therapist</li>
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Applied Behaviour
                                Analyst (ABA)</li>
                            <li class="mb-1"><i class="fa-solid fa-circle-check text-success me-2"></i>Nutritionist (as
                                required)</li>
                        </ul>
                        <p class="small mb-0 text-muted">
                            Together, they translate testing outcomes into practical recommendations for home, school and
                            therapy.
                        </p>
                    </div>
                </div>
            </div>

            <!-- What we assess + Tools -->
            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                        <h4>What We Assess</h4>
                        <p class="text-muted small mb-3">
                            Depending on your child’s profile and your concerns, we may assess:
                        </p>
                        <ul class="list-unstyled mb-0 small">
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Cognitive
                                abilities (thinking, reasoning, problem solving)</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Academic skills
                                and learning style</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Communication,
                                language and social interaction</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Sensory
                                processing, motor and daily living skills</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Attention,
                                hyperactivity, executive functions &amp; emotional regulation</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Behaviour
                                patterns and environmental triggers</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6" id="tools">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <h4>Psychometric Tools We Use</h4>
                        <p class="text-muted small mb-3">
                            Our specialists use internationally validated tools and adapt them sensitively to your
                            child’s language and context.
                        </p>
                        <ul class="assmnt-timeline">
                            <li>
                                <div class="assmnt-timeline-title">
                                    WISC-V &amp; WAIS-IV
                                </div>
                                <div class="assmnt-timeline-desc">
                                    Wechsler Intelligence Scale for Children – Fifth Edition and Wechsler Adult
                                    Intelligence Scale – Fourth Edition for cognitive / IQ assessment.
                                </div>
                            </li>
                            <li>
                                <div class="assmnt-timeline-title">
                                    ADOS-2 (Autism Diagnostic Observation Schedule)
                                </div>
                                <div class="assmnt-timeline-desc">
                                    Gold-standard observation-based assessment for Autism Spectrum Disorder, conducted
                                    by trained professionals.
                                </div>
                            </li>
                            <li>
                                <div class="assmnt-timeline-title">
                                    ADHD &amp; Behaviour Rating Scales
                                </div>
                                <div class="assmnt-timeline-desc">
                                    Structured questionnaires and clinical interviews to understand attention,
                                    impulsivity and behaviour across settings.
                                </div>
                            </li>
                            <li>
                                <div class="assmnt-timeline-title">
                                    Speech, Language &amp; Communication Assessments
                                </div>
                                <div class="assmnt-timeline-desc">
                                    Standardized tools and play-based tasks to profile receptive, expressive and
                                    pragmatic language skills.
                                </div>
                            </li>
                            <li>
                                <div class="assmnt-timeline-title">
                                    Occupational &amp; Sensory Profiles
                                </div>
                                <div class="assmnt-timeline-desc">
                                    Evaluation of fine/gross motor skills, handwriting, self-care and sensory
                                    processing patterns.
                                </div>
                            </li>
                            <li>
                                <div class="assmnt-timeline-title">
                                    Hearing &amp; Nutrition-Related Screening
                                </div>
                                <div class="assmnt-timeline-desc">
                                    When relevant, we coordinate hearing checks and nutritional assessments to support
                                    the full picture of your child’s needs.
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Who is it for + Process -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-children"></i>
                        </div>
                        <h4>Who Is This Service For?</h4>
                        <p class="small text-muted mb-3">
                            Assessment &amp; psychometric evaluation may be recommended if you notice:
                        </p>
                        <ul class="list-unstyled small mb-3">
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Concerns about
                                speech, language or social interaction</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Learning
                                difficulties, low school performance or uneven skills</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Unusual
                                behaviours, repetitive routines or sensory sensitivities</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Restlessness,
                                difficulty sitting, attention problems or impulsive behaviour</li>
                            <li class="mb-2"><i class="fa-solid fa-circle-check text-success me-2"></i>Emotional
                                concerns such as anxiety, withdrawal or frequent meltdowns</li>
                        </ul>
                        <p class="small mb-0 text-muted">
                            If you are unsure whether your child needs a full assessment, you may begin with a
                            first-time consultation, and our team will guide you.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="assmnt-card h-100">
                        <div class="assmnt-icon">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <h4>How the Assessment Process Works</h4>
                        <div class="d-flex flex-column gap-3 mt-3">
                            <div class="assmnt-step">
                                <div class="mb-1">
                                    <span class="assmnt-step-number">1</span>
                                    <strong>Intake &amp; Parent Interview</strong>
                                </div>
                                <p class="small mb-0 text-muted">
                                    We listen to your concerns, take developmental and medical history, and review any
                                    previous reports.
                                </p>
                            </div>
                            <div class="assmnt-step">
                                <div class="mb-1">
                                    <span class="assmnt-step-number">2</span>
                                    <strong>Child Observation &amp; Testing</strong>
                                </div>
                                <p class="small mb-0 text-muted">
                                    Depending on your child’s age and needs, our team conducts play-based tasks and
                                    formal psychometric tests across 1–2 sessions.
                                </p>
                            </div>
                            <div class="assmnt-step">
                                <div class="mb-1">
                                    <span class="assmnt-step-number">3</span>
                                    <strong>Team Discussion &amp; Report Preparation</strong>
                                </div>
                                <p class="small mb-0 text-muted">
                                    Specialists compile their findings into a single integrated report with clear
                                    impressions and recommendations.
                                </p>
                            </div>
                            <div class="assmnt-step">
                                <div class="mb-1">
                                    <span class="assmnt-step-number">4</span>
                                    <strong>Feedback Session with Parents</strong>
                                </div>
                                <p class="small mb-0 text-muted">
                                    Our Child &amp; Adolescent Psychiatrist and coordinator sit with you to explain the
                                    report, answer questions and outline the next steps for school, therapy and home.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA row -->
            <div class="row g-4 mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="assmnt-cta p-4 p-md-5 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                        <div>
                            <h4 class="mb-2">Ready to discuss an assessment for your child?</h4>
                            <p class="mb-0 small">
                                Share your concerns with us, and our team will help you decide the right level of
                                evaluation and support. Together, we can plan the next steps for your child’s growth and
                                well-being.
                            </p>
                        </div>
                        <div class="text-md-end">
                            <a href="tel:09604604604" class="btn btn-light mb-2">
                                <i class="fa-solid fa-phone me-2"></i>Call Reception
                            </a>
                            <br>
                            <a href="contact.php" class="btn btn-outline-light btn-sm">
                                <i class="fa-solid fa-envelope-open-text me-2"></i>Send an enquiry
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Main Content End -->

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
