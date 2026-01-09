@extends('layout')   {{-- ✅ otomatis panggil navbar, css, js, footer --}}

@section('title', 'experience')

@section('content')
<section class="experience py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-5">Experience</h2>

    <!-- Tombol Switch -->
    <div class="btn-group mb-4" role="group" aria-label="Switch Experience">
      <button type="button" class="btn btn-primary active" id="btn-work">Pengalaman</button>
      <button type="button" class="btn btn-outline-primary" id="btn-cert">Sertifikat</button>
    </div>

    <!-- Konten Pengalaman -->
    <div id="work-experience" class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-6">
        <div class="card-experience text-center">
          <img src="{{ asset('img/madinah.png') }}" 
               alt="Madina Logo" 
               class="company-logo mb-3">
          <h4 class="fw-bold">Magang</h4>
          <p><strong>PT Madina Mentari Teknologi</strong></p>
          <ul class="text-start">
            <li>Membantu tim IT dalam pengembangan aplikasi</li>
            <li>Mengerjakan entry data dan dokumentasi</li>
            <li>Mendukung implementasi sistem informasi</li>
          </ul>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6">
        <div class="card-experience text-center">
          <img src="{{ asset('img/Lazada.png') }}" 
               alt="Lazada Logo" 
               class="company-logo mb-3">
          <h4 class="fw-bold">Bekerja</h4>
          <p><strong>PT Lazada Warehouse Surabaya</strong></p>
          <ul class="text-start">
            <li>Melakukan pengecekan barang masuk & keluar</li>
            <li>Mengoperasikan sistem manajemen gudang</li>
            <li>Bekerja dalam tim untuk efisiensi operasional</li>
          </ul>
        </div>
      </div>
    </div> <!-- end work-experience -->

    <!-- Konten Sertifikat (disembunyikan dulu) -->
    <div id="certificate-experience" class="row g-4 d-none">
      <!-- Card 1 -->
        <div class="col-md-4">
        <div class="card-experience text-center">
          <img src="{{ asset('img/webdev-cert.png') }}" alt="Web Dev" class="company-logo mb-3">
          <h5 class="fw-bold">Web Development</h5>
          <p>Sertifikat Kompetensi Web Development</p>
          <a href="{{ asset('docs/sertifikat Web developer.pdf') }}" download class="btn btn-primary mt-2">
            Download Sertifikat
          </a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="card-experience text-center">
          <img src="{{ asset('img/database-cert.png') }}" alt="Database" class="company-logo mb-3">
          <h5 class="fw-bold">Database Management</h5>
          <p>Sertifikat Database Management</p>
           <a href="{{ asset('docs/Sertifikat M.Bima Suryadjaya .pdf') }}" download class="btn btn-primary mt-2">
            Download Sertifikat
          </a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="card-experience text-center">
          <img src="{{ asset('img/cloud-cert.png') }}" alt="Cloud" class="company-logo mb-3">
          <h5 class="fw-bold">Cloud Computing</h5>
          <p>Sertifikat Cloud Computing Dasar</p>
           <a href="{{ asset('docs/Sertifat Clouting Aws.pdf') }}" download class="btn btn-primary mt-2">
            Download Sertifikat
          </a>
        </div>
      </div>
    </div> <!-- end certificate-experience -->

  </div>

    </div> <!-- end certificate-experience -->

  </div>
</section>
@endsection
