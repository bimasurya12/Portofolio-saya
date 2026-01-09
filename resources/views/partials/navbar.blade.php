<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Portofolio</a>

        <!-- Tombol toggle untuk mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tentang') ? 'active fw-bold' : '' }}" href="{{ url('/tentang') }}">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('services') ? 'active fw-bold' : '' }}" href="{{ url('/services') }}">Experience</a>
                </li>
               <li class="nav-item">
                    <a class="nav-link {{ request()->is('skill') ? 'active fw-bold' : '' }}" href="{{ url('/skill') }}">skill</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('project') ? 'active fw-bold' : ''}}" href="{{ url('/project')}}">project</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
