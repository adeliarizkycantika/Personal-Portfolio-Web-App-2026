@php
    try {
        $layoutProfile = \App\Models\Profile::query()->first();
    } catch (\Throwable $e) {
        $layoutProfile = null;
    }

    $layoutName = $layoutProfile?->name ?? 'Adelia Rizky Cantika';
    $layoutEmail = $layoutProfile?->email ?? 'adeliarizkycantikaa@gmail.com';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portfolio' }} - {{ $layoutName }}</title>

    @livewireStyles

    <style>
        :root {
            --primary: #2457d6;
            --primary-dark: #173ea5;
            --primary-soft: #eaf1ff;
            --primary-soft-2: #f4f8ff;
            --navy: #071b3a;
            --navy-2: #0b2a58;
            --text: #101828;
            --muted: #667085;
            --line: #e3eaf5;
            --white: #ffffff;
            --bg: #f7faff;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --radius: 24px;
            --radius-sm: 16px;
            --shadow: 0 22px 55px rgba(16, 24, 40, .12);
            --shadow-soft: 0 12px 30px rgba(16, 24, 40, .08);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 87% 5%, rgba(36, 87, 214, .12), transparent 26%),
                radial-gradient(circle at 8% 36%, rgba(69, 143, 255, .08), transparent 24%),
                linear-gradient(180deg, #ffffff 0%, #f6f9ff 43%, #ffffff 100%);
            line-height: 1.65;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        textarea {
            font: inherit;
        }

        .container {
            width: min(1200px, calc(100% - 36px));
            margin: 0 auto;
        }

        .navbar-wrap {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 14px 0;
            background: rgba(247, 250, 255, .76);
            border-bottom: 1px solid rgba(227, 234, 245, .7);
            backdrop-filter: blur(18px);
        }

        .navbar {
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
            min-width: 248px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-mark {
            width: 62px;
            height: 50px;
            display: grid;
            place-items: center;
            color: var(--primary);
            font-family: Georgia, serif;
            font-size: 38px;
            font-weight: 900;
            letter-spacing: -7px;
            line-height: 1;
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

        .brand-mark::after {
            content: "";
            position: absolute;
            left: 10px;
            right: 8px;
            bottom: 5px;
            height: 3px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }

        .brand-info strong {
            display: block;
            font-size: 14px;
            line-height: 1.15;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .brand-info span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
        }

        .nav-links {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .nav-link {
            position: relative;
            padding: 10px 15px;
            border-radius: 999px;
            color: #344054;
            font-size: 14px;
            font-weight: 800;
            transition: .2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .nav-link.active::after {
            content: "";
            position: absolute;
            width: 5px;
            height: 5px;
            left: 50%;
            bottom: 3px;
            transform: translateX(-50%);
            border-radius: 50%;
            background: var(--primary);
        }

        .nav-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 44px;
            padding: 11px 17px;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            box-shadow: 0 14px 26px rgba(36, 87, 214, .25);
            font-size: 14px;
            font-weight: 900;
            white-space: nowrap;
        }

        .section {
            padding: 70px 0;
        }

        .section-tight {
            padding: 46px 0;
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

        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 26px;
        }

        .section-title {
            margin: 10px 0 0;
            font-size: clamp(30px, 4vw, 44px);
            line-height: 1.12;
            letter-spacing: -1.2px;
        }

        .section-description {
            max-width: 670px;
            margin: 12px 0 0;
            color: var(--muted);
        }

        .grid {
            display: grid;
            gap: 22px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .card {
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(227, 234, 245, .98);
            border-radius: var(--radius);
            box-shadow: var(--shadow-soft);
        }

        .btn {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            border: 1px solid transparent;
            font-weight: 900;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            box-shadow: 0 14px 28px rgba(36, 87, 214, .24);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(36, 87, 214, .30);
        }

        .btn-outline {
            color: var(--primary);
            background: #fff;
            border-color: rgba(36, 87, 214, .25);
        }

        .btn-outline:hover {
            background: var(--primary-soft);
        }

        .hero {
            position: relative;
            padding: 48px 0 28px;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            right: -150px;
            top: 8px;
            width: 420px;
            height: 570px;
            border-radius: 55% 45% 43% 57%;
            background: linear-gradient(180deg, rgba(36, 87, 214, .12), rgba(36, 87, 214, .02));
            z-index: -1;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: 70px;
            top: 110px;
            width: 110px;
            height: 110px;
            background-image: radial-gradient(rgba(36, 87, 214, .25) 1.2px, transparent 1.2px);
            background-size: 12px 12px;
            opacity: .65;
            z-index: -1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: .92fr 1.15fr;
            align-items: center;
            gap: 70px;
        }

        .portrait-card {
            position: relative;
            width: min(100%, 440px);
            margin: 0 auto;
        }

        .portrait-frame {
            height: 424px;
            overflow: hidden;
            border-radius: 22px;
            border: 1px solid rgba(203, 213, 225, .95);
            background:
                radial-gradient(circle at 72% 25%, rgba(255, 209, 153, .9), transparent 23%),
                linear-gradient(135deg, #dce8ff 0%, #ffffff 48%, #eef5ff 100%);
            box-shadow: var(--shadow);
            position: relative;
        }

        .portrait-frame::before {
            content: "";
            position: absolute;
            left: 28px;
            top: 32px;
            width: 150px;
            height: 115px;
            border-radius: 18px;
            background: linear-gradient(180deg, rgba(9, 26, 58, .95), rgba(13, 42, 89, .92));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .08);
        }

        .portrait-frame::after {
            content: "";
            position: absolute;
            left: 45px;
            top: 54px;
            width: 98px;
            height: 58px;
            background:
                linear-gradient(90deg, #60a5fa 45%, transparent 45%) 0 0 / 36px 8px,
                linear-gradient(90deg, #a78bfa 35%, transparent 35%) 0 16px / 48px 8px,
                linear-gradient(90deg, #34d399 55%, transparent 55%) 0 32px / 42px 8px;
            opacity: .9;
            border-radius: 8px;
        }

        .portrait-frame img {
            position: relative;
            z-index: 3;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .portrait-illustration {
            position: relative;
            z-index: 2;
            height: 100%;
            display: grid;
            place-items: end center;
            padding: 34px 34px 0;
        }

        .person {
            width: 265px;
            height: 350px;
            position: relative;
        }

        .person-hijab {
            position: absolute;
            left: 44px;
            top: 10px;
            width: 178px;
            height: 235px;
            border-radius: 85px 85px 78px 78px;
            background: linear-gradient(145deg, #0f1d3a, #1d315d);
            box-shadow: 0 18px 36px rgba(15, 23, 42, .20);
        }

        .person-face {
            position: absolute;
            left: 78px;
            top: 54px;
            width: 108px;
            height: 128px;
            border-radius: 55px 55px 48px 48px;
            background: linear-gradient(160deg, #ffe1c7, #f2b994);
            border: 5px solid rgba(255, 255, 255, .16);
        }

        .person-face::before,
        .person-face::after {
            content: "";
            position: absolute;
            top: 45px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #1f2937;
        }

        .person-face::before {
            left: 29px;
        }

        .person-face::after {
            right: 29px;
        }

        .person-smile {
            position: absolute;
            left: 42px;
            top: 85px;
            width: 28px;
            height: 13px;
            border-bottom: 3px solid #b45353;
            border-radius: 0 0 20px 20px;
        }

        .person-body {
            position: absolute;
            left: 28px;
            bottom: 0;
            width: 210px;
            height: 170px;
            border-radius: 80px 80px 18px 18px;
            background: linear-gradient(145deg, #fff8ee, #f3e6da);
        }

        .person-body::before {
            content: "";
            position: absolute;
            top: 28px;
            left: 88px;
            width: 32px;
            height: 95px;
            border-radius: 99px;
            background: linear-gradient(180deg, #1d315d, #101d38);
        }

        .floating-note {
            position: absolute;
            left: -30px;
            bottom: 28px;
            z-index: 5;
            width: 252px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 17px;
            background: rgba(255, 255, 255, .90);
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: 0 16px 35px rgba(16, 24, 40, .14);
            backdrop-filter: blur(14px);
        }

        .note-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: var(--primary);
            background: var(--primary-soft);
            font-weight: 950;
        }

        .floating-note strong {
            display: block;
            font-size: 13px;
            line-height: 1.25;
        }

        .floating-note span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.35;
        }

        .hero-copy h1 {
            margin: 16px 0 14px;
            font-size: clamp(46px, 7vw, 76px);
            line-height: 1.02;
            letter-spacing: -3.2px;
        }

        .hero-copy h1 span {
            color: var(--primary);
        }

        .hero-lead {
            max-width: 720px;
            margin: 0;
            color: #344054;
            font-size: clamp(18px, 2.2vw, 23px);
            line-height: 1.48;
        }

        .hero-lead strong {
            color: var(--primary);
            font-weight: 900;
        }

        .hero-bio {
            max-width: 660px;
            margin: 18px 0 0;
            color: var(--muted);
        }

        .socials {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .social {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: var(--primary);
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 8px 18px rgba(16, 24, 40, .06);
            font-weight: 950;
            font-size: 13px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .skills-band {
            margin-top: 34px;
            padding: 30px;
            border-radius: 30px;
            background: rgba(247, 250, 255, .88);
            border: 1px solid rgba(227, 234, 245, .9);
            box-shadow: 0 20px 50px rgba(16, 24, 40, .06);
        }

        .skills-head {
            text-align: center;
            margin-bottom: 24px;
        }

        .skills-head p {
            margin: 0;
            color: var(--primary);
            font-size: 12px;
            font-weight: 950;
            letter-spacing: .45px;
            text-transform: uppercase;
        }

        .skills-head h2 {
            margin: 5px 0 0;
            font-size: 24px;
            line-height: 1.18;
        }

        .skills-list {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 18px;
        }

        .skill-card {
            min-height: 168px;
            padding: 24px 14px;
            text-align: center;
            border-radius: 22px;
            background: #fff;
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: 0 12px 24px rgba(16, 24, 40, .06);
            transition: .2s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .skill-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-soft);
        }

        .skill-mark {
            width: 86px;
            height: 86px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 24px;
            background: linear-gradient(145deg, #f7faff, #ffffff);
            border: 1px solid #d9e4f4;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9);
            overflow: hidden;
        }

        .skill-mark svg,
        .skill-mark img {
            width: 46px;
            height: 46px;
            display: block;
            object-fit: contain;
        }

        .skill-card strong {
            display: block;
            font-size: 14px;
            line-height: 1.35;
            margin-bottom: 4px;
        }

        .skill-card small {
            display: block;
            margin-top: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.55;
        }

        .project-card {
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-radius: 22px;
            background: #fff;
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: var(--shadow-soft);
            transition: .2s ease;
        }

        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .project-thumb {
            height: 170px;
            display: block;
            overflow: hidden;
            position: relative;
            background:
                radial-gradient(circle at 78% 18%, rgba(255, 255, 255, .35), transparent 20%),
                linear-gradient(135deg, #071b3a, #2457d6);
        }

        .project-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .project-thumb-fallback {
            height: 100%;
            padding: 16px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .project-thumb-fallback strong {
            max-width: 260px;
            font-size: 16px;
            line-height: 1.25;
        }

        .mock-dashboard {
            display: grid;
            grid-template-columns: 62px 1fr;
            gap: 10px;
            min-height: 96px;
            padding: 10px;
            border-radius: 15px;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .22);
            backdrop-filter: blur(8px);
        }

        .mock-side {
            border-radius: 12px;
            background: rgba(7, 27, 58, .45);
        }

        .mock-main {
            display: grid;
            gap: 8px;
        }

        .mock-line {
            height: 10px;
            border-radius: 99px;
            background: rgba(255, 255, 255, .72);
        }

        .mock-line:nth-child(2) {
            width: 72%;
        }

        .mock-line:nth-child(3) {
            width: 88%;
        }

        .mock-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 7px;
            margin-top: 4px;
        }

        .mock-card {
            height: 32px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .22);
        }

        .project-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .project-top {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 950;
        }

        .status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-planned {
            color: #b45309;
            background: rgba(245, 158, 11, .13);
        }

        .status-in_progress {
            color: #1d4ed8;
            background: rgba(59, 130, 246, .13);
        }

        .status-completed {
            color: #15803d;
            background: rgba(34, 197, 94, .13);
        }

        .project-body h3 {
            margin: 0 0 8px;
            font-size: 18px;
            line-height: 1.25;
        }

        .project-body p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.55;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 16px;
        }

        .tag {
            padding: 6px 9px;
            border-radius: 99px;
            color: #344054;
            background: #f1f5f9;
            font-size: 12px;
            font-weight: 800;
        }

        .project-footer {
            margin-top: auto;
            padding-top: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .progress-mini {
            height: 8px;
            flex: 1;
            overflow: hidden;
            border-radius: 99px;
            background: #e2e8f0;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--primary), #38bdf8);
        }

        .contact-panel {
            padding: 28px;
            border-radius: 30px;
            border: 1px solid rgba(227, 234, 245, .98);
            background:
                radial-gradient(circle at 3% 93%, rgba(36, 87, 214, .09), transparent 24%),
                linear-gradient(135deg, #eef5ff, #ffffff);
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .contact-panel::before {
            content: "";
            position: absolute;
            left: 20px;
            bottom: 22px;
            width: 120px;
            height: 120px;
            background-image: radial-gradient(rgba(36, 87, 214, .20) 1.2px, transparent 1.2px);
            background-size: 12px 12px;
            opacity: .75;
        }

        .contact-panel > * {
            position: relative;
            z-index: 2;
        }

        .contact-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 26px;
        }

        .contact-mini {
            padding: 15px;
            border-radius: 17px;
            background: #fff;
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: 0 10px 22px rgba(16, 24, 40, .055);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .contact-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            color: #fff;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            font-weight: 950;
        }

        .contact-mini strong {
            display: block;
            font-size: 13px;
        }

        .contact-mini span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            word-break: break-word;
            line-height: 1.35;
        }

        .form-card {
            padding: 22px;
            border-radius: 23px;
            background: rgba(255, 255, 255, .97);
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: var(--shadow-soft);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .input,
        .textarea {
            width: 100%;
            padding: 13px 14px;
            border-radius: 14px;
            border: 1px solid #dbe4f0;
            background: #fff;
            color: var(--text);
            outline: none;
            transition: .2s ease;
        }

        .textarea {
            min-height: 134px;
            resize: vertical;
        }

        .input:focus,
        .textarea:focus {
            border-color: rgba(36, 87, 214, .68);
            box-shadow: 0 0 0 4px rgba(36, 87, 214, .10);
        }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 12px;
        }

        .alert-success {
            margin-bottom: 14px;
            padding: 13px 15px;
            border-radius: 14px;
            color: #15803d;
            background: rgba(34, 197, 94, .10);
            border: 1px solid rgba(34, 197, 94, .25);
            font-weight: 850;
        }

        .filter {
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter button {
            padding: 10px 15px;
            border-radius: 99px;
            border: 1px solid var(--line);
            background: #fff;
            color: #344054;
            font-weight: 900;
            cursor: pointer;
            transition: .2s ease;
        }

        .filter button:hover,
        .filter button.active {
            color: #fff;
            border-color: var(--primary);
            background: var(--primary);
        }

        .detail-shell {
            display: grid;
            grid-template-columns: 1.2fr .78fr;
            gap: 22px;
            align-items: start;
        }

        .detail-card {
            padding: 28px;
        }

        .detail-card h1 {
            margin: 14px 0 12px;
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1.08;
            letter-spacing: -1.8px;
        }

        .detail-meta {
            display: grid;
            gap: 14px;
        }

        .meta-box {
            padding: 18px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid rgba(227, 234, 245, .98);
            box-shadow: 0 10px 22px rgba(16, 24, 40, .045);
        }

        .meta-box strong {
            display: block;
            margin-bottom: 7px;
        }

        .empty-state {
            padding: 34px;
            border-radius: 24px;
            background: #fff;
            border: 1px dashed #cbd5e1;
            color: var(--muted);
            text-align: center;
        }

        .footer {
            margin-top: 38px;
            padding: 38px 0;
        }

        .footer-inner {
            padding: 34px;
            border-radius: 22px;
            color: #dbeafe;
            background:
                radial-gradient(circle at 92% 0%, rgba(59, 130, 246, .24), transparent 29%),
                linear-gradient(135deg, #061936, #0b2a58);
            display: grid;
            grid-template-columns: 1.1fr .72fr 1fr;
            gap: 34px;
            box-shadow: 0 25px 55px rgba(7, 27, 58, .20);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 12px;
        }

        .footer-logo .brand-mark {
            width: 50px;
            height: 42px;
            color: #fff;
            font-size: 30px;
        }

        .footer h4 {
            margin: 0 0 12px;
            color: #fff;
        }

        .footer p {
            margin: 0;
            color: #bed3f3;
            font-size: 14px;
        }

        .footer-links {
            display: grid;
            gap: 9px;
        }

        .footer-links a {
            max-width: 190px;
            display: flex;
            justify-content: space-between;
            color: #dbeafe;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #fff;
        }

        @media (max-width: 1020px) {
            .navbar {
                flex-wrap: wrap;
                padding: 18px;
            }

            .brand {
                min-width: auto;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 3px;
            }

            .hero-grid,
            .grid-2,
            .detail-shell {
                grid-template-columns: 1fr;
            }

            .grid-4,
            .grid-3 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .skills-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .footer-inner {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 660px) {
            .container {
                width: min(100% - 26px, 1200px);
            }

            .section {
                padding: 52px 0;
            }

            .section-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .grid-4,
            .grid-3,
            .skills-list,
            .contact-info-grid,
            .form-row {
                grid-template-columns: 1fr;
            }

            .portrait-frame {
                height: 360px;
            }

            .person {
                transform: scale(.86);
                transform-origin: bottom center;
            }

            .floating-note {
                position: static;
                width: calc(100% - 28px);
                margin: -36px auto 0;
            }

            .nav-action {
                width: 100%;
            }

            .hero-copy h1 {
                letter-spacing: -1.8px;
            }

            .contact-panel,
            .footer-inner {
                padding: 22px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar-wrap">
        <div class="container">
            <nav class="navbar">
                <a href="{{ route('home') }}" class="brand">
                    <div class="brand-mark">AR</div>
                    <div class="brand-info">
                        <strong>{{ $layoutName }}</strong>
                        <span>Personal Portfolio</span>
                    </div>
                </a>

                <div class="nav-links">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>

                    <a href="{{ route('home') }}#about" class="nav-link">
                        About
                    </a>

                    <a href="{{ route('home') }}#skills" class="nav-link">
                        Skills
                    </a>

                    <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        Projects
                    </a>

                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                        Contact
                    </a>
                </div>

                <a href="{{ route('contact') }}" class="nav-action">
                    ☺ Let’s Talk
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <div class="footer-logo">
                        <div class="brand-mark">AR</div>
                        <div>
                            <h4 style="margin: 0;">{{ $layoutName }}</h4>
                            <p>Laravel Web Developer</p>
                        </div>
                    </div>

                    <p>
                        Building web applications with clean structure, useful features,
                        and comfortable user experience.
                    </p>

                    <div class="socials" style="margin-top: 18px;">
                        <a class="social" href="{{ $layoutProfile?->github_url ?? '#' }}" target="_blank" title="GitHub">
                            GH
                        </a>

                        <a class="social" href="{{ $layoutProfile?->website_url ?? '#' }}" target="_blank" title="Instagram">
                            IG
                        </a>

                        <a class="social" href="mailto:{{ $layoutEmail }}" title="Email">
                            @
                        </a>
                    </div>
                </div>

                <div>
                    <h4>Quick Links</h4>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">Home <span>›</span></a>
                        <a href="{{ route('home') }}#about">About <span>›</span></a>
                        <a href="{{ route('home') }}#skills">Skills <span>›</span></a>
                        <a href="{{ route('projects.index') }}">Projects <span>›</span></a>
                        <a href="{{ route('contact') }}">Contact <span>›</span></a>
                    </div>
                </div>

                <div>
                    <h4>Tech Stack</h4>
                    <p>
                        Laravel, Livewire, Blade, Filament V3, MariaDB, Docker, PHP, Git, UI/UX.
                    </p>

                    <p style="margin-top: 24px;">
                        © {{ date('Y') }} {{ $layoutName }}. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>