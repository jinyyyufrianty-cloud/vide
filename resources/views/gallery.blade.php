@include('layouts.header')

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .gallery-bento-wrapper {
        background: radial-gradient(circle at 50% 15%, rgba(153, 27, 27, 0.28) 0%, rgba(22, 8, 12, 0.92) 45%, #050304 100%), #080305;
        color: #f8fafc;
        padding: 95px 20px 100px 20px;
        font-family: 'Georgia', serif;
        min-height: 85vh;
    }

    .gallery-container {
        max-width: 1000px;
        margin: 0 auto;
        animation: fadeInUp 0.9s ease-out forwards;
    }

    .gallery-header-card {
        background: rgba(15, 8, 12, 0.88);
        border: 1px solid rgba(220, 38, 38, 0.38);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 20px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.75);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .photo-bento-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 20px;
    }

    .photo-card {
        position: relative;
        background: rgba(15, 8, 12, 0.88);
        border: 1px solid rgba(220, 38, 38, 0.38);
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.75);
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
    }

    .photo-card:hover {
        transform: translateY(-5px);
        border-color: rgba(220, 38, 38, 0.85);
        box-shadow: 0 16px 38px rgba(153, 27, 27, 0.35);
    }

    .photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }

    .photo-card:hover img {
        transform: scale(1.06);
    }

    .photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(10, 3, 5, 0.92) 0%, rgba(10, 3, 5, 0.2) 55%, transparent 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 20px;
    }

    .photo-large  { grid-column: span 7; height: 320px; }
    .photo-medium { grid-column: span 5; height: 320px; }
    .photo-half   { grid-column: span 6; height: 280px; }

    .lightbox-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(5, 2, 3, 0.92);
        backdrop-filter: blur(8px);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .lightbox-content {
        max-width: 720px;
        width: 100%;
        background: rgba(18, 8, 12, 0.98);
        border: 1px solid rgba(220, 38, 38, 0.6);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 0 40px rgba(220, 38, 38, 0.3);
        text-align: center;
        position: relative;
    }

    .lightbox-content img {
        width: 100%;
        max-height: 68vh;
        object-fit: contain;
        background: #050203;
    }

    .lightbox-close {
        position: absolute;
        top: 14px;
        right: 16px;
        background: rgba(220, 38, 38, 0.85);
        color: #fff;
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .photo-large, .photo-medium, .photo-half {
            grid-column: span 12;
            height: 260px;
        }
    }
</style>

<div class="gallery-bento-wrapper">
    <div class="gallery-container">

        <!-- HEADER GALERI -->
        <div class="gallery-header-card">
            <div>
                <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 6px 0; font-family: sans-serif; font-weight: bold;">
                    🖼️ Visual Archive
                </p>
                <h1 style="margin: 0; font-size: 24px; font-weight: normal;">
                    Shadow &amp; Memory Gallery
                </h1>
            </div>
            <p style="margin: 0; font-size: 13px; color: #9ca3af; font-family: sans-serif;">
                Klik foto mana saja untuk melihat ukuran penuh
            </p>
        </div>

        <!-- GRID BENTO FOTO -->
        <div class="photo-bento-grid">
            @foreach($galeri as $index => $item)
                @php
                    $spanClass = match($index % 4) {
                        0 => 'photo-large',
                        1 => 'photo-medium',
                        default => 'photo-half',
                    };
                @endphp
                <div class="photo-card {{ $spanClass }}" onclick="openLightbox('{{ $item['url'] }}', '{{ $item['judul'] }}')">
                    <img src="{{ $item['url'] }}" alt="{{ $item['judul'] }}">
                    <div class="photo-overlay">
                        <span style="font-size: 11px; color: #f87171; font-family: sans-serif; letter-spacing: 1.5px; text-transform: uppercase;">
                            Archive 0{{ $index + 1 }}
                        </span>
                        <h3 style="margin: 4px 0 0 0; font-size: 18px; font-weight: normal;">
                            {{ $item['judul'] }}
                        </h3>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>

<!-- MODAL LIGHTBOX -->
<div id="lightboxModal" class="lightbox-modal" onclick="closeLightbox()">
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <img id="lightboxImg" src="" alt="Preview">
        <div style="padding: 18px 24px;">
            <h3 id="lightboxTitle" style="margin: 0; font-size: 18px; color: #f8fafc; font-weight: normal;"></h3>
        </div>
    </div>
</div>

<script>
    function openLightbox(src, title) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('lightboxTitle').innerText = title;
        document.getElementById('lightboxModal').style.display = 'flex';
    }

    function closeLightbox() {
        document.getElementById('lightboxModal').style.display = 'none';
    }
</script>

@include('layouts.footer')
