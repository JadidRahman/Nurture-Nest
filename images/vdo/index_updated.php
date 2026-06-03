<?php
require_once __DIR__ . '/config.php';

// Preserve the existing database connection logic so dynamic sections can continue
// to function if you reintroduce them later.
$conn = null;
if (isset($mysqli) && $mysqli instanceof mysqli) {
    $conn = $mysqli;
} elseif (isset($con) && $con instanceof mysqli) {
    $conn = $con;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- ===================== CORE META ===================== -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  <!-- ===================== PRIMARY SEO ===================== -->
  <title>Nurture Nest – Together we care | Child Development &amp; Early Intervention in Dhaka</title>
  <meta name="description" content="Nurture Nest is the child development centre of Bangladesh Psychiatric Care Ltd. We provide Early Intervention Program (EIP), ABA, Occupational Therapy (OT), Speech‑Language Therapy (SLT), psychometric evaluation and special education in Dhanmondi, Dhaka." />
  <meta name="keywords" content="Nurture Nest, child development, early intervention, EIP, ABA, occupational therapy, OT, speech therapy, SLT, psychometric assessment, special education, autism support, Dhaka" />
  <meta name="author" content="Nurture Nest" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />

  <!-- Canonical and hreflang links -->
  <link rel="canonical" href="https://nurturenestbd.com/" />
  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="en" />
  <link rel="alternate" href="https://nurturenestbd.com/bn/" hreflang="bn" />
  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="x-default" />

  <!-- ===================== BRAND / ICONS ===================== -->
  <link rel="icon" type="image/png" sizes="32x32" href="/images/50NN.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/images/50NN.png" />
  <meta name="theme-color" content="#0A303A" />
  <link rel="manifest" href="/site.webmanifest" />

  <!-- ===================== OPEN GRAPH & TWITTER ===================== -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Nurture Nest" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:title" content="Nurture Nest – Together we care | Child Development &amp; Early Intervention in Dhaka" />
  <meta property="og:description" content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children under one roof in Dhanmondi, Dhaka." />
  <meta property="og:url" content="https://nurturenestbd.com/" />
  <meta property="og:image" content="https://nurturenestbd.com/images/50NN.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Nurture Nest Child Development Centre" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Nurture Nest – Together we care | Child Development &amp; Early Intervention in Dhaka" />
  <meta name="twitter:description" content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children in Dhanmondi, Dhaka." />
  <meta name="twitter:image" content="https://nurturenestbd.com/images/50NN.png" />

  <!-- ===================== STRUCTURED DATA (unchanged) ===================== -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://nurturenestbd.com/#org",
        "name": "Nurture Nest",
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
        "name": "Nurture Nest",
        "publisher": { "@id": "https://nurturenestbd.com/#org" }
      },
      {
        "@type": "WebPage",
        "@id": "https://nurturenestbd.com/#homepage",
        "url": "https://nurturenestbd.com/",
        "name": "Nurture Nest – Together we care | Child Development &amp; Early Intervention in Dhaka",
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
        "name": "Nurture Nest",
        "url": "https://nurturenestbd.com/",
        "image": "https://nurturenestbd.com/images/50NN.png",
        "telephone": "+8809604604604",
        "email": "bdpsycare@gmail.com",
        "description": "Child development centre of Bangladesh Psychiatric Care Ltd. Early Intervention (EIP), ABA, OT, SLT, assessments and special education.",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Shimanto Shambhar Shopping Complex (6th Floor), Dhanmondi Road # 2",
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
          "name": "Nurture Nest Services",
          "itemListElement": [
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Assessment and Psychometric Evaluation" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Early Intervention Program (EIP)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Speech‑Language Therapy (SLT)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Applied Behavior Analysis (ABA)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Occupational Therapy (OT)" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Music and Art Therapy" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Daycare and After‑School Care" } },
            { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Weekend Fun Activities" } }
          ]
        }
      }
    ]
  }
  </script>

  <!-- ===================== FONTS & LIBRARIES ===================== -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;600;800&family=Nunito:wght@600;700;900&family=Sensei&display=swap" rel="stylesheet" />

  <!-- We omit Bootstrap and other frameworks to simplify and focus on a custom design -->

  <!-- ===================== STYLES ===================== -->
  <style>
    :root {
      /* Primary palette inspired by IncredibleCareBD */
      --primary: #E74C25;        /* warm orange‑red for buttons and highlights */
      --secondary: #167287;      /* teal accent for secondary elements */
      --dark: #0A303A;           /* dark navy for text and headings */
      --light-bg: #F4F1EA;       /* soft beige background */
      --muted-bg: #EDEDED;       /* light grey for cards and inputs */
      --white: #FFFFFF;
      --text: var(--dark);
      --heading-font: 'Sensei', sans-serif;
      --body-font: 'Catamaran', sans-serif;
      --subheading-font: 'Nunito', sans-serif;
      --btn-radius: 12px;
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: var(--body-font);
      background-color: var(--light-bg);
      color: var(--text);
      overflow-x: hidden;
    }
    h1, h2, h3, h4, h5, h6 {
      font-family: var(--heading-font);
      color: var(--dark);
      margin: 0;
    }
    p { line-height: 1.6; }

    /* Navigation bar styling */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: var(--white);
      padding: 1rem 2rem;
      box-shadow: 0 3px 6px rgba(0,0,0,.08);
      z-index: 1000;
    }
    .navbar ul {
      list-style: none;
      display: flex;
      gap: 1.25rem;
      margin: 0;
      padding: 0;
    }
    .navbar a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 600;
      font-family: var(--subheading-font);
    }
    .navbar .cta {
      background-color: var(--primary);
      color: var(--white);
      padding: 0.5rem 1rem;
      border-radius: var(--btn-radius);
      font-family: var(--subheading-font);
    }

    /* Hero section with a wavy bottom edge */
    .hero {
      padding-top: 140px; /* space for fixed nav */
      padding-bottom: 4rem;
      background: linear-gradient(180deg, var(--white) 0%, var(--light-bg) 50%);
      position: relative;
    }
    .hero .wave {
      position: absolute;
      left: 0;
      right: 0;
      bottom: -1px;
      height: 80px;
      background: url('data:image/svg+xml;utf8,<svg width="1440" height="80" xmlns="http://www.w3.org/2000/svg"><path d="M0 20 Q360 60 720 20 T1440 20 V80 H0z" fill="%23F4F1EA"/></svg>') no-repeat bottom;
      background-size: cover;
    }
    .hero-inner {
      max-width: 1140px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 2rem;
      padding: 0 1rem;
    }
    .hero-text {
      flex: 1 1 400px;
    }
    .hero-text h1 {
      font-size: clamp(2.5rem, 6vw, 4rem);
      line-height: 1.1;
      margin-bottom: 1rem;
    }
    .hero-text p {
      font-family: var(--body-font);
      font-size: 1.1rem;
      max-width: 550px;
      margin-bottom: 1.5rem;
    }
    .hero-text .buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }

    /* Generic button styles */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: none;
      padding: 0.6rem 1.4rem;
      font-weight: 600;
      font-family: var(--subheading-font);
      border-radius: var(--btn-radius);
      cursor: pointer;
      transition: background-color .2s, color .2s;
      text-decoration: none;
    }
    .btn-primary {
      background-color: var(--primary);
      color: var(--white);
    }
    .btn-primary:hover {
      background-color: var(--dark);
    }
    .btn-outline {
      background-color: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
    }
    .btn-outline:hover {
      background-color: var(--primary);
      color: var(--white);
    }

    /* Section formatting */
    section {
      padding: 4rem 0;
    }
    .section-title {
      text-align: center;
      font-family: var(--heading-font);
      font-size: 2.5rem;
      margin-bottom: 2rem;
    }

    /* Services grid akin to Incredible's dark cards */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    .service-card {
      background-color: var(--dark);
      color: var(--white);
      border-radius: var(--btn-radius);
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,.1);
      display: flex;
      flex-direction: column;
    }
    .service-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .service-card-content {
      padding: 1.2rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    .service-card h3 {
      font-family: var(--subheading-font);
      font-size: 1.4rem;
      margin-bottom: .5rem;
      color: var(--white);
    }
    .service-card p {
      font-family: var(--body-font);
      font-size: .95rem;
      margin-bottom: auto;
      color: #f5f5f5;
    }
    .service-card .card-btn {
      margin-top: 1rem;
      align-self: flex-start;
      background-color: var(--secondary);
      color: var(--white);
      border: none;
      padding: .45rem 1rem;
      border-radius: var(--btn-radius);
      font-family: var(--subheading-font);
    }

    /* Team grid using simple cards */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px,1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    .team-card {
      background-color: var(--white);
      border-radius: var(--btn-radius);
      box-shadow: 0 6px 15px rgba(0,0,0,.08);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .team-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .team-card-content {
      padding: 1rem;
    }
    .team-card h4 {
      font-family: var(--subheading-font);
      font-size: 1.2rem;
      margin: .5rem 0;
    }
    .team-card span {
      font-size: .9rem;
      color: var(--dark);
    }

    /* Contact form styling */
    form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1rem;
    }
    input, textarea {
      padding: .75rem;
      border: 1px solid var(--muted-bg);
      border-radius: var(--btn-radius);
      font-family: var(--body-font);
    }
    textarea { resize: vertical; }

    /* Footer styling with wavy top */
    footer {
      background-color: var(--dark);
      color: var(--white);
      padding: 2rem 0;
      position: relative;
      overflow: hidden;
    }
    footer .wave-top {
      position: absolute;
      left: 0;
      right: 0;
      top: -40px;
      height: 80px;
      background: url('data:image/svg+xml;utf8,<svg width="1440" height="80" xmlns="http://www.w3.org/2000/svg"><path d="M0 60 Q360 20 720 60 T1440 60 V80 H0z" fill="%230A303A"/></svg>') no-repeat top;
      background-size: cover;
    }
    footer .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      padding: 0 1rem;
      justify-content: space-between;
    }
    footer .footer-section {
      flex: 1 1 200px;
    }
    footer h5 {
      font-family: var(--subheading-font);
      margin-bottom: .8rem;
      font-size: 1.2rem;
    }
    footer ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    footer ul li {
      margin-bottom: .5rem;
      font-size: .9rem;
    }
    footer a {
      color: var(--white);
      text-decoration: none;
      font-size: .9rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero-inner {
        flex-direction: column;
        text-align: center;
      }
      .navbar ul {
        display: none;
      }
      .navbar .cta {
        display: none;
      }
    }
  </style>
