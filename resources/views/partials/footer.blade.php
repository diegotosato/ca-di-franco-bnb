<footer class="site-footer">
    <div class="wrap foot">
        <div>
            <h2>Ca' di Franco</h2>
            <p class="small">Piccolo Bed &amp; Breakfast di campagna: poche camere, colazione fatta in casa e consigli
                sinceri.</p>
        </div>
        <nav aria-label="Link rapidi">
            <h2>Link rapidi</h2>
            <ul>
                @foreach ([['home', 'Home'], ['camere', 'Camere & Servizi'], ['contatti', 'Contatti']] as [$rotta, $testo])
                    <li><a href="{{ route($rotta) }}">{{ $testo }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div>
            <h2>Contatti</h2>
            <ul>
                <li>Via delle Vigne 14, 31050 (TV)</li>
                <li><a href="tel:+390422000123">+39 0422 000 123</a></li>
                <li><a href="mailto:ciao@cadifranco-bnb.example">ciao@cadifranco-bnb.example</a></li>
                <li>Reception: 08:00 – 20:00</li>
            </ul>
        </div>
        <p class="note">
            &copy; Copyright - Diego Tosato
        </p>
    </div>
</footer>
