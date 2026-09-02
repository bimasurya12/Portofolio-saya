@extends('layout')
@section('title', 'Skill')

@section('content')
<section class="skill">
    <div class="container skill-content">
        <span class="skill-kicker">TOOLS &amp; CAPABILITIES</span>
        <h2 class="text-center fw-bold">Keahlian yang Saya Gunakan</h2>
        <p class="skill-intro text-center">Perpaduan kemampuan teknis dan tools produktivitas untuk membantu sistem berjalan lebih baik.</p>

        <div class="slider-container">
            <button class="nav-btn prev" type="button" aria-label="Skill sebelumnya">&#10094;</button>

            <div class="slider">
                <div class="slide-track">
                    <div class="slide"><img src="{{ asset('img/html.png') }}" alt="HTML"><span>HTML</span></div>
                    <div class="slide"><img src="{{ asset('img/css.png') }}" alt="CSS"><span>CSS</span></div>
                    <div class="slide"><img src="{{ asset('img/Laravel.png') }}" alt="Laravel"><span>Laravel</span></div>
                    <div class="slide"><img src="{{ asset('img/php.png') }}" alt="PHP"><span>PHP</span></div>
                    <div class="slide"><img src="{{ asset('img/mysql.png') }}" alt="MySQL"><span>MySQL</span></div>
                    <div class="slide"><img src="{{ asset('img/sqlite.png') }}" alt="SQLite"><span>SQLite</span></div>
                    <div class="slide"><img src="{{ asset('img/excel.png') }}" alt="Excel"><span>Excel</span></div>
                    <div class="slide"><img src="{{ asset('img/word.png') }}" alt="Word"><span>Word</span></div>
                    <div class="slide"><img src="{{ asset('img/powerpoint.png') }}" alt="PowerPoint"><span>PowerPoint</span></div>
                </div>
            </div>

            <button class="nav-btn next" type="button" aria-label="Skill berikutnya">&#10095;</button>
        </div>
    </div>
</section>
@endsection
