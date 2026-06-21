<div class="preloader flex-column justify-content-center align-items-center" id="sikost-preloader">
    <div style="display:flex; flex-direction:column; align-items:center; gap:20px;">

        {{-- Logo animasi --}}
        <div style="
            width:64px; height:64px; border-radius:16px;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            display:flex; align-items:center; justify-content:center;
            font-size:28px; font-weight:900; color:#fff;
            animation: sikostPulse 1.2s ease-in-out infinite;
            box-shadow: 0 8px 24px rgba(99,102,241,0.35);
        ">S</div>

        {{-- Nama --}}
        <div style="font-family:Inter,sans-serif; letter-spacing:-0.5px;">
            <span style="font-size:22px; font-weight:800; color:#6366f1;">SI</span><span style="font-size:22px; font-weight:800; color:#ec4899;">KOST</span>
        </div>

        {{-- Spinner dots --}}
        <div style="display:flex; gap:7px; align-items:center;">
            <span class="preloader-dot" style="animation-delay:0s;"></span>
            <span class="preloader-dot" style="animation-delay:0.18s;"></span>
            <span class="preloader-dot" style="animation-delay:0.36s;"></span>
        </div>
    </div>
</div>

<style>
  @keyframes sikostPulse {
    0%,100% { transform: scale(1);   box-shadow: 0 8px 24px rgba(99,102,241,0.35); }
    50%      { transform: scale(1.1); box-shadow: 0 12px 32px rgba(99,102,241,0.55); }
  }
  @keyframes dotBounce {
    0%,80%,100% { transform: scale(0.6); opacity:0.4; }
    40%         { transform: scale(1);   opacity:1; }
  }
  .preloader-dot {
    width:8px; height:8px; border-radius:50%;
    background:linear-gradient(135deg,#6366f1,#ec4899);
    display:inline-block;
    animation: dotBounce 1.2s ease-in-out infinite;
  }
  #sikost-preloader {
    background:#f4f6fb !important;
  }
</style>