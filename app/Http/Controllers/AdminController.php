<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. عرض كافة الرسائل
    public function index()
    {
        $messages = Message::latest()->get();
        return view('admin', compact('messages'));
    }

    // 2. إضافة رسالة جديدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create($validated);
        return back()->with('success', 'تمت إضافة الرسالة بنجاح.');
    }

    // 3. تعديل بيانات الرسالة
    public function update(Request $request, $id)
    {
        $message = Message::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $message->update($validated);
        return back()->with('success', 'تم تعديل الرسالة بنجاح.');
    }

    // 4. تحديد كـ مقروء / غير مقروء
    public function toggleRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => !$message->is_read]);

        return back()->with('success', 'تم تحديث حالة الرسالة.');
    }

    // 5. حذف الرسالة
    public function destroy($id)
    {
        Message::findOrFail($id)->delete();
        return back()->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
