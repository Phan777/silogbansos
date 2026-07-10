@php
    // ============ DATA YANG PERLU DIGANTI ============
    $footerAlamat   = 'Komplek Perkantoran Walikota, Jl. Tuanku Tambusai, Bagan Besar, Kec. Bukit Kapur, Kota Dumai, Riau 28882';
    $footerEmail    = 'dsosial@gmail.com';
    $footerTelepon  = '(0761) 123-456';
    $footerMapsLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($footerAlamat);
    $footerMapsEmbed = 'https://www.google.com/maps?q=' . urlencode($footerAlamat) . '&output=embed';
    $footerFacebook  = 'https://www.facebook.com/536429566791571'; // ganti dengan URL Facebook resmi
    $footerInstagram = 'https://www.instagram.com/dinsospmdumai/'; // ganti dengan URL Instagram resmi
    $footerYoutube   = 'https://www.youtube.com/channel/UCO2MB0AZawu94puRkMTHAHA'; // ganti dengan URL Youtube resmi
    $footerVisi = 'Mewujudkan manajemen penyelenggaraan pemerintahan yang baik (good governance), efektif dan efisien, professional, transparan dan akuntabel.';
    $footerInstansi  = 'DINAS SOSIAL DAN PEMBERDAYAAN MASYARAKAT KOTA DUMAI';
    $footerLogo      = asset('public/images/lambang_kota_dumai.png'); // ganti path logo kamu
    // ===================================================
@endphp

<footer class="silogbansos-footer">
    <div class="sf-container">

        <div class="sf-grid">
            {{-- KOLOM PROFIL --}}
            <div class="sf-col">
                <h3 class="sf-title">PROFIL</h3>
                <ul class="sf-list">
                    <li>
                        <i class="ti ti-map-pin sf-icon"></i>
                        <span>{{ $footerAlamat }}</span>
                    </li>
                    <li>
                        <i class="ti ti-mail sf-icon"></i>
                        <span>{{ $footerEmail }}</span>
                    </li>
                    <li>
                        <i class="ti ti-phone sf-icon"></i>
                        <span>{{ $footerTelepon }}</span>
                    </li>
                </ul>
            </div>

            {{-- KOLOM LOKASI --}}
            <div class="sf-col">
                <h3 class="sf-title">LOKASI</h3>
                <a href="{{ $footerMapsLink }}" target="_blank" rel="noopener" class="sf-maps-link">
                    Buka di Maps <i class="ti ti-external-link"></i>
                </a>
                <div class="sf-map-wrapper">
                    <iframe
                        src="{{ $footerMapsEmbed }}"
                        width="100%"
                        height="180"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            {{-- KOLOM SOCIAL MEDIA --}}
            <div class="sf-col">
                <h3 class="sf-title">SOCIAL MEDIA</h3>
                <div class="sf-social">
                    <a href="{{ $footerFacebook }}" target="_blank" rel="noopener" class="sf-social-btn" aria-label="Facebook">
                        <i class="ti ti-brand-facebook"></i>
                    </a>
                    <a href="{{ $footerInstagram }}" target="_blank" rel="noopener" class="sf-social-btn" aria-label="Instagram">
                        <i class="ti ti-brand-instagram"></i>
                    </a>
                    <a href="{{ $footerYoutube }}" target="_blank" rel="noopener" class="sf-social-btn" aria-label="Youtube">
                        <i class="ti ti-brand-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <hr class="sf-divider">

        <div class="sf-bottom">
            <p class="sf-visi">"{{ $footerVisi }}"</p>

            <img src="{{ $footerLogo }}" alt="Logo {{ $footerInstansi }}" class="sf-logo"
                 onerror="this.style.display='none'">

            <p class="sf-instansi">{{ $footerInstansi }}</p>

            <p class="sf-copyright">
                Copyright &copy; {{ date('Y') }} {{ $footerInstansi }}. All Rights Reserved.
            </p>
        </div>
    </div>

    {{-- Tombol Scroll to Top --}}
    <button type="button" id="sfScrollTopBtn" class="sf-scroll-top" aria-label="Kembali ke atas">
        <i class="ti ti-arrow-up"></i>
    </button>
</footer>

<style>
    .silogbansos-footer {
        background-color: #181818;
        color: #c9c9c9;
        position: relative;
        font-family: inherit;
        border-top: 3px solid #2563eb;
    }

    .silogbansos-footer .sf-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 24px 24px;
    }

    .silogbansos-footer .sf-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 32px;
    }

    .silogbansos-footer .sf-title {
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding-bottom: 10px;
        border-bottom: 1px solid #3a3a3a;
        margin-bottom: 16px;
    }

    .silogbansos-footer .sf-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .silogbansos-footer .sf-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
        font-size: 13.5px;
        line-height: 1.5;
    }

    .silogbansos-footer .sf-icon {
        color: #9ca3af;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .silogbansos-footer .sf-maps-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #4f8ef7;
        text-decoration: none;
        font-size: 13.5px;
        margin-bottom: 10px;
    }

    .silogbansos-footer .sf-maps-link:hover {
        text-decoration: underline;
    }

    .silogbansos-footer .sf-map-wrapper {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #333;
    }

    .silogbansos-footer .sf-social {
        display: flex;
        gap: 10px;
    }

    .silogbansos-footer .sf-social-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background-color: #2a2a2a;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d1d5db;
        font-size: 18px;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .silogbansos-footer .sf-social-btn:hover {
        background-color: #2563eb;
        color: #fff;
    }

    .silogbansos-footer .sf-divider {
        border: none;
        border-top: 1px solid #2e2e2e;
        margin: 32px 0 28px;
    }

    .silogbansos-footer .sf-bottom {
        text-align: center;
    }

    .silogbansos-footer .sf-visi {
        font-style: italic;
        font-size: 13.5px;
        color: #b5b5b5;
        max-width: 700px;
        margin: 0 auto 24px;
        line-height: 1.6;
    }

    .silogbansos-footer .sf-logo {
        width: 48px;
        height: 48px;
        object-fit: contain;
        margin-bottom: 12px;
    }

    .silogbansos-footer .sf-instansi {
        color: #ffffff;
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }

    .silogbansos-footer .sf-copyright {
        font-size: 12px;
        color: #6b7280;
        margin: 0;
    }

    .silogbansos-footer .sf-scroll-top {
        position: fixed;
        right: 24px;
        bottom: 24px;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background-color: #2563eb;
        color: #fff;
        border: none;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 999;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .silogbansos-footer .sf-scroll-top:hover {
        background-color: #1d4ed8;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .silogbansos-footer .sf-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }
    }
</style>

<script>
    (function () {
        const btn = document.getElementById('sfScrollTopBtn');
        if (!btn) return;

        window.addEventListener('scroll', function () {
            btn.style.display = window.scrollY > 300 ? 'flex' : 'none';
        });

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();
</script>