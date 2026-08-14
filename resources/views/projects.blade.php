<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض مشاريعي | Hawli</title>
    <!-- استيراد خط تجريدي أنيق -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 2.2rem;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .header p {
            color: #64748b;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .card h3 {
            margin-top: 0;
            color: #0f172a;
            font-size: 1.25rem;
        }
        .card p {
            color: #475569;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>معرض المشاريع الشخصية</h1>
            <p>أبرز الأعمال والمشاريع البرمجية التي قمت بتطويرها</p>
        </div>

        <div class="projects-grid">
            @forelse($projects as $project)
                <div class="card">
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                </div>
            @empty
                <div class="empty-state">
                    <p>لا توجد مشاريع مضافة حالياً في قاعدة البيانات.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
