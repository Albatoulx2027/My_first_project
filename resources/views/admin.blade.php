<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - الرسائل الواردة</title>
    
    <!-- الخطوط والأيقونات -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Tajawal', sans-serif; background-color: #f4f5f7; padding: 40px 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .top-bar-right { display: flex; align-items: center; gap: 15px; }
        .title { font-size: 22px; font-weight: 800; color: #0f172a; margin: 0; }
        .card { background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card.read { opacity: 0.75; background-color: #fafafa; }
        .header-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .sender-name { font-weight: bold; font-size: 17px; color: #1e293b; }
        .sender-email { color: #6b7280; font-size: 14px; }
        .subject { font-weight: 700; color: #374151; margin-bottom: 8px; }
        .body-text { color: #4b5563; margin-bottom: 20px; line-height: 1.6; }
        .actions { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
        
        /* تنسيقات الأزرار العامة */
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-family: inherit; transition: all 0.2s; }
        .btn-create { background-color: #4f46e5; color: white; }
        .btn-create:hover { background-color: #4338ca; }
        .btn-home { background-color: #e2e8f0; color: #0f172a; }
        .btn-home:hover { background-color: #cbd5e1; }
        .btn-logout { background-color: #fee2e2; color: #991b1b; }
        .btn-logout:hover { background-color: #fca5a5; }
        .btn-toggle { background-color: #dbeafe; color: #1e40af; }
        .btn-edit { background-color: #fef3c7; color: #92400e; }
        .btn-delete { background-color: #fee2e2; color: #991b1b; }
        .btn-save { background-color: #10b981; color: white; }
        .btn-cancel { background-color: #e5e7eb; color: #374151; }

        /* تنسيقات النوافذ المنبثقة (Modals) */
        .modal-overlay {
            position: fixed; top: 0; right: 0; bottom: 0; left: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none; justify-content: center; align-items: center;
            z-index: 1000;
        }
        .modal-box {
            background: #fff; padding: 25px; border-radius: 12px;
            width: 90%; max-width: 500px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .close-btn { font-size: 24px; cursor: pointer; color: #6b7280; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; color: #374151; }
        .form-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- 1. الشريط العلوي: العنوان وأزرار التنقل والعمليات -->
        <div class="top-bar">
            <div class="top-bar-right">
                <h1 class="title"><i class="fa-solid fa-gauge"></i> لوحة التحكم ({{ $messages->count() }})</h1>
                <!-- زر المعاينة والعودة للصفحة الرئيسية -->
                <a href="{{ route('home') }}" target="_blank" class="btn btn-home">
                    <i class="fa-solid fa-house"></i> المعاينة الرئيسية
                </a>
            </div>

            <div style="display: flex; gap: 10px;">
                <!-- زر فتح نافذة إضافة رسالة جديدة -->
                <button type="button" class="btn btn-create" onclick="openCreateModal()">
                    <i class="fa-solid fa-plus"></i> إضافة رسالة
                </button>

                <!-- زر تسجيل الخروج -->
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> خروج
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. التنبيه عند نجاح الإرسال أو التعديل أو الحذف -->
        @if(session('success'))
            <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <!-- 3. عرض قائمة الرسائل الواردة من قاعدة البيانات -->
        @foreach($messages as $msg)
            <div class="card {{ $msg->is_read ? 'read' : '' }}">
                <div class="header-info">
                    <span class="sender-name">{{ $msg->name }} <span class="sender-email">({{ $msg->email }})</span></span>
                </div>
                <div class="subject">الموضوع: {{ $msg->subject }}</div>
                <div class="body-text">{{ $msg->message }}</div>

                <div class="actions">
                    <!-- زر التعديل: يمرر بيانات الرسالة الحالية للنافذة المنبثقة -->
                    <button type="button" class="btn btn-edit" 
                        onclick="openEditModal('{{ $msg->id }}', '{{ e($msg->name) }}', '{{ e($msg->email) }}', '{{ e($msg->subject) }}', '{{ e($msg->message) }}')">
                        <i class="fa-solid fa-pen"></i> تعديل
                    </button>

                    <!-- زر تغيير حالة القراءة (مقروء / غير مقروء) -->
                    <form action="{{ route('admin.messages.toggle', $msg->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-toggle">
                            <i class="fa-solid fa-envelope-open"></i> {{ $msg->is_read ? 'تحديد كـ غير مقروء' : 'تحديد كـ مقروء' }}
                        </button>
                    </form>

                    <!-- زر الحذف النهائي -->
                    <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنتِ متأكدة من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">
                            <i class="fa-solid fa-trash"></i> حذف
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 4. نافذة إضافة رسالة جديدة (Create Modal) -->
    <div id="createModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 style="margin: 0;">إضافة رسالة جديدة</h3>
                <span class="close-btn" onclick="closeCreateModal()">&times;</span>
            </div>
            <form action="{{ route('admin.messages.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>اسم المرسل:</label>
                    <input type="text" name="name" required class="form-input" placeholder="أدخلي اسم المرسل">
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني:</label>
                    <input type="email" name="email" required class="form-input" placeholder="example@domain.com">
                </div>

                <div class="form-group">
                    <label>عنوان الرسالة:</label>
                    <input type="text" name="subject" required class="form-input" placeholder="موضوع الرسالة">
                </div>

                <div class="form-group">
                    <label>محتوى الرسالة:</label>
                    <textarea name="message" rows="4" required class="form-input" placeholder="اكتبي محتوى الرسالة..."></textarea>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-save">إضافة الرسالة</button>
                    <button type="button" class="btn btn-cancel" onclick="closeCreateModal()">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 5. نافذة تعديل بيانات الرسالة (Edit Modal) -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 style="margin: 0;">تعديل بيانات الرسالة</h3>
                <span class="close-btn" onclick="closeEditModal()">&times;</span>
            </div>
            <!-- يتم تحديث رابط الإرسال (action) تلقائياً برقم ID الرسالة عن طريق السكريبت -->
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>اسم المرسل:</label>
                    <input type="text" id="edit_name" name="name" required class="form-input">
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني:</label>
                    <input type="email" id="edit_email" name="email" required class="form-input">
                </div>

                <div class="form-group">
                    <label>عنوان الرسالة:</label>
                    <input type="text" id="edit_subject" name="subject" required class="form-input">
                </div>

                <div class="form-group">
                    <label>محتوى الرسالة:</label>
                    <textarea id="edit_message" name="message" rows="4" required class="form-input"></textarea>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-save">حفظ التغييرات</button>
                    <button type="button" class="btn btn-cancel" onclick="closeEditModal()">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 6. سكريبتات الجافاسكريبت للتحكم بالنوافذ المنبثقة -->
    <script>
        // فتح وإغلاق نافذة إضافة رسالة
        function openCreateModal() {
            document.getElementById('createModal').style.display = 'flex';
        }
        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }

        // فتح نافذة التعديل وتمرير بيانات الرسالة ورقم ID بالـ Route
        function openEditModal(id, name, email, subject, message) {
            document.getElementById('editForm').action = '/admin/messages/' + id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_subject').value = subject;
            document.getElementById('edit_message').value = message;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // إغلاق النوافذ عند الضغط في المساحة الخارجية الرمادية
        window.onclick = function(event) {
            let createModal = document.getElementById('createModal');
            let editModal = document.getElementById('editModal');
            if (event.target == createModal) closeCreateModal();
            if (event.target == editModal) closeEditModal();
        }
    </script>
</body>
</html>