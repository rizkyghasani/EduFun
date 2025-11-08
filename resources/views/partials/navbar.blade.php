<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">EduFun</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link @if(Request::is('/')) active @endif" href="{{ route('home') }}">Home</a>
                </li>
                
                {{-- Category Dropdown (NIM GANJIL: Data Science & Network Security) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle @if(Request::is('category*')) active @endif" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Category
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/category/data-science">Data Science</a></li>
                        <li><a class="dropdown-item" href="/category/network-security">Network Security</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link @if(Request::is('writers*')) active @endif" href="{{ route('writers') }}">Writers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(Request::is('about')) active @endif" href="{{ route('about') }}">About Us</a>
                </li>
                 {{-- Halaman Opsional (Popular) --}}
                <li class="nav-item">
                    <a class="nav-link @if(Request::is('popular*')) active @endif" href="{{ route('popular') }}">Popular</a>
                </li>
            </ul>
        </div>
    </div>
</nav>