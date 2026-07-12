@php
    try {
        $layoutProfile = \App\Models\Profile::query()->first();
    } catch (\Throwable $e) {
        $layoutProfile = null;
    }

    $layoutName = $layoutProfile?->name ?? 'Adelia Rizky Cantika';
    $layoutEmail = $layoutProfile?->email ?? 'adeliarizkycantikaa@gmail.com';
    $layoutInstagram = $layoutProfile?->website_url ?? '#';
    $layoutGithub = $layoutProfile?->github_url ?? '#';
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
            --primary-dark: #1743b6;
            --primary-soft: #eaf1ff;
            --primary-soft-2: #f5f8ff;
            --surface: #f9f9ff;
            --surface-card: #ffffff;
            --text: #101828;
            --muted: #667085;
            --line: #dce6f5;
            --navy: #061936;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #2563eb;
            --radius-xl: 30px;
            --radius-lg: 24px;
            --radius-md: 16px;
            --shadow-sm: 0 10px 26px rgba(16, 24, 40, .06);
            --shadow-md: 0 18px 42px rgba(16, 24, 40, .09);
            --shadow-lg: 0 28px 70px rgba(16, 24, 40, .14);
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
                radial-gradient(circle at 93% 8%, rgba(36, 87, 214, .14), transparent 24%),
                radial-gradient(circle at 6% 34%, rgba(52, 152, 255, .08), transparent 22%),
                linear-gradient(180deg, #ffffff 0%, #f7faff 42%, #ffffff 100%);
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea {
            font: inherit;
        }

        img {
            max-width: 100%;
        }

        .container {
            width: min(1220px, calc(100% - 36px));
            margin: 0 auto;
        }

        .navbar-shell {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 14px 0;
            background: rgba(249, 249, 255, .76);
            border-bottom: 1px solid rgba(220, 230, 245, .65);
            backdrop-filter: blur(18px);
        }

        .navbar {
            min-height: 78px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(220, 230, 245, .96);
            border-radius: 18px;
            box-shadow: var(--shadow-sm);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 285px;
        }

        .brand-mark {
            width: 64px;
            height: 52px;
            display: grid;
            place-items: center;
            position: relative;
            color: var(--primary);
            font-family: Georgia, serif;
            font-size: 38px;
            font-weight: 900;
            letter-spacing: -8px;
            line-height: 1;
        }

        .brand-mark::before {
            content: "";
            position: absolute;
            inset: 6px 4px 7px 8px;
            z-index: -1;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(36, 87, 214, .10), rgba(255, 255, 255, .8));
        }

        .brand-mark::after {
            content: "";
            position: absolute;
            left: 11px;
            right: 8px;
            bottom: 6px;
            height: 3px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }

        .brand strong {
            display: block;
            font-size: 14px;
            line-height: 1.12;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .brand span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .nav-links {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .nav-link {
            position: relative;
            padding: 10px 15px;
            border-radius: 999px;
            color: #344054;
            font-size: 14px;
            font-weight: 850;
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
            left: 50%;
            bottom: 4px;
            width: 5px;
            height: 5px;
            transform: translateX(-50%);
            border-radius: 50%;
            background: var(--primary);
        }

        .nav-action {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            border-radius: 14px;
            box-shadow: 0 16px 30px rgba(36, 87, 214, .25);
            font-size: 14px;
            font-weight: 950;
            white-space: nowrap;
        }

        .mobile-menu {
            display: none;
        }

        .section {
            padding: 78px 0;
        }

        .section-tight {
            padding: 56px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            color: var(--primary);
            background: var(--primary-soft);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 950;
            letter-spacing: .48px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 0 0 5px rgba(36, 87, 214, .10);
        }

        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 26px;
            margin-bottom: 28px;
        }

        .section-title {
            margin: 12px 0 0;
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.08;
            letter-spacing: -1.4px;
        }

        .section-description {
            max-width: 710px;
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 16px;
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
            background: rgba(255, 255, 255, .96);
            border: 1px solid rgba(220, 230, 245, .96);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .btn {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 14px;
            border: 1px solid transparent;
            font-weight: 950;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            box-shadow: 0 15px 30px rgba(36, 87, 214, .25);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(36, 87, 214, .30);
        }

        .btn-outline {
            color: var(--primary);
            background: #fff;
            border-color: rgba(36, 87, 214, .24);
        }

        .btn-outline:hover {
            background: var(--primary-soft);
        }

        .hero {
            position: relative;
            padding: 44px 0 34px;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -160px;
            top: 20px;
            width: 470px;
            height: 560px;
            z-index: -1;
            border-radius: 55% 45% 43% 57%;
            background: linear-gradient(180deg, rgba(36, 87, 214, .12), rgba(36, 87, 214, .02));
        }

        .hero-grid {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            align-items: center;
            gap: 72px;
        }

        .portrait-card {
            position: relative;
            width: min(100%, 455px);
            margin: 0 auto;
        }

        .portrait-frame {
            height: 430px;
            overflow: hidden;
            position: relative;
            border-radius: 24px;
            background:
                radial-gradient(circle at 75% 22%, rgba(255, 232, 184, .92), transparent 23%),
                linear-gradient(135deg, #dce8ff 0%, #ffffff 48%, #eef5ff 100%);
            border: 1px solid rgba(203, 213, 225, .9);
            box-shadow: var(--shadow-md);
        }

        .portrait-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .portrait-fallback {
            height: 100%;
            display: grid;
            place-items: center;
            color: var(--primary);
            font-size: 70px;
            font-weight: 950;
            background: linear-gradient(135deg, #eef5ff, #ffffff);
        }

        .floating-note {
            position: absolute;
            left: -28px;
            bottom: 24px;
            width: 270px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 13px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(14px);
        }

        .note-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            color: var(--primary);
            background: var(--primary-soft);
            border-radius: 16px;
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
            font-size: clamp(46px, 7vw, 78px);
            line-height: 1;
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
            line-height: 1.5;
        }

        .hero-lead strong {
            color: var(--primary);
            font-weight: 950;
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
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: var(--primary);
            background: #fff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: 0 8px 18px rgba(16, 24, 40, .06);
            font-size: 13px;
            font-weight: 950;
            transition: .2s ease;
        }

        .social:hover {
            transform: translateY(-2px);
            background: var(--primary-soft);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .skills-band {
            margin-top: 38px;
            padding: 32px;
            border-radius: 32px;
            background: rgba(247, 250, 255, .88);
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: 0 22px 55px rgba(16, 24, 40, .07);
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
            letter-spacing: .48px;
            text-transform: uppercase;
        }

        .skills-head h2 {
            margin: 6px 0 0;
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.15;
            letter-spacing: -.8px;
        }

        .skills-list {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 18px;
        }

        .skill-card {
            min-height: 182px;
            padding: 24px 14px;
            text-align: center;
            border-radius: 22px;
            background: #fff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: 0 12px 24px rgba(16, 24, 40, .06);
            transition: .2s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .skill-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .skill-mark {
            width: 82px;
            height: 82px;
            margin: 0 auto 17px;
            display: grid;
            place-items: center;
            border-radius: 24px;
            background: linear-gradient(145deg, #f7faff, #ffffff);
            border: 1px solid #d9e4f4;
        }

        .skill-mark svg {
            width: 44px;
            height: 44px;
            display: block;
        }

        .skill-card strong {
            display: block;
            font-size: 15px;
            line-height: 1.35;
            margin-bottom: 4px;
        }

        .skill-card small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .project-card {
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-radius: 22px;
            background: #fff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-sm);
            transition: .2s ease;
        }

        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .project-thumb {
            height: 178px;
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
            min-height: 98px;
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
            border-radius: 999px;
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
            border-radius: 999px;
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
            font-size: 19px;
            line-height: 1.25;
        }

        .project-body p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.58;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 16px;
        }

        .tag {
            padding: 6px 9px;
            border-radius: 999px;
            color: #344054;
            background: #eef2f7;
            font-size: 12px;
            font-weight: 850;
        }

        .project-footer {
            margin-top: auto;
            padding-top: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .progress-mini {
            height: 8px;
            flex: 1;
            overflow: hidden;
            border-radius: 999px;
            background: #e2e8f0;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--primary), #38bdf8);
        }

        .planning-section {
            margin-top: 58px;
        }

        .planning-card {
            padding: 26px;
            border-radius: 32px;
            background:
                radial-gradient(circle at 90% 10%, rgba(36, 87, 214, .10), transparent 24%),
                linear-gradient(135deg, #f8fbff, #ffffff);
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-md);
        }

        .planning-grid {
            display: grid;
            grid-template-columns: .76fr 1.24fr;
            gap: 24px;
            align-items: start;
        }

        .planning-info {
            padding: 24px;
            border-radius: 24px;
            background: #ffffff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-sm);
        }

        .planning-info h3 {
            margin: 12px 0 10px;
            font-size: 32px;
            line-height: 1.08;
            letter-spacing: -1px;
        }

        .planning-info p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .planning-points {
            display: grid;
            gap: 10px;
            margin-top: 22px;
        }

        .planning-point {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 14px;
            font-weight: 850;
        }

        .planning-point span {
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
            gap: 18px;
        }

        .diagram-box {
            padding: 16px;
            border-radius: 24px;
            background: #ffffff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .diagram-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }

        .diagram-title h4 {
            margin: 0;
            font-size: 18px;
            line-height: 1.25;
        }

        .diagram-badge {
            padding: 7px 10px;
            border-radius: 999px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 11px;
            font-weight: 950;
            white-space: nowrap;
        }

        .diagram-frame {
            width: 100%;
            padding: 14px;
            border-radius: 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .diagram-frame img {
            width: 100%;
            height: auto;
            max-height: 660px;
            object-fit: contain;
            display: block;
            border-radius: 14px;
            background: #ffffff;
        }

        .diagram-frame-flowchart img {
            min-width: 760px;
            max-height: 230px;
        }

        .diagram-empty {
            min-height: 260px;
            padding: 28px;
            display: grid;
            place-items: center;
            text-align: center;
            border-radius: 18px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            color: #64748b;
            font-weight: 850;
        }

        .diagram-empty code {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 9px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
        }

        .contact-panel {
            padding: 28px;
            border-radius: 32px;
            background:
                radial-gradient(circle at 3% 93%, rgba(36, 87, 214, .09), transparent 24%),
                linear-gradient(135deg, #eef5ff, #ffffff);
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        .contact-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 24px;
        }

        .contact-mini {
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 17px;
            background: #fff;
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: 0 10px 22px rgba(16, 24, 40, .05);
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
            font-size: 12px;
            line-height: 1.35;
            word-break: break-word;
        }

        .form-card {
            padding: 24px;
            border-radius: 24px;
            background: rgba(255, 255, 255, .97);
            border: 1px solid rgba(220, 230, 245, .96);
            box-shadow: var(--shadow-sm);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 850;
            color: #344054;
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
            min-height: 140px;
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

        .detail-shell {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 24px;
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
            border: 1px solid rgba(220, 230, 245, .96);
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
            margin-top: 46px;
            padding: 42px 0 46px;
        }

        .footer-inner {
            padding: 36px;
            display: grid;
            grid-template-columns: 1.1fr .72fr 1fr;
            gap: 34px;
            border-radius: 24px;
            color: #dbeafe;
            background:
                radial-gradient(circle at 92% 0%, rgba(59, 130, 246, .25), transparent 29%),
                linear-gradient(135deg, #061936, #0b2a58);
            box-shadow: 0 28px 65px rgba(7, 27, 58, .22);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 14px;
        }

        .footer-logo .brand-mark {
            width: 52px;
            height: 44px;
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
            max-width: 200px;
            display: flex;
            justify-content: space-between;
            color: #dbeafe;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #fff;
        }

        @media (max-width: 1080px) {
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
            .detail-shell,
            .planning-grid {
                grid-template-columns: 1fr;
            }

            .grid-3,
            .grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .skills-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .footer-inner {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .container {
                width: min(100% - 26px, 1220px);
            }

            .section {
                padding: 54px 0;
            }

            .section-tight {
                padding: 44px 0;
            }

            .navbar {
                min-height: auto;
            }

            .nav-links,
            .nav-action {
                display: none;
            }

            .mobile-menu {
                display: block;
                position: relative;
            }

            .mobile-menu summary {
                width: 44px;
                height: 44px;
                display: grid;
                place-items: center;
                list-style: none;
                border-radius: 14px;
                background: var(--primary-soft);
                color: var(--primary);
                font-weight: 950;
                cursor: pointer;
            }

            .mobile-menu summary::-webkit-details-marker {
                display: none;
            }

            .mobile-menu-panel {
                position: absolute;
                right: 0;
                top: 54px;
                width: 230px;
                padding: 12px;
                display: grid;
                gap: 7px;
                border-radius: 18px;
                background: #fff;
                border: 1px solid rgba(220, 230, 245, .96);
                box-shadow: var(--shadow-md);
            }

            .mobile-menu-panel a {
                padding: 10px 12px;
                border-radius: 12px;
                color: #344054;
                font-weight: 850;
            }

            .mobile-menu-panel a:hover {
                color: var(--primary);
                background: var(--primary-soft);
            }

            .hero-copy h1 {
                letter-spacing: -2px;
            }

            .portrait-frame {
                height: 370px;
            }

            .floating-note {
                position: static;
                width: calc(100% - 28px);
                margin: -36px auto 0;
            }

            .section-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .grid-3,
            .grid-4,
            .skills-list,
            .contact-info-grid,
            .form-row {
                grid-template-columns: 1fr;
            }

            .skills-band,
            .planning-card,
            .contact-panel,
            .footer-inner {
                padding: 22px;
            }

            .diagram-frame img {
                min-width: 760px;
            }

            .footer {
                padding-bottom: 28px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar-shell">
        <div class="container">
            <nav class="navbar">
                <a href="{{ route('home') }}" class="brand">
                    <div class="brand-mark">AR</div>

                    <div>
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

                    <a href="{{ route('home') }}#contact" class="nav-link">
                        Contact
                    </a>
                </div>

                <a href="{{ route('home') }}#contact" class="nav-action">
                    ☺ Let’s Talk
                </a>

                <details class="mobile-menu">
                    <summary>☰</summary>

                    <div class="mobile-menu-panel">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('home') }}#about">About</a>
                        <a href="{{ route('home') }}#skills">Skills</a>
                        <a href="{{ route('projects.index') }}">Projects</a>
                        <a href="{{ route('home') }}#contact">Contact</a>
                    </div>
                </details>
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
                        <a class="social" href="{{ $layoutGithub }}" target="_blank" title="GitHub">GH</a>
                        <a class="social" href="{{ $layoutInstagram }}" target="_blank" title="Instagram">IG</a>
                        <a class="social" href="mailto:{{ $layoutEmail }}" title="Email">@</a>
                    </div>
                </div>

                <div>
                    <h4>Quick Links</h4>

                    <div class="footer-links">
                        <a href="{{ route('home') }}">Home <span>›</span></a>
                        <a href="{{ route('home') }}#about">About <span>›</span></a>
                        <a href="{{ route('home') }}#skills">Skills <span>›</span></a>
                        <a href="{{ route('projects.index') }}">Projects <span>›</span></a>
                        <a href="{{ route('home') }}#contact">Contact <span>›</span></a>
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