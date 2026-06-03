<?php
require_once __DIR__ . '/config.php';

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
    content="Nurture Nest, child development, early intervention, EIP, ABA, occupational therapy, OT, speech therapy, SLT, psychometric assessment, special education, autism support, Dhaka" />

  <meta name="author" content="Nurture Nest" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />

  <!-- Canonical -->
  <link rel="canonical" href="https://nurturenestbd.com/" />

  <!-- Hreflang (enable Bangla or other language versions) -->

  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="en" />
  <link rel="alternate" href="https://nurturenestbd.com/bn/" hreflang="bn" />
  <link rel="alternate" href="https://nurturenestbd.com/" hreflang="x-default" />


  <!-- ===================== BRAND / ICONS ===================== -->
  <!-- Adjust paths to your actual files -->
  <link rel="icon" type="image/png" sizes="32x32" href="/images/50NN.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/images/50NN.png" />
  <meta name="theme-color" content="#0d6efd" />

  <!-- Optional PWA -->
  <link rel="manifest" href="/site.webmanifest" />

  <!-- ===================== OPEN GRAPH ===================== -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Nurture Nest" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:title" content="Nurture Nest | Child Development & Early Intervention in Dhaka" />
  <meta property="og:description"
    content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children under one roof in Dhanmondi, Dhaka." />
  <meta property="og:url" content="https://nurturenestbd.com/" />

  <!-- Create this image on your server (1200x630 ideal) -->
  <meta property="og:image" content="https://nurturenestbd.com/images/50NN.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Nurture Nest Child Development Centre" />

  <!-- ===================== TWITTER/X ===================== -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Nurture Nest | Child Development & Early Intervention in Dhaka" />
  <meta name="twitter:description"
    content="Early Intervention (EIP), ABA, OT, SLT, assessments and special education for children in Dhanmondi, Dhaka." />
  <meta name="twitter:image" content="https://nurturenestbd.com/images/og-nurture-nest.jpg" />

  <!-- ===================== SEARCH ENGINE VERIFICATION ===================== -->
  <!-- Add your tokens when ready -->
  <meta name="google-site-verification" content="Viyruh34dMvl2l-iwU0sFW1BmlFt9irLKT4b5JEZ8qg" />


  <!-- ===================== ADVANCED STRUCTURED DATA ===================== -->
  <!-- This @graph keeps schema clean and rich for a homepage -->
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
        /* If you implement site search, you can add SearchAction here */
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
          "url": "https://nurturenestbd.com/images/og-nurture-nest.jpg"
        },
        "inLanguage": "en"
      },
      {
        "@type": "MedicalClinic",
        "@id": "https://nurturenestbd.com/#clinic",
        "name": "Nurture Nest",
        "url": "https://nurturenestbd.com/",
        "image": "https://nurturenestbd.com/images/og-nurture-nest.jpg",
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
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Assessment and Psychometric Evaluation" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Early Intervention Program (EIP)" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Speech-Language Therapy (SLT)" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Applied Behavior Analysis (ABA)" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Occupational Therapy (OT)" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Music and Art Therapy" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Daycare and After-School Care" }
            },
            {
              "@type": "Offer",
              "itemOffered": { "@type": "Service", "name": "Weekend Fun Activities" }
            }
          ]
        }
      }
    ]
  }
  </script>

  <!-- ===================== PERFORMANCE (SEO-HELPFUL) ===================== -->
  <!-- Safe to keep; helps speed signals -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  <link rel="preconnect" href="https://unpkg.com" crossorigin />

  <!-- ================= FAVICON ================= -->
  <link rel="apple-touch-icon" sizes="180x180" href="images/favicon_io/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="images/favicon_io/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="images/favicon_io/favicon-16x16.png">
  <link rel="icon" href="images/favicon_io/favicon.ico">
  <link rel="manifest" href="images/favicon_io/site.webmanifest">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Libraries (same as index) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- ================= Meta Pixel Code ================= -->
  <script>
    !function (f, b, e, v, n, t, s) {
      if (f.fbq) return; n = f.fbq = function () {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
      n.queue = []; t = b.createElement(e); t.async = !0;
      t.src = v; s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '249613034021119');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=249613034021119&ev=PageView&noscript=1" /></noscript>
  <!-- End Meta Pixel Code -->

  <style>
    :root {
      /* ================= BRAND TOKENS ================= */
      --nn-primary: rgb(241, 114, 82);
      --nn-primary-alt: rgb(60, 143, 73);

      --nn-accent: var(--nn-primary);
      --nn-accent-2: color-mix(in srgb, var(--nn-primary) 65%, white);
      --nn-pink: var(--nn-primary-alt);

      --nn-accent-rgb: 241, 114, 82;
      --nn-pink-rgb: 60, 143, 73;

      --nn-dark: #0b0b0d;
      --nn-bg: #fafaff;
      --nn-card: #ffffff;
      --nn-text: #17171b;
      --nn-muted: #6b6f7b;
      --nn-radius: 20px;

      --nn-shadow: 0 12px 36px rgba(16, 21, 60, .12);
      --nn-shadow-lg: 0 18px 60px rgba(16, 21, 60, .16);

      /* Layout scale */
      --space-1: .5rem;
      --space-2: 1rem;
      --space-3: 1.5rem;
      --space-4: 2rem;
      --space-5: 3rem;
      --space-6: 4.5rem;
      --section-pad-y: clamp(3rem, 6vw, 5rem);
      --sticky-top-offset: 6rem;
    }

    * {
      box-sizing: border-box
    }

    html {
      scroll-behavior: smooth;
      max-width: 100%;
      overflow-x: hidden;
    }

    body {
      margin: 0;
      font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      color: var(--nn-text);
      background:
        radial-gradient(1200px 600px at 15% 0%, rgba(var(--nn-accent-rgb), 0.08), transparent 60%),
        radial-gradient(1200px 600px at 85% 10%, rgba(var(--nn-pink-rgb), 0.06), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, #fbfbff 35%, #f2f4ff 75%, #f6f7ff 100%);
      max-width: 100%;
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none
    }

    img {
      max-width: 100%;
      display: block
    }

    .lead-muted {
      color: #4f5568;
      font-size: 1.05rem;
    }

    /* ================= Playful Geometry ================= */
    body.nn-geo {
      position: relative;
      background:
        linear-gradient(180deg, #ffffff 0%, #f8faff 35%, #f4f6ff 70%, #ffffff 100%);
    }

    .nn-geo-bg {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      opacity: .10;
      background-image:
        url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='140' height='140' viewBox='0 0 140 140'><rect width='140' height='140' fill='none'/><rect x='18' y='18' width='18' height='18' rx='5' fill='%23F17252'/><rect x='100' y='24' width='14' height='14' rx='4' fill='%233C8F49'/><circle cx='40' cy='92' r='8' fill='%233C8F49'/><circle cx='106' cy='98' r='6' fill='%23F17252'/><path d='M70 52l10 18-20 0z' fill='%23F17252'/></svg>");
      background-size: 140px 140px;
    }

    /* Keep content above */
    .nn-geo .section,
    .nn-geo nav,
    .nn-geo footer,
    .nn-geo .container {
      position: relative;
      z-index: 1;
    }

    /*================ NAVBAR ================*/
    .navbar-dark {
      position: fixed;
      inset: 0 0 auto 0;
      z-index: 1000;
      background: linear-gradient(180deg, #ffffff 0%, #f7f8ff 100%);
      backdrop-filter: blur(12px);
      border-bottom: none;
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
      transition: background .3s ease, border-color .3s ease, box-shadow .3s ease;
      color: var(--nn-text);
    }

    .navbar-dark.scrolled {
      background: linear-gradient(180deg, #ffffff 0%, #f5f6ff 100%);
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
    }

    .navbar-brand {
      letter-spacing: .2px
    }

    .navbar-dark .nav-link {
      color: #22252f;
      margin: 0 .5rem;
      font-weight: 500;
      opacity: .9;
    }

    .navbar-dark .nav-link:hover {
      color: var(--nn-accent);
      opacity: 1;
    }

    .btn-cta {
      background: linear-gradient(90deg, var(--nn-pink), color-mix(in srgb, var(--nn-pink) 65%, white));
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: .48rem 1.15rem;
      font-weight: 700;
      letter-spacing: .2px;
      transition: transform .25s ease, filter .25s ease;
      box-shadow: 0 10px 26px rgba(var(--nn-pink-rgb), .25);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .35rem;
    }

    .btn-cta:hover {
      transform: translateY(-2px)
    }

    /*================ GENERIC SECTION WRAPPERS ================*/
    .section {
      padding: var(--section-pad-y) 0;
      position: relative;
    }

    .section .section-head {
      max-width: 640px;
    }

    .section-head .eyebrow {
      display: inline-block;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      font-size: .76rem;
      color: var(--nn-accent);
    }

    .section-head h2 {
      font-weight: 800;
      letter-spacing: -.02em
    }

    .section-head p {
      color: #8a8fa0
    }

    .section-divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(11, 11, 13, .08), transparent);
      margin: var(--space-4) 0;
    }

    /* =========================================================
       ✅ PAGE-SPECIFIC UI FOR INTEGRATED PROGRAM
    ========================================================== */

    .neip-hero {
      min-height: 70vh;
      display: flex;
      align-items: center;
      padding-top: 7.5rem;
      padding-bottom: 3rem;
      position: relative;
      overflow: hidden;
      isolation: isolate;
      background:
        radial-gradient(1200px 600px at 10% 0%, rgba(var(--nn-accent-rgb), 0.10), transparent 60%),
        radial-gradient(1200px 600px at 90% 10%, rgba(var(--nn-pink-rgb), 0.08), transparent 60%),
        linear-gradient(180deg, #f7f8ff 0%, #f2f4ff 55%, #f6f7ff 100%);
    }

    .neip-hero::before {
      content: "";
      position: absolute;
      inset: auto -10% -45% auto;
      width: 520px;
      height: 520px;
      background: radial-gradient(closest-side, rgba(var(--nn-accent-rgb), .22), transparent 70%);
      filter: blur(60px);
      pointer-events: none;
      opacity: .9;
    }

    .neip-chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: 1rem;
    }

    .neip-chip {
      font-size: .8rem;
      padding: .25rem .7rem;
      border-radius: 999px;
      border: 1px solid rgba(12, 17, 54, 0.08);
      background: rgba(255, 255, 255, 0.96);
      box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      color: #22252f;
      font-weight: 600;
    }

    .neip-chip i {
      color: var(--nn-accent);
    }

    .neip-headline {
      font-weight: 800;
      line-height: 1.12;
      letter-spacing: -.02em;
      margin-bottom: .75rem;
      font-size: clamp(1.8rem, 5.2vw, 3.1rem);
    }

    .neip-grad {
      background: linear-gradient(90deg, var(--nn-primary), var(--nn-primary-alt));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .neip-hero-card {
      background: var(--nn-card);
      border: 1px solid rgba(12, 17, 54, .06);
      border-radius: 20px;
      padding: 1.4rem 1.3rem;
      box-shadow: var(--nn-shadow);
      position: relative;
      overflow: hidden;
    }

    .neip-hero-card::after {
      content: "";
      position: absolute;
      inset: -35% -30% auto auto;
      width: 220px;
      height: 220px;
      background: radial-gradient(closest-side, rgba(var(--nn-pink-rgb), .18), transparent 70%);
      filter: blur(18px);
      pointer-events: none;
    }

    .neip-meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: .75rem;
      margin-top: .9rem;
    }

    .neip-meta-item {
      display: flex;
      gap: .55rem;
      padding: .75rem .85rem;
      border-radius: 14px;
      background: linear-gradient(180deg, #ffffff, #f7f8ff);
      border: 1px solid rgba(12, 17, 54, .08);
      font-size: .9rem;
    }

    .neip-meta-item i {
      color: var(--nn-accent);
      margin-top: .1rem;
    }

    .neip-meta-item strong {
      display: block;
      font-size: .8rem;
      opacity: .85;
      color: #3c3f52;
      font-weight: 700;
    }

    .neip-meta-item span {
      display: block;
      font-weight: 600;
      color: #22252f;
    }

    /* Base program cards */
    .neip-program-card {
      position: relative;
      background: var(--nn-card);
      border: 1px solid rgba(12, 17, 54, .06);
      border-radius: 18px;
      padding: 1.6rem 1.4rem 1.4rem;
      box-shadow: var(--nn-shadow);
      height: 100%;
      transition: transform .25s ease, box-shadow .25s ease;
      overflow: hidden;
    }

    .neip-program-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 48px rgba(16, 21, 60, .18);
    }

    .neip-program-icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      display: grid;
      place-items: center;
      color: #fff;
      font-size: 1.25rem;
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2));
      box-shadow: 0 10px 22px rgba(var(--nn-accent-rgb), .35);
      margin-bottom: .9rem;
    }

    .neip-badge {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .2rem .6rem;
      border-radius: 999px;
      font-size: .75rem;
      font-weight: 700;
      background: rgba(var(--nn-accent-rgb), .10);
      border: 1px solid rgba(var(--nn-accent-rgb), .28);
      margin-right: .35rem;
      margin-bottom: .35rem;
    }

    .neip-program-card h4 {
      font-weight: 800;
      letter-spacing: -.02em;
      margin-bottom: .25rem;
    }

    .neip-focus {
      color: var(--nn-muted);
      font-size: .95rem;
      margin-bottom: .9rem;
    }

    .neip-list {
      margin: 0;
      padding-left: 1.1rem;
      color: #4a4f63;
      font-size: .92rem;
      line-height: 1.65;
    }

    /* =========================================================
       ✅ IMAGE-ATTACHED PROGRAM CARDS
       ✅ NO CROPPING + FULL WIDTH SAFE
    ========================================================== */
    .neip-media-card {
      padding: 0;
      border-radius: 20px;
      overflow: hidden;
      background: linear-gradient(145deg, #ffffff 0%, #f7f8ff 100%);
    }

    /* Use aspect ratio instead of fixed height */
    .neip-media {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 10;
      /* consistent, modern */
      background: #ffffff;
      overflow: hidden;
      border-bottom: 1px solid rgba(12, 17, 54, .06);
    }

    /* ✅ No cropping */
    .neip-media img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      /* << key change */
      background: #ffffff;
      padding: 6px;
      /* soft breathing space */
      opacity: 1;
      transform: none;
      transition: filter .25s ease;
    }

    .neip-media-card:hover .neip-media img {
      filter: saturate(1.03) contrast(1.02);
    }

    /* Softer overlay so images stay clean */
    .neip-media::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(0, 0, 0, .06) 70%, rgba(0, 0, 0, .14) 100%);
      pointer-events: none;
    }

    .neip-media-badges {
      position: absolute;
      left: 14px;
      right: 14px;
      bottom: 12px;
      display: flex;
      flex-wrap: wrap;
      gap: .4rem;
      z-index: 2;
    }

    .neip-media-pill {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .25rem .6rem;
      border-radius: 999px;
      font-size: .76rem;
      font-weight: 700;
      color: #fff;
      background: rgba(0, 0, 0, .28);
      border: 1px solid rgba(255, 255, 255, .25);
      backdrop-filter: blur(6px);
    }

    .neip-media-body {
      padding: 1.4rem 1.35rem 1.45rem;
    }

    .neip-kicker {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      font-weight: 800;
      letter-spacing: .08em;
      text-transform: uppercase;
      font-size: .72rem;
      color: var(--nn-accent);
      margin-bottom: .25rem;
    }

    /* Strip cards */
    .neip-strip {
      background: linear-gradient(135deg, #ffffff 0%, #f4f5ff 100%);
      border-left: 6px solid var(--nn-accent);
      padding: 1.5rem 1.4rem;
      border-radius: 18px;
      box-shadow: var(--nn-shadow);
      height: 100%;
    }

    .neip-strip h5 {
      font-weight: 800;
      letter-spacing: -.02em;
      margin-bottom: .45rem;
    }

    .neip-strip p,
    .neip-strip li {
      color: var(--nn-muted);
      font-size: .94rem;
    }

    /* CTA panel */
    .neip-cta {
      position: relative;
      border-radius: 24px;
      padding: clamp(1.8rem, 4vw, 2.6rem);
      background:
        radial-gradient(120% 150% at 0% 0%, rgba(var(--nn-accent-rgb), .22), transparent 60%),
        radial-gradient(120% 150% at 100% 0%, rgba(var(--nn-pink-rgb), .18), transparent 60%),
        linear-gradient(135deg, #0f1018, #17192b);
      color: #fff;
      box-shadow: var(--nn-shadow-lg);
      overflow: hidden;
    }

    .neip-cta h4 {
      font-weight: 800;
      letter-spacing: -.02em;
      margin-bottom: .35rem;
    }

    .neip-cta p {
      color: #e6e9ff;
    }

    /* Responsive fixes */
    @media (max-width: 992px) {
      .neip-meta {
        grid-template-columns: 1fr;
      }
    }

    /* Navbar/logo tweaks */
    @media (max-width:767.98px) {
      .navbar .container {
        padding-inline: 1rem;
      }

      .navbar-brand img {
        height: 72px;
        max-height: 72px;
        width: auto;
      }

      .navbar-nav .nav-link {
        padding-top: .35rem;
        padding-bottom: .35rem;
      }

      .btn-cta {
        width: 100%;
        justify-content: center;
        text-align: center;
      }

      .neip-media {
        aspect-ratio: 16 / 11;
      }
    }

    @media (max-width:768px) {
      .navbar.navbar-dark {
        position: relative !important;
        inset: auto !important;
        width: 100%;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06) !important;
      }

      .neip-hero {
        padding-top: 3.8rem !important;
      }
    }

    @media (max-width:991.98px) {
      .navbar-dark .navbar-toggler {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 999px;
        border-color: rgba(23, 23, 27, 0.12);
        padding: 0.35rem 0.55rem;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
      }

      .navbar-dark .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3E%3Cpath stroke='%2317171b' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
      }
    }

    /* =========================================================
       ✅ FOOTER STYLES
    ========================================================== */
    #nn-footer {
      position: relative;
      padding: clamp(2.8rem, 6vw, 4rem) 0 1.5rem;
      background:
        radial-gradient(900px 500px at 10% -10%, rgba(var(--nn-accent-rgb), .18), transparent 60%),
        radial-gradient(900px 500px at 90% 0%, rgba(var(--nn-pink-rgb), .12), transparent 60%),
        linear-gradient(180deg, #0b0b0d 0%, #101225 100%);
      color: #eef1ff;
      overflow: hidden;
      border-top-left-radius: 28px;
      border-top-right-radius: 28px;
      box-shadow: 0 -18px 60px rgba(8, 10, 22, .45);
    }

    #nn-footer::before {
      content: "";
      position: absolute;
      inset: -20% -10% auto auto;
      width: 520px;
      height: 520px;
      background: radial-gradient(closest-side, rgba(var(--nn-accent-rgb), .35), transparent 70%);
      filter: blur(70px);
      pointer-events: none;
      opacity: .7;
    }

    .nn-footer-main {
      display: grid;
      grid-template-columns: 1.3fr .9fr .9fr 1.1fr;
      gap: clamp(1.2rem, 3vw, 2rem);
      align-items: start;
      position: relative;
      z-index: 2;
    }

    .nn-footer-logo {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      font-weight: 800;
      font-size: 1.15rem;
      color: #fff;
      margin-bottom: .75rem;
    }

    .nn-footer-logo img {
      width: 46px;
      height: 46px;
      object-fit: contain;
      border-radius: 12px;
      background: rgba(255, 255, 255, .08);
      padding: 6px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, .35);
    }

    .nn-footer-desc {
      color: rgba(238, 241, 255, .80);
      font-size: .95rem;
      line-height: 1.65;
      margin-bottom: 1rem;
      max-width: 360px;
    }

    .nn-footer-social {
      display: flex;
      gap: .55rem;
      flex-wrap: wrap;
    }

    .nn-footer-social .social-link {
      width: 38px;
      height: 38px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      color: #fff;
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .12);
      transition: transform .2s ease, background .2s ease, border-color .2s ease;
    }

    .nn-footer-social .social-link:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-pink));
      border-color: transparent;
    }

    .nn-footer-heading {
      font-weight: 800;
      margin-bottom: .8rem;
      color: #fff;
      letter-spacing: .2px;
      font-size: 1.05rem;
    }

    .nn-footer-nav {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: .45rem;
      font-size: .95rem;
    }

    .nn-footer-nav a {
      color: rgba(238, 241, 255, .75);
      transition: color .18s ease, transform .18s ease;
      display: inline-flex;
      align-items: center;
      gap: .45rem;
    }

    .nn-footer-nav a::before {
      content: "";
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: rgba(var(--nn-accent-rgb), .9);
      box-shadow: 0 0 0 3px rgba(var(--nn-accent-rgb), .2);
      flex: 0 0 auto;
    }

    .nn-footer-nav a:hover {
      color: #fff;
      transform: translateX(2px);
    }

    .nn-footer-contact {
      display: grid;
      gap: .6rem;
      font-size: .95rem;
      color: rgba(238, 241, 255, .8);
    }

    .nn-contact-item {
      display: flex;
      align-items: flex-start;
      gap: .6rem;
    }

    .nn-contact-item i {
      margin-top: .15rem;
      color: var(--nn-pink);
      font-size: 1rem;
      width: 20px;
      text-align: center;
    }

    .nn-footer-contact a {
      color: #fff;
      font-weight: 600;
    }

    .nn-footer-bottom {
      position: relative;
      z-index: 2;
      margin-top: clamp(1.8rem, 4vw, 2.4rem);
      padding-top: 1.1rem;
      border-top: 1px dashed rgba(255, 255, 255, .12);
      display: flex;
      flex-direction: column;
      gap: .5rem;
      font-size: .9rem;
      color: rgba(238, 241, 255, .75);
    }

    .nn-footer-legal {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: .6rem 1rem;
      align-items: center;
    }

    .nn-footer-legal-links {
      display: flex;
      flex-wrap: wrap;
      gap: .7rem;
    }

    .nn-footer-legal-links a {
      color: rgba(238, 241, 255, .75);
      font-weight: 600;
      font-size: .9rem;
    }

    .nn-footer-legal-links a:hover {
      color: #fff;
    }

    @media (max-width: 992px) {
      .nn-footer-main {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 576px) {
      .nn-footer-main {
        grid-template-columns: 1fr;
      }

      #nn-footer {
        border-top-left-radius: 22px;
        border-top-right-radius: 22px;
      }
    }

    /* Back to top */
    #toTop {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 2000;
      opacity: 0;
      transform: translateY(8px);
      pointer-events: none;
      transition: .2s ease;
    }

    #toTop.show {
      opacity: 1;
      transform: translateY(0);
      pointer-events: auto;
    }

    #toTop .btn {
      width: 46px;
      height: 46px;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-pink));
      color: #fff;
      box-shadow: 0 10px 28px rgba(0, 0, 0, .35);
      display: grid;
      place-items: center;
      border: none;
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        animation: none !important;
        transition: none !important
      }
    }
  </style>
