<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="الموقع الشخصي - البتول عبدالله المطيري | طالبة علوم الحاسب ومطورة برمجيات.">
    <title>البتول عبدالله المطيري | مطورة برمجيات وعلوم حاسب</title>

    <!--    (IBM Plex Sans Arabic)  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
           
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --primary: #4f46e5;       
            --primary-hover: #4338ca;
            --primary-soft: #eef2ff;
            --accent: #0284c7;         
            --accent-soft: #f0f9ff;
            --text-dark: #0f172a;       
            --text-muted: #475569;     
            --border-color: #e2e8f0;
            --card-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05);
            --radius: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'IBM Plex Sans Arabic', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* القائمة العلوية Header & Navbar */
        header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 75px;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-menu {
            display: flex;
            gap: 24px;
            list-style: none;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .nav-menu a:hover {
            color: var(--primary);
        }

        .btn-admin {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #ffffff !important;
            padding: 8px 18px;
            border-radius: 30px;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: transform 0.2s;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: var(--text-dark);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            padding: 70px 0 60px;
            background: radial-gradient(circle at 50% 0%, rgba(79, 70, 229, 0.07) 0%, transparent 70%);
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        .avatar-wrap {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 30px;
            margin-bottom: 16px;
            border: 1px solid rgba(79, 70, 229, 0.15);
        }

        .hero h1 {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .hero .subtitle {
            font-size: 17px;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 680px;
            margin: 0 auto 28px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* الأزرار العامة */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s;
            border: 1px solid transparent;
        }

        .btn-dark {
            background: var(--text-dark);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.15);
        }

        .btn-dark:hover {
            background: #1e293b;
            transform: translateY(-2px);
        }

        .btn-bordered {
            background: #ffffff;
            border-color: var(--border-color);
            color: var(--text-dark);
        }

        .btn-bordered:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        /* الأقسام العامة */
        section {
            padding: 65px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .section-header {
            margin-bottom: 35px;
            text-align: right;
        }

        .section-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h2::after {
            content: '';
            height: 3px;
            width: 40px;
            background: var(--primary);
            border-radius: 2px;
            display: inline-block;
        }

        .section-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* المهارات Badges */
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .badge-item {
            background: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            transition: all 0.25s;
        }

        .badge-item:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
            color: var(--primary);
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.12);
        }

        /* المشاريع Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .project-item {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }

        .project-item:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 15px 35px -5px rgba(79, 70, 229, 0.12);
        }

        .project-img-holder {
            width: 100%;
            height: 170px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 16px;
            background: #f1f5f9;
        }

        .project-img-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .project-item:hover .project-img-holder img {
            transform: scale(1.05);
        }

        .project-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .project-desc {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            font-weight: 600;
        }

        .project-meta a {
            color: var(--primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* الشهادات Grid */
        .cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .cert-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            overflow: hidden;
            cursor: pointer;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }

        .cert-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 12px 25px rgba(0,0,0,0.08);
        }

        .cert-img-container {
            width: 100%;
            aspect-ratio: 4 / 3;
            background-color: #f1f5f9;
            overflow: hidden;
        }

        .cert-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .cert-card:hover .cert-img-container img {
            transform: scale(1.04);
        }

        .cert-info {
            padding: 14px;
            text-align: center;
        }

        .cert-info h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* Lightbox Modals */
        .lightbox {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(8px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .lightbox-img {
            max-width: 90%;
            max-height: 85vh;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }

        .lightbox-close {
            position: absolute;
            top: 25px;
            right: 35px;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }

        /* نموذج التواصل */
        .form-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 35px;
            max-width: 680px;
            box-shadow: var(--card-shadow);
        }

        .form-row {
            margin-bottom: 20px;
        }

        .form-row label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 14px;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        /* الفوتر وصناديق التواصل */
        footer {
            padding: 40px 0;
            text-align: center;
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .social-links {
            display: flex;
            gap: 16px;
            justify-content: center;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bg-body);
            border: 1px solid var(--border-color);
            color: var(--text-dark);
            font-size: 18px;
            text-decoration: none;
            transition: all 0.25s;
        }

        .social-icon:hover {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(79, 70, 229, 0.25);
        }

        /* قواعد التجاوب الكامل مع الجوال والأجهزة اللوحية */
        @media (max-width: 768px) {
            .container { padding: 0 16px; }
            section { padding: 45px 0; }
            .menu-toggle { display: block; }
            
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 75px; 
                right: 0; 
                width: 100%;
                background: #ffffff;
                border-bottom: 1px solid var(--border-color);
                padding: 24px; 
                gap: 18px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            }
            .nav-menu.active { display: flex; }
            
            .hero { padding: 45px 0 35px; }
            .hero h1 { font-size: 26px; }
            .hero .subtitle { font-size: 16px; }
            .hero p { font-size: 14px; }
            .hero-actions { flex-direction: column; }
            
            .projects-grid, .cert-grid {
                grid-template-columns: 1fr;
            }
            
            .btn { width: 100%; }
            .form-card { padding: 22px 16px; }
        }
    </style>
