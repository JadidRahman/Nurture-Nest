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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Libraries -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root{
      /* Brand tokens */
      --nn-dark:#0b0b0d; --nn-bg:#fafaff; --nn-card:#ffffff; --nn-text:#17171b; --nn-muted:#6b6f7b;
      --nn-accent:#7c83ff; --nn-accent-2:#a8afff; --nn-pink:#ff5c8d;
      --nn-radius:20px; --nn-shadow:0 12px 36px rgba(16, 21, 60, .12); --nn-shadow-lg:0 18px 60px rgba(16, 21, 60, .16);
      /* Layout scale */
      --space-1:.5rem; --space-2:1rem; --space-3:1.5rem; --space-4:2rem; --space-5:3rem; --space-6:4.5rem;
      --section-pad-y: clamp(3rem, 6vw, 5rem);
      --sticky-top-offset: 6rem; /* navbar height padding */
    }

    *{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{ margin:0; font-family:"Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; color:var(--nn-text); background:var(--nn-bg); }
    a{color:inherit; text-decoration:none}
    img{max-width:100%; display:block}

    /* Accessible skip link */
    .visually-hidden-focusable:not(:focus):not(:focus-within){
      position:absolute;
      width:1px;
      height:1px;
      padding:0;
      margin:-1px;
      overflow:hidden;
      clip:rect(0,0,0,0);
      white-space:nowrap;
      border:0;
    }

    /*================ NAVBAR ================*/
    .navbar-dark{ position:fixed; inset:0 0 auto 0; z-index:1000; background:rgba(11,11,13,.72); backdrop-filter:blur(12px); border-bottom:1px solid rgba(255,255,255,.06); transition:background .3s ease, border-color .3s ease, box-shadow .3s ease; }
    .navbar-dark.scrolled{ background:rgba(11,11,13,.9); box-shadow:0 8px 30px rgba(0,0,0,.25); }
    .navbar-brand{ letter-spacing:.2px }
    .navbar-dark .nav-link{ color:#e6e8f0; margin:0 .5rem; font-weight:500; opacity:.92 }
    .navbar-dark .nav-link:hover{ color:var(--nn-accent) }
    .btn-cta{ background:linear-gradient(90deg, var(--nn-pink), #ff8fb4); color:#fff; border:none; border-radius:999px; padding:.48rem 1.15rem; font-weight:700; letter-spacing:.2px; transition:transform .25s ease, filter .25s ease; box-shadow:0 10px 26px rgba(255, 92, 141, .25); }
    .btn-cta:hover{ transform:translateY(-2px) }

    /*================ GENERIC SECTION WRAPPERS (designable) ================*/
    .section{ padding: var(--section-pad-y) 0; position:relative; }
    .section .section-head{ max-width: 640px; }
    .section-head .eyebrow{ display:inline-block; font-weight:700; letter-spacing:.12em; text-transform:uppercase; font-size:.76rem; color:var(--nn-accent); }
    .section-head h2{ font-weight:800; letter-spacing:-.02em }
    .section-head p{ color:#8a8fa0 }
    .section-divider{ height:1px; background:linear-gradient(90deg, transparent, rgba(11,11,13,.08), transparent); margin: var(--space-4) 0; }

    /* Utility: flip columns on lg+ */
    .flip-lg .col-main{ order:2 }
    .flip-lg .col-aside{ order:1 }

    /*================ HERO (with video carousel) ================*/
    .hero{
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: center;
      color: #fff;
      padding-top: 4.5rem;
      position: relative;
      overflow: hidden;
      isolation: isolate;
      background: linear-gradient(180deg, #0b0b0d 0%, #181923 100%);
    }

    .hero-content {
      position: relative;
      z-index: 10;
      padding: 2rem 1rem;
    }

    .headline{ font-weight:800; line-height:1.05; letter-spacing:-.02em }
    .text-gradient{ background:linear-gradient(90deg, #ffffff 0%, #cfd3ff 35%, var(--nn-accent) 70%, #fff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-size:200% 100%; animation:shine 9s linear infinite; }
    @keyframes shine{ from{background-position:0 0} to{background-position:200% 0} }

    .hero-rotator{
      display:inline-block;
    }

    /* Hero Video Carousel */
    .hero-video-carousel {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
    }

    .hero-video-carousel .swiper-slide {
      position: relative;
      overflow: hidden;
    }

    .hero-video-carousel video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.4;
      transition: opacity 1s ease;
    }

    .hero-video-carousel .swiper-slide-active video {
      opacity: 0.7;
    }

    .hero-video-carousel .video-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 2rem;
      background: linear-gradient(transparent, rgba(0,0,0,0.7));
      text-align: left;
      transform: translateY(100%);
      transition: transform 0.5s ease;
    }

    .hero-video-carousel .swiper-slide-active .video-overlay {
      transform: translateY(0);
    }

    .hero-video-carousel .video-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .hero-video-carousel .video-description {
      font-size: 0.9rem;
      opacity: 0.8;
    }

    .hero-video-carousel .swiper-pagination {
      bottom: 20px;
    }

    .hero-video-carousel .swiper-pagination-bullet {
      width: 12px;
      height: 12px;
      background: rgba(255,255,255,0.5);
      opacity: 1;
    }

    .hero-video-carousel .swiper-pagination-bullet-active {
      background: var(--nn-accent);
    }

    /* Notice Carousel */
    .notice-carousel-container {
      position: fixed;
      bottom: -100%;
      left: 0;
      width: 100%;
      background: rgba(11, 11, 13, 0.95);
      backdrop-filter: blur(20px);
      border-top: 1px solid rgba(255,255,255,0.1);
      z-index: 999;
      transition: bottom 0.8s cubic-bezier(0.23, 1, 0.32, 1);
      padding: 1rem 0;
    }

    .notice-carousel-container.active {
      bottom: 0;
    }

    .notice-carousel {
      width: 100%;
      height: 180px;
    }

    .notice-carousel .swiper-slide {
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 16px;
      overflow: hidden;
      position: relative;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notice-carousel .swiper-slide:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    }

    .notice-carousel .swiper-slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .notice-carousel .notice-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 1rem;
      background: linear-gradient(transparent, rgba(0,0,0,0.8));
      color: white;
      transform: translateY(100%);
      transition: transform 0.3s ease;
    }

    .notice-carousel .swiper-slide:hover .notice-overlay {
      transform: translateY(0);
    }

    .notice-carousel .notice-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.25rem;
    }

    .notice-carousel .notice-date {
      font-size: 0.8rem;
      opacity: 0.8;
    }

    .notice-close {
      position: absolute;
      top: 10px;
      right: 15px;
      background: transparent;
      border: none;
      color: white;
      font-size: 1.2rem;
      cursor: pointer;
      z-index: 10;
    }

    /* Scroll indicator */
    .scroll-indicator {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
      color: rgba(255,255,255,0.7);
      font-size: 0.9rem;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: bounce 2s infinite;
    }

    .scroll-indicator i {
      margin-top: 5px;
      font-size: 1.2rem;
    }

    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {
        transform: translateY(0) translateX(-50%);
      }
      40% {
        transform: translateY(-10px) translateX(-50%);
      }
      60% {
        transform: translateY(-5px) translateX(-50%);
      }
    }

    /*================ VIDEO CAROUSEL (separated component) ================*/
    #hero-videos{ background:linear-gradient(180deg, #0f1018 0%, #151727 100%); color:#fff; }
    #hero-videos .section-head h2{ background:linear-gradient(90deg, #dfe4ff, #f0e9ff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .video-frame{ position:relative; overflow:hidden; border-radius:24px; box-shadow:var(--nn-shadow-lg); }
    .video-frame video{ width:100%; height:auto; display:block; border-radius:24px; transition:transform 1s ease, opacity 1s ease }
    .video-frame:hover video{ transform:scale(1.02); opacity:.97 }
    .carousel-footer{ display:inline-flex; gap:.6rem; align-items:center; color:#fff; background:rgba(255,255,255,.10); padding:.55rem 1.1rem; border-radius:999px; backdrop-filter:blur(10px); border:1px solid rgba(255,255,255,.12) }
    .carousel-footer .btn{ --bs-btn-padding-y:.25rem; --bs-btn-padding-x:.55rem }
    .swiper-pagination-bullets .swiper-pagination-bullet{ background:#fff; opacity:.4 }
    .swiper-pagination-bullet-active{ opacity:1 }

    /* === Full-width feature cards (centered top icon) === */
    .feature-fullbleed{ background:linear-gradient(180deg,#ffffff 0%, #fafaff 100%); padding: var(--section-pad-y) 0; }
    .feature-row{ row-gap:1.2rem; }
    .feature-col{ padding: 2.2rem 1rem 1rem; }
    .feature-card4{ position:relative; background:var(--nn-card); border:1px solid rgba(12,17,54,.06); border-radius:18px; padding:2.9rem 1.25rem 1.4rem; text-align:center; box-shadow:var(--nn-shadow); height:100%; transition:transform .25s ease, box-shadow .25s ease; }
    .feature-card4:hover{ transform:translateY(-6px); box-shadow:0 18px 48px rgba(16,21,60,.18); }
    .feature-card4 .icon-chip{ position:absolute; top:0; left:50%; transform:translate(-50%,-50%); width:64px; height:64px; border-radius:16px; display:grid; place-items:center; color:#fff; font-size:1.25rem; background:linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2)); box-shadow:0 10px 22px rgba(124,131,255,.35); }
    .feature-card4 h5{ font-weight:800; letter-spacing:-.2px; margin:.2rem 0 .15rem; }
    .feature-card4 .rule{ height:2px; width:64px; border-radius:999px; background:linear-gradient(90deg, rgba(124,131,255,.35), rgba(124,131,255,.12)); margin:.55rem auto 1rem; }
    .feature-card4 .body{ color:var(--nn-muted); line-height:1.7; font-size:.95rem; }

    /*================ WHY CHOOSE ================*/
    #whychoose{ position:relative; overflow:hidden }
    #whychoose .blob{ position:absolute; inset:auto auto -40% -20%; width:820px; height:820px; filter:blur(70px); background:radial-gradient(closest-side, rgba(124,131,255,.2), transparent 70%); pointer-events:none }
    .feature-card{ background:var(--nn-card); border-radius:18px; padding:1.4rem; box-shadow:var(--nn-shadow); text-align:center; }
    .icon-wrap{ width:56px; height:56px; border-radius:50%; display:grid; place-items:center; margin:0 auto .6rem; color:#fff; background:linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2)); box-shadow:0 6px 24px rgba(124,131,255,.35) }
    .welcome-card{ background:linear-gradient(135deg, #ffffff 0%, #f4f5ff 100%); border-left:6px solid var(--nn-accent); padding:2rem; border-radius:18px; box-shadow:var(--nn-shadow) }
    .btn-readmore{ background:var(--nn-pink); color:#fff; border:none; border-radius:999px; padding:.65rem 1.3rem; font-weight:700 }
    .btn-readmore:hover{ filter:brightness(1.05) }

    /*================ SERVICES =================*/
    #services{ background:linear-gradient(180deg,#fafaff 0%, #ffffff 100%) }
    .nn-video-card{ position:relative; border-radius:22px; overflow:hidden; height:300px; background:#000; box-shadow:var(--nn-shadow); transition:transform .25s ease, box-shadow .25s ease }
    .nn-video-card:hover{ transform:translateY(-8px); box-shadow:0 22px 52px rgba(124,131,255,.25) }
    .nn-video-card video{ width:100%; height:100%; object-fit:cover; opacity:.96; filter:brightness(1.05) }
    .nn-overlay{ position:absolute; inset:0; display:flex; flex-direction:column; justify-content:flex-end; gap:.6rem; padding:1.4rem; color:#fff; background:linear-gradient(180deg, rgba(0,0,0,.05) 0%, rgba(0,0,0,.75) 100%) }
    .nn-overlay h5{ font-weight:800; text-shadow:0 4px 12px rgba(0,0,0,.45) }
    .nn-btn-learn{ align-self:flex-start; background:linear-gradient(90deg, var(--nn-accent), var(--nn-accent-2)); color:#fff; border:none; padding:.52rem 1.15rem; border-radius:999px; font-weight:700; letter-spacing:.2px; box-shadow:0 8px 22px rgba(124,131,255,.38); position:relative; overflow:hidden }
    .nn-btn-learn::after{ content:""; position:absolute; inset:0; left:-120%; background:linear-gradient(120deg, rgba(255,255,255,.35), transparent 60%); transition:transform .45s }
    .nn-btn-learn:hover::after{ transform:translateX(220%) }
    .nn-btn-play{ align-self:flex-start; background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.35); padding:.52rem 1.0rem; border-radius:999px; font-weight:700; letter-spacing:.2px; backdrop-filter:blur(6px) }
    .nn-btn-play:hover{ background:rgba(255,255,255,.22) }

    /*================ GLASS MODAL =================*/
    .nn-glass-modal{ position:fixed; inset:0; display:none; justify-content:center; align-items:center; background:rgba(11,11,13,.64); backdrop-filter:blur(12px); z-index:9999 }
    .nn-glass-modal.show{ display:flex }
    .nn-glass-content{ width:min(720px,92vw); max-height:min(78vh,820px); background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.22); border-radius:20px; padding:2rem; color:#fff; box-shadow:0 0 38px rgba(124,131,255,.32) }
    .nn-glass-content h3{ background:linear-gradient(90deg, #dfe4ff, #f0e9ff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-weight:800 }
    .nn-modal-body{ max-height:calc(78vh - 140px); overflow:auto }
    .nn-modal-body p, .nn-modal-body li{ color:#eef2ff }
    .nn-close{ position:absolute; top:14px; right:18px; background:transparent; border:none; color:#fff; font-size:1.5rem; opacity:.9 }

    /*================ TAKE TOUR (banner + album) =================*/
    #tour{ background:linear-gradient(180deg,#ffffff 0%, #f6f7ff 100%); }
    .nn-tour-hero{ position:relative; overflow:hidden; border-radius:24px; background:#0f1018; color:#fff; padding: clamp(1.8rem, 5vw, 3rem); box-shadow: var(--nn-shadow-lg); }
    .nn-tour-hero .bg{ position:absolute; inset:0; background-image:url('assets/img/tour/banner.jpg'); background-size:cover; background-position:center; filter:brightness(.78); opacity:.55; }
    .nn-tour-hero::after{ content:""; position:absolute; inset:0; pointer-events:none; background: radial-gradient(60% 80% at 85% 20%, rgba(124,131,255,.28), transparent 60%), linear-gradient(180deg, rgba(0,0,0,.35), rgba(0,0,0,.2)); }
    .nn-tour-hero .content{ position:relative; z-index:2; }
    .nn-tour-title{ font-weight:800; letter-spacing:-.02em; margin:0 0 .35rem; background:linear-gradient(90deg,#dfe4ff, #a8afff 45%, #fff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .nn-tour-sub{ color:#e6e9ff; opacity:.9; margin:0; }

    .nn-album-frame{ position:relative; z-index:2; background:linear-gradient(180deg,#f8f9ff 0%, #ffffff 100%); border:1px solid rgba(12,17,54,.06); border-radius:20px; padding:10px; box-shadow:var(--nn-shadow); --tour-delay: 3200ms; }
    .nnTourBannerSwiper{ width:100%; height: clamp(220px, 28vw, 340px); }
    .nnTourBannerSwiper .swiper-slide{ position:relative; border-radius:16px; overflow:hidden; background:#0b0b0d; height:100%; box-shadow:0 16px 38px rgba(16,21,60,.2); }
    .nn-album-img{ width:100%; height:100%; object-fit:cover; opacity:.98; }
    .nnTourBannerSwiper .swiper-slide.swiper-slide-active .nn-album-img{ animation: kbZoom var(--tour-delay) ease-in-out forwards; transform:scale(1.06); }
    @keyframes kbZoom{ from{ transform:scale(1.06) } to{ transform:scale(1.14) } }

    .nn-album-overlay{ position:absolute; inset:auto 0 0 0; display:flex; align-items:center; gap:.5rem; padding:.6rem .6rem; background:linear-gradient(180deg, rgba(0,0,0,.05), rgba(0,0,0,.55)); color:#fff; }
    .nn-album-caption{ font-weight:700; text-shadow:0 2px 8px rgba(0,0,0,.35); }
    .nn-album-btn{ margin-left:auto; background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.35); border-radius:999px; padding:.3rem .7rem; backdrop-filter:blur(6px) }

    .nn-album-nav{ position:absolute; top:10px; right:10px; display:flex; gap:.4rem; z-index:3 }
    .nn-album-nav .btn{ background:#eef1ff; border:1px solid rgba(12,17,54,.08); border-radius:999px; padding:.25rem .6rem }

    /* Photo modal */
    #photoModal .modal-content{ background:#0e0f16; color:#fff; border:0; border-radius:20px; }
    #photoModal .modal-body{ padding:0 }
    #photoModalImg{ width:100%; height:70vh; object-fit:contain; background:#0b0b0d; }
    #photoModal .pm-nav{ position:absolute; inset:auto 0 12px 0; display:flex; justify-content:center; gap:.6rem; }
    #photoModal .pm-nav .btn{ background:rgba(255,255,255,.14); color:#fff; border:1px solid rgba(255,255,255,.25); border-radius:999px; padding:.35rem .8rem; backdrop-filter:blur(6px) }

    /*================ UTILITIES =================*/
    .lead-muted{ color:#8a8fa0 }
    :focus-visible{ outline:3px solid var(--nn-accent); outline-offset:2px; border-radius:8px }
    @media (max-width:576px){ .nn-video-card{ height:260px } #photoModalImg{ height:60vh } }
    @media (prefers-reduced-motion: reduce){ *{ animation:none!important; transition:none!important } }

    /* ======== TEAM (Compact Vertical Cards) ======== */
    #team{background:#fff}
    .nnTeamSwiper--minimal{padding:4px}
    .nnTeamSwiper--minimal .swiper-slide{height:auto}

    .nn-team-min{
      position:relative;
      display:flex; flex-direction:column; align-items:center; gap:.7rem;
      background:#fff; border:1px solid rgba(12,17,54,.08);
      border-radius:18px; padding:1rem 1rem 1.1rem; height:100%;
      box-shadow:0 4px 16px rgba(16,21,60,.06);
      transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
      overflow:hidden;
    }
    .nn-team-min::before{
      content:""; position:absolute; inset:-40% -40% auto auto; height:140px; width:140px;
      background:radial-gradient(closest-side, rgba(124,131,255,.18), transparent 70%);
      filter:blur(18px); pointer-events:none;
    }
    .nn-team-min:hover{ transform:translateY(-3px); box-shadow:0 10px 28px rgba(16,21,60,.14); border-color:rgba(12,17,54,.16) }

    .nn-ava-wrap{
      position:relative; width:112px; height:112px; border-radius:999px;
      padding:3px; background:conic-gradient(from 210deg at 50% 50%, var(--nn-accent), var(--nn-pink), var(--nn-accent));
      box-shadow:0 8px 28px rgba(124,131,255,.25);
    }
    .nn-ava-wrap::after{
      content:""; position:absolute; inset:6px; border-radius:inherit;
      box-shadow:inset 0 0 0 1px rgba(12,17,54,.06);
    }
    .nn-avatar{
      width:100%; height:100%; border-radius:inherit; object-fit:cover; display:block;
      background:#f4f6ff;
    }

    .nn-info{ min-width:0; display:flex; flex-direction:column; align-items:center; gap:.35rem; text-align:center }
    .nn-name{ font-weight:800; margin:0; line-height:1.1; letter-spacing:-.2px; font-size:1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:14rem }
    .nn-role{
      display:inline-block;
      padding:.28rem .70rem;
      font-size:.86rem;
      line-height:1.2;
      text-align:center;
      color:#4a4f63;
      background:linear-gradient(180deg,#ffffff,#f7f8ff);
      border:1px solid rgba(12,17,54,.10);
      border-radius:999px;
      max-width:100%;
      white-space:normal;
      overflow:visible;
      text-overflow:clip;
      word-break:break-word;
      overflow-wrap:anywhere;
      min-height:calc(2 * 1.2em + .56rem);
    }

    .nn-actions{ display:flex; gap:.4rem; flex-wrap:wrap; justify-content:center }
    .btn-chip{
      --pad-y:.34rem; --pad-x:.7rem;
      border:1px solid rgba(12,17,54,.10); border-radius:999px;
      padding:var(--pad-y) var(--pad-x); line-height:1; font-weight:700; font-size:.84rem;
      display:inline-flex; align-items:center; gap:.4rem; background:#fff;
    }
    .btn-chip i{ font-size:.95em }
    .btn-chip.book{ border-color:transparent; background:linear-gradient(90deg,var(--nn-accent),var(--nn-accent-2)); color:#fff; box-shadow:0 8px 22px rgba(124,131,255,.30) }
    .btn-chip.ghost{ background:#fff }
    .btn-chip:hover{ filter:brightness(1.03) }

    .team-nav-min .btn{ border-radius:999px }
    .team-nav-min .btn:active{ transform:translateY(1px) }

    @media (max-width:576px){
      .nn-ava-wrap{ width:96px; height:96px }
      .btn-chip span{ display:none } /* icon-only on phones */
    }

    /* =================== VIDEO MODAL (Playlist) =================== */
    .nn-vm{ position:relative; background:#0e0f16; }
    .nn-vm-close{ position:absolute; right:.75rem; top:.75rem; z-index:5 }
    .nn-vm-body{ display:flex; gap:14px; padding:1rem 1rem 1.1rem 1rem; }
    .nn-vm-player{ flex:1; min-width:0; display:flex; flex-direction:column; gap:.6rem }
    .nn-vm-ratio video{ width:100%; height:100%; display:block; background:#000; border-radius:14px }
    .nn-vm-controls{
      display:flex; align-items:center; gap:.5rem;
      background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
      padding:.4rem .5rem; border-radius:999px;
    }
    .nn-vm-controls .btn{
      background:rgba(255,255,255,.12); color:#fff; border:1px solid rgba(255,255,255,.22);
      border-radius:999px; padding:.25rem .55rem;
    }
    .nn-vm-title{ flex:1; min-width:0; text-align:center; font-weight:700; letter-spacing:.2px }
    .nn-vm-title #nnVmTitle{ display:inline-block; max-width:60%; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
    .nn-vm-count{ opacity:.7; margin-left:.45rem; font-weight:600; font-size:.85rem }
    .nn-vm-list{
      width:min(320px, 38vw);
      background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
      border-radius:14px; padding:.5rem; overflow:auto; max-height:70vh;
    }
    .nn-vm-item{
      display:flex; align-items:center; gap:.6rem; width:100%;
      background:transparent; border:0; color:#fff; text-align:left;
      padding:.45rem; border-radius:12px; transition:background .2s ease, transform .12s ease;
    }
    .nn-vm-item:hover{ background:rgba(255,255,255,.08) }
    .nn-vm-item.active{ background:rgba(124,131,255,.22); box-shadow:inset 0 0 0 1px rgba(124,131,255,.35) }
    .nn-vm-thumb{
      width:64px; height:40px; object-fit:cover; border-radius:8px;
      background:#000; border:1px solid rgba(255,255,255,.18)
    }
    .nn-vm-text{ display:flex; flex-direction:column; gap:2px; min-width:0 }
    .nn-vm-item-title{
      font-weight:700; font-size:.92rem; line-height:1.15;
      white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .nn-vm-item-sub{ font-size:.78rem; opacity:.75; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
    @media (max-width: 992px){
      .nn-vm-body{ flex-direction:column; }
      .nn-vm-list{ width:100%; max-height:38vh }
    }

    /* =================== PREMIUM FOOTER STYLES =================== */
    #nn-footer {
      background: linear-gradient(180deg, #0b0b0d 0%, #151727 100%);
      color: #e6e8f0;
      padding: 4rem 0 1.5rem;
      position: relative;
      overflow: hidden;
    }

    #nn-footer::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(800px 400px at 90% 10%, rgba(124,131,255,.15), transparent 60%),
        radial-gradient(600px 300px at 10% 90%, rgba(255,92,141,.1), transparent 50%);
      pointer-events: none;
    }

    .nn-footer-main {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2.5rem;
      margin-bottom: 2.5rem;
    }

    @media (min-width: 768px) {
      .nn-footer-main {
        grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
        gap: 2rem;
      }
    }

    /* Brand Section */
    .nn-footer-brand {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .nn-footer-logo {
      display: inline-flex;
      align-items: center;
      gap: .75rem;
      font-weight: 800;
      font-size: 1.5rem;
      letter-spacing: -0.02em;
      color: #fff;
      text-decoration: none;
      margin-bottom: 0.5rem;
    }

    .nn-footer-logo img {
      height: 42px;
      display: block;
      filter: brightness(0) invert(1);
    }

    .nn-footer-desc {
      color: #a8aab8;
      line-height: 1.6;
      max-width: 300px;
      margin-bottom: 0.5rem;
    }

    .nn-footer-social {
      display: flex;
      gap: 0.75rem;
      margin-top: 0.5rem;
    }

    .social-link {
      width: 40px;
      height: 40px;
      display: grid;
      place-items: center;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
      color: #e6e8f0;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .social-link:hover {
      background: var(--nn-accent);
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(124, 131, 255, 0.3);
    }

    /* Links Sections */
    .nn-footer-links {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .nn-footer-heading {
      font-weight: 700;
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
      color: #fff;
      position: relative;
      padding-bottom: 0.5rem;
    }

    .nn-footer-heading::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 30px;
      height: 2px;
      background: linear-gradient(90deg, var(--nn-accent), var(--nn-accent-2));
      border-radius: 2px;
    }

    .nn-footer-nav {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .nn-footer-nav li a {
      color: #a8aab8;
      text-decoration: none;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .nn-footer-nav li a::before {
      content: "›";
      color: var(--nn-accent);
      font-weight: bold;
      transition: transform 0.3s ease;
    }

    .nn-footer-nav li a:hover {
      color: #fff;
      transform: translateX(5px);
    }

    .nn-footer-nav li a:hover::before {
      transform: translateX(3px);
    }

    /* Contact Section */
    .nn-footer-contact {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .nn-contact-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: #a8aab8;
    }

    .nn-contact-item i {
      width: 16px;
      color: var(--nn-accent);
      font-size: 0.9rem;
    }

    .nn-contact-item a {
      color: #a8aab8;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .nn-contact-item a:hover {
      color: #fff;
    }

    /* Footer Bottom */
    .nn-footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 1.5rem;
    }

    .nn-footer-legal {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      align-items: center;
      justify-content: space-between;
      color: #8a8fa0;
      font-size: 0.9rem;
    }

    @media (min-width: 768px) {
      .nn-footer-legal {
        flex-direction: row;
      }
    }

    .nn-footer-legal-links {
      display: flex;
      gap: 1.5rem;
    }

    .nn-footer-legal-links a {
      color: #8a8fa0;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .nn-footer-legal-links a:hover {
      color: var(--nn-accent);
    }

    /* Back to top button */
    #toTop {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.3s ease;
    }

    #toTop.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    #toTop .btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--nn-accent), var(--nn-accent-2));
      color: #fff;
      border: none;
      display: grid;
      place-items: center;
      box-shadow: 0 6px 20px rgba(124, 131, 255, 0.4);
      transition: all 0.3s ease;
    }

    #toTop .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(124, 131, 255, 0.5);
    }
    
  </style>
</head>
<body>
  <!-- Skip link -->
  <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 px-3 py-2 bg-white rounded">Skip to content</a>

  <!-- Navbar -->
  <nav class="navbar navbar-dark navbar-expand-lg py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
        <img src="assets/img/logo.png" alt="Nurture Nest" style="height:36px;margin-right:10px" loading="lazy" decoding="async"> Nurture Nest
      </a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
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

  <!-- Hero with Video Carousel (single, fixed) -->
  <header class="hero">
    <!-- Video Carousel Background -->
    <div class="hero-video-carousel">
      <div class="swiper heroVideoSwiper">
        <div class="swiper-wrapper">
          <!-- VIDEO 1 -->
          <div class="swiper-slide">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/ABA.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="video-overlay">
              <div class="video-title">Early Intervention</div>
              <div class="video-description">Building foundations for lifelong learning</div>
            </div>
          </div>
          <!-- VIDEO 2 -->
          <div class="swiper-slide">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="images/vdo/EIP.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="video-overlay">
              <div class="video-title">Therapy Sessions</div>
              <div class="video-description">Personalized care for every child</div>
            </div>
          </div>
          <!-- VIDEO 3 -->
          <div class="swiper-slide">
            <video autoplay muted loop playsinline preload="metadata">
              <source src="assets/video/teaser/teaser3.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="video-overlay">
              <div class="video-title">Play-Based Learning</div>
              <div class="video-description">Fun activities that promote development</div>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>

    <!-- Hero Content -->
    <main id="main" class="hero-content" data-aos="fade-up">
      <h1 class="headline display-5 mb-3 text-gradient">
        Changing Lives Through
        <br class="d-none d-md-block">
        <span>
          Care &amp;
          <span id="heroRotator" class="hero-rotator" aria-live="polite">Early Intervention</span>
        </span>
      </h1>
      <p class="lead text-white-50 mb-0">Guiding children to communicate, focus, and thrive – with compassion and science.</p>
    </main>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
      Scroll for more
      <i class="fa-solid fa-chevron-down"></i>
    </div>
  </header>

  <!-- Notice Carousel -->
  <div class="notice-carousel-container" id="noticeCarousel">
    <button class="notice-close" id="noticeClose">
      <i class="fa-solid fa-times"></i>
    </button>
    <div class="swiper notice-carousel">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <img src="images/bg.png" alt="Upcoming Workshop">
          <div class="notice-overlay">
            <div class="notice-title">Parent Workshop: Understanding Autism</div>
            <div class="notice-date">March 15, 2025</div>
          </div>
        </div>
        <div class="swiper-slide">
          <img src="images/bg_01.jpg" alt="Summer Program">
          <div class="notice-overlay">
            <div class="notice-title">Summer Program Registration Open</div>
            <div class="notice-date">April 1-30, 2025</div>
          </div>
        </div>
        <div class="swiper-slide">
          <img src="images/bg_2_1.jpg" alt="New Services">
          <div class="notice-overlay">
            <div class="notice-title">New Occupational Therapy Services</div>
            <div class="notice-date">Available Now</div>
          </div>
        </div>
        <div class="swiper-slide">
          <img src="images/ahem.jpg" alt="Community Event">
          <div class="notice-overlay">
            <div class="notice-title">Community Awareness Day</div>
            <div class="notice-date">May 20, 2025</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Separated Video Carousel Section -->
  <section id="hero-videos" class="section">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-5 col-aside">
          <div class="section-head" data-aos="fade-right">
            <span class="eyebrow">Inside Nurture Nest</span>
            <h2 class="mt-2 mb-2">See Our Work in Motion</h2>
            <p class="mb-3">Short clips highlighting therapy, play-based learning, and parent collaboration. Use the arrows or dots to browse.</p>
            <div class="carousel-footer mt-2">
              <div id="videoCaption" class="me-2 small">Early Support Changes Everything</div>
              <div>
                <button class="btn btn-sm text-white me-1 prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="btn btn-sm text-white next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7 col-main" data-aos="fade-left">
          <div class="video-frame">
            <div class="swiper videoSwiper" aria-roledescription="carousel">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <video autoplay muted loop playsinline preload="metadata" aria-label="Children therapy session" poster="assets/video/posters/hero1.jpg">
                    <source src="images/vdo/EIP.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
                <div class="swiper-slide">
                  <video autoplay muted loop playsinline preload="metadata" aria-label="Parent guidance & early intervention" poster="assets/video/posters/hero2.jpg">
                    <source src="assets/video/1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
                <div class="swiper-slide">
                  <video autoplay muted loop playsinline preload="metadata" aria-label="Play-based learning activities" poster="assets/video/posters/hero3.jpg">
                    <source src="assets/video/1.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FULL-WIDTH VALUES / FEATURES ===== -->
  <section id="about" class="feature-fullbleed py-4">
    <div class="container-fluid px-0">
      <div class="row feature-row">
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-user-doctor"></i></div>
            <h5>Certified Therapists</h5>
            <div class="rule"></div>
            <div class="body">Led by a Behaviour Analyst with 25+ years' UK/NHS experience. Our OT and Speech therapists are internationally trained and certified.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></div>
            <h5>Special Educators</h5>
            <div class="rule"></div>
            <div class="body">Individualized instruction and behaviour support with families. Educators design IEPs, use assistive tech, and track measurable progress.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-children"></i></div>
            <h5>Early Intervention Program</h5>
            <div class="rule"></div>
            <div class="body">5-day program for ages 2.5-6 combining SLT, OT, and behaviour therapy. Includes pre-school activities plus monthly psych & nutrition consults.</div>
          </article>
        </div>
        <div class="col-12 col-xl-3 feature-col">
          <article class="feature-card4">
            <div class="icon-chip" aria-hidden="true"><i class="fa-solid fa-chalkboard-user"></i></div>
            <h5>Training & Workshops</h5>
            <div class="rule"></div>
            <div class="body">Regular sessions for parents and staff to understand behaviour and triggers. Practical skill-teaching workshops are available on request.</div>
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
          <p class="lead-muted mb-4">Every child is unique - we personalize therapy plans to unlock potential through science and compassion.</p>

          <div class="row g-3">
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-clipboard-list"></i></div>
                <h6 class="mt-2 mb-0 text-center">Individualized Plans</h6>
                <p class="sub mt-1 mb-0 text-center">Tailored programs designed to meet each child's unique needs.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-user-doctor"></i></div>
                <h6 class="mt-2 mb-0 text-center">Qualified Experts</h6>
                <p class="sub mt-1 mb-0 text-center">A multidisciplinary team of therapists, full time child Psychiatrist, psychologists, and specialists.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-people-roof"></i></div>
                <h6 class="mt-2 mb-0 text-center">Family Support</h6>
                <p class="sub mt-1 mb-0 text-center">Parenting workshops and caregiver training to empower families in their journey.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="feature-card h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrap"><i class="fa-solid fa-hand-holding-heart"></i></div>
                <h6 class="mt-2 mb-0 text-center">Comprehensive Packages</h6>
                <p class="sub mt-1 mb-0 text-center">Inclusive of therapy, consultation, and support services under one roof.</p>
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
            <p class="mb-2">We're the child development unit of Bangladesh Psychiatric Care Ltd - the first comprehensive mental-health consultation centre in Bangladesh. Since 2021, we've provided specialized care and training for families across Dhaka and beyond.</p>
            <p class="mb-3">Our team of psychiatrists, psychologists, occupational and speech therapists collaborate to deliver holistic, evidence-based care - unlocking each child's potential in one nurturing environment.</p>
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
          <h2 class="mb-2">Certified <span style="background:linear-gradient(90deg,var(--nn-accent),var(--nn-accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Therapist</span></h2>
          <p class="text-muted mb-0 small">Compact view — photo on top, quick book &amp; video actions.</p>
        </div>
        <div class="team-nav-min">
          <button class="btn btn-sm btn-light border" id="teamPrevMin" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
          <button class="btn btn-sm btn-light border" id="teamNextMin" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250031106" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="irin"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250035335" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="sonia"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="tajrian"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="farhana_c"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030103" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="tahmina"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030107" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="mouly"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <a
                  class="btn btn-chip book"
                  href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030680"
                  target="_blank" rel="noopener"
                >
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030098" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="rahima"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
                <a class="btn btn-chip book" href="http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment?P80_DOCTOR_NO=DR250030099" target="_blank" rel="noopener">
                  <i class="fa-solid fa-calendar-check"></i><span>Book</span>
                </a>
                <button class="btn btn-chip ghost watch" type="button"><i class="fa-solid fa-play"></i><span>Video</span></button>
                <button class="btn btn-chip ghost bio" type="button" data-bio="mamun"><i class="fa-regular fa-id-card"></i><span>Bio</span></button>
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
        <h2 class="mb-2">Our <span style="background:linear-gradient(90deg,var(--nn-accent),var(--nn-accent-2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Services</span></h2>
        <p class="lead-muted mx-auto" style="max-width:760px">Each therapy service is designed to help your child grow — emotionally, socially, and developmentally. Click <strong>Learn More</strong> to explore.</p>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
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
                <button class="nn-btn-play" type="button" aria-label="Play service video"><i class="fa-solid fa-play me-1"></i> Watch</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Glass Modal -->
    <div id="glassModal" class="nn-glass-modal" aria-hidden="true">
      <div class="nn-glass-content position-relative" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button class="nn-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        <h3 id="modalTitle" class="mb-3"></h3>
        <div id="modalDesc" class="nn-modal-body"></div>
      </div>
    </div>
  </section>

  <!-- =================== VIDEO MODAL (Playlist) =================== -->
  <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content nn-vm bg-dark text-white rounded-4 border-0">
        <button type="button" class="btn-close btn-close-white nn-vm-close" data-bs-dismiss="modal" aria-label="Close"></button>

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

  <!-- TAKE TOUR -->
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
                <button type="button" id="openAlbumBtn" class="btn nn-album-btn"><i class="fa-solid fa-image me-1"></i> Open Album</button>
                <a href="#contact" class="btn btn-cta"><i class="fa-solid fa-calendar-check me-1"></i> Book a Visit</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="nn-album-frame" data-aos="fade-left" data-aos-delay="100">
              <div class="nn-album-nav d-none d-sm-flex">
                <button class="btn btn-sm" id="tourPrev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="btn btn-sm" id="tourNext" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
              </div>

              <div class="swiper nnTourBannerSwiper">
                <div class="swiper-wrapper">
                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/01.jpg" data-cap="Reception &amp; Welcome">
                    <img class="nn-album-img" src="images/ph/152A4386.jpg" alt="Nurture Nest Reception" onerror="this.src='assets/img/team/placeholder.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Reception &amp; Welcome</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/02.jpg" data-cap="Sensory Gym">
                    <img class="nn-album-img" src="images/ph/152A4387.jpg" alt="Sensory Gym" onerror="this.src='assets/img/team/placeholder.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Sensory Gym</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/03.jpg" data-cap="Occupational Therapy">
                    <img class="nn-album-img" src="assets/img/tour/03.jpg" alt="Occupational Therapy Room" onerror="this.src='assets/img/team/placeholder.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Occupational Therapy</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/04.jpg" data-cap="Speech &amp; Language">
                    <img class="nn-album-img" src="assets/img/tour/04.jpg" alt="Speech and Language Room" onerror="this.src='assets/img/team/placeholder.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">Speech &amp; Language</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/05.jpg" data-cap="ABA Therapy">
                    <img class="nn-album-img" src="assets/img/tour/05.jpg" alt="ABA Therapy Room" onerror="this.src='assets/img/team/placeholder.jpg'">
                    <div class="nn-album-overlay">
                      <div class="nn-album-caption">ABA Therapy</div>
                      <button class="btn btn-sm nn-album-btn ms-auto nn-open-photo">View</button>
                    </div>
                  </div>

                  <div class="swiper-slide nn-album-slide" data-src="assets/img/tour/06.jpg" data-cap="Play &amp; Social">
                    <img class="nn-album-img" src="assets/img/tour/06.jpg" alt="Play and Social Area" onerror="this.src='assets/img/team/placeholder.jpg'">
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
        </div>
      </div>
    </div>
  </section>

  <!-- Photo Modal -->
  <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute m-3 end-0 top-0" data-bs-dismiss="modal" aria-label="Close"></button>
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
      <!-- Main Footer Content -->
      <div class="nn-footer-main">
        <!-- Logo & Description -->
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

        <!-- Contact Info -->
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

      <!-- Footer Bottom -->
      <div class="nn-footer-bottom">
        <div class="nn-footer-legal">
          <div>© <span id="nnYear">2025</span> Bangladesh Psychiatric Care Ltd. (BPCL) — Nurture Nest. All rights reserved.</div>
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

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    // AOS
    AOS.init({ duration: 900, once: true });

    // Navbar shadow on scroll
    const nav = document.querySelector('.navbar');
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 8);
    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Hero rotating text
    (function(){
      const el = document.getElementById('heroRotator');
      if(!el) return;
      const phrases = [
        'Early Intervention',
        'Therapy & Support',
        'Play-Based Learning',
        'Family-Centred Care'
      ];
      let idx = 0;
      setInterval(()=>{
        idx = (idx + 1) % phrases.length;
        el.textContent = phrases[idx];
      }, 4000);
    })();

    // ===== Hero Video Carousel =====
    const heroVideoSwiper = new Swiper('.heroVideoSwiper', {
      slidesPerView: 1,
      loop: true,
      autoplay: { delay: 6000, disableOnInteraction: false },
      pagination: { el: '.heroVideoSwiper .swiper-pagination', clickable: true },
      effect: 'fade',
      fadeEffect: { crossFade: true },
      speed: 1000
    });

    // ===== Notice Carousel =====
    const noticeCarousel = new Swiper('.notice-carousel', {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      autoplay: { delay: 4000, disableOnInteraction: false },
      breakpoints: {
        576: { slidesPerView: 2 },
        768: { slidesPerView: 3 },
        992: { slidesPerView: 4 }
      }
    });

    const noticeContainer = document.getElementById('noticeCarousel');
    const noticeClose = document.getElementById('noticeClose');
    let noticeShown = false;

    // Show notice carousel on mouse wheel scroll (desktop)
    window.addEventListener('wheel', (e) => {
      if (e.deltaY > 0 && !noticeShown) {
        noticeContainer.classList.add('active');
        noticeShown = true;
      }
    }, { passive: true });

    // Close notice carousel
    noticeClose.addEventListener('click', () => {
      noticeContainer.classList.remove('active');
    });

    // ===== Separated Video Swiper + captions (scoped to #hero-videos) =====
    const captions = [
      'Early Support Changes Everything',
      'Empowering Families Together',
      'Building Brighter Tomorrows'
    ];
    const videoSection = document.getElementById('hero-videos');
    const captionEl = document.getElementById('videoCaption');
    const swiper = new Swiper('#hero-videos .videoSwiper', {
      slidesPerView: 1,
      loop: true,
      autoplay: { delay: 8000, disableOnInteraction: false },
      pagination: { el: '#hero-videos .swiper-pagination', clickable: true },
      on: {
        slideChange: function(){
          if(captionEl) captionEl.textContent = captions[this.realIndex] || captions[0];
        }
      }
    });
    videoSection.querySelector('.prev').addEventListener('click', () => swiper.slidePrev());
    videoSection.querySelector('.next').addEventListener('click', () => swiper.slideNext());

    // Pause videos when out of view (perf)
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries)=>{
        entries.forEach(entry=>{
          const v = entry.target; if(!v) return;
          if(entry.isIntersecting){ v.play().catch(()=>{}); } else { v.pause(); }
        });
      }, { threshold: .25 });
      document.querySelectorAll('video').forEach(v=> io.observe(v));
    }

    // ===== Services modal data =====
    const modal = document.getElementById('glassModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');

    const serviceInfo = {
      "Assessment": `
        <p>
          A multi-disciplinary assessment by <strong>Child Psychiatrist, Child Psychologist, Speech &amp; Language Therapist, Behavioural Analyst, Occupational Therapist</strong> and <strong>Nutritionist</strong>.
          Thorough evaluations lead to individual recommendations and care plans. Sector-specific assessments include:
        </p>
        <ul>
          <li>IQ assessment</li>
          <li>Autism Spectrum Disorder assessment</li>
          <li>Speech &amp; Language assessment</li>
          <li>Behavioural assessment (ABA)</li>
          <li>Occupational &amp; Sensory assessment</li>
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
          A structured program (5 days/week) for ages 2.5-6 with pre-school activities by special educators, speech-language therapy, occupational therapy, behaviour therapy, and parenting counseling. Monthly psychiatric and nutrition consultations included.
        </p>
        <ul>
          <li>Psychiatric consultation (1 free/month)</li>
          <li>SLT &amp; OT (1 free session/week each)</li>
          <li>Behaviour therapy as needed</li>
          <li>Parenting counselling</li>
          <li>Nutritional consultation</li>
          <li>Optional meal &amp; daycare after hours</li>
          <li>Structured activities: gross motor, sensory integration, SEL, group play</li>
        </ul>
        <p>Nap room and quiet room available to reduce exhaustion.</p>
      `,
      "Applied Behavior Analysis (ABA)": `
        <p>
          Evidence-based therapy supervised by <strong>BCBA</strong> professionals to improve communication, social, and learning skills.
        </p>
        <p>
          <strong>Early Intensive Behavioral Intervention (EIBI)</strong> offers 20-40 hours/week for children starting at ≤3 years, typically continuing 2-3 years. We provide EIBI (2-5 yrs) focusing on foundational skills &amp; mainstream integration, and advanced ABA (6+) for academics, social and daily living skills.
        </p>
        <p>
          Behavior reduction programs address aggression, self-injury, and elopement. Programs begin with thorough assessments and individualized goals; parent &amp; staff training ensure progress across environments.
        </p>
      `,
      "Occupational Therapy (OT)": `
        <p>
          Builds independence through fine/gross motor coordination, motor planning &amp; execution, attention, task completion, and executive functions (memory, problem-solving, organization, planning) to boost academic and life performance.
        </p>
        <p>
          Experienced therapists (from CRP) deliver world-class OT with adequate equipment. Available via BPCL referral or direct scheduling.
        </p>
      `,
      "Speech-Language Therapy": `
        <p>
          Enhances speech, language, and communication skills via early intervention, articulation/fluency therapy, receptive &amp; expressive language therapy, and cognitive-communication work (memory, attention, problem-solving).
        </p>
        <p>
          Additional services: Swallowing &amp; Feeding Therapy and Oral Placement Therapy. Plans are personalized and accessible via EIP or consultant referral.
        </p>
      `,
      "Psychometric Testing": `
        <p>
          WPS-certified psychologists provide comprehensive assessments for cognitive, behavioral, and emotional development in children and adolescents.
        </p>
        <ul>
          <li><strong>ADOS-2</strong> - Gold standard for Autism Spectrum Disorders</li>
          <li><strong>IQ tests</strong> - WISC-V and WAIS-IV</li>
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
          <li>Emotional regulation &amp; self-confidence</li>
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
          <li>Homework help &amp; skill-building play</li>
        </ul>
      `,
      "Weekend Fun Activities": `
        <p>
          Friday and Saturday fun with <strong>music</strong>, <strong>art therapy</strong>,
          movie time, brainstorming challenges, group games, and outdoor activities - for
          children regularly engaged with Nurture Nest or temporarily attached.
        </p>
        <p>
          Exciting workshops promote learning through play, crafts, and exploration.
        </p>
      `
    };

    document.querySelectorAll('.nn-btn-learn').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        const card = btn.closest('.nn-video-card');
        const title = card?.dataset?.title || 'Service';
        modalTitle.textContent = title;
        modalDesc.innerHTML = serviceInfo[title] || '<p>Information coming soon.</p>';
        modal.classList.add('show');
        modal.setAttribute('aria-hidden','false');
        document.body.style.overflow='hidden';
      });
    });

    const closeIt = ()=>{
      modal.classList.remove('show');
      modal.setAttribute('aria-hidden','true');
      document.body.style.overflow='auto';
    };
    document.addEventListener('click', (e)=>{
      if(e.target.closest('.nn-close')) closeIt();
      if(e.target.id==='glassModal') closeIt();
    });

    // ===== Team Bios (reusing glass modal) =====
    const teamBios = {
      irin: `
        <p><strong>Clinical Lead</strong> guiding child development &amp; case management.</p>
        <ul>
          <li>Leads multidisciplinary care &amp; reviews</li>
          <li>Parent counselling &amp; long-term planning</li>
          <li>Focus: holistic, evidence-based pathways</li>
        </ul>
      `,
      sonia: `
        <p><strong>Special Education In-Charge</strong> focused on IEPs &amp; parent collaboration.</p>
        <ul>
          <li>Designs &amp; supervises individualized education plans</li>
          <li>Coaches families on strategies at home</li>
          <li>Monitors measurable progress</li>
        </ul>
      `,
      tajrian: `
        <p><strong>Special Educator</strong> supporting behaviour &amp; classroom learning.</p>
        <ul>
          <li>Behaviour shaping &amp; task analysis</li>
          <li>Attention, routines &amp; independence</li>
          <li>School readiness skills</li>
        </ul>
      `,
      farhana_c: `
        <p><strong>Special Educator</strong> with therapeutic education &amp; ABA support.</p>
        <ul>
          <li>Functional communication &amp; daily living</li>
          <li>ABA-aligned instruction</li>
          <li>Play-based social development</li>
        </ul>
      `,
      tahmina: `
        <p><strong>Pediatric Occupational Therapist</strong> (OT) working on sensory &amp; motor skills.</p>
        <ul>
          <li>Fine/gross motor, balance &amp; coordination</li>
          <li>Sensory processing &amp; self-regulation</li>
          <li>ADLs &amp; school participation</li>
        </ul>
      `,
      mouly: `
        <p><strong>Occupational &amp; Speech Therapist</strong> bridging motor, language &amp; feeding.</p>
        <ul>
          <li>Articulation &amp; language therapy</li>
          <li>Feeding/oral-motor intervention</li>
          <li>Sensory-motor integration</li>
        </ul>
      `,
      peu: `
        <p><strong>ABA Therapist</strong> delivering evidence-based behavioural intervention.</p>
        <ul>
          <li>EIBI programs &amp; skill acquisition</li>
          <li>Behaviour reduction plans</li>
          <li>Parent &amp; staff generalization</li>
        </ul>
      `,
      rahima: `
        <p><strong>ABA Therapist</strong> focusing on functional behaviour &amp; communication.</p>
        <ul>
          <li>Task analysis &amp; chaining</li>
          <li>Functional communication training</li>
          <li>Generalization across settings</li>
        </ul>
      `,
      mamun: `
        <p><strong>Audiologist &amp; Speech-Language Therapist</strong>.</p>
        <ul>
          <li>Hearing assessment &amp; management</li>
          <li>Language, fluency &amp; articulation therapy</li>
          <li>Parent guidance &amp; home programs</li>
        </ul>
      `
    };

    // ===== Tour banner album (right side) =====
    const tourSwiper = new Swiper('.nnTourBannerSwiper', {
      slidesPerView: 1,
      loop: true,
      spaceBetween: 8,
      autoplay: { delay: 2600, disableOnInteraction: false },
      effect: 'coverflow',
      coverflowEffect: { rotate: 20, stretch: 0, depth: 120, modifier: 1, slideShadows: false },
      pagination: { el: '.nnTourBannerSwiper .swiper-pagination', clickable: true },
    });
    document.getElementById('tourPrev')?.addEventListener('click', ()=> tourSwiper.slidePrev());
    document.getElementById('tourNext')?.addEventListener('click', ()=> tourSwiper.slideNext());

    // ===== Lightbox modal (open from slides or from button) =====
    const photoModalEl = document.getElementById('photoModal');
    const photoImg = document.getElementById('photoModalImg');
    const pmPrev = document.getElementById('pmPrev');
    const pmNext = document.getElementById('pmNext');
    const pmCounter = document.getElementById('pmCounter');
    const bsPhoto = photoModalEl ? new bootstrap.Modal(photoModalEl) : null;

    // Build album array from the banner slides
    const slideNodes = Array.from(document.querySelectorAll('.nnTourBannerSwiper .nn-album-slide'));
    const album = slideNodes.map(sl => ({ src: sl.dataset.src, cap: sl.dataset.cap || '' }));
    let albumIndex = 0;

    function openPhoto(idx){
      if(!photoImg || !album.length) return;
      albumIndex = ((idx % album.length) + album.length) % album.length;
      const item = album[albumIndex];
      photoImg.src = item.src || '';
      photoImg.alt = item.cap || 'Tour photo';
      if(pmCounter) pmCounter.textContent = (albumIndex+1) + ' / ' + album.length;
      bsPhoto?.show();
    }
    function nextPhoto(){ openPhoto(albumIndex + 1); }
    function prevPhoto(){ openPhoto(albumIndex - 1); }

    // Click on slide or "View" button opens modal at that slide
    slideNodes.forEach((sl, i)=>{
      sl.querySelector('.nn-open-photo')?.addEventListener('click', (e)=>{ e.stopPropagation(); openPhoto(i); });
      sl.addEventListener('click', ()=> openPhoto(i));
    });

    // "Open Album" button opens modal from current active slide
    document.getElementById('openAlbumBtn')?.addEventListener('click', ()=>{
      const real = tourSwiper.realIndex || 0;
      openPhoto(real);
    });

    pmNext?.addEventListener('click', nextPhoto);
    pmPrev?.addEventListener('click', prevPhoto);

    // keyboard nav when modal open
    photoModalEl?.addEventListener('shown.bs.modal', ()=>{
      const onKey = (e)=>{
        if(e.key === 'ArrowRight') nextPhoto();
        if(e.key === 'ArrowLeft') prevPhoto();
      };
      document.addEventListener('keydown', onKey);
      photoModalEl.addEventListener('hidden.bs.modal', ()=> document.removeEventListener('keydown', onKey), { once:true });
    });

    // ===== JS: Minimal Team Swiper + actions + VIDEO PLAYLIST MODAL =====
    // Init minimal team swiper (show more cards in view)
    const teamSwiperMin = new Swiper('.nnTeamSwiper--minimal', {
      slidesPerView: 1.35,
      spaceBetween: 10,
      loop: false,
      breakpoints: {
        576: { slidesPerView: 2.25, spaceBetween: 12 },
        768: { slidesPerView: 3.25, spaceBetween: 12 },
        1200:{ slidesPerView: 4.25, spaceBetween: 14 }
      },
      pagination: { el: '.nnTeamSwiper--minimal .swiper-pagination', clickable: true }
    });
    document.getElementById('teamPrevMin')?.addEventListener('click', ()=> teamSwiperMin.slidePrev());
    document.getElementById('teamNextMin')?.addEventListener('click', ()=> teamSwiperMin.slideNext());

    const APPOINTMENT_URL = 'http://103.219.160.253:2223/apex/r/bpcl_his/ati-csms165/online-dr-appointment';
    const RECEPTION_TEL   = '09604604604';

    function openGlass(title, html){
      const m  = document.getElementById('glassModal');
      const t  = document.getElementById('modalTitle');
      const d  = document.getElementById('modalDesc');
      if(!m || !t || !d) return;
      t.textContent = title; d.innerHTML = html;
      m.classList.add('show'); m.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden';
    }

    // Book (optional helper, keeps direct links working too)
    document.querySelectorAll('#team .btn-chip.book').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        // Let the main APEX link work; no preventDefault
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

    /* ================= VIDEO PLAYLIST MODAL (services + team) ================= */
    (function(){
      const modalEl   = document.getElementById('videoModal');
      const player    = document.getElementById('nnVideoPlayer');
      const listEl    = document.getElementById('nnVmList');
      const titleEl   = document.getElementById('nnVmTitle');
      const countEl   = document.getElementById('nnVmCount');
      const prevBtn   = modalEl?.querySelector('.nn-vm-prev');
      const nextBtn   = modalEl?.querySelector('.nn-vm-next');
      const bsModal   = modalEl ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
      const FALLBACK_THUMB = 'assets/img/team/placeholder.jpg';

      let playlist = [];
      let current  = 0;

      function normalizeItem(it){
        if(!it || !it.src) return null;
        return {
          src: it.src,
          title: it.title || 'Video',
          type: it.type || 'video/mp4',
          poster: it.poster || it.thumb || '',
          thumb: it.thumb || it.poster || FALLBACK_THUMB,
          sub:   it.sub || ''
        };
      }

      function setPlaylist(items, startIdx){
        playlist = items.map(normalizeItem).filter(Boolean);
        if(!playlist.length) return;
        current = Math.max(0, Math.min(startIdx || 0, playlist.length-1));
        renderList();
        load(current, true);
      }

      function renderList(){
        if(!listEl) return;
        listEl.innerHTML = playlist.map((it, i)=>`
          <button class="nn-vm-item ${i===current?'active':''}" data-idx="${i}">
            <img class="nn-vm-thumb" src="${it.thumb || FALLBACK_THUMB}" alt="">
            <div class="nn-vm-text">
              <div class="nn-vm-item-title">${it.title || ('Video ' + (i+1))}</div>
              ${it.sub ? `<div class="nn-vm-item-sub">${it.sub}</div>` : ''}
            </div>
          </button>
        `).join('');
        listEl.querySelectorAll('.nn-vm-item').forEach(btn=>{
          btn.addEventListener('click', ()=>{
            const idx = Number(btn.dataset.idx||0);
            load(idx, true);
          });
        });
      }

      function load(idx, autoplay){
        if(!player || !playlist[idx]) return;
        current = idx;

        if(listEl){
          listEl.querySelectorAll('.nn-vm-item').forEach((el,i)=>{
            el.classList.toggle('active', i===current);
          });
        }

        titleEl && (titleEl.textContent = playlist[current].title || 'Video');
        countEl && (countEl.textContent = (current+1) + '/' + playlist.length);

        try { player.pause?.(); } catch(e){}

        while(player.firstChild){ player.removeChild(player.firstChild); }
        if(playlist[current].poster){ player.setAttribute('poster', playlist[current].poster); }
        else { player.removeAttribute('poster'); }

        const s = document.createElement('source');
        s.src  = playlist[current].src;
        s.type = playlist[current].type || 'video/mp4';
        player.appendChild(s);
        player.load();

        if(autoplay){ player.play?.().catch(()=>{}); }
      }

      function next(){ load( (current+1) % playlist.length, true ); }
      function prev(){ load( (current-1+playlist.length) % playlist.length, true ); }

      // Autoplay next on end
      player?.addEventListener('ended', ()=>{ if(playlist.length>1) next(); });

      // Prev / Next buttons
      prevBtn?.addEventListener('click', prev);
      nextBtn?.addEventListener('click', next);

      // Keyboard arrows when modal open
      modalEl?.addEventListener('shown.bs.modal', ()=>{
        const onKey = (e)=>{
          if(e.key === 'ArrowRight') next();
          if(e.key === 'ArrowLeft')  prev();
        };
        document.addEventListener('keydown', onKey);
        modalEl.addEventListener('hidden.bs.modal', ()=> document.removeEventListener('keydown', onKey), { once:true });
      });

      // Cleanup on hide
      modalEl?.addEventListener('hidden.bs.modal', ()=>{
        try{ player.pause?.(); }catch(e){}
        player.removeAttribute('src');
        while(player.firstChild){ player.removeChild(player.firstChild); }
      });

      /* Wiring: Services "Watch" buttons - single item playlist */
      document.querySelectorAll('.nn-btn-play').forEach(btn=>{
        btn.addEventListener('click', ()=>{
          const card  = btn.closest('.nn-video-card');
          const srcEl = card?.querySelector('source');
          const vidEl = card?.querySelector('video');
          const title = card?.dataset?.title || card?.querySelector('h5')?.textContent || 'Service Video';
          const poster= vidEl?.getAttribute('poster') || '';
          const src   = srcEl?.src || '';
          if(!src) return;
          setPlaylist([{ src, title, poster, thumb: poster, sub: 'Service' }], 0);
          bsModal?.show();
        });
      });

      /* Wiring: Team "Video" chips - multi or single via data-videos / data-video */
      document.querySelectorAll('#team .btn-chip.watch').forEach(btn=>{
        btn.addEventListener('click', ()=>{
          const card      = btn.closest('.nn-team-min');
          const nameEl    = card?.querySelector('.nn-name');
          const name      = (nameEl?.textContent || 'Consultant').trim();
          const avatarSrc = card?.querySelector('.nn-avatar')?.getAttribute('src') || FALLBACK_THUMB;

          let items = [];
          const raw = card?.dataset?.videos;

          if(raw){
            try{
              const arr = JSON.parse(raw);
              if(Array.isArray(arr)){
                items = arr.map(o=>({
                  src: o.src,
                  title: o.title || name + ' - Video',
                  thumb: o.thumb || avatarSrc,
                  poster:o.poster || o.thumb || avatarSrc,
                  sub:   o.sub || 'Consultant'
                })).filter(it=>it.src);
              }
            }catch(e){}
          }

          if(!items.length){
            const src = card?.dataset?.video || '';
            if(src){
              items = [{
                src,
                title: name + ' - Intro',
                thumb: avatarSrc,
                poster: avatarSrc,
                sub: 'Consultant'
              }];
            }
          }

          if(!items.length) return;

          setPlaylist(items, 0);
          bsModal?.show();
        });
      });
    })();

    // Bios (open via glass modal)
    document.querySelectorAll('#team .btn-chip.bio').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        const key  = btn.dataset.bio;
        const name = btn.closest('.nn-team-min')?.querySelector('.nn-name')?.textContent?.trim() || 'Team Member';
        const html = teamBios[key] || '<p>Details coming soon.</p>';
        openGlass(name, html);
      });
    });

    // Footer year + back-to-top
    (function(){
      const y = document.getElementById('nnYear'); if(y) y.textContent = new Date().getFullYear();
      const t = document.getElementById('toTop');
      const showTop = () => { if(window.scrollY > 240) t?.classList.add('show'); else t?.classList.remove('show'); };
      document.addEventListener('scroll', showTop, {passive:true}); showTop();
      t?.querySelector('button')?.addEventListener('click', ()=> window.scrollTo({top:0, behavior:'smooth'}));
    })();
  </script>
</body>
</html>
