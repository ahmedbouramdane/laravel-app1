<nav class="navbar navbar-expand-sm navbar-light bg-light shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand" href="{{ route("profiles.index") }}">
            <img src="{{ asset('./logo.jpg') }}" class="w-25"/>
            <span class="fw-bold">Social Media</span>
        </a>
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId"
            aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage') }}">Home</a>
                </li>
            </ul>
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profiles.index') }}">Profiles</a>
                </li>
            </ul>
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profiles.create') }}">Add profile</a>
                </li>
            </ul>

            @guest
                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login.show') }}">Login</a>
                    </li>
                </ul>
            @endguest

            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('settings.index') }}">My information</a>
                </li>
            </ul>
            @auth
                
            <div class="dropdown open">
                <button class="btn btn-light dropdown-toggle px-4 border-1 border-primary" type="button" id="triggerId"
                data-bs-toggle="dropdown">
                @isset(auth()->user()->image)
                    <img src="{{ asset('storage/'.auth()->user()->image) }}" alt="Profile image" width="40" height=40 class='rounded-circle me-2'>
                @else 
                    <img src="{{ asset('storage/profile_imgs/profile.png') }}" alt="Profile image" width="40" height=40 class='rounded-circle me-2'>
                @endisset
                {{ auth()->user()->name }} <!-- Its important -->
            </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                </div>
            </div>
            
        </div>
        @endauth
    </div>
</nav>