</head>
<body>

    <!-- القائمة العلوية -->
    <header>
        <div class="container nav-wrap">
            <a href="#" class="brand">
                <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="10" fill="#4F46E5"/>
                    <path d="M12 15L7 20L12 25M28 15L33 20L28 25M22 12L18 28" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span style="font-size: 20px; font-weight: 800; color: #0F172A;">
                    البتول<span style="color: #4F46E5;">.</span>
                </span>
            </a>

            <button class="menu-toggle" onclick="toggleMenu()" aria-label="فتح القائمة">
                <i class="fa-solid fa-bars"></i>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#" onclick="closeMenu()">الرئيسية</a></li>
                <li><a href="#about" onclick="closeMenu()">من أنا</a></li>
                <li><a href="#skills" onclick="closeMenu()">المهارات</a></li>
                <li><a href="#projects" onclick="closeMenu()">مشاريعي</a></li>
                <li><a href="#certificates" onclick="closeMenu()">الشهادات</a></li>
                <li><a href="#contact" onclick="closeMenu()">تواصل معي</a></li>
                <li><a href="/admin" class="btn-admin"><i class="fa-solid fa-gauge"></i> لوحة التحكم</a></li>
            </ul>
        </div>
    </header>

    <!-- قسم التعريف الرئيسي -->
    <div class="hero" id="top">
        <div class="container">
            <div class="avatar-wrap">
                <svg width="130" height="130" viewBox="0 0 130 130" fill="none" xmlns="http://www.w3.org/2000/svg" style="border-radius: 50%; box-shadow: 0 12px 25px rgba(79, 70, 229, 0.22);">
                    <rect width="130" height="130" rx="65" fill="url(#cs_gradient)"/>
                    <circle cx="65" cy="65" r="58" stroke="white" stroke-width="2.5" stroke-opacity="0.3"/>
                    <text x="65" y="78" font-family="'IBM Plex Sans Arabic', sans-serif" font-weight="800" font-size="44" fill="white" text-anchor="middle" letter-spacing="2">CS</text>
                    <defs>
                        <linearGradient id="cs_gradient" x1="0" y1="0" x2="130" y2="130" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#4F46E5"/>
                            <stop offset="1" stop-color="#0EA5E9"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <br>
            <span class="badge-tag"><i class="fa-solid fa-graduation-cap"></i> طالبة علوم حاسب - السنة النهائية</span>
            
            <h1>البتول عبدالله المطيري</h1>
            <div class="subtitle">مطورة برمجيات | علوم حاسب</div>
            
            <p>شغوفة بالتفكير المنطقي، بناء خوارزميات الذكاء الاصطناعي، وتطوير تطبيقات الويب المتكاملة باستخدام Laravel مع التركيز على جودة الكود وبنية البيانات.</p>
            
            <div class="hero-actions">
                <a href="#projects" class="btn btn-dark"><i class="fa-solid fa-laptop-code"></i> معاينة المشاريع</a>
                <a href="#contact" class="btn btn-bordered"><i class="fa-regular fa-paper-plane"></i> تواصل معي</a>
            </div>
        </div>
    </div>

    <!-- قسم من أنا -->
    <section id="about">
        <div class="container">
            <div class="section-header">
                <h2>من أنا</h2>
                <p>موجز عن التوجه الأكاديمي والمهني</p>
            </div>
            <div style="background: #ffffff; border: 1px solid var(--border-color); padding: 28px; border-radius: var(--radius); font-size: 15px; color: var(--text-dark); box-shadow: var(--card-shadow); line-height: 1.8;">
                طالبة في السنة النهائية بتخصص <strong>علوم الحاسب</strong>، أركز على بناء حلول برمجية متكاملة وهياكل ويب متينة باستخدام <strong>Laravel</strong> و <strong>PHP</strong>. تتنوع مشاريعي البرمجية بين تطوير تطبيقات وألعاب بـ <strong>Python</strong> تطبيق الخوارزميات الحسابية وتحليل البيانات..
            </div>
        </div>
    </section>

    <!-- قسم المهارات التقنية -->
    <section id="skills">
        <div class="container">
            <div class="section-header">
                <h2>المهارات التقنية</h2>
                <p>الأدوات والتقنيات المستخدمة في التطوير</p>
            </div>
            <div class="skills-grid">
                <div class="badge-item"><i class="fa-brands fa-laravel" style="color: #ef4444;"></i> Laravel</div>
                <div class="badge-item"><i class="fa-solid fa-database" style="color: #0284c7;"></i> MySQL / SQLite</div>
                <div class="badge-item"><i class="fa-brands fa-html5" style="color: #ea580c;"></i> HTML5 & CSS3</div>
                <div class="badge-item"><i class="fa-brands fa-js" style="color: #eab308;"></i> JavaScript</div>
                <div class="badge-item"><i class="fa-brands fa-php" style="color: #6366f1;"></i> PHP</div>
                <div class="badge-item"><i class="fa-brands fa-github" style="color: #0f172a;"></i> Git & GitHub</div>
                <div class="badge-item"><i class="fa-brands fa-python" style="color: #3b82f6;"></i> Python</div>
            </div>
        </div>
    </section>

    <!-- قسم مشاريعي -->
    <section id="projects">
        <div class="container">
            <div class="section-header">
                <h2>مشاريعي</h2>
                <p>اضغطي على أي مشروع للانتقال المباشر إلى المستودع على GitHub</p>
            </div>
            <div class="projects-grid">
           @php
    $staticProjects = [
        [
            'title' => 'واجهة مصنع الكرتون المضلع',
            'desc' => 'تصميم واجهة مستخدم متجاوبة مع كافة الشاشات لعرض خدمات ومراحل المصنع.',
            'tech' => 'HTML5 / CSS3 / JS',
            'github' => 'https://github.com/Albatoulx2027/Corrugated-Carton-Factory',
            'img' => asset('projects/QPACK.png')
        ],
        [
            'title' => 'واجهة شركة الفهد',
            'desc' => 'تصميم وتطوير واجهة مستخدم متجاوبة لعرض خدمات شركة الفهد والتعريف بها.',
            'tech' => 'HTML5 / CSS3 / JS',
            'github' => 'https://github.com/Albatoulx2027/Alfhad-Company-Frontend',
            'img' => asset('projects/alfahd.png')
        ],
        [
            'title' => 'البورتفوليو الديناميكي',
            'desc' => 'تطبيق ويب متكامل بإطار Laravel لإدارة الرسائل والمشاريع مع لوحة تحكم كاملة.',
            'tech' => 'Laravel / PHP',
            'github' => 'https://github.com/Albatoulx2027/laravel-portfolio',
            'img' => asset('projects/proto.png')
        ],
        [
            'title' => 'لعبة Tic-Tac-Toe',
            'desc' => 'تطبيق سطح مكتب بلغة بايثون وواجهة رسومية تفاعلية باستخدام مكتبة Tkinter.',
            'tech' => 'Python / Tkinter',
            'github' => 'https://github.com/Albatoulx2027/Tic-Tac-Toe-game.git',
            'img' => asset('projects/Tic-Tac-Toe.png')
        ],
        [
            'title' => 'خوارزمية Gradient Descent',
            'desc' => 'تطبيق حاسوبي لحساب وتحديد المواقع الأمثل عبر خوارزميات الانحدار التدريجي والرسم البياني.',
            'tech' => 'Python / Math',
            'github' => 'https://github.com/Albatoulx2027/Gradient-Descent-Store-Position',
            'img' => asset('projects/Gradient Descent.png')
        ]
    ];
