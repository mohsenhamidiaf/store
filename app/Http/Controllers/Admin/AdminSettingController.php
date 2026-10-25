<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\setting;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index(){
        return view('admin.settings.index');
    }

    public function update(Request $request) {
        $validated = $request->validate([
            'site_name'         => 'required|string|max:100',
            'site_phone'        => 'required|string|max:20',
            'site_email'        => 'nullable|email|max:100',
            'site_address'      => 'required|string|max:255',
            'whatsapp_number'   => 'nullable|string|max:255',
            'instagram_url'     => 'nullable|url|max:255',
            'telegram_url'      => 'nullable|url|max:255',
            'facebool_url'      => 'nullable|url|max:255',
        ]);

        foreach($validated as $key => $value){
            Setting::set($key, $value);
        }
        if($request->hasFile('site_logo')){
            $request->validate(['site_logo' => 'image|mimes:png,jpg,jpeg,svg|max:2024']);

            $oldLogo = Setting::get('site_logo');
            if($oldLogo && file_exists(public_path($oldLogo))){
                unlink(public_path($oldLogo));
            }
            $path = $request->file('site_logo')->store('logo', 'images');
            Setting::set('site_logo', 'images/' . $path);
        }
        return back()->with('success', 'تنظیمات سایت شما با موفقیت بروزرسانی شد.');
    }
}
