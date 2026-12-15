@include('layouts.header')

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .about-bento-wrapper {
        background: radial-gradient(circle at 50% 15%, rgba(153, 27, 27, 0.28) 0%, rgba(22, 8, 12, 0.92) 45%, #050304 100%), #080305;
        color: #f8fafc;
        padding: 95px 20px 100px 20px;
        font-family: 'Georgia', serif;
        min-height: 85vh;
    }

    .about-grid {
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

    .about-photo-card { grid-column: span 4; display: flex; flex-direction: column; align-items: center; text-align: center; justify-content: center; }
    .about-story-card { grid-column: span 8; display: flex; flex-direction: column; justify-content: center; }
    .about-bio-card   { grid-column: span 6; }
    .about-hobby-card { grid-column: span 6; display: flex; flex-direction: column; justify-content: space-between; }

    .bio-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(220, 38, 38, 0.2);
        font-size: 13px;
        font-family: sans-serif;
    }
    .bio-row:last-child { border-bottom: none; }
    .bio-label { color: #9ca3af; }
    .bio-value { color: #f8fafc; font-weight: 500; text-align: right; }

    .tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(35, 12, 18, 0.95);
        border: 1px solid rgba(220, 38, 38, 0.45);
        color: #fca5a5;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-family: sans-serif;
    }

    .mini-social-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 12px;
    }
    .mini-btn {
        display: block;
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-family: sans-serif;
        font-weight: bold;
        transition: all 0.25s ease;
    }
    .mini-wa {
        background: rgba(16, 40, 28, 0.8);
        border: 1px solid rgba(34, 197, 94, 0.45);
        color: #dcfce7;
    }
    .mini-wa:hover { background: rgba(22, 65, 42, 0.95); border-color: #4ade80; }

    .mini-ig {
        background: rgba(45, 15, 28, 0.8);
        border: 1px solid rgba(236, 72, 153, 0.45);
        color: #fce7f3;
    }
    .mini-ig:hover { background: rgba(70, 20, 42, 0.95); border-color: #f472b6; }

    @media (max-width: 768px) {
        .about-photo-card, .about-story-card, .about-bio-card, .about-hobby-card {
            grid-column: span 12;
        }
    }
</style>

<div class="about-bento-wrapper">
    <div class="about-grid">

        <!-- 1. KARTU FOTO & NAMA -->
        <div class="bento-card about-photo-card">
            <div style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(220, 38, 38, 0.65); box-shadow: 0 0 25px rgba(220, 38, 38, 0.35); margin-bottom: 16px;">
                <img src="{{ asset('profile.jpeg') }}" alt="Jini Profile" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h2 style="margin: 0 0 6px 0; font-size: 20px; font-weight: normal; color: #f8fafc;">
                {{ $profil['nama'] ?? 'Jini Yufrianty Fallo' }}
            </h2>
            <p style="margin: 0; font-size: 12px; color: #f87171; letter-spacing: 1.5px; text-transform: uppercase; font-family: sans-serif;">
                NIM • {{ $profil['nim'] ?? '2501010309' }}
            </p>
        </div>

        <!-- 2. KARTU CERITA SINGKAT -->
        <div class="bento-card about-story-card">
            <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 10px 0; font-family: sans-serif; font-weight: bold;">
                📖 Behind The Nocturne
            </p>
            <h1 style="font-size: 24px; font-weight: normal; margin: 0 0 14px 0; line-height: 1.35;">
                Quietly building, learning, and capturing moments along the way.
            </h1>
            <p style="color: #d1d5db; font-size: 14px; line-height: 1.75; margin: 0;">
                Halo! Selamat datang di sudut kecilku di internet. Website ini kubuat sebagai ruang pribadi untuk menyimpan potongan cerita, proyek web yang sedang kupelajari, lagu-lagu yang menemani hari, serta momen-momen berharga yang layak dikenang.
            </p>
        </div>

        <!-- 3. KARTU DETAIL BIODATA -->
        <div class="bento-card about-bio-card">
            <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 12px 0; font-family: sans-serif; font-weight: bold;">
                🪪 Personal Details
            </p>
            <div class="bio-row">
                <span class="bio-label">Nama Lengkap</span>
                <span class="bio-value">{{ $profil['nama'] ?? 'Jini Yufrianty Fallo' }}</span>
            </div>
            <div class="bio-row">
                <span class="bio-label">NIM</span>
                <span class="bio-value">{{ $profil['nim'] ?? '2501010309' }}</span>
            </div>
            <div class="bio-row">
                <span class="bio-label">Favorite Food</span>
                <span class="bio-value">{{ isset($profil['favorite_food']) ? implode(', ', $profil['favorite_food']) : 'Chicken Noodles & Chocolate' }}</span>
            </div>
            <div class="bio-row">
                <span class="bio-label">Instagram</span>
                <span class="bio-value">@__vianntttt.yyy</span>
            </div>
        </div>

        <!-- 4. KARTU HOBI & KONTAK -->
        <div class="bento-card about-hobby-card">
            <div>
                <p style="font-size: 11px; letter-spacing: 2px; color: #f87171; text-transform: uppercase; margin: 0 0 14px 0; font-family: sans-serif; font-weight: bold;">
                    ✨ Hobbies &amp; Interests
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @if(isset($profil['hobbies']))
                        @foreach($profil['hobbies'] as $hobby)
                            <span class="tag-pill">✦ {{ $hobby }}</span>
                        @endforeach
                    @else
                        <span class="tag-pill">✦ Listening to Music</span>
                        <span class="tag-pill">✦ Dancing</span>
                        <span class="tag-pill">✦ Trying New Things</span>
                    @endif
                </div>
            </div>

            <div>
                <p style="font-size: 11px; letter-spacing: 2px; color: #9ca3af; text-transform: uppercase; margin: 20px 0 8px 0; font-family: sans-serif;">
                    Connect With Me
                </p>
                <div class="mini-social-row">
                    <a href="https://wa.me/6282147165671?text=Halo%20Jini!" target="_blank" class="mini-btn mini-wa">WhatsApp &rarr;</a>
                    <a href="{{ $profil['socials'] ?? 'https://www.instagram.com/__vianntttt.yyy?dmpr=am4yNXU3eDNraWlk' }}" target="_blank" class="mini-btn mini-ig">Instagram &rarr;</a>
                </div>
            </div>
        </div>

    </div>
</div>

@include('layouts.footer')
