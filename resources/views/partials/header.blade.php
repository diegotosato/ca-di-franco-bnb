<header class="site-header">
    <div class="wrap bar">
        <a class="brand" href="{{ route('home') }}" aria-label="Ca' di Franco, home"><i class="fa-solid fa-house-chimney"
                aria-hidden="true"></i><span>Ca' di Franco</span></a>
        <nav id="nav" class="nav" aria-label="Principale">
            <ul>
                @foreach ([['home', 'Home'], ['camere', 'Camere & Servizi'], ['contatti', 'Contatti']] as [$rotta, $testo])
                    <li>
                        <a href="{{ route($rotta) }}" @if (request()->routeIs($rotta)) aria-current="page" @endif>
                            {{ $testo }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="tools">
            {{-- <button class="btn btn-secondary" type="button">
                <i class="fa-solid fa-comments" aria-hidden="true"></i>Chiedi a Franco
            </button> --}}

            <button id="theme" class="icon-btn" type="button" aria-label="Passa al tema scuro">
                <i class="fa-solid fa-moon" aria-hidden="true"></i>
            </button>

            <button id="burger" class="icon-btn burger" type="button" aria-expanded="false" aria-controls="nav"
                aria-label="Apri il menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
