<?php
// Nurture Nest Landing Page - Part 1
// Keep your existing config include path if different.
include_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>

  <!-- ===================== CORE ===================== -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  <!-- ===================== PRIMARY SEO ===================== -->
  <title>Nurture Nest | Child Development & Early Intervention (EIP, ABA, OT, SLT) in Dhaka</title>

  <meta name="description"
        content="Nurture Nest is the child development centre of Bangladesh Psychiatric Care Ltd. We provide Early Intervention Program (EIP), ABA, Occupational Therapy (OT), Speech-Language Therapy (SLT), psychometric evaluation and special education in Dhanmondi, Dhaka." />

  <!-- Keep keywords modest (optional) -->
  <meta name="keywords"
        content="Nurture Nest, child development, early intervention, EIP, ABA, occupational therapy, OT, speech therapy, SLT, psychometric assessment, special education, autism support, Dhaka, Bangladesh" />

  <meta name="author" content="Nurture Nest" />

  <!-- Robots -->
  <meta name="robots"
        content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />

  <!-- Canonical -->
  <link rel="canonical" href="https://nurturenestbd.com/" />

  <!-- Hreflang -->
  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="en" />
  <link rel="alternate" href="https://nurturenestbd.com/bn/" hreflang="bn" />
  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="x-default" />

  <!-- ===================== BRAND / ICONS ===================== -->
  <link rel="icon" type="image/png" sizes="32x32" href="/images/50NN.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/images/50NN.png" />
  <meta name="theme-color" content="#0d6efd" />

  <!-- Optional PWA -->
  <link rel="manifest" href="/site.webmanifest" />

  <!-- ===================== OPEN GRAPH ===================== -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Nurture Nest" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:title"
        content="Nurture Nest | Child Development & Early Intervention in Dhaka" />
  <meta property="og:description"
        content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children under one roof in Dhanmondi, Dhaka." />
  <meta property="og:url" content="https://nurturenestbd.com/" />
  <meta property="og:image" content="https://nurturenestbd.com/images/50NN.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Nurture Nest Child Development Centre" />

  <!-- ===================== TWITTER/X ===================== -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title"
        content="Nurture Nest | Child Development & Early Intervention in Dhaka" />
  <meta name="twitter:description"
        content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children in Dhanmondi, Dhaka." />
  <meta name="twitter:image" content="https://nurturenestbd.com/images/50NN.png" />

  <!-- ===================== SEARCH ENGINE VERIFICATION ===================== -->
  <meta name="google-site-verification" content="Viyruh34dMvl2l-iwU0sFW1BmlFt9irLKT4b5JEZ8qg" />

  <!-- ===================== ADVANCED STRUCTURED DATA ===================== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://nurturenestbd.com/#org",
        "name": "Nurture Nest",
        "url": "https://nurturenestbd.com/",
        "logo": {
          "@type": "ImageObject",
          "url": "https://nurturenestbd.com/images/50NN.png"
        },
        "sameAs": [
          "https://www.facebook.com/bd.nurturenest",
          "https://www.youtube.com/@BangladeshPsychiatricCare",
          "https://www.instagram.com/nurturenest11/"
        ]
      },
      {
        "@type": "WebSite",
        "@id": "https://nurturenestbd.com/#website",
        "url": "https://nurturenestbd.com/",
        "name": "Nurture Nest",
        "publisher": { "@id": "https://nurturenestbd.com/#org" }
      },
      {
        "@type": "WebPage",
        "@id": "https://nurturenestbd.com/#homepage",
        "url": "https://nurturenestbd.com/",
        "name": "Nurture Nest | Child Development & Early Intervention in Dhaka",
        "isPartOf": { "@id": "https://nurturenestbd.com/#website" },
        "about": { "@id": "https://nurturenestbd.com/#clinic" },
        "primaryImageOfPage": {
          "@type": "ImageObject",
          "url": "https://nurturenestbd.com/images/50NN.png"
        },
        "inLanguage": "en"
      },
      {
        "@type": "MedicalClinic",
        "@id": "https://nurturenestbd.com/#clinic",
        "name": "Nurture Nest",
        "url": "https://nurturenestbd.com/",
        "image": "https://nurturenestbd.com/images/50NN.png",
        "telephone": "+8809604604604",
        "email": "nurturenest@bpclbd.com",
        "description": "Child development centre of Bangladesh Psychiatric Care Ltd. Early Intervention (EIP), ABA, OT, SLT, assessments and special education.",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Shimanto Shambhar Shopping Complex (6th Floor), Dhanmondi Road# 2",
          "addressLocality": "Dhaka",
          "postalCode": "1205",
          "addressCountry": "BD"
        },
        "parentOrganization": {
          "@type": "Organization",
          "name": "Bangladesh Psychiatric Care Ltd."
        },
        "hasOfferCatalog": {
          "@type": "OfferCatalog",
          "name": "Nurture Nest Services",
          "itemListElement": [
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Assessment and Psychometric Evaluation" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Early Intervention Program (EIP)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Speech-Language Therapy (SLT)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Applied Behavior Analysis (ABA)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Occupational Therapy (OT)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Music and Art Therapy" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Daycare and After-School Care" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Weekend Fun Activities" } }
          ]
        }
      }
    ]
  }
  </script>

  <!-- ===================== PERFORMANCE (SEO-HELPFUL) ===================== -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  <link rel="preconnect" href="https://unpkg.com" crossorigin />

  <!-- ===================== LIBS ===================== -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- ===================== BRAND + PAGE CSS (Part 1 base) ===================== -->
  <style>
    :root{
      --nn-bg:#0b0f1e;
      --nn-surface:#0f152b;
      --nn-surface-2:#121a36;
      --nn-primary:#7c83ff;
      --nn-primary-alt:#ff5c8d;
      --nn-accent:#7c83ff;
      --nn-pink:#ff5c8d;

      --nn-text:#f7f8ff;
      --nn-muted:rgba(255,255,255,.72);
      --nn-soft:rgba(255,255,255,.08);

      --nn-radius-1:14px;
      --nn-radius-2:18px;
      --nn-radius-3:24px;
      --nn-shadow-1:0 10px 30px rgba(0,0,0,.28);
      --nn-shadow-2:0 16px 50px rgba(0,0,0,.38);
      --nn-glow:0 0 0 1px rgba(124,131,255,.18), 0 0 30px rgba(124,131,255,.12);
    }

    html,body{height:100%;}
    body{
      background:
        radial-gradient(900px 500px at 8% 10%, rgba(124,131,255,.12), transparent 60%),
        radial-gradient(900px 500px at 92% 20%, rgba(255,92,141,.12), transparent 60%),
        linear-gradient(180deg, var(--nn-bg), #070a14 70%);
      color:var(--nn-text);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      overflow-x:hidden;
    }

    /* ===================== NAVBAR ===================== */
    .navbar{
      backdrop-filter: blur(18px);
      background: rgba(8,12,28,.55);
      border-bottom: 1px solid rgba(255,255,255,.06);
      transition: .25s ease;
      padding: .85rem 0;
    }
    .navbar.scrolled{
      background: rgba(8,12,28,.85);
      box-shadow: var(--nn-shadow-1);
    }
    .navbar-brand{
      font-weight: 700;
      letter-spacing:.2px;
    }
    .navbar-brand img{
      height: 34px;
      width: auto;
      border-radius: 8px;
      box-shadow: 0 0 0 1px rgba(255,255,255,.08);
    }
    .nav-link{
      color: rgba(255,255,255,.78) !important;
      font-weight: 500;
      position: relative;
    }
    .nav-link:hover{color:#fff !important;}
    .nav-link.active{color:#fff !important;}

    .nn-nav-cta{
      background: linear-gradient(90deg, var(--nn-primary), var(--nn-primary-alt));
      border: 0;
      color: #fff !important;
      padding: .55rem 1rem;
      border-radius: 999px;
      font-weight: 600;
      box-shadow: var(--nn-glow);
    }
    .nn-nav-cta:hover{
      transform: translateY(-1px);
      filter: saturate(1.08);
    }

    /* ===================== SECTION BASE ===================== */
    .section{
      padding: 80px 0;
      position: relative;
    }
    @media (max-width: 576px){
      .section{padding: 64px 0;}
    }
    .section-head h2{
      font-weight: 800;
      letter-spacing:.2px;
    }
    .lead-muted{color: var(--nn-muted);}

    /* ===================== HERO ===================== */
    .hero{
      padding-top: 110px;
      padding-bottom: 70px;
    }
    .hero-badge{
      display:inline-flex;
      gap:.5rem;
      align-items:center;
      padding:.35rem .75rem;
      border-radius:999px;
      background: rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.08);
      color: rgba(255,255,255,.9);
      font-size:.78rem;
    }
    .hero h1{
      font-size: clamp(2rem, 4vw, 3.1rem);
      font-weight: 900;
      line-height: 1.08;
    }
    .hero-gradient{
      background: linear-gradient(90deg, var(--nn-primary), var(--nn-primary-alt));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    .hero-video-wrap{
      border-radius: var(--nn-radius-3);
      overflow: hidden;
      background: #000;
      box-shadow: var(--nn-shadow-2);
      border: 1px solid rgba(255,255,255,.06);
    }

    .hero-info-panel{
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--nn-radius-2);
      padding: 18px 18px 16px;
    }
    .hero-info-kicker{
      font-size:.75rem;
      letter-spacing:.14em;
      text-transform: uppercase;
      color: rgba(255,255,255,.72);
    }
    .hero-info-title{
      font-weight: 800;
      margin: 6px 0 2px;
    }
    .hero-info-desc{
      color: var(--nn-muted);
      font-size: .98rem;
      margin: 0;
    }

    .btn-cta{
      background: linear-gradient(90deg, var(--nn-primary), var(--nn-primary-alt));
      border: 0;
      color: #fff;
      font-weight: 700;
      border-radius: 14px;
      padding: .75rem 1.1rem;
      box-shadow: var(--nn-glow);
    }
    .btn-cta:hover{
      transform: translateY(-1px);
      filter:saturate(1.08);
    }
    .btn-ghost{
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.1);
      color: #fff;
      font-weight: 600;
      border-radius: 14px;
      padding: .72rem 1.05rem;
    }

    /* ===================== OPTIONAL FULLBLEED HIGHLIGHTS (Part 1 placeholder) ===================== */
    .feature-fullbleed{
      background:
        linear-gradient(120deg, rgba(124,131,255,.08), transparent 40%),
        linear-gradient(240deg, rgba(255,92,141,.08), transparent 40%),
        linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
      border-top: 1px solid rgba(255,255,255,.06);
      border-bottom: 1px solid rgba(255,255,255,.06);
    }

    /* ===================== HERO VIDEO SWIPER UI ===================== */
    .heroVideoSwiper .swiper-pagination-bullet{
      background: rgba(255,255,255,.35);
      opacity: 1;
    }
    .heroVideoSwiper .swiper-pagination-bullet-active{
      background: #fff;
    }
  </style>
</head>

<body>

  <!-- ===================== NAVBAR ===================== -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
        <img src="images/ATI_NN.png" alt="Nurture Nest">
        <span>Nurture Nest</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#notice">Updates</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#whychoose">Why Choose</a></li>
          <li class="nav-item"><a class="nav-link" href="#team">Therapists</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#tour">Tour</a></li>
          <li class="nav-item ms-lg-2">
            <a class="btn nn-nav-cta" href="tel:09604604604">
              <i class="fa-solid fa-phone me-1"></i> Call
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===================== HERO ===================== -->
  <header id="top" class="hero">
    <div class="container">
      <div class="row g-4 align-items-center">

        <!-- LEFT -->
        <div class="col-lg-6" data-aos="fade-right">
          <span class="hero-badge mb-3">
            <i class="fa-solid fa-child-reaching"></i>
            Child Development & Early Intervention in Dhaka
          </span>

          <!-- H1 kept single and strong for SEO -->
          <h1 class="mb-3">
            Early support that
            <span class="hero-gradient">changes everything</span>
            for your child
          </h1>

          <p class="lead-muted mb-4">
            Nurture Nest offers Early Intervention Program (EIP), ABA, Occupational Therapy (OT),
            Speech-Language Therapy (SLT), Psychometric Assessment and Special Education —
            designed for children’s real-life growth and independence.
          </p>

          <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="#services" class="btn btn-cta">
              <i class="fa-solid fa-sparkles me-1"></i> Explore Services
            </a>
            <a href="#notice" class="btn btn-ghost">
              <i class="fa-regular fa-bell me-1"></i> Latest Updates
            </a>
          </div>

          <div class="hero-info-panel">
            <div class="hero-info-kicker">Currently Highlighted</div>
            <div class="hero-info-title" id="heroInfoTitle">Early Intervention Program (EIP)</div>
            <p class="hero-info-desc" id="heroInfoDesc">
              Structured weekday program blending OT, SLT, ABA and special education for ages 2.5–6.
            </p>
          </div>
        </div>

        <!-- RIGHT -->
        <div class="col-lg-6" data-aos="fade-left">
          <div class="hero-video-wrap p-2">
            <div class="swiper heroVideoSwiper">
              <div class="swiper-wrapper">

                <div class="swiper-slide"
                     data-title="Early Intervention Program (EIP)"
                     data-desc="A structured 5-day program integrating OT, SLT, ABA and special education.">
                  <div class="ratio ratio-16x9 rounded-4 overflow-hidden bg-black">
                    <video autoplay muted loop playsinline preload="metadata"
                           style="width:100%;height:100%;object-fit:cover;">
                      <source src="assets/video/hero/eip.mp4" type="video/mp4">
                    </video>
                  </div>
                </div>

                <div class="swiper-slide"
                     data-title="Occupational Therapy (OT)"
                     data-desc="Sensory integration, fine-motor, ADLs and school participation support.">
                  <div class="ratio ratio-16x9 rounded-4 overflow-hidden bg-black">
                    <video autoplay muted loop playsinline preload="metadata"
                           style="width:100%;height:100%;object-fit:cover;">
                      <source src="assets/video/hero/ot.mp4" type="video/mp4">
                    </video>
                  </div>
                </div>

                <div class="swiper-slide"
                     data-title="Speech-Language Therapy (SLT)"
                     data-desc="Communication, articulation, fluency and social language development.">
                  <div class="ratio ratio-16x9 rounded-4 overflow-hidden bg-black">
                    <video autoplay muted loop playsinline preload="metadata"
                           style="width:100%;height:100%;object-fit:cover;">
                      <source src="assets/video/hero/slt.mp4" type="video/mp4">
                    </video>
                  </div>
                </div>

              </div>
              <div class="swiper-pagination"></div>
            </div>

            <!-- Hero nav buttons (if your Part 2 JS expects these IDs) -->
            <div class="d-flex justify-content-between mt-2">
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-light border" id="heroPrev" aria-label="Previous">
                  <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button class="btn btn-sm btn-light border" id="heroNext" aria-label="Next">
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </div>
              <div class="small text-white-50 d-none d-sm-block">
                <span id="heroVideoCaption">Early support changes everything.</span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </header>

  <!-- ================= ABOUT (Part 1 placeholder wrapper - Part 2 may expand) ================= -->
  <section id="about" class="section">
    <div class="container">
      <div class="text-center mb-5 section-head mx-auto">
        <h2 class="mb-2">
          About
          <span style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));
                       -webkit-background-clip:text;-webkit-text-fill-color:transparent">
            Nurture Nest
          </span>
        </h2>
        <p class="lead-muted mx-auto" style="max-width:760px">
          A child development centre of Bangladesh Psychiatric Care Ltd. with integrated EIP, ABA,
          OT, SLT, psychometric assessment and special education under one roof.
        </p>
      </div>
    </div>
  </section>

  <!-- PART 1 END -->
  <!-- ================= ABOUT (Part 1 placeholder wrapper - Part 2 continues content) ================= -->
  <!-- You can add your About visuals/content above if you already had them in Part 1 -->

  <!-- WHY CHOOSE US -->
  <section id="whychoose" class="section">
    <div class="blob"></div>
    <div class="container position-relative">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h4 class="mb-2">
            Why
            <span
              style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent">
              Choose Us
            </span>
          </h4>

          <p class="lead-muted mb-4">Every child is unique — we personalize therapy plans to unlock potential through
            science and compassion.</p>

          <div class="row g-3">
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-clipboard-list"></i></div>
                <h6 class="mt-2 mb-0 text-center">Individualized Plans</h6>
                <p class="sub mt-1 mb-0 text-center">Tailored programs designed to meet each child’s unique needs.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-user-doctor"></i></div>
                <h6 class="mt-2 mb-0 text-center">Qualified Experts</h6>
                <p class="sub mt-1 mb-0 text-center">A multidisciplinary team of therapists, full time child
                  Psychiatrist, psychologists, and specialists.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-people-roof"></i></div>
                <h6 class="mt-2 mb-0 text-center">Family Support</h6>
                <p class="sub mt-1 mb-0 text-center">Parenting workshops and caregiver training to empower families in
                  their journey.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-hand-holding-heart"></i></div>
                <h6 class="mt-2 mb-0 text-center">Comprehensive Packages</h6>
                <p class="sub mt-1 mb-0 text-center">Inclusive of therapy, consultation, and support services under one
                  roof.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-flask-vial"></i></div>
                <h6 class="mt-2 mb-0 text-center">Evidence-Based Methods</h6>
                <p class="sub mt-1 mb-0 text-center">Standardized tools & proven therapies.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-child-reaching"></i></div>
                <h6 class="mt-2 mb-0 text-center">Additional Service</h6>
                <p class="sub mt-1 mb-0 text-center">Meal Plans, Parenting and Caregiver Training</p>
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT: welcome panel -->
        <div class="col-lg-6" data-aos="fade-left">
          <div class="welcome-card">
            <h4 class="mb-2">
              Welcome to
              <span
                style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent">
                Nurture Nest!
              </span>
            </h4>

            <p>
              Nurture Nest is the child care unit of Bangladesh Psychiatric Care Limited, the first consultation center
              in
              Bangladesh that provides comprehensive psychiatric solutions for all mental health requirements. We have
              been
              providing effective quality mental health treatment programs since 2021.
            </p>

            <p>
              At Nurture Nest, we provide specialized care and therapeutic services for children with unique
              developmental and
              behavioral needs.
            </p>

            <p>
              Nurture Nest is distinguished from other centres by the fact that it is accelerated and monitored by a
              team of
              Child and Adolescent Psychiatrists and Paediatric Neurologists. All therapeutic interventions are
              conducted and
              supervised by qualified and expert therapists. Here, you will find various therapies including Applied
              Behavior
              Analysis (ABA) Therapy, Occupational Therapy (OT), Speech-Language Therapy (SLT), along with all child
              developmental therapies, psychotherapy, medical consultations, parent training, and even training for your
              child's
              caregiver—all in one location—eliminating the need to visit multiple centers for your child.
            </p>

            <p>
              Our occupational and speech therapists have vast experience and have attained internationally certified
              professional training in their respective field.
            </p>

            <p>
              We believe that every child is a unique individual with different strengths and abilities, therefore we
              tailor our
              education programs to each individual child to provide significant learning opportunities and benefits for
              him or
              her. With the right learning opportunities and recovery programmes, we can maximise your child's
              potential.
            </p>

            <p>
              We work closely with you — the parents — to ensure we give you and your your children the best possible
              support.
            </p>

            <a href="#services" class="btn-readmore mt-2">Our Services</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= TEAM (Minimal Carousel) ================= -->
  <section class="section" id="team">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between mb-3">
        <div class="text-center mb-5 section-head mx-auto">
          <h2 class="mb-2">
            Certified
            <span
              style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent">
              Therapist
            </span>
          </h2>
          <p class="text-muted mb-0 small">Compact view — photo on top, quick book &amp; video actions.</p>
        </div>
        <div class="team-nav-min">
          <button class="btn btn-sm btn-light border" id="teamPrevMin" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button class="btn btn-sm btn-light border" id="teamNextMin" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>

      <div class="swiper nnTeamSwiper--minimal">
        <div class="swiper-wrapper">

          <!-- 1 – Dr. Irin (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/irin.mp4",
                     "title": "Meet Dr. Irin",
                     "desc": "Clinical lead at Nurture Nest introducing our early intervention focus.",
                     "thumb": "images/AK01.jpg"
                   },
                   {
                     "src": "images/intro/irin.mp4",
                     "title": "Early Intervention Program Overview",
                     "desc": "How the EIP team supports children and families at Nurture Nest.",
                     "thumb": "images/AK01.jpg"
                   },
                   {
                     "src": "images/intro/irin.mp4",
                     "title": "Tips for Parents",
                     "desc": "Practical suggestions for supporting your child at home.",
                     "thumb": "images/AK01.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK01.jpg" alt="Dr. Irin Binte Azad">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Dr. Irin Binte Azad</h6>
                <div class="nn-edu">MBBS, PGT on Psychiatry</div>
                <div class="nn-designation">Parenting Coach, Women Support Initiative Forum (WSIF)</div>
                <div class="nn-role">Clinical Lead</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250031106"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 2 – Sonia (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/sonia.mp4",
                     "title": "Meet Ms. Sonia",
                     "desc": "Special Education In-Charge sharing her classroom philosophy.",
                     "thumb": "images/AK03.jpg"
                   },
                   {
                     "src": "images/intro/sonia1.mp4",
                     "title": "Inside the Classroom",
                     "desc": "How she structures small-group and 1:1 sessions.",
                     "thumb": "images/AK03.jpg"
                   },
                   {
                     "src": "assets/video/team/sonia2 .mp4",
                     "title": "Working with Families",
                     "desc": "Collaborating with parents for consistent routines.",
                     "thumb": "images/AK03.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK03.jpg" alt="Ms. Sonia Rahman">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Ms. Sonia Rahman</h6>
                <div class="nn-edu">BSED,MSED,MSC,BSC, MPH(UGM, Indonesia),BOT(DU)</div>
                <div class="nn-role">Special Education In-Charge</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250035335"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 3 – Tajrian (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/tajrian.mp4",
                     "title": "Meet Tajrian",
                     "desc": "Special Educator focusing on early learning and school readiness.",
                     "thumb": "images/AK07.jpg"
                   },
                   {
                     "src": "assets/video/team/tajrian.mp4",
                     "title": "Group Activities",
                     "desc": "How group tasks are used to build social skills.",
                     "thumb": "images/AK07.jpg"
                   },
                   {
                     "src": "assets/video/team/tajrian.mp4",
                     "title": "Working on Attention",
                     "desc": "Strategies to support attention and participation.",
                     "thumb": "images/AK07.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK07.jpg" alt="Tajrian Hasan">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Tajrian Hasan</h6>
                <div class="nn-edu">B.Ed(Professional), BSc, MSc (Child Development)</div>
                <div class="nn-role">Special Educator</div>
              </div>
              <div class="nn-actions">
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 4 – Farhana C (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/Farhana Chy.mp4",
                     "title": "Meet Farhana",
                     "desc": "Special Educator working with structured play and adaptive routines.",
                     "thumb": "images/AK06.jpg"
                   },
                   {
                     "src": "assets/video/team/farhana_c.mp4",
                     "title": "Play-Based Learning",
                     "desc": "Using play as a tool to build skills.",
                     "thumb": "images/AK06.jpg"
                   },
                   {
                     "src": "assets/video/team/farhana_c.mp4",
                     "title": "Supporting Behaviour",
                     "desc": "Gentle strategies for behaviour support in class.",
                     "thumb": "images/AK06.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK06.jpg" alt="Farhana Chowdhury">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Farhana Chowdhury</h6>
                <div class="nn-edu">B.Ed(Professional), BSc, MSc (Child Development)</div>
                <div class="nn-role">Special Educator</div>
              </div>
              <div class="nn-actions">
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 5 – Tahmina (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/tahmina.mp4",
                     "title": "Meet Ms. Tahmina",
                     "desc": "Pediatric OT focusing on sensory integration and ADLs.",
                     "thumb": "images/AK09.jpg"
                   },
                   {
                     "src": "assets/video/team/tahmina.mp4",
                     "title": "Sensory Gym Activities",
                     "desc": "How OT sessions use movement and sensory input.",
                     "thumb": "images/AK09.jpg"
                   },
                   {
                     "src": "assets/video/team/tahmina.mp4",
                     "title": "Fine Motor Skills",
                     "desc": "Building handwriting and hand strength.",
                     "thumb": "images/AK09.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK09.jpg" alt="Ms. Tahmina Akter">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Ms. Tahmina Akter</h6>
                <div class="nn-edu">MPH(UGM,Indonesia),BOT (DU), BHPI, CRP</div>
                <div class="nn-role">Pediatric Occupational Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030103"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 6 – Mouly (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/Mouly.mp4",
                     "title": "Meet Mouly",
                     "desc": "Occupational & Speech Therapist combining OT+SLT goals.",
                     "thumb": "images/AK02.jpg"
                   },
                   {
                     "src": "assets/video/team/mouly.mp4",
                     "title": "OT + SLT Integration",
                     "desc": "How sessions target both sensory and communication.",
                     "thumb": "images/AK02.jpg"
                   },
                   {
                     "src": "assets/video/team/mouly.mp4",
                     "title": "Supporting Regulation",
                     "desc": "Helping children stay calm, engaged and communicative.",
                     "thumb": "images/AK02.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK02.jpg" alt="Farhana Nasrin Mouly">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Farhana Nasrin Mouly</h6>
                <div class="nn-edu">B.Sc In OT (DU,CRP), A.S. Certification(ICDDRB), KOICA Certification</div>
                <div class="nn-role">Occupational &amp; Speech Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030107"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 7 – Peu (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/Peu.mp4",
                     "title": "Meet Peu",
                     "desc": "Behaviour Therapist using ABA-based strategies.",
                     "thumb": "images/AK05.jpg"
                   },
                   {
                     "src": "assets/video/team/peu.mp4",
                     "title": "Skill Building",
                     "desc": "Using reinforcement to teach new skills.",
                     "thumb": "images/AK05.jpg"
                   },
                   {
                     "src": "assets/video/team/peu.mp4",
                     "title": "Home Program Support",
                     "desc": "Helping families continue therapy at home.",
                     "thumb": "images/AK05.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK05.jpg" alt="Jannatul Hurrain Peu">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Jannatul Hurrain Peu</h6>
                <div class="nn-edu">BSc & MSc (Child Development)</div>
                <div class="nn-role">Behaviour Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030680"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 8 – Rahima (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/Shuma.mp4",
                     "title": "Meet Rahima",
                     "desc": "Behaviour Therapist focusing on routines and participation.",
                     "thumb": "images/AK04.jpg"
                   },
                   {
                     "src": "assets/video/team/rahima.mp4",
                     "title": "Functional Communication",
                     "desc": "Helping children communicate needs more clearly.",
                     "thumb": "images/AK04.jpg"
                   },
                   {
                     "src": "assets/video/team/rahima.mp4",
                     "title": "Supporting Transitions",
                     "desc": "Strategies for smoother transitions during the day.",
                     "thumb": "images/AK04.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK04.jpg" alt="Rahima Begum">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Rahima Begum</h6>
                <div class="nn-edu">MSc(Psy), Certified PArenting Coach(India), AIU(DU)</div>
                <div class="nn-role">Behaviour Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030098"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 9 – Mamun (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/mamun.mp4",
                     "title": "Meet Md. Mamun",
                     "desc": "Audiologist & SLT supporting hearing and communication.",
                     "thumb": "images/AK08.jpg"
                   },
                   {
                     "src": "assets/video/team/mamun.mp4",
                     "title": "Speech & Language Goals",
                     "desc": "Building vocabulary, clarity and understanding.",
                     "thumb": "images/AK08.jpg"
                   },
                   {
                     "src": "assets/video/team/mamun.mp4",
                     "title": "Hearing & Assessment",
                     "desc": "Hearing assessment and early intervention support.",
                     "thumb": "images/AK08.jpg"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK08.jpg" alt="Md. Abdullah Al Mamun">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Md. Abdullah Al Mamun</h6>
                <div class="nn-edu">BSc in Audiology & Speech Language Pathology,PISER,BUP</div>
                <div class="nn-role">Audiologist &amp; SLT</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030099"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 10 – Shihab (MULTI VIDEO) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/shihab.mp4",
                     "title": "Meet Shihab",
                     "desc": "Speech & Language Therapist supporting communication and functional speech.",
                     "thumb": "images/shihab1.png"
                   }
                 ]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/shihab1.png" alt="Shihab Ussin Waresi">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Shihab Ussin Waresi</h6>
                <div class="nn-edu">BSc. (Hons) in Speech and Language Therapy</div>
                <div class="nn-role">Speech &amp; Lanuguage Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030109"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 11 – Aminul (playlist placeholder to keep JS stable) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/" alt="Md. Aminul Haque">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Md. Aminul Haque</h6>
                <div class="nn-edu">BSc. in Occupational Therapy (BHPI), CRP</div>
                <div class="nn-role">Sr. Occupational Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030111"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 12 – Mahabubur Rahman (playlist placeholder to keep JS stable) -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-videos='[]'>
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/" alt="Mahabubur Rahman">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Mahabubur Rahman</h6>
                <div class="nn-edu">BSc. (Occupational Therapy), MPH</div>
                <div class="nn-role">Occupational Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250034174"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button">
                  <i class="fa-solid fa-play"></i><span>Video</span>
                </button>
              </div>
            </article>
          </div>

        </div>
        <div class="swiper-pagination d-sm-none"></div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section id="services" class="section position-relative">
    <div class="container">
      <div class="text-center mb-5 section-head mx-auto">
        <h2 class="mb-2">
          Our
          <span
            style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent">
            Services
          </span>
        </h2>
        <p class="lead-muted mx-auto" style="max-width:760px">Each therapy service is designed to help your child grow —
          emotionally, socially, and developmentally. Click <strong>Learn More</strong> to explore.</p>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Assessment">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/Cv Assessment.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Assessment</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Early Intervention Program (EIP)">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/eip.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Early Intervention Program (EIP)</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Speech-Language Therapy">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/Speech.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Speech-Language Therapy</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Psychometric Testing">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/Ab Testing.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Psychometric Testing</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Applied Behavior Analysis (ABA)">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/ABA.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Applied Behavior Analysis (ABA)</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Occupational Therapy (OT)">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/OT.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Occupational Therapy (OT)</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Music and Art Therapy">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="assets/vdo/music_art.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Music &amp; Art Therapy</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Daycare and After-School Care">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="assets/video/daycare.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Daycare &amp; After-School Care</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Weekend Fun Activities">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="assets/video/weekend_fun.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Weekend Fun Activities</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =================== GLASS MODAL =================== -->
  <div id="glassModal" class="nn-glass-modal" aria-hidden="true">
    <div class="nn-glass-content position-relative" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <button class="nn-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
      <h3 id="modalTitle" class="mb-3"></h3>
      <div id="modalDesc" class="nn-modal-body"></div>
    </div>
  </div><!-- /#glassModal -->

  <!-- ======= TOUR LIGHTBOX (for Take Tour album) ======= -->
  <div id="tourLightbox" class="nn-glass-modal" aria-hidden="true">
    <div class="nn-glass-content position-relative" role="dialog" aria-modal="true"
      aria-labelledby="tourLightboxCaption">
      <button class="nn-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
      <figure class="mb-3">
        <img id="tourLightboxImg" src="" alt="" style="width:100%;border-radius:14px;object-fit:contain;">
        <figcaption id="tourLightboxCaption" class="mt-2 small text-white-75"></figcaption>
      </figure>
      <div class="d-flex justify-content-between align-items-center">
        <button id="tourLBPrev" type="button" class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-chevron-left me-1"></i> Previous
        </button>
        <button id="tourLBNext" type="button" class="btn btn-outline-light btn-sm">
          Next <i class="fa-solid fa-chevron-right ms-1"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- VIDEO MODAL (used by Services cards) -->
  <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title text-white fw-bold" id="videoModalTitle">Video</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pt-0">
          <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-black">
            <video id="serviceVideoPlayer" controls playsinline preload="metadata"
              style="width:100%;height:100%;object-fit:cover;background:#000"></video>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= TEAM PLAYLIST MODAL (YouTube-like) ================= -->
  <div class="modal fade" id="teamVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
        <div class="modal-header border-0">
          <div class="d-flex flex-column">
            <h5 class="modal-title text-white fw-bold mb-0" id="teamVideoModalTitle">Therapist Videos</h5>
            <small class="text-white-50" id="teamVideoModalSubtitle">Playlist</small>
          </div>
          <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" onclick="window.closeTeamVideoModal && window.closeTeamVideoModal()"
            aria-label="Close"></button>
        </div>

        <div class="modal-body pt-0">
          <div class="row g-3">
            <!-- LEFT: player -->
            <div class="col-lg-8">
              <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-black shadow">
                <video id="teamVideoPlayer" controls playsinline preload="metadata"
                  style="width:100%;height:100%;object-fit:cover;background:#000"></video>
              </div>
              <div class="mt-2">
                <div class="text-white fw-semibold" id="teamVideoNowTitle">—</div>
                <div class="text-white-50 small" id="teamVideoNowDesc">—</div>
              </div>
            </div>

            <!-- RIGHT: playlist -->
            <div class="col-lg-4">
              <div class="bg-black rounded-3 p-2 h-100">
                <div class="text-white-50 small px-2 py-1" style="position:sticky;top:0;background:#000;z-index:2">
                  Up next
                </div>

                <div id="teamPlaylist" class="list-group list-group-flush">
                  <!-- JS injects items here -->
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer border-0 pt-0">
          <small class="text-white-50">Tip: click any video on the right to play it.</small>
        </div>
      </div>
    </div>
  </div>

  <!-- ================== UPDATES & NOTICES SECTION ================== -->
  <section id="notice" class="section notice-section">
    <div class="container">
      <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
        <div class="section-head">
          <span class="eyebrow text-uppercase small fw-bold" style="letter-spacing:.16em;color:var(--nn-primary);">
            What’s New
          </span>

          <h2 class="mt-2 mb-1 fw-bold">
            Updates &amp;
            <span
              style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent">
              Notices
            </span>
          </h2>

          <p class="mb-0 text-muted">
            Use mouse wheel or swipe to browse current programs, enrolments and important notices.
          </p>
        </div>

        <div class="notice-nav d-flex align-items-center gap-2">
          <button class="btn btn-sm" id="noticePrev" aria-label="Previous notice">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button class="btn btn-sm" id="noticeNext" aria-label="Next notice">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>

      <div class="notice-shell">
        <div class="swiper noticeSwiper">
          <div class="swiper-wrapper">
            <?php
            /*
              Load notices from nn_notices
              Only status = 1 (visible) will show on the homepage.
            */

            $noticeRes = false;
            if ($conn instanceof mysqli) {
              $noticeSql = "
                SELECT id, tag, date_label, title, body,
                       meta_icon, meta_text,
                       button_label, button_url,
                       image_path, status, sort_order, updated_at
                FROM nn_notices
                WHERE status = 1
                ORDER BY sort_order ASC, updated_at DESC
                LIMIT 12
              ";
              $noticeRes = $conn->query($noticeSql);
            }

            if ($noticeRes && $noticeRes->num_rows > 0):
              while ($row = $noticeRes->fetch_assoc()):
                $tag = htmlspecialchars($row['tag'] ?? '', ENT_QUOTES, 'UTF-8');
                $dateLabel = htmlspecialchars($row['date_label'] ?? '', ENT_QUOTES, 'UTF-8');
                $title = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
                $body = nl2br(htmlspecialchars($row['body'] ?? '', ENT_QUOTES, 'UTF-8'));

                // -------- META ICON (PHP 7 compatible) --------
                $metaIconRaw = trim($row['meta_icon'] ?? '');
                if ($metaIconRaw === '') {
                  $metaIconRaw = 'fa-clock';
                }
                // If it starts with fa- but doesn't already contain fa-solid, add it
                if (strpos($metaIconRaw, 'fa-') === 0 && strpos($metaIconRaw, 'fa-solid') === false) {
                  $metaIcon = 'fa-solid ' . $metaIconRaw;
                } else {
                  $metaIcon = $metaIconRaw;
                }
                $metaText = trim($row['meta_text'] ?? '');

                // -------- BUTTON URL / LABEL --------
                $buttonUrlRaw = trim($row['button_url'] ?? '');
                $buttonLabelRaw = trim($row['button_label'] ?? '');
                $buttonHref = '';

                if ($buttonUrlRaw !== '') {

                  // 1) Full URL / explicit tel: / mailto:
                  if (preg_match('~^(https?:|tel:|mailto:)~i', $buttonUrlRaw)) {
                    $buttonHref = $buttonUrlRaw;
                  }

                  // 2) Pure phone number → tel:
                  elseif (preg_match('~^\+?\d[\d\s\-]*$~', $buttonUrlRaw)) {
                    // remove spaces and dashes
                    $digits = preg_replace('/[\s\-]+/', '', $buttonUrlRaw);
                    $buttonHref = 'tel:' . $digits;
                  }

                  // 3) Slug / path (e.g. "eip-list") → https://yourdomain.com/eip-list
                  else {
                    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'] ?? '';
                    $base = $scheme . '://' . $host;
                    $path = '/' . ltrim($buttonUrlRaw, '/');
                    $buttonHref = $base . $path;
                  }
                }

                $buttonLabel = $buttonLabelRaw !== '' ? $buttonLabelRaw : 'Learn more';

                // -------- IMAGE PATH (IMPORTANT) --------
                $imagePathDb = trim($row['image_path'] ?? '');
                $imgSrc = '';

                if ($imagePathDb !== '') {
                  // If not an absolute URL, make it root-relative so it works from any page
                  if (!preg_match('~^https?://~i', $imagePathDb)) {
                    $imgSrc = '/' . ltrim($imagePathDb, '/');
                  } else {
                    $imgSrc = $imagePathDb;
                  }
                }
                ?>
                <div class="swiper-slide">
                  <article class="nn-notice-card">
                    <div>
                      <div class="nn-notice-badge">
                        <span class="tag"><?= $tag ?></span>
                        <span class="date"><?= $dateLabel ?></span>
                      </div>
                      <h3 class="nn-notice-title"><?= $title ?></h3>
                      <p class="nn-notice-text"><?= $body ?></p>
                      <div class="nn-notice-meta">
                        <?php if ($metaText !== ''): ?>
                          <span>
                            <i class="<?= htmlspecialchars($metaIcon, ENT_QUOTES, 'UTF-8') ?> me-1"></i>
                            <?= htmlspecialchars($metaText, ENT_QUOTES, 'UTF-8') ?>
                          </span>
                        <?php endif; ?>

                        <?php if ($buttonHref !== ''): ?>
                          <a href="<?= htmlspecialchars($buttonHref, ENT_QUOTES, 'UTF-8') ?>" class="nn-notice-link">
                            <?= htmlspecialchars($buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                            <i class="fa-solid fa-arrow-right"></i>
                          </a>
                        <?php endif; ?>
                      </div>
                    </div>
                    <figure class="nn-notice-media">
                      <?php if ($imgSrc !== ''): ?>
                        <img src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $title ?>" loading="lazy">
                      <?php endif; ?>
                    </figure>

                  </article>
                </div>
                <?php
              endwhile;
            else:
              ?>
              <!-- Fallback if no notices yet (optional – currently empty) -->
            <?php endif; ?>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TAKE TOUR ================= -->
  <section id="tour" class="section">
    <div class="container">
      <div class="nn-tour-card" data-aos="fade-up">
        <div class="row align-items-center g-4">
          <!-- LEFT: copy -->
          <div class="col-lg-4">
            <p class="nn-tour-kicker mb-1">
              <i class="fa-solid fa-location-arrow me-1"></i> Inside Nurture Nest
            </p>
            <h2 class="nn-tour-title mb-2">Take a Tour of Our Spaces</h2>
            <p class="nn-tour-sub mb-3">
              Glide through our sensory gym, OT room, speech room and play corners — see where children learn,
              play and grow every day.
            </p>
            <ul class="nn-tour-bullets mb-3">
              <li><i class="fa-solid fa-check"></i> Sensory gym &amp; OT set-ups</li>
              <li><i class="fa-solid fa-check"></i> Speech &amp; language rooms</li>
              <li><i class="fa-solid fa-check"></i> EIP classroom &amp; play corners</li>
            </ul>
            <a href="tel:09677604604" class="btn btn-cta">
              <i class="fa-solid fa-phone me-1"></i> Talk to Us
            </a>

          </div>

          <!-- RIGHT: carousel -->
          <div class="col-lg-8">
            <div class="nn-tour-carousel position-relative">
              <div class="nn-tour-nav">
                <button class="btn btn-sm" id="tourPrev" aria-label="Previous photo">
                  <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button class="btn btn-sm" id="tourNext" aria-label="Next photo">
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </div>

              <div class="swiper nnTourBannerSwiper">
                <div class="swiper-wrapper">

                  <div class="swiper-slide" data-caption="Sensory Gym">
                    <img class="nn-album-img" src="images/ph/152A4386.jpg" alt="Sensory gym" loading="lazy">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Sensory Gym</div>
                      <button class="nn-album-btn" type="button"><i class="fa-solid fa-expand"></i></button>
                    </div>
                  </div>

                  <div class="swiper-slide" data-caption="OT Room">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Occupational therapy room"
                      loading="lazy">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">OT Room</div>
                      <button class="nn-album-btn" type="button"><i class="fa-solid fa-expand"></i></button>
                    </div>
                  </div>

                  <div class="swiper-slide" data-caption="EIP Classroom">
                    <img class="nn-album-img" src="images/ph/152A4431.jpg" alt="Early Intervention classroom"
                      loading="lazy">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">EIP Classroom</div>
                      <button class="nn-album-btn" type="button"><i class="fa-solid fa-expand"></i></button>
                    </div>
                  </div>

                </div>

                <!-- pagination dots -->
                <div class="swiper-pagination"></div>
              </div>
            </div>
          </div>
        </div> <!-- /row -->
      </div>
    </div>
  </section>

  <!-- ================= FOOTER (premium) ================= -->
  <footer id="nn-footer">
    <div class="container">
      <div class="nn-footer-main">

        <!-- Brand -->
        <div>
          <div class="nn-footer-logo">
            <img src="images/ATI_NN.png" alt="Nurture Nest logo">
            <span>Nurture Nest</span>
          </div>
          <p class="nn-footer-desc">
            Child Development Centre of Bangladesh Psychiatric Care Ltd.
            Early Intervention, OT, SLT, ABA, and Special Education — all under one roof.
          </p>
          <div class="nn-footer-social">
            <a class="social-link" href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a class="social-link" href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a class="social-link" href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a class="social-link" href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          </div>
        </div>

        <!-- Quick links -->
        <div>
          <div class="nn-footer-heading">Quick Links</div>
          <ul class="nn-footer-nav">
            <li><a href="#about">About Nurture Nest</a></li>
            <li><a href="#services">Programs & Services</a></li>
            <li><a href="#team">Therapists</a></li>
            <li><a href="#tour">Take a Tour</a></li>
            <li><a href="#notice">Notices</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div>
          <div class="nn-footer-heading">Services</div>
          <ul class="nn-footer-nav">
            <li><a href="#services">Assessment</a></li>
            <li><a href="#services">Early Intervention Program</a></li>
            <li><a href="#services">Speech & Language Therapy</a></li>
            <li><a href="#services">Occupational Therapy</a></li>
            <li><a href="#services">ABA Therapy</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <div class="nn-footer-heading">Contact</div>
          <div class="nn-footer-contact">
            <div class="nn-contact-item">
              <i class="fa-solid fa-location-dot"></i>
              <div>Shimanto Shambhar Shopping Complex (6th Floor), Dhanmondi Road# 2, Dhaka-1205</div>
            </div>
            <div class="nn-contact-item">
              <i class="fa-solid fa-phone"></i>
              <div><a href="tel:09604604604">09604604604</a></div>
            </div>
            <div class="nn-contact-item">
              <i class="fa-brands fa-whatsapp"></i>
              <div><a href="https://wa.me/8801326480565" target="_blank" rel="noopener">WhatsApp Chat</a></div>
            </div>
            <div class="nn-contact-item">
              <i class="fa-solid fa-envelope"></i>
              <div><a href="mailto:nurturenest@bpclbd.com">nurturenest@bpclbd.com</a></div>
            </div>
          </div>
        </div>

      </div>

      <div class="nn-footer-bottom">
        <div class="nn-footer-legal">
          <div>
            © <span id="footerYear"></span> Nurture Nest · Bangladesh Psychiatric Care Ltd.
            All rights reserved.
          </div>
          <div class="nn-footer-legal-links">
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Support</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to top -->
  <div id="toTop" aria-hidden="true">
    <button class="btn" type="button" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    // ===================== INIT AOS =====================
    AOS.init({ duration: 700, offset: 70, once: true });

    // Year
    document.getElementById('footerYear').textContent = (new Date()).getFullYear();

    // Navbar scroll state
    const navbar = document.querySelector(".navbar-dark");
    window.addEventListener("scroll", () => {
      navbar?.classList.toggle("scrolled", window.scrollY > 12);
    });

    // Back to top
    const toTop = document.getElementById('toTop');
    toTop?.querySelector('button')?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    window.addEventListener('scroll', () => {
      toTop?.classList.toggle('show', window.scrollY > 450);
    });

    // Hero scroll hint
    document.querySelector(".hero-scroll-hint")?.addEventListener("click", () => {
      document.querySelector("#notice")?.scrollIntoView({ behavior: "smooth" });
    });

    // ===================== HERO ROTATOR =====================
    (function () {
      const words = ["Early Intervention", "Compassionate Care", "Evidence-based Therapy", "Play-based Learning"];
      const el = document.getElementById("heroRotator");
      if (!el) return;
      let i = 0;
      setInterval(() => { i = (i + 1) % words.length; el.textContent = words[i]; }, 2600);
    })();

    // ===================== HERO VIDEO SWIPER =====================
    const heroSwiper = new Swiper(".heroVideoSwiper", {
      loop: true,
      speed: 700,
      autoplay: { delay: 1600000, disableOnInteraction: false },
      pagination: { el: ".heroVideoSwiper .swiper-pagination", clickable: true }
    });
    document.getElementById("heroPrev")?.addEventListener("click", () => heroSwiper.slidePrev());
    document.getElementById("heroNext")?.addEventListener("click", () => heroSwiper.slideNext());

    const heroInfoTitle = document.getElementById("heroInfoTitle");
    const heroInfoDesc = document.getElementById("heroInfoDesc");
    const heroCaption = document.getElementById("heroVideoCaption");

    function updateHeroInfo() {
      const slide = heroSwiper.slides[heroSwiper.activeIndex];
      const t = slide?.dataset?.title || "Nurture Nest";
      const d = slide?.dataset?.desc || "Early support changes everything.";
      if (heroInfoTitle) heroInfoTitle.textContent = t;
      if (heroInfoDesc) heroInfoDesc.textContent = d;
      if (heroCaption) heroCaption.textContent = d;
    }
    heroSwiper.on("slideChangeTransitionEnd", updateHeroInfo);
    updateHeroInfo();

    // Pause/play videos as they leave/enter
    function syncHeroVideos() {
      document.querySelectorAll(".heroVideoSwiper video").forEach(v => v.pause());
      const active = heroSwiper.slides[heroSwiper.activeIndex]?.querySelector("video");
      if (active) active.play().catch(() => { });
    }
    heroSwiper.on("slideChangeTransitionStart", syncHeroVideos);
    syncHeroVideos();

    // ===================== NOTICE SWIPER =====================
    const noticeSwiper = new Swiper(".noticeSwiper", {
      slidesPerView: 1.1,
      spaceBetween: 14,
      speed: 650,
      autoplay: { delay: 5200, disableOnInteraction: false },
      pagination: { el: ".noticeSwiper .swiper-pagination", clickable: true },
      breakpoints: {
        576: { slidesPerView: 1.2, spaceBetween: 14 },
        768: { slidesPerView: 2, spaceBetween: 16 },
        1200: { slidesPerView: 2.6, spaceBetween: 18 }
      }
    });
    document.getElementById("noticePrev")?.addEventListener("click", () => noticeSwiper.slidePrev());
    document.getElementById("noticeNext")?.addEventListener("click", () => noticeSwiper.slideNext());

    // ===================== TEAM SWIPER (minimal) =====================
    const teamMinSwiper = new Swiper(".nnTeamSwiper--minimal", {
      slidesPerView: 2.1,
      spaceBetween: 12,
      speed: 650,
      breakpoints: {
        576: { slidesPerView: 2.5, spaceBetween: 14 },
        768: { slidesPerView: 3.2, spaceBetween: 16 },
        992: { slidesPerView: 4.2, spaceBetween: 18 },
        1200: { slidesPerView: 5, spaceBetween: 18 }
      },
      pagination: { el: ".nnTeamSwiper--minimal .swiper-pagination", clickable: true }
    });
    document.getElementById("teamPrevMin")?.addEventListener("click", () => teamMinSwiper.slidePrev());
    document.getElementById("teamNextMin")?.addEventListener("click", () => teamMinSwiper.slideNext());

    // ===================== SERVICES MODAL DATA =====================
    const serviceInfo = {
      "Assessment": `
        <p>Our initial child development assessment helps identify strengths and challenges in communication,
        social skills, sensory processing and learning readiness.</p>
        <ul>
          <li>Parent interview & history</li>
          <li>Standardised tools, observation and play assessment</li>
          <li>Clear therapy roadmap & home plan</li>
        </ul>
      `,
      "Early Intervention Program (EIP)": `
        <p>A 5-day structured program for ages 2.5–6 focusing on early learning, behaviours, and independence.</p>
        <ul>
          <li>Speech, OT and ABA blended daily</li>
          <li>Pre-school readiness and routines</li>
          <li>Monthly psychiatrist & nutrition consults</li>
        </ul>
      `,
      "Speech-Language Therapy": `
        <p>Focused support for receptive/expressive language, articulation, fluency and social communication.</p>
        <ul>
          <li>Vocabulary & sentence building</li>
          <li>Play-based communication practice</li>
          <li>Parent coaching every cycle</li>
        </ul>
      `,
      "Psychometric Testing": `
        <p>Standardised psychological testing to understand learning profile and cognitive strengths.</p>
        <ul>
          <li>IQ / Developmental tests</li>
          <li>Behaviour and attention scales</li>
          <li>Report with school recommendations</li>
        </ul>
      `,
      "Applied Behavior Analysis (ABA)": `
        <p>Evidence-based behaviour therapy for skills training and reducing challenging behaviours.</p>
        <ul>
          <li>Functional behaviour assessment</li>
          <li>1:1 & small group ABA sessions</li>
          <li>Home-program & family training</li>
        </ul>
      `,
      "Occupational Therapy (OT)": `
        <p>Support for sensory integration, fine-motor skills, self-care, play and classroom participation.</p>
        <ul>
          <li>Sensory regulation plans</li>
          <li>Handwriting & motor planning</li>
          <li>Daily living skills</li>
        </ul>
      `,
      "Music and Art Therapy": `
        <p>Creative, structured sessions to build emotional regulation, attention and social engagement.</p>
      `,
      "Daycare and After-School Care": `
        <p>Safe, supervised developmental care with routines, learning time and peer interaction.</p>
      `,
      "Weekend Fun Activities": `
        <p>Weekend club for games, movie time, music and group activities to build confidence and social skills.</p>
      `
    };

    // Open glass modal from services
    const glassModal = document.getElementById("glassModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalDesc = document.getElementById("modalDesc");
    const glassClose = glassModal?.querySelector(".nn-close");

    function openGlass(title, html) {
      if (!glassModal) return;
      modalTitle.textContent = title;
      modalDesc.innerHTML = html;
      glassModal.classList.add("show");
      glassModal.setAttribute("aria-hidden", "false");
    }
    function closeGlass() {
      if (!glassModal) return;
      glassModal.classList.remove("show");
      glassModal.setAttribute("aria-hidden", "true");
    }
    glassClose?.addEventListener("click", closeGlass);
    glassModal?.addEventListener("click", (e) => { if (e.target === glassModal) closeGlass(); });

    document.querySelectorAll("#services .nn-video-card").forEach(card => {
      card.querySelector(".nn-btn-learn")?.addEventListener("click", () => {
        const title = card.dataset.title;
        openGlass(title, serviceInfo[title] || "<p>Details coming soon.</p>");
      });
    });

    // Services "Watch" modal
    const videoModalEl = document.getElementById("videoModal");
    const videoModal = videoModalEl ? new bootstrap.Modal(videoModalEl) : null;
    const servicePlayer = document.getElementById("serviceVideoPlayer");
    const videoModalTitle = document.getElementById("videoModalTitle");

    document.querySelectorAll("#services .nn-video-card .nn-btn-play").forEach(btn => {
      btn.addEventListener("click", () => {
        const card = btn.closest(".nn-video-card");
        const src = card?.querySelector("video source")?.getAttribute("src");
        if (videoModalTitle) videoModalTitle.textContent = card?.dataset?.title || "Service Video";
        if (servicePlayer) {
          servicePlayer.innerHTML = src ? `<source src="${src}" type="video/mp4">` : "";
          servicePlayer.load();
          servicePlayer.play().catch(() => { });
        }
        videoModal?.show();
      });
    });
    videoModalEl?.addEventListener("hidden.bs.modal", () => {
      if (!servicePlayer) return;
      servicePlayer.pause();
      servicePlayer.innerHTML = "";
    });

    // ===================== TEAM BIO DATA =====================
    const teamBios = {
      irin: `
        <p>Clinical Lead at Nurture Nest. Works across assessment, planning and child–family coaching.
        Special focus on early intervention and multidisciplinary care.</p>
      `,
      sonia: `
        <p>Special Education In-Charge. Designs IEPs, classroom routines, and parent training modules.</p>
      `,
      tajrian: `
        <p>Special Educator. Focused on preschool readiness, attention building and small group skills.</p>
      `,
      farhana_c: `
        <p>Special Educator. Works on play-based learning, behaviour support and adaptive routines.</p>
      `,
      tahmina: `
        <p>Pediatric Occupational Therapist. Sensory integration, gross-motor, fine-motor and ADL training.</p>
      `,
      mouly: `
        <p>Occupational & Speech Therapist. Integrated OT+SLT plans for communication and sensory regulation.</p>
      `,
      peu: `
        <p>Behaviour Therapist. ABA-based skill building and behaviour reduction with home-program coaching.</p>
      `,
      rahima: `
        <p>Behaviour Therapist. Focuses on functional communication, routines and social participation.</p>
      `,
      mamun: `
        <p>Audiologist & Speech-Language Therapist. Hearing, speech, language and feeding support.</p>
      `
    };

    document.querySelectorAll("#team .btn-chip.bio").forEach(btn => {
      btn.addEventListener("click", () => {
        const key = btn.dataset.bio;
        const card = btn.closest(".nn-team-min");
        const name = card?.querySelector(".nn-name")?.textContent || "Therapist";
        openGlass(name, teamBios[key] || "<p>Profile coming soon.</p>");
      });
    });

    // ===================== TEAM YT-STYLE PLAYLIST MODAL =====================
    const teamModalEl = document.getElementById("teamVideoModal");
    const teamModal = teamModalEl ? new bootstrap.Modal(teamModalEl) : null;
    const teamModalTitle = document.getElementById("teamVideoModalTitle");
    const teamModalSub = document.getElementById("teamVideoModalSubtitle");
    const teamModalCloseBtn = teamModalEl ? teamModalEl.querySelector(".btn-close") : null;
    const teamPlayer = document.getElementById("teamVideoPlayer");
    const playlistEl = document.getElementById("teamPlaylist");
    const nowTitleEl = document.getElementById("teamVideoNowTitle");
    const nowDescEl = document.getElementById("teamVideoNowDesc");

    function resetTeamModalContent() {
      if (!teamPlayer || !playlistEl || !nowTitleEl || !nowDescEl) return;
      teamPlayer.pause();
      teamPlayer.innerHTML = "";
      playlistEl.innerHTML = "";
      nowTitleEl.textContent = "—";
      nowDescEl.textContent = "—";
    }

    function forceCloseTeamModal() {
      if (!teamModalEl) return;
      teamModal?.hide?.();
      teamModalEl.classList.remove("show");
      teamModalEl.style.display = "none";
      teamModalEl.setAttribute("aria-hidden", "true");
      document.body.classList.remove("modal-open");
      document.body.style.removeProperty("overflow");
      document.body.style.removeProperty("padding-right");
      document.querySelectorAll(".modal-backdrop").forEach((el) => el.remove());
      resetTeamModalContent();
    }

    window.closeTeamVideoModal = forceCloseTeamModal;

    function normalizeTherapistPlaylist(card) {
      let vids = [];
      try {
        if (card.dataset.videos) vids = JSON.parse(card.dataset.videos);
      } catch (e) { vids = []; }

      if (!vids.length && card.dataset.video) {
        vids = [{ src: card.dataset.video, title: "Intro Video", desc: "" }];
      }
      return vids;
    }

    function renderPlaylist(videos, activeIndex = 0) {
      if (!playlistEl) return;
      playlistEl.innerHTML = "";
      videos.forEach((v, i) => {
        const item = document.createElement("button");
        item.type = "button";
        item.className = "list-group-item list-group-item-action d-flex gap-2 align-items-start bg-black text-white border-0 rounded-2 mb-1";
        item.style.cursor = "pointer";

        const thumbUrl = v.thumb || "assets/img/notice/eip-intake.jpg";
        item.innerHTML = `
          <img src="${thumbUrl}" alt="" style="width:120px;height:68px;object-fit:cover;border-radius:8px;flex:0 0 auto">
          <div class="flex-grow-1 text-start">
            <div class="fw-semibold small">${v.title || "Video"}</div>
            <div class="text-white-50 small">${v.desc || ""}</div>
          </div>
          <div class="ms-auto small text-white-50">${i + 1}</div>
        `;

        if (i === activeIndex) {
          item.classList.add("active");
          item.style.background = "linear-gradient(90deg, rgba(124,131,255,.28), rgba(255,92,141,.18))";
        }

        item.addEventListener("click", () => playTeamVideo(videos, i));
        playlistEl.appendChild(item);
      });
    }

    function playTeamVideo(videos, index) {
      const v = videos[index];
      if (!v?.src || !teamPlayer) return;

      teamPlayer.innerHTML = `<source src="${v.src}" type="video/mp4">`;
      teamPlayer.load();
      teamPlayer.play().catch(() => { });

      if (nowTitleEl) nowTitleEl.textContent = v.title || "Video";
      if (nowDescEl) nowDescEl.textContent = v.desc || "";

      renderPlaylist(videos, index);
    }

    document.querySelectorAll("#team .btn-chip.watch").forEach(btn => {
      btn.addEventListener("click", () => {
        const card = btn.closest(".nn-team-min");
        const name = card?.querySelector(".nn-name")?.textContent || "Therapist";
        const role = card?.querySelector(".nn-role")?.textContent || "Playlist";

        const videos = card ? normalizeTherapistPlaylist(card) : [];
        if (!videos.length) {
          openGlass(name, "<p>No videos uploaded yet.</p>");
          return;
        }

        if (teamModalTitle) teamModalTitle.textContent = name;
        if (teamModalSub) teamModalSub.textContent = role;

        renderPlaylist(videos, 0);
        playTeamVideo(videos, 0);
        teamModal?.show();
      });
    });

    teamModalCloseBtn?.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      forceCloseTeamModal();
    });

    teamModalEl?.addEventListener("hidden.bs.modal", () => {
      if (teamPlayer) {
        teamPlayer.pause();
        teamPlayer.innerHTML = "";
      }
      if (playlistEl) playlistEl.innerHTML = "";
      if (nowTitleEl) nowTitleEl.textContent = "—";
      if (nowDescEl) nowDescEl.textContent = "—";
    });

    /* ===== Tour banner album (right side) ===== */
    const tourSwiper = new Swiper('.nnTourBannerSwiper', {
      slidesPerView: 1,
      loop: true,
      spaceBetween: 8,
      autoplay: { delay: 2600, disableOnInteraction: false },
      effect: 'coverflow',
      coverflowEffect: {
        rotate: 20,
        stretch: 0,
        depth: 120,
        modifier: 1,
        slideShadows: false
      },
      pagination: { el: '.nnTourBannerSwiper .swiper-pagination', clickable: true },
      observer: true,
      observeParents: true,
      on: {
        init(sw) { setTimeout(() => sw.update(), 50); },
        resize(sw) { sw.update(); }
      }
    });

    document.getElementById('tourPrev')?.addEventListener('click', () => tourSwiper.slidePrev());
    document.getElementById('tourNext')?.addEventListener('click', () => tourSwiper.slideNext());

    const tourLB = document.getElementById("tourLightbox");
    const tourLBImg = document.getElementById("tourLightboxImg");
    const tourLBCap = document.getElementById("tourLightboxCaption");
    const tourLBClose = tourLB?.querySelector(".nn-close");
    let tourLBIndex = 0;

    const tourSlides = Array.from(document.querySelectorAll(".nnTourBannerSwiper .swiper-slide"));
    function openTourLB(idx) {
      if (!tourLB || !tourLBImg || !tourLBCap) return;
      tourLBIndex = idx;
      const slide = tourSlides[tourLBIndex];
      tourLBImg.src = slide?.querySelector("img")?.src || "";
      tourLBCap.textContent = slide?.dataset?.caption || "Tour";
      tourLB.classList.add("show");
      tourLB.setAttribute("aria-hidden", "false");
    }
    function closeTourLB() {
      if (!tourLB) return;
      tourLB.classList.remove("show");
      tourLB.setAttribute("aria-hidden", "true");
    }
    function tourLBNext() {
      if (!tourSlides.length) return;
      tourLBIndex = (tourLBIndex + 1) % tourSlides.length;
      openTourLB(tourLBIndex);
    }
    function tourLBPrev() {
      if (!tourSlides.length) return;
      tourLBIndex = (tourLBIndex - 1 + tourSlides.length) % tourSlides.length;
      openTourLB(tourLBIndex);
    }

    document.querySelectorAll(".nnTourBannerSwiper .swiper-slide").forEach((slide, idx) => {
      slide.querySelector(".nn-album-btn")?.addEventListener("click", () => openTourLB(idx));
      slide.addEventListener("click", (e) => {
        if (e.target.closest(".nn-album-btn")) return;
        openTourLB(idx);
      });
    });
    tourLBClose?.addEventListener("click", closeTourLB);
    tourLB?.addEventListener("click", (e) => { if (e.target === tourLB) closeTourLB(); });
    document.getElementById("tourLBNext")?.addEventListener("click", tourLBNext);
    document.getElementById("tourLBPrev")?.addEventListener("click", tourLBPrev);

    window.addEventListener("keydown", (e) => {
      if (!tourLB?.classList.contains("show")) return;
      if (e.key === "Escape") closeTourLB();
      if (e.key === "ArrowRight") tourLBNext();
      if (e.key === "ArrowLeft") tourLBPrev();
    });

    // ===================== PAUSE NON-VISIBLE VIDEOS =====================
    const io = new IntersectionObserver((entries) => {
      entries.forEach(ent => {
        const vid = ent.target;
        if (!vid) return;
        if (ent.isIntersecting) vid.play().catch(() => { });
        else vid.pause();
      });
    }, { threshold: .25 });

    document.querySelectorAll("video[autoplay][loop]").forEach(v => io.observe(v));

  </script>
</body>
</html>
