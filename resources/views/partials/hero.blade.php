<section id="home" class="hero">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
    
    <!-- Indikator Bulat -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <!-- Isi Slide -->
    <div class="carousel-inner">

        <!-- Slide 1 -->
    <div class="carousel-item active slide-1">
      <div class="container hero-content text-center text-white d-flex flex-column justify-content-center align-items-center h-100">
        <span class="hero-kicker">IT PROGRAMMER <i aria-hidden="true">/</i> IT SUPPORT</span>
        <h1 class="display-4 fw-bold mb-3">M. Bima Surya</h1>
        <p class="lead mb-4">Membangun solusi, menyelesaikan masalah, dan menjaga teknologi tetap siap mendukung operasional.</p>

        <div class="hero-actions">
          <a href="{{ asset('docs/CV.pdf') }}" download="CV-Bima-Surya.pdf" class="btn hero-btn hero-btn-primary">
            Download CV <span aria-hidden="true">&rarr;</span>
          </a>
          <a href="#tentang" class="btn hero-btn hero-btn-ghost">Kenali Saya</a>
        </div>
        <span class="hero-scroll-note">Scroll untuk melihat perjalanan saya <span aria-hidden="true">&#8595;</span></span>
    </div>
</div>

    <!-- Slide 2 -->
<div class="carousel-item slide-2">
      <div class="container hero-content text-center text-white d-flex flex-column justify-content-center align-items-center h-100">
        <span class="hero-kicker">TECHNICAL SUPPORT</span>
        <h1 class="display-4 fw-bold mb-3">Teknologi yang Bisa Diandalkan</h1>
        <p class="lead mb-4">Troubleshooting hardware, software, dan dukungan pengguna untuk alur kerja yang lebih lancar.</p>
    </div>
</div>

<!-- Slide 3 -->
<div class="carousel-item slide-3">
      <div class="container hero-content text-center text-white d-flex flex-column justify-content-center align-items-center h-100">
        <span class="hero-kicker">GROWTH MINDSET</span>
        <h1 class="display-4 fw-bold mb-3">Siap Berkembang Bersama Tim</h1>
        <p class="lead mb-4">Membangun kompetensi di bidang server, jaringan, data center, dan infrastruktur IT.</p>
    </div>
</div>

    <!-- Navigasi Panah -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Slide berikutnya">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>

  </div>
</section>
