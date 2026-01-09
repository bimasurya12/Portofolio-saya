@extends('layout')   {{-- ✅ otomatis panggil navbar, css, js, footer --}}

@section('title', 'Tentang')

@section('content')
<section class="tentang py-5">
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
                        Seorang freshgraduate sarjana <strong>Teknik Informatika</strong>, memiliki keahlian dalam 
                        pengelolaan sistem informasi dan database. Terampil dalam menganalisis serta mengembangkan 
                        sistem informasi untuk meningkatkan efisiensi operasional.
                    </p>

                    <p>
                        Memiliki pengalaman magang dalam <strong>entry data</strong> dan 
                        <strong>perancangan sistem informasi</strong>, yang memperkuat kemampuan teknis 
                        serta pemahaman terhadap pengelolaan data.
                    </p>

                    <p>
                        Dikenal sebagai individu dengan kemampuan <strong>problem-solving</strong> yang baik, 
                        mampu bekerja dalam tim secara efektif, serta komunikatif dalam berkolaborasi 
                        untuk mencapai tujuan bersama.
                    </p>

                    <p>
                        Antusias dalam mengembangkan keterampilan di bidang <strong>teknologi informasi</strong> 
                        dan siap berkontribusi dalam lingkungan profesional.
                    </p>

                    <!-- Info Kontak -->
                    <ul class="list-unstyled mt-3">
                        <li>📧 Email: <a href="mailto:bimasuryajaya22@gmail.com">bimasuryajaya22@gmail.com</a></li>
                        <li>📍 Lokasi: Sidoarjo, Indonesia</li>
                        <li>💼 Freshgraduate & Open for Opportunities</li>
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