@endphp




                @forelse($projects as $project)
                    <div class="project-item">
                        <a href="{{ $project->link ?? 'https://github.com/Albatoulx2027' }}" target="_blank" style="text-decoration: none;">
                            <div class="project-img-holder">
                                <img src="{{ $project->image ? asset('storage/'.$project->image) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600' }}" alt="{{ $project->title }}">
                            </div>
                        </a>
                        <div>
                            <div class="project-title">{{ $project->title }}</div>
                            <div class="project-desc">{{ $project->description }}</div>
                        </div>
                        <div class="project-meta">
                            <span>Laravel / PHP</span>
                            <a href="{{ $project->link ?? 'https://github.com/Albatoulx2027' }}" target="_blank">
                                GitHub <i class="fa-brands fa-github"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    @foreach($staticProjects as $p)
                        <div class="project-item">
                            <a href="{{ $p['github'] }}" target="_blank" style="text-decoration: none;">
                                <div class="project-img-holder">
                                    <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}">
                                </div>
                            </a>
                            <div>
                                <div class="project-title">{{ $p['title'] }}</div>
                                <div class="project-desc">{{ $p['desc'] }}</div>
                            </div>
                            <div class="project-meta">
                                <span>{{ $p['tech'] }}</span>
                                <a href="{{ $p['github'] }}" target="_blank">
                                    GitHub <i class="fa-brands fa-github"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- قسم الشهادات الأكاديمية والمهنية -->
    <section id="certificates">
        <div class="container">
            <div class="section-header">
                <h2>الشهادات الأكاديمية والمهنية</h2>
                <p>اضغطي على أي شهادة للمعاينة المباشرة المكبرة أو فتح ملف الـ PDF</p>
            </div>
            <div class="cert-grid">
               @php
    $certificates = [
        ['title' => 'شهادة حضور Figma', 'file' => 'figma-cert.png'],
        ['title' => 'شهادة Coursera', 'file' => 'Coursera QE0M2LIIMP59.pdf'],
        ['title' => 'شهادة Coursera', 'file' => 'TMEL332BBIB1.jpg'],
        ['title' => 'شهادة دورة أساسيات الشبكات', 'file' => 'networks-cert.pdf'],
        ['title' => 'شهادة مبادئ الذكاء الاصطناعي', 'file' => 'ai-cert.pdf'],
        ['title' => 'شهادة أساسيات الأمن السيبراني', 'file' => 'cybersecurity-cert.jpeg'],
    ];
