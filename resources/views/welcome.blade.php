@include('layouts.header')

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bento-wrapper {
        background: radial-gradient(circle at 50% 15%, rgba(153, 27, 27, 0.28) 0%, rgba(22, 8, 12, 0.92) 45%, #050304 100%), #080305;
        color: #f8fafc;
        padding: 95px 20px 100px 20px;
        font-family: 'Georgia', serif;
        min-height: 85vh;
    }

    .bento-grid {
        max-width: 1000px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 20px;
        animation: fadeInUp 0.9s ease-out forwards;
    }

    .bento-card {
        background: rgba(15, 8, 12, 0.88);
        border: 1px solid rgba(220, 38, 38, 0.38);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.75);
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .bento-card:hover {
        transform: translateY(-4px);
        border-color: rgba(220, 38, 38, 0.75);
        box-shadow: 0 15px 35px rgba(153, 27, 27, 0.28);
    }

    .card-hero    { grid-column: span 8; display: flex; flex-direction: column; justify-content: center; }
    .card-profile { grid-column: span 4; grid-row: span 2; display: flex; flex-direction: column; justify-content: space-between; }
    .card-music   { grid-column: span 4; }
    .card-social  { grid-column: span 4; }
    .card-gallery { grid-column: span 8; }
    .card-vibes   { grid-column: span 4; }

    .tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(35, 12, 18, 0.95);
        border: 1px solid rgba(220, 38, 38, 0.45);
        color: #fca5a5;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-family: sans-serif;
    }

    .social-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 12px;
        text-decoration: none;
        font-family: sans-serif;
        transition: all 0.25s ease;
        margin-bottom: 12px;
    }
    .social-btn:last-child { margin-bottom: 0; }

    .btn-wa {
        background: rgba(16, 40, 28, 0.75);
        border: 1px solid rgba(34, 197, 94, 0.45);
        color: #dcfce7;
    }
    .btn-wa:hover {
        background: rgba(22, 65, 42, 0.95);
        border-color: #4ade80;
        transform: translateX(3px);
    }

    .btn-ig {
        background: rgba(45, 15, 28, 0.75);
        border: 1px solid rgba(236, 72, 153, 0.45);
        color: #fce7f3;
    }
    .btn-ig:hover {
        background: rgba(70, 20, 42, 0.95);
        border-color: #f472b6;
        transform: translateX(3px);
    }

    .mini-gallery-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 14px;
    }
    .mini-gallery-strip img {
        width: 100%;
        height: 85px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(220, 38, 38, 0.35);
        transition: transform 0.3s ease;
    }
    .mini-gallery-strip img:hover {
        transform: scale(1.06);
    }

    @media (max-width: 768px) {
        .card-hero, .card-profile, .card-music, .card-social, .card-gallery, .card-vibes {
            grid-column: span 12;
            grid-row: auto;
        }
        .mini-gallery-strip {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="bento-wrapper">
    <div class="bento-grid">

        <!-- 1. KOTAK HERO -->
        <div class="bento-card card-hero">
            <h1 style="font-size: 30px; font-weight: normal; line-height: 1.3; margin: 0 0 14px 0; letter-spacing: 1px; text-shadow: 0 0 15px rgba(220, 38, 38, 0.45);">
                HI, I'M {{ strtoupper($nama ?? 'JINI') }} — <br>
                <span style="color: #f87171;">Digital Explorer &amp; Creator</span>
            </h1>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px;">
                <span class="tag-pill">🎓 University Student</span>
                <span class="tag-pill">📍 Indonesia</span>
            </div>

            <p style="color: #d1d5db; font-size: 14px; line-height: 1.7; margin: 0;">
                Welcome to my personal space. A curated corner of stories, favorite melodies, visual memories, and quiet late-night ideas.
            </p>
        </div>

        <!-- 2. KOTAK FOTO PROFIL -->
        <div class="bento-card card-profile">
            <div style="border-radius: 12px; overflow: hidden; height: 230px; border: 1px solid rgba(220, 38, 38, 0.55); box-shadow: 0 0 20px rgba(220, 38, 38, 0.3); margin-bottom: 16px;">
                <img src="{{ asset('profile.jpeg') }}" alt="Jini Profile" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <h3 style="margin: 0; font-size: 18px; font-weight: normal; color: #f8fafc;">About Me</h3>
                    <a href="{{ url('/about') }}" style="color: #f87171; font-size: 12px; text-decoration: none;">Full Profile &rarr;</a>
                </div>
                <p style="margin: 0 0 6px 0; font-size: 13px; color: #d1d5db; font-family: sans-serif;">
                    • Jini Yufrianty Fallo
                </p>
                <p style="margin: 0; font-size: 13px; color: #9ca3af; font-family: sans-serif;">
                    • Music, Dancing &amp; Trying New Things
                </p>
            </div>
        </div>

        <!-- 3. KOTAK LAGU FAVORIT -->
        <div class="bento-card card-music">
            <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 12px 0; font-family: sans-serif; font-weight: bold;">
                🎵 On Repeat / Favorite Song
            </p>

            <div style="display: flex; align-items: center; gap: 14px; background: rgba(25, 10, 15, 0.8); padding: 12px; border-radius: 10px; border: 1px solid rgba(220, 38, 38, 0.3);">
                <div style="width: 54px; height: 54px; border-radius: 8px; background: linear-gradient(135deg, #7f1d1d, #1f090d); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                    🎧
                </div>
                <div style="overflow: hidden;">
                    <h4 style="margin: 0 0 4px 0; font-size: 14px; color: #f8fafc; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Favorite Midnight Track
                    </h4>
                    <p style="margin: 0; font-size: 12px; color: #9ca3af; font-family: sans-serif;">
                        Jini's On-Repeat Playlist
                    </p>
                </div>
            </div>

            <p style="font-size: 11px; color: #888; margin: 12px 0 0 0; font-style: italic;">
                "Music speaks what words cannot express."
            </p>
        </div>

        <!-- 4. KOTAK KONTAK LANGSUNG -->
        <div class="bento-card card-social">
            <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 12px 0; font-family: sans-serif; font-weight: bold;">
                🔗 Get In Touch
            </p>

            <a href="https://wa.me/6282147165671?text=Halo%20Jini!" target="_blank" class="social-btn btn-wa">
                <div>
                    <div style="font-size: 14px; font-weight: bold;">WhatsApp</div>
                    <div style="font-size: 11px; opacity: 0.8;">Chat directly with me</div>
                </div>
                <span style="font-size: 16px;">&rarr;</span>
            </a>

            <a href="https://www.instagram.com/__vianntttt.yyy?dmpr=am4yNXU3eDNraWlk" target="_blank" class="social-btn btn-ig">
                <div>
                    <div style="font-size: 14px; font-weight: bold;">Instagram</div>
                    <div style="font-size: 11px; opacity: 0.8;">@__vianntttt.yyy</div>
                </div>
                <span style="font-size: 16px;">&rarr;</span>
            </a>
        </div>

        <!-- 5. KOTAK PREVIEW GALERI -->
        <div class="bento-card card-gallery">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0; font-family: sans-serif; font-weight: bold;">
                    🖼️ Shadow Archive Preview
                </p>
                <a href="{{ url('/gallery') }}" style="color: #fca5a5; font-size: 12px; text-decoration: none;">View All &rarr;</a>
            </div>

            <div class="mini-gallery-strip">
                <img src="{{ asset('galeri1.jpeg') }}" alt="Shadow Mirror">
                <img src="{{ asset('galeri2.jpeg') }}" alt="Midnight Breeze">
                <img src="{{ asset('galeri3.jpeg') }}" alt="Gothic Portrait">
                <img src="{{ asset('profile.jpeg') }}" alt="Character Portrait">
            </div>
        </div>

        <!-- 6. KOTAK HOBI & FAVORIT -->
        <div class="bento-card card-vibes">
            <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 12px 0; font-family: sans-serif; font-weight: bold;">
                ✨ Vibes &amp; Cravings
            </p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <span class="tag-pill">🎧 Music</span>
                <span class="tag-pill">💃 Dancing</span>
                <span class="tag-pill">🍜 Noodles</span>
                <span class="tag-pill">🍫 Chocolate</span>
            </div>
        </div>

    </div>
</div>

@include('layouts.footer')
