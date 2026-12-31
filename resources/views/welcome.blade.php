<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'الاستاد') }} | نظام إدارة الأعمال</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/alostad-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0b1120;
            --bg-slate: #0f172a;
            --surface: rgba(30, 41, 59, 0.58);
            --surface-solid: #111827;
            --border: rgba(148, 163, 184, 0.16);
            --text: #f8fafc;
            --muted: #94a3b8;
            --amber-1: #fbbf24;
            --amber-2: #f59e0b;
            --amber-3: #ea580c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(245, 158, 11, 0.22), transparent 60%),
                radial-gradient(700px 420px at 10% 10%, rgba(234, 88, 12, 0.12), transparent 60%),
                linear-gradient(180deg, #0b1120 0%, #0f172a 55%, #090d16 100%);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.65;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Navbar */
        .nav {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            background: rgba(11, 17, 32, 0.72);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            height: 76px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.12rem;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-text {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1;
            padding-top: 0.08rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }

        .nav-links a.link {
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.15s ease;
        }

        .nav-links a.link:hover {
            color: #ffffff;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.72rem 1.45rem;
            border-radius: 0.85rem;
            font-weight: 700;
            font-size: 0.96rem;
            text-decoration: none;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease, border-color 0.16s ease;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--amber-1) 0%, var(--amber-2) 55%, var(--amber-3) 100%);
            color: #0f172a;
            box-shadow: 0 10px 28px rgba(245, 158, 11, 0.28);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(245, 158, 11, 0.38);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.04);
            color: #f8fafc;
            border-color: rgba(148, 163, 184, 0.28);
        }

        .btn-ghost:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.09);
            border-color: rgba(251, 191, 36, 0.55);
        }

        .btn-lg {
            padding: 0.9rem 1.85rem;
            font-size: 1.04rem;
            border-radius: 0.95rem;
        }

        /* Hero */
        .hero {
            padding: 4.5rem 0 4rem;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 3rem;
            align-items: center;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.95rem;
            border-radius: 9999px;
            background: rgba(245, 158, 11, 0.14);
            border: 1px solid rgba(251, 191, 36, 0.32);
            color: #fde68a;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: var(--amber-1);
            box-shadow: 0 0 12px var(--amber-1);
        }

        .hero h1 {
            font-size: clamp(2rem, 4vw, 3.1rem);
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.01em;
            margin-bottom: 1.15rem;
        }

        .hero h1 .accent {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 55%, #f97316 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p.lead {
            font-size: 1.08rem;
            color: var(--muted);
            max-width: 560px;
            margin-bottom: 2rem;
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.9rem;
            align-items: center;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            color: #cbd5e1;
            font-size: 0.88rem;
        }

        .hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        /* Dashboard preview card */
        .preview-card {
            position: relative;
            border-radius: 1.4rem;
            padding: 1.5rem;
            background: linear-gradient(180deg, rgba(30, 41, 59, 0.72), rgba(15, 23, 42, 0.92));
            border: 1px solid rgba(251, 191, 36, 0.22);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.5);
        }

        .preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        .preview-dots {
            display: flex;
            gap: 0.4rem;
        }

        .preview-dots span {
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: rgba(148, 163, 184, 0.35);
        }

        .preview-dots span:first-child { background: #ef4444; }
        .preview-dots span:nth-child(2) { background: #f59e0b; }
        .preview-dots span:nth-child(3) { background: #10b981; }

        .preview-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
            margin-bottom: 1rem;
        }

        .stat-box {
            padding: 1rem;
            border-radius: 0.95rem;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border);
        }

        .stat-label {
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 0.25rem;
        }

        .stat-val {
            font-size: 1.15rem;
            font-weight: 800;
            color: #f8fafc;
        }

        .stat-val.amber { color: #fbbf24; }
        .stat-val.green { color: #34d399; }

        .preview-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .preview-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.7rem 0.95rem;
            border-radius: 0.8rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(148, 163, 184, 0.12);
            font-size: 0.85rem;
        }

        .mini-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.15rem 0.55rem;
            border-radius: 9999px;
        }

        .mini-amber { background: rgba(245, 158, 11, 0.18); color: #fcd34d; }
        .mini-green { background: rgba(16, 185, 129, 0.18); color: #6ee7b7; }
        .mini-blue { background: rgba(59, 130, 246, 0.18); color: #93c5fd; }

        /* Features */
        .section {
            padding: 3.5rem 0;
        }

        .section-head {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 2.5rem;
        }

        .section-head h2 {
            font-size: clamp(1.5rem, 2.8vw, 2.15rem);
            font-weight: 800;
            margin-bottom: 0.6rem;
        }

        .section-head p {
            color: var(--muted);
            font-size: 0.98rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .feature-card {
            padding: 1.6rem;
            border-radius: 1.15rem;
            background: var(--surface);
            border: 1px solid var(--border);
            transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(245, 158, 11, 0.45);
            background: rgba(30, 41, 59, 0.8);
        }

        .feature-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.22);
        }

        .feature-card h3 {
            font-size: 1.08rem;
            font-weight: 700;
            margin-bottom: 0.45rem;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.65;
        }

        /* CTA Banner */
        .cta-banner {
            margin: 1.5rem 0 3.5rem;
            padding: 2.75rem 2rem;
            border-radius: 1.4rem;
            text-align: center;
            background:
                radial-gradient(600px 260px at 50% 0%, rgba(245, 158, 11, 0.22), transparent 70%),
                rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(251, 191, 36, 0.26);
        }

        .cta-banner h2 {
            font-size: clamp(1.4rem, 2.6vw, 1.95rem);
            font-weight: 800;
            margin-bottom: 0.65rem;
        }

        .cta-banner p {
            color: var(--muted);
            margin-bottom: 1.6rem;
        }

        /* Footer */
        .footer {
            border-top: 1px solid var(--border);
            padding: 1.75rem 0;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        @media (max-width: 920px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 2.25rem;
            }
            .hero {
                padding: 3rem 0 2.5rem;
            }
            .nav-links a.link {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $isLoggedIn = auth()->check();
        $loginUrl = url('/admin/login');
        $panelUrl = url('/admin');
    @endphp

    {{-- الشريط العلوي --}}
    <header class="nav">
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand" dir="ltr" aria-label="Ostad">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" aria-hidden="true" style="width: 2.15rem; height: 2.15rem; flex-shrink: 0;">
                    <defs>
                        <linearGradient id="navOstadO" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#fde047" />
                            <stop offset="50%" stop-color="#f59e0b" />
                            <stop offset="100%" stop-color="#ea580c" />
                        </linearGradient>
                    </defs>
                    <circle cx="20" cy="21" r="12.5" fill="none" stroke="url(#navOstadO)" stroke-width="6.5" />
                    <circle cx="29.4" cy="11.6" r="2.8" fill="#f97316" />
                </svg>
                <span class="brand-text">stad</span>
            </a>

            <nav class="nav-links">
                <a href="#features" class="link">الأقسام والمزايا</a>
                <a href="#security" class="link">الأمان والصلاحيات</a>
                @if($isLoggedIn)
                    <a href="{{ $panelUrl }}" class="btn btn-primary">
                        <span>الدخول للوحة التحكم</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width: 1.05rem; height: 1.05rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </a>
                @else
                    <a href="{{ $loginUrl }}" class="btn btn-primary">
                        <span>تسجيل الدخول</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width: 1.05rem; height: 1.05rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                    </a>
                @endif
            </nav>
        </div>
    </header>

    {{-- القسم الرئيسي --}}
    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="pill">
                        <span class="pill-dot"></span>
                        <span>منصة {{ config('app.name', 'الاستاد') }} لإدارة الأعمال</span>
                    </div>

                    <h1>
                        أدِر <span class="accent">مؤسساتك وفروعك</span> وفريق عملك من مكان واحد
                    </h1>

                    <p class="lead">
                        نظام متكامل ومنظّم لإدارة الشركات، الفروع، المستودعات، العاملين، المستندات الرسمية، التقارير اليومية، والطلبات الداخلية بصلاحيات دقيقة وتنبيهات ذكية.
                    </p>

                    <div class="cta-row">
                        @if($isLoggedIn)
                            <a href="{{ $panelUrl }}" class="btn btn-primary btn-lg">
                                <span>الانتقال إلى لوحة التحكم</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width: 1.15rem; height: 1.15rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ $loginUrl }}" class="btn btn-primary btn-lg">
                                <span>تسجيل الدخول إلى النظام</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width: 1.15rem; height: 1.15rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                </svg>
                            </a>
                            <a href="#features" class="btn btn-ghost btn-lg">استكشف أقسام النظام</a>
                        @endif
                    </div>

                    <div class="hero-meta">
                        <span>✓ واجهة عربية كاملة</span>
                        <span>✓ عزل بيانات كل مؤسسة</span>
                        <span>✓ تنبيهات انتهاء الهويات</span>
                    </div>
                </div>

                {{-- معاينة بصرية أنيقة للوحة --}}
                <div class="preview-card" aria-hidden="true">
                    <div class="preview-head">
                        <div class="preview-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <span style="font-size: 0.82rem; font-weight: 700; color: #cbd5e1;">لوحة تحكم Ostad</span>
                    </div>

                    <div class="preview-stats">
                        <div class="stat-box">
                            <div class="stat-label">المؤسسات والفروع</div>
                            <div class="stat-val amber">إدارة مركزية</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">الطلبات الداخلية</div>
                            <div class="stat-val green">ردود ومرفقات</div>
                        </div>
                    </div>

                    <div class="preview-list">
                        <div class="preview-item">
                            <span>📄 مستندات المؤسسة وتواريخ الانتهاء</span>
                            <span class="mini-badge mini-amber">PDF / صور</span>
                        </div>
                        <div class="preview-item">
                            <span>📊 التقارير اليومية للمتابعة</span>
                            <span class="mini-badge mini-blue">يومي</span>
                        </div>
                        <div class="preview-item">
                            <span>🔔 تنبيهات قرب انتهاء الهويات</span>
                            <span class="mini-badge mini-green">تلقائي</span>
                        </div>
                        <div class="preview-item">
                            <span>🔐 صلاحيات دقيقة لكل مستخدم</span>
                            <span class="mini-badge mini-amber">محمي</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- أقسام النظام --}}
        <section id="features" class="section">
            <div class="container">
                <div class="section-head">
                    <h2>كل ما تحتاجه لإدارة منشأتك باحترافية</h2>
                    <p>صُمم نظام {{ config('app.name', 'الاستاد') }} ليكون سريعاً وواضحاً ومرناً في المتابعة اليومية لجميع إدارات المؤسسة.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                        </div>
                        <h3>المؤسسات والشركات</h3>
                        <p>صفحة متكاملة لكل مؤسسة تجمع بياناتها الأساسية، الشعار، السجل التجاري، الرقم الضريبي، والفروع كأيقونات قابلة للدخول.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <h3>مستندات المؤسسة</h3>
                        <p>حفظ السجل التجاري والرخص والعقود مع الوصف وتاريخ الانتهاء ورفع النسخ الورقية (صور أو PDF).</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </div>
                        <h3>التقارير اليومية</h3>
                        <p>توثيق التقارير اليومية لكل مؤسسة مع العنوان والوصف والتاريخ وسهولة الفلترة والمتابعة.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                            </svg>
                        </div>
                        <h3>الطلبات والردود</h3>
                        <p>توجيه الطلبات لمستخدمين محددين مع حالات مفتوح ومغلق، وسلسلة ردود ومرفقات متعددة لكل طلب.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </div>
                        <h3>العاملون والتنبيهات</h3>
                        <p>ملفات الموظفين والمسميات الوظيفية مع تتبع تواريخ انتهاء الهويات وإشعارات تلقائية في جرس التنبيهات.</p>
                    </div>

                    <div class="feature-card" id="security">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.5rem; height: 1.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </div>
                        <h3>الأدوار والصلاحيات</h3>
                        <p>نظام صلاحيات متقدم وعزل تام لبيانات كل مؤسسة لضمان وصول كل مستخدم لما يخصه فقط.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- دعوة الدخول --}}
        <section class="container">
            <div class="cta-banner">
                <h2>جاهز للبدء مع {{ config('app.name', 'الاستاد') }}؟</h2>
                <p>سجّل دخولك الآن للوصول إلى لوحة التحكم وإدارة مؤسستك بكل سهولة.</p>
                <a href="{{ $isLoggedIn ? $panelUrl : $loginUrl }}" class="btn btn-primary btn-lg">
                    <span>{{ $isLoggedIn ? 'الانتقال إلى لوحة التحكم' : 'تسجيل الدخول الآن' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width: 1.1rem; height: 1.1rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
            </div>
        </section>
    </main>

    {{-- التذييل --}}
    <footer class="footer">
        <div class="container footer-inner">
            <div style="display: inline-flex; align-items: center; gap: 0.65rem;">
                <img src="{{ asset('images/alostad-icon.svg') }}" alt="Ostad" style="width: 1.65rem; height: 1.65rem; border-radius: 0.45rem;" />
                <span>© {{ date('Y') }} {{ config('app.name', 'الاستاد') }} (Ostad) — جميع الحقوق محفوظة.</span>
            </div>
            <a href="{{ $isLoggedIn ? $panelUrl : $loginUrl }}" style="color: #fbbf24; text-decoration: none; font-weight: 700;">
                {{ $isLoggedIn ? 'لوحة التحكم' : 'تسجيل الدخول' }}
            </a>
        </div>
    </footer>
</body>
</html>
