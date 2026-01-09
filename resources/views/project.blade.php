@extends('layout')
@section('title', 'project')

@section('content')
<section class="project py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-5 text-white">Project</h2> {{-- Judul utama jadi putih --}}

    <div class="row justify-content-center">
      <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 border-0" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(12px);">
          <img src="{{ asset('img/login.jpg') }}" alt="Project Payment Gateway" class="card-img-top rounded-top">
          <div class="card-body text-center text-white"> {{-- Tambahkan text-white di sini --}}
            <h5 class="card-title fw-bold mb-3 text-white">Project Payment Gateway</h5> {{-- Warna putih --}}
            <p class="card-text text-start" style="text-align: justify; line-height: 1.7; color: #f1f1f1;">
              Payment gateway merupakan perangkat lunak yang berfungsi sebagai jembatan keamanan antara pelanggan, merchant, dan institusi keuangan dalam memproses transaksi pembayaran secara daring.
              Pada proyek ini, saya mengembangkan sebuah sistem pembayaran berbasis website melalui kolaborasi antara pihak kampus dan BPRS Jombang.
              Sistem pembayaran tersebut diintegrasikan menggunakan layanan Midtrans sebagai penyedia payment gateway, guna memastikan proses transaksi berlangsung aman, cepat, dan terstandarisasi.
            </p>
            <a href="#" class="btn btn-light mt-2 px-4 fw-semibold" style="border-radius: 25px;">Detail</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