@endphp


                @foreach($certificates as $cert)
                    @php
                        $extension = pathinfo($cert['file'], PATHINFO_EXTENSION);
                        $isPdf = strtolower($extension) === 'pdf';
                        $filePath = asset('certificates/' . $cert['file']);
                    @endphp

                    @if($isPdf)
                        <a href="{{ $filePath }}" target="_blank" style="text-decoration: none;">
                            <div class="cert-card">
                                <div class="cert-img-container" style="display: flex; align-items: center; justify-content: center; background: #0f172a; color: #ef4444; font-size: 45px;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div class="cert-info">
                                    <h4>{{ $cert['title'] }}</h4>
                                    <span style="font-size: 12px; color: var(--primary); font-weight: bold; margin-top: 4px; display: inline-block;">
                                        فتح ملف PDF <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="cert-card" onclick="openLightbox('{{ $filePath }}', '{{ $cert['title'] }}')" role="button">
                            <div class="cert-img-container">
                                <img src="{{ $filePath }}" alt="{{ $cert['title'] }}" loading="lazy" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x450/4f46e5/ffffff?text={{ urlencode($cert['title']) }}';">
                            </div>
                            <div class="cert-info">
                                <h4>{{ $cert['title'] }}</h4>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Lightbox Modal للشهادات والصور -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()" role="dialog" aria-modal="true">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" class="lightbox-img" src="" alt="معاينة المكبر">
    </div>

    <!-- قسم تواصل معي -->
    <section id="contact">
        <div class="container">
            <div class="section-header">
                <h2>تواصل معي</h2>
                <p>لأي استفسارات أو فرص عمل برمجية</p>
            </div>
            <div class="form-card" style="margin: 0 auto;">
                @if(session('success'))
                    <div class="alert-success">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <label for="name">الاسم الكامل:</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control" placeholder="أدخلي اسمكِ الكريم">
                        @error('name') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <label for="email">البريد الإلكتروني:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="name@example.com">
                        @error('email') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <label for="subject">عنوان الرسالة:</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required class="form-control" placeholder="الموضوع">
                        @error('subject') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <label for="message">نص الرسالة:</label>
                        <textarea id="message" name="message" rows="4" required class="form-control" placeholder="اكتبي نص الرسالة...">{{ old('message') }}</textarea>
                        @error('message') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-dark" style="width: 100%; justify-content: center;">
                        إرسال الرسالة <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

       <!-- الفوتر وشبكات التواصل الاجتماعي -->
    <footer>
        <div class="container footer-content">
            <div class="social-links">
                <!-- البريد الإلكتروني -->
                <a href="mailto:albtool196@gmail.com" class="social-icon" title="البريد الإلكتروني">
                    <i class="fa-solid fa-envelope"></i>
                </a>

                <!-- لينكد إن -->
                <a href="https://www.linkedin.com/in/albatul-abdullah-b28120394" target="_blank" rel="noopener" class="social-icon" title="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>

                <!-- قيت هب -->
                <a href="https://github.com/Albatoul2027" target="_blank" rel="noopener" class="social-icon" title="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>
            </div>
            <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} — البتول عبدالله المطيري</p>
        </div>
    </footer>


    <!-- سكريبت التفاعلات -->
    <script>
        function toggleMenu() {
            document.getElementById('navMenu').classList.toggle('active');
        }
        function closeMenu() {
            document.getElementById('navMenu').classList.remove('active');
        }

        function openLightbox(src, altText) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            lightboxImg.src = src;
            lightboxImg.alt = altText;
            lightbox.style.display = 'flex';
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>