<!-- BPCL Premium Announcement Modal (White card, brand border, logo badge top-center, centered key lines) -->
<style>
  :root{
    --bpcl-blue:#2b59ff;
    --bpcl-orange:#f17252;
    --bpcl-green:#71bf44; /* brand green */
    --bpcl-ink:#0b1220;
    --bpcl-muted:#5b6473;
    --bpcl-border:#e9edf5;
    --bpcl-shadow: 0 28px 80px rgba(10,20,40,.22);
  }

  /* Backdrop (subtle, NOT glass) */
  .bpclm-backdrop{
    position:fixed;
    inset:0;
    z-index:999999;
    display:none;
    place-items:center;
    padding:18px;
    background: rgba(8,14,25,.55);
    animation: bpclmFade .18s ease forwards;
  }
  .bpclm-backdrop.show{ display:grid; }
  @keyframes bpclmFade{ from{opacity:0} to{opacity:1} }

  /* Card */
  .bpclm-card{
    width:min(920px,100%);
    border-radius:26px;
    background:#fff;
    box-shadow: var(--bpcl-shadow);
    position:relative;
    transform-origin:50% 20%;
    outline:none;
  }

  /* Premium brand frame */
  .bpclm-card::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:26px;
    padding:2px;
    background: linear-gradient(90deg, var(--bpcl-blue), var(--bpcl-orange), var(--bpcl-green));
    -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    pointer-events:none;
  }

  /* Reveal animation */
  .bpclm-card.reveal{
    opacity:0;
    transform: translateY(18px) scale(.965);
    animation: bpclmReveal .55s cubic-bezier(.16,1,.25,1) forwards;
  }
  @keyframes bpclmReveal{
    to{ opacity:1; transform: translateY(0) scale(1); }
  }

  /* Logo badge (middle top, with border) */
  .bpclm-logoBadge{
    position:absolute;
    left:50%;
    top:-34px;
    transform:translateX(-50%);
    background:#fff;
    border-radius:999px;
    padding:10px 16px;
    display:flex;
    align-items:center;
    gap:10px;
    box-shadow: 0 16px 40px rgba(10,20,40,.14);
    border:2px solid transparent;
    background:
      linear-gradient(#fff,#fff) padding-box,
      linear-gradient(90deg, var(--bpcl-blue), var(--bpcl-orange), var(--bpcl-green)) border-box;
    z-index:2;
  }
  .bpclm-logoBadge img{
    height:28px;
    width:auto;
    display:block;
  }
  .bpclm-logoText{
    font-weight:950;
    letter-spacing:.3px;
    color: var(--bpcl-ink);
    font-size: 13px;
    text-transform: uppercase;
    white-space: nowrap;
  }

  /* Close button (top-right) */
  .bpclm-close{
    position:absolute;
    right:14px;
    top:14px;
    border:0;
    width:44px; height:44px;
    border-radius:14px;
    cursor:pointer;
    display:grid;
    place-items:center;
    background:#fff;
    border:1px solid var(--bpcl-border);
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
    z-index:3;
  }
  .bpclm-close:hover{
    transform: translateY(-1px);
    border-color:#d9e1ef;
    box-shadow: 0 14px 30px rgba(10,20,40,.10);
  }
  .bpclm-close:active{ transform: translateY(0); }
  .bpclm-close span{
    font-size:22px;
    line-height:1;
    color: #1b2638;
  }

  /* Header strip */
  .bpclm-head{
    padding:58px 22px 14px; /* space for logo badge */
    border-bottom: 1px solid var(--bpcl-border);
    background:
      radial-gradient(700px 180px at 15% 0%, rgba(43,89,255,.06), transparent 60%),
      radial-gradient(700px 180px at 85% 0%, rgba(113,191,68,.06), transparent 60%),
      #fff;
    border-top-left-radius:26px;
    border-top-right-radius:26px;
  }

  /* Body */
  .bpclm-body{
    padding:18px 22px 12px;
    color: var(--bpcl-ink);
  }

  /* Title centered */
  .bpclm-title{
    text-align: center;
    margin: 12px auto 10px;
    max-width: 42ch; /* balanced wrapping */
    font-size: clamp(18px, 2.2vw, 26px);
    font-weight: 950;
    line-height: 1.35;
    letter-spacing:.1px;
  }

  .bpclm-poster{
    display:block;
    width:min(100%, 620px);
    height:auto;
    margin: 0 auto 16px;
    border-radius:18px;
    border:1px solid var(--bpcl-border);
    box-shadow: 0 18px 45px rgba(10,20,40,.10);
  }

  /* Main paragraph justify */
  .bpclm-msg{
    margin:0;
    font-size: clamp(14px, 1.7vw, 16px);
    line-height: 1.95;
    color: var(--bpcl-muted);
    text-align: justify;
    text-justify: inter-word;
    hyphens: auto;
  }
  .bpclm-msg strong{ color: #111a2a; font-weight:950; }

  /* Center only selected lines */
  .bpclm-centerline{
    display:block;
    text-align:center;
    margin:10px auto 0;
    max-width: 70ch;
  }

  /* Highlight box (white, premium) */
  .bpclm-panel{
    margin-top:14px;
    border-radius:18px;
    padding:14px 14px;
    border:1px solid var(--bpcl-border);
    background: linear-gradient(90deg, rgba(43,89,255,.05), rgba(241,114,82,.03), rgba(113,191,68,.05));
  }

  .bpclm-link{
    color: #0b2cff;
    font-weight: 950;
    text-decoration: none;
    border-bottom: 1px dashed rgba(11,44,255,.35);
  }
  .bpclm-link:hover{ border-bottom-color: rgba(11,44,255,.75); }

  .bpclm-centerline-soft{
    margin-top:12px;
    font-weight: 900;
    color:#111a2a;
  }

  /* Footer */
  .bpclm-foot{
    padding:14px 22px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    flex-wrap:wrap;
    border-top:1px solid var(--bpcl-border);
    border-bottom-left-radius:26px;
    border-bottom-right-radius:26px;
    background:#fff;
  }

  .bpclm-check{
    display:inline-flex;
    align-items:center;
    gap:10px;
    color:#4a5568;
    font-size:14px;
    user-select:none;
  }
  .bpclm-check input{
    width:18px;height:18px;
    accent-color: var(--bpcl-green);
    cursor:pointer;
  }

  .bpclm-actions{ display:flex; gap:10px; flex-wrap:wrap; }

  .bpclm-btn{
    border:0;
    cursor:pointer;
    padding:10px 14px;
    border-radius:14px;
    font-weight:950;
    letter-spacing:.2px;
    display:inline-flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    transition: transform .15s ease, filter .15s ease, box-shadow .15s ease, border-color .15s ease;
  }
  .bpclm-btn:active{ transform: translateY(1px); }

  /* Brand primary (green) */
  .bpclm-btn-primary{
    color:#fff;
    background: linear-gradient(135deg, var(--bpcl-green), #4aa52a);
    box-shadow: 0 16px 34px rgba(113,191,68,.22);
  }
  .bpclm-btn-primary:hover{ filter: brightness(1.05); }

  /* Outline brand (blue/orange/green) */
  .bpclm-btn-outline{
    color:#1b2638;
    background:#fff;
    border:2px solid transparent;
    background:
      linear-gradient(#fff,#fff) padding-box,
      linear-gradient(90deg, var(--bpcl-blue), var(--bpcl-orange), var(--bpcl-green)) border-box;
  }
  .bpclm-btn-outline:hover{ box-shadow: 0 14px 28px rgba(10,20,40,.10); }

  .bpclm-close:focus-visible,
  .bpclm-btn:focus-visible,
  .bpclm-link:focus-visible{
    outline: 3px solid rgba(113,191,68,.35);
    outline-offset: 3px;
    border-radius: 14px;
  }

  @media (max-width:520px){
    .bpclm-foot{ justify-content:center; }
    .bpclm-actions{ width:100%; justify-content:center; }
    .bpclm-logoText{ display:none; }
  }

  @media (prefers-reduced-motion: reduce){
    .bpclm-backdrop{ animation:none; }
    .bpclm-card.reveal{ animation:none; opacity:1; transform:none; }
  }

  /* Poster-only modal */
  .bpclm-backdrop{
    padding:12px;
  }
  .bpclm-card{
    width:auto;
    max-width:92vw;
    background:transparent;
    box-shadow:none;
    border-radius:18px;
  }
  .bpclm-card::before,
  .bpclm-logoBadge,
  .bpclm-title,
  .bpclm-msg,
  .bpclm-panel,
  .bpclm-foot{
    display:none;
  }
  .bpclm-close{
    display:grid;
    right:-12px;
    top:-12px;
    width:38px;
    height:38px;
    border-radius:999px;
    background:#fff;
    box-shadow: 0 12px 30px rgba(10,20,40,.22);
  }
  .bpclm-body{
    padding:0;
  }
  .bpclm-poster{
    display:block;
    width:auto;
    max-width:min(92vw, 720px);
    max-height:92vh;
    height:auto;
    object-fit:contain;
    margin:0 auto;
    border:0;
    border-radius:18px;
    box-shadow: 0 28px 80px rgba(10,20,40,.28);
  }

  @media (max-width:520px){
    .bpclm-card,
    .bpclm-poster{
      border-radius:12px;
    }
  }
</style>

<div class="bpclm-backdrop" id="bpclAnnBackdrop" aria-hidden="true">
  <div class="bpclm-card reveal" role="dialog" aria-modal="true" aria-label="Announcement poster" tabindex="-1">

    <button class="bpclm-close" id="bpclAnnClose" aria-label="Close announcement">
      <span aria-hidden="true">×</span>
    </button>

    <img class="bpclm-poster" src="images/nn poster1.png" alt="Nurture Nest announcement poster">
  </div>
</div>

<script>
(function(){
  const backdrop = document.getElementById("bpclAnnBackdrop");
  const card = backdrop ? backdrop.querySelector(".bpclm-card") : null;
  const closeBtn = document.getElementById("bpclAnnClose");

  if(!backdrop || !card) return;

  function lockScroll(){
    document.documentElement.style.overflow = "hidden";
    document.body.style.overflow = "hidden";
  }
  function unlockScroll(){
    document.documentElement.style.overflow = "";
    document.body.style.overflow = "";
  }

  function openModal(){
    backdrop.classList.add("show");
    backdrop.setAttribute("aria-hidden","false");

    // restart reveal (helps on bfcache / reload)
    card.classList.remove("reveal");
    void card.offsetWidth;
    card.classList.add("reveal");

    lockScroll();
    setTimeout(()=>card.focus(), 30);
  }

  function closeModal(){
    backdrop.classList.remove("show");
    backdrop.setAttribute("aria-hidden","true");
    unlockScroll();
  }

  window.addEventListener("load", () => setTimeout(openModal, 220));
  closeBtn && closeBtn.addEventListener("click", closeModal);

  // click outside to close
  backdrop.addEventListener("click", (e) => {
    if(e.target === backdrop) closeModal();
  });

  // Esc to close
  document.addEventListener("keydown", (e) => {
    if(e.key === "Escape" && backdrop.classList.contains("show")) closeModal();
  });
})();
</script>
