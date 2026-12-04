<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SMKN 4 Tasikmalaya</title>

    {{-- Font kutipan hero: cek nama font aslinya di Figma, lalu ganti link & font-family .kutipan --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gaegu:wght@700&family=Lora:ital@1&display=swap" rel="stylesheet">

    <style>
        :root {
            --hijau: #8bb5a3;
            --hijau-muda: #bdd4cb;
            --abu: #dcdcdc;
            --abu-foto: #e6e6e6;
            --teks: #111;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--abu);
            color: var(--teks);
            font-family: "Inter", "Helvetica Neue", Arial, sans-serif;
        }

        /* ---------- Navbar ---------- */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 50px 0 12px;
            height: 58px;
            background: var(--abu);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 14px;
        }

        .brand img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            object-fit: contain;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 56px;
        }

        .menu a {
            color: var(--teks);
            font-size: 14px;
            font-style: italic;
            text-decoration: none;
        }

        .menu a:hover,
        .menu a.aktif {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .menu form button {
            padding: 4px 14px;
            border: 1px solid var(--teks);
            border-radius: 6px;
            background: none;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .menu form button:hover {
            background: var(--teks);
            color: #fff;
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 40px;
            min-height: 222px;
            padding: 24px 40px 70px 50px;
            background: var(--hijau);
        }

        .kutipan {
            max-width: 330px;
            margin-top: 22px;
            color: #fff;
            font-family: "Gaegu", "Comic Sans MS", cursive;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.35;
        }

        .hero-foto {
            width: 207px;
            height: 131px;
            object-fit: cover;
            border-radius: 10px;
        }

        .tombol {
            position: absolute;
            left: 254px;
            bottom: 17px;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 0 26px;
            height: 35px;
            border-radius: 12px;
            background: var(--hijau-muda);
            color: var(--teks);
            font-family: "Lora", Georgia, serif;
            font-size: 13px;
            font-style: italic;
            text-decoration: none;
        }

        .tombol .panah {
            width: 52px;
            height: 1px;
            background: var(--teks);
            position: relative;
        }

        .tombol .panah::after {
            content: "";
            position: absolute;
            right: 0;
            top: -3px;
            width: 6px;
            height: 6px;
            border-top: 1px solid var(--teks);
            border-right: 1px solid var(--teks);
            transform: rotate(45deg);
        }

        .tombol:hover {
            background: #cddfd7;
        }

        /* ---------- Daftar lab ---------- */
        .daftar-lab {
            display: grid;
            grid-template-columns: repeat(4, 115px);
            justify-content: space-between;
            padding: 48px 42px 42px;
        }

        .lab {
            height: 137px;
            padding: 12px 9px 0;
            background: var(--hijau);
        }

        .lab .foto {
            width: 100%;
            height: 74px;
            border-radius: 3px;
            background: var(--abu-foto);
            object-fit: cover;
            display: block;
        }

        .lab p {
            margin: 18px 0 0 29px;
            color: #fff;
            font-size: 13px;
            font-style: italic;
        }

        /* ---------- Layar lebar ---------- */
        @media (min-width: 801px) {
            .daftar-lab {
                grid-template-columns: repeat(4, minmax(0, 230px));
                padding: 70px 120px 70px;
            }

            .lab {
                height: auto;
                padding: 18px 16px 18px;
            }

            .lab .foto {
                height: 110px;
            }

            .lab p {
                margin: 24px 0 6px 40px;
                font-size: 15px;
            }

            .hero {
                min-height: 290px;
                padding: 40px 90px 90px;
            }

            .kutipan {
                max-width: 440px;
                margin-top: 38px;
                font-size: 22px;
            }

            .hero-foto {
                width: 300px;
                height: 190px;
            }

            .tombol {
                left: 50%;
                transform: translateX(-50%);
                bottom: 22px;
                height: 46px;
                padding: 0 36px;
                font-size: 15px;
            }

            .navbar {
                padding: 0 80px 0 30px;
                height: 70px;
            }

            .brand {
                font-size: 15px;
            }

            .menu a {
                font-size: 15px;
            }
        }

        /* ---------- Tampilan HP ---------- */
        @media (max-width: 800px) {
            .navbar {
                flex-direction: column;
                height: auto;
                gap: 10px;
                padding: 12px 20px;
            }

            .menu {
                gap: 24px;
            }

            .hero {
                flex-direction: column;
                align-items: center;
                padding: 24px 20px 80px;
                text-align: center;
            }

            .kutipan {
                margin-top: 0;
            }

            .tombol {
                left: 50%;
                transform: translateX(-50%);
                white-space: nowrap;
            }

            .daftar-lab {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
                padding: 30px 20px;
            }

            .lab {
                height: auto;
                padding-bottom: 14px;
            }

            .lab p {
                margin-left: 0;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo PPLG">
            <span>SMKN 4 TASIKMALAYA</span>
        </div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>
            <a href="{{ route('guru') }}" class="{{ request()->routeIs('guru') ? 'aktif' : '' }}">Data Guru</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'aktif' : '' }}">About</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <section class="hero">
        <p class="kutipan">
            "Portofolio dan konsistensi latihan hari ini adalah modal terkuatmu di dunia kerja nanti."
        </p>

        <img src="{{ asset('images/hero.jpg') }}" alt="Kegiatan belajar di lab" class="hero-foto">

        <a href="{{ route('guru') }}" class="tombol">
            Kenali Guru
            <span class="panah"></span>
        </a>
    </section>

    <section class="daftar-lab">
        @foreach (['Lab1', 'Lab2', 'Lab3', 'Lab4'] as $lab)
            <div class="lab">
                <div class="foto"></div>
                <p>{{ $lab }}</p>
            </div>
        @endforeach
    </section>

</body>
</html>