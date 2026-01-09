@extends('layout')
@section('title', 'Skill')

@section('content')
<section class="skill">
    <div class="container mt-5">
        <h2 class="text-center mb-4 fw-bold">Perjalanan Skill Saya</h2>

        <div class="slider-container">
            <button class="nav-btn prev">&#10094;</button>

            <div class="slider">
                <div class="slide-track">
                    <div class="slide"><img src="{{ asset('img/html.png') }}" alt="HTML"></div>
                    <div class="slide"><img src="{{ asset('img/css.png') }}" alt="CSS"></div>
                    <div class="slide"><img src="{{ asset('img/Laravel.png') }}" alt="Laravel"></div>
                    <div class="slide"><img src="{{ asset('img/php.png') }}" alt="PHP"></div>
                    <div class="slide"><img src="{{ asset('img/mysql.png') }}" alt="MySQL"></div>
                    <div class="slide"><img src="{{ asset('img/sqlite.png') }}" alt="SQLite"></div>
                    <div class="slide"><img src="{{ asset('img/excel.png') }}" alt="Excel"></div>
                    <div class="slide"><img src="{{ asset('img/word.png') }}" alt="Word"></div>
                    <div class="slide"><img src="{{ asset('img/powerpoint.png') }}" alt="PowerPoint"></div>
                </div>
            </div>

            <button class="nav-btn next">&#10095;</button>
        </div>
    </div>
</section>
@endsection
