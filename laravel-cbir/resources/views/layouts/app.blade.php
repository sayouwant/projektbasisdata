<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CBIR Gambar')</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23ff5fa6' d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #4a1a37;
            --muted: #7d4d68;
            --pink-50: #fff1f7;
            --pink-100: #ffe0ee;
            --pink-200: #ffc7de;
            --pink-300: #ffa6cc;
            --pink-400: #ff7eb6;
            --pink-500: #ff5fa6;
            --pink-600: #d6337f;
            --love: #ff2d7e;
            --card: rgba(255, 255, 255, .82);
            --line: rgba(255, 126, 182, .35);
            --shadow: 0 12px 32px rgba(214, 51, 127, .18);
            --shadow-sm: 0 4px 14px rgba(214, 51, 127, .15);
            --grad-btn: linear-gradient(135deg, #ffa3cd 0%, #ff6fae 100%);
        }

        html { min-height: 100%; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            font-family: "Nunito", "Segoe UI", system-ui, -apple-system, Roboto, Helvetica, Arial, sans-serif;
            background:
                radial-gradient(900px 500px at 8% -5%, rgba(255, 170, 210, .75), transparent 60%),
                radial-gradient(800px 500px at 100% 0%, rgba(222, 196, 255, .75), transparent 60%),
                radial-gradient(900px 600px at 50% 110%, rgba(255, 196, 224, .85), transparent 60%),
                linear-gradient(160deg, #fff4f9 0%, #ffe0ef 50%, #f8e1ff 100%);
            background-attachment: fixed;
        }
        a { color: inherit; }
        .text-muted { color: var(--muted) !important; }
        .bg-light { background: var(--pink-50) !important; }

        /* ---------- Navbar ---------- */
        .pin-nav {
            position: sticky; top: .6rem; z-index: 100;
            margin: .6rem .8rem 0; padding: .55rem .75rem;
            display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
            background: rgba(255, 255, 255, .72);
            -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px);
            border: 1px solid var(--line); border-radius: 28px; box-shadow: var(--shadow-sm);
        }
        .pin-logo {
            width: 42px; height: 42px; border-radius: 50%; flex: none;
            background: linear-gradient(135deg, #ff8cbf, #ff3d8b);
            color: #fff; display: grid; place-items: center; text-decoration: none;
            box-shadow: 0 4px 12px rgba(255, 45, 126, .35);
        }
        .pin-logo:hover { color: #fff; transform: rotate(-6deg) scale(1.05); }
        .pin-logo svg { fill: currentColor; }
        .pin-link {
            padding: .5rem 1rem; border-radius: 999px; font-weight: 700;
            text-decoration: none; white-space: nowrap; color: var(--ink);
        }
        .pin-link:hover { background: var(--pink-100); color: var(--ink); }
        .pin-link.active { background: var(--ink); color: #fff; }
        .fav-count {
            display: inline-block; min-width: 1.35rem; padding: 0 .4rem; margin-left: .35rem;
            border-radius: 999px; background: var(--pink-400); color: var(--ink);
            font-size: .75rem; font-weight: 800; line-height: 1.35rem; text-align: center;
        }
        .fav-count[hidden] { display: none; }
        .pin-link.active .fav-count { background: #fff; }

        .btn-pin {
            background: var(--grad-btn); color: var(--ink); border: 0; border-radius: 999px;
            font-weight: 800; padding: .6rem 1.2rem; text-decoration: none; display: inline-block;
            box-shadow: 0 6px 16px rgba(255, 95, 166, .35); cursor: pointer;
            transition: transform .15s, box-shadow .15s, filter .15s;
        }
        .btn-pin:hover { color: var(--ink); transform: translateY(-1px); filter: brightness(1.04); box-shadow: 0 8px 20px rgba(255, 95, 166, .45); }
        .btn-chip {
            background: rgba(255, 255, 255, .8); color: var(--ink); border: 1px solid var(--line);
            border-radius: 999px; font-weight: 700; padding: .55rem 1.1rem;
            text-decoration: none; display: inline-block; cursor: pointer;
        }
        .btn-chip:hover { background: #fff; color: var(--ink); }
        .btn-chip.is-on { background: var(--ink); color: #fff; border-color: var(--ink); }

        /* ---------- Hero & pencarian ---------- */
        .hero { text-align: center; padding: 2rem 1rem 1.25rem; }
        .hero h2 { font-weight: 800; letter-spacing: -.01em; font-size: clamp(1.7rem, 4vw, 2.4rem); }
        .hero h2 .grad {
            background: linear-gradient(90deg, #d6337f, #8e44d6);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .bigsearch { max-width: 680px; margin: 1rem auto 0; position: relative; }
        .bigsearch input[type=search] {
            width: 100%; border: 2px solid transparent; border-radius: 999px;
            background: rgba(255, 255, 255, .92); box-shadow: var(--shadow-sm);
            padding: 1rem 3.4rem 1rem 3rem; font-size: 1.05rem; color: var(--ink);
        }
        .bigsearch input[type=search]::placeholder { color: var(--muted); opacity: .85; }
        .bigsearch input[type=search]:focus { outline: 0; border-color: var(--pink-400); box-shadow: 0 0 0 4px rgba(255, 126, 182, .3); }
        .bigsearch .ico { position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        .cam-btn {
            position: absolute; right: .45rem; top: 50%; transform: translateY(-50%);
            width: 2.6rem; height: 2.6rem; border-radius: 50%; border: 0; background: transparent;
            display: grid; place-items: center; color: var(--ink);
        }
        .cam-btn:hover { background: var(--pink-100); }
        .cam-btn:focus-visible { outline: 3px solid var(--ink); }

        /* ---------- Masonry (gaya Pinterest) ---------- */
        .masonry { column-count: 5; column-gap: 18px; padding: 0 1rem 2rem; }
        @media (max-width: 1400px) { .masonry { column-count: 4; } }
        @media (max-width: 1100px) { .masonry { column-count: 3; } }
        @media (max-width: 760px)  { .masonry { column-count: 2; column-gap: 12px; } }
        .pin { break-inside: avoid; margin-bottom: 18px; position: relative; }
        .pin-img-wrap {
            position: relative; display: block; overflow: hidden;
            border-radius: 20px; border: 3px solid #fff; background: var(--pink-100);
            box-shadow: var(--shadow-sm); transition: transform .2s, box-shadow .2s;
        }
        .pin:hover .pin-img-wrap { transform: translateY(-3px); box-shadow: var(--shadow); }
        .pin-img-wrap a { display: block; }
        .pin-img-wrap img { width: 100%; display: block; }
        .pin-overlay {
            position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .15s;
            background: linear-gradient(to top, rgba(122, 28, 80, .62) 0%, rgba(122, 28, 80, 0) 55%);
            display: flex; flex-direction: column; justify-content: flex-end; padding: .7rem;
        }
        .pin:hover .pin-overlay, .pin:focus-within .pin-overlay { opacity: 1; }
        .pin-overlay .bottom { display: flex; gap: .4rem; justify-content: flex-end; }
        .pin-act {
            pointer-events: auto; background: #fff; color: var(--ink); border: 0; border-radius: 999px;
            padding: .4rem .8rem; font-size: .85rem; font-weight: 800; text-decoration: none;
        }
        .pin-act:hover { background: var(--pink-100); color: var(--ink); }
        .pin-act.primary { background: var(--grad-btn); }
        .pin-title { font-weight: 800; font-size: .95rem; padding: .5rem .35rem 0; line-height: 1.25; }
        .pin-meta { color: var(--muted); font-size: .8rem; padding: 0 .35rem; }
        .score-chip, .rank-chip {
            position: absolute; border-radius: 999px; font-weight: 800; pointer-events: none;
        }
        .score-chip { left: .6rem; bottom: .6rem; background: rgba(255, 255, 255, .95); color: var(--ink); padding: .2rem .65rem; font-size: .8rem; }
        .rank-chip { left: .6rem; top: .6rem; background: var(--ink); color: #fff; padding: .15rem .6rem; font-size: .78rem; }

        /* ---------- Tombol favorit (hati) ---------- */
        .fav-form { margin: 0; }
        .fav-corner { position: absolute; top: .6rem; right: .6rem; z-index: 3; }
        .fav-btn {
            display: inline-grid; place-items: center; width: 2.4rem; height: 2.4rem;
            border: 0; border-radius: 50%; background: rgba(255, 255, 255, .94); color: var(--pink-600);
            box-shadow: 0 2px 10px rgba(122, 28, 80, .28); cursor: pointer;
            transition: transform .15s, background .15s;
        }
        .fav-btn:hover { transform: scale(1.1); background: #fff; }
        .fav-btn:focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }
        .fav-btn svg { fill: none; stroke: currentColor; stroke-width: 2; stroke-linejoin: round; pointer-events: none; }
        .fav-btn.is-fav { color: var(--love); }
        .fav-btn.is-fav svg { fill: currentColor; }
        .fav-btn.pop svg { animation: pop .35s ease; }
        @keyframes pop { 0% { transform: scale(1); } 40% { transform: scale(1.4); } 100% { transform: scale(1); } }

        .fav-inline .fav-btn {
            width: auto; height: auto; padding: .55rem 1.1rem; border-radius: 999px;
            display: inline-flex; align-items: center; gap: .45rem;
            font-weight: 800; font-size: 1rem; color: var(--ink);
            background: rgba(255, 255, 255, .85); border: 1px solid var(--line); box-shadow: none;
        }
        .fav-inline .fav-btn svg { color: var(--pink-600); }
        .fav-inline .fav-btn.is-fav { background: var(--pink-100); border-color: var(--love); }
        .fav-inline .fav-btn.is-fav svg { color: var(--love); }

        /* ---------- Kartu, form, dan lain-lain ---------- */
        .pin-card {
            border-radius: 28px; background: var(--card); border: 1px solid rgba(255, 255, 255, .9);
            box-shadow: var(--shadow); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
        }
        .form-control { border-radius: 16px; padding: .75rem 1rem; border: 2px solid var(--pink-200); background: #fff; color: var(--ink); }
        .form-control:focus { border-color: var(--pink-400); box-shadow: 0 0 0 4px rgba(255, 126, 182, .28); }
        .empty { text-align: center; padding: 4rem 1rem; color: var(--muted); }
        .empty h4 { color: var(--ink); font-weight: 800; }
        .alert { border-radius: 18px; border: 0; box-shadow: var(--shadow-sm); }
        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 1rem; }
        .dropzone {
            border: 2px dashed var(--pink-300); border-radius: 24px; min-height: 260px;
            display: grid; place-items: center; text-align: center;
            background: rgba(255, 255, 255, .65); cursor: pointer; overflow: hidden; position: relative;
        }
        .dropzone:hover { background: rgba(255, 255, 255, .95); }
        .dropzone img { max-width: 100%; max-height: 420px; display: none; }
        .dropzone input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .page-title { font-weight: 800; }
        .foot { text-align: center; color: var(--muted); font-size: .85rem; padding: 1rem 1rem 2rem; }

        @media (prefers-reduced-motion: reduce) {
            .pin-img-wrap, .pin-overlay, .fav-btn, .btn-pin { transition: none; }
            .fav-btn.pop svg { animation: none; }
            .pin:hover .pin-img-wrap { transform: none; }
        }
    </style>
</head>
<body>

    <header class="pin-nav">
        <a class="pin-logo" href="{{ route('images.index') }}" title="Menu" aria-label="Beranda">
            <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </a>
        <a class="pin-link {{ request()->routeIs('images.index') ? 'active' : '' }}" href="{{ route('images.index') }}">Menu</a>
        <a class="pin-link {{ request()->routeIs('images.favorites') ? 'active' : '' }}" href="{{ route('images.favorites') }}">Favorit<span class="fav-count" data-fav-count @if (($favCount ?? 0) < 1) hidden @endif>{{ $favCount ?? 0 }}</span></a>
        <div class="ms-auto d-flex gap-2 flex-wrap justify-content-end">
            <a class="btn-pin" href="{{ route('images.create') }}">Upload</a>
            <a class="btn-chip {{ request()->routeIs('images.search.form','images.search') ? 'is-on' : '' }}" href="{{ route('images.search.form') }}">Cari Gambar</a>
            <a class="btn-chip {{ request()->routeIs('images.gallery') ? 'is-on' : '' }}" href="{{ route('images.gallery') }}">Galeri</a>
        </div>
    </header>

    <div class="px-3 mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @yield('content')

    <footer class="foot">Dibuat dengan &#9825; &middot; CBIR Gambar</footer>

    <script>
        // Tombol hati: kirim permintaan di latar belakang (tanpa memuat ulang halaman).
        // Jika gagal, form dikirim biasa sebagai cadangan.
        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.fav-form');
            if (!form) return;
            e.preventDefault();

            const token = document.querySelector('meta[name="csrf-token"]').content;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error('Permintaan gagal');
                const data = await res.json();

                // Perbarui semua tombol hati untuk gambar yang sama (bisa ada di beberapa tempat)
                const id = form.querySelector('.fav-btn').dataset.favId;
                document.querySelectorAll('.fav-btn[data-fav-id="' + id + '"]').forEach(function (btn) {
                    btn.classList.toggle('is-fav', data.is_favorite);
                    btn.setAttribute('aria-pressed', data.is_favorite ? 'true' : 'false');
                    btn.setAttribute('aria-label', data.is_favorite ? 'Hapus dari favorit' : 'Tambahkan ke favorit');
                    btn.classList.remove('pop');
                    void btn.offsetWidth;
                    btn.classList.add('pop');
                });

                // Perbarui lencana angka di menu
                document.querySelectorAll('[data-fav-count]').forEach(function (el) {
                    el.textContent = data.total_favorites;
                    el.hidden = data.total_favorites < 1;
                });

                // Di halaman Favorit: gambar yang di-unfavorite langsung hilang dari daftar
                const daftar = form.closest('[data-unfav-remove]');
                if (daftar && !data.is_favorite) {
                    const pin = form.closest('.pin');
                    pin.style.transition = 'opacity .25s, transform .25s';
                    pin.style.opacity = '0';
                    pin.style.transform = 'scale(.95)';
                    setTimeout(function () {
                        pin.remove();
                        if (!daftar.querySelector('.pin')) window.location.reload();
                    }, 260);
                }
            } catch (err) {
                form.submit();
            }
        });
    </script>

</body>
</html>