</head>
<body>
  <!-- Navigation bar with logo and links -->
  <nav class="navbar">
    <div class="logo">
      <img src="images/50NN.png" alt="Nurture Nest" style="height:50px;" />
    </div>
    <ul>
      <li><a href="#hero">Home</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#team">Team</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <a href="login.php" class="cta">Book a Visit</a>
  </nav>

  <!-- Hero Section -->
  <section id="hero" class="hero">
    <div class="hero-inner">
      <div class="hero-text">
        <h1>Together we care</h1>
        <p>Nurture Nest is a child development centre offering early intervention programmes, therapy services and special education for children in Dhaka.</p>
        <div class="buttons">
          <a href="#services" class="btn btn-primary">Explore Programmes</a>
          <a href="#contact" class="btn btn-outline">Get in Touch</a>
        </div>
      </div>
      <div class="hero-image">
        <!-- Provide your own hero image of children or a friendly illustration -->
        <img src="images/hero-children.png" alt="Children playing" style="max-width:100%; height:auto;" />
      </div>
    </div>
    <div class="wave"></div>
  </section>

  <!-- Services Section -->
  <section id="services">
    <h2 class="section-title">Our Services</h2>
    <div class="services-grid">
      <div class="service-card">
        <img src="images/ph/plan.jpg" alt="Assessment" />
        <div class="service-card-content">
          <h3>Assessment</h3>
          <p>Comprehensive assessments and psychometric evaluations to understand your child's developmental needs.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
      <div class="service-card">
        <img src="images/ph/EIp3.jpg" alt="Early Intervention" />
        <div class="service-card-content">
          <h3>Early Intervention</h3>
          <p>An integrated programme combining speech, occupational and behaviour therapy for early learners.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
      <div class="service-card">
        <img src="images/ph/aca.jpg" alt="Speech &amp; Language Therapy" />
        <div class="service-card-content">
          <h3>Speech &amp; Language Therapy</h3>
          <p>Personalised sessions to help children develop communication skills and expressive language.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
      <div class="service-card">
        <img src="images/ph/psy.jpg" alt="Psychometric Testing" />
        <div class="service-card-content">
          <h3>Psychometric Testing</h3>
          <p>Professional evaluations to measure cognitive and behavioural development for tailored plans.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
      <div class="service-card">
        <img src="images/ph/aba1.jpeg" alt="ABA Therapy" />
        <div class="service-card-content">
          <h3>ABA Therapy</h3>
          <p>Evidence‑based techniques to teach new skills and reduce challenging behaviours.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
      <div class="service-card">
        <img src="images/ph/ot.jpeg" alt="Occupational Therapy" />
        <div class="service-card-content">
          <h3>Occupational Therapy</h3>
          <p>Enhancing fine motor, sensory processing and daily living skills through fun activities.</p>
          <a href="#" class="card-btn">Learn More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section id="team">
    <h2 class="section-title">Meet Our Team</h2>
    <div class="team-grid">
      <div class="team-card">
        <img src="images/AK01.jpg" alt="Dr. Irin Binte Azad" />
        <div class="team-card-content">
          <h4>Dr. Irin Binte Azad</h4>
          <span>Clinical Lead</span>
        </div>
      </div>
      <div class="team-card">
        <img src="images/AK03.jpg" alt="Ms. Sonia Rahman" />
        <div class="team-card-content">
          <h4>Ms. Sonia Rahman</h4>
          <span>Special Education In‑Charge</span>
        </div>
      </div>
      <div class="team-card">
        <img src="images/AK07.jpg" alt="Tajrian Hasan" />
        <div class="team-card-content">
          <h4>Tajrian Hasan</h4>
          <span>Special Educator</span>
        </div>
      </div>
      <div class="team-card">
        <img src="images/AK06.jpg" alt="Farhana Chowdhury" />
        <div class="team-card-content">
          <h4>Farhana Chowdhury</h4>
          <span>Special Educator</span>
        </div>
      </div>
      <div class="team-card">
        <img src="images/AK09.jpg" alt="Ms. Tahmina Akter" />
        <div class="team-card-content">
          <h4>Ms. Tahmina Akter</h4>
          <span>Pediatric Occupational Therapist</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact">
    <h2 class="section-title">Get in Touch</h2>
    <div style="max-width:800px;margin:0 auto;">
      <form action="#" method="post">
        <input type="text" name="firstname" placeholder="First Name" required />
        <input type="text" name="lastname" placeholder="Last Name" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="tel" name="phone" placeholder="Phone" />
        <textarea name="message" placeholder="Your Message" rows="4"></textarea>
        <button type="submit" class="btn btn-primary" style="grid-column:1/-1;">Submit</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="wave-top"></div>
    <div class="footer-inner">
      <div class="footer-section">
        <h5>Nurture Nest</h5>
        <p>Child development centre of Bangladesh Psychiatric Care Ltd. Early intervention, OT, SLT, ABA and special education — all under one roof.</p>
      </div>
      <div class="footer-section">
        <h5>Quick Links</h5>
        <ul>
          <li><a href="#services">Services</a></li>
          <li><a href="#team">Team</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h5>Contact</h5>
        <ul>
          <li>Shimanto Shambhar Shopping Complex (6th Floor), Dhanmondi Road #2, Dhaka 1205</li>
          <li>Phone: <a href="tel:+8809604604604">+880 9604 604 604</a></li>
          <li>Email: <a href="mailto:bdpsycare@gmail.com">bdpsycare@gmail.com</a></li>
        </ul>
      </div>
    </div>
  </footer>
</body>
</html>
