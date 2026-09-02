@extends('layout')
@section('title', 'project')

@section('content')
<section id="project" class="project py-5">
  <div class="container project-content text-center">
    <span class="project-kicker">SELECTED WORK</span>
    <h2 class="project-heading fw-bold">Project yang Saya Kerjakan</h2>
    <p class="project-intro">Eksplorasi solusi digital yang dirancang untuk membuat proses kerja lebih aman, cepat, dan terstruktur.</p>

    <div class="row justify-content-center">
      <div class="col-lg-7 col-xl-6 mb-4">
        <article class="project-card">
          <div class="project-image-wrap">
            <img src="{{ asset('img/login.jpg') }}" alt="Tampilan project Payment Gateway" class="project-image">
            <span class="project-status">CASE STUDY</span>
          </div>
          <div class="project-card-body text-start">
            <div class="project-meta"><span>01</span><span>WEB APPLICATION</span></div>
            <h3>Payment Gateway</h3>
            <p class="project-summary">
              Payment gateway merupakan perangkat lunak yang berfungsi sebagai jembatan keamanan antara pelanggan, merchant, dan institusi keuangan dalam memproses transaksi pembayaran secara daring.
              Pada proyek ini, saya mengembangkan sebuah sistem pembayaran berbasis website melalui kolaborasi antara pihak kampus dan BPRS Jombang.
              Sistem pembayaran tersebut diintegrasikan menggunakan layanan Midtrans sebagai penyedia payment gateway, guna memastikan proses transaksi berlangsung aman, cepat, dan terstandarisasi.
            </p>
            <div class="project-tags"><span>Midtrans</span><span>Payment System</span><span>Web App</span></div>
            <a href="#" class="project-link">Lihat detail project <span aria-hidden="true">&rarr;</span></a>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>
@endsection
