
<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container">

        {{-- BRAND --}}
                <a href="#" class="navbar-brand text-dark fw-bold">
                    re <span class="logo-dot">.</span> market
                </a>

        {{-- TOGGLER MOBILE --}}
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
            aria-controls="navbarContent"
            aria-expanded="false"
            aria-label="Apri menu">

            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">

                <li class="nav-item">
                    <a class="nav-link active" aria-current="page"
                        href="{{ route('welcome') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Chi siamo
                    </a>
                </li>

                {{-- DROPDOWN ARTICOLI --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Articoli
                    </a>

                    <ul class="dropdown-menu">
                        @auth
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('create.articles') }}">
                                    Crea nuovo articolo
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endauth

                        <li>
                            <a class="dropdown-item" href="{{ route('articles.index') }}">
                                Tutti gli articoli
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>

            {{-- RICERCA --}}
            <form class="d-flex gap-2 my-3 my-lg-0 me-lg-3" role="search">
                <input class="form-control"
                    type="search"
                    placeholder="Cerca articoli..."
                    aria-label="Cerca">

                <button class="btn btn-success" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            {{-- UTENTE NON AUTENTICATO --}}
            @guest
                <div class="d-flex flex-column flex-lg-row gap-2 mt-2 mt-lg-0">
                    <a class="btn btn-outline-success"
                        href="{{ route('login') }}">
                        Login
                    </a>

                    <a class="btn btn-success"
                        href="{{ route('register') }}">
                        Registrati
                    </a>
                </div>
            @endguest

            {{-- UTENTE AUTENTICATO --}}
            @auth
                <div class="dropdown mt-2 mt-lg-0">
                    <button class="btn  dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text text-muted">
                                Bentornato!
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

        </div>
    </div>
</nav>
