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
  <meta name="robots" content="index, follow">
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
  <meta name="twitter:image" content="https://nurturenestbd.com/images/50NN.png" />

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
          "url": "https://nurturenestbd.com/images/nn55.png"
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
        "email": "bdpsycare@gmail.com",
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

  <!-- Libraries -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Meta Pixel Code -->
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
  <!-- End Meta Pixel Code -->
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

    .flip-lg .col-main {
      order: 2
    }

    .flip-lg .col-aside {
      order: 1
    }

    /*================ HERO (video + text) ================*/
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      color: var(--nn-text);
      padding-top: 4.5rem;
      padding-bottom: 3rem;
      position: relative;
      overflow: hidden;
      isolation: isolate;
      background:
        radial-gradient(1200px 600px at 15% 0%, rgba(var(--nn-accent-rgb), 0.08), transparent 60%),
        radial-gradient(1200px 600px at 85% 10%, rgba(var(--nn-pink-rgb), 0.06), transparent 60%),
        linear-gradient(180deg, #f7f8ff 0%, #f2f4ff 55%, #f6f7ff 100%);
      border-top: none !important;
    }

    .hero:after {
      display: none;
    }

    .hero-inner {
      width: 100%;
      display: grid;
      grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.4fr);
      gap: clamp(1.5rem, 4vw, 3rem);
      align-items: center;
    }

    .hero-copy {
      max-width: 520px;
      min-width: 0;
    }

    .hero-chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: 1rem;
      overflow-wrap: anywhere;
      word-break: break-word;
    }

    .hero-chip {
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
    }

    .hero-chip i {
      font-size: .9rem;
      color: var(--nn-accent);
    }

    .headline {
      font-weight: 800;
      line-height: 1.12;
      letter-spacing: -.02em;
      margin-bottom: .75rem;
      font-size: clamp(1.7rem, 6.2vw, 3.1rem);
      overflow-wrap: anywhere;
    }

    .text-gradient {
      background: none;
      -webkit-text-fill-color: inherit;
      color: #333654;
    }

    .hero-copy p {
      overflow-wrap: anywhere;
      word-break: break-word;
    }

    .hero-actions {
      margin-top: 1.25rem;
      display: flex;
      flex-wrap: wrap;
      gap: .75rem;
    }

    .hero-actions .btn {
      border-radius: 999px;
      padding: .6rem 1.3rem;
      font-weight: 600;
    }

    .hero-actions .btn-outline-light {
      border-color: rgba(60, 66, 99, 0.18);
      background: rgba(255, 255, 255, 0.96);
      color: #3c3f52;
      box-shadow: 0 10px 26px rgba(15, 23, 42, 0.12);
    }

    .hero-actions .btn-outline-light:hover {
      background: #f1f3ff;
      border-color: rgba(var(--nn-accent-rgb), 0.6);
      color: #1f2240;
    }

    .hero-stat-row {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      margin-top: 1.75rem;
    }

    .hero-stat {
      min-width: 150px;
    }

    .hero-stat-label {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-weight: 700;
      color: #231b3a;
    }

    .hero-stat-label i {
      font-size: 1rem;
      color: var(--nn-accent);
    }

    .hero-stat-sub {
      display: block;
      margin-top: 0.15rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: rgba(37, 30, 72, 0.9);
    }

    .hero-stat strong {
      font-size: 1.05rem;
      color: #333654;
    }

    .hero-stat span {
      color: #5e6377;
    }

    /* RIGHT: video Swiper */
    .hero-media {
      position: relative;
      width: 100%;
    }

    .hero-swiper-shell {
      position: relative;
      width: 100%;
      max-width: 100%;
      margin-left: auto;
      border-radius: 20px;
      padding: 10px;
      background: radial-gradient(circle at 0 0, rgba(255, 255, 255, .12), transparent 60%);
      box-shadow: var(--nn-shadow-lg);
      overflow: hidden;
    }

    .heroVideoSwiper {
      width: 100%;
      height: auto;
      border-radius: 20px;
      overflow: hidden;
    }

    .heroVideoSwiper .swiper-wrapper {
      align-items: stretch;
    }

    .heroVideoSwiper .swiper-slide {
      width: 100%;
      height: auto;
      display: block;
    }

    .hero-video-frame {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 9;
      border-radius: 20px;
      overflow: hidden;
      background: #000;
    }

    .hero-video-frame video,
    .hero-video-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .hero-video-tag {
      position: absolute;
      inset: auto 0 0 0;
      padding: .55rem .9rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .6rem;
      background: linear-gradient(180deg, rgba(0, 0, 0, .1), rgba(0, 0, 0, .78));
      color: #fff;
      font-size: .8rem;
    }

    .hero-video-tag span {
      opacity: .9;
    }

    .hero-video-chip {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      padding: .2rem .6rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, .12);
      border: 1px solid rgba(255, 255, 255, .25);
    }

    .hero-media-footer {
      margin-top: .75rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      color: #3c3f52;
    }

    .hero-caption {
      font-size: .85rem;
      color: #3c3f52;
      opacity: 1;
      display: flex;
      align-items: center;
      gap: .4rem;
      font-weight: 500;
    }

    .hero-caption-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--nn-accent);
      box-shadow: 0 0 0 4px rgba(var(--nn-accent-rgb), .4);
    }

    .hero-media-nav {
      display: flex;
      align-items: center;
      gap: .4rem;
      position: relative;
      z-index: 20;
    }

    .hero-media-nav .btn {
      --bs-btn-padding-y: .25rem;
      --bs-btn-padding-x: .6rem;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, .35);
      background: rgba(0, 0, 0, .3);
      color: #fff;
    }

    .heroVideoSwiper .swiper-pagination-bullets {
      bottom: 12px;
    }

    .heroVideoSwiper .swiper-pagination-bullet {
      background: #fff;
      opacity: .4;
    }

    .heroVideoSwiper .swiper-pagination-bullet-active {
      opacity: 1;
    }

    .hero-scroll-hint {
      position: absolute;
      left: 50%;
      bottom: 1.6rem;
      transform: translateX(-50%);
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, .25);
      background: rgba(255, 255, 255, 0.96);
      color: #22252f;
      padding: .25rem .9rem;
      font-size: .8rem;
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      cursor: pointer;
      backdrop-filter: blur(8px);
      opacity: .9;
    }

    .hero-scroll-hint i {
      animation: hero-bounce 1.1s infinite;
      color: var(--nn-accent);
    }

    @keyframes hero-bounce {

      0%,
      100% {
        transform: translateY(0)
      }

      50% {
        transform: translateY(3px)
      }
    }

    /* ====== RESPONSIVE HERO ====== */
    @media (max-width: 992px) {
      .hero {
        min-height: auto;
        padding-bottom: 2.5rem;
        padding-inline: 0;
      }

      .hero-inner {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding-inline: 1rem;
      }

      .hero-swiper-shell {
        margin: 0 auto;
      }
    }

    @media (max-width: 576px) {
      .hero {
        min-height: auto;
        padding-top: 4.5rem;
        padding-bottom: 1.5rem;
        overflow: visible !important;
      }

      .hero-inner {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding-inline: 1rem !important;
      }

      .hero-copy,
      .hero-copy p,
      .hero-chip-row,
      .hero-actions,
      .hero-stat-row {
        text-align: left;
        justify-content: flex-start;
      }

      .hero-media {
        width: 100% !important;
        margin-top: 1.25rem !important;
      }

      .hero-swiper-shell {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border-radius: 20px !important;
        background: none !important;
        box-shadow: var(--nn-shadow-lg);
        overflow: hidden !important;
      }

      .heroVideoSwiper {
        height: auto !important;
        display: block !important;
      }

      .hero-video-frame {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 16/9 !important;
      }

      .hero-media-footer {
        margin-top: .75rem !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: .4rem !important;
      }

      .hero-caption {
        text-align: center;
      }

      .hero-media-nav {
        display: flex !important;
      }

      .hero-scroll-hint {
        display: none !important;
      }
    }

    @media (max-width: 768px) {
      .hero {
        overflow: visible !important;
      }

      .hero-inner {
        grid-template-columns: 1fr !important;
        padding-inline: 12px;
      }

      .hero-highlight {
        display: none !important;
      }

      .heroVideoSwiper,
      .heroVideoSwiper .swiper-wrapper,
      .heroVideoSwiper .swiper-slide {
        min-height: 1px !important;
        height: auto !important;
        visibility: visible !important;
        opacity: 1 !important;
      }

      .hero-video-frame video {
        visibility: visible !important;
        opacity: 1 !important;
      }
    }

    /*================ NOTICE CAROUSEL ================*/
    .notice-section {
      color: var(--nn-text);
      padding-top: clamp(3rem, 6vw, 4.5rem);
      padding-bottom: clamp(3rem, 6vw, 4.5rem);
      background: transparent;
    }

    .notice-shell {
      border-radius: 24px;
      background: #ffffff;
      border: 1px solid rgba(12, 17, 54, 0.06);
      padding: 1.1rem .6rem 1.6rem;
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }

    .noticeSwiper .swiper-slide {
      height: auto;
    }

    .nn-notice-card {
      height: 100%;
      background: linear-gradient(145deg, #ffffff 0%, #f7f8ff 100%);
      border-radius: 20px;
      padding: 1.1rem;
      display: grid;
      grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
      gap: 1rem;
      border: 1px solid rgba(12, 17, 54, .06);
      position: relative;
      overflow: hidden;
      color: #22252f;
    }

    @media (max-width:768px) {
      .nn-notice-card {
        grid-template-columns: 1fr;
      }
    }

    .nn-notice-badge {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: .5rem;
      font-size: .8rem;
      margin-bottom: .3rem;
    }

    .nn-notice-badge .tag {
      padding: .2rem .55rem;
      border-radius: 999px;
      background: rgba(var(--nn-accent-rgb), 0.10);
      border: 1px solid rgba(var(--nn-accent-rgb), 0.30);
      color: #22252f;
    }

    .nn-notice-badge .date {
      opacity: .8;
      color: var(--nn-muted);
    }

    .nn-notice-title {
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: .2rem;
      color: #22252f;
    }

    .nn-notice-text {
      font-size: .9rem;
      color: var(--nn-muted);
      margin-bottom: .6rem;
    }

    .nn-notice-meta {
      font-size: .82rem;
      display: flex;
      flex-wrap: wrap;
      gap: .5rem .75rem;
      align-items: center;
      color: #4a4f63;
      justify-content: space-between;
    }

    .nn-notice-link {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      padding: .4rem .9rem;
      border-radius: 999px;
      font-weight: 600;
      font-size: .82rem;
      background: linear-gradient(90deg, var(--nn-accent), var(--nn-pink));
      color: #fff !important;
      box-shadow: 0 10px 26px rgba(15, 23, 42, .25);
      transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
    }

    .nn-notice-link i {
      font-size: .75rem;
    }

    .nn-notice-link:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
      box-shadow: 0 14px 32px rgba(15, 23, 42, .28);
    }

    .nn-notice-media {
      margin: 0;
      border-radius: 16px;
      overflow: hidden;
      background: #000;
      position: relative;
    }

    .nn-notice-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: .96;
    }

    .notice-nav {
      position: relative;
      z-index: 20;
    }

    .notice-nav .btn {
      border-radius: 999px;
      border: 1px solid rgba(12, 17, 54, .15);
      background: #ffffff;
      color: #3c3f52;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
      padding: 0;
    }

    .noticeSwiper .swiper-pagination-bullet {
      background: rgba(15, 23, 42, 0.30);
      opacity: 1;
    }

    .noticeSwiper .swiper-pagination-bullet-active {
      background: var(--nn-accent);
    }

    @media (max-width: 767.98px) {
      .notice-section .section-head {
        margin-bottom: .75rem;
      }

      .notice-nav {
        margin-top: .75rem;
        align-self: center;
      }

      .nn-notice-card {
        padding: .9rem .9rem 1rem;
      }

      .nn-notice-title {
        font-size: 1rem;
      }

      .nn-notice-text {
        font-size: .88rem;
      }
    }

    @media (max-width:576px) {
      .nn-notice-meta {
        flex-direction: column;
        align-items: flex-start;
      }

      .nn-notice-link {
        width: 100%;
        justify-content: center;
        text-align: center;
      }

      .notice-shell {
        padding-left: .75rem !important;
        padding-right: .75rem !important;
      }
    }

    .swiper {
      height: auto;
    }

    .swiper-wrapper {
      height: auto;
    }

    .swiper-slide {
      height: auto;
    }

    /* === Full-width feature cards === */
    .feature-fullbleed {
      background: linear-gradient(180deg, #ffffff 0%, #fafaff 100%);
      padding: var(--section-pad-y) 0;
    }

    .feature-row {
      row-gap: 1.2rem;
    }

    .feature-col {
      padding: 2.2rem 1rem 1rem;
    }

    .feature-card4 {
      position: relative;
      background: var(--nn-card);
      border: 1px solid rgba(12, 17, 54, .06);
      border-radius: 18px;
      padding: 2.9rem 1.25rem 1.4rem;
      text-align: center;
      box-shadow: var(--nn-shadow);
      height: 100%;
      transition: transform .25s ease, box-shadow .25s ease;
    }

    .feature-card4:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 48px rgba(16, 21, 60, .18);
    }

    .feature-card4 .icon-chip {
      position: absolute;
      top: 0;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 64px;
      height: 64px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      color: #fff;
      font-size: 1.25rem;
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2));
      box-shadow: 0 10px 22px rgba(var(--nn-accent-rgb), .35);
    }

    .feature-card4 h5 {
      font-weight: 800;
      letter-spacing: -.2px;
      margin: .2rem 0 .15rem;
    }

    .feature-card4 .rule {
      height: 2px;
      width: 64px;
      border-radius: 999px;
      background: linear-gradient(90deg, rgba(var(--nn-accent-rgb), .35), rgba(var(--nn-accent-rgb), .12));
      margin: .55rem auto 1rem;
    }

    .feature-card4 .body {
      color: var(--nn-muted);
      line-height: 1.7;
      font-size: .95rem;
    }

    /*================ WHY CHOOSE ================*/
    #whychoose {
      position: relative;
      overflow: hidden
    }

    #whychoose .blob {
      position: absolute;
      inset: auto auto -40% -20%;
      width: 820px;
      height: 820px;
      filter: blur(70px);
      background: radial-gradient(closest-side, rgba(var(--nn-accent-rgb), .2), transparent 70%);
      pointer-events: none;
    }

    .feature-card {
      background: var(--nn-card);
      border-radius: 18px;
      padding: 1.4rem;
      box-shadow: var(--nn-shadow);
      text-align: center;
    }

    .icon-wrap {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      margin: 0 auto .6rem;
      color: #fff;
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2));
      box-shadow: 0 6px 24px rgba(var(--nn-accent-rgb), .35)
    }

    .welcome-card {
      background: linear-gradient(135deg, #ffffff 0%, #f4f5ff 100%);
      border-left: 6px solid var(--nn-accent);
      padding: 2rem;
      border-radius: 18px;
      box-shadow: var(--nn-shadow);
    }

    /* Justify only the body text, keep headings/buttons normal */
    .welcome-card p {
      text-align: justify;
    }


    .btn-readmore {
      background: var(--nn-pink);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: .65rem 1.3rem;
      font-weight: 700;
      box-shadow: 0 10px 24px rgba(var(--nn-pink-rgb), .25);
    }

    .btn-readmore:hover {
      filter: brightness(1.05)
    }

    /* ================== SERVICES (playful, picture-first) ================== */
    .nn-service-card {
      position: relative;
      border-radius: 22px;
      background: rgba(255, 255, 255, .72);
      border: 1px solid rgba(0, 0, 0, .06);
      box-shadow: 0 16px 40px rgba(0, 0, 0, .10);
      overflow: hidden;
      transition: transform .22s ease, box-shadow .22s ease;
      backdrop-filter: blur(10px);
    }

    .nn-service-card:hover {
      transform: translateY(-6px) rotate(-0.3deg);
      box-shadow: 0 22px 55px rgba(0, 0, 0, .16);
    }

    .nn-service-media {
      position: relative;
      aspect-ratio: 16/10;
      /* makes the image big and consistent */
      overflow: hidden;
      background: #f2f2f2;
    }

    .nn-service-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.02);
      transition: transform .35s ease;
      display: block;
    }

    .nn-service-card:hover .nn-service-media img {
      transform: scale(1.08);
    }

    /* cute soft overlay for readability (optional) */
    .nn-service-media::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 0, 0, .10), rgba(0, 0, 0, 0));
      pointer-events: none;
    }

    /* sticker label */
    .nn-service-sticker {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 7px 12px;
      font-size: .78rem;
      font-weight: 800;
      color: #1b1b1b;
      border-radius: 999px;
      background: rgba(255, 255, 255, .88);
      border: 1px solid rgba(0, 0, 0, .08);
      box-shadow: 0 10px 22px rgba(0, 0, 0, .12);
      transform: rotate(-4deg);
      user-select: none;
    }

    /* bottom content */
    .nn-service-body {
      padding: 14px 16px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .nn-service-title {
      margin: 0;
      font-weight: 800;
      font-size: 1.02rem;
      line-height: 1.2;
      letter-spacing: .2px;
    }

    /* playful button */
    .nn-service-card .nn-btn-learn {
      border: 0;
      padding: 10px 14px;
      border-radius: 999px;
      font-weight: 800;
      color: #fff;
      background: linear-gradient(90deg, var(--nn-primary), #ff9a7f);
      box-shadow: 0 12px 22px rgba(241, 114, 82, .28);
      transition: transform .18s ease, filter .18s ease;
      white-space: nowrap;
    }

    .nn-service-card .nn-btn-learn:hover {
      transform: translateY(-2px);
      filter: brightness(1.03);
    }

    .nn-service-card .nn-btn-learn:active {
      transform: translateY(0);
    }

    /* mobile: stack title + button */
    @media (max-width: 575.98px) {
      .nn-service-body {
        flex-direction: column;
        align-items: flex-start;
      }

      .nn-service-card .nn-btn-learn {
        width: 100%;
        text-align: center;
      }
    }

    /*================ GLASS MODAL (shared) =================*/
    .nn-glass-modal {
      position: fixed;
      inset: 0;
      display: none;
      justify-content: center;
      align-items: center;
      background: rgba(11, 11, 13, .64);
      backdrop-filter: blur(12px);
      z-index: 9999;
    }

    .nn-glass-modal.show {
      display: flex
    }

    .nn-glass-content {
      width: min(720px, 92vw);
      max-height: min(78vh, 820px);
      background: rgba(255, 255, 255, .12);
      border: 1px solid rgba(255, 255, 255, .22);
      border-radius: 20px;
      padding: 2rem;
      color: #fff;
      box-shadow: 0 0 38px rgba(var(--nn-accent-rgb), .32);
    }

    .nn-glass-content h3 {
      background: linear-gradient(90deg, #dfe4ff, #f0e9ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800;
    }

    .nn-modal-body {
      max-height: calc(78vh - 140px);
      overflow: auto
    }

    .nn-modal-body p,
    .nn-modal-body li {
      color: #eef2ff
    }

    .nn-close {
      position: absolute;
      top: 14px;
      right: 18px;
      background: transparent;
      border: none;
      color: #fff;
      font-size: 1.5rem;
      opacity: .9;
    }

    /*================ TAKE TOUR =================*/
    #tour {
      background: linear-gradient(180deg, #ffffff 0%, #f6f7ff 100%);
    }

    .nn-tour-card {
      position: relative;
      border-radius: 24px;
      padding: clamp(1.8rem, 5vw, 3rem);
      background:
        radial-gradient(120% 150% at 0% 0%, rgba(var(--nn-accent-rgb), .20), transparent 65%),
        radial-gradient(120% 150% at 100% 0%, rgba(var(--nn-pink-rgb), .16), transparent 65%),
        linear-gradient(135deg, #0f1018, #17192b);
      color: #fff;
      box-shadow: var(--nn-shadow-lg);
      overflow: hidden;
    }

    .nn-tour-card::after {
      content: "";
      position: absolute;
      inset: auto -20% -40% auto;
      width: 480px;
      height: 480px;
      background: radial-gradient(closest-side, rgba(255, 255, 255, .12), transparent 70%);
      opacity: .6;
      filter: blur(40px);
      pointer-events: none;
    }

    .nn-tour-kicker {
      font-size: .8rem;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .72);
    }

    .nn-tour-title {
      font-weight: 800;
      letter-spacing: -.02em;
      margin: 0;
      background: linear-gradient(90deg, #ffe7dc, #fff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .nn-tour-sub {
      color: #e6e9ff;
      opacity: .9;
    }

    .nn-tour-bullets {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: .35rem;
      color: #ccd2ff;
      font-size: .9rem;
    }

    .nn-tour-bullets li i {
      color: var(--nn-primary-alt);
      margin-right: .35rem;
    }

    /* Carousel shell */
    .nn-tour-carousel {
      position: relative;
      border-radius: 20px;
      padding: 10px;
      background: linear-gradient(180deg, rgba(15, 15, 25, .82), rgba(10, 10, 18, .96));
      box-shadow: 0 18px 40px rgba(0, 0, 0, .6);
    }

    /* Fixed viewport height for ALL slides */
    .nnTourBannerSwiper {
      width: 100%;
      height: clamp(260px, 32vw, 420px);
    }

    .nnTourBannerSwiper .swiper-wrapper {
      height: 100%;
    }

    .nnTourBannerSwiper .swiper-slide {
      position: relative;
      height: 100%;
      border-radius: 16px;
      overflow: hidden;
      background: #05060b;
      box-shadow: 0 16px 38px rgba(16, 21, 60, .35);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .nn-album-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }


    .nnTourBannerSwiper .swiper-slide.swiper-slide-active .nn-album-img {
      animation: none;
      transform: none;
    }

    .nn-album-overlay {
      position: absolute;
      inset: auto 0 0 0;
      display: flex;
      align-items: center;
      gap: .5rem;
      padding: .55rem .7rem;
      background: linear-gradient(180deg, rgba(0, 0, 0, .05), rgba(0, 0, 0, .65));
      color: #fff;
      font-size: .9rem;
    }

    .nn-album-caption {
      font-weight: 700;
      text-shadow: 0 2px 8px rgba(0, 0, 0, .45);
    }

    .nn-album-btn {
      margin-left: auto;
      background: rgba(0, 0, 0, .45);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, .45);
      border-radius: 999px;
      padding: .25rem .65rem;
      backdrop-filter: blur(4px);
    }

    .nnTourBannerSwiper .swiper-pagination {
      bottom: 10px;
    }

    .nnTourBannerSwiper .swiper-pagination-bullet {
      background: rgba(255, 255, 255, .55);
      opacity: 1;
    }

    .nnTourBannerSwiper .swiper-pagination-bullet-active {
      background: #fff;
    }

    @media (max-width: 991.98px) {
      .nn-tour-card {
        padding: 1.6rem;
      }
    }

    @media (max-width: 767.98px) {
      .nn-tour-card {
        padding: 1.3rem 1.2rem 1.5rem;
        border-radius: 20px;
      }

      .nn-tour-carousel {
        margin-top: .4rem;
      }
    }

    /*================ UTILITIES =================*/
    .lead-muted {
      color: #8a8fa0
    }

    :focus-visible {
      outline: 3px solid var(--nn-accent);
      outline-offset: 2px;
      border-radius: 8px;
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        animation: none !important;
        transition: none !important
      }
    }

    @media (max-width:576px) {
      .nn-video-card {
        height: auto;
        min-height: 220px;
      }

      .nn-video-card video {
        height: 100%;
      }

      .nn-overlay {
        padding: 1rem;
        gap: .5rem;
      }

      .nn-overlay h5 {
        font-size: 1rem;
      }

      .nn-overlay .d-flex.gap-2 {
        flex-wrap: wrap;
      }

      .nn-btn-learn,
      .nn-btn-play {
        flex: 1 1 auto;
        min-width: 120px;
        justify-content: center;
      }
    }

    /* ================= TEAM (Compact Vertical Cards) ======== */
    #team {
      background: #fff
    }

    .nnTeamSwiper--minimal {
      padding: 4px
    }

    .nnTeamSwiper--minimal .swiper-slide {
      height: auto
    }

    .nn-team-min {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: .7rem;
      background: #fff;
      border: 1px solid rgba(12, 17, 54, .08);
      border-radius: 18px;
      padding: 1rem 1rem 1.1rem;
      height: 100%;
      box-shadow: 0 4px 16px rgba(16, 21, 60, .06);
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
      overflow: hidden;
    }

    .nn-team-min::before {
      content: "";
      position: absolute;
      inset: -40% -40% auto auto;
      height: 140px;
      width: 140px;
      background: radial-gradient(closest-side, rgba(var(--nn-accent-rgb), .18), transparent 70%);
      filter: blur(18px);
      pointer-events: none;
    }

    .nn-team-min:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 28px rgba(16, 21, 60, .14);
      border-color: rgba(12, 17, 54, .16)
    }

    .nn-ava-wrap {
      position: relative;
      width: 112px;
      height: 112px;
      border-radius: 999px;
      padding: 3px;
      background: conic-gradient(from 210deg at 50% 50%, var(--nn-accent), var(--nn-pink), var(--nn-accent));
      box-shadow: 0 8px 28px rgba(var(--nn-accent-rgb), .25);
    }

    .nn-ava-wrap::after {
      content: "";
      position: absolute;
      inset: 6px;
      border-radius: inherit;
      box-shadow: inset 0 0 0 1px rgba(12, 17, 54, .06);
    }

    .nn-avatar {
      width: 100%;
      height: 100%;
      border-radius: inherit;
      object-fit: cover;
      object-position: center;
      display: block;
      background: #f4f6ff;
    }

    .nn-avatar--top {
      object-position: center top;
    }

    .nn-info {
      min-width: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: .35rem;
      text-align: center;
    }

    .nn-name {
      font-weight: 800;
      margin: 0;
      line-height: 1.1;
      letter-spacing: -.2px;
      font-size: 1rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 14rem;
    }

    .nn-role {
      display: inline-block;
      padding: .28rem .70rem;
      font-size: .86rem;
      line-height: 1.2;
      text-align: center;
      color: #4a4f63;
      background: linear-gradient(180deg, #ffffff, #f7f8ff);
      border: 1px solid rgba(12, 17, 54, .10);
      border-radius: 999px;
      max-width: 100%;
      white-space: normal;
      word-break: break-word;
      overflow-wrap: anywhere;
      min-height: calc(2 * 1.2em + .56rem);
    }

    .nn-actions {
      display: flex;
      gap: .4rem;
      flex-wrap: wrap;
      justify-content: center
    }

    .btn-chip {
      --pad-y: .34rem;
      --pad-x: .7rem;
      border: 1px solid rgba(12, 17, 54, .10);
      border-radius: 999px;
      padding: var(--pad-y) var(--pad-x);
      line-height: 1;
      font-weight: 700;
      font-size: .84rem;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      background: #fff;
    }

    .btn-chip i {
      font-size: .95em;
      color: var(--nn-accent);
    }

    .btn-chip.book {
      border-color: transparent;
      background: linear-gradient(90deg, var(--nn-accent), var(--nn-accent-2));
      color: #fff;
      box-shadow: 0 8px 22px rgba(var(--nn-accent-rgb), .30)
    }

    .btn-chip.book i {
      color: #fff;
    }

    .btn-chip.ghost {
      background: #fff
    }

    .btn-chip:hover {
      filter: brightness(1.03)
    }

    .team-nav-min .btn {
      border-radius: 999px
    }

    .team-nav-min .btn:active {
      transform: translateY(1px)
    }

    @media (max-width:576px) {
      .nn-ava-wrap {
        width: 96px;
        height: 96px
      }

      .btn-chip span {
        display: none
      }

      .nn-team-min {
        padding-inline: .85rem;
      }

      .nn-name {
        max-width: 11rem;
      }
    }

    @media (max-width: 767.98px) {
      #team .d-flex.align-items-end.justify-content-between.mb-3 {
        flex-direction: column;
        align-items: flex-start;
        row-gap: .75rem;
      }

      #team .section-head {
        margin-bottom: 0 !important;
      }

      .team-nav-min {
        align-self: flex-end;
      }
    }

    /* ===== Swiper layout safety ===== */
    .swiper {
      position: relative;
      overflow: hidden;
      width: 100%;
      height: auto;
    }

    .swiper-wrapper {
      position: relative;
      width: 100%;
      height: auto;
      display: flex;
      transition-property: transform;
      box-sizing: content-box;
    }

    .swiper-slide {
      flex-shrink: 0;
      width: 100%;
      height: auto;
      position: relative;
      display: block;
    }

    .heroVideoSwiper,
    .heroVideoSwiper .swiper-wrapper,
    .heroVideoSwiper .swiper-slide,
    .noticeSwiper,
    .noticeSwiper .swiper-wrapper,
    .noticeSwiper .swiper-slide {
      width: 100%;
      height: auto;
    }

    /* Global overflow safety */
    @media (max-width:575.98px) {

      html,
      body {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
      }

      .container,
      .container-fluid,
      .section,
      .hero,
      .notice-section,
      #services,
      #team,
      #tour,
      #nn-footer {
        max-width: 100%;
        overflow-x: hidden;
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
    }

    @media (max-width:768px) {
      .navbar.navbar-dark {
        position: relative !important;
        inset: auto !important;
        width: 100%;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06) !important;
      }

      .hero {
        padding-top: 3.5rem !important;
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

    #whychoose h4 {
      font-weight: 800;
      letter-spacing: -0.02em;
    }

    #welcome h4 {
      font-weight: 800;
      letter-spacing: -0.02em;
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

    /* Fix: tour swiper collapsing */
    .nn-album-frame .swiper.nnTourBannerSwiper {
      height: clamp(220px, 28vw, 340px) !important;
    }

    .nn-album-frame .nnTourBannerSwiper .swiper-wrapper {
      height: 100% !important;
    }

    .nn-album-frame .nnTourBannerSwiper .swiper-slide {
      height: 100% !important;
    }

    /* ===== Unified headline style for sections & cards ===== */
    .section-title,
    .feature-card4 h5,
    .feature-card h6,
    .welcome-card h3 {
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #22252f;
    }

    .nn-edu {
      margin-top: 0.2rem;
      font-size: 0.9rem;
      font-weight: 500;
      color: #333654;
      text-align: center;
    }

    .nn-designation {
      font-size: 0.82rem;
      color: var(--nn-muted);
      text-align: center;
    }


    /* =================== GLOBAL GEOMETRY BACKGROUND (PLAYFUL PREMIUM) =================== */

    /* Ensure body can stack layers */
    body {
      position: relative;
    }

    /* Geometry layer (does NOT affect layout) */
    .nn-geo {
      position: fixed;
      inset: 0;
      z-index: 0;
      /* behind your content */
      pointer-events: none;
      overflow: hidden;
      isolation: isolate;
    }

    /* Soft child-like wash (brand colors) */
    .nn-geo-wash {
      position: absolute;
      inset: -14%;
      background:
        radial-gradient(950px 680px at 12% 8%, rgba(var(--nn-accent-rgb), .22), transparent 62%),
        radial-gradient(920px 660px at 88% 10%, rgba(var(--nn-pink-rgb), .18), transparent 62%),
        radial-gradient(980px 720px at 56% 96%, rgba(var(--nn-accent-rgb), .12), transparent 64%),
        radial-gradient(820px 560px at 6% 92%, rgba(var(--nn-pink-rgb), .12), transparent 66%),
        radial-gradient(520px 420px at 34% 58%, rgba(255, 206, 148, .12), transparent 70%),
        radial-gradient(520px 420px at 70% 54%, rgba(190, 244, 210, .12), transparent 70%);
      filter: blur(10px);
      opacity: .95;
      transform: translateZ(0);
    }

    /* Doodle pattern */
    .nn-geo-pattern {
      position: absolute;
      inset: 0;
      opacity: .45;
      mix-blend-mode: multiply;
      background-repeat: repeat;
      background-size: 240px 240px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cdefs%3E%3Cstyle%3E.a%7Bfill:none;stroke-linecap:round;stroke-linejoin:round;stroke-width:2.4%7D%3C/style%3E%3C/defs%3E%3Cg opacity='.35'%3E%3Ccircle cx='20' cy='28' r='2.6' fill='rgba(241,114,82,0.55)'/%3E%3Ccircle cx='70' cy='60' r='2.6' fill='rgba(60,143,73,0.55)'/%3E%3Ccircle cx='128' cy='26' r='2.6' fill='rgba(241,114,82,0.40)'/%3E%3Ccircle cx='188' cy='70' r='2.6' fill='rgba(60,143,73,0.40)'/%3E%3Ccircle cx='210' cy='40' r='2.6' fill='rgba(241,114,82,0.32)'/%3E%3Ccircle cx='34' cy='200' r='2.6' fill='rgba(60,143,73,0.38)'/%3E%3Ccircle cx='98' cy='182' r='2.6' fill='rgba(241,114,82,0.32)'/%3E%3Ccircle cx='170' cy='206' r='2.6' fill='rgba(60,143,73,0.32)'/%3E%3C/g%3E%3Cpath class='a' stroke='rgba(241,114,82,0.28)' d='M62 98c-10 0-18 8-18 18s8 18 18 18h62c12 0 22-10 22-22s-10-22-22-22c-2 0-4 0-6 1-3-9-12-16-23-16-12 0-22 8-24 19-3-2-6-4-9-4z'/%3E%3Cpath class='a' stroke='rgba(241,114,82,0.42)' d='M120 74l7 15 16 2-12 11 3 16-14-8-14 8 3-16-12-11 16-2z'/%3E%3Cpath class='a' stroke='rgba(60,143,73,0.42)' d='M54 88c-6-8 6-18 14-10 8-8 20 2 14 10-4 6-14 14-14 14S58 94 54 88z'/%3E%3Cg opacity='.85'%3E%3Crect x='168' y='22' width='30' height='30' rx='8' fill='rgba(60,143,73,0.10)' stroke='rgba(60,143,73,0.26)' stroke-width='2'/%3E%3Crect x='22' y='18' width='30' height='30' rx='8' fill='rgba(241,114,82,0.10)' stroke='rgba(241,114,82,0.26)' stroke-width='2'/%3E%3C/g%3E%3Cg class='a' stroke='rgba(60,143,73,0.28)'%3E%3Cpath d='M198 120v16'/%3E%3Cpath d='M190 128h16'/%3E%3Cpath d='M40 150v16'/%3E%3Cpath d='M32 158h16'/%3E%3C/g%3E%3Cg opacity='.6'%3E%3Ccircle cx='188' cy='192' r='13' fill='none' stroke='rgba(241,114,82,0.24)' stroke-width='3'/%3E%3Ccircle cx='188' cy='192' r='4.2' fill='rgba(241,114,82,0.18)'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* Grain */
    .nn-geo-grain {
      position: absolute;
      inset: 0;
      opacity: .10;
      mix-blend-mode: multiply;
      background-image: radial-gradient(circle at 1px 1px, rgba(0, 0, 0, .06) 1px, transparent 0);
      background-size: 10px 10px;
    }

    /* Floating shapes */
    .nn-geo-shape {
      position: absolute;
      display: block;
      width: 240px;
      height: 240px;
      border-radius: 999px;
      background:
        radial-gradient(circle at 30% 30%, rgba(255, 255, 255, .86), rgba(255, 255, 255, .18) 44%, transparent 70%),
        linear-gradient(135deg, rgba(var(--nn-accent-rgb), .22), rgba(var(--nn-pink-rgb), .18));
      border: 1px solid rgba(255, 255, 255, .46);
      box-shadow: 0 28px 80px rgba(16, 21, 60, .10), inset 0 1px 0 rgba(255, 255, 255, .55);
      backdrop-filter: blur(7px);
      -webkit-backdrop-filter: blur(7px);
      opacity: .82;
      transform: translate3d(0, 0, 0);
      animation: nnFloat 10s ease-in-out infinite;
    }

    .nn-geo-shape.s1 {
      top: 6%;
      left: 4%;
      width: 170px;
      height: 170px;
      opacity: .70;
      animation-duration: 11s;
    }

    .nn-geo-shape.s2 {
      top: 14%;
      right: 6%;
      width: 270px;
      height: 270px;
      opacity: .60;
      animation-duration: 13s;
      border-radius: 44px;
    }

    .nn-geo-shape.s3 {
      bottom: 8%;
      left: 6%;
      width: 320px;
      height: 320px;
      opacity: .52;
      animation-duration: 14s;
      border-radius: 56px;
    }

    .nn-geo-shape.s4 {
      bottom: 10%;
      right: 10%;
      width: 210px;
      height: 210px;
      opacity: .60;
      animation-duration: 12s;
    }

    .nn-geo-shape.s5 {
      top: 50%;
      left: 44%;
      width: 150px;
      height: 150px;
      opacity: .26;
      animation-duration: 9s;
      border-radius: 28px;
    }

    .nn-geo-shape.s6 {
      top: 66%;
      right: 40%;
      width: 140px;
      height: 140px;
      opacity: .24;
      animation-duration: 8.5s;
    }

    @keyframes nnFloat {
      0% {
        transform: translate3d(0, 0, 0) rotate(0deg);
      }

      50% {
        transform: translate3d(0, -18px, 0) rotate(2.5deg);
      }

      100% {
        transform: translate3d(0, 0, 0) rotate(0deg);
      }
    }

    /* ✅ Keep content above geometry WITHOUT changing navbar positioning */
    .hero,
    section,
    footer {
      position: relative;
      z-index: 1;
    }

    /* ✅ Navbar: keep it fixed + ensure background is visible */
    .navbar.navbar-dark {
      position: fixed !important;
      inset: 0 0 auto 0;
      z-index: 1000 !important;
      background: linear-gradient(180deg, #ffffff 0%, #f7f8ff 100%) !important;
      backdrop-filter: blur(12px);
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }

    /* ✅ Remove opaque section backgrounds (so geometry shows everywhere) */
    .feature-fullbleed,
    #services,
    #tour,
    #team,
    .section,
    .notice-section {
      background: transparent !important;
    }

    /* ✅ Keep ONLY hero video area opaque (no geometry showing on video shell) */
    .hero-video-frame {
      background: #000 !important;
    }

    .hero-swiper-shell {
      background: linear-gradient(180deg, #ffffff 0%, #f7f8ff 100%) !important;
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
      .nn-geo-shape {
        animation: none !important;
      }
    }

    /* =================== /GLOBAL GEOMETRY BACKGROUND (PLAYFUL PREMIUM) =================== */
    /* Tone down pattern a bit so text stays readable */
    .nn-geo-pattern {
      opacity: .18;
      /* was .45 (too strong) */
      mix-blend-mode: normal;
      /* was multiply */
      filter: blur(.2px);
    }

    .nn-geo-wash {
      opacity: .78;
      /* was .95 (too strong) */
      filter: blur(12px);
    }

    .nn-geo-grain {
      opacity: .06;
      /* was .10 */
    }

    /* ===== FIX: team modal close button not clickable ===== */
    #teamVideoModal .modal-header {
      position: relative !important;
      z-index: 20 !important;
    }

    #teamVideoModal .btn-close {
      position: relative !important;
      z-index: 25 !important;
      pointer-events: auto !important;
    }

    /* If you have any overlay layers / pseudo elements, don't let them steal clicks */
    #teamVideoModal .modal-content::before,
    #teamVideoModal .modal-content::after {
      pointer-events: none !important;
    }

    /* Make sure the modal itself can receive clicks */
    #teamVideoModal,
    #teamVideoModal .modal-dialog,
    #teamVideoModal .modal-content {
      pointer-events: auto !important;
    }
  </style>
