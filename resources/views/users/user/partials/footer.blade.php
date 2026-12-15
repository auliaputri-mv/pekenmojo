<footer class="footer" id="tentang">
    <div class="footer-container">

        {{-- NAVIGASI --}}
        <div class="footer-section">
            <h3>
                <i class="fa-solid fa-leaf"></i>
                Navigasi
            </h3>

           
<div class="footer-links">
    {{-- Beranda --}}
    <a href="/">Beranda</a>

    {{-- Kategori --}}
    <a href="{{ route('kategori.show', 'kuliner') }}">Kuliner</a>

    {{-- Direktori Toko / UMKM --}}
    <a href="/#umkm">UMKM</a>

    {{-- Populer --}}
    <a href="/#populer">Populer</a>

    {{-- Tentang --}}
    <a href="/#tentang">Tentang</a>
</div>

        </div>

        {{-- HUBUNGI KAMI --}}
<div class="footer-section footer-contact">
    <h3>Hubungi Kami</h3>

    <div class="footer-social">
        <a href="https://wa.me/62XXXXXXXXXX"
           target="_blank"
           aria-label="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>

        <a href="#"
           target="_blank"
           aria-label="Instagram">
            <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="mailto:email@example.com"
           aria-label="Email">
            <i class="fa-regular fa-envelope"></i>
        </a>
    </div>
</div>

        {{-- BRANDING --}}
        <div class="footer-brand">
            <img src="{{ asset('images/TEKS LOGO.png') }}"
                 alt="Peken Mojo">

            <img src="{{ asset('images/LOGOOO.png') }}"
                 alt="Logo Peken Mojo">
        </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} Peken Mojo.
            Seluruh hak cipta dilindungi.
        </p>
    </div>
</footer>