@extends('layout')   {{-- ✅ otomatis panggil navbar, css, js, footer --}}

@section('title', 'Tentang')

@section('content')
<section id="tentang" class="tentang py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Tentang Saya</h2>
        <div class="row justify-content-center align-items-start">
            
            <!-- Foto Profil -->
            <div class="col-md-4 mb-3 mb-md-0">
                <img src="{{ asset('img/ijen.jpg') }}" alt="Foto Profil" 
                     class="img-fluid shadow-lg" style="border-radius: 10px;">
            </div>

            <!-- Deskripsi -->
            <div class="col-md-6 text-start slide-up">
                    <h3 class="fw-bold mb-3">M. Bima Surya</h3>

                    <p class="lead">
                        Lulusan Sarjana Informatika dengan pengalaman dalam <strong>troubleshooting hardware dan software</strong>,
                        pemeliharaan sistem, serta dukungan teknis untuk mendukung kelancaran operasional IT.
                    </p>

                    <p>
                        Memiliki kemampuan dalam menganalisis dan menyelesaikan permasalahan teknis, melakukan
                        maintenance perangkat dan sistem, serta mengelola data secara akurat. Berpengalaman mendukung
                        perbaikan dan pemeliharaan aplikasi <strong>SIMRS</strong> serta menangani berbagai kebutuhan teknis pengguna.
                    </p>

                    <p>
                        Memiliki kemampuan <strong>problem-solving</strong>, bekerja secara teliti dan sistematis, serta mampu
                        berkolaborasi dalam tim. Siap mengembangkan kompetensi di bidang infrastruktur IT, server, jaringan,
                        dan data center serta berkontribusi dalam menjaga stabilitas dan keandalan operasional teknologi informasi.
                    </p>

                    <!-- Info Kontak -->
                    <ul class="list-unstyled mt-3">
                        <li>📧 Email: <a href="mailto:bimasuryajaya22@gmail.com">bimasuryajaya22@gmail.com</a></li>
                        <li>📍 Lokasi: Sidoarjo, Indonesia</li>
                        <li>💼 IT Support & Open for Opportunities</li>
                    </ul>

                    <!-- Sosial Media -->
                 <!-- Sosial Media -->
                    <div class="mt-4">
                        <a href="https://www.instagram.com/bimasuryajaya22/" target="_blank" class="btn btn-outline-dark me-2 social-btn instagram">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                        <a href="https://github.com/username" target="_blank" class="btn btn-outline-dark me-2 social-btn github">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                        <a href="https://www.linkedin.com/in/bima-surya-7500881b9/" target="_blank" class="btn btn-outline-dark social-btn linkedin">
                            <i class="fab fa-linkedin"></i> LinkedIn
                        </a>
                    </div>

                </div>
            </div>
        </div>
</section>
@endsection