</head>

<body>

  <div class="nn-geo" aria-hidden="true">
    <div class="nn-geo-wash"></div>
    <div class="nn-geo-pattern"></div>
    <div class="nn-geo-grain"></div>
    <span class="nn-geo-shape s1"></span>
    <span class="nn-geo-shape s2"></span>
    <span class="nn-geo-shape s3"></span>
    <span class="nn-geo-shape s4"></span>
    <span class="nn-geo-shape s5"></span>
    <span class="nn-geo-shape s6"></span>
  </div>

  <!-- Skip link -->
  <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 px-3 py-2 bg-white rounded">
    Skip to content
  </a>

  <!-- Navbar -->
  <nav class="navbar navbar-dark navbar-expand-lg py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
        <img src="images/nn55.png" alt="Nurture Nest" style="height:106px;margin-right:10px" loading="lazy"
          decoding="async">
      </a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu"
        aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
          <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
          <li class="nav-item"><a href="#team" class="nav-link">Team</a></li>
          <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-cta" href="login.php">LOGIN</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero: Video teaser carousel + copy -->
  <header class="hero">
    <div id="main" class="container hero-inner" data-aos="fade-up">
      <!-- LEFT: copy -->
      <div class="hero-copy">
        <div class="hero-chip-row">
          <span class="hero-chip"><i class="fa-solid fa-circle-play"></i> Teaser · Nurture Nest</span>
          <span class="hero-chip"><i class="fa-solid fa-child-reaching"></i> Early Intervention Programme</span>
        </div>

        <h1 class="headline display-5 text-gradient">
          Changing Lives Through Early Care Intervention
        </h1>

        <!-- Now showing (synced with current video) -->
        <div class="hero-highlight mt-4">
          <div class="hero-highlight-inner">
            <div class="hh-badge"><i class="fa-solid fa-circle-play"></i></div>
            <div class="hh-body">
              <div class="hh-kicker">Now showing</div>
              <h2 id="heroInfoTitle" class="hh-title">Glimpses of Nurture NEst</h2>
              <p id="heroInfoDesc" class="hh-desc">
                Calming, movement-based activities that help children regulate and get ready to learn.
              </p>
            </div>
          </div>
        </div>

        <div class="hero-actions">
          <a href="#services" class="btn btn-cta">
            <i class="fa-solid fa-calendar-check me-1"></i> Explore Programs
          </a>
          <div class="w-100 text-center mt-2">
            <a href="#tour" class="btn btn-outline-light">
              <i class="fa-solid fa-video me-1"></i> Take a Quick Tour
            </a>
          </div>
        </div>

        <div class="hero-stat-row">
          <div class="hero-stat">
            <div class="hero-stat-label">
              <i class="fa-solid fa-calendar-check"></i>
              <strong>2+ years</strong>
            </div>
            <span class="hero-stat-sub">Clinical experience</span>
          </div>

          <div class="hero-stat">
            <div class="hero-stat-label">
              <i class="fa-solid fa-people-group"></i>
              <strong>Multidisciplinary</strong>
            </div>
            <span class="hero-stat-sub">Psychiatry · OT · SLT · ABA</span>
          </div>
        </div>
      </div>

      <!-- RIGHT: teaser video Swiper -->
      <div class="hero-media">
        <div class="hero-swiper-shell">
          <div class="swiper heroVideoSwiper">
            <div class="swiper-wrapper">

              <!-- Slide 1 -->
              <div class="swiper-slide" data-title="Nurture Nest- At A Glance"
                data-desc="Calming, movement-based activities that help children regulate and get ready to learn.">
                <div class="hero-video-frame">
                  <video autoplay muted loop playsinline preload="metadata" aria-label="Nurture Nest- At A Glance"
                    poster="images/ph/hero-poster.jpg">
                    <source src="images/vdo/BPCL Video.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <div class="hero-video-tag">
                    <!--<span>Inside our sensory gym</span>-->
                    <!--<span class="hero-video-chip"><i class="fa-solid fa-wave-square"></i> Calm &amp; regulate</span>-->
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>

        <div class="hero-media-footer">
          <div class="hero-caption">
            <span class="hero-caption-dot"></span>
            <span id="heroVideoCaption">Early support changes everything.</span>
          </div>
          <div class="hero-media-nav">
            <button class="btn btn-sm" type="button" id="heroPrev" aria-label="Previous teaser">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="btn btn-sm" type="button" id="heroNext" aria-label="Next teaser">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <button class="hero-scroll-hint" type="button">
      Scroll to notices <i class="fa-solid fa-arrow-down-long"></i>
    </button>
  </header>



  <!-- FULL-WIDTH VALUES / FEATURES -->
  <section id="about" class="feature-fullbleed py-4">
    <div class="container-fluid px-0">
      <div class="row feature-row">
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-user-doctor"></i></div>
            <h5>Certified Therapists</h5>
            <div class="rule"></div>
            <div class="body">Led by a Behaviour Analyst with 6+ years’ USA experience. Our OT and Speech therapists
              are internationally trained and certified.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></div>
            <h5>Special Educators</h5>
            <div class="rule"></div>
            <div class="body">Individualized instruction and behaviour support with families. Educators design IEPs, use
              assistive tech, and track measurable progress.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-children"></i></div>
            <h5>Early Intervention Program</h5>
            <div class="rule"></div>
            <div class="body">5-day program for ages 2.5–6 combining SLT, OT, and Behaviour Therapy (ABA Based).
              Includes pre-school
              activities plus monthly psych & nutrition consults.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-chalkboard-user"></i></div>
            <h5>Training & Workshops</h5>
            <div class="rule"></div>
            <div class="body">Regular sessions for parents and staff to understand behaviour and triggers. Practical
              skill-teaching workshops are available on request.</div>
          </article>
        </div>
      </div>
    </div>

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
                  <p class="sub mt-1 mb-0 text-center">Inclusive of therapy, consultation, and support services under
                    one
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
                Nurture Nest is the child care unit of Bangladesh Psychiatric Care Limited, the first consultation
                center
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
                developmental therapies, psychotherapy, medical consultations, parent training, and even training for
                your
                child's
                caregiver—all in one location—eliminating the need to visit multiple centers for your child.
              </p>

              <!--<p>-->
              <!--  We place emphasis on evidence-based ABA therapy to manage behavioral problems, and to improve-->
              <!--  communication,-->
              <!--  social, and learning skills of children with autism. Our lead Behaviour Analyst has been working in UK-->
              <!--  educational-->
              <!--  authorities, NHS, ABA schools and other PBS organisations in UK and Ireland for the last 25 years with-->
              <!--  vast-->
              <!--  experience in the field. Our professional team offers personalized ABA training in 1:1 and group settings-->
              <!--  and-->
              <!--  supports individuals in acquiring functional skills, overcoming challenging behaviours, and fostering-->
              <!--  social-->
              <!--  interactions.-->
              <!--</p>-->

              <p>
                Our occupational and speech therapists have vast experience and have attained internationally certified
                professional training in their respective field.
              </p>

              <p>
                We believe that every child is a unique individual with different strengths and abilities, therefore we
                tailor our
                education programs to each individual child to provide significant learning opportunities and benefits
                for
                him or
                her. With the right learning opportunities and recovery programmes, we can maximise your child's
                potential.
              </p>

              <p>
                We work closely with you — the parents — to ensure we give you and your children the best possible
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

            <!-- 1 – Dr. Samina Haque (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[
            {"src":"images/intro/samina.mp4","title":"Meet Dr. samina","desc":"Consultant of BPCL & Nurture Nest .","thumb":"images/s-removebg-preview.png"},
          ]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar" src="images/s-removebg-preview.png" alt="Dr. Samina Haque">
                </div>
                <div class="nn-info">
                  <h6 class="nn-name">Dr. Samina Haque</h6>
                  <div class="nn-edu">MBBS, MD (Children and Adolescent Psychiatry)</div>
                  <div class="nn-role">Consultant, BPCL & Nurture Nest</div>
                </div>
                <div class="nn-actions">
                  <a class="btn btn-chip book"
                    href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030110"
                    target="_blank" rel="noopener">
                    <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                  </a>
                  <button class="btn btn-chip ghost watch" type="button">
                    <i class="fa-solid fa-play"></i><span>Video</span>
                  </button>
                </div>
              </article>
            </div>

            <!-- 1 – Dr. FAHMIDA FERDOUS (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[
            {"src":"images/intro/ferdous.mp4","title":"Meet Dr. Fahmida Ferdous","desc":"Clinical Lead & Consultant Nurture Nest .","thumb":"images/fferdous.jpeg"},
          ]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar" src="images/fferdous.jpeg" alt="Dr. Fahmida Ferdous">
                </div>
                <div class="nn-info">
                  <h6 class="nn-name">Dr. Fahmida Ferdous</h6>
                  <div class="nn-edu">MBBS, MD (Child and Adolescent Psychiatry),BMU</div>
                  <div class="nn-role">Clinical Lead & Consultant</div>
                </div>
                <div class="nn-actions">
                  <a class="btn btn-chip book"
                    href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR260041172"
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
            {"src":"images/intro/sonia.mp4","title":"Meet Ms. Sonia","desc":"Special Education In-Charge sharing her classroom philosophy.","thumb":"images/AK03.jpg"},
            {"src":"images/intro/sonia1.mp4","title":"Inside the Classroom","desc":"How she structures small-group and 1:1 sessions.","thumb":"images/AK03.jpg"},
            {"src":"assets/video/team/sonia2.mp4","title":"Working with Families","desc":"Collaborating with parents for consistent routines.","thumb":"images/AK03.jpg"}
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
                  <!-- Bio button removed safely (no stray </button>) -->
                </div>
              </article>
            </div>

            <!-- 3 – Tajrian (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[
            {"src":"images/intro/tajrian.mp4","title":"Meet Tajrian","desc":"Special Educator focusing on early learning and school readiness.","thumb":"images/AK07.jpg"},
            {"src":"assets/video/team/tajrian.mp4","title":"Group Activities","desc":"How group tasks are used to build social skills.","thumb":"images/AK07.jpg"},
            {"src":"assets/video/team/tajrian.mp4","title":"Working on Attention","desc":"Strategies to support attention and participation.","thumb":"images/AK07.jpg"}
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
                  <!-- <div class="nn-designation">Special Educator</div> -->
                  <div class="nn-role">Special Educator</div>
                </div>
                <div class="nn-actions">
                  <button class="btn btn-chip ghost watch" type="button">
                    <i class="fa-solid fa-play"></i><span>Video</span>
                  </button>
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="farhana_c"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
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
                  <!-- <div class="nn-designation">Pediatric Occupational Therapist</div> -->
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
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="tahmina"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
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
                  <!-- <div class="nn-designation">Occupational &amp; Speech Therapist</div> -->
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
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="mouly"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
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
                  <div class="nn-edu">
                    B.Sc &amp; M.Sc in Child Development &amp; Social Relationship<br>
                    RBT Training · Course on Learning Disability · Certification in Challenging Behaviour Management
                  </div>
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

                  <!-- Optional Bio button (uncomment if you want it back)
      <button class="btn btn-chip ghost bio" type="button" data-bio="peu">
        <i class="fa-regular fa-id-card"></i><span>Bio</span>
      </button>
      -->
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
                  <!-- <div class="nn-designation">Behaviour Therapist</div> -->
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
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="rahima"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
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
                  <!-- <div class="nn-designation">Audiologist &amp; SLT</div> -->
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
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="mamun"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
                  </button>
                </div>
              </article>
            </div>

            <!-- 9 – Shihab (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[
                   {
                     "src": "images/intro/shihab.mp4",
                     "title": "Meet Shihab Uddin",
                     "desc": "Audiologist & SLT supporting hearing and communication.",
                     "thumb": "images/shihab1.png"
                   },
                   {
                     "src": "assets/video/team/shihab.mp4",
                     "title": "Speech & Language Goals",
                     "desc": "Building vocabulary, clarity and understanding.",
                     "thumb": "images/shihab1.png"
                   },
                   {
                     "src": "assets/video/team/shihab.mp4",
                     "title": "Hearing & Assessment",
                     "desc": "Hearing assessment and early intervention support.",
                     "thumb": "images/shihab1.png"
                   }
                 ]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar" src="images/shihab1.png" alt="Shihab Ussin Waresi">
                </div>
                <div class="nn-info">
                  <h6 class="nn-name">Shihab Uddin Waresi</h6>
                  <div class="nn-edu">BSc. in Speech and Language Therapy</div>
                  <!-- <div class="nn-designation">Speech &amp; Lanuguage Therapist</div> -->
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
                  <!-- <button class="btn btn-chip ghost bio" type="button" data-bio="mamun"> -->
                  <!-- <i class="fa-regular fa-id-card"></i><span>Bio</span> -->
                  </button>
                </div>
              </article>
            </div>

            <!-- 9 – Ayesha Akter Lia (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar" src="images/lia.jpg" alt="Ayesha Akter Lia">
                </div>
                <div class="nn-info">
                  <h6 class="nn-name">Ayesha Akter Lia</h6>
                  <div class="nn-edu">BSSLT,DU-CRP,MNFS-UniSA,Oral Placement Therapy(L1&L2)</div>
                  <div class="nn-role">Consultant, Speech & Language Therapist</div>
                </div>
                <div class="nn-actions">
                  <a class="btn btn-chip book"
                    href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR260041902"
                    target="_blank" rel="noopener">
                    <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                  </a>
                  <button class="btn btn-chip ghost watch" type="button">
                    <i class="fa-solid fa-play"></i><span>Video</span>
                  </button>
                </div>
              </article>
            </div>

            <!-- 10 – Aminul (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar nn-avatar--top" src="images/aminul.jpeg" alt="Md. Aminul Haque">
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


            <!-- 11 – Mahabubur Rahman (MULTI VIDEO) -->
            <div class="swiper-slide">
              <article class="nn-team-min" data-videos='[]'>
                <div class="nn-ava-wrap">
                  <img class="nn-avatar" src="images/mahbubur.jpeg" alt="Mahabubur Rahman">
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


            <div class="swiper-pagination d-sm-none"></div>
          </div>
        </div>
    </section>
    <!-- ================= SERVICES (Picture-first, playful) ================= -->
    <section id="services" class="section position-relative">
      <div class="container">

        <!-- Section heading -->
        <div class="text-center mb-5 section-head mx-auto">
          <h2 class="mb-2">
            Our
            <span style="background:linear-gradient(90deg,var(--nn-primary),var(--nn-primary-alt));
                 -webkit-background-clip:text;
                 -webkit-text-fill-color:transparent">
              Services
            </span>
          </h2>
          <p class="lead-muted mx-auto" style="max-width:760px">
            Each therapy service is designed to help your child grow — emotionally,
            socially, and developmentally. Click <strong>Learn More</strong> to explore.
          </p>
        </div>

        <!-- Services grid -->
        <div class="row g-4 justify-content-center">

          <!-- Assessment -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Assessment">
              <div class="nn-service-media">
                <img src="images/ph/plan.jpg" alt="Assessment" loading="lazy">
                <span class="nn-service-sticker">Start Here</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Assessment</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Early Intervention Program -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Early Intervention Program (EIP)">
              <div class="nn-service-media">
                <img src="images/ph/EIp3.jpg" alt="Early Intervention Program" loading="lazy">
                <span class="nn-service-sticker">5 Days / Week</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Early Intervention Program (EIP)</h5>
                <a href="neip" class="nn-btn-learn">Learn More</a>
              </div>
            </article>
          </div>

          <!-- Speech-Language Therapy -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Speech-Language Therapy">
              <div class="nn-service-media">
                <img src="images/ph/aca.jpg" alt="Speech Language Therapy" loading="lazy">
                <span class="nn-service-sticker">SLT</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Speech-Language Therapy</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Psychometric Testing -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Psychometric Testing">
              <div class="nn-service-media">
                <img src="images/ph/psy.jpg" alt="Psychometric Testing" loading="lazy">
                <span class="nn-service-sticker">Testing</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Psychometric Testing</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- ABA Therapy -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Applied Behavior Analysis (ABA)">
              <div class="nn-service-media">
                <img src="images/ph/aba1.jpeg" alt="ABA Therapy" loading="lazy">
                <span class="nn-service-sticker">ABA</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Applied Behavior Analysis (ABA)</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Occupational Therapy -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Occupational Therapy (OT)">
              <div class="nn-service-media">
                <img src="images/ph/ot.jpeg" alt="Occupational Therapy" loading="lazy">
                <span class="nn-service-sticker">OT</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Occupational Therapy (OT)</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Music & Art Therapy -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Music and Art Therapy">
              <div class="nn-service-media">
                <img src="images/ph/music.jpeg" alt="Music and Art Therapy" loading="lazy">
                <span class="nn-service-sticker">Creative</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Music &amp; Art Therapy</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Daycare & After School -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Daycare and After-School Care">
              <div class="nn-service-media">
                <img src="images/ph/care.jpeg" alt="Daycare and After School Care" loading="lazy">
                <span class="nn-service-sticker">Care</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Daycare &amp; After-School Care</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
          </div>

          <!-- Weekend Fun -->
          <div class="col-md-6 col-lg-4">
            <article class="nn-service-card" data-title="Weekend Fun Activities">
              <div class="nn-service-media">
                <img src="images/ph/week.jpeg" alt="Weekend Fun Activities" loading="lazy">
                <span class="nn-service-sticker">Fun!</span>
              </div>
              <div class="nn-service-body">
                <h5 class="nn-service-title">Weekend Fun Activities</h5>
                <button class="nn-btn-learn" type="button">Learn More</button>
              </div>
            </article>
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
    </div>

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
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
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
                      // DB stores e.g. "assets/img/notice/notice_1764....png"
                      // This becomes "/assets/img/notice/notice_1764....png"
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

                    <!--<div class="swiper-slide" data-caption="Speech Room">-->
                    <!--  <img class="nn-album-img" src="images/ph/152A4391.jpg" alt="Speech and language therapy room"-->
                    <!--    loading="lazy">-->
                    <!--  <div class="nn-album-overlay">-->
                    <!--    <div class="nn-album-caption">Speech Room</div>-->
                    <!--    <button class="nn-album-btn" type="button"><i class="fa-solid fa-expand"></i></button>-->
                    <!--  </div>-->
                    <!--</div>-->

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
              <img src="images/nn55.png" alt="Nurture Nest logo">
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
                <div><a href="mailto:bdpsycare@gmail.com">bdpsycare@gmail.com</a></div>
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
        navbar.classList.toggle("scrolled", window.scrollY > 12);
      });

      // Back to top
      const toTop = document.getElementById('toTop');
      toTop.querySelector('button').addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
      window.addEventListener('scroll', () => {
        toTop.classList.toggle('show', window.scrollY > 450);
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
      document.getElementById("heroPrev").addEventListener("click", () => heroSwiper.slidePrev());
      document.getElementById("heroNext").addEventListener("click", () => heroSwiper.slideNext());

      const heroInfoTitle = document.getElementById("heroInfoTitle");
      const heroInfoDesc = document.getElementById("heroInfoDesc");
      const heroCaption = document.getElementById("heroVideoCaption");

      function updateHeroInfo() {
        const slide = heroSwiper.slides[heroSwiper.activeIndex];
        const t = slide?.dataset?.title || "Nurture Nest";
        const d = slide?.dataset?.desc || "Early support changes everything.";
        heroInfoTitle.textContent = t;
        heroInfoDesc.textContent = d;
        heroCaption.textContent = d;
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

      /* ============================================================
     UPGRADED: TEAM SWIPER + GLASS MODAL + SERVICES BINDINGS
     - Safe re-init (no double init)
     - One-time event bindings (no duplicate listeners)
     - Delegated click handlers (handles dynamic DOM)
     - Robust Swiper init with observers + update on resize/visibility
     - Glass modal: ESC + click outside + scroll lock + focus restore
     ============================================================ */

      (() => {
        "use strict";

        /* --------------------------
           Small utilities
        -------------------------- */
        const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
        const $ = (sel, root = document) => root.querySelector(sel);

        const bindOnce = (el, type, handler, opts) => {
          if (!el) return;
          const key = `__bound_${type}`;
          // allow multiple handlers per element by storing array
          el[key] = el[key] || new Set();
          if (el[key].has(handler)) return;
          el.addEventListener(type, handler, opts);
          el[key].add(handler);
        };

        /* ============================================================
           1) TEAM SWIPER (minimal) — upgraded init
        ============================================================ */
        const teamEl = document.querySelector(".nnTeamSwiper--minimal");
        let teamMinSwiper = null;

        function initTeamMinSwiper() {
          if (!teamEl || typeof Swiper === "undefined") return;

          // Destroy existing instance (if any)
          if (teamMinSwiper && typeof teamMinSwiper.destroy === "function") {
            teamMinSwiper.destroy(true, true);
            teamMinSwiper = null;
          }

          teamMinSwiper = new Swiper(teamEl, {
            slidesPerView: 2.1,
            spaceBetween: 12,
            speed: 650,
            watchOverflow: true,

            // better stability on dynamic layouts
            resizeObserver: true,
            observer: true,
            observeParents: true,

            // optional nicer behavior
            grabCursor: true,
            centeredSlides: false,

            breakpoints: {
              576: { slidesPerView: 2.5, spaceBetween: 14 },
              768: { slidesPerView: 3.2, spaceBetween: 16 },
              992: { slidesPerView: 4.2, spaceBetween: 18 },
              1200: { slidesPerView: 5, spaceBetween: 18 }
            },

            pagination: {
              el: ".nnTeamSwiper--minimal .swiper-pagination",
              clickable: true
            }
          });

          // Bind nav buttons once (safe)
          bindOnce(document.getElementById("teamPrevMin"), "click", () => teamMinSwiper?.slidePrev());
          bindOnce(document.getElementById("teamNextMin"), "click", () => teamMinSwiper?.slideNext());

          // If section is inside collapses/tabs, update after it becomes visible
          // (harmless if not used)
          setTimeout(() => teamMinSwiper?.update?.(), 60);
        }

        // Init now
        initTeamMinSwiper();

        // Re-init on hard layout changes (orientation / resize)
        bindOnce(window, "resize", () => {
          // update is usually enough; reinit only if needed
          teamMinSwiper?.update?.();
        }, { passive: true });


        /* ============================================================
           2) GLASS MODAL (reusable) — upgraded
        ============================================================ */
        const glassModal = document.getElementById("glassModal");
        const modalTitle = document.getElementById("modalTitle");
        const modalDesc = document.getElementById("modalDesc");
        const glassClose = glassModal?.querySelector(".nn-close");

        let lastActiveEl = null;

        function openGlass(title, html) {
          if (!glassModal || !modalTitle || !modalDesc) return;

          lastActiveEl = document.activeElement;

          modalTitle.textContent = title || "";
          modalDesc.innerHTML = html || "";

          glassModal.classList.add("show");
          glassModal.setAttribute("aria-hidden", "false");

          // lock background scroll
          document.body.style.overflow = "hidden";

          // focus close button for accessibility
          setTimeout(() => glassClose?.focus?.(), 0);
        }

        function closeGlass() {
          if (!glassModal) return;

          glassModal.classList.remove("show");
          glassModal.setAttribute("aria-hidden", "true");

          // unlock scroll
          document.body.style.overflow = "";

          // restore focus
          try { lastActiveEl?.focus?.(); } catch (_) { }
          lastActiveEl = null;
        }

        bindOnce(glassClose, "click", closeGlass);
        bindOnce(glassModal, "click", (e) => {
          if (e.target === glassModal) closeGlass();
        });

        bindOnce(window, "keydown", (e) => {
          if (e.key === "Escape" && glassModal?.classList.contains("show")) closeGlass();
        });

        // Delegated handler for NEW cards: .nn-service-card .nn-btn-learn
        bindOnce(document, "click", (e) => {
          const btn = e.target.closest("#services .nn-service-card .nn-btn-learn");
          if (!btn) return;

          const card = btn.closest(".nn-service-card");
          const title = getServiceTitleFromCard(card);
          openGlass(title, getServiceHtml(title));
        });

        // Delegated handler for legacy cards: .nn-video-card .nn-btn-learn
        bindOnce(document, "click", (e) => {
          const btn = e.target.closest("#services .nn-video-card .nn-btn-learn");
          if (!btn) return;

          const card = btn.closest(".nn-video-card");
          const title = getServiceTitleFromCard(card);
          openGlass(title, getServiceHtml(title));
        });


        /* ============================================================
           4) SERVICES — legacy image-card init (kept for compatibility)
        ============================================================ */
        $$(`#services .nn-video-card[data-media="image"]`).forEach(card => {
          const src = card.dataset.src;
          if (!src) return;
          card.style.setProperty("--card-img", `url("${src}")`);
        });


        /* ============================================================
           5) SERVICES — legacy "Watch" video modal init (if present)
        ============================================================ */
        const videoModalEl = document.getElementById("videoModal");
        const servicePlayer = document.getElementById("serviceVideoPlayer");
        const videoModalTitle = document.getElementById("videoModalTitle");
        const videoModal = (videoModalEl && window.bootstrap)
          ? bootstrap.Modal.getOrCreateInstance(videoModalEl)
          : null;

        // Delegated handler: legacy .nn-btn-play
        bindOnce(document, "click", (e) => {
          const btn = e.target.closest("#services .nn-video-card .nn-btn-play");
          if (!btn) return;

          if (!videoModal || !servicePlayer || !videoModalTitle) return;

          const card = btn.closest(".nn-video-card");
          const src = card?.querySelector("video source")?.getAttribute("src") || "";
          videoModalTitle.textContent = card?.dataset?.title || "Service Video";

          servicePlayer.innerHTML = src ? `<source src="${src}" type="video/mp4">` : "";
          servicePlayer.load();
          servicePlayer.play().catch(() => { });
          videoModal.show();
        });

        bindOnce(videoModalEl, "hidden.bs.modal", () => {
          if (!servicePlayer) return;
          servicePlayer.pause();
          servicePlayer.innerHTML = "";
        });

      })();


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
          const name = card.querySelector(".nn-name")?.textContent || "Therapist";
          openGlass(name, teamBios[key] || "<p>Profile coming soon.</p>");
        });
      });

      // ===================== TEAM YT-STYLE PLAYLIST MODAL =====================
      const teamModalEl = document.getElementById("teamVideoModal");
      const teamModal = new bootstrap.Modal(teamModalEl);
      const teamModalTitle = document.getElementById("teamVideoModalTitle");
      const teamModalSub = document.getElementById("teamVideoModalSubtitle");
      const teamPlayer = document.getElementById("teamVideoPlayer");
      const playlistEl = document.getElementById("teamPlaylist");
      const nowTitleEl = document.getElementById("teamVideoNowTitle");
      const nowDescEl = document.getElementById("teamVideoNowDesc");

      function normalizeTherapistPlaylist(card) {
        // Preferred: data-videos='[{"src":"...mp4","title":"Intro","desc":"...","thumb":"...jpg"}]'
        let vids = [];
        try {
          if (card.dataset.videos) {
            vids = JSON.parse(card.dataset.videos);
          }
        } catch (e) { vids = []; }

        // Backward-compatible: single data-video="...mp4"
        if (!vids.length && card.dataset.video) {
          vids = [{ src: card.dataset.video, title: "Intro Video", desc: "" }];
        }
        return vids;
      }

      function renderPlaylist(videos, activeIndex = 0) {
        playlistEl.innerHTML = "";
        videos.forEach((v, i) => {
          const item = document.createElement("button");
          item.type = "button";
          item.className = "list-group-item list-group-item-action d-flex gap-2 align-items-start bg-black text-white border-0 rounded-2 mb-1";
          item.style.cursor = "pointer";

          const thumbUrl = v.thumb || "assets/img/notice/eip-intake.jpg"; // fallback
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
        if (!v?.src) return;

        teamPlayer.innerHTML = `<source src="${v.src}" type="video/mp4">`;
        teamPlayer.load();
        teamPlayer.play().catch(() => { });

        nowTitleEl.textContent = v.title || "Video";
        nowDescEl.textContent = v.desc || "";

        renderPlaylist(videos, index);
      }

      document.querySelectorAll("#team .btn-chip.watch").forEach(btn => {
        btn.addEventListener("click", () => {
          const card = btn.closest(".nn-team-min");
          const name = card.querySelector(".nn-name")?.textContent || "Therapist";
          const role = card.querySelector(".nn-role")?.textContent || "Playlist";

          const videos = normalizeTherapistPlaylist(card);
          if (!videos.length) {
            openGlass(name, "<p>No videos uploaded yet.</p>");
            return;
          }

          teamModalTitle.textContent = name;
          teamModalSub.textContent = role;

          renderPlaylist(videos, 0);
          playTeamVideo(videos, 0);
          teamModal.show();
        });
      });

      teamModalEl.addEventListener("hidden.bs.modal", () => {
        teamPlayer.pause();
        teamPlayer.innerHTML = "";
        playlistEl.innerHTML = "";
        nowTitleEl.textContent = "—";
        nowDescEl.textContent = "—";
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
      const tourLBClose = tourLB.querySelector(".nn-close");
      let tourLBIndex = 0;

      const tourSlides = Array.from(document.querySelectorAll(".nnTourBannerSwiper .swiper-slide"));
      function openTourLB(idx) {
        tourLBIndex = idx;
        const slide = tourSlides[tourLBIndex];
        tourLBImg.src = slide.querySelector("img")?.src || "";
        tourLBCap.textContent = slide.dataset.caption || "Tour";
        tourLB.classList.add("show");
        tourLB.setAttribute("aria-hidden", "false");
      }
      function closeTourLB() {
        tourLB.classList.remove("show");
        tourLB.setAttribute("aria-hidden", "true");
      }
      function tourLBNext() {
        tourLBIndex = (tourLBIndex + 1) % tourSlides.length;
        openTourLB(tourLBIndex);
      }
      function tourLBPrev() {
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
      tourLBClose.addEventListener("click", closeTourLB);
      tourLB.addEventListener("click", (e) => { if (e.target === tourLB) closeTourLB(); });
      document.getElementById("tourLBNext").addEventListener("click", tourLBNext);
      document.getElementById("tourLBPrev").addEventListener("click", tourLBPrev);

      window.addEventListener("keydown", (e) => {
        if (!tourLB.classList.contains("show")) return;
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

    <script>
      // ===================== GEOMETRY PARALLAX (LIGHT) =====================
      (function () {
        const geo = document.querySelector('.nn-geo');
        if (!geo) return;

        const shapes = geo.querySelectorAll('.nn-geo-shape');
        let ticking = false;

        function onMove(e) {
          if (ticking) return;
          ticking = true;

          requestAnimationFrame(() => {
            const x = (e.clientX / window.innerWidth) - 0.5;
            const y = (e.clientY / window.innerHeight) - 0.5;

            shapes.forEach((el, i) => {
              const depth = (i % 3 + 1) * 6; // 6/12/18
              el.style.transform = `translate3d(${x * depth}px, ${y * depth}px, 0)`;
            });

            ticking = false;
          });
        }

        window.addEventListener('mousemove', onMove, { passive: true });
      })();
    </script>

    <?php include __DIR__ . '/announcement_modal.php'; ?>
</body>

</html>
