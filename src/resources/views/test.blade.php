@php
    $erdPath = public_path('images/diagrams/portfolio-erd.png');
    $flowchartPath = public_path('images/diagrams/meal-plan-flowchart.png');

    $erdUrl = file_exists($erdPath)
        ? asset('images/diagrams/portfolio-erd.png')
        : null;

    $flowchartUrl = file_exists($flowchartPath)
        ? asset('images/diagrams/meal-plan-flowchart.png')
        : null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rencana Perancangan - ERD & Flowchart</title>

    <style>
        :root {
            --primary: #2457d6;
            --primary-soft: #eaf1ff;
            --text: #101828;
            --muted: #667085;
            --line: #e3eaf5;
            --white: #ffffff;
            --bg: #f7faff;
            --shadow: 0 18px 42px rgba(16, 24, 40, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 88% 6%, rgba(36, 87, 214, .12), transparent 28%),
                radial-gradient(circle at 8% 36%, rgba(69, 143, 255, .08), transparent 24%),
                linear-gradient(180deg, #ffffff 0%, #f6f9ff 46%, #ffffff 100%);
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1200px, calc(100% - 36px));
            margin: 0 auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 14px 0;
            background: rgba(247, 250, 255, .76);
            border-bottom: 1px solid rgba(227, 234, 245, .7);
            backdrop-filter: blur(18px);
        }

        .navbar-inner {
            min-height: 72px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(227, 234, 245, .98);
            border-radius: 18px;
            box-shadow: 0 16px 35px rgba(16, 24, 40, .09);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-mark {
            width: 58px;
            height: 48px;
            display: grid;
            place-items: center;
            color: var(--primary);
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: 900;
            letter-spacing: -7px;
            position: relative;
        }

        .brand-mark::before {
            content: "";
            position: absolute;
            inset: 6px 4px 7px 8px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(36, 87, 214, .10), rgba(255, 255, 255, .4));
            z-index: -1;
        }

        .brand strong {
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: .7px;
            line-height: 1.15;
        }

        .brand span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            padding: 10px 15px;
            border-radius: 999px;
            color: #344054;
            font-size: 14px;
            font-weight: 800;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .hero {
            padding: 56px 0 28px;
        }

        .hero-card {
            padding: 34px;
            border-radius: 30px;
            background:
                radial-gradient(circle at 90% 10%, rgba(36, 87, 214, .12), transparent 24%),
                linear-gradient(135deg, #f8fbff, #ffffff);
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: var(--shadow);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 99px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 12px;
            font-weight: 950;
            text-transform: uppercase;
            letter-spacing: .45px;
        }

        .eyebrow::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 99px;
            background: var(--primary);
            box-shadow: 0 0 0 5px rgba(36, 87, 214, .10);
        }

        h1 {
            max-width: 820px;
            margin: 16px 0 12px;
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.05;
            letter-spacing: -2px;
        }

        .lead {
            max-width: 760px;
            margin: 0;
            color: var(--muted);
            font-size: 17px;
        }

        .section {
            padding: 36px 0 70px;
        }

        .planning-layout {
            display: grid;
            grid-template-columns: .76fr 1.24fr;
            gap: 24px;
            align-items: start;
        }

        .info-card,
        .diagram-card {
            border-radius: 28px;
            background: #ffffff;
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: var(--shadow);
        }

        .info-card {
            position: sticky;
            top: 116px;
            padding: 26px;
        }

        .info-card h2 {
            margin: 14px 0 12px;
            font-size: 32px;
            line-height: 1.12;
            letter-spacing: -1px;
        }

        .info-card p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }

        .points {
            display: grid;
            gap: 12px;
            margin-top: 22px;
        }

        .point {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 14px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 14px;
            font-weight: 800;
        }

        .point span {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            font-size: 13px;
            font-weight: 950;
        }

        .diagram-stack {
            display: grid;
            gap: 24px;
        }

        .diagram-card {
            padding: 24px;
        }

        .diagram-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .diagram-head h3 {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .diagram-head p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .diagram-badge {
            padding: 8px 12px;
            border-radius: 99px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
            font-weight: 950;
            white-space: nowrap;
        }

        .diagram-frame {
            padding: 16px;
            border-radius: 22px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .diagram-frame img {
            width: 100%;
            height: auto;
            max-height: 760px;
            object-fit: contain;
            display: block;
            border-radius: 16px;
            background: #ffffff;
        }

        .diagram-frame.flowchart img {
            min-width: 900px;
            max-height: 260px;
        }

        .empty {
            min-height: 320px;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 28px;
            border-radius: 18px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            color: #64748b;
            font-weight: 800;
        }

        .empty code {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #eaf1ff;
            color: #2457d6;
            font-size: 12px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 13px;
            border: 1px solid rgba(36, 87, 214, .25);
            color: var(--primary);
            background: #fff;
            font-weight: 900;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            border-color: transparent;
            box-shadow: 0 14px 26px rgba(36, 87, 214, .25);
        }

        @media (max-width: 1020px) {
            .planning-layout {
                grid-template-columns: 1fr;
            }

            .info-card {
                position: static;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 660px) {
            .container {
                width: min(100% - 26px, 1200px);
            }

            .hero-card,
            .info-card,
            .diagram-card {
                padding: 20px;
            }

            h1 {
                letter-spacing: -1px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="navbar-inner">
                <a href="{{ route('home') }}" class="brand">
                    <div class="brand-mark">AR</div>
                    <div>
                        <strong>Adelia Rizky Cantika</strong>
                        <span>Personal Portfolio</span>
                    </div>
                </a>

                <nav class="nav-links">
                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                    <a href="{{ route('projects.index') }}" class="nav-link">Projects</a>
                    <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                    <a href="{{ route('test') }}" class="nav-link active">Test Diagram</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-card">
                    <div class="eyebrow">Rencana Perancangan Sistem</div>

                    <h1>ERD dan Flowchart Project Meal Plan</h1>

                    <p class="lead">
                        Halaman ini menampilkan rancangan database dan alur sistem project Meal Plan.
                        Diagram dibuat agar struktur tabel, relasi data, dan proses penggunaan sistem
                        lebih mudah dipahami secara visual.
                    </p>

                    <div class="actions">
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            ← Kembali ke Portfolio
                        </a>

                        <a href="{{ route('projects.index') }}" class="btn">
                            Lihat Projects
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="planning-layout">
                    <aside class="info-card">
                        <div class="eyebrow">Project Design</div>

                        <h2>Meal Plan System</h2>

                        <p>
                            Sistem Meal Plan digunakan untuk membantu pengguna membuat rencana makan,
                            memilih makanan, mengatur porsi, dan menghasilkan daftar kebutuhan belanja.
                        </p>

                        <div class="points">
                            <div class="point">
                                <span>1</span>
                                <div>
                                    Users menyimpan akun pengguna sebagai pemilik data meal plan.
                                </div>
                            </div>

                            <div class="point">
                                <span>2</span>
                                <div>
                                    Foods dan ingredients menyimpan data makanan serta bahan makanan.
                                </div>
                            </div>

                            <div class="point">
                                <span>3</span>
                                <div>
                                    Meal plans dan meal plan items menyimpan jadwal makanan pengguna.
                                </div>
                            </div>

                            <div class="point">
                                <span>4</span>
                                <div>
                                    Shopping list items menyimpan kebutuhan belanja berdasarkan meal plan.
                                </div>
                            </div>
                        </div>
                    </aside>

                    <div class="diagram-stack">
                        <article class="diagram-card">
                            <div class="diagram-head">
                                <div>
                                    <h3>ERD Project Meal Plan</h3>
                                    <p>
                                        Diagram relasi database untuk users, foods, food categories,
                                        ingredients, meal plans, meal plan items, dan shopping list items.
                                    </p>
                                </div>

                                <div class="diagram-badge">ERD</div>
                            </div>

                            <div class="diagram-frame">
                                @if ($erdUrl)
                                    <img
                                        src="{{ $erdUrl }}?v={{ time() }}"
                                        alt="ERD Project Meal Plan"
                                    >
                                @else
                                    <div class="empty">
                                        <div>
                                            ERD PNG belum ditemukan.
                                            <br>
                                            Simpan file ke:
                                            <br>
                                            <code>src/public/images/diagrams/portfolio-erd.png</code>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>

                        <article class="diagram-card">
                            <div class="diagram-head">
                                <div>
                                    <h3>Flowchart Sistem Meal Plan</h3>
                                    <p>
                                        Alur sistem mulai dari membuka website, register/login,
                                        masuk dashboard, memilih meal plan, input tanggal,
                                        memilih waktu makan, memilih makanan, input porsi,
                                        simpan, sampai melihat jadwal.
                                    </p>
                                </div>

                                <div class="diagram-badge">Flowchart</div>
                            </div>

                            <div class="diagram-frame flowchart">
                                @if ($flowchartUrl)
                                    <img
                                        src="{{ $flowchartUrl }}?v={{ time() }}"
                                        alt="Flowchart Sistem Meal Plan"
                                    >
                                @else
                                    <div class="empty">
                                        <div>
                                            Flowchart PNG belum ditemukan.
                                            <br>
                                            Simpan file ke:
                                            <br>
                                            <code>src/public/images/diagrams/meal-plan-flowchart.png</code>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>