</head>

<body class="nn-geo">
  <div class="nn-geo-bg" aria-hidden="true"></div>

  <!-- Skip link -->
  <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 px-3 py-2 bg-white rounded">
    Skip to content
  </a>

  <!-- Navbar -->
  <nav class="navbar navbar-dark navbar-expand-lg py-3">
    <div class="container">
      <!-- ✅ Redirect logo to main landing page -->
      <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php">
        <img src="images/50NN.png" alt="Nurture Nest" style="height:106px;margin-right:10px" loading="lazy"
          decoding="async">
      </a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu"
        aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <!-- Navbar -->
          <li class="nav-item"><a href="/#about" class="nav-link">About</a></li>
          <li class="nav-item"><a href="/#services" class="nav-link">Services</a></li>
          <li class="nav-item"><a href="/#team" class="nav-link">Team</a></li>
          <li class="nav-item"><a href="/#contact" class="nav-link">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-cta" href="login.php">LOGIN</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- MAIN -->
  <main id="main">

    <!-- HERO -->
    <section class="neip-hero">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-7" data-aos="fade-up">

            <div class="neip-chip-row">
              <span class="neip-chip"><i class="fa-solid fa-layer-group"></i> Integrated Track</span>
              <span class="neip-chip"><i class="fa-solid fa-seedling"></i> Skill-by-Skill Growth</span>
              <span class="neip-chip"><i class="fa-solid fa-handshake-angle"></i> Parent-Linked Plan</span>
            </div>

            <h1 class="neip-headline">
              Integrated Program:
              <span class="neip-grad">EIP + Preschool + Academic</span>
              with Special Support
            </h1>

            <p class="lead-muted mb-3">
              Goal: To build <strong>functional, pre-academic, and academic skills</strong>
              step by step and prepare the child for <strong>mainstream</strong>
              or an <strong>appropriate setting</strong>.
            </p>

            <div class="d-flex flex-wrap gap-2">
              <a href="#programs" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-compass me-2"></i>Explore Sections
              </a>
              <a href="#iep" class="btn btn-outline-primary rounded-pill px-4">
                <i class="fa-solid fa-file-circle-check me-2"></i>IEP & Assessment
              </a>
            </div>
          </div>

          <div class="col-lg-5" data-aos="fade-left">
            <div class="neip-hero-card">
              <div class="section-head">
                <span class="eyebrow">Program snapshot</span>
                <h2 class="mb-2" style="font-size:1.4rem;">Seats, Progress & Real-Life Skills</h2>
                <p class="mb-0">
                  This integrated model ensures smooth progression across developmental stages
                  with structured reviews and life-skill generalization.
                </p>
              </div>

              <div class="neip-meta">
                <div class="neip-meta-item">
                  <i class="fa-solid fa-chair"></i>
                  <div>
                    <strong>Total Seats</strong>
                    <span>22 (EIP 12 + Preschool 6 + Academic 4)</span>
                  </div>
                </div>
                <div class="neip-meta-item">
                  <i class="fa-solid fa-child-reaching"></i>
                  <div>
                    <strong>EIP Age Range</strong>
                    <span>2–5 years</span>
                  </div>
                </div>
                <div class="neip-meta-item">
                  <i class="fa-solid fa-clipboard-check"></i>
                  <div>
                    <strong>IEP Review</strong>
                    <span>Twice a year</span>
                  </div>
                </div>
                <div class="neip-meta-item">
                  <i class="fa-solid fa-chart-line"></i>
                  <div>
                    <strong>Parent Updates</strong>
                    <span>3-month brief + 6-month detailed</span>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PROGRAM SECTIONS -->
    <section class="section" id="programs">
      <div class="container">

        <div class="section-head text-center mx-auto mb-4">
          <span class="eyebrow">Program Sections</span>
          <h2>Three Structured Learning Tracks</h2>
          <p class="mb-0">
            Each section is designed to meet your child at the right developmental level
            with focused support and measurable progression.
          </p>
        </div>

        <div class="row g-4">

          <!-- 1.1 EIP (WITH IMAGE, NO CROPPING) -->
          <div class="col-lg-4" data-aos="fade-up">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/eip.jpg" alt="Early Intervention Program activities" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-chair"></i> Seats: 12</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-child"></i> Age: 2–5</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-puzzle-piece"></i> Play-based</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-seedling"></i> Program 1.1</span>
                <h4>Early Intervention Program (EIP)</h4>
                <div class="neip-focus"><strong>Focus:</strong> Play-based Learning</div>

                <div class="small fw-bold mb-2">Learning areas</div>
                <ul class="neip-list">
                  <li>Communication skills</li>
                  <li>Play skills (Functional &amp; Social)</li>
                  <li>Self-help &amp; daily routine</li>
                  <li>Fine and gross motor skills</li>
                  <li>Behavior support</li>
                  <li>Pre-academic skills &amp; school readiness</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- 1.2 Preschool + Special Support -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/e1.jpg" alt="Preschool with special support" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-chair"></i> Seats: 6</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-school"></i> Preschool</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-shapes"></i> Pre-academic</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-shapes"></i> Program 1.2</span>
                <h4>Preschool + Special Support</h4>
                <div class="neip-focus"><strong>Focus:</strong> Pre-academic &amp; functional skills</div>

                <div class="small fw-bold mb-2">Learning areas</div>
                <ul class="neip-list">
                  <li>Colors, shapes, sizes, matching, pre-writing</li>
                  <li>Communication and social skills</li>
                  <li>Behavior management</li>
                  <li>Play skills (Solo, Parallel, Group Play)</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- 1.3 Academic with Special Support -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/aca.jpg" alt="Academic with special support classroom" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-chair"></i> Seats: 4</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-graduation-cap"></i> Academic</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-book-open-reader"></i> Level-based</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-book-open-reader"></i> Program 1.3</span>
                <h4>Academic with Special Support</h4>
                <div class="neip-focus"><strong>Focus:</strong> Basic academic &amp; functional academics</div>

                <div class="small fw-bold mb-2">Learning areas</div>
                <ul class="neip-list">
                  <li>Bangla, English, Math (based on level)</li>
                  <li>Concepts used in daily life</li>
                  <li>Behavior support and self-management</li>
                </ul>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- LONG-TERM GOALS -->
    <section class="section pt-0">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-6" data-aos="fade-right">
            <div class="neip-strip">
              <h5>2. Long-Term Goals</h5>
              <ul class="mb-0">
                <li>Development of functional, pre-academic, and academic skills</li>
                <li>Future placement: mainstream school / special education / appropriate setting</li>
                <li>Providing pre-vocational and vocational support</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <div class="neip-strip">
              <h5>Our Outcome Philosophy</h5>
              <p class="mb-0">
                We emphasize real-life independence alongside classroom progress.
                Each level strengthens communication, behavior, and daily functioning
                so transitions happen with confidence and clarity.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- IEP + ASSESSMENT -->
    <section class="section" id="iep">
      <div class="container">

        <div class="section-head text-center mx-auto mb-4">
          <span class="eyebrow">Individualized Support</span>
          <h2>IEP &amp; Assessment Framework</h2>
          <p class="mb-0">
            A structured monitoring system that keeps parents informed and children progressing.
          </p>
        </div>

        <div class="row g-4">

          <!-- 3. IEP -->
          <div class="col-lg-4" data-aos="fade-up">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/plan.jpg" alt="Individualized Education Plan (IEP)" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-file-signature"></i> IEP</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-calendar-check"></i> 2x/year Review</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-file-signature"></i> Step 3</span>
                <h4>3. Individualized Education Plan (IEP)</h4>

                <ul class="neip-list">
                  <li>A separate IEP for each child</li>
                  <li>Reviewed twice a year</li>
                  <li>Parents receive a brief update after 3 months</li>
                  <li>Detailed evaluation after 6 months</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- 4. Assessment -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/Pre.jpg" alt="Pre-Academic and Academic assessment" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-pen-to-square"></i> Class Tests</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-clipboard-check"></i> Formal Review</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-pen-to-square"></i> Step 4</span>
                <h4>4. Pre-Academic &amp; Academic Assessment</h4>

                <ul class="neip-list">
                  <li>Class tests: 4 times a year</li>
                  <li>Formal assessments: 2 times a year</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- Reporting -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/parent.jpg" alt="Clear and parent-friendly progress reports" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-chart-simple"></i> Simple Reports</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-house-chimney-heart"></i> Home Guidance</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-chart-simple"></i> Reporting</span>
                <h4>Clear &amp; Parent-Friendly Reporting</h4>

                <div class="neip-focus">
                  Simple summaries + actionable home guidance so skill-building continues beyond sessions.
                </div>

                <ul class="neip-list">
                  <li>Strengths and emerging skills</li>
                  <li>Priority targets for next cycle</li>
                  <li>Home routine alignment</li>
                </ul>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- OUTING / SHOPPING / SPECIAL DAYS -->
    <section class="section">
      <div class="container">

        <div class="section-head text-center mx-auto mb-4">
          <span class="eyebrow">Community Integration</span>
          <h2>Life Skills Through Real Experiences</h2>
          <p class="mb-0">
            We help children generalize skills in natural environments to build confidence and independence.
          </p>
        </div>

        <div class="row g-4">

          <!-- 5. Outing -->
          <div class="col-lg-4" data-aos="fade-up">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/outing.jpg" alt="Outing program activities" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-tree"></i> Outing</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-people-group"></i> Social Growth</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-tree"></i> Step 5</span>
                <h4>5. Outing Program</h4>
                <div class="neip-focus">
                  Park, playground/field, children’s zone
                </div>

                <div class="small fw-bold mb-2">Focus areas</div>
                <ul class="neip-list">
                  <li>Social skills</li>
                  <li>Group behavior</li>
                  <li>Safety</li>
                  <li>Sensory exposure</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- 6. Shopping -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/shopping.jpg" alt="Shopping activity for life skills" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-basket-shopping"></i> Shopping</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-coins"></i> Money Concepts</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-basket-shopping"></i> Step 6</span>
                <h4>6. Shopping Activity</h4>

                <div class="small fw-bold mb-2">Focus areas</div>
                <ul class="neip-list">
                  <li>Money concepts</li>
                  <li>Purchasing</li>
                  <li>Communication</li>
                  <li>Independent living skills</li>
                </ul>
              </div>

            </div>
          </div>

          <!-- 7. Special Days -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="160">
            <div class="neip-program-card neip-media-card">

              <div class="neip-media">
                <img src="images/ph/day.jpg" alt="Celebration of special days activities" loading="lazy">
                <div class="neip-media-badges">
                  <span class="neip-media-pill"><i class="fa-solid fa-star"></i> Special Days</span>
                  <span class="neip-media-pill"><i class="fa-solid fa-face-smile"></i> Confidence</span>
                </div>
              </div>

              <div class="neip-media-body">
                <span class="neip-kicker"><i class="fa-solid fa-star"></i> Step 7</span>
                <h4>7. Celebration of Special Days</h4>
                <div class="neip-focus">
                  Color Day, Independence Day, Autism Day, etc.
                </div>

                <div class="small fw-bold mb-2">Purpose</div>
                <ul class="neip-list">
                  <li>Increase participation</li>
                  <li>Build confidence</li>
                  <li>Encourage expression</li>
                </ul>
              </div>

            </div>
          </div>

        </div>

      </div>
    </section>

  </main>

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
            <li><a href="/#about">About Nurture Nest</a></li>
            <li><a href="/#services">Programs & Services</a></li>
            <li><a href="/#team">Therapists</a></li>
            <li><a href="/#tour">Take a Tour</a></li>
            <li><a href="/#notice">Notices</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div>
          <div class="nn-footer-heading">Services</div>
          <ul class="nn-footer-nav">
            <!-- ✅ Keep all services pointing to services section -->
            <li><a href="/#services">Assessment</a></li>
            <li><a href="/#services">Early Intervention Program</a></li>
            <li><a href="/#services">Speech & Language Therapy</a></li>
            <li><a href="/#services">Occupational Therapy</a></li>
            <li><a href="/#services">ABA Therapy</a></li>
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
    // Footer year
    const fy = document.getElementById('footerYear');
    if (fy) fy.textContent = new Date().getFullYear();

    // Navbar scroll effect
    const nav = document.querySelector('.navbar-dark');
    const onScroll = () => {
      if (!nav) return;
      nav.classList.toggle('scrolled', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll);
    onScroll();

    // AOS
    AOS.init({ once: true, duration: 650, offset: 80 });

    // Back to top
    const toTop = document.getElementById('toTop');
    const btnTop = toTop?.querySelector('.btn');

    const toggleTop = () => {
      if (!toTop) return;
      toTop.classList.toggle('show', window.scrollY > 350);
    };
    window.addEventListener('scroll', toggleTop);
    toggleTop();

    btnTop?.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  </script>

</body>

</html>