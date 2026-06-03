<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nurture Nest | Child Development Centre</title>
  <meta name="theme-color" content="#0b0b0d" />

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

  <style>
    :root {
      /* Brand tokens */
      --nn-dark: #0b0b0d;
      --nn-bg: #fafaff;
      --nn-card: #ffffff;
      --nn-text: #17171b;
      --nn-muted: #6b6f7b;
      --nn-accent: #7c83ff;
      --nn-accent-2: #a8afff;
      --nn-pink: #ff5c8d;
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
      /* navbar height padding */
    }

    * {
      box-sizing: border-box
    }

    html {
      scroll-behavior: smooth
    }

    body {
      margin: 0;
      font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      color: var(--nn-text);
      background: var(--nn-bg);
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
      background: rgba(11, 11, 13, .72);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, .06);
      transition: background .3s ease, border-color .3s ease, box-shadow .3s ease;
    }

    .navbar-dark.scrolled {
      background: rgba(11, 11, 13, .9);
      box-shadow: 0 8px 30px rgba(0, 0, 0, .25);
    }

    .navbar-brand {
      letter-spacing: .2px
    }

    .navbar-dark .nav-link {
      color: #e6e8f0;
      margin: 0 .5rem;
      font-weight: 500;
      opacity: .92
    }

    .navbar-dark .nav-link:hover {
      color: var(--nn-accent)
    }

    .btn-cta {
      background: linear-gradient(90deg, var(--nn-pink), #ff8fb4);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: .48rem 1.15rem;
      font-weight: 700;
      letter-spacing: .2px;
      transition: transform .25s ease, filter .25s ease;
      box-shadow: 0 10px 26px rgba(255, 92, 141, .25);
    }

    .btn-cta:hover {
      transform: translateY(-2px)
    }

    /*================ GENERIC SECTION WRAPPERS (designable) ================*/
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

    /* Utility: flip columns on lg+ */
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
      color: #fff;
      padding-top: 4.5rem;
      padding-bottom: 3rem;
      position: relative;
      overflow: hidden;
      isolation: isolate;
      background:
        radial-gradient(1200px 600px at 80% -10%, rgba(124, 131, 255, .28), transparent 55%),
        radial-gradient(900px 520px at 10% 10%, rgba(255, 92, 141, .22), transparent 45%),
        linear-gradient(180deg, #0b0b0d 0%, #181923 100%);
    }

    .hero:after {
      content: "";
      position: absolute;
      inset: auto -20% -35% -20%;
      height: 60vh;
      filter: blur(70px);
      background: radial-gradient(closest-side, rgba(168, 175, 255, .18), transparent 70%);
      z-index: -1;
    }

    .hero-inner {
      width: 100%;
      display: grid;
      grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.4fr);
      /* text | video */
      gap: clamp(1.5rem, 4vw, 3rem);
      align-items: center;
    }

    /* LEFT: copy */
    .hero-copy {
      max-width: 520px;
    }

    .hero-chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: 1rem;
    }

    .hero-chip {
      font-size: .8rem;
      padding: .25rem .7rem;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, .25);
      background: rgba(0, 0, 0, .18);
      backdrop-filter: blur(10px);
      display: inline-flex;
      align-items: center;
      gap: .4rem;
    }

    .hero-chip i {
      font-size: .9rem
    }

    .headline {
      font-weight: 800;
      line-height: 1.05;
      letter-spacing: -.02em;
      margin-bottom: .75rem;
    }

    .text-gradient {
      background: linear-gradient(90deg, #ffffff 0%, #cfd3ff 35%, var(--nn-accent) 70%, #fff 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-size: 200% 100%;
      animation: shine 9s linear infinite;
    }

    @keyframes shine {
      from {
        background-position: 0 0
      }

      to {
        background-position: 200% 0
      }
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
      border-color: rgba(255, 255, 255, .5);
      background: rgba(255, 255, 255, .03);
    }

    .hero-stat-row {
      margin-top: 1.4rem;
      display: flex;
      flex-wrap: wrap;
      gap: 1.2rem;
      font-size: .85rem;
      color: rgba(230, 232, 240, .86);
    }

    .hero-stat {
      display: flex;
      flex-direction: column;
      gap: .1rem;
    }

    .hero-stat strong {
      font-size: 1.05rem;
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
    }

    .hero-caption {
      font-size: .85rem;
      color: #e0e2ff;
      opacity: .92;
      display: flex;
      align-items: center;
      gap: .4rem;
    }

    .hero-caption-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--nn-accent);
      box-shadow: 0 0 0 4px rgba(124, 131, 255, .4);
    }

    .hero-media-nav {
      display: flex;
      align-items: center;
      gap: .4rem;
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
      background: rgba(0, 0, 0, .5);
      color: #fff;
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
    }

    @keyframes hero-bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(3px);
      }
    }

    /* ====== RESPONSIVE HERO ====== */
    @media (max-width: 992px) {
      .hero {
        min-height: auto;
        padding-bottom: 2.5rem;
      }

      .hero-inner {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .hero-swiper-shell {
        margin: 0 auto;
      }
    }

    @media (max-width: 576px) {
      .hero {
        padding-top: 4.5rem;
        padding-bottom: 2rem;
      }

      .hero-inner {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding-inline: 1rem;
      }

      .hero-copy {
        width: 100%;
      }

      .headline {
        font-size: clamp(1.7rem, 6vw, 2.4rem);
        line-height: 1.15;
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
        width: 100%;
        margin-top: 1rem;
      }

      .hero-swiper-shell {
        max-width: 100%;
      }

      .hero-video-frame {
        aspect-ratio: 16 / 9;
      }

      .hero-media-footer {
        margin-top: .6rem;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: .3rem;
      }

      .hero-caption {
        justify-content: center;
        text-align: center;
      }

      .hero-media-nav {
        display: none;
      }

      .hero-scroll-hint {
        position: static;
        transform: none;
        margin: .6rem auto 0;
      }
    }

    /*================ NOTICE CAROUSEL ================*/
    .notice-section {
      background: radial-gradient(900px 480px at 0 0, rgba(124, 131, 255, .16), transparent 55%),
        radial-gradient(900px 480px at 100% 100%, rgba(255, 92, 141, .14), transparent 55%),
        linear-gradient(180deg, #151727 0%, #0b0b0d 100%);
      color: #fff;
      padding-top: clamp(3rem, 6vw, 4.5rem);
      padding-bottom: clamp(3rem, 6vw, 4.5rem);
    }

    .notice-shell {
      border-radius: 24px;
      background: rgba(10, 11, 18, .86);
      border: 1px solid rgba(255, 255, 255, .08);
      padding: 1.1rem .6rem 1.6rem;
      box-shadow: 0 18px 48px rgba(0, 0, 0, .5);
    }

    .noticeSwiper .swiper-slide {
      height: auto;
    }

    .nn-notice-card {
      height: 100%;
      background: radial-gradient(circle at 0 0, rgba(124, 131, 255, .16), transparent 60%),
        radial-gradient(circle at 100% 100%, rgba(255, 92, 141, .16), transparent 60%),
        linear-gradient(145deg, #181929, #090a11);
      border-radius: 20px;
      padding: 1.1rem;
      display: grid;
      grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
      gap: 1rem;
      border: 1px solid rgba(255, 255, 255, .08);
      position: relative;
      overflow: hidden;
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
      background: rgba(255, 255, 255, .12);
      border: 1px solid rgba(255, 255, 255, .25);
    }

    .nn-notice-badge .date {
      opacity: .8;
    }

    .nn-notice-title {
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: .2rem;
    }

    .nn-notice-text {
      font-size: .9rem;
      color: #d8dbff;
      margin-bottom: .6rem;
    }

    .nn-notice-meta {
      font-size: .82rem;
      display: flex;
      flex-wrap: wrap;
      gap: .5rem .75rem;
      align-items: center;
      color: #c3c7ff;
    }

    .nn-notice-link {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      font-weight: 600;
      text-decoration: none;
      color: #fff;
    }

    .nn-notice-link i {
      font-size: .75rem;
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
      display: block;
      opacity: .96;
    }

    .notice-nav .btn {
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, .35);
      background: rgba(0, 0, 0, .2);
      color: #fff;
    }

    .noticeSwiper .swiper-pagination-bullet {
      background: #fff;
      opacity: .4;
    }

    .noticeSwiper .swiper-pagination-bullet-active {
      opacity: 1;
    }

    /* === Full-width feature cards (centered top icon) === */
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
      box-shadow: 0 10px 22px rgba(124, 131, 255, .35);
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
      background: linear-gradient(90deg, rgba(124, 131, 255, .35), rgba(124, 131, 255, .12));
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
      background: radial-gradient(closest-side, rgba(124, 131, 255, .2), transparent 70%);
      pointer-events: none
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
      box-shadow: 0 6px 24px rgba(124, 131, 255, .35)
    }

    .welcome-card {
      background: linear-gradient(135deg, #ffffff 0%, #f4f5ff 100%);
      border-left: 6px solid var(--nn-accent);
      padding: 2rem;
      border-radius: 18px;
      box-shadow: var(--nn-shadow)
    }

    .btn-readmore {
      background: var(--nn-pink);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: .65rem 1.3rem;
      font-weight: 700
    }

    .btn-readmore:hover {
      filter: brightness(1.05)
    }

    /*================ SERVICES =================*/
    #services {
      background: linear-gradient(180deg, #fafaff 0%, #ffffff 100%)
    }

    .nn-video-card {
      position: relative;
      border-radius: 22px;
      overflow: hidden;
      height: 300px;
      background: #000;
      box-shadow: var(--nn-shadow);
      transition: transform .25s ease, box-shadow .25s ease
    }

    .nn-video-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 22px 52px rgba(124, 131, 255, .25)
    }

    .nn-video-card video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: .96;
      filter: brightness(1.05)
    }

    .nn-overlay {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      gap: .6rem;
      padding: 1.4rem;
      color: #fff;
      background: linear-gradient(180deg, rgba(0, 0, 0, .05) 0%, rgba(0, 0, 0, .75) 100%)
    }

    .nn-overlay h5 {
      font-weight: 800;
      text-shadow: 0 4px 12px rgba(0, 0, 0, .45)
    }

    .nn-btn-learn {
      align-self: flex-start;
      background: linear-gradient(90deg, var(--nn-accent), var(--nn-accent-2));
      color: #fff;
      border: none;
      padding: .52rem 1.15rem;
      border-radius: 999px;
      font-weight: 700;
      letter-spacing: .2px;
      box-shadow: 0 8px 22px rgba(124, 131, 255, .38);
      position: relative;
      overflow: hidden
    }

    .nn-btn-learn::after {
      content: "";
      position: absolute;
      inset: 0;
      left: -120%;
      background: linear-gradient(120deg, rgba(255, 255, 255, .35), transparent 60%);
      transition: transform .45s
    }

    .nn-btn-learn:hover::after {
      transform: translateX(220%)
    }

    .nn-btn-play {
      align-self: flex-start;
      background: rgba(255, 255, 255, .14);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, .35);
      padding: .52rem 1.0rem;
      border-radius: 999px;
      font-weight: 700;
      letter-spacing: .2px;
      backdrop-filter: blur(6px)
    }

    .nn-btn-play:hover {
      background: rgba(255, 255, 255, .22)
    }

    /*================ GLASS MODAL (shared styles) =================*/
    .nn-glass-modal {
      position: fixed;
      inset: 0;
      display: none;
      justify-content: center;
      align-items: center;
      background: rgba(11, 11, 13, .64);
      backdrop-filter: blur(12px);
      z-index: 9999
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
      box-shadow: 0 0 38px rgba(124, 131, 255, .32)
    }

    .nn-glass-content h3 {
      background: linear-gradient(90deg, #dfe4ff, #f0e9ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800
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
      opacity: .9
    }

    /*================ TAKE TOUR (banner + album) ================*/
    #tour {
      background: linear-gradient(180deg, #ffffff 0%, #f6f7ff 100%);
    }

    .nn-tour-hero {
      position: relative;
      overflow: hidden;
      border-radius: 24px;
      background: #0f1018;
      color: #fff;
      padding: clamp(1.8rem, 5vw, 3rem);
      box-shadow: var(--nn-shadow-lg);
    }

    .nn-tour-hero .bg {
      position: absolute;
      inset: 0;
      background-image: url('assets/img/tour/banner.jpg');
      background-size: cover;
      background-position: center;
      filter: brightness(.78);
      opacity: .55;
    }

    .nn-tour-hero::after {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(60% 80% at 85% 20%, rgba(124, 131, 255, .28), transparent 60%), linear-gradient(180deg, rgba(0, 0, 0, .35), rgba(0, 0, 0, .2));
    }

    .nn-tour-hero .content {
      position: relative;
      z-index: 2;
    }

    .nn-tour-title {
      font-weight: 800;
      letter-spacing: -.02em;
      margin: 0 0 .35rem;
      background: linear-gradient(90deg, #dfe4ff, #a8afff 45%, #fff 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .nn-tour-sub {
      color: #e6e9ff;
      opacity: .9;
      margin: 0;
    }

    .nn-album-frame {
      position: relative;
      z-index: 2;
      background: linear-gradient(180deg, #f8f9ff 0%, #ffffff 100%);
      border: 1px solid rgba(12, 17, 54, .06);
      border-radius: 20px;
      padding: 10px;
      box-shadow: var(--nn-shadow);
      --tour-delay: 3200ms;
    }

    .nnTourBannerSwiper {
      width: 100%;
      height: clamp(220px, 28vw, 340px);
    }

    .nnTourBannerSwiper .swiper-slide {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: #0b0b0d;
      height: 100%;
      box-shadow: 0 16px 38px rgba(16, 21, 60, .2);
    }

    .nn-album-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: .98;
    }

    .nnTourBannerSwiper .swiper-slide.swiper-slide-active .nn-album-img {
      animation: kbZoom var(--tour-delay) ease-in-out forwards;
      transform: scale(1.06);
    }

    @keyframes kbZoom {
      from {
        transform: scale(1.06)
      }

      to {
        transform: scale(1.14)
      }
    }

    .nn-album-overlay {
      position: absolute;
      inset: auto 0 0 0;
      display: flex;
      align-items: center;
      gap: .5rem;
      padding: .6rem .6rem;
      background: linear-gradient(180deg, rgba(0, 0, 0, .05), rgba(0, 0, 0, .55));
      color: #fff;
    }

    .nn-album-caption {
      font-weight: 700;
      text-shadow: 0 2px 8px rgba(0, 0, 0, .35);
    }

    .nn-album-btn {
      margin-left: auto;
      background: rgba(255, 255, 255, .14);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, .35);
      border-radius: 999px;
      padding: .3rem .7rem;
      backdrop-filter: blur(6px)
    }

    .nn-album-nav {
      position: absolute;
      top: 10px;
      right: 10px;
      display: flex;
      gap: .4rem;
      z-index: 3
    }

    .nn-album-nav .btn {
      background: #eef1ff;
      border: 1px solid rgba(12, 17, 54, .08);
      border-radius: 999px;
      padding: .25rem .6rem
    }

    /*================ UTILITIES =================*/
    .lead-muted {
      color: #8a8fa0
    }

    :focus-visible {
      outline: 3px solid var(--nn-accent);
      outline-offset: 2px;
      border-radius: 8px
    }

    @media (max-width:576px) {
      .nn-video-card {
        height: 260px
      }

      #photoModalImg {
        height: 60vh
      }
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        animation: none !important;
        transition: none !important
      }
    }

    /* ======== TEAM (Compact Vertical Cards) ======== */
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
      background: radial-gradient(closest-side, rgba(124, 131, 255, .18), transparent 70%);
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
      box-shadow: 0 8px 28px rgba(124, 131, 255, .25);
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
      display: block;
      background: #f4f6ff;
    }

    .nn-info {
      min-width: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: .35rem;
      text-align: center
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
      max-width: 14rem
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
      overflow: visible;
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
      font-size: .95em
    }

    .btn-chip.book {
      border-color: transparent;
      background: linear-gradient(90deg, var(--nn-accent), var(--nn-accent-2));
      color: #fff;
      box-shadow: 0 8px 22px rgba(124, 131, 255, .30)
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
    }

    /* ===== Swiper layout fallback ===== */
    /* === FIX: let Swiper compute its own height (especially on mobile) === */
