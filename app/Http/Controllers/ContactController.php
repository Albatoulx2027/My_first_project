<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'name.required'    => 'يرجى إدخال الاسم.',
            'email.required'   => 'يرجى إدخال البريد الإلكتروني.',
            'email.email'      => 'يرجى إدخال بريد إلكتروني صحيح.',
            'subject.required' => 'يرجى إدخال عنوان الرسالة.',
            'message.required' => 'يرجى كتابة محتوى الرسالة.',
        ]);

        // 2. حفظ الرسالة في قاعدة البيانات
        Message::create($validated);

        // 3. إعادة التوجيه مع رسالة تأكيد
        return redirect()->back()->with('success', 'تم إرسال رسالتكِ بنجاح! سأتواصل معكِ في أقرب وقت.');
    }
}
