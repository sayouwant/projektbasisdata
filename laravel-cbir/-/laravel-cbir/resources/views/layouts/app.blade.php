<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CBIR Gambar')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --pin-red: #e60023;
            --pin-red-dark: #ad081b;
            --ink: #111111;
            --muted: #767676;
            --chip: #efefef;
            --chip-hover: #e2e2e2;
        }
        body { background:#fff; color:var(--ink); font-family:-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif; }
        a { color:inherit; }

        /* ---------- Navbar ---------- */
        .pin-nav { position:sticky; top:0; z-index:100; background:#fff; padding:.6rem 1rem; display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
        .pin-logo { width:40px; height:40px; border-radius:50%; background:var(--pin-red); color:#fff; display:grid; place-items:center; font-weight:800; text-decoration:none; font-size:1.2rem; flex:none; }
        .pin-logo:hover { background:var(--pin-red-dark); color:#fff; }
        .pin-link { padding:.6rem 1rem; border-radius:999px; font-weight:600; text-decoration:none; white-space:nowrap; }
        .pin-link:hover { background:var(--chip); }
        .pin-link.active { background:var(--ink); color:#fff; }
        .pin-search { flex:1; position:relative; min-width:0; }
        .pin-search input { width:100%; border:0; border-radius:999px; background:var(--chip); padding:.8rem 1.2rem .8rem 2.8rem; font-size:1rem; }
        .pin-search input:focus { outline:3px solid #8cc5ff; background:#fff; box-shadow:inset 0 0 0 2px #cdcdcd; }
        .pin-search svg { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--muted); }
        .btn-pin { background:var(--pin-red); color:#fff; border:0; border-radius:999px; font-weight:600; padding:.6rem 1.1rem; text-decoration:none; display:inline-block; }
        .btn-pin:hover { background:var(--pin-red-dark); color:#fff; }
        .btn-chip { background:var(--chip); color:var(--ink); border:0; border-radius:999px; font-weight:600; padding:.6rem 1.1rem; text-decoration:none; display:inline-block; }
        .btn-chip.is-on { background:var(--ink); color:#fff; }
        .hero { text-align:center; padding:1.5rem 1rem 1.25rem; }
        .hero h2 { font-weight:800; letter-spacing:-.02em; }
        .bigsearch { max-width:680px; margin:1rem auto 0; position:relative; }
        .bigsearch input[type=search] { width:100%; border:0; border-radius:999px; background:var(--chip); padding:1rem 3.4rem 1rem 3rem; font-size:1.05rem; }
        .bigsearch input[type=search]:focus { outline:3px solid #8cc5ff; background:#fff; box-shadow:inset 0 0 0 2px #cdcdcd; }
        .bigsearch .ico { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); color:var(--muted); pointer-events:none; }
        .cam-btn { position:absolute; right:.45rem; top:50%; transform:translateY(-50%); width:2.6rem; height:2.6rem; border-radius:50%; border:0; background:transparent; display:grid; place-items:center; color:var(--ink); }
        .cam-btn:hover { background:var(--chip-hover); }
        .cam-btn:focus-visible { outline:3px solid #8cc5ff; }
        .btn-chip:hover { background:var(--chip-hover); color:var(--ink); }

        /* ---------- Masonry ---------- */
        .masonry { column-count:5; column-gap:16px; padding:0 1rem 2rem; }
        @media (max-width:1400px){ .masonry{column-count:4;} }
        @media (max-width:1100px){ .masonry{column-count:3;} }
        @media (max-width:760px){ .masonry{column-count:2; column-gap:10px;} }
        .pin { break-inside:avoid; margin-bottom:16px; position:relative; }
        .pin-img-wrap { position:relative; border-radius:16px; overflow:hidden; background:var(--chip); display:block; }
        .pin-img-wrap img { width:100%; display:block; }
        .pin-overlay { position:absolute; inset:0; background:rgba(0,0,0,.35); opacity:0; transition:opacity .15s; display:flex; flex-direction:column; justify-content:space-between; padding:.7rem; }
        .pin:hover .pin-overlay, .pin:focus-within .pin-overlay { opacity:1; }
        .pin-overlay .top { display:flex; justify-content:flex-end; }
        .pin-overlay .bottom { display:flex; gap:.4rem; justify-content:flex-end; }
        .pin-act { background:#fff; color:var(--ink); border:0; border-radius:999px; padding:.4rem .8rem; font-size:.85rem; font-weight:600; text-decoration:none; }
        .pin-act:hover { background:var(--chip); }
        .pin-act.danger { background:var(--pin-red); color:#fff; }
        .pin-title { font-weight:600; font-size:.9rem; padding:.45rem .3rem 0; line-height:1.25; }
        .pin-meta { color:var(--muted); font-size:.8rem; padding:0 .3rem; }
        .score-chip { position:absolute; left:.6rem; bottom:.6rem; background:rgba(255,255,255,.95); border-radius:999px; padding:.2rem .65rem; font-size:.8rem; font-weight:700; }
        .rank-chip { position:absolute; left:.6rem; top:.6rem; background:var(--ink); color:#fff; border-radius:999px; padding:.15rem .6rem; font-size:.78rem; font-weight:700; }

        /* ---------- Cards / forms ---------- */
        .pin-card { border-radius:24px; box-shadow:0 1px 20px rgba(0,0,0,.1); background:#fff; }
        .form-control { border-radius:16px; padding:.75rem 1rem; }
        .form-control:focus { box-shadow:0 0 0 3px #8cc5ff; border-color:#8cc5ff; }
        .empty { text-align:center; padding:4rem 1rem; color:var(--muted); }
        .empty h4 { color:var(--ink); }
        .alert { border-radius:16px; }
        .page-wrap { max-width:1100px; margin:0 auto; padding:1rem; }
        .dropzone { border:2px dashed #cdcdcd; border-radius:24px; min-height:260px; display:grid; place-items:center; text-align:center; background:var(--chip); cursor:pointer; overflow:hidden; position:relative; }
        .dropzone:hover { background:var(--chip-hover); }
        .dropzone img { max-width:100%; max-height:420px; display:none; }
        .dropzone input { position:absolute; inset:0; opacity:0; cursor:pointer; }
        @media (prefers-reduced-motion:reduce){ .pin-overlay{transition:none;} }
    </style>
</head>
<body>

    <header class="pin-nav">
        <a class="pin-logo" href="{{ route('images.index') }}" title="Menu">C</a>
        <a class="pin-link {{ request()->routeIs('images.index') ? 'active' : '' }}" href="{{ route('images.index') }}">Menu</a>
        <div class="ms-auto d-flex gap-2 flex-wrap justify-content-end">
            <a class="btn-pin" href="{{ route('images.create') }}">Upload</a>
            <a class="btn-chip {{ request()->routeIs('images.search.form','images.search') ? 'is-on' : '' }}" href="{{ route('images.search.form') }}">Cari Gambar</a>
            <a class="btn-chip {{ request()->routeIs('images.gallery') ? 'is-on' : '' }}" href="{{ route('images.gallery') }}">Galeri</a>
        </div>
    </header>

    <div class="px-3">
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

</body>
</html>
