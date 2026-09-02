<section id="experience" class="experience py-5">
  <div class="container experience-content text-center">
    <span class="experience-kicker">CAREER JOURNEY</span>
    <h2 class="fw-bold">Pengalaman &amp; Pencapaian</h2>
    <p class="experience-intro">Beberapa pengalaman yang membentuk cara saya bekerja secara teliti, sistematis, dan berorientasi pada solusi.</p>

    <div class="experience-switch" role="group" aria-label="Pilih pengalaman atau sertifikat">
      <button type="button" class="experience-tab active" id="btn-work" aria-controls="work-experience" aria-selected="true">Pengalaman</button>
      <button type="button" class="experience-tab" id="btn-cert" aria-controls="certificate-experience" aria-selected="false">Sertifikat</button>
    </div>

    <div id="work-experience" class="row g-4 experience-panel">
      <div class="col-md-6">
        <article class="card-experience">
          <div class="experience-card-top"><span class="experience-number">01</span><span class="experience-type">MAGANG</span></div>
          <img src="{{ asset('img/madinah.png') }}" alt="Logo PT Madina Mentari Teknologi" class="company-logo">
          <h3>IT Support Intern</h3>
          <p class="company-name">PT Madina Mentari Teknologi</p>
          <ul>
            <li>Mendukung pengembangan aplikasi dan sistem informasi</li>
            <li>Mengerjakan entry data serta dokumentasi teknis</li>
            <li>Membantu kebutuhan teknis dan implementasi sistem</li>
          </ul>
        </article>
      </div>

      <div class="col-md-6">
        <article class="card-experience">
          <div class="experience-card-top"><span class="experience-number">02</span><span class="experience-type">PROFESSIONAL</span></div>
          <img src="{{ asset('img/Lazada.png') }}" alt="Logo Lazada" class="company-logo">
          <h3>Warehouse Operations</h3>
          <p class="company-name">PT Lazada Warehouse Surabaya</p>
          <ul>
            <li>Melakukan pengecekan barang masuk dan keluar</li>
            <li>Mengoperasikan sistem manajemen gudang</li>
            <li>Berkolaborasi untuk menjaga efisiensi operasional</li>
          </ul>
        </article>
      </div>

      <div class="col-md-6">
        <article class="card-experience">
          <div class="experience-card-top"><span class="experience-number">03</span><span class="experience-type">2026</span></div>
          <span class="company-logo role-logo" aria-hidden="true">RS</span>
          <h3>IT Programmer</h3>
          <p class="company-name">RS Siti Fatimah</p>
          <ul>
            <li>Melakukan troubleshooting dan perbaikan hardware serta software</li>
            <li>Memelihara dan memperbaiki aplikasi Khanza SIMRS</li>
            <li>Menganalisis permasalahan teknis untuk meminimalkan gangguan operasional</li>
            <li>Melakukan input dan pengelolaan data sesuai kebutuhan operasional</li>
            <li>Mendokumentasikan permasalahan teknis serta solusi yang telah dilakukan</li>
          </ul>
        </article>
      </div>
    </div>

    <div id="certificate-experience" class="row g-4 experience-panel d-none">
      <div class="col-md-4"><article class="card-experience certificate-card"><span class="certificate-icon">&lt;/&gt;</span><h3>Web Development</h3><p class="company-name">Sertifikat Web Development</p><a href="{{ asset('docs/Sertifikat Web developer.pdf') }}" class="certificate-link" download>Download Sertifikat <span aria-hidden="true">&rarr;</span></a></article></div>
      <div class="col-md-4"><article class="card-experience certificate-card"><span class="certificate-icon">DB</span><h3>Database Management</h3><p class="company-name">Sertifikat Database Management</p><a href="{{ asset('docs/Sertifikat M.Bima Suryadjaya .pdf') }}" class="certificate-link" download>Download Sertifikat <span aria-hidden="true">&rarr;</span></a></article></div>
      <div class="col-md-4"><article class="card-experience certificate-card"><span class="certificate-icon">AWS</span><h3>Cloud Computing</h3><p class="company-name">Sertifikat Cloud Computing Dasar</p><a href="{{ asset('docs/Sertifat Clouting Aws.pdf') }}" class="certificate-link" download>Download Sertifikat <span aria-hidden="true">&rarr;</span></a></article></div>
    </div>
  </div>
</section>