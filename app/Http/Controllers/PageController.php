<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function about(){
        return view('pages.about');
    }

    public function contact(){
        return view('pages.contact');
    }

    public function contactSubmit(Request $request){
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'nullabel|email|max:150',
            'phone'     => 'required|string|max:15',
            'subject'   => 'required|string|max:200',
            'message'   => 'required|string|min:10|max:2000',
        ], [
            'name.required' => '',
        ]);
    }
}