.swiper {
  height: auto;
}

.swiper-wrapper {
  height: auto;
}

.swiper-slide {
  height: auto;
}

/* Hero + Notice carousels: full width, natural height */
.heroVideoSwiper,
.heroVideoSwiper .swiper-wrapper,
.heroVideoSwiper .swiper-slide,
.noticeSwiper,
.noticeSwiper .swiper-wrapper,
.noticeSwiper .swiper-slide {
  width: 100%;
  height: auto;
}


    /* --- HERO: stop clipping on phones --- */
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
    }

    .hero-copy {
      min-width: 0 !important;
    }

    .headline {
      font-size: clamp(1.7rem, 6.2vw, 3.1rem) !important;
      line-height: 1.12 !important;
      overflow-wrap: anywhere;
    }

    .hero-swiper-shell {
      border-radius: 20px;
    }

    @media (max-width: 768px) {
      .hero-swiper-shell {
        padding: 0 !important;
        background: none !important;
        box-shadow: none !important;
        max-width: 95vw !important;
        margin-inline: auto;
      }
    }

    @media (max-width: 768px) {
      .heroVideoSwiper {
        height: auto !important;
        display: block !important;
      }
    }

    .heroVideoSwiper .swiper-slide {
      height: auto !important;
      display: block !important;
    }

    .hero-video-frame {
      aspect-ratio: 16 / 9 !important;
      border-radius: 20px;
      overflow: hidden;
      background: #000;
    }

    .hero-video-frame video,
    .hero-video-frame img {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      display: block;
    }

    .hero-chip-row,
    .hero-copy p {
      overflow-wrap: anywhere;
      word-break: break-word;
    }

    /* Ensure nav buttons are always clickable (above overlays) */
    .hero-media-nav,
    .notice-nav {
      position: relative;
      z-index: 20;
    }

    /* Footer Styles */
    #nn-footer {
      background: linear-gradient(180deg, #0b0b0d 0%, #151723 100%);
      color: #fff;
      padding: 4rem 0 2rem;
    }

    .nn-footer-main {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1.5fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    .nn-footer-brand {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .nn-footer-logo {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
      font-size: 1.25rem;
    }

    .nn-footer-logo img {
      max-width: 150px;
      height: auto;
    }

    .nn-footer-desc {
      color: rgba(255, 255, 255, .7);
      line-height: 1.6;
      max-width: 300px;
    }

    .nn-footer-social {
      display: flex;
      gap: 0.75rem;
    }

    .social-link {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .1);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .social-link:hover {
      background: var(--nn-accent);
      transform: translateY(-2px);
    }

    .nn-footer-heading {
      font-weight: 700;
      margin-bottom: 1.25rem;
      font-size: 1.1rem;
    }

    .nn-footer-nav {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .nn-footer-nav a {
      color: rgba(255, 255, 255, .7);
      transition: all 0.3s ease;
    }

    .nn-footer-nav a:hover {
      color: var(--nn-accent);
      padding-left: 0.5rem;
    }

    .nn-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      margin-bottom: 1rem;
      color: rgba(255, 255, 255, .7);
    }

    .nn-contact-item i {
      color: var(--nn-accent);
      margin-top: 0.2rem;
    }

    .nn-contact-item a {
      color: rgba(255, 255, 255, .7);
      transition: color 0.3s ease;
    }

    .nn-contact-item a:hover {
      color: var(--nn-accent);
    }

    .nn-footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, .1);
      padding-top: 2rem;
    }

    .nn-footer-legal {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      color: rgba(255, 255, 255, .5);
      font-size: 0.9rem;
    }

    .nn-footer-legal-links {
      display: flex;
      gap: 1.5rem;
    }

    .nn-footer-legal-links a {
      color: rgba(255, 255, 255, .5);
      transition: color 0.3s ease;
    }

    .nn-footer-legal-links a:hover {
      color: var(--nn-accent);
    }

    #toTop {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    #toTop.show {
      opacity: 1;
      visibility: visible;
    }

    #toTop .btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--nn-accent);
      color: white;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 20px rgba(124, 131, 255, .4);
      transition: all 0.3s ease;
    }

    #toTop .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 25px rgba(124, 131, 255, .6);
    }

    @media (max-width: 1200px) {
      .nn-footer-main {
        grid-template-columns: 1.5fr 1fr 1fr 1.5fr;
        gap: 2.5rem;
      }
    }

    @media (max-width: 992px) {
      .nn-footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 2.5rem;
      }

      .nn-footer-brand {
        grid-column: 1 / -1;
      }
    }

    @media (max-width: 768px) {
      .nn-footer-main {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .nn-footer-legal {
        flex-direction: column;
        text-align: center;
      }

      .nn-footer-social {
        justify-content: center;
      }

      .nn-footer-desc {
        max-width: 100%;
        text-align: center;
      }

      .nn-footer-logo {
        justify-content: center;
      }
    }

    @media (max-width: 576px) {
      #nn-footer {
        padding: 3rem 0 1.5rem;
      }

      .nn-footer-main {
        gap: 1.5rem;
      }

      .nn-footer-legal-links {
        flex-direction: column;
        gap: 0.75rem;
      }

      #toTop {
        bottom: 1rem;
        right: 1rem;
      }

      #toTop .btn {
        width: 45px;
        height: 45px;
      }
    }

    /* ================= HARD MOBILE CLAMP: TOP → NOTICE ================= */
    @media (max-width: 576px) {

      html,
      body {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
      }

      .navbar,
      .navbar>.container,
      .hero,
      .hero-inner,
      .hero-media,
      .hero-swiper-shell,
      .heroVideoSwiper,
      .heroVideoSwiper .swiper-wrapper,
      .heroVideoSwiper .swiper-slide,
      #notice,
      .notice-section,
      .notice-section>.container,
      .notice-shell,
      .noticeSwiper,
      .noticeSwiper .swiper-wrapper,
      .noticeSwiper .swiper-slide {
        max-width: 100% !important;
        overflow-x: hidden !important;
      }

      .hero {
        padding-left: 0 !important;
        padding-right: 0 !important;
      }

      .hero-inner {
        grid-template-columns: 1fr !important;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }

      .hero-swiper-shell {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        background: none !important;
        box-shadow: none !important;
      }

      .hero-video-frame {
        aspect-ratio: 4 / 3 !important;
        border-radius: 20px;
        overflow: hidden;
      }

      .hero-video-frame video,
      .hero-video-frame img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
      }

      .nn-notice-card {
        grid-template-columns: 1fr !important;
        padding: 1rem !important;
      }

      .notice-shell {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
      }
    }

    /* FINAL MOBILE HERO (flat, no inner scroll, caption under video) */
    @media (max-width: 576px) {

      .hero {
        min-height: auto !important;
        padding-top: 4.5rem !important;
        padding-bottom: 1.5rem !important;
        overflow: visible !important;
      }

      .hero-inner {
        grid-template-columns: 1fr !important;
        align-items: flex-start !important;
        padding-inline: 1rem !important;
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

      .heroVideoSwiper .swiper-wrapper {
        align-items: stretch !important;
      }

      .heroVideoSwiper .swiper-slide {
        height: auto !important;
        display: block !important;
      }

      .hero-video-frame {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 16 / 9 !important;
        border-radius: 20px !important;
        overflow: hidden !important;
        background: #000;
      }

      .hero-video-frame video,
      .hero-video-frame img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block;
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
        display: none !important;
      }
    }

    /* Hide “Scroll to notices” on small screens */
    @media (max-width: 576px) {
      .hero-scroll-hint {
        display: none !important;
      }
    }

    /* ============================
       EXTRA SAFETY for mobile video visibility
       (keeps slides & videos initialized)
       ============================ */
    @media (max-width: 768px) {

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

    /* ============================================
   NURTURE NEST RESPONSIVE PATCH
   (Add this at the VERY END of your <style>)
   Keeps desktop layout, hardens mobile/tablet
   ============================================ */

    /* ---- 0. Global overflow safety ---- */
    html,
    body {
      max-width: 100%;
      overflow-x: hidden;
    }

    /* Ensure all major wrappers never overflow on small screens */
    @media (max-width: 575.98px) {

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

    /* ---- 1. Navbar / Logo tweaks ---- */
    @media (max-width: 767.98px) {
      .navbar .container {
        padding-inline: 1rem;
      }

      .navbar-brand img {
        height: 72px;
        max-height: 72px;
        width: auto;
      }

      .navbar-nav .nav-link {
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
      }

      .btn-cta {
        width: 100%;
        justify-content: center;
        text-align: center;
      }
    }

    /* ---- 2. Section spacing tuning for mobile ---- */
    @media (max-width: 767.98px) {
      .section {
        padding-top: 2.5rem;
        padding-bottom: 2.5rem;
      }

      .section-head h2 {
        font-size: 1.5rem;
      }

      .section-head p {
        font-size: 0.9rem;
      }
    }

    /* ---- 3. Hero fine-tuning (we keep your design) ---- */
    @media (max-width: 767.98px) {
      .hero {
        padding-inline: 0 !important;
      }

      .hero-inner {
        padding-inline: 1rem !important;
      }

      .hero-chip-row {
        row-gap: 0.25rem;
      }

      .hero-actions {
        gap: 0.5rem;
      }

      .hero-actions .btn {
        flex: 1 1 100%;
        justify-content: center;
      }
    }

    /* ---- 4. Notice carousel layout tightening ---- */
    @media (max-width: 767.98px) {
      .notice-section .section-head {
        margin-bottom: 0.75rem;
      }

      .notice-nav {
        margin-bottom: 0.75rem;
      }

      .nn-notice-card {
        padding: 0.9rem 0.9rem 1rem;
      }

      .nn-notice-title {
        font-size: 1rem;
      }

      .nn-notice-text {
        font-size: 0.88rem;
      }
    }

    /* ---- 5. Services cards (videos) ---- */
    @media (max-width: 991.98px) {

      /* Slightly lower height on medium/tablet */
      .nn-video-card {
        height: 260px;
      }
    }

    @media (max-width: 575.98px) {
      .nn-video-card {
        height: auto;
        /* let the card grow with content */
        min-height: 220px;
      }

      .nn-video-card video {
        height: 100%;
      }

      .nn-overlay {
        padding: 1rem;
        gap: 0.5rem;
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

    /* ---- 6. Team header + nav alignment on small screens ---- */
    @media (max-width: 767.98px) {
      #team .d-flex.align-items-end.justify-content-between.mb-3 {
        flex-direction: column;
        align-items: flex-start;
        row-gap: 0.75rem;
      }

      #team .section-head {
        margin-bottom: 0 !important;
      }

      .team-nav-min {
        align-self: flex-end;
      }
    }

    /* Make team cards breathe a bit on tiny screens */
    @media (max-width: 575.98px) {
      .nn-team-min {
        padding-inline: 0.85rem;
      }

      .nn-name {
        max-width: 11rem;
      }
    }

    /* ---- 7. Tour section (album + text) ---- */
    @media (max-width: 991.98px) {
      .nn-tour-hero {
        padding: 1.8rem 1.25rem;
      }

      .nn-tour-title {
        font-size: 1.6rem;
      }

      .nn-album-frame {
        margin-top: 1rem;
      }
    }

    @media (max-width: 575.98px) {
      .nn-tour-hero .content {
        text-align: left;
      }

      .nn-tour-hero .content .btn {
        flex: 1 1 auto;
        justify-content: center;
      }

      .nn-tour-hero .d-flex.gap-2.mt-3 {
        flex-wrap: wrap;
      }

      .nnTourBannerSwiper {
        height: 220px;
      }
    }

    /* ---- 8. Photo lightbox image safety ---- */
    #photoModalImg {
      max-width: 100%;
      height: auto;
    }

    @media (max-width: 575.98px) {
      #photoModalImg {
        width: 100%;
        max-height: 60vh;
        object-fit: contain;
      }

      .pm-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
      }
    }

    /* ---- 9. Glass modal on phones (no overflow) ---- */
    @media (max-width: 575.98px) {
      .nn-glass-content {
        width: 92vw;
        padding: 1.4rem 1.1rem;
      }

      .nn-modal-body {
        max-height: calc(75vh - 110px);
      }
    }

    /* ---- 10. Video playlist modal on phones ---- */
    @media (max-width: 767.98px) {
      .nn-vm-body {
        flex-direction: column;
      }

      .nn-vm-list {
        max-height: 220px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
      }
    }

    /* ---- 11. Footer small-screen polish ---- */
    @media (max-width: 575.98px) {
      .nn-footer-main {
        padding-inline: 0.25rem;
      }

      .nn-footer-heading {
        margin-bottom: 0.9rem;
      }

      .nn-footer-nav {
        gap: 0.5rem;
      }

      .nn-contact-item {
        margin-bottom: 0.6rem;
      }
    }

    /* 1) NAVBAR – same light background, no border */
    .navbar.navbar-dark {
      background: linear-gradient(180deg, #ffffff 0%, #fafaff 100%) !important;
      border-bottom: none !important;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
      color: var(--nn-text);
    }

    .navbar.navbar-dark.scrolled {
      background: linear-gradient(180deg, #ffffff 0%, #f5f6ff 100%) !important;
      border-bottom: none !important;
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
    }

    .navbar-dark .nav-link {
      color: #22252f !important;
      opacity: 0.9;
    }

    .navbar-dark .nav-link:hover {
      color: var(--nn-accent) !important;
      opacity: 1;
    }

    /* Make toggler icon visible on light bg */
    .navbar-dark .navbar-toggler-icon {
      filter: invert(0.1);
    }

    /* 2) HERO – same family as lower sections */
    .hero {
      background: linear-gradient(180deg,
          #ffffff 0%,
          #fafaff 55%,
          #ffffff 100%) !important;
      color: var(--nn-text) !important;
    }

    /* Remove the old dark glow under hero */
    .hero::after {
      display: none !important;
    }

    /* Headline: strong but readable on light bg */
    .text-gradient {
      background: linear-gradient(90deg,
          #333654 0%,
          #5b5fff 40%,
          #7c83ff 70%,
          #ff5c8d 100%) !important;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Hero body text & stats: dark, not white */
    .hero .text-white-50,
    .hero .lead {
      color: var(--nn-muted) !important;
    }

    .hero-stat-row span,
    .hero-stat-row strong {
      color: #333654 !important;
    }

    /* Hero chips: light pills to match rest of page */
    .hero-chip {
      border-color: rgba(12, 17, 54, 0.08) !important;
      background: rgba(255, 255, 255, 0.96) !important;
      color: #22252f !important;
      box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    }

    /* Scroll pill: subtle on light background */
    .hero-scroll-hint {
      background: rgba(255, 255, 255, 0.96) !important;
      color: #22252f !important;
      border-color: rgba(12, 17, 54, 0.10) !important;
    }

    /* 3) NOTICE SECTION – same light background + soft cards */
    .notice-section {
      background: linear-gradient(180deg,
          #ffffff 0%,
          #fafaff 100%) !important;
      color: var(--nn-text) !important;
    }

    /* Outer shell looks like other white cards */
    .notice-shell {
      background: #ffffff !important;
      border: 1px solid rgba(12, 17, 54, 0.06) !important;
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08) !important;
    }

    /* Notice cards: light, matching feature cards below */
    .nn-notice-card {
      background: linear-gradient(145deg,
          #ffffff 0%,
          #f7f8ff 100%) !important;
      border: 1px solid rgba(12, 17, 54, 0.06) !important;
      color: #22252f !important;
    }

    /* Notice text & meta colors */
    .nn-notice-title {
      color: #22252f !important;
    }

    .nn-notice-text {
      color: var(--nn-muted) !important;
    }

    .nn-notice-meta {
      color: var(--nn-muted) !important;
    }

    .nn-notice-badge .date {
      color: var(--nn-muted) !important;
    }

    /* Tag + nav buttons tuned for light theme */
    .nn-notice-badge .tag {
      background: rgba(124, 131, 255, 0.10);
      border-color: rgba(124, 131, 255, 0.30);
      color: #22252f;
    }

    .notice-nav .btn {
      background: #ffffff;
      border-color: rgba(12, 17, 54, 0.12);
      color: #22252f;
    }

    /* Pagination bullets on light background */
    .noticeSwiper .swiper-pagination-bullet {
      background: rgba(15, 23, 42, 0.30) !important;
    }

    .noticeSwiper .swiper-pagination-bullet-active {
      background: var(--nn-accent) !important;
    }

    /* ==== Remove solid gradient block behind hero heading ==== */
    .headline {
      background: none !important;
    }

    .text-gradient {
      background: none !important;
      /* remove gradient rectangle */
      -webkit-background-clip: initial !important;
      -webkit-text-fill-color: inherit !important;
      color: #333654 !important;
      /* nice readable heading color */
    }

    /* Stronger whitish gradient from navbar → hero → notices */
    .navbar.navbar-dark,
    .navbar.navbar-dark.scrolled,
    .hero,
    .notice-section {
      background:
        linear-gradient(180deg,
          #ffffff 0%,
          /* pure white at very top */
          #fbfbff 18%,
          /* soft off-white */
          #f2f4ff 45%,
          /* light cool white mid */
          #ecefff 70%,
          /* slightly deeper near notice area */
          #f6f7ff 100%
          /* soft base */
        ) !important;
      color: var(--nn-text);
    }

    /* keep hero overlay from fighting the gradient */
    .hero::after {
      display: none !important;
    }

    /* 1) Put the soft whitish gradient on BODY */
    body {
      background:
        radial-gradient(1200px 600px at 15% 0%, rgba(124, 131, 255, 0.08), transparent 60%),
        radial-gradient(1200px 600px at 85% 10%, rgba(255, 92, 141, 0.06), transparent 60%),
        linear-gradient(180deg,
          #ffffff 0%,
          #fbfbff 35%,
          #f2f4ff 75%,
          #f6f7ff 100%);
    }

    /* 2) Make navbar, hero, notice transparent so they sit on the same gradient */
    .navbar.navbar-dark,
    .navbar.navbar-dark.scrolled,
    .hero,
    .notice-section {
      background: transparent !important;
      border-bottom: none !important;
      box-shadow: none !important;
    }

    /* Keep hero glow from adding a band */
    .hero::after {
      display: none !important;
    }

    /* Navbar: solid soft-white gradient, no border, slight shadow */
    .navbar-dark,
    .navbar.navbar-dark,
    .navbar.navbar-dark.scrolled {
      background: linear-gradient(180deg,
          #ffffff 0%,
          #f7f8ff 100%) !important;
      border-bottom: none !important;
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06) !important;
    }

    /* Hero: start from exactly the same color as navbar bottom */
    .hero {
      background:
        radial-gradient(1200px 600px at 15% 0%, rgba(124, 131, 255, 0.08), transparent 60%),
        radial-gradient(1200px 600px at 85% 10%, rgba(255, 92, 141, 0.06), transparent 60%),
        linear-gradient(180deg,
          #f7f8ff 0%,
          /* matches navbar bottom color */
          #f2f4ff 55%,
          #f6f7ff 100%) !important;
      border-top: none !important;
    }

    .hero::after {
      display: none !important;
    }

    @media (max-width: 768px) {
      .navbar.navbar-dark {
        position: relative !important;
        /* no more fixed on mobile */
        inset: auto !important;
        width: 100%;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06) !important;
      }

      /* Hero doesn’t need to compensate for a fixed nav on mobile */
      .hero {
        padding-top: 3.5rem !important;
      }
    }

    /* ===== MOBILE: Make hamburger clearly visible ===== */
    @media (max-width: 991.98px) {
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

    /* Make hero caption text clearly visible on light background */
    .hero-media-footer {
      color: #3c3f52;
    }

    .hero-caption {
      color: #3c3f52 !important;
      /* darker slate text */
      opacity: 1 !important;
      font-weight: 500;
    }

    .hero-caption span {
      color: inherit;
    }

    /* Fix "Take a Quick Tour" button visibility on light hero */
    .hero-actions .btn-outline-light {
      border-color: rgba(60, 66, 99, 0.18) !important;
      background: rgba(255, 255, 255, 0.96) !important;
      color: #3c3f52 !important;
      box-shadow: 0 10px 26px rgba(15, 23, 42, 0.12);
    }

    .hero-actions .btn-outline-light:hover {
      background: #f1f3ff !important;
      border-color: rgba(124, 131, 255, 0.6) !important;
      color: #1f2240 !important;
    }

    /* === Notice card CTA button styling === */
    .nn-notice-meta {
      font-size: .82rem;
      display: flex;
      flex-wrap: wrap;
      gap: .5rem .75rem;
      align-items: center;
      color: #4a4f63;
      /* slightly darker text for the meta line */
      justify-content: space-between;
      /* space between info and button */
    }

    .nn-notice-meta span {
      color: #4a4f63;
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
      text-decoration: none;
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

    /* Mobile: stack meta + button nicely */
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
    }

    /* Notice nav buttons – clearer + touch-friendly */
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

    .notice-nav .btn i {
      font-size: .7rem;
    }

    /* Mobile: center the nav below the heading */
    @media (max-width:576px) {
      .notice-nav {
        margin-top: .75rem;
        align-self: center;
      }
    }
    /* Re-enable hero arrows on mobile */
@media (max-width: 576px) {
  .hero-media-nav {
    display: flex !important;
  }
}

  </style>
</head>

<body>
  <!-- Skip link -->
  <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 px-3 py-2 bg-white rounded">Skip
    to content</a>

  <!-- Navbar -->
  <nav class="navbar navbar-dark navbar-expand-lg py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
        <img src="images/ATI_NN.png" alt="Nurture Nest" style="height:106px;margin-right:10px" loading="lazy"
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
          <li class="nav-item ms-lg-3"><a class="btn btn-cta" href="#services">Join Us</a></li>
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
          Changing Lives Through
          <br class="d-none d-md-block">
          <span>Care &amp; <span id="heroRotator" class="hero-rotator" aria-live="polite">Early
              Intervention</span></span>
        </h1>

        <p class="lead text-white-50 mb-0">
          Short glimpses from our therapy rooms, sensory gym, and parent spaces — real moments of children learning to
          communicate, focus and thrive.
        </p>

        <!-- Now showing (synced with current video) -->
        <div class="hero-highlight mt-4">
          <div class="hero-highlight-inner">
            <div class="hh-badge"><i class="fa-solid fa-circle-play"></i></div>
            <div class="hh-body">
              <div class="hh-kicker">Now showing</div>
              <h2 id="heroInfoTitle" class="hh-title">Inside our sensory gym</h2>
              <p id="heroInfoDesc" class="hh-desc">Calming, movement-based activities that help children regulate and
                get ready to learn.</p>
            </div>
          </div>
        </div>

        <div class="hero-actions">
          <a href="#services" class="btn btn-cta"><i class="fa-solid fa-calendar-check me-1"></i> Explore Programs</a>
          <a href="#tour" class="btn btn-outline-light"><i class="fa-solid fa-video me-1"></i> Take a Quick Tour</a>
        </div>

        <div class="hero-stat-row">
          <div class="hero-stat">
            <strong>2+ years</strong>
            <span class="text-white-50">Clinical experience</span>
          </div>
          <div class="hero-stat">
            <strong>Multidisciplinary</strong>
            <span class="text-white-50">Psychiatry · OT · SLT · ABA</span>
          </div>
        </div>
      </div>

      <!-- RIGHT: teaser video Swiper -->
      <div class="hero-media">
        <div class="hero-swiper-shell">
          <div class="swiper heroVideoSwiper">
            <div class="swiper-wrapper">

              <!-- Slide 1 -->
              <div class="swiper-slide" data-title="Inside our sensory gym"
                data-desc="Calming, movement-based activities that help children regulate and get ready to learn.">
                <div class="hero-video-frame">
                  <video autoplay muted loop playsinline preload="metadata"
                    aria-label="Sensory play and early intervention" poster="images/vdo/Cv Assessment.mp4">
                    <source src="images/vdo/Cv Assessment.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <div class="hero-video-tag">
                    <span>Inside our sensory gym</span>
                    <span class="hero-video-chip"><i class="fa-solid fa-wave-square"></i> Calm &amp; regulate</span>
                  </div>
                </div>
              </div>

              <!-- Slide 2 -->
              <div class="swiper-slide" data-title="Speech & language in action"
                data-desc="One-to-one and small-group sessions building vocabulary, understanding and confidence.">
                <div class="hero-video-frame">
                  <video autoplay muted loop playsinline preload="metadata" aria-label="Speech and language session"
                    poster="images/vdo/EIP.mp4">
                    <source src="images/vdo/EIP.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <div class="hero-video-tag">
                    <span>Speech &amp; language in action</span>
                    <span class="hero-video-chip"><i class="fa-solid fa-comments"></i> Finding their voice</span>
                  </div>
                </div>
              </div>

              <!-- Slide 3 -->
              <div class="swiper-slide" data-title="Play-based early intervention"
                data-desc="Structured play, routines and group work that support communication, social skills and independence.">
                <div class="hero-video-frame">
                  <video autoplay muted loop playsinline preload="metadata"
                    aria-label="Group early intervention activities" poster="assets/video/1.mp4">
                    <source src="assets/video/1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <div class="hero-video-tag">
                    <span>Play-based early intervention</span>
                    <span class="hero-video-chip"><i class="fa-solid fa-people-group"></i> Small group focus</span>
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
            <button class="btn btn-sm" type="button" id="heroPrev" aria-label="Previous teaser"><i
                class="fa-solid fa-chevron-left"></i></button>
            <button class="btn btn-sm" type="button" id="heroNext" aria-label="Next teaser"><i
                class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
      </div>
    </div>

    <button class="hero-scroll-hint" type="button">
      Scroll to notices <i class="fa-solid fa-arrow-down-long"></i>
    </button>
  </header>

  <!-- NOTICE CAROUSEL -->
  <section id="notice" class="section notice-section">
    <div class="container">
      <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
        <div class="section-head">
          <span class="eyebrow">Updates &amp; Notices</span>
          <h2 class="mt-2 mb-1">What’s happening at Nurture&nbsp;Nest</h2>
          <p class="mb-0">Use mouse wheel or swipe to browse current programs, enrolments and important notices.</p>
        </div>
        <div class="notice-nav d-flex align-items-center gap-2">
          <button class="btn btn-sm" id="noticePrev" aria-label="Previous notice"><i
              class="fa-solid fa-chevron-left"></i></button>
          <button class="btn btn-sm" id="noticeNext" aria-label="Next notice"><i
              class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>

      <div class="notice-shell">
        <div class="swiper noticeSwiper">
          <div class="swiper-wrapper">

            <!-- Notice 1 -->
            <div class="swiper-slide">
              <article class="nn-notice-card">
                <div>
                  <div class="nn-notice-badge">
                    <span class="tag">Enrolment</span>
                    <span class="date">Updated Nov 2025</span>
                  </div>
                  <h3 class="nn-notice-title">EIP 2025 intakes now open</h3>
                  <p class="nn-notice-text">
                    Reserve a seat in our Early Intervention Program for ages 2.5–6 years.
                    Small groups, multi-disciplinary support, and parent coaching every month.
                  </p>
                  <div class="nn-notice-meta">
                    <span><i class="fa-solid fa-clock me-1"></i>Morning &amp; Noon batches</span>
                    <a href="#contact" class="nn-notice-link">Speak to coordinator <i
                        class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
                <figure class="nn-notice-media">
                  <img src="assets/img/notice/eip-intake.jpg" alt="Children participating in early intervention group"
                    loading="lazy" onerror="this.style.display='none'">
                </figure>
              </article>
            </div>

            <!-- Notice 2 -->
            <div class="swiper-slide">
              <article class="nn-notice-card">
                <div>
                  <div class="nn-notice-badge">
                    <span class="tag">Parent workshop</span>
                    <span class="date">Next session · Sat</span>
                  </div>
                  <h3 class="nn-notice-title">Understanding behaviour &amp; triggers</h3>
                  <p class="nn-notice-text">
                    A practical 2-hour parent session on meltdowns, transitions and calm-down strategies at home. Led by
                    our clinical lead &amp; ABA team.
                  </p>
                  <div class="nn-notice-meta">
                    <span><i class="fa-solid fa-location-dot me-1"></i>Nurture Nest · BPCL</span>
                    <a href="#services" class="nn-notice-link">View details <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
                <figure class="nn-notice-media">
                  <img src="assets/img/notice/parent-workshop.jpg" alt="Parents attending workshop at Nurture Nest"
                    loading="lazy" onerror="this.style.display='none'">
                </figure>
              </article>
            </div>

            <!-- Notice 3 -->
            <div class="swiper-slide">
              <article class="nn-notice-card">
                <div>
                  <div class="nn-notice-badge">
                    <span class="tag">Weekend fun</span>
                    <span class="date">Fridays &amp; Saturdays</span>
                  </div>
                  <h3 class="nn-notice-title">Weekend Fun Club · Music &amp; Art</h3>
                  <p class="nn-notice-text">
                    Music, art, movie time and group games — designed for children already in Nurture Nest programs or
                    joining for weekends only.
                  </p>
                  <div class="nn-notice-meta">
                    <span><i class="fa-solid fa-music me-1"></i>Small groups · Pre-booking only</span>
                    <a href="#contact" class="nn-notice-link">Book a slot <i class="fa-solid fa-arrow-right"></i></a>
                  </div>
                </div>
                <figure class="nn-notice-media">
                  <img src="assets/img/notice/weekend-fun.jpg" alt="Children doing weekend art and music activities"
                    loading="lazy" onerror="this.style.display='none'">
                </figure>
              </article>
            </div>

          </div>
          <div class="swiper-pagination mt-2"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- FULL-WIDTH VALUES / FEATURES -->
  <section id="about" class="feature-fullbleed py-4">
    <div class="container-fluid px-0">
      <div class="row feature-row">
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-user-doctor"></i></div>
            <h5>Certified Therapists</h5>
            <div class="rule"></div>
            <div class="body">Led by a Behaviour Analyst with 25+ years’ UK/NHS experience. Our OT and Speech therapists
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
            <div class="body">5-day program for ages 2.5–6 combining SLT, OT, and behaviour therapy. Includes pre-school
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
  </section>

  <!-- WHY CHOOSE US -->
  <section id="whychoose" class="section">
    <div class="blob"></div>
    <div class="container position-relative">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h2 class="section-title mb-3">Why Choose Us?</h2>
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
            <h3 class="fw-bold mb-2">Welcome to Nurture Nest!</h3>
            <p class="mb-2">We’re the child development unit of Bangladesh Psychiatric Care Ltd — the first
              comprehensive mental-health consultation centre in Bangladesh. Since 2021, we’ve provided specialized care
              and training for families across Dhaka and beyond.</p>
            <p class="mb-3">Our team of psychiatrists, psychologists, occupational and speech therapists collaborate to
              deliver holistic, evidence-based care — unlocking each child’s potential in one nurturing environment.</p>
            <a href="#services" class="btn-readmore">Read More</a>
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
          <h2 class="mb-2">Certified <span
              style="background:linear-gradient(90deg,var(--nn-accent),var(--nn-accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Therapist</span>
          </h2>
          <p class="text-muted mb-0 small">Compact view — photo on top, quick book &amp; video actions.</p>
        </div>
        <div class="team-nav-min">
          <button class="btn btn-sm btn-light border" id="teamPrevMin" aria-label="Previous"><i
              class="fa-solid fa-chevron-left"></i></button>
          <button class="btn btn-sm btn-light border" id="teamNextMin" aria-label="Next"><i
              class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>

      <div class="swiper nnTeamSwiper--minimal">
        <div class="swiper-wrapper">

          <!-- 1 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/irin.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK01.jpg" alt="Dr. Irin Binte Azad">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Dr. Irin Binte Azad</h6>
                <div class="nn-role">Clinical Lead</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250031106"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="irin"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 2 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/sonia.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK03.jpg" alt="Ms. Sonia Rahman">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Ms. Sonia Rahman</h6>
                <div class="nn-role">Special Education In-Charge</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250035335"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="sonia"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 3 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/tajrian.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK07.jpg" alt="Tajrian Hasan">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Tajrian Hasan</h6>
                <div class="nn-role">Special Educator</div>
              </div>
              <div class="nn-actions">
                <!-- No booking link -->
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="tajrian"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 4 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/farhana_c.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK06.jpg" alt="Farhana Chowdhury">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Farhana Chowdhury</h6>
                <div class="nn-role">Special Educator</div>
              </div>
              <div class="nn-actions">
                <!-- No booking link -->
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="farhana_c"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 5 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/tahmina.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK09.jpg" alt="Ms. Tahmina Akter">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Ms. Tahmina Akter</h6>
                <div class="nn-role">Pediatric Occupational Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030103"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="tahmina"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 6 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/mouly.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK02.jpg" alt="Farhana Nasrin Mouly">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Farhana Nasrin Mouly</h6>
                <div class="nn-role">Occupational &amp; Speech Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030107"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="mouly"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 7 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/peu.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK05.jpg" alt="Jannatul Hurrain Peu">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Jannatul Hurrain Peu</h6>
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
                <button class="btn btn-chip ghost bio" type="button" data-bio="peu">
                  <i class="fa-regular fa-id-card"></i><span>Bio</span>
                </button>
              </div>
            </article>
          </div>

          <!-- 8 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/rahima.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK04.jpg" alt="Rahima Begum">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Rahima Begum</h6>
                <div class="nn-role">Behaviour Therapist</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030098"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="rahima"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

          <!-- 9 -->
          <div class="swiper-slide">
            <article class="nn-team-min" data-video="assets/video/team/mamun.mp4">
              <div class="nn-ava-wrap">
                <img class="nn-avatar" src="images/AK08.jpg" alt="Md. Abdullah Al Mamun">
              </div>
              <div class="nn-info">
                <h6 class="nn-name">Md. Abdullah Al Mamun</h6>
                <div class="nn-role">Audiologist &amp; SLT</div>
              </div>
              <div class="nn-actions">
                <a class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030099"
                  target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i
                    class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="mamun"><i
                    class="fa-regular fa-id-card"></i><span>Bio</span></button>
              </div>
            </article>
          </div>

        </div>
        <div class="swiper-pagination d-sm-none"></div>
      </div>

    </div>
  </section>

  <!-- SERVICES (Autoplay + Glass Modal) -->
  <section id="services" class="section position-relative">
    <div class="container">
      <div class="text-center mb-5 section-head mx-auto">
        <h2 class="mb-2">Our <span
            style="background:linear-gradient(90deg,var(--nn-accent),var(--nn-accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Services</span>
        </h2>
        <p class="lead-muted mx-auto" style="max-width:760px">Each therapy service is designed to help your child grow —
          emotionally, socially, and developmentally. Click <strong>Learn More</strong> to explore.</p>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- Titles must match keys in serviceInfo -->
        <div class="col-md-6 col-lg-4">
          <div class="nn-video-card" data-title="Assessment">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/Cv Assessment.mp4" type="video/mp4">
            </video>
            <div class="nn-overlay">
              <h5>Assessment</h5>
              <div class="d-flex gap-2">
                <button class="nn-btn-learn" type="button">Learn More</button>
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i
                    class="fa-solid fa-play me-1"></i> Watch</button>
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
  </div>

  <!-- =================== VIDEO MODAL (Playlist) =================== -->
  <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content nn-vm bg-dark text-white rounded-4 border-0">
        <button type="button" class="btn-close btn-close-white nn-vm-close" data-bs-dismiss="modal"
          aria-label="Close"></button>

        <div class="nn-vm-body">
          <!-- Player side -->
          <div class="nn-vm-player">
            <div class="ratio ratio-16x9 nn-vm-ratio">
              <video id="nnVideoPlayer" controls playsinline></video>
            </div>

            <div class="nn-vm-controls">
              <button class="btn btn-sm nn-vm-prev" type="button" aria-label="Previous">
                <i class="fa-solid fa-chevron-left"></i>
              </button>
              <div class="nn-vm-title">
                <span id="nnVmTitle">Video</span>
                <span class="nn-vm-count" id="nnVmCount">1/1</span>
              </div>
              <button class="btn btn-sm nn-vm-next" type="button" aria-label="Next">
                <i class="fa-solid fa-chevron-right"></i>
              </button>
            </div>
          </div>

          <!-- Playlist side -->
          <aside class="nn-vm-list" id="nnVmList" aria-label="Playlist"></aside>
        </div>
      </div>
    </div>
  </div>

  <!-- =================== TAKE TOUR =================== -->
  <section id="tour" class="section">
    <div class="container">
      <div class="nn-tour-hero">
        <div class="bg" aria-hidden="true"></div>
        <div class="row g-4 align-items-center position-relative">
          <div class="col-lg-6">
            <div class="content" data-aos="fade-right">
              <h2 class="nn-tour-title display-6">Take a Tour of Nurture&nbsp;Nest</h2>
              <p class="nn-tour-sub">Peek inside our therapy spaces, play corners, and parent areas.</p>
              <div class="d-flex gap-2 mt-3">
                <button type="button" id="openAlbumBtn" class="btn nn-album-btn">
                  <i class="fa-solid fa-image me-1"></i> Open Album
                </button>
                <a href="#contact" class="btn btn-cta">
                  <i class="fa-solid fa-calendar-check me-1"></i> Book a Visit
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="nn-album-frame" data-aos="fade-left" data-aos-delay="100">
              <div class="nn-album-nav d-none d-sm-flex">
                <button class="btn btn-sm" id="tourPrev" aria-label="Previous"><i
                    class="fa-solid fa-chevron-left"></i></button>
                <button class="btn btn-sm" id="tourNext" aria-label="Next"><i
                    class="fa-solid fa-chevron-right"></i></button>
              </div>

              <div class="swiper nnTourBannerSwiper">
                <div class="swiper-wrapper">
                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4386.jpg"
                    data-cap="Reception & Welcome">
                    <img class="nn-album-img" src="images/ph/152A4386.jpg" alt="Nurture Nest Reception"
                      onerror="this.src='images/ph/152A4386.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Reception &amp; Welcome</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4387.jpg" data-cap="Sensory Gym">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Sensory Gym"
                      onerror="this.src='images/ph/152A4387.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Sensory Gym</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4387.jpg"
                    data-cap="Occupational Therapy">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Occupational Therapy Room"
                      onerror="this.src='images/ph/152A4387.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Occupational Therapy</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4387.jpg"
                    data-cap="Speech & Language">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Speech and Language Room"
                      onerror="this.src='images/ph/152A4387.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Speech &amp; Language</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4387.jpg" data-cap="ABA Therapy">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="ABA Therapy Room"
                      onerror="this.src='images/ph/152A4387.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">ABA Therapy</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="images/ph/152A4387.jpg" data-cap="Play & Social">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Play and Social Area"
                      onerror="this.src='images/ph/152A4387.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Play &amp; Social</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>
                </div>
                <div class="swiper-pagination"></div>
              </div>
            </div>
          </div>

        </div><!--/row-->
      </div><!--/hero-->
    </div><!--/container-->
  </section>

  <!-- =================== PHOTO LIGHTBOX MODAL =================== -->
  <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute m-3 end-0 top-0"
          data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-body"><img id="photoModalImg" src="" alt="Tour photo"></div>
        <div class="pm-nav pb-3">
          <button class="btn btn-sm" id="pmPrev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
          <span class="small text-white-50" id="pmCounter">1 / 6</span>
          <button class="btn btn-sm" id="pmNext" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </div>

  <!-- =================== PREMIUM FOOTER =================== -->
  <footer id="nn-footer" aria-label="Site Footer">
    <div class="container">
      <div class="nn-footer-main">
        <!-- Brand -->
        <div class="nn-footer-brand">
          <a href="#" class="nn-footer-logo">
            <img src="assets/img/logo.png" alt="Nurture Nest" loading="lazy">
            <span>Nurture Nest</span>
          </a>
          <p class="nn-footer-desc">
            Guiding children to communicate, focus, and thrive — with compassion and science.
          </p>
          <div class="nn-footer-social">
            <a href="#" aria-label="Facebook" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram" class="social-link"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="YouTube" class="social-link"><i class="fa-brands fa-youtube"></i></a>
            <a href="#" aria-label="WhatsApp" class="social-link"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="nn-footer-links">
          <h5 class="nn-footer-heading">Quick Links</h5>
          <ul class="nn-footer-nav">
            <li><a href="#about">About Us</a></li>
            <li><a href="#services">Our Services</a></li>
            <li><a href="#team">Our Team</a></li>
            <li><a href="#tour">Take a Tour</a></li>
            <li><a href="#contact">Contact Us</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div class="nn-footer-links">
          <h5 class="nn-footer-heading">Our Services</h5>
          <ul class="nn-footer-nav">
            <li><a href="#services">Early Intervention</a></li>
            <li><a href="#services">Speech Therapy</a></li>
            <li><a href="#services">Occupational Therapy</a></li>
            <li><a href="#services">ABA Therapy</a></li>
            <li><a href="#services">Psychometric Testing</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="nn-footer-contact">
          <h5 class="nn-footer-heading">Contact Info</h5>
          <div class="nn-contact-item">
            <i class="fa-solid fa-location-dot"></i>
            <span>Dhaka, Bangladesh</span>
          </div>
          <div class="nn-contact-item">
            <i class="fa-solid fa-phone"></i>
            <a href="tel:09604604604">09604604604</a>
          </div>
          <div class="nn-contact-item">
            <i class="fa-solid fa-envelope"></i>
            <a href="mailto:info@nurturenest.com">info@nurturenest.com</a>
          </div>
          <div class="nn-contact-item">
            <i class="fa-solid fa-clock"></i>
            <span>Mon-Sat: 9AM - 6PM</span>
          </div>
        </div>
      </div>

      <!-- Bottom -->
      <div class="nn-footer-bottom">
        <div class="nn-footer-legal">
          <div>© <span id="nnYear">2025</span> Bangladesh Psychiatric Care Ltd. (BPCL) — Nurture Nest. All rights
            reserved.</div>
          <div class="nn-footer-legal-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Accessibility</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to top -->
  <div id="toTop" aria-hidden="true">
    <button class="btn" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>
  </div>

  <!-- =================== SCRIPTS =================== -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    // AOS
    AOS.init({ duration: 900, once: true });

    // Navbar shadow on scroll
    const nav = document.querySelector('.navbar');
    const onScroll = () => nav && nav.classList.toggle('scrolled', window.scrollY > 8);
    document.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    // Make hero videos autoplay-friendly on mobile
    document.querySelectorAll('.heroVideoSwiper video').forEach(v => {
      v.muted = true;
      v.playsInline = true;
      v.setAttribute('muted', '');
      v.setAttribute('playsinline', '');
    });

    /* ===== HERO: Video teaser Swiper + caption + info sync (mobile-friendly autoplay) ===== */
    const heroCaptions = [
      'Early support changes everything.',
      'Every word, every gesture matters.',
      'Small steps today. Brighter tomorrows.'
    ];

    

    const heroCaptionEl = document.getElementById('heroVideoCaption');
    const heroInfoTitle = document.getElementById('heroInfoTitle');
    const heroInfoDesc = document.getElementById('heroInfoDesc');

    function updateHeroInfo(swiper) {
      if (!swiper || !swiper.slides) return;
      const slide = swiper.slides[swiper.activeIndex];
      if (!slide) return;
      const t = slide.dataset.title || '';
      const d = slide.dataset.desc || '';
      if (heroInfoTitle && t) heroInfoTitle.textContent = t;
      if (heroInfoDesc && d) heroInfoDesc.textContent = d;
    }

    // Play active slide's video, pause the others
    function playActiveHeroVideo(sw) {
      if (!sw || !sw.slides) return;
      sw.slides.forEach((slide, i) => {
        const vid = slide.querySelector('video');
        if (!vid) return;

        // Make sure it is autoplay-friendly on mobile
        vid.muted = true;
        vid.playsInline = true;
        vid.setAttribute('muted', '');
        vid.setAttribute('playsinline', '');

        if (i === sw.activeIndex) {
          vid.play().catch(() => { /* mobile might block until user taps */ });
        } else {
          try { vid.pause(); } catch (e) { }
        }
      });
    }

    const heroSwiperEl = document.querySelector('.heroVideoSwiper');
    let heroSwiper = null;

    if (heroSwiperEl) {
      heroSwiper = new Swiper(heroSwiperEl, {
        slidesPerView: 1,
        loop: true,
        speed: 900,
        autoHeight: true, // ensure wrapper grows correctly on all slides
        autoplay: {
          delay: 6000,
          disableOnInteraction: false
        },
        pagination: {
          el: '.heroVideoSwiper .swiper-pagination',
          clickable: true
        },
        navigation: {
          nextEl: '#heroNext',
          prevEl: '#heroPrev'
        },
        observer: true,
        observeParents: true,
        resizeObserver: true,
        on: {
          init(sw) {
            // small delay so Swiper can calculate correct sizes especially on mobile
            setTimeout(() => {
              sw.updateAutoHeight();
              sw.update();
            }, 50);

            if (heroCaptionEl) {
              heroCaptionEl.textContent = heroCaptions[sw.realIndex] || heroCaptions[0];
            }
            updateHeroInfo(sw);
            playActiveHeroVideo(sw);     // ▶️ play 1st slide’s video
          },
          slideChange(sw) {
            if (heroCaptionEl) {
              heroCaptionEl.textContent = heroCaptions[sw.realIndex] || heroCaptions[0];
            }
            updateHeroInfo(sw);
            playActiveHeroVideo(sw);     // ▶️ play new active slide’s video
            sw.updateAutoHeight();
          },
          resize(sw) {
            sw.updateAutoHeight();
          }
        }
      });

      // Make sure the nav buttons always work
      document.getElementById('heroNext')?.addEventListener('click', (e) => {
        e.preventDefault();
        heroSwiper.slideNext();
      });
      document.getElementById('heroPrev')?.addEventListener('click', (e) => {
        e.preventDefault();
        heroSwiper.slidePrev();
      });

      // 🔓 Mobile: first tap/click on the video area “unlocks” autoplay & video play
      const heroShell = document.querySelector('.hero-swiper-shell');
      if (heroShell) {
        const unlock = () => {
          if (!heroSwiper) return;
          heroSwiper.autoplay.start();
          playActiveHeroVideo(heroSwiper);
          heroShell.removeEventListener('touchstart', unlock);
          heroShell.removeEventListener('click', unlock);
        };
        heroShell.addEventListener('touchstart', unlock, { passive: true });
        heroShell.addEventListener('click', unlock);
      }
    }

    // Ensure all hero videos are muted + inline from the start
    document.querySelectorAll('.hero-video-frame video').forEach(v => {
      v.muted = true;
      v.playsInline = true;
      v.setAttribute('muted', '');
      v.setAttribute('playsinline', '');
    });

    /* ===== NOTICE Swiper ===== */
    const noticeSwiper = new Swiper('.noticeSwiper', {
      loop: true,
      grabCursor: true,
      centeredSlides: false,
      spaceBetween: 16,
      slidesPerView: 1,
      autoplay: { delay: 4000, disableOnInteraction: false },
      pagination: { el: '.noticeSwiper .swiper-pagination', clickable: true },
      breakpoints: {
        768: { slidesPerView: 1.25, centeredSlides: true },
        992: { slidesPerView: 1.6, centeredSlides: true }
      }
    });

    document.getElementById('noticePrev')?.addEventListener('click', () => noticeSwiper.slidePrev());
    document.getElementById('noticeNext')?.addEventListener('click', () => noticeSwiper.slideNext());

    /* ===== Mouse wheel: snap from HERO -> NOTICE on first scroll ===== */
    const heroEl = document.querySelector('.hero');
    const noticeEl = document.getElementById('notice');
    let heroSnapLock = false;
    if (heroEl && noticeEl) {
      heroEl.addEventListener('wheel', (e) => {
        if (heroSnapLock) return;
        if (e.deltaY > 0 && window.scrollY < heroEl.offsetHeight * 0.6) {
          e.preventDefault();
          heroSnapLock = true;
          window.scrollTo({ top: noticeEl.offsetTop - 80, behavior: 'smooth' });
          setTimeout(() => { heroSnapLock = false; }, 1200);
        }
      }, { passive: false });
      document.querySelector('.hero-scroll-hint')?.addEventListener('click', () => {
        window.scrollTo({ top: noticeEl.offsetTop - 80, behavior: 'smooth' });
      });
    }

    /* ===== Services modal data ===== */
    const modal = document.getElementById('glassModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');

    const serviceInfo = {
      "Assessment": `
        <p>
          A multi-disciplinary assessment by <strong>Child Psychiatrist, Child Psychologist, Speech & Language Therapist, Behavioural Analyst, Occupational Therapist</strong> and <strong>Nutritionist</strong>.
          Thorough evaluations lead to individual recommendations and care plans. Sector-specific assessments include:
        </p>
        <ul>
          <li>IQ assessment</li>
          <li>Autism Spectrum Disorder assessment</li>
          <li>Speech & Language assessment</li>
          <li>Behavioural assessment (ABA)</li>
          <li>Occupational & Sensory assessment</li>
          <li>Audiological assessment</li>
          <li>Visual assessment</li>
          <li>Nutrition assessment</li>
        </ul>
        <p>
          After assessment, our child psychiatrist and coordinator meet parents to explain reports and recommendations. You may also opt for individual assessments anytime.
        </p>
      `,
      "Early Intervention Program (EIP)": `
        <p>
          A structured program (5 days/week) for ages 2.5–6 with pre-school activities by special educators, speech-language therapy, occupational therapy, behaviour therapy, and parenting counseling. Monthly psychiatric and nutrition consultations included.
        </p>
        <ul>
          <li>Psychiatric consultation (1 free/month)</li>
          <li>SLT & OT (1 free session/week each)</li>
          <li>Behaviour therapy as needed</li>
          <li>Parenting counselling</li>
          <li>Nutritional consultation</li>
          <li>Optional meal & daycare after hours</li>
          <li>Structured activities: gross motor, sensory integration, SEL, group play</li>
        </ul>
        <p>Nap room and quiet room available to reduce exhaustion.</p>
      `,
      "Applied Behavior Analysis (ABA)": `
        <p>
          Evidence-based therapy supervised by <strong>BCBA</strong> professionals to improve communication, social, and learning skills.
        </p>
        <p>
          <strong>Early Intensive Behavioral Intervention (EIBI)</strong> offers 20–40 hours/week for children starting at ≤3 years, typically continuing 2–3 years. We provide EIBI (2–5 yrs) focusing on foundational skills & mainstream integration, and advanced ABA (6+) for academics, social and daily living skills.
        </p>
        <p>
          Behavior reduction programs address aggression, self-injury, and elopement. Programs begin with thorough assessments and individualized goals; parent & staff training ensure progress across environments.
        </p>
      `,
      "Occupational Therapy (OT)": `
        <p>
          Builds independence through fine/gross motor coordination, motor planning & execution, attention, task completion, and executive functions (memory, problem-solving, organization, planning) to boost academic and life performance.
        </p>
        <p>
          Experienced therapists (from CRP) deliver world-class OT with adequate equipment. Available via BPCL referral or direct scheduling.
        </p>
      `,
      "Speech-Language Therapy": `
        <p>
          Enhances speech, language, and communication skills via early intervention, articulation/fluency therapy, receptive & expressive language therapy, and cognitive-communication work (memory, attention, problem-solving).
        </p>
        <p>
          Additional services: Swallowing & Feeding Therapy and Oral Placement Therapy. Plans are personalized and accessible via EIP or consultant referral.
        </p>
      `,
      "Psychometric Testing": `
        <p>
          WPS-certified psychologists provide comprehensive assessments for cognitive, behavioral, and emotional development in children and adolescents.
        </p>
        <ul>
          <li><strong>ADOS-2</strong> — Gold standard for Autism Spectrum Disorders</li>
          <li><strong>IQ tests</strong> — WISC-V and WAIS-IV</li>
          <li><strong>ADHD assessment</strong></li>
          <li>Other standardized evaluations</li>
        </ul>
      `,
      "Music and Art Therapy": `
        <p>
          Creative therapies designed to foster self-expression and emotional well-being
          through engaging <strong>music</strong> and <strong>art</strong> activities.
        </p>
        <ul>
          <li>Sensory-rich, play-based sessions</li>
          <li>Emotional regulation & self-confidence</li>
          <li>Group and individual formats</li>
        </ul>
      `,
      "Daycare and After-School Care": `
        <p>
          Flexible daycare with <strong>structured intervention hours</strong>, rest time, and
          creative activities to support holistic development. Our expert teacher guides
          productive daily activities with a scheduled resting hour in the nap room.
        </p>
        <ul>
          <li>Routine-based care with learning blocks</li>
          <li>Safe, supervised nap time</li>
          <li>Homework help & skill-building play</li>
        </ul>
      `,
      "Weekend Fun Activities": `
        <p>
          Friday and Saturday fun with <strong>music</strong>, <strong>art therapy</strong>,
          movie time, brainstorming challenges, group games, and outdoor activities — for
          children regularly engaged with Nurture Nest or temporarily attached.
        </p>
        <p>
          Exciting workshops promote learning through play, crafts, and exploration.
        </p>
      `
    };

    document.querySelectorAll('.nn-btn-learn').forEach(btn => {
      btn.addEventListener('click', () => {
        const card = btn.closest('.nn-video-card');
        const title = card?.dataset?.title || 'Service';
        modalTitle.textContent = title;
        modalDesc.innerHTML = serviceInfo[title] || '<p>Information coming soon.</p>';
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      })
    });

    const closeIt = () => {
      modal.classList.remove('show');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = 'auto';
    };
    document.addEventListener('click', (e) => {
      if (e.target.closest('.nn-close')) closeIt();
      if (e.target.id === 'glassModal') closeIt();
    });

    /* ===== Team Bios (glass modal reuse) ===== */
    const teamBios = {
      irin: `
        <p><strong>Clinical Lead</strong> guiding child development & case management.</p>
        <ul>
          <li>Leads multidisciplinary care & reviews</li>
          <li>Parent counselling & long-term planning</li>
          <li>Focus: holistic, evidence-based pathways</li>
        </ul>
      `,
      sonia: `
        <p><strong>Special Education In-Charge</strong> focused on IEPs & parent collaboration.</p>
        <ul>
          <li>Designs & supervises individualized education plans</li>
          <li>Coaches families on strategies at home</li>
          <li>Monitors measurable progress</li>
        </ul>
      `,
      tajrian: `
        <p><strong>Special Educator</strong> supporting behaviour & classroom learning.</p>
        <ul>
          <li>Behaviour shaping & task analysis</li>
          <li>Attention, routines & independence</li>
          <li>School readiness skills</li>
        </ul>
      `,
      farhana_c: `
        <p><strong>Special Educator</strong> with therapeutic education & ABA support.</p>
        <ul>
          <li>Functional communication & daily living</li>
          <li>ABA-aligned instruction</li>
          <li>Play-based social development</li>
        </ul>
      `,
      tahmina: `
        <p><strong>Pediatric Occupational Therapist</strong> (OT) working on sensory & motor skills.</p>
        <ul>
          <li>Fine/gross motor, balance & coordination</li>
          <li>Sensory processing & self-regulation</li>
          <li>ADLs & school participation</li>
        </ul>
      `,
      mouly: `
        <p><strong>Occupational & Speech Therapist</strong> bridging motor, language & feeding.</p>
        <ul>
          <li>Articulation & language therapy</li>
          <li>Feeding/oral-motor intervention</li>
          <li>Sensory-motor integration</li>
        </ul>
      `,
      peu: `
        <p><strong>ABA Therapist</strong> delivering evidence-based behavioural intervention.</p>
        <ul>
          <li>EIBI programs & skill acquisition</li>
          <li>Behaviour reduction plans</li>
          <li>Parent & staff generalization</li>
        </ul>
      `,
      rahima: `
        <p><strong>ABA Therapist</strong> focusing on functional behaviour & communication.</p>
        <ul>
          <li>Task analysis & chaining</li>
          <li>Functional communication training</li>
          <li>Generalization across settings</li>
        </ul>
      `,
      mamun: `
        <p><strong>Audiologist & Speech-Language Therapist</strong>.</p>
        <ul>
          <li>Hearing assessment & management</li>
          <li>Language, fluency & articulation therapy</li>
          <li>Parent guidance & home programs</li>
        </ul>
      `
    };

    /* ===== Tour banner album (right side) ===== */
    const tourSwiper = new Swiper('.nnTourBannerSwiper', {
      slidesPerView: 1,
      loop: true,
      spaceBetween: 8,
      autoplay: { delay: 2600, disableOnInteraction: false },
      effect: 'coverflow',
      coverflowEffect: { rotate: 20, stretch: 0, depth: 120, modifier: 1, slideShadows: false },
      pagination: { el: '.nnTourBannerSwiper .swiper-pagination', clickable: true },
    });
    document.getElementById('tourPrev')?.addEventListener('click', () => tourSwiper.slidePrev());
    document.getElementById('tourNext')?.addEventListener('click', () => tourSwiper.slideNext());

    // Lightbox (Photo Modal)
    const photoModalEl = document.getElementById('photoModal');
    const photoImg = document.getElementById('photoModalImg');
    const pmPrev = document.getElementById('pmPrev');
    const pmNext = document.getElementById('pmNext');
    const pmCounter = document.getElementById('pmCounter');
    const bsPhoto = photoModalEl ? new bootstrap.Modal(photoModalEl) : null;

    const slideNodes = Array.from(document.querySelectorAll('.nnTourBannerSwiper .nn-album-slide'));
    const album = slideNodes.map(sl => ({ src: sl.dataset.src, cap: sl.dataset.cap || '' }));
    let albumIndex = 0;

    function openPhoto(idx) {
      if (!photoImg || !album.length) return;
      albumIndex = ((idx % album.length) + album.length) % album.length;
      const item = album[albumIndex];
      photoImg.src = item.src || '';
      photoImg.alt = item.cap || 'Tour photo';
      if (pmCounter) pmCounter.textContent = (albumIndex + 1) + ' / ' + album.length;
      bsPhoto?.show();
    }
    const nextPhoto = () => openPhoto(albumIndex + 1);
    const prevPhoto = () => openPhoto(albumIndex - 1);

    slideNodes.forEach((sl, i) => {
      sl.querySelector('.nn-open-photo')?.addEventListener('click', (e) => { e.stopPropagation(); openPhoto(i); });
      sl.addEventListener('click', () => openPhoto(i));
    });
    document.getElementById('openAlbumBtn')?.addEventListener('click', () => {
      const real = tourSwiper.realIndex || 0;
      openPhoto(real);
    });
    pmNext?.addEventListener('click', nextPhoto);
    pmPrev?.addEventListener('click', prevPhoto);
    photoModalEl?.addEventListener('shown.bs.modal', () => {
      const onKey = (e) => { if (e.key === 'ArrowRight') nextPhoto(); if (e.key === 'ArrowLeft') prevPhoto(); };
      document.addEventListener('keydown', onKey);
      photoModalEl.addEventListener('hidden.bs.modal', () => document.removeEventListener('keydown', onKey), { once: true });
    });

    /* ===== TEAM Swiper ===== */
    const teamSwiper = new Swiper('.nnTeamSwiper--minimal', {
      loop: true,
      speed: 700,
      grabCursor: true,
      spaceBetween: 16,
      autoplay: { delay: 2800, disableOnInteraction: false, pauseOnMouseEnter: true },
      navigation: { nextEl: '#teamNextMin', prevEl: '#teamPrevMin' },
      pagination: { el: '#team .swiper-pagination', clickable: true },
      slidesPerView: 1.15,
      breakpoints: {
        480: { slidesPerView: 1.6, spaceBetween: 16 },
        576: { slidesPerView: 2.1, spaceBetween: 16 },
        768: { slidesPerView: 2.6, spaceBetween: 18 },
        992: { slidesPerView: 3.1, spaceBetween: 18 },
        1200: { slidesPerView: 4, spaceBetween: 20 }
      },
      loopAdditionalSlides: 2
    });

    /* ===== Appointment + VIDEO PLAYLIST MODAL ===== */
    const APPOINTMENT_URL = 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment';
    const RECEPTION_TEL = '09604604604';

    function openGlass(title, html) {
      const m = document.getElementById('glassModal');
      const t = document.getElementById('modalTitle');
      const d = document.getElementById('modalDesc');
      if (!m || !t || !d) return;
      t.textContent = title; d.innerHTML = html;
      m.classList.add('show'); m.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden';
    }

    document.querySelectorAll('#team .btn-chip.book[data-name]').forEach(btn => {
      btn.addEventListener('click', (ev) => {
        ev.preventDefault();
        const name = btn.dataset.name || btn.closest('.nn-team-min')?.querySelector('.nn-name')?.textContent?.trim() || 'Therapist';
        openGlass(`Book ${name}`, `
          <p>Quick options:</p>
          <div class="d-flex flex-wrap gap-2 mt-1">
            <a class="btn btn-cta" href="tel:${RECEPTION_TEL}"><i class="fa-solid fa-phone me-1"></i> Call Reception</a>
            <a class="btn btn-chip" href="${APPOINTMENT_URL}" target="_blank" rel="noopener"><i class="fa-solid fa-calendar-check me-1"></i> Book Online</a>
          </div>
        `);
      });
    });

    (function () {
      const modalEl = document.getElementById('videoModal');
      const player = document.getElementById('nnVideoPlayer');
      const listEl = document.getElementById('nnVmList');
      const titleEl = document.getElementById('nnVmTitle');
      const countEl = document.getElementById('nnVmCount');
      const prevBtn = modalEl?.querySelector('.nn-vm-prev');
      const nextBtn = modalEl?.querySelector('.nn-vm-next');
      const bsModal = modalEl ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
      const FALLBACK_THUMB = 'assets/img/team/placeholder.jpg';

      let playlist = [];
      let current = 0;

      function normalizeItem(it) {
        if (!it || !it.src) return null;
        return {
          src: it.src,
          title: it.title || 'Video',
          type: it.type || 'video/mp4',
          poster: it.poster || it.thumb || '',
          thumb: it.thumb || it.poster || FALLBACK_THUMB,
          sub: it.sub || ''
        };
      }

      function setPlaylist(items, startIdx) {
        playlist = items.map(normalizeItem).filter(Boolean);
        if (!playlist.length) return;
        current = Math.max(0, Math.min(startIdx || 0, playlist.length - 1));
        renderList();
        load(current, true);
      }

      function renderList() {
        if (!listEl) return;
        listEl.innerHTML = playlist.map((it, i) => `
          <button class="nn-vm-item ${i === current ? 'active' : ''}" data-idx="${i}">
            <img class="nn-vm-thumb" src="${it.thumb || FALLBACK_THUMB}" alt="">
            <div class="nn-vm-text">
              <div class="nn-vm-item-title">${it.title || ('Video ' + (i + 1))}</div>
              ${it.sub ? `<div class="nn-vm-item-sub">${it.sub}</div>` : ''}
            </div>
          </button>
        `).join('');
        listEl.querySelectorAll('.nn-vm-item').forEach(btn => {
          btn.addEventListener('click', () => {
            const idx = Number(btn.dataset.idx || 0);
            load(idx, true);
          });
        });
      }

      function load(idx, autoplay) {
        if (!player || !playlist[idx]) return;
        current = idx;

        listEl?.querySelectorAll('.nn-vm-item').forEach((el, i) => el.classList.toggle('active', i === current));
        if (titleEl) titleEl.textContent = playlist[current].title || 'Video';
        if (countEl) countEl.textContent = (current + 1) + '/' + playlist.length;

        try { player.pause?.(); } catch (e) { }
        while (player.firstChild) { player.removeChild(player.firstChild); }
        if (playlist[current].poster) { player.setAttribute('poster', playlist[current].poster); }
        else { player.removeAttribute('poster'); }

        const s = document.createElement('source');
        s.src = playlist[current].src;
        s.type = playlist[current].type || 'video/mp4';
        player.appendChild(s);
        player.load();

        if (autoplay) { player.play?.().catch(() => { }); }
      }

      function next() { load((current + 1) % playlist.length, true); }
      function prev() { load((current - 1 + playlist.length) % playlist.length, true); }

      player?.addEventListener('ended', () => { if (playlist.length > 1) next(); });

      prevBtn?.addEventListener('click', prev);
      nextBtn?.addEventListener('click', next);

      modalEl?.addEventListener('shown.bs.modal', () => {
        const onKey = (e) => { if (e.key === 'ArrowRight') next(); if (e.key === 'ArrowLeft') prev(); };
        document.addEventListener('keydown', onKey);
        modalEl.addEventListener('hidden.bs.modal', () => document.removeEventListener('keydown', onKey), { once: true });
      });

      modalEl?.addEventListener('hidden.bs.modal', () => {
        try { player.pause?.(); } catch (e) { }
        player.removeAttribute('src');
        while (player.firstChild) { player.removeChild(player.firstChild); }
      });

      document.querySelectorAll('.nn-btn-play').forEach(btn => {
        btn.addEventListener('click', () => {
          const card = btn.closest('.nn-video-card');
          const srcEl = card?.querySelector('source');
          const vidEl = card?.querySelector('video');
          const title = card?.dataset?.title || card?.querySelector('h5')?.textContent || 'Service Video';
          const poster = vidEl?.getAttribute('poster') || '';
          const src = srcEl?.src || '';
          if (!src) return;
          setPlaylist([{ src, title, poster, thumb: poster, sub: 'Service' }], 0);
          bsModal?.show();
        });
      });

      document.querySelectorAll('#team .btn-chip.watch').forEach(btn => {
        btn.addEventListener('click', () => {
          const card = btn.closest('.nn-team-min');
          const nameEl = card?.querySelector('.nn-name');
          const name = (nameEl?.textContent || 'Consultant').trim();
          const avatarSrc = card?.querySelector('.nn-avatar')?.getAttribute('src') || FALLBACK_THUMB;

          let items = [];
          const raw = card?.dataset?.videos;

          if (raw) {
            try {
              const arr = JSON.parse(raw);
              if (Array.isArray(arr)) {
                items = arr.map(o => ({
                  src: o.src,
                  title: o.title || name + ' — Video',
                  thumb: o.thumb || avatarSrc,
                  poster: o.poster || o.thumb || avatarSrc,
                  sub: o.sub || 'Consultant'
                })).filter(it => it.src);
              }
            } catch (e) { }
          }

          if (!items.length) {
            const src = card?.dataset?.video || '';
            if (src) {
              items = [{ src, title: name + ' — Intro', thumb: avatarSrc, poster: avatarSrc, sub: 'Consultant' }];
            }
          }

          if (!items.length) return;
          setPlaylist(items, 0);
          bsModal?.show();
        });
      });
    })();

    // Bios via glass modal
    document.querySelectorAll('#team .btn-chip.bio').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.bio;
        const name = btn.closest('.nn-team-min')?.querySelector('.nn-name')?.textContent?.trim() || 'Team Member';
        const html = teamBios[key] || '<p>Details coming soon.</p>';
        openGlass(name, html);
      });
    });

    // Footer year + back-to-top
    (function () {
      const y = document.getElementById('nnYear'); if (y) y.textContent = new Date().getFullYear();
      const t = document.getElementById('toTop');
      const showTop = () => { if (window.scrollY > 240) t?.classList.add('show'); else t?.classList.remove('show'); };
      document.addEventListener('scroll', showTop, { passive: true }); showTop();
      t?.querySelector('button')?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    })();

    // Remove inline onerror attrs from avatars
    document.querySelectorAll('img.nn-avatar[onerror]').forEach(el => el.removeAttribute('onerror'));
  </script>

  <!-- (Optional) Extra safety: ensure year updates even if earlier block was removed -->
  <script>
    (function () {
      const yearEl = document.getElementById('nnYear');
      if (yearEl) yearEl.textContent = new Date().getFullYear();
    })();
  </script>
</body>

</html>