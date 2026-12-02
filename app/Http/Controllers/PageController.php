<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'nullable|email|max:150',
            'phone'   => 'required|string|max:15',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'لطفاً نام خود را وارد کنید.',
            'name.max'         => 'نام نباید بیشتر از ۱۰۰ کاراکتر باشد.',
            'email.email'      => 'آدرس ایمیل معتبر نیست.',
            'email.max'        => 'ایمیل بیش از حد طولانی است.',
            'phone.required'   => 'لطفاً شماره تماس خود را وارد کنید.',
            'phone.max'        => 'شماره تماس نباید بیشتر از ۱۵ کاراکتر باشد.',
            'subject.required' => 'لطفاً موضوع پیام را وارد کنید.',
            'subject.max'      => 'موضوع پیام بیش از حد طولانی است.',
            'message.required' => 'لطفاً متن پیام را وارد کنید.',
            'message.min'      => 'پیام باید حداقل ۱۰ کاراکتر باشد.',
            'message.max'      => 'پیام نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('pages.contact')
            ->with('success', 'پیام شما با موفقیت ارسال شد.');
    }
}
