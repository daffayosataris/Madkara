<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MADKARA — Kendali Kerawanan & Arus Kota Madiun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #FAF8F5;
            color: #1E1D1B;
        }
        .editorial-gradient-text {
            background: linear-gradient(95deg, #6A994E 0%, #D4A373 48%, #E07A5F 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .soft-card {
            background: #FFFFFF;
            border: 1px solid #EAE4DC;
            box-shadow: 0 10px 30px -12px rgba(30, 29, 27, 0.06);
        }
        #map {
            height: 490px;
            width: 100%;
            border-radius: 1rem;
            z-index: 10;
            background: #EFECE6;
        }
        @keyframes dashFlow {
            to { stroke-dashoffset: -32; }
        }
        .animated-route {
            animation: dashFlow 1.2s linear infinite;
        }
    </style>
</head>
<body class="min-h-screen antialiased selection:bg-[#E07A5F]/20 selection:text-[#1E1D1B]">

    <!-- Top Minimalist Navigation -->
    <header class="sticky top-0 z-50 bg-[#FAF8F5]/90 backdrop-blur-md border-b border-[#EAE4DC]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-4 flex items-center justify-between gap-4">
            <a href="#beranda" class="flex items-center gap-3 group">
                <div class="h-10 w-10 rounded-full border-2 border-[#1E1D1B] flex items-center justify-center relative">
                    <div class="h-5 w-5 rounded-full border border-[#1E1D1B] flex items-center justify-center">
                        <div class="h-1.5 w-1.5 rounded-full bg-[#E07A5F]"></div>
                    </div>
                </div>
                <div>
                    <span class="font-extrabold tracking-tight text-base text-[#1E1D1B] block leading-none">MADKARA</span>
                    <span class="font-mono text-[10px] tracking-widest uppercase text-[#78716C]">Kota Madiun</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold tracking-[0.14em] uppercase text-[#44403C]">
                <a href="#beranda" class="hover:text-[#E07A5F] transition">Beranda</a>
                <a href="#peta-spasial" class="hover:text-[#E07A5F] transition">Peta Arus</a>
                <a href="#lapor-jalan" class="hover:text-[#E07A5F] transition">Lapor Titik</a>
                <a href="#log-kerawanan" class="hover:text-[#E07A5F] transition">Log DSS</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="#lapor-jalan"
                    class="border border-[#1E1D1B] hover:bg-[#1E1D1B] hover:text-[#FAF8F5] px-4 py-2 text-xs font-semibold tracking-[0.12em] uppercase transition">
                    Lapor Cepat
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section Editorial -->
    <section id="beranda" class="border-b border-[#EAE4DC] bg-gradient-to-b from-[#FAF8F5] to-[#F3EFE9]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-10 lg:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#DDD5C9] bg-white px-3.5 py-1.5 text-xs font-medium text-[#57534E]">
                    <span class="h-2 w-2 rounded-full bg-[#6A994E]"></span>
                    Sistem Pendukung Keputusan Spasial • Wilayah Kota Madiun
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold leading-[1.08] tracking-tight">
                    <span class="editorial-gradient-text">Kendali Arus</span><br>
                    <span class="editorial-gradient-text">tanpa batas</span>
                </h1>

                <p class="text-sm sm:text-base text-[#57534E] max-w-xl leading-relaxed">
                    Platform cerdas mitigasi kemacetan, genangan air, dan titik rawan Kota Madiun. Menggabungkan laporan warga secara spasial dengan telemetri cuaca <span class="font-semibold text-[#1E1D1B]">OpenWeatherMap</span> dan pemetaan <span class="font-semibold text-[#1E1D1B]">OpenStreetMap</span>.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#peta-spasial"
                        class="border border-[#1E1D1B] bg-[#1E1D1B] text-[#FAF8F5] hover:bg-transparent hover:text-[#1E1D1B] px-6 py-3 text-xs font-bold tracking-[0.14em] uppercase transition">
                        Pantau Peta Madiun
                    </a>
                    <button type="button" onclick="cycleAlternativeRoute(); document.getElementById('peta-spasial').scrollIntoView({behavior:'smooth'});"
                        class="border border-[#1E1D1B] bg-transparent text-[#1E1D1B] hover:bg-[#1E1D1B] hover:text-[#FAF8F5] px-6 py-3 text-xs font-bold tracking-[0.14em] uppercase transition cursor-pointer">
                        Cek Rute Aman
                    </button>
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col items-center justify-between gap-6">
                <div class="relative w-full max-w-[360px] mx-auto">
                    <svg viewBox="0 0 340 240" class="w-full h-auto overflow-visible">
                        <ellipse cx="170" cy="120" rx="145" ry="52" transform="rotate(-14 170 120)" fill="none" stroke="#84A98C" stroke-width="1.6"/>
                        <ellipse cx="170" cy="120" rx="140" ry="48" transform="rotate(16 170 120)" fill="none" stroke="#E5989B" stroke-width="1.6"/>
                        <ellipse cx="170" cy="120" rx="115" ry="38" transform="rotate(-4 170 120)" fill="none" stroke="#DDB892" stroke-width="1.4" stroke-dasharray="5 5"/>

                        <circle cx="48" cy="96" r="10" fill="#F4ACB7"/>
                        <circle cx="294" cy="108" r="12" fill="#F2CC8F"/>
                        <circle cx="265" cy="162" r="7" fill="#84A98C"/>
                        <polygon points="44,158 66,150 56,168" fill="#E5989B"/>
                    </svg>

                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="bg-white/95 backdrop-blur-md border border-[#E2D9CE] rounded-2xl px-5 py-4 shadow-xl text-center min-w-[220px]">
                            <div class="font-mono text-[10px] uppercase tracking-widest text-[#78716C]">Meteo Live Madiun</div>
                            <div class="text-2xl font-extrabold text-[#1E1D1B] mt-1">
                                {{ $weather['temp'] }}°C
                                <span class="text-xs font-semibold text-[#6A994E] ml-1">{{ $weather['condition'] }}</span>
                            </div>
                            <div class="mt-2 inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-[11px] font-semibold {{ $weather['is_raining'] ? 'bg-[#E07A5F]/15 text-[#B5442A]' : 'bg-[#6A994E]/15 text-[#3E6229]' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $weather['is_raining'] ? 'bg-[#E07A5F]' : 'bg-[#6A994E]' }}"></span>
                                {{ $weather['is_raining'] ? 'Siaga Hujan • Bobot DSS Aktif' : 'Cuaca Kondusif' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full flex items-end justify-between border-t border-[#E4DDD3] pt-3 px-2">
                    <div class="text-xs text-[#78716C]">
                        Status Server: <span class="font-semibold text-[#1E1D1B]">Aktif &amp; Terhubung</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right leading-tight">
                            <span class="block text-sm font-bold text-[#1E1D1B]">{{ now()->format('d') }}</span>
                            <span class="block text-xs text-[#57534E]">{{ now()->translatedFormat('F Y') }}</span>
                        </div>
                        <a href="#lapor-jalan" title="Tambah Laporan Baru"
                            class="h-10 w-10 rounded-full border border-[#1E1D1B] bg-[#F4ACB7]/40 hover:bg-[#1E1D1B] hover:text-white flex items-center justify-center text-lg font-bold transition">
                            +
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 space-y-8">

        @if(session('success'))
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#6A994E]/40 bg-[#6A994E]/10 px-4 py-3 text-sm text-[#2D4A1E]">
                <div class="flex items-center gap-2.5 font-medium">
                    <span class="h-2 w-2 rounded-full bg-[#6A994E]"></span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold underline">Tutup</button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl border border-[#E07A5F]/40 bg-[#E07A5F]/10 px-4 py-3 text-xs text-[#9E361C] font-medium">
                Periksa kembali isian formulir: {{ $errors->first() }}
            </div>
        @endif

        <!-- 4 Kartu Ringkasan DSS -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="soft-card rounded-2xl p-5">
                <div class="flex items-center justify-between text-xs text-[#78716C]">
                    <span class="font-semibold">Total Titik Terpantau</span>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#F5F1EB] text-[#57534E]">LIVE</span>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="font-mono text-3xl font-bold text-[#1E1D1B]">{{ $stats['total'] }}</span>
                    <span class="text-xs text-[#78716C]">Lokasi</span>
                </div>
            </div>

            <div class="soft-card rounded-2xl p-5 border-l-4 border-l-[#E07A5F]">
                <div class="flex items-center justify-between text-xs text-[#9E361C]">
                    <span class="font-semibold">Zona Merah</span>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#E07A5F]/15">SKOR ≥ 75</span>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="font-mono text-3xl font-bold text-[#C84B31]">{{ $stats['merah'] }}</span>
                    <span class="text-xs text-[#78716C]">Berbahaya</span>
                </div>
            </div>

            <div class="soft-card rounded-2xl p-5 border-l-4 border-l-[#E9C46A]">
                <div class="flex items-center justify-between text-xs text-[#8A6214]">
                    <span class="font-semibold">Zona Kuning</span>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#E9C46A]/25">SKOR 45–74</span>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="font-mono text-3xl font-bold text-[#B58119]">{{ $stats['kuning'] }}</span>
                    <span class="text-xs text-[#78716C]">Waspada</span>
                </div>
            </div>

            <div class="soft-card rounded-2xl p-5 border-l-4 border-l-[#6A994E]">
                <div class="flex items-center justify-between text-xs text-[#386641]">
                    <span class="font-semibold">Zona Hijau</span>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#6A994E]/15">SKOR &lt; 45</span>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="font-mono text-3xl font-bold text-[#386641]">{{ $stats['hijau'] }}</span>
                    <span class="text-xs text-[#78716C]">Terkendali</span>
                </div>
            </div>
        </section>

        <!-- Grid Utama: Peta Spasial Terang + Form Laporan Warga -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <div id="peta-spasial" class="lg:col-span-7 soft-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#1E1D1B]">Peta Spasial Kerawanan Kota Madiun</h2>
                        <p class="text-xs text-[#78716C]">Klik titik mana saja pada peta untuk mengambil koordinat laporan otomatis.</p>
                    </div>

                    <button type="button" onclick="cycleAlternativeRoute()"
                        class="rounded-xl bg-[#1E1D1B] hover:bg-[#E07A5F] text-white px-4 py-2.5 text-xs font-bold tracking-wide transition cursor-pointer shrink-0">
                        Simulasi Rute Alternatif
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold text-[#78716C] mr-1">Titik Cepat:</span>
                    <button type="button" onclick="focusMadiunSpot(-7.6298, 111.5239, 'Alun-Alun Kota Madiun')"
                        class="rounded-lg bg-[#F5F1EB] hover:bg-[#1E1D1B] hover:text-white border border-[#E2D9CE] px-2.5 py-1 text-[11px] font-medium text-[#44403C] transition cursor-pointer">
                        Alun-Alun
                    </button>
                    <button type="button" onclick="focusMadiunSpot(-7.6192, 111.5245, 'Stasiun Madiun')"
                        class="rounded-lg bg-[#F5F1EB] hover:bg-[#1E1D1B] hover:text-white border border-[#E2D9CE] px-2.5 py-1 text-[11px] font-medium text-[#44403C] transition cursor-pointer">
                        Stasiun Madiun
                    </button>
                    <button type="button" onclick="focusMadiunSpot(-7.6258, 111.5229, 'Koridor Jl. Pahlawan')"
                        class="rounded-lg bg-[#F5F1EB] hover:bg-[#1E1D1B] hover:text-white border border-[#E2D9CE] px-2.5 py-1 text-[11px] font-medium text-[#44403C] transition cursor-pointer">
                        Jl. Pahlawan
                    </button>
                    <button type="button" onclick="focusMadiunSpot(-7.6456, 111.5252, 'Simpang Demangan')"
                        class="rounded-lg bg-[#F5F1EB] hover:bg-[#1E1D1B] hover:text-white border border-[#E2D9CE] px-2.5 py-1 text-[11px] font-medium text-[#44403C] transition cursor-pointer">
                        Demangan
                    </button>
                </div>

                <div id="map"
                    class="border border-[#DDD5C9]"
                    data-reports="{{ $reports->toJson() }}"
                    data-raining="{{ $weather['is_raining'] ? '1' : '0' }}">
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1 text-xs text-[#57534E]">
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="inline-flex items-center gap-1.5 font-medium"><span class="h-2.5 w-2.5 rounded-full bg-[#E07A5F]"></span> Zona Merah</span>
                        <span class="inline-flex items-center gap-1.5 font-medium"><span class="h-2.5 w-2.5 rounded-full bg-[#E9C46A]"></span> Zona Kuning</span>
                        <span class="inline-flex items-center gap-1.5 font-medium"><span class="h-2.5 w-2.5 rounded-full bg-[#6A994E]"></span> Zona Hijau</span>
                        <span class="inline-flex items-center gap-1.5 font-medium"><span class="h-0.5 w-4 border-t-2 border-dashed border-[#2A9D8F]"></span> Rute Alternatif</span>
                    </div>
                    <button type="button" onclick="clearRouteOverlay()" id="clearRouteBtn" class="hidden text-[11px] font-semibold text-[#C84B31] underline cursor-pointer">
                        Hapus garis rute
                    </button>
                </div>

                <div id="routeInfo" class="hidden rounded-2xl border border-[#2A9D8F]/35 bg-[#2A9D8F]/10 px-4 py-3 text-xs text-[#1D4E48] leading-relaxed"></div>
            </div>

            <div id="lapor-jalan" class="lg:col-span-5 soft-card rounded-3xl p-5 sm:p-6 space-y-5">
                <div>
                    <span class="font-mono text-[11px] uppercase tracking-widest text-[#6A994E] font-semibold">Crowdsourcing + Rule-Based DSS</span>
                    <h2 class="text-lg font-extrabold text-[#1E1D1B] mt-0.5">Lapor Kondisi Jalan</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Sistem otomatis mengkalkulasi skor kerawanan berdasarkan laporan &amp; cuaca real-time.</p>
                </div>

                <div class="rounded-2xl bg-[#FAF8F5] border border-[#E4DDD3] p-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-[11px] font-medium text-[#78716C]">Estimasi Klasifikasi DSS</div>
                        <div id="liveZoneBadge" class="mt-1 inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold bg-[#E9C46A]/30 text-[#8A6214]">
                            Zona Kuning • Waspada
                        </div>
                    </div>
                    <div class="text-right">
                        <div id="liveRiskScore" class="font-mono text-2xl font-extrabold text-[#1E1D1B]">45<span class="text-xs font-normal text-[#78716C]">/100</span></div>
                        <div class="text-[10px] text-[#78716C]">
                            {{ $weather['is_raining'] ? '+Bobot Cuaca Hujan' : 'Cuaca Normal' }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('madkara.report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#44403C] mb-1">Nama Pelapor</label>
                            <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" required placeholder="Contoh: Raka Pratama"
                                class="w-full rounded-xl bg-[#FAF8F5] border border-[#DDD5C9] px-3.5 py-2 text-sm text-[#1E1D1B] placeholder:text-[#A8A29E] focus:outline-none focus:border-[#1E1D1B] transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#44403C] mb-1">Nama Ruas Jalan</label>
                            <input type="text" id="locationInput" name="location_name" value="{{ old('location_name') }}" required placeholder="Simpang Jl. Pahlawan"
                                class="w-full rounded-xl bg-[#FAF8F5] border border-[#DDD5C9] px-3.5 py-2 text-sm text-[#1E1D1B] placeholder:text-[#A8A29E] focus:outline-none focus:border-[#1E1D1B] transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#44403C] mb-1">Kategori Kerawanan</label>
                        <select id="categorySelect" name="category" required onchange="updateLiveRiskPreview()"
                            class="w-full rounded-xl bg-[#FAF8F5] border border-[#DDD5C9] px-3.5 py-2.5 text-sm text-[#1E1D1B] focus:outline-none focus:border-[#1E1D1B] transition">
                            <option value="kemacetan" {{ old('category') === 'kemacetan' ? 'selected' : '' }}>Kemacetan / Kepadatan Arus</option>
                            <option value="genangan_air" {{ old('category') === 'genangan_air' ? 'selected' : '' }}>Genangan Air / Banjir Lokal</option>
                            <option value="kecelakaan" {{ old('category') === 'kecelakaan' ? 'selected' : '' }}>Kecelakaan / Hambatan Darurat</option>
                            <option value="jalan_rusak" {{ old('category') === 'jalan_rusak' ? 'selected' : '' }}>Jalan Berlubang / Rusak</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#78716C] mb-1">Latitude</label>
                            <input type="text" id="latInput" name="latitude" value="{{ old('latitude', '-7.629800') }}" required readonly
                                class="w-full rounded-xl bg-[#F3EFE9] border border-[#E2D9CE] px-3 py-2 font-mono text-xs text-[#386641] font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#78716C] mb-1">Longitude</label>
                            <input type="text" id="lngInput" name="longitude" value="{{ old('longitude', '111.523900') }}" required readonly
                                class="w-full rounded-xl bg-[#F3EFE9] border border-[#E2D9CE] px-3 py-2 font-mono text-xs text-[#386641] font-semibold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#44403C] mb-1">Keterangan Kondisi</label>
                        <textarea name="description" rows="2" required placeholder="Jelaskan situasi lalu lintas atau ketinggian genangan..."
                            class="w-full rounded-xl bg-[#FAF8F5] border border-[#DDD5C9] px-3.5 py-2 text-sm text-[#1E1D1B] placeholder:text-[#A8A29E] focus:outline-none focus:border-[#1E1D1B] transition">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#44403C] mb-1">Foto Bukti <span class="font-normal text-[#78716C]">(opsional)</span></label>
                        <input type="file" name="photo" accept="image/*"
                            class="w-full text-xs text-[#57534E] file:mr-3 file:rounded-xl file:border file:border-[#DDD5C9] file:bg-[#F5F1EB] file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-[#1E1D1B] hover:file:bg-[#E7E0D5] transition">
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-[#1E1D1B] hover:bg-[#386641] py-3.5 text-xs font-bold tracking-[0.12em] uppercase text-white transition cursor-pointer">
                        Kirim &amp; Analisis Risiko
                    </button>
                </form>
            </div>
        </section>

        <!-- Tabel Log Kerawanan & Kendali Petugas -->
        <section id="log-kerawanan" class="soft-card rounded-3xl p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-[#1E1D1B]">Log Titik Kerawanan Aktif</h2>
                    <p class="text-xs text-[#78716C]">Klik salah satu baris untuk menyorot lokasi titik tersebut di peta.</p>
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="filterZone('all', this)" class="zone-filter-btn rounded-xl bg-[#1E1D1B] text-white border border-[#1E1D1B] px-3 py-1.5 text-xs font-semibold cursor-pointer">
                        Semua
                    </button>
                    <button type="button" onclick="filterZone('merah', this)" class="zone-filter-btn rounded-xl bg-[#FAF8F5] text-[#9E361C] border border-[#DDD5C9] px-3 py-1.5 text-xs font-semibold cursor-pointer">
                        Zona Merah
                    </button>
                    <button type="button" onclick="filterZone('kuning', this)" class="zone-filter-btn rounded-xl bg-[#FAF8F5] text-[#8A6214] border border-[#DDD5C9] px-3 py-1.5 text-xs font-semibold cursor-pointer">
                        Zona Kuning
                    </button>
                    <button type="button" onclick="filterZone('hijau', this)" class="zone-filter-btn rounded-xl bg-[#FAF8F5] text-[#386641] border border-[#DDD5C9] px-3 py-1.5 text-xs font-semibold cursor-pointer">
                        Zona Hijau
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#EAE4DC] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3 px-3.5">Lokasi &amp; Pelapor</th>
                            <th class="py-3 px-3.5">Kategori</th>
                            <th class="py-3 px-3.5">Skor DSS</th>
                            <th class="py-3 px-3.5">Status Zona</th>
                            <th class="py-3 px-3.5">Keterangan</th>
                            <th class="py-3 px-3.5 text-right">Kendali</th>
                        </tr>
                    </thead>
                    <tbody id="reportsTableBody" class="divide-y divide-[#F0EBE3]">
                        @forelse($reports as $item)
                            <tr data-zone="{{ $item->zone_level }}"
                                data-lat="{{ $item->latitude }}"
                                data-lng="{{ $item->longitude }}"
                                data-name="{{ $item->location_name }}"
                                onclick="panToReport(this)"
                                class="report-row hover:bg-[#FAF8F5] cursor-pointer transition">
                                <td class="py-3.5 px-3.5">
                                    <div class="font-bold text-[#1E1D1B]">{{ $item->location_name }}</div>
                                    <div class="text-xs text-[#78716C]">oleh {{ $item->reporter_name }} • <span class="font-mono text-[11px]">{{ $item->created_at->diffForHumans() }}</span></div>
                                </td>
                                <td class="py-3.5 px-3.5 capitalize text-[#44403C] text-xs font-semibold">
                                    {{ str_replace('_', ' ', $item->category) }}
                                </td>
                                <td class="py-3.5 px-3.5 font-mono text-xs font-bold text-[#1E1D1B]">
                                    {{ $item->risk_score }}/100
                                </td>
                                <td class="py-3.5 px-3.5">
                                    @if($item->zone_level === 'merah')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E07A5F]/15 px-3 py-0.5 text-xs font-bold text-[#9E361C]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#E07A5F]"></span> Merah
                                        </span>
                                    @elseif($item->zone_level === 'kuning')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E9C46A]/30 px-3 py-0.5 text-xs font-bold text-[#8A6214]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#D4A373]"></span> Kuning
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#6A994E]/15 px-3 py-0.5 text-xs font-bold text-[#386641]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#6A994E]"></span> Hijau
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3.5 text-xs text-[#57534E] max-w-xs">
                                    {{ $item->description }}
                                </td>
                                <td class="py-3.5 px-3.5 text-right" onclick="event.stopPropagation()">
                                    <form action="{{ route('madkara.report.resolve', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="rounded-xl border border-[#DDD5C9] bg-white hover:bg-[#6A994E] hover:text-white hover:border-[#6A994E] px-3 py-1.5 text-xs font-semibold text-[#1E1D1B] transition cursor-pointer">
                                            Tandai Aman
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-xs text-[#78716C]">
                                    Belum ada titik kerawanan aktif di Kota Madiun. Silakan klik peta atau isi formulir di atas untuk mulai memantau.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="border-t border-[#EAE4DC] bg-[#F3EFE9] mt-12">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#78716C]">
            <div><strong class="text-[#1E1D1B]">MADKARA</strong> — Madiun Kendali Kerawanan &amp; Arus</div>
            <div>Sistem Pendukung Keputusan Mitigasi Kemacetan &amp; Titik Rawan Berbasis Web di Kota Madiun</div>
        </div>
    </footer>

    <script>
        (function () {
            const madiunCenter = [-7.6298, 111.5239];
            const mapElement = document.getElementById('map');
            const isRainingNow = mapElement.dataset.raining === '1';

            const map = L.map('map', {
                center: madiunCenter,
                zoom: 14,
                zoomControl: true
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors | MADKARA Kota Madiun'
            }).addTo(map);

            setTimeout(function () {
                map.invalidateSize();
            }, 250);

            const pickerMarker = L.marker(madiunCenter)
                .addTo(map)
                .bindPopup('<b>Titik Lokasi Dipilih</b><br>Alun-Alun Kota Madiun')
                .openPopup();

            function setCoordinates(lat, lng, label) {
                const latFixed = Number(lat).toFixed(6);
                const lngFixed = Number(lng).toFixed(6);
                document.getElementById('latInput').value = latFixed;
                document.getElementById('lngInput').value = lngFixed;
                if (label) {
                    document.getElementById('locationInput').value = label;
                }
                pickerMarker.setLatLng([latFixed, lngFixed]);
            }

            map.on('click', function (e) {
                const latStr = Number(e.latlng.lat).toFixed(6);
                const lngStr = Number(e.latlng.lng).toFixed(6);
                setCoordinates(e.latlng.lat, e.latlng.lng, null);
                pickerMarker
                    .bindPopup('<b>Koordinat Laporan</b><br>' + latStr + ', ' + lngStr)
                    .openPopup();
            });

            window.focusMadiunSpot = function (lat, lng, name) {
                map.flyTo([lat, lng], 15, { duration: 0.7 });
                setCoordinates(lat, lng, name);
                pickerMarker
                    .bindPopup('<b>' + name + '</b><br>Siap dikirim ke DSS')
                    .openPopup();
            };

            window.panToReport = function (rowElement) {
                const lat = parseFloat(rowElement.dataset.lat);
                const lng = parseFloat(rowElement.dataset.lng);
                const name = rowElement.dataset.name || 'Titik Laporan';
                document.getElementById('peta-spasial').scrollIntoView({ behavior: 'smooth' });
                map.flyTo([lat, lng], 16, { duration: 0.7 });
                L.popup()
                    .setLatLng([lat, lng])
                    .setContent('<b>' + name + '</b>')
                    .openOn(map);
            };

            let reportsData = [];
            try {
                reportsData = JSON.parse(mapElement.dataset.reports || '[]');
            } catch (err) {
                reportsData = [];
            }

            reportsData.forEach(function (report) {
                let color = '#6A994E';
                let label = 'Zona Hijau';
                if (report.zone_level === 'merah') {
                    color = '#E07A5F';
                    label = 'Zona Merah';
                } else if (report.zone_level === 'kuning') {
                    color = '#E9C46A';
                    label = 'Zona Kuning';
                }

                const cleanCategory = String(report.category || '').replace('_', ' ');
                const popupHtml =
                    '<div style="font-size:12px;line-height:1.45;">' +
                    '<strong>' + report.location_name + '</strong><br>' +
                    '<b>' + label + '</b> (' + cleanCategory + ') • Skor: <b>' + report.risk_score + '/100</b><br>' +
                    report.description +
                    '</div>';

                L.circleMarker([report.latitude, report.longitude], {
                    radius: 11,
                    fillColor: color,
                    color: '#1E1D1B',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                }).addTo(map).bindPopup(popupHtml);
            });

            const routeScenarios = [
                {
                    title: 'Koridor Stasiun Madiun → Alun-Alun (Via Jalur Barat)',
                    summary: 'Dialihkan melalui Jl. Diponegoro & Jl. Kartini untuk menghindari kepadatan/zona merah di koridor utama Jl. Pahlawan (±9 menit • 4,2 km).',
                    coords: [
                        [-7.6192, 111.5245],
                        [-7.6215, 111.5190],
                        [-7.6285, 111.5182],
                        [-7.6312, 111.5228]
                    ]
                },
                {
                    title: 'Koridor Utara → Simpang Demangan (Via Ring Timur)',
                    summary: 'Rute penghubung alternatif menghindari genangan & hambatan lalu lintas pusat kota (±11 menit • 5,1 km).',
                    coords: [
                        [-7.6210, 111.5295],
                        [-7.6290, 111.5315],
                        [-7.6395, 111.5288],
                        [-7.6456, 111.5252]
                    ]
                }
            ];

            let routeIndex = 0;
            let activeRouteLayer = null;

            window.cycleAlternativeRoute = function () {
                window.clearRouteOverlay(false);
                const scenario = routeScenarios[routeIndex % routeScenarios.length];
                routeIndex++;

                activeRouteLayer = L.polyline(scenario.coords, {
                    color: '#2A9D8F',
                    weight: 5,
                    opacity: 0.95,
                    dashArray: '10, 8',
                    className: 'animated-route'
                }).addTo(map);

                map.fitBounds(activeRouteLayer.getBounds(), { padding: [36, 36] });

                const infoBox = document.getElementById('routeInfo');
                infoBox.classList.remove('hidden');
                infoBox.innerHTML = '<div class="font-bold text-[#1D4E48] mb-0.5">' + scenario.title + '</div><div>' + scenario.summary + '</div>';
                document.getElementById('clearRouteBtn').classList.remove('hidden');
            };

            window.clearRouteOverlay = function (resetZoom) {
                const shouldReset = (resetZoom === undefined) ? true : resetZoom;
                if (activeRouteLayer) {
                    map.removeLayer(activeRouteLayer);
                    activeRouteLayer = null;
                }
                document.getElementById('routeInfo').classList.add('hidden');
                document.getElementById('clearRouteBtn').classList.add('hidden');
                if (shouldReset) {
                    map.flyTo(madiunCenter, 14, { duration: 0.6 });
                }
            };

            window.updateLiveRiskPreview = function () {
                const category = document.getElementById('categorySelect').value;
                const baseMap = {
                    kecelakaan: 75,
                    genangan_air: 60,
                    kemacetan: 45,
                    jalan_rusak: 35
                };
                let score = (baseMap[category] !== undefined) ? baseMap[category] : 20;
                if (isRainingNow) {
                    score += (category === 'genangan_air' || category === 'kecelakaan') ? 30 : 15;
                }
                score = Math.min(100, score);

                let zoneText = 'Zona Hijau • Terkendali';
                let badgeClass = 'mt-1 inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold bg-[#6A994E]/15 text-[#386641]';

                if (score >= 75) {
                    zoneText = 'Zona Merah • Hindari';
                    badgeClass = 'mt-1 inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold bg-[#E07A5F]/15 text-[#9E361C]';
                } else if (score >= 45) {
                    zoneText = 'Zona Kuning • Waspada';
                    badgeClass = 'mt-1 inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold bg-[#E9C46A]/30 text-[#8A6214]';
                }

                document.getElementById('liveRiskScore').innerHTML = score + '<span class="text-xs font-normal text-[#78716C]">/100</span>';
                const badge = document.getElementById('liveZoneBadge');
                badge.textContent = zoneText;
                badge.className = badgeClass;
            };

            window.filterZone = function (zone, btnElement) {
                document.querySelectorAll('.zone-filter-btn').forEach(function (btn) {
                    btn.classList.remove('bg-[#1E1D1B]', 'text-white', 'border-[#1E1D1B]');
                    btn.classList.add('bg-[#FAF8F5]', 'border-[#DDD5C9]');
                });
                btnElement.classList.remove('bg-[#FAF8F5]', 'border-[#DDD5C9]');
                btnElement.classList.add('bg-[#1E1D1B]', 'text-white', 'border-[#1E1D1B]');

                document.querySelectorAll('#reportsTableBody .report-row').forEach(function (row) {
                    if (zone === 'all' || row.dataset.zone === zone) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            };

            window.updateLiveRiskPreview();
        })();
    </script>
</body>
</html>