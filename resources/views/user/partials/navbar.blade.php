<nav class="navbar navbar-expand-lg sticky-top" style="background:linear-gradient(90deg,#ff6b8a,#ff4d6d);padding:0 20px;">

    <a class="navbar-brand text-white fw-bold" href="{{ route('user.dashboard') }}" style="font-size:20px;">
        🍓 StrawLibrary
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
        <span class="navbar-toggler-icon" style="filter:invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarUser">

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.dashboard') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.dashboard') }}">🏠 Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.buku') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.buku') }}">📚 Buku</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.menunggu') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.menunggu') }}">⏳ Menunggu</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.peminjaman') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.peminjaman') }}">📖 Peminjaman</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.pengembalian') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.pengembalian') }}">🔄 Pengembalian</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.favorit.page') ? 'fw-bold border-bottom border-white' : '' }}"
                   href="{{ route('user.favorit.page') }}">❤️ Favorit</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                    <div style="width:32px;height:32px;background:white;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <span style="color:#ff4d6d;font-size:16px;">👤</span>
                    </div>
                    {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('user.profile') }}">👤 Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">🚪 Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>

    </div>
</nav>